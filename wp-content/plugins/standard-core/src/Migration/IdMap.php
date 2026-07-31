<?php

declare(strict_types=1);

namespace StandardCore\Migration;

final class IdMap
{
    private const OPTION = 'standard_migration_id_map';

    /** @var array<string, array<string, int>> */
    private array $map;

    public function __construct()
    {
        $stored    = get_option(self::OPTION, array());
        $this->map = is_array($stored) ? $stored : array();
    }

    public function get(string $entity, string $legacyId): ?int
    {
        $value = $this->map[$entity][$legacyId] ?? null;
        return is_numeric($value) ? (int) $value : null;
    }

    public function set(string $entity, string $legacyId, int $newId): void
    {
        $this->map[$entity][$legacyId] = $newId;
        update_option(self::OPTION, $this->map, false);
    }

    public function all(): array
    {
        return $this->map;
    }
}
