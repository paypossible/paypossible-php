# PayPossible PHP Client — Implementation Plan

## Context

`spec/openapi.json` (OpenAPI 3.1, 939 KB; committed, kept out of the dist package) describes the **PayPossible V2 API**: 74 operations across 20 tags, 222 component schemas, one webhook (`statusChanged`). The repo is empty apart from the spec. The goal is a modern, idiomatic PHP SDK (Composer package `paypossible/sdk`, namespace `PayPossible\`, MIT licence; the GitHub repo can stay `paypossible-php`) that supports **Token** and **JWT** auth, is fully typed, and stays easy to regenerate as the spec grows (the spec promises additive changes only).

**Decisions made (from Q&A):** PHP **8.3+** · **PSR-18/PSR-17 + php-http/discovery** · **in-repo generator, output committed** · **JWT auto-refresh** with login helpers.

**Header correction:** the request said `Authentication: Token …` / `Authentication: JWT …`. The spec (securitySchemes + info) uses **`Authorization`**. The plan uses `Authorization: Token <t>` and `Authorization: JWT <t>`. (Basic and Session auth exist in the spec but are out of scope; the auth interface keeps them easy to add later.)

---

## Spec subtleties the design must handle

| # | Subtlety (where in spec) | Design response |
|---|---|---|
| 1 | **Three-state PATCH fields**: `LeadUpdate`, `OrderUpdate`, etc. — "Omitted fields are left unchanged; `null` clears a field". Nested sections merge field-by-field. | `Omit` enum sentinel (`Omit::Value`) as default for every optional request property; serializer drops `Omit`, keeps `null`. |
| 2 | **Required-but-nullable keys**: `SDKCallbackInput.token` "Required key: send `null`…"; `data`/`status` required, any type, may be null. | Generator: required props have no default → always serialized, `null` included. |
| 3 | **Replace ≠ Update**: `LeadReplace` resets omitted `agree` to false; `NewPersonalInput` requires names+email. | Separate generated request classes per schema (`LeadCreate`, `LeadUpdate`, `LeadReplace`) — never shared. |
| 4 | **Money**: responses always `{"amount":"125.50","currency":"USD"}` (string, pattern `^-?\d+\.\d{2}$`, currency `const USD`). Inputs accept that object, a bare number, or a decimal string. Some fields are **whole dollars** (lead `amount`, income, offers' min/max) and reject cents. | Hand-written `Money` readonly value object holding a decimal **string** (never float); `Money::of('125.50')`, `Money::dollars(1000)`. Inputs typed `Money|int|string`. |
| 5 | **Forward-compatible enums** — "ignore fields you don't recognise"; new `FieldErrorCode`s may appear ("treat an unknown one like `invalid`"). | Backed enums for all enum schemas; hydration uses `tryFrom()`: a known value becomes the enum, an unknown one stays a raw `string` (response property type e.g. `LeadStatus|string`). `FieldError::code()` maps unknown → `FieldErrorCode::Invalid` but exposes `rawCode`. Unknown JSON keys are ignored (kept in `$extra` array on models for debugging). |
| 6 | **Nullable everywhere** via `anyOf: [X, {type:null}]` (1456 uses); response props are all `required` but often nullable. | Generator maps `anyOf[X,null]` → `?X`. Required+nullable response props are non-optional `?X`. |
| 7 | **List vs detail vs with-task variants**: `Lead` ⊂ `LeadDetail` ⊂ `LeadDetailWithTask` (adds `task_id`). Same for Offer/Loan/Order. Lists omit expensive fields (`actions`, applicant details, `apply_url`…). | Generate each as its own `final readonly` class (no inheritance — readonly class inheritance across many levels hurts clarity). Shared interfaces (`LeadLike`) only if needed. `*WithTask` classes expose `?string $taskId`. |
| 8 | **Two 400 shapes**: field-error bodies (`*Errors` schemas, nested objects, lists aligned per item with `{}` for clean items) **or** `ErrorResponse` (`parse_error`, `loan_declined`, `loan_locked`). | Response handler: body with string `detail` + `code` → `ErrorResponse`; else → `ValidationException` wrapping a navigable `FieldErrors` tree (`$e->errors()->get('personal.ssn')`, `->get('items.2.price')`, `->nonField()`). Kept generic (not per-schema classes) — per-op `*Errors` schemas only used by tests. |
| 9 | **Stable error codes** (`ErrorCode`, 16 values) per status; `x-error-codes` list per response. | Exception hierarchy by status, each carrying `ErrorCode`, `detail`, PSR-7 request/response. Branch on code, never detail. |
| 10 | **429 `Retry-After`**, **405 `Allow`**, **401 `WWW-Authenticate`** headers. | `RateLimitedException::retryAfter(): ?int`; `MethodNotAllowedException::allowed(): list<string>`. Optional retry middleware honouring `Retry-After` (off by default). |
| 11 | **Pagination**: cursor-based; `next`/`previous` are **absolute URLs** carrying filters; `count`/`count_capped` only when `count=true` on first page; `page_size` 1–100 (default 50); cursor bound to `ordering`. | `Page<T>` (readonly: results, next, previous, count, countCapped) + `Paginator` with `->pages()` / `->items()` generators that follow `next` verbatim (validated same host as base URI). |
| 12 | **Query encoding**: array filters are **repeated keys** (`?status=sent&status=approved`, max 50), not `status[]=`; booleans must be `true`/`false` (PHP's `http_build_query` emits `1`). Date filters accept date *or* datetime. | Custom `QueryEncoder`; per-list generated `ListLeadsQuery` param objects (typed, enum arrays, `DateTimeInterface` for `__gte`/`__lt`, `ordering` enum per endpoint). Client-side guard for >50 values. |
| 13 | **Path params**: `/emails/{email}` takes an email address (`+`, `@`); users are identified by username. | `rawurlencode` every path param. |
| 14 | **Status code nuances**: `createLoanOrder` returns **200** (existing order) or **201** (new); `sdkAuthOffer` 202 with **no body**; `validatePassword`, `confirmEmail`, `sendEmailConfirmation`, `deleteOrder` → 204; `pingLead`/`refreshLoan` 202 return the object *before* the change. | `createLoanOrder` returns `CreatedOrExisting<OrderDetail>` (`->order`, `->created`) — or a simple `OrderDetail` plus `wasCreated` flag; void methods for 204/empty 202. Docblocks call out the "before" semantics. |
| 15 | **Background tasks**: `applyOffer`, `pingLead`, `approveOrder`, `cancelOrder`, `refreshLoan` return `task_id` (nullable); `getTask` state `queued/running/retrying/succeeded/failed`, unknown id ⇒ `queued`; poll "every few seconds at most". | `$client->tasks->wait($taskId, timeout: 60, interval: 3)` helper with a minimum interval floor and timeout exception; `Task::isFinished()`. |
| 16 | **Auth edge cases**: invalid credentials ⇒ 401 even on anon-allowed endpoints; public catalog/merchant-search ignore credentials; token endpoints have `security: []`. JWT lasts 1 h, refreshable for 7 days; `token_blacklisted` 403; `account_locked` 403. | Client always sends configured auth (harmless where ignored). JWT credential refreshes proactively (decodes unverified `exp`, refreshes ~5 min before) and once reactively on 401 `authentication_failed`; never retries on `token_blacklisted`/refresh-expired. Anonymous client mode (no auth) supported. |
| 17 | **Free-form payloads**: `sdk-params` → `object|null`; `apply_fields`/`ping_fields` nested `field → true | object`; `OfferDetail.errors` any; SDK `data`/`status` any. | Typed as `array<string,mixed>`/`mixed`; `FieldRequirements` helper for `ping_fields`/`apply_fields` (`->requires('personal.ssn')`). |
| 18 | **Sensitive fields**: `ssn`, full `account_number`, login-token `apply_url`/`app_url`/`token`. | `__debugInfo()` redaction on models carrying them; never logged by the SDK. |
| 19 | **Webhook** `StatusWebhook` (`type` lead/loan/order, `status` union by type, `reference_id` only for orders), unsigned, may repeat/out-of-order. | `Webhook::parse(string $body): StatusWebhook` resolving `status` to the right enum by `type`; docs say "refetch the object". |
| 20 | **Datetimes** ISO 8601 with microseconds + offset; dates `YYYY-MM-DD`. Non-standard `ge`/`le` keywords on money inputs (pydantic leftovers). | `DateTimeImmutable` for date-time; dates hydrated via `!Y-m-d`. Generator ignores unknown keywords. |
| 21 | Servers: Production `https://app.paypossible.com`, Staging `https://app-staging.paypossible.com`; trailing slash optional. | `Environment` enum + custom base URI; paths sent without trailing slash. |
| 22 | `PATCH` with `items` replaces the whole list matched by item `id`. | Documented on `CartUpdate`/`OrderUpdate` `items` docblocks. |

---

## Architecture

```
src/
  PayPossible.php                 # entry point: new PayPossible(auth, options) → ->leads, ->orders …
  ClientOptions.php               # base URI/Environment, PSR-18 client, factories, user agent, retry
  Environment.php                 # Production | Staging
  Auth/
    Credentials.php               # interface: authorize(RequestInterface): RequestInterface
    TokenAuth.php                 # Authorization: Token <t>
    JwtAuth.php                   # Authorization: JWT <t>; auto-refresh; onRefresh(callable) persistence hook
    Anonymous.php
    JwtClaims.php                 # unverified exp/orig_iat decode
  Http/
    Transport.php                 # builds PSR-7 requests, sends via PSR-18, maps errors
    QueryEncoder.php              # repeated keys, true/false, DateTime → ISO 8601
    JsonEncoder.php               # Omit-aware; Money/enums/DateTime → JSON; empty object → {}
    ErrorMapper.php               # error status → exception
    ApiResponse.php · Path.php    # decoded 2xx response · rawurlencoded path templates
  Exception/
    PayPossibleException.php (interface) · ApiException (base, has ErrorCode, detail, request/response)
    ValidationException (400 field errors) · BadRequestException (400 ErrorResponse)
    AuthenticationException 401 · PermissionDeniedException 403 (+ TransitionNotAllowed, AccountLocked, TokenBlacklisted subclasses by code)
    NotFoundException 404 · MethodNotAllowedException 405 · UnsupportedMediaTypeException 415
    RateLimitedException 429 · ServerException 5xx · TransportException (PSR-18 failures) · TaskTimeoutException
    FieldErrors.php · FieldError.php
  Support/
    Omit.php (enum) · Money.php · Page.php · Paginator.php · Hydrator.php · Created.php · FieldRequirements.php
  Webhook/StatusWebhookParser.php
  PayPossible.php  # GENERATED: entry class, one readonly property per resource
  Resource/        # GENERATED: 19 classes, one per tag (Leads, Orders, Offers, Loans, Tasks, Tokens, Otp, Users, …)
  Model/           # GENERATED: 58 final readonly response classes with fromArray() and $extra
  Request/         # GENERATED: 46 final readonly JsonSerializable request bodies (LeadCreate, LeadUpdate, …)
  Query/           # GENERATED: 15 list query objects (ListLeadsQuery, …)
  Enum/            # GENERATED: 55 backed string enums (39 schemas, Language, 15 …Ordering)
tools/Generator/   # generator (dev only, export-ignored): spec/openapi.json → the GENERATED parts of src/
tools/generate.php # CLI entry; `composer generate` runs it, then php-cs-fixer
tests/
```

**Usage sketch**
```php
$pp = new PayPossible(new TokenAuth($token));                      // or PayPossible::staging(...)
$lead = $pp->leads->create(new LeadCreate(merchantCode: 'ACME', personal: new NewPersonalInput('Ann', 'Lee', 'ann@x.com')));
$lead = $pp->leads->update($lead->id, new LeadUpdate(amount: Money::dollars(2500), callbackUrl: null)); // null clears
$pinged = $pp->leads->ping($lead->id);
$pp->tasks->wait($pinged->taskId);
foreach ($pp->leads->list(new ListLeadsQuery(status: [LeadStatus::Approved]))->items() as $l) { … }

$jwt = JwtAuth::login($username, $password, onRefresh: fn(string $t) => $store->save($t)); // createToken
```
Method names come from an explicit map, `tools/Generator/operations.php` (`createLead` → `leads->create`, `getCurrentUser` → `users->me`, `listBusinessUsers` → `businesses->listUsers`, `getMerchantAsLowAs` → `merchants->asLowAs`). Deriving them from `operationId` collides (users and businesses each have two `get`/`list`s), so the generator fails on an unmapped or stale operation instead. `operationId` stays in each method's docblock.

Request bodies accept either the typed request object or a plain `array` (escape hatch for new fields before regeneration).

**Dependencies:** each is added in the stage that first uses it.
- Stage 0 (dev): `phpunit/phpunit` ^12.5 (PHPUnit 13 needs PHP ≥ 8.4.1, above our 8.3 floor), `phpstan/phpstan` ^2.4 (level max; 2.1.0 gave a false positive on the generator) + `phpstan-strict-rules` + `phpstan-phpunit`, `friendsofphp/php-cs-fixer` ^3.95 (`@PER-CS`).
- Stage 1: runtime `psr/http-client` ^1.0, `psr/http-factory` ^1.1, `psr/http-message` ^1.1 || ^2.0, `php-http/discovery` ^1.20; dev `php-http/mock-client` ^1.6.1, `nyholm/psr7` ^1.8.2, `php-http/httplug` ^2.4.1 (minimums raised to the first releases without PHP 8.4 implicit-nullable deprecations).
- Stage 2 (dev): `nette/php-generator` ^4.2.
- Stage 5 (dev, examples): `guzzlehttp/guzzle`.

---

## Stages

### Stage 0: Bootstrap
**Goal**: `implementation.md` (this plan), `LICENSE` (MIT, "Copyright (c) 2026 PayPossible, Inc."), `composer.json` (`"name": "paypossible/sdk"`, `"license": "MIT"`, `"authors": [{"name": "PayPossible, Inc.", "email": "team@paypossible.com"}]`, `"support": {"email": "team@paypossible.com"}`, PSR-4 `PayPossible\` → `src/`, `PayPossible\Tools\` → `tools/` in autoload-dev), `phpunit.xml.dist`, `phpstan.neon.dist`, `.php-cs-fixer.dist.php`, `.editorconfig`, `.gitignore` (no `composer.lock` for a library), CI workflow (quality job on 8.3; tests on PHP 8.3/8.4/8.5 + 8.3 lowest deps), `.gitattributes` excluding tools/tests/spec from dist, `src/Version.php` + `tests/VersionTest.php` (so PHPStan and PHPUnit have something to run).
**Success Criteria**: `composer validate --strict`, `composer ci` (cs, analyse, test) green with highest and lowest deps.
**Status**: Complete

### Stage 1: Runtime core (hand-written)
**Goal**: `Omit`, `Money`, `Path`, `QueryEncoder`, `JsonEncoder`, `ApiResponse`, `ErrorMapper`, `Transport`, exception hierarchy, `FieldError`/`FieldErrors`, `Page`/`Paginator`, `Credentials`/`TokenAuth`/`Anonymous`, `ClientOptions`/`Environment`.
**Decisions taken while building it**:
- Error codes are raw strings (`ApiException::$errorCode`, `FieldError::$code`) until the `ErrorCode`/`FieldErrorCode` enums exist; Stage 3 adds typed accessors. Codes that change what a caller does have their own classes (`AccountLockedException`, `TokenBlacklistedException`, `TransitionNotAllowedException`).
- `list()` methods will fetch the first page eagerly and return a `Paginator` (errors surface at the call; `firstPage()->count` is available at once). Item keys run on across pages so `iterator_to_array()` keeps everything.
- The JSON encoder can't tell a date from a datetime, so it always writes `Y-m-d\TH:i:s.uP`; the generator formats `format: date` fields as `Y-m-d` itself.
- An empty body, an object payload, or a map whose fields are all `Omit` encodes as `{}`; only an empty list stays `[]`.
- Decoded JSON objects are typed `array<mixed>`, not `array<string, mixed>`: PHP turns a numeric key like `"1"` into an int.
- `Transport::getAbsolute()` only follows URLs on the configured API scheme, host and port, so credentials never leave the API host.
- JWT credentials, refresh-and-retry and opt-in retry on 429/5xx are Stage 4. The `PayPossible` entry class arrives with the resources (Stage 2/4).
**Tests**: 152 tests covering the wire format (headers, repeated-key query, `true`/`false`, RFC 3986, `Omit` vs `null`, `{}`), money normalization, every documented error code → exception, `Allow`/`Retry-After` (seconds and HTTP-date), field-error paths incl. list items and a field named `code`, pagination (lazy, host check, loop guard), token validation and redaction, base-URI validation.
**Status**: Complete

### Stage 2: Generator + generated surface
**Goal**: `tools/Generator` + `composer generate` read `spec/openapi.json` and write enums, models, requests, queries, resources and `PayPossible.php`, formatted by php-cs-fixer, deterministic, committed. (Scope change: the output is committed in this stage, not Stage 3, since the generator can't be checked without it.)
**Mapping** (`tools/Generator/TypeMapper.php`):
- Schemas reachable from 2xx responses and the webhook → `Model\` (page wrappers become `Page<T>`; `Money`, `ErrorResponse`, `FieldError` are hand-written). Schemas reachable from request bodies → `Request\`. Schemas reachable only from errors (`*Errors`) are skipped. `EmailInput` is both, so it gets `fromArray()` too.
- Models: `anyOf[X, null]` → `?X`; enum ref → `Enum|string` (an unknown value stays a string); `Money`; `date`/`date-time` → `DateTimeImmutable`; object ref → model; list of refs → `list<T>`; bare `object` → `array<mixed>`; `{}` → `mixed`; union of enum refs (`StatusWebhook.status`) → `string`. A field not in `required` is nullable. Read via `Support\Hydrator`, which throws `UnexpectedResponseException` naming `Model.field` on a missing required value or a wrong type; unknown keys go to `$extra`.
- Requests: required properties first, without a default; optional ones default to `Omit::Value`. Money input → `Money|int|string`; dates → `DateTimeInterface|string` (`date` serialized `Y-m-d`); enums → `Enum|string`; `allOf[$ref]` → the ref.
- Queries: every parameter `?T = null`; repeatable filters `?list<T>`; `__gte`/`__lt` `DateTimeInterface|string|null`; `ordering` → a per-list `…Ordering` enum (`-date_created` → `DateCreatedDesc`, `date_created` → `DateCreatedAsc`).
- Names: camelCase properties; enum cases PascalCase (`bi-week` → `BiWeek`, `''` → `Undetermined`, `AL` stays). The generator fails on collisions. A class named like its resource (`OTP` in `Otp`) is imported under an alias.
- Resources: body `XRequest|array $body` (`= []` when nothing is required); list → `Paginator<T>`; 204 or empty 202 → `void`; `createLoanOrder` → `Created<OrderDetail>`; `listTimezones` → `list<Timezone>`; `sdk-params` → `?array`.
**Tests**: `NamingTest`, `TypeMapperTest` (each mapping rule in each context), `HydratorTest`, `GeneratorTest` (output files = committed files, header, every operation has its method, unmapped/stale operations fail), `GeneratedCodeTest` (spec examples hydrate; `LeadUpdate` null vs omit; `SDKCallbackInput` sends required nulls; query encoding), `ResourcesTest` (one per response kind), `PayPossibleTest`. CI regenerates and fails on any diff.
**Status**: Complete

### Stage 3: Conformance and polish of the generated surface
**Goal**: Prove the generated SDK matches the API's own documentation, and finish debug-output redaction, typed error codes and `FieldRequirements`.
**Done**:
- **Conformance** (`tests/Conformance/`, examples via `tests/Fixtures/SpecExamples.php`):
  - All **86 success examples** go through their resource method on a mock client. Each must hit the documented method and path, and the result must have no unknown fields (`$extra`) and no enum value missing from its enum (`ModelInspector`).
  - All **769 error examples** map to the right exception, with a known `ErrorCode` or, for field errors, only known `FieldErrorCode`s.
  - All **3 webhook examples** hydrate `StatusWebhook` cleanly.
  - `ModelInspectorTest` proves the checks can fail. Dropping a field from a generated model was confirmed to fail the suite.
- **Finding:** the spec has **no request-body examples**, so the planned request round-trip isn't possible from it. Requests are covered by `TypeMapperTest`, `GeneratedCodeTest` and Stage 4's per-operation tests.
- **Redaction:**
  - `tools/Generator/Sensitive.php` marks fields sensitive by name in any schema (`ssn`, `password`, `current_password`, `account_number`, `cvv`, `token`, `app_url`, `apply_url`, `order_url`) or by `Schema.field` (`DebitCardInput.number`, `OTPVerify.code`, `ValidateOTPInput.code`).
  - Those classes get a generated `__debugInfo()` using `Support\Redact`: `null`/`Omit` stay visible, values become `[redacted]`.
  - Scope: `var_dump`, `print_r`, debuggers and VarDumper. Not `json_encode` (requests must send the value) and not `var_export`.
  - `GeneratorTest` pins the exact list of 31 redacted fields.
- **Typed error codes:**
  - `ApiException::is(ErrorCode|string ...)` and `knownErrorCode(): ?ErrorCode`.
  - `FieldError::is(FieldErrorCode|string ...)` and `knownCode()` (an unknown code → `FieldErrorCode::Invalid`, per the API's guidance).
  - `FieldErrors::hasCode($code, ?$path)`.
- **`Support\FieldRequirements`** (`requires('personal.ssn')`, `paths()`, `section()`, `isEmpty()`) types `ping_fields`/`apply_fields` on `MerchantSearchResult`, `OfferDetail` and `OfferDetailWithTask`.
**Status**: Complete

### Stage 4: JWT lifecycle, retries, task waiting, webhooks
**Goal**: The second auth scheme (JWT), opt-in retries, `$pp->tasks->wait()`, a typed webhook parser, and a request-side test for every operation.
**Done**:
- **Time is injectable:** `psr/clock` ^1.0 (runtime) plus `Support\Sleeper`, `SystemClock` and `SystemSleeper`. `ClientOptions` gains `clock`, `sleeper`, `maxRetries` (default 0) and `maxRetryDelay` (default 60 s). Tests use `tests/Fixtures/FakeClock`, so nothing really sleeps.
- **Retries** (`Transport`, opt-in):
  - 429 is retried for any method after `Retry-After` (or backoff when it's missing); a `Retry-After` above `maxRetryDelay` fails at once.
  - 5xx and network errors are retried only for GET/HEAD/PUT/DELETE/OPTIONS, never POST/PATCH.
  - Backoff is 0.5 s × 2^n, capped at 8 s. The body is rewound for each resend.
- **JWT** (`Auth\JwtAuth`, `JwtClaims`, `RefreshableCredentials`):
  - `JwtAuth::login()` (createToken) and `fromOtp()` (verifyOtp) go through an internal anonymous transport on the same options; `verifyOtp` rejects credentialed calls.
  - The token is refreshed proactively within `refreshLeeway` (300 s) of `exp` while inside the 7-day window from `orig_iat`, and reactively once after a 401 `authentication_failed`, followed by one resend.
  - A refusal (400/401/403) is kept in `lastRefreshError()` and stops further refresh attempts; requests go on with the current token, so the API's own error surfaces.
  - `onRefresh(string $token)` lets callers persist tokens; `token()` returns the current one; the token is redacted from debug output.
- **Task waiting:**
  - `Extension\WaitsForTasks`, mixed into the generated `Tasks` through the new `tools/Generator/extensions.php`. It polls until `succeeded`/`failed`, at most once per second (default every 3 s).
  - A `null` task id returns `null`; otherwise it throws `TaskTimeoutException` with the last `Task`.
- **Webhooks:** `Webhook\WebhookParser::parse()` returns a `StatusChange` with `status` typed as `LeadStatus`, `LoanStatus` or `OrderStatus` according to `type`. Unknown values stay strings; a bad body throws `InvalidWebhookException`.
**Tests**: `JwtClaimsTest`, `JwtAuthTest`, `TransportRetryTest`, `WaitsForTasksTest`, `WebhookParserTest`. `OperationsTest` calls **all 89 operations** with a typed minimal body (`RequestBuilder`) and list queries, checking method, path, query, headers and body, plus 38 array-body cases. Shared `tests/Fixtures/OperationCaller`.
**Status**: Complete

### Stage 5: Docs, examples and 0.1.0 release prep
**Done**:
- README rewritten for users, with `tests/ReadmeTest` keeping its code parseable and its class and method names real.
- `CONTRIBUTING.md` for maintainers (layout, generator, updating the spec, releasing), `CHANGELOG.md` (0.1.0, unreleased), `Version::SDK = 0.1.0`.
- `composer.json` gets homepage, support links and `suggest`.
- Eight `examples/`, PHPStan-checked and export-ignored.
- Live staging run (read-only):
  - Examples 01, 02, 03 and 08 pass, and a probe of 24 read calls across 17 resources found no unknown fields or enum values.
  - Findings for the API team: `validatePhone` returns 200 `"+NoneNone"` for non-numeric input and `"+1123"` for `"123"`, where the spec documents a 400 `invalid_phone`.
  - Finding for this machine: PHP 8.4.12 with libcurl 8.16.0 turns on curl's verbose mode (`setopt(41)` misread), which prints request headers, credentials included, to stderr.
**Status**: Complete

## Verification
- `composer test` (unit + spec-example conformance + golden generator tests), `composer analyse` (PHPStan max, 0 errors), `composer cs -- --dry-run`.
- `composer generate && git diff --exit-code` proves committed code matches the spec.
- Manual smoke test against **staging** (`https://app-staging.paypossible.com`): createToken → getCurrentUser with JWT; same with a Token; listLeads with `count=true` and paging; createLead → updateLead (null vs omit) → validateLead; pingLead → tasks->wait.

## Open points (defaults chosen; easy to change)
- ~~Package name / licence~~ — decided: `paypossible/sdk`, namespace `PayPossible\`, MIT © PayPossible, Inc. (team@paypossible.com).
- Basic/Session auth: not implemented (interface allows adding).
- Automatic 429/5xx retries: available but **off by default** (actions like `approveOrder` are not idempotent).
