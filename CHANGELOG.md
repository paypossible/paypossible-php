# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project
adheres to [Semantic Versioning](https://semver.org/).

## [0.1.0] - Unreleased

The first release, covering the PayPossible V2 API.

### Added

- Typed resources for all 89 V2 operations (`$paypossible->leads`, `->orders`,
  `->offers`, `->loans`, `->users`, …), with request, response, query and enum
  classes generated from the API's OpenAPI description.
- API token authentication (`TokenAuth`) and JWT authentication (`JwtAuth`)
  with login by password or one-time passcode, automatic refresh, and an
  `onRefresh` hook to store new tokens.
- Requests distinguish a field left out (unchanged) from `null` (cleared);
  bodies can also be given as arrays for fields newer than the SDK.
- Responses keep values and fields added to the API after this version
  instead of failing (`Enum|string` properties, `$extra`).
- `Money` as decimal strings, never floats.
- Cursor pagination with `Paginator`, typed list filters and ordering enums.
- Exceptions per HTTP status, with stable error codes (`is()`,
  `knownErrorCode()`) and field errors by path (`ValidationException::errors()`).
- Opt-in retries for rate limits and, for idempotent requests, server and
  network errors.
- `tasks->wait()` for background work, and `WebhookParser` for the
  `statusChanged` webhook.
- `FieldRequirements` for merchants' and offers' required application fields.
- Sensitive fields hidden from `var_dump()`, `print_r()` and debuggers.
- Works with any PSR-18 HTTP client; time is injectable through PSR-20.

[0.1.0]: https://github.com/paypossible/paypossible-php/releases/tag/v0.1.0
