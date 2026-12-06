# Contributing

## Setup

```bash
composer install
composer ci          # code style, PHPStan (max level) and the test suite
composer cs:fix      # fix code style
composer generate    # regenerate the API classes from spec/openapi.json
```

CI runs style and static analysis on PHP 8.3, and the tests on PHP 8.3, 8.4
and 8.5, plus 8.3 with the lowest allowed dependency versions.

## Layout

| Path | What | Edit by hand? |
|---|---|---|
| `src/Auth`, `src/Http`, `src/Exception`, `src/Support`, `src/Extension`, `src/Webhook`, `src/ClientOptions.php`, `src/Environment.php`, `src/Version.php` | The runtime: credentials, transport, encoding, errors, money, pagination, retries, JWT refresh, task waiting, webhooks | Yes |
| `src/Enum`, `src/Model`, `src/Request`, `src/Query`, `src/Resource`, `src/PayPossible.php` | The API's classes, generated from the spec | **Never**: they are deleted and rewritten on every `composer generate` |
| `tools/Generator` | The generator | Yes |
| `spec/openapi.json` | The API description the generator reads | Replace with new versions of the spec |
| `examples/` | Runnable examples, checked by PHPStan | Yes |

## Updating the spec

1. Replace `spec/openapi.json` with the new version.
2. Run `composer generate` and review the diff of `src/`.
3. If the generator stops with "Operation … has no name", add the new
   operation to `tools/Generator/operations.php`. Method names are chosen
   there deliberately, not derived; a removed operation must be removed from
   the map too.
4. If it stops on an unsupported schema shape, extend `TypeMapper` rather
   than working around it.
5. `composer ci`. The conformance tests send every example in the spec
   through the SDK and fail on fields or enum values it doesn't know.
6. Add a CHANGELOG entry.

CI regenerates the code and fails if the result differs from what is
committed, so the generated classes always match the spec.

## How the generator maps the spec

- Schemas reachable from success responses and the webhook become
  `Model\` classes: read-only, built with `fromArray()` through
  `Support\Hydrator`. Unknown keys go to `$extra`; a missing required value
  or a wrong type throws `UnexpectedResponseException` naming the field.
- Schemas reachable from request bodies become `Request\` classes. Required
  properties come first; optional ones default to `Omit::Value` and are left
  out of the JSON, so `null` can mean "clear".
- `*Page` wrappers become `Paginator<T>`.
- Error responses (4xx/5xx), an operation's own or shared ones referenced
  from `components.responses`, become the method's `@throws`: one per
  exception class, with the error codes (`x-error-codes`) behind it. The
  class for a status and code comes from `Http\ErrorMapper::exceptionClass()`,
  the mapping the runtime uses; a `ValidationErrors` schema adds
  `ValidationException`. The schemas `ErrorResponse`, `FieldError` and
  `ValidationErrors` are written by hand in `src/Exception`.
- Generation stops on what it can't represent rather than skipping it: an
  unknown response `$ref`, an error code missing from the `ErrorCode`
  schema, or an error response with neither codes nor field errors.
- Types: `anyOf[X, null]` → `?X`; enums → `Enum|string` (unknown values stay
  strings); money → `Money` (responses) or `Money|int|string` (requests);
  `date`/`date-time` → `DateTimeImmutable` (responses) or
  `DateTimeInterface|string` (requests); free-form objects → `array<mixed>`,
  except `ping_fields`/`apply_fields` → `FieldRequirements`.
- List query parameters become `Query\List…Query` classes; each list's
  `ordering` becomes an `…Ordering` enum (`-date_created` → `DateCreatedDesc`).
- `tools/Generator/extensions.php` mixes hand-written traits from
  `src/Extension` into resources (e.g. `tasks->wait()`).
- `tools/Generator/Sensitive.php` lists the fields hidden from debug output.
  A test pins the exact list, so adding one is a visible change.

## Tests

- Unit tests for the runtime and the generator (`tests/Http`, `tests/Auth`,
  `tests/Support`, `tests/Tools`).
- `tests/Conformance`: every success, error and webhook example in the spec
  (shared error examples once per status), and every operation's error
  responses checked against `ErrorCode`.
- `tests/Resource/OperationsTest`: every operation's request.
- `tests/ReadmeTest`: the README's code parses and names real classes.

Tests never call the real API or sleep; they use `php-http/mock-client` and
`tests/Fixtures/FakeClock`.

## Releasing

1. Move the changelog's entries under the new version and date.
2. Set `Version::SDK` in `src/Version.php`.
3. Commit, tag `vX.Y.Z`, and push the tag; Packagist picks it up.
