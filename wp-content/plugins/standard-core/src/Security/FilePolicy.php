<?php

declare(strict_types=1);

namespace StandardCore\Security;

use RuntimeException;

final class FilePolicy
{
    private const REQUIRED = array(
        'manifest.json',
        'posts.jsonl',
        'postmeta.jsonl',
        'terms.jsonl',
        'relationships.jsonl',
        'menus.jsonl',
        'options.json',
        'forms.jsonl',
        'users-map.json',
        'media-manifest.jsonl',
        'redirects.csv',
        'rejected-content.csv',
    );

    /**
     * @return list<string>
     */
    public static function requiredFiles(): array
    {
        return self::REQUIRED;
    }

    public static function resolveBundle(string $bundle): string
    {
        if (str_contains($bundle, "\0") || preg_match('#(^|[\\\\/])\.\.([\\\\/]|$)#', $bundle)) {
            throw new RuntimeException('La ruta del bundle no es válida.');
        }

        $real = realpath($bundle);

        if (false === $real || ! is_dir($real) || is_link($real)) {
            throw new RuntimeException('El bundle no existe, no es un directorio o es un enlace.');
        }

        return rtrim($real, '/\\');
    }

    public static function resolveInside(string $bundle, string $relative): string
    {
        if (
            '' === $relative
            || str_contains($relative, "\0")
            || str_starts_with($relative, '/')
            || str_starts_with($relative, '\\')
            || preg_match('#(^|[\\\\/])\.\.([\\\\/]|$)#', $relative)
        ) {
            throw new RuntimeException('Ruta relativa insegura en el bundle.');
        }

        $candidate = $bundle . DIRECTORY_SEPARATOR . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $relative);
        $real      = realpath($candidate);

        if (false === $real || is_link($real)) {
            throw new RuntimeException('Archivo ausente o enlazado: ' . $relative);
        }

        $prefix = strtolower($bundle . DIRECTORY_SEPARATOR);
        if (! str_starts_with(strtolower($real), $prefix)) {
            throw new RuntimeException('La ruta escapa del bundle: ' . $relative);
        }

        return $real;
    }

    public static function assertHash(string $path, string $expected): void
    {
        if (! preg_match('/^[a-f0-9]{64}$/i', $expected)) {
            throw new RuntimeException('Hash SHA-256 inválido.');
        }

        $actual = hash_file('sha256', $path);
        if (! is_string($actual) || ! hash_equals(strtolower($expected), strtolower($actual))) {
            throw new RuntimeException('Hash SHA-256 no coincide para ' . basename($path));
        }
    }
}
