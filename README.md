# PayPossible PHP SDK

PHP client for the [PayPossible](https://paypossible.com) V2 API: typed
request and response classes for all of its operations, API token and JWT
authentication, pagination, background tasks and webhooks.

```php
use PayPossible\Auth\TokenAuth;
use PayPossible\Enum\LeadStatus;
use PayPossible\PayPossible;

$paypossible = new PayPossible(new TokenAuth(getenv('PAYPOSSIBLE_TOKEN')));

$lead = $paypossible->leads->get('0f1e2d3c-4b5a-4968-8776-655443322110');
if ($lead->status === LeadStatus::Approved) {
    // list its offers: $paypossible->offers->list(new ListOffersQuery(lead: [$lead->id]))
}
```

## Contents

- [Requirements and installation](#requirements-and-installation)
- [Configuration](#configuration)
- [Authentication](#authentication)
- [Making requests](#making-requests)
- [Responses](#responses)
- [Lists and pagination](#lists-and-pagination)
- [Errors](#errors)
- [Retries](#retries)
- [Background work](#background-work)
- [Webhooks](#webhooks)
- [Security](#security)
- [Versioning](#versioning)

## Requirements and installation

- PHP 8.3 or later
- Any [PSR-18](https://www.php-fig.org/psr/psr-18/) HTTP client, such as Guzzle or Symfony HttpClient

```bash
composer require paypossible/sdk
```

The SDK needs a PSR-18 HTTP client. If your project doesn't have one yet,
install one too, for example Guzzle:

```bash
composer require guzzlehttp/guzzle
```

The SDK finds the installed HTTP client automatically. To use a specific
one, or to set timeouts and proxies, pass it in `ClientOptions`.

## Configuration

```php
use PayPossible\ClientOptions;
use PayPossible\Environment;

$options = ClientOptions::forEnvironment(
    Environment::Staging,          // or Environment::Production (the default)
    httpClient: $myPsr18Client,    // optional; found automatically otherwise
    userAgent: 'acme-shop/2.1',    // optional; added to the User-Agent header
    maxRetries: 2,                 // optional; see "Retries"
);

$paypossible = new PayPossible($credentials, $options);
```

For any other host, pass its base URI: `new ClientOptions('https://example.test')`.

## Authentication

The API accepts an API token or a JSON Web Token, each sent in the
`Authorization` header.

### API token

```php
use PayPossible\Auth\TokenAuth;

$paypossible = new PayPossible(new TokenAuth($token));   // Authorization: Token <token>
```

API tokens don't expire.

### JWT

Log in with a username (or email address) and password. A JWT lasts an hour
and can be refreshed for seven days after the login. `JwtAuth` refreshes it
shortly before it expires, and once more if the API rejects it as expired.
Store each new token through `onRefresh`:

```php
use PayPossible\Auth\JwtAuth;

$auth = JwtAuth::login('ann@example.com', $password, $options, onRefresh: function (string $token): void {
    $_SESSION['paypossible_jwt'] = $token;
});
$paypossible = new PayPossible($auth, $options);   // Authorization: JWT <token>

// Later, from the stored token:
$auth = new JwtAuth($_SESSION['paypossible_jwt'], $options, onRefresh: $store);
```

When the API refuses a refresh (seven days after the login, for example), the
SDK keeps using the current token, so requests fail with the API's
authentication error; `$auth->lastRefreshError()` says why the refresh failed.
Log in again then.

Consumers can log in without a password, with a one-time passcode:

```php
use PayPossible\Auth\Anonymous;
use PayPossible\Request\OTPCreate;

$otp = (new PayPossible(new Anonymous(), $options))->otp->create(new OTPCreate(email: 'ann@example.com'));
// ...the user receives a 6-digit code...
$auth = JwtAuth::fromOtp($otp->id, $code, $options);
```

### Without credentials

`new Anonymous()` sends no credentials. It is for the operations open to
anyone: signing up, starting an application, one-time passcodes, the product
catalog and merchant search.

## Making requests

Operations are grouped by resource (`$paypossible->leads`, `->orders`,
`->offers`, `->loans`, `->users`, …), one method per operation. Each
method's docblock carries the API's description: who may call it, what it
does, its side effects and whether it is safe to repeat.

Request bodies are classes with named arguments:

```php
use PayPossible\Enum\CreditScore;
use PayPossible\Request\LeadCreate;
use PayPossible\Request\NewPersonalInput;
use PayPossible\Support\Money;

$lead = $paypossible->leads->create(new LeadCreate(
    personal: new NewPersonalInput(firstName: 'Ann', lastName: 'Lee', email: 'ann@example.com'),
    merchantCode: 'ACME',
    amount: Money::dollars(2500),
    creditScore: CreditScore::Good,
    agree: true,
));
```

### Leaving a field out vs. clearing it

In an update, a field you leave out is unchanged, and a field set to `null`
is cleared:

```php
use PayPossible\Request\LeadUpdate;

// Sends exactly {"callback_url": null}: clears the callback URL, keeps everything else.
$paypossible->leads->update($lead->id, new LeadUpdate(callbackUrl: null));
```

When an order or cart update includes `items`, it is the complete list:
items with an `id` are updated, items without one are added, and items left
out are removed.

### Fields newer than this SDK

The API adds fields over time. To send one this SDK version doesn't have
yet, pass the body as an array; it is sent as-is:

```php
$paypossible->leads->update($lead->id, ['callback_url' => null, 'a_new_field' => true]);
```

## Responses

Responses are read-only objects with typed properties.

- **Enums.** `$lead->status` is a `LeadStatus` case. A value added to the
  API after this SDK version stays a plain string instead of failing, so
  compare with `===` and handle strings:
  `$lead->status === LeadStatus::Approved`.
- **New fields** the SDK doesn't know are kept in `$model->extra`.
- **Money** is a `Money` object holding a decimal string, never a float:
  `$lead->amount->amount` is `"2500.00"`. Create amounts with
  `Money::of('125.50')` or `Money::dollars(2500)`; inputs also take a
  number or decimal string. Some amounts, such as a lead's `amount`, are
  whole dollars and refuse cents.
- **Dates** are `DateTimeImmutable`.
- **Merchant and offer requirements.** `$merchant->pingFields` and
  `$offer->applyFields` say which application fields the lenders need:
  `$merchant->pingFields->requires('personal.ssn')`.

## Lists and pagination

List methods return a `Paginator`. Iterating it yields every result,
fetching later pages as needed:

```php
use PayPossible\Enum\LeadStatus;
use PayPossible\Enum\LeadsOrdering;
use PayPossible\Query\ListLeadsQuery;

$leads = $paypossible->leads->list(new ListLeadsQuery(
    status: [LeadStatus::Approved, LeadStatus::Declined],   // any of these
    dateCreatedGte: new DateTimeImmutable('-30 days'),
    ordering: LeadsOrdering::DateCreatedDesc,
    pageSize: 100,
    count: true,
));

echo $leads->firstPage()->count;   // up to 10,000; see countCapped

foreach ($leads as $lead) {
    // ...
}
```

The first page is fetched by `list()` itself. `$leads->pages()` iterates
page by page.

## Errors

Every exception the SDK throws implements `PayPossible\Exception\PayPossibleException`.

| Exception | When |
|---|---|
| `ValidationException` | 400: invalid input; `errors()` returns the field errors as `ValidationErrors` |
| `BadRequestException` | 400: other refusals (`parse_error`, `loan_declined`, `loan_locked`) |
| `AuthenticationException` | 401: missing, wrong or expired credentials |
| `PermissionDeniedException` | 403; subclasses `TransitionNotAllowedException`, `AccountLockedException`, `TokenBlacklistedException` |
| `NotFoundException` | 404: no such object, or none you can see |
| `MethodNotAllowedException` | 405: any path, for a method it doesn't support; `allowedMethods()` lists the others |
| `UnsupportedMediaTypeException` | 415 |
| `RateLimitedException` | 429; `retryAfter()` gives the seconds to wait |
| `ServerException` | 5xx |
| `TransportException` | no response: DNS, connection or timeout failure |
| `UnexpectedResponseException` | a response the SDK can't use |

Each resource method's `@throws` lists the exceptions the API documents for
it, with their error codes.

Branch on codes, which are stable, never on messages:

```php
use PayPossible\Enum\ErrorCode;
use PayPossible\Enum\FieldErrorCode;
use PayPossible\Exception\BadRequestException;
use PayPossible\Exception\ValidationException;

try {
    $paypossible->addresses->create($address);
} catch (ValidationException $e) {
    if ($e->errors()->hasCode(FieldErrorCode::PoBox, 'street1')) {
        // ask for a street address
    }
    foreach ($e->errors() as $path => $errors) {   // e.g. "personal.ssn", "items.2.price"
        echo $path, ': ', $errors[0]->code, PHP_EOL;
    }
}

try {
    $paypossible->loans->createOrder($loanId);
} catch (BadRequestException $e) {
    if ($e->is(ErrorCode::LoanDeclined, ErrorCode::LoanLocked)) {
        // the loan can't be ordered against
    }
}
```

## Retries

Retries are off by default. With `maxRetries` above zero:

- A rate-limited request (429) is retried after its `Retry-After` delay. If
  that is longer than `maxRetryDelay` (60 seconds by default), the request
  fails at once instead.
- A GET, HEAD, PUT, DELETE or OPTIONS request that failed with a 5xx status
  or a network error is retried after 0.5, 1, 2, 4… seconds (at most 8).
- POST and PATCH requests are never retried after a 5xx or network error,
  since they may have taken effect.

## Background work

Some actions (`leads->ping`, `offers->apply`, `orders->approve`,
`orders->cancel`, `loans->refresh`) hand work to the lender and return a
`taskId`. Wait for it, then read the object for the outcome:

```php
$pinged = $paypossible->leads->ping($lead->id);
$paypossible->tasks->wait($pinged->taskId, timeout: 120);   // TaskTimeoutException if it takes longer
$lead = $paypossible->leads->get($lead->id);
```

`ping` and `refresh` return the object as it was before the background work.

## Webhooks

Set a lead's `callbackUrl` and PayPossible POSTs there when the lead, or one
of its loans or orders, changes status:

```php
use PayPossible\Enum\OrderStatus;
use PayPossible\Webhook\WebhookParser;

$change = WebhookParser::parse(file_get_contents('php://input'));

if ($change->isOrder() && $change->status === OrderStatus::Approved) {
    // fetch the order: $paypossible->orders->get($change->id)
}
http_response_code(204);
```

Webhooks aren't signed, and they may repeat or arrive out of order. Answer
with a 2xx quickly, then fetch the object with your credentials and act on
that rather than on the webhook body.

## Security

- `var_dump()`, `print_r()` and debuggers show `[redacted]` for SSNs, bank
  account and card numbers, passwords, passcodes, tokens and URLs that carry
  a login token. `json_encode()` and `var_export()` are not affected, so
  don't log request objects that way.
- The SDK follows pagination links only on the configured API host, so your
  credentials are never sent elsewhere.

## Versioning

The SDK follows [Semantic Versioning](https://semver.org). The API changes
additively, so new SDK versions add classes, properties and methods; see the
[changelog](CHANGELOG.md). Runnable examples are in [`examples/`](examples).

To work on the SDK itself, see [CONTRIBUTING.md](CONTRIBUTING.md).

## License

MIT © PayPossible, Inc. See [LICENSE](LICENSE).
