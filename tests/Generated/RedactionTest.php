<?php

declare(strict_types=1);

namespace PayPossible\Tests\Generated;

use PayPossible\Http\JsonEncoder;
use PayPossible\Model\OrderDetail;
use PayPossible\Model\Personal;
use PayPossible\Request\DebitCardInput;
use PayPossible\Request\TokenCreate;
use PayPossible\Request\UserUpdate;
use PayPossible\Support\Omit;
use PayPossible\Tests\Fixtures\SpecExamples;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Personal::class)]
#[CoversClass(OrderDetail::class)]
#[CoversClass(TokenCreate::class)]
#[CoversClass(DebitCardInput::class)]
#[CoversClass(UserUpdate::class)]
final class RedactionTest extends TestCase
{
    public function testModelHidesSsnButShowsOtherFields(): void
    {
        $personal = Personal::fromArray([
            'first_name' => 'Ann', 'last_name' => 'Lee', 'email' => 'ann@example.com', 'phone' => null, 'dob' => null,
            'ssn' => '123456789', 'has_ssn' => true, 'driver_license' => null, 'license_state' => null,
            'active_military' => null, 'military_veteran' => null, 'education_level' => null,
        ]);

        $output = self::dump($personal);

        self::assertStringNotContainsString('123456789', $output);
        self::assertStringContainsString('[redacted]', $output);
        self::assertStringContainsString('ann@example.com', $output);
        self::assertSame('123456789', $personal->ssn);
    }

    public function testModelHidesLoginTokenUrl(): void
    {
        $order = OrderDetail::fromArray(SpecExamples::response('getOrder', 200));
        self::assertNotNull($order->orderUrl);

        self::assertStringNotContainsString($order->orderUrl, self::dump($order));
    }

    public function testRequestHidesPasswordInDumpButSendsIt(): void
    {
        $login = new TokenCreate('ann@example.com', 'correct horse battery staple');

        self::assertStringNotContainsString('correct horse', self::dump($login));
        self::assertStringContainsString('ann@example.com', self::dump($login));
        self::assertStringContainsString('correct horse battery staple', JsonEncoder::encode($login));
    }

    public function testRequestHidesCardData(): void
    {
        $card = new DebitCardInput(number: '4111111111111111', expiryMonth: 12, expiryYear: 2030, cvv: '987');

        $output = self::dump($card);

        self::assertStringNotContainsString('4111111111111111', $output);
        self::assertStringNotContainsString('987', $output);
        self::assertStringContainsString('2030', $output);
    }

    public function testNullAndOmittedSecretsStayVisible(): void
    {
        $update = new UserUpdate(password: null);

        self::assertNull($update->__debugInfo()['password']);
        self::assertSame(Omit::Value, $update->__debugInfo()['currentPassword']);
    }

    private static function dump(object $value): string
    {
        ob_start();
        var_dump($value);
        $dump = (string) ob_get_clean();

        return $dump . print_r($value, true);
    }
}
