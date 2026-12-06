<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use FilesystemIterator;
use Nette\PhpGenerator\PhpFile;
use Nette\PhpGenerator\PsrPrinter;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;

/**
 * Generates the SDK's typed surface from the OpenAPI document.
 *
 * Every run deletes and rewrites the generated directories, so their
 * contents always match the spec and the generator.
 */
final class Generator
{
    /** Directories under src/ that hold only generated code. */
    public const array OUTPUT_DIRS = ['Enum', 'Model', 'Request', 'Query', 'Resource'];

    public const string CLIENT_FILE = 'PayPossible.php';

    /**
     * @param array<string, array{string, string}> $operationNames operationId → [resource, method]
     * @param array<string, list<string>>          $extensions     resource → traits to mix in
     */
    public function __construct(
        private readonly Spec $spec,
        private readonly array $operationNames,
        private readonly array $extensions = [],
    ) {}

    /**
     * @return array<string, string> path relative to src/ → file contents
     */
    public function generate(): array
    {
        $mapper = new TypeMapper($this->spec);
        $models = new ModelWriter($this->spec, $mapper);
        $requests = new RequestWriter($this->spec, $mapper, $models);
        $resources = new ResourceWriter($this->spec, $mapper, $requests);
        $files = [];

        $responseSchemas = $this->spec->responseSchemaNames();
        $requestSchemas = $this->spec->requestSchemaNames();

        foreach ($requestSchemas as $name) {
            $files['Request/' . $name . '.php'] = $requests->write($name, in_array($name, $responseSchemas, true));
        }
        foreach (array_diff($responseSchemas, $requestSchemas) as $name) {
            $files['Model/' . $name . '.php'] = $models->write($name);
        }

        $byResource = [];
        foreach ($this->spec->operations() as $operation) {
            [$resource, $method] = $this->operationNames[$operation->id]
                ?? throw new RuntimeException(sprintf('Operation %s has no name in tools/Generator/operations.php.', $operation->id));
            $byResource[$resource][] = [$operation, $method];

            if ($operation->queryParams !== []) {
                $files['Query/' . QueryWriter::className($operation) . '.php'] = (new QueryWriter($mapper))->write($operation);
            }
        }
        $stale = array_diff(array_keys($this->operationNames), array_map(static fn(Operation $operation): string => $operation->id, $this->spec->operations()));
        if ($stale !== []) {
            throw new RuntimeException(sprintf('operations.php names operations the spec no longer has: %s.', implode(', ', $stale)));
        }

        $unknown = array_diff(array_keys($this->extensions), array_keys($byResource));
        if ($unknown !== []) {
            throw new RuntimeException(sprintf('extensions.php names resources the spec doesn\'t have: %s.', implode(', ', $unknown)));
        }

        foreach ($byResource as $resource => $operations) {
            $files['Resource/' . ResourceWriter::className($resource) . '.php'] = $resources->write($resource, $operations, $this->extensions[$resource] ?? []);
        }
        $files[self::CLIENT_FILE] = ClientWriter::write(array_keys($byResource));

        foreach ($this->spec->enumNames() as $name) {
            $schema = $this->spec->schema($name);
            $files['Enum/' . $name . '.php'] = EnumWriter::write(
                $name,
                Json::stringList($schema, 'enum', $name),
                Json::optionalString($schema, 'description') ?? '',
                self::stringMap($schema['x-enum-descriptions'] ?? []),
                false,
            );
        }
        foreach ($mapper->inlineEnums() as $name => $enum) {
            $files['Enum/' . $name . '.php'] = EnumWriter::write($name, $enum['values'], $enum['description'], [], $enum['ordering']);
        }

        ksort($files);
        $printer = new PsrPrinter();

        return array_map(static fn(PhpFile $file): string => $printer->printFile($file), $files);
    }

    /**
     * Replaces the generated files under $srcDir.
     *
     * @param array<string, string> $files
     */
    public static function write(string $srcDir, array $files): void
    {
        foreach (self::OUTPUT_DIRS as $dir) {
            self::removeDirectory($srcDir . '/' . $dir);
        }
        @unlink($srcDir . '/' . self::CLIENT_FILE);

        foreach ($files as $path => $contents) {
            $target = $srcDir . '/' . $path;
            $dir = dirname($target);
            if (!is_dir($dir) && !mkdir($dir, 0o777, true) && !is_dir($dir)) {
                throw new RuntimeException(sprintf('Cannot create %s.', $dir));
            }
            if (file_put_contents($target, $contents) === false) {
                throw new RuntimeException(sprintf('Cannot write %s.', $target));
            }
        }
    }

    /**
     * @return array<string, string>
     */
    private static function stringMap(mixed $value): array
    {
        $map = [];
        foreach (Json::map($value, 'x-enum-descriptions') as $key => $item) {
            if (is_string($item)) {
                $map[(string) $key] = $item;
            }
        }

        return $map;
    }

    private static function removeDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $entries = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );
        /** @var SplFileInfo $entry */
        foreach ($entries as $entry) {
            $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
        }
        rmdir($dir);
    }
}
