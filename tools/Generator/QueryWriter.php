<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use Nette\PhpGenerator\PhpFile;

/**
 * Writes list query objects: every filter optional, null meaning "not sent".
 */
final class QueryWriter
{
    public function __construct(private readonly TypeMapper $mapper) {}

    public static function className(Operation $operation): string
    {
        return Naming::pascal($operation->id) . 'Query';
    }

    public function write(Operation $operation): PhpFile
    {
        $fields = [];
        foreach ($operation->queryParams as $parameter) {
            $fields[] = $this->mapper->queryField($operation->id, $parameter);
        }
        Naming::assertUnique(array_map(static fn(Field $field): string => $field->name, $fields), $operation->id);

        [$file, $namespace] = Writer::file(TypeMapper::QUERY_NS);
        $class = $namespace->addClass(self::className($operation));
        $class->setFinal()->setReadOnly();
        $class->addComment(sprintf('Filters, ordering and paging for %s (`%s %s`).', $operation->id, $operation->method, $operation->path));

        $uses = [];
        foreach ($fields as $field) {
            array_push($uses, ...$field->uses);
        }
        Writer::import($namespace, array_values(array_unique($uses)));

        $constructor = $class->addMethod('__construct');
        $constructor->addComment(Writer::paramDocs($fields));
        foreach ($fields as $field) {
            $constructor->addPromotedParameter($field->name)->setType($field->type)->setDefaultValue(null);
        }

        $toArray = $class->addMethod('toArray')->setReturnType('array');
        $toArray->addComment('@return array<string, mixed> query parameters; null values are not sent');
        $lines = ['return ['];
        foreach ($fields as $field) {
            $lines[] = sprintf("    '%s' => %s,", $field->key, $field->serialize);
        }
        $lines[] = '];';
        $toArray->setBody(implode("\n", $lines));

        return $file;
    }
}
