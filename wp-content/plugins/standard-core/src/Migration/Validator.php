<?php

declare(strict_types=1);

namespace StandardCore\Migration;

use JsonException;
use RuntimeException;
use StandardCore\Security\FilePolicy;

final class Validator
{
    /**
     * @return array<string, mixed>
     */
    public function validateBundle(string $bundle): array
    {
        $root = FilePolicy::resolveBundle($bundle);

        foreach (FilePolicy::requiredFiles() as $relative) {
            FilePolicy::resolveInside($root, $relative);
        }

        $manifestPath = FilePolicy::resolveInside($root, 'manifest.json');
        $manifest     = $this->decode((string) file_get_contents($manifestPath), 'manifest.json');

        if ('SANITIZED_MIGRATION_BUNDLE' !== ($manifest['bundle_type'] ?? null)) {
            throw new RuntimeException('Tipo de bundle inesperado.');
        }

        $security = $manifest['security'] ?? array();
        foreach (array('legacy_code_included', 'sql_imported', 'remote_downloads', 'unknown_admins_included') as $flag) {
            if (false !== ($security[$flag] ?? null)) {
                throw new RuntimeException('El manifiesto no cumple la política: ' . $flag);
            }
        }

        foreach (($manifest['files'] ?? array()) as $file) {
            if (! is_array($file) || empty($file['path']) || empty($file['sha256'])) {
                throw new RuntimeException('Entrada de checksum inválida.');
            }

            $path = FilePolicy::resolveInside($root, (string) $file['path']);
            FilePolicy::assertHash($path, (string) $file['sha256']);
        }

        foreach (array('posts.jsonl', 'postmeta.jsonl', 'terms.jsonl', 'relationships.jsonl', 'menus.jsonl', 'forms.jsonl', 'media-manifest.jsonl') as $file) {
            foreach ($this->jsonLines(FilePolicy::resolveInside($root, $file)) as $unused) {
                // Iterar valida cada línea sin retener el archivo completo.
            }
        }

        return array('root' => $root, 'manifest' => $manifest);
    }

    /**
     * @return \Generator<int, array<string, mixed>>
     */
    public function jsonLines(string $path): \Generator
    {
        $handle = fopen($path, 'rb');
        if (false === $handle) {
            throw new RuntimeException('No se pudo abrir ' . basename($path));
        }

        try {
            $lineNumber = 0;
            while (false !== ($line = fgets($handle))) {
                ++$lineNumber;
                if ('' === trim($line)) {
                    continue;
                }

                yield $this->decode($line, basename($path) . ':' . $lineNumber);
            }
        } finally {
            fclose($handle);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function decode(string $json, string $source): array
    {
        try {
            $value = json_decode($json, true, 64, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('JSON inválido en ' . $source, 0, $exception);
        }

        if (! is_array($value)) {
            throw new RuntimeException('Se esperaba un objeto JSON en ' . $source);
        }

        return $value;
    }
}
