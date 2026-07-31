<?php

declare(strict_types=1);

namespace StandardCore\Security;

final class AuditLog
{
    public static function write(string $event, array $context = array()): void
    {
        $directory = WP_CONTENT_DIR . '/migration-private/logs';

        if (! is_dir($directory)) {
            wp_mkdir_p($directory);
        }

        if (! is_dir($directory) || ! is_writable($directory)) {
            return;
        }

        $record = array(
            'time'    => gmdate('c'),
            'event'   => sanitize_key($event),
            'context' => self::redact($context),
        );

        file_put_contents(
            $directory . '/standard-migration.jsonl',
            wp_json_encode($record, JSON_UNESCAPED_SLASHES) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
    }

    private static function redact(array $context): array
    {
        foreach ($context as $key => $value) {
            if (preg_match('/pass|secret|token|cookie|salt|email|key/i', (string) $key)) {
                $context[$key] = '[REDACTADO]';
            }
        }

        return $context;
    }
}
