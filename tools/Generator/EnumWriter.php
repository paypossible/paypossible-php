<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use Nette\PhpGenerator\PhpFile;

/**
 * Writes backed string enums.
 */
final class EnumWriter
{
    /**
     * @param list<string>          $values
     * @param array<string, string> $caseDescriptions value → description
     */
    public static function write(string $name, array $values, string $description, array $caseDescriptions, bool $ordering): PhpFile
    {
        [$file, $namespace] = Writer::file(TypeMapper::ENUM_NS);
        $enum = $namespace->addEnum($name);
        $enum->setType('string');
        if ($description !== '') {
            $enum->addComment(Writer::doc($description));
        }

        $cases = [];
        foreach ($values as $value) {
            $case = $ordering ? Naming::orderingCase($value) : Naming::enumCase($value);
            $cases[] = $case;
            $enumCase = $enum->addCase($case, $value);

            $caseDescription = $caseDescriptions[$value] ?? null;
            if ($caseDescription !== null && $caseDescription !== '' && $caseDescription !== $value) {
                $enumCase->addComment(Writer::doc($caseDescription));
            }
        }
        Naming::assertUnique($cases, $name);

        return $file;
    }
}
