<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Machine-readable error code. See the error table in the API description.
 *
 * - `not_authenticated`: 401: The route requires authentication and the request carried no credentials.
 * - `authentication_failed`: 401: Credentials were sent but rejected: unknown, malformed or expired token, wrong username or password, or an inactive user. `detail` carries the specific reason, e.g. "Token has expired.".
 * - `token_blacklisted`: 403: The JWT was valid but has been revoked.
 * - `account_locked`: 403: A password login (`createToken` or HTTP Basic) for an account that has had 5 failed logins; it unlocks after an hour.
 * - `csrf_failed`: 403: Session-authenticated request with an unsafe method and no valid `X-CSRFToken` header.
 * - `permission_denied`: 403: Authenticated, but the caller's role or ownership does not allow this operation, or the object's state doesn't allow editing or deleting it.
 * - `transition_not_allowed`: 403: The action (`POST /{id}/<action>`) is not available: the object is in the wrong state, a precondition failed, or the caller's role may not perform it.
 * - `not_found`: 404: No such path, or no object with that ID that the caller can see. Objects outside the caller's scope are reported as not found.
 * - `method_not_allowed`: 405: The path exists but does not support this HTTP method. The `Allow` header lists the methods it does support.
 * - `parse_error`: 400: The request body could not be parsed as JSON.
 * - `unsupported_media_type`: 415: The request had a body that was not declared as JSON.
 * - `throttled`: 429: Rate limit exceeded. The `Retry-After` header gives the number of seconds to wait.
 * - `server_error`: 500: Unexpected failure. It has been reported; retrying may succeed.
 * - `as_low_as_unavailable`: 404: None of the merchant's lending programs offers an "as low as" estimate for the amount.
 * - `loan_declined`: 400: An order can't be created for the loan: it was declined or not funded.
 * - `loan_locked`: 400: An order can't be created for the loan: it is locked.
 */
enum ErrorCode: string
{
    /** 401: The route requires authentication and the request carried no credentials. */
    case NotAuthenticated = 'not_authenticated';

    /** 401: Credentials were sent but rejected: unknown, malformed or expired token, wrong username or password, or an inactive user. `detail` carries the specific reason, e.g. "Token has expired.". */
    case AuthenticationFailed = 'authentication_failed';

    /** 403: The JWT was valid but has been revoked. */
    case TokenBlacklisted = 'token_blacklisted';

    /** 403: A password login (`createToken` or HTTP Basic) for an account that has had 5 failed logins; it unlocks after an hour. */
    case AccountLocked = 'account_locked';

    /** 403: Session-authenticated request with an unsafe method and no valid `X-CSRFToken` header. */
    case CsrfFailed = 'csrf_failed';

    /** 403: Authenticated, but the caller's role or ownership does not allow this operation, or the object's state doesn't allow editing or deleting it. */
    case PermissionDenied = 'permission_denied';

    /** 403: The action (`POST /{id}/<action>`) is not available: the object is in the wrong state, a precondition failed, or the caller's role may not perform it. */
    case TransitionNotAllowed = 'transition_not_allowed';

    /** 404: No such path, or no object with that ID that the caller can see. Objects outside the caller's scope are reported as not found. */
    case NotFound = 'not_found';

    /** 405: The path exists but does not support this HTTP method. The `Allow` header lists the methods it does support. */
    case MethodNotAllowed = 'method_not_allowed';

    /** 400: The request body could not be parsed as JSON. */
    case ParseError = 'parse_error';

    /** 415: The request had a body that was not declared as JSON. */
    case UnsupportedMediaType = 'unsupported_media_type';

    /** 429: Rate limit exceeded. The `Retry-After` header gives the number of seconds to wait. */
    case Throttled = 'throttled';

    /** 500: Unexpected failure. It has been reported; retrying may succeed. */
    case ServerError = 'server_error';

    /** 404: None of the merchant's lending programs offers an "as low as" estimate for the amount. */
    case AsLowAsUnavailable = 'as_low_as_unavailable';

    /** 400: An order can't be created for the loan: it was declined or not funded. */
    case LoanDeclined = 'loan_declined';

    /** 400: An order can't be created for the loan: it is locked. */
    case LoanLocked = 'loan_locked';
}
