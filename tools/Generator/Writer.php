<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use Nette\PhpGenerator\PhpFile;
use Nette\PhpGenerator\PhpNamespace;

/**
 * Shared helpers for building generated files.
 */
final class Writer
{
    public const string HEADER = 'Generated from spec/openapi.json by `composer generate`. Do not edit.';

    /**
     * @return array{PhpFile, PhpNamespace}
     */
    public static function file(string $namespace): array
    {
        $file = new PhpFile();
        $file->addComment(self::HEADER);
        $file->setStrictTypes();

        return [$file, $file->addNamespace($namespace)];
    }

    /**
     * @param list<string> $classes
     */
    public static function import(PhpNamespace $namespace, array $classes): void
    {
        foreach ($classes as $class) {
            $position = strrpos($class, '\\');
            $classNamespace = $position === false ? '' : substr($class, 0, $position);
            if ($classNamespace !== $namespace->getName()) {
                $namespace->addUse($class);
            }
        }
    }

    /**
     * Makes spec text safe inside a docblock.
     */
    public static function doc(string $text): string
    {
        return trim(str_replace('*/', '*\/', $text));
    }

    /**
     * A field's type for PHPDoc: its doc type, or its native type with short class names.
     */
    public static function docType(Field $field): string
    {
        if ($field->docType !== null) {
            return $field->docType;
        }

        $nullable = str_starts_with($field->type, '?');
        $parts = array_map(TypeMapper::short(...), explode('|', ltrim($field->type, '?')));

        return ($nullable ? '?' : '') . implode('|', $parts);
    }

    /**
     * `@param` lines for a constructor.
     *
     * @param list<Field> $fields
     */
    public static function paramDocs(array $fields): string
    {
        $lines = [];
        foreach ($fields as $field) {
            $lines[] = rtrim(sprintf('@param %s $%s %s', self::docType($field), $field->name, self::doc($field->description)));
        }

        return implode("\n", $lines);
    }
}
