<?php

declare(strict_types=1);

namespace PayPossible\Auth;

use Closure;
use InvalidArgumentException;
use PayPossible\ClientOptions;
use PayPossible\Exception\ApiException;
use PayPossible\Exception\AuthenticationException;
use PayPossible\Exception\BadRequestException;
use PayPossible\Exception\PayPossibleException;
use PayPossible\Exception\PermissionDeniedException;
use PayPossible\Http\Transport;
use PayPossible\Request\OTPVerify;
use PayPossible\Request\TokenCreate;
use PayPossible\Request\TokenInput;
use PayPossible\Resource\Otp;
use PayPossible\Resource\Tokens;
use Psr\Clock\ClockInterface;
use Psr\Http\Message\RequestInterface;

/**
 * JSON Web Token authentication: `Authorization: JWT <token>`, renewed
 * automatically.
 *
 *     $auth = JwtAuth::login('ann@example.com', $password, $options, onRefresh: $store->save(...));
 *     $paypossible = new PayPossible($auth, $options);
 *
 * A JWT lasts an hour and can be refreshed for seven days after the login
 * that issued it. The token is refreshed shortly before it expires, and once
 * more if the API still rejects it as expired. Each new token is passed to
 * $onRefresh so it can be stored. When the API refuses a refresh (e.g. after
 * seven days) the token is kept, requests go on with it, and the API's
 * authentication error surfaces from the request; lastRefreshError() says
 * why the refresh failed.
 *
 * Login and refresh calls go out without credentials, on the same options.
 */
final class JwtAuth implements RefreshableCredentials
{
    /** A token can be refreshed for this long after the login that issued it. */
    public const int REFRESH_WINDOW = 7 * 24 * 60 * 60;

    private string $token;

    private JwtClaims $claims;

    private bool $refreshable = true;

    private ?ApiException $lastRefreshError = null;

    private readonly Tokens $tokens;

    private readonly ClockInterface $clock;

    /** @var (Closure(string): void)|null */
    private readonly ?Closure $onRefresh;

    /**
     * @param string                     $token         a JWT from createToken, verifyOtp or a previous refresh
     * @param ClientOptions              $options       the same options as the client's, so refreshes reach the same API
     * @param (callable(string): void)|null $onRefresh  called with each new token
     * @param int                        $refreshLeeway refresh when the token expires within this many seconds
     *
     * @throws InvalidArgumentException when the token is empty or contains whitespace or control characters
     */
    public function __construct(
        string $token,
        ClientOptions $options = new ClientOptions(),
        ?callable $onRefresh = null,
        private readonly int $refreshLeeway = 300,
    ) {
        $this->setToken($token);
        $transport = new Transport(new Anonymous(), $options);
        $this->tokens = new Tokens($transport);
        $this->clock = $transport->clock();
        $this->onRefresh = $onRefresh === null ? null : $onRefresh(...);
    }

    /**
     * Logs in with a username (or email address) and password (createToken).
     *
     * @param (callable(string): void)|null $onRefresh
     *
     * @throws PayPossibleException e.g. a ValidationException for wrong credentials, or
     *                              AccountLockedException after five failed logins
     */
    public static function login(
        string $username,
        string $password,
        ClientOptions $options = new ClientOptions(),
        ?callable $onRefresh = null,
        int $refreshLeeway = 300,
    ): self {
        $tokens = new Tokens(new Transport(new Anonymous(), $options));
        $token = $tokens->create(new TokenCreate($username, $password))->token;

        return new self($token, $options, $onRefresh, $refreshLeeway);
    }

    /**
     * Logs in with a one-time passcode (verifyOtp). Request the passcode first
     * with createOtp, as an anonymous caller.
     *
     * @param string                        $otpId the passcode's id, from createOtp
     * @param string                        $code  the 6-digit code the user received
     * @param (callable(string): void)|null $onRefresh
     *
     * @throws PayPossibleException e.g. a ValidationException for a wrong or expired code
     */
    public static function fromOtp(
        string $otpId,
        string $code,
        ClientOptions $options = new ClientOptions(),
        ?callable $onRefresh = null,
        int $refreshLeeway = 300,
    ): self {
        $otp = new Otp(new Transport(new Anonymous(), $options));
        $token = $otp->verify($otpId, new OTPVerify($code))->token;

        return new self($token, $options, $onRefresh, $refreshLeeway);
    }

    public function authenticate(RequestInterface $request): RequestInterface
    {
        if ($this->isDueForRefresh()) {
            $this->tryRefresh();
        }

        return $request->withHeader('Authorization', 'JWT ' . $this->token);
    }

    public function refresh(): bool
    {
        if (!$this->refreshable || !$this->withinRefreshWindow()) {
            return false;
        }

        return $this->tryRefresh();
    }

    /**
     * The current token, e.g. to store it.
     */
    public function token(): string
    {
        return $this->token;
    }

    /**
     * Why the API last refused a refresh, e.g. a ValidationException with
     * `refresh_expired` on `token`; null when no refresh has failed.
     */
    public function lastRefreshError(): ?ApiException
    {
        return $this->lastRefreshError;
    }

    /**
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'token' => '[redacted]',
            'expiresAt' => $this->claims->expiresAt,
            'refreshable' => $this->refreshable,
        ];
    }

    private function isDueForRefresh(): bool
    {
        return $this->refreshable
            && $this->claims->expiresAt !== null
            && $this->now() >= $this->claims->expiresAt - $this->refreshLeeway
            && $this->withinRefreshWindow();
    }

    private function withinRefreshWindow(): bool
    {
        return $this->claims->originalIssuedAt === null
            || $this->now() < $this->claims->originalIssuedAt + self::REFRESH_WINDOW;
    }

    private function tryRefresh(): bool
    {
        try {
            $token = $this->tokens->refresh(new TokenInput($this->token))->token;
        } catch (BadRequestException|AuthenticationException|PermissionDeniedException $e) {
            $this->refreshable = false;
            $this->lastRefreshError = $e;

            return false;
        }

        $this->setToken($token);
        if ($this->onRefresh !== null) {
            ($this->onRefresh)($token);
        }

        return true;
    }

    private function setToken(string $token): void
    {
        if ($token === '' || preg_match('/[\s\x00-\x1F\x7F]/', $token) === 1) {
            throw new InvalidArgumentException('A JWT must be non-empty and contain no whitespace or control characters.');
        }

        $this->token = $token;
        $this->claims = JwtClaims::fromToken($token);
    }

    private function now(): int
    {
        return $this->clock->now()->getTimestamp();
    }
}
