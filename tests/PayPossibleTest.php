<?php

declare(strict_types=1);

namespace PayPossible\Tests;

use Nyholm\Psr7\Factory\Psr17Factory;
use PayPossible\Auth\TokenAuth;
use PayPossible\ClientOptions;
use PayPossible\PayPossible;
use PayPossible\Tests\Fixtures\Http;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use ReflectionClass;
use ReflectionNamedType;

#[CoversClass(PayPossible::class)]
final class PayPossibleTest extends TestCase
{
    public function testExposesEveryResource(): void
    {
        $resourceClasses = array_map(
            static fn(string $path): string => 'PayPossible\Resource\\' . basename($path, '.php'),
            self::glob(dirname(__DIR__) . '/src/Resource/*.php'),
        );

        $exposed = [];
        foreach ((new ReflectionClass(PayPossible::class))->getProperties() as $property) {
            $type = $property->getType();
            self::assertInstanceOf(ReflectionNamedType::class, $type);
            self::assertTrue($property->isPublic() && $property->isReadOnly(), $property->getName());
            $exposed[] = $type->getName();
        }

        sort($resourceClasses);
        sort($exposed);
        self::assertSame($resourceClasses, $exposed);
    }

    public function testResourcesShareTheConfiguredTransport(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, ['id' => 't1', 'state' => 'queued', 'progress' => null]));
        $factory = new Psr17Factory();

        $task = (new PayPossible(new TokenAuth('abc'), new ClientOptions(Http::BASE_URI, $client, $factory, $factory)))->tasks->get('t1');

        self::assertSame('t1', $task->id);
        $request = $client->getLastRequest();
        self::assertInstanceOf(RequestInterface::class, $request);
        self::assertSame('https://api.test/api/v2/tasks/t1', (string) $request->getUri());
        self::assertSame('Token abc', $request->getHeaderLine('Authorization'));
    }

    /**
     * @return list<string>
     */
    private static function glob(string $pattern): array
    {
        $paths = glob($pattern);

        return $paths === false ? [] : $paths;
    }
}
