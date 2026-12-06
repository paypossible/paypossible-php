<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use Nette\PhpGenerator\Literal;
use Nette\PhpGenerator\PhpFile;
use PayPossible\Auth\Credentials;
use PayPossible\ClientOptions;
use PayPossible\Http\Transport;

/**
 * Writes the `PayPossible` entry class, with one property per resource.
 */
final class ClientWriter
{
    /**
     * @param list<string> $resources resource property names, e.g. "leads"
     */
    public static function write(array $resources): PhpFile
    {
        [$file, $namespace] = Writer::file('PayPossible');
        $class = $namespace->addClass('PayPossible');
        $class->setFinal();
        $class->addComment(implode("\n", [
            'The PayPossible V2 API client.',
            '',
            '    $paypossible = new PayPossible(new TokenAuth($token));',
            '    $lead = $paypossible->leads->get($id);',
            '',
            'Pass ClientOptions to use staging, your own PSR-18 HTTP client, or to add',
            'your application to the User-Agent.',
        ]));

        $uses = [Credentials::class, ClientOptions::class, Transport::class];
        $assignments = ['$transport = new Transport($credentials, $options);', ''];
        foreach ($resources as $resource) {
            $resourceClass = 'PayPossible\Resource\\' . ResourceWriter::className($resource);
            $uses[] = $resourceClass;
            $class->addProperty($resource)->setPublic()->setReadOnly()->setType($resourceClass);
            $assignments[] = sprintf('$this->%s = new %s($transport);', $resource, ResourceWriter::className($resource));
        }
        Writer::import($namespace, $uses);

        $constructor = $class->addMethod('__construct');
        $constructor->addParameter('credentials')->setType(Credentials::class);
        $constructor->addParameter('options')->setType(ClientOptions::class)->setDefaultValue(new Literal('new ClientOptions()'));
        $constructor->setBody(implode("\n", $assignments));

        return $file;
    }
}
