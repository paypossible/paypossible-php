<?php

declare(strict_types=1);

namespace PayPossible\Tests\Tools\Generator;

use PayPossible\Tools\Generator\ClientWriter;
use PayPossible\Tools\Generator\EnumWriter;
use PayPossible\Tools\Generator\Generator;
use PayPossible\Tools\Generator\ModelWriter;
use PayPossible\Tools\Generator\Naming;
use PayPossible\Tools\Generator\Operation;
use PayPossible\Tools\Generator\QueryWriter;
use PayPossible\Tools\Generator\RequestWriter;
use PayPossible\Tools\Generator\ResourceWriter;
use PayPossible\Tools\Generator\Sensitive;
use PayPossible\Tools\Generator\Spec;
use PayPossible\Tools\Generator\TypeMapper;
use PayPossible\Tools\Generator\Writer;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Runs the generator on the real spec. The committed output's formatting is
 * checked in CI by regenerating and diffing; here we check what it produces.
 */
#[CoversClass(Generator::class)]
#[CoversClass(Spec::class)]
#[CoversClass(Operation::class)]
#[CoversClass(TypeMapper::class)]
#[CoversClass(Naming::class)]
#[CoversClass(Writer::class)]
#[CoversClass(EnumWriter::class)]
#[CoversClass(ModelWriter::class)]
#[CoversClass(RequestWriter::class)]
#[CoversClass(QueryWriter::class)]
#[CoversClass(ResourceWriter::class)]
#[CoversClass(ClientWriter::class)]
#[CoversClass(Sensitive::class)]
final class GeneratorTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../../..';

    /** @var array<string, string>|null */
    private static ?array $files = null;

    public function testGeneratesExactlyTheCommittedFiles(): void
    {
        $committed = [];
        foreach (Generator::OUTPUT_DIRS as $dir) {
            $paths = glob(self::ROOT . '/src/' . $dir . '/*.php');
            foreach ($paths === false ? [] : $paths as $path) {
                $committed[] = $dir . '/' . basename($path);
            }
        }
        $committed[] = Generator::CLIENT_FILE;
        sort($committed);

        self::assertSame($committed, array_keys(self::files()));
    }

    public function testEveryFileCarriesTheGeneratedHeader(): void
    {
        foreach (self::files() as $path => $contents) {
            self::assertStringContainsString(Writer::HEADER, $contents, $path);
        }
    }

    public function testResourceMethodsCoverEveryOperation(): void
    {
        $spec = Spec::fromFile(self::ROOT . '/spec/openapi.json');
        $names = self::operationNames();

        foreach ($spec->operations() as $operation) {
            [$resource, $method] = $names[$operation->id];
            $file = self::files()['Resource/' . ResourceWriter::className($resource) . '.php'];
            self::assertStringContainsString(sprintf('public function %s(', $method), $file, $operation->id);
            self::assertStringContainsString(sprintf('(%s)', $operation->id), $file, $operation->id);
        }
    }

    public function testThrowsListsEachDocumentedErrorWithItsCodes(): void
    {
        self::assertSame([
            'ValidationException field errors; see errors()',
            'AuthenticationException `not_authenticated`, `authentication_failed`',
            'TokenBlacklistedException `token_blacklisted`',
            'AccountLockedException `account_locked`',
            'PermissionDeniedException `csrf_failed`',
            'TransitionNotAllowedException `transition_not_allowed`',
            'NotFoundException `not_found`',
            'ServerException `server_error`',
            'PayPossibleException any other failure, e.g. a network error',
        ], self::throwsOf('Leads', 'ping'));
    }

    public function testThrowsWithoutFieldErrors(): void
    {
        self::assertSame([
            'BadRequestException `loan_declined`, `loan_locked`',
            'AuthenticationException `not_authenticated`, `authentication_failed`',
            'TokenBlacklistedException `token_blacklisted`',
            'AccountLockedException `account_locked`',
            'PermissionDeniedException `csrf_failed`',
            'NotFoundException `not_found`',
            'ServerException `server_error`',
            'PayPossibleException any other failure, e.g. a network error',
        ], self::throwsOf('Loans', 'createOrder'));
    }

    public function testThrowsGroupsCodesOfOneClass(): void
    {
        self::assertSame([
            'ValidationException field errors; see errors()',
            'BadRequestException `parse_error`',
            'NotFoundException `not_found`, `as_low_as_unavailable`',
            'UnsupportedMediaTypeException `unsupported_media_type`',
            'ServerException `server_error`',
            'PayPossibleException any other failure, e.g. a network error',
        ], self::throwsOf('Merchants', 'asLowAs'));
    }

    public function testRedactsExactlyTheSensitiveFields(): void
    {
        $redacted = [];
        foreach (self::files() as $path => $contents) {
            preg_match_all('/Redact::value\(\$this->(\w+)\)/', $contents, $matches);
            foreach ($matches[1] as $property) {
                $redacted[] = basename($path, '.php') . '.' . $property;
            }
        }
        sort($redacted);

        self::assertSame([
            'BankAccount.accountNumber',
            'BankAccountInput.accountNumber',
            'DebitCardInput.cvv',
            'DebitCardInput.number',
            'DebitCardInput.token',
            'LeadDetail.appUrl',
            'LeadDetail.token',
            'LeadDetailWithTask.appUrl',
            'LeadDetailWithTask.token',
            'NewPersonalInput.password',
            'NewPersonalInput.ssn',
            'OTPToken.token',
            'OTPVerify.code',
            'OfferDetail.applyUrl',
            'OfferDetailWithTask.applyUrl',
            'OrderDetail.orderUrl',
            'OrderDetailWithTask.orderUrl',
            'PasswordInput.password',
            'Personal.ssn',
            'PersonalInput.password',
            'PersonalInput.ssn',
            'SDKCallbackInput.token',
            'Token.token',
            'TokenCreate.password',
            'TokenInput.token',
            'UserCreate.password',
            'UserReplace.currentPassword',
            'UserReplace.password',
            'UserUpdate.currentPassword',
            'UserUpdate.password',
            'ValidateOTPInput.code',
        ], $redacted);
    }

    public function testTasksResourceMixesInTaskWaiting(): void
    {
        self::assertStringContainsString('use WaitsForTasks;', self::files()['Resource/Tasks.php']);
    }

    public function testExtensionForUnknownResourceFails(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('nonexistent');

        (new Generator(Spec::fromFile(self::ROOT . '/spec/openapi.json'), self::operationNames(), ['nonexistent' => ['Some\\Trait']]))->generate();
    }

    public function testUnmappedOperationFails(): void
    {
        $names = self::operationNames();
        unset($names['getTask']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('getTask');

        (new Generator(Spec::fromFile(self::ROOT . '/spec/openapi.json'), $names))->generate();
    }

    public function testStaleMappingFails(): void
    {
        $names = self::operationNames() + ['removedOperation' => ['tasks', 'removed']];

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('removedOperation');

        (new Generator(Spec::fromFile(self::ROOT . '/spec/openapi.json'), $names))->generate();
    }

    /**
     * The `@throws` tags of a generated resource method, without the tag.
     *
     * @return list<string>
     */
    private static function throwsOf(string $resource, string $method): array
    {
        $file = self::files()['Resource/' . $resource . '.php'];
        $pattern = sprintf('~/\*\*((?:(?!\*/).)*)\*/\s*public function %s\(~s', preg_quote($method, '~'));
        self::assertSame(1, preg_match($pattern, $file, $docblock), sprintf('%s::%s not found.', $resource, $method));
        preg_match_all('~@throws (.+)$~m', $docblock[1], $matches);

        return array_map(trim(...), $matches[1]);
    }

    /**
     * @return array<string, string>
     */
    private static function files(): array
    {
        return self::$files ??= (new Generator(Spec::fromFile(self::ROOT . '/spec/openapi.json'), self::operationNames(), self::extensions()))->generate();
    }

    /**
     * @return array<string, list<string>>
     */
    private static function extensions(): array
    {
        /** @var array<string, list<string>> */
        return require self::ROOT . '/tools/Generator/extensions.php';
    }

    /**
     * @return array<string, array{string, string}>
     */
    private static function operationNames(): array
    {
        /** @var array<string, array{string, string}> */
        return require self::ROOT . '/tools/Generator/operations.php';
    }
}
