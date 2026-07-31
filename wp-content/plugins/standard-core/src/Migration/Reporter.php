<?php

declare(strict_types=1);

namespace StandardCore\Migration;

use StandardCore\Security\AuditLog;

final class Reporter
{
    /** @var array<string, int> */
    private array $counts = array();

    public function increment(string $key, int $amount = 1): void
    {
        $this->counts[$key] = ($this->counts[$key] ?? 0) + $amount;
    }

    public function counts(): array
    {
        return $this->counts;
    }

    public function persist(string $mode): void
    {
        update_option(
            'standard_migration_last_report',
            array('time' => gmdate('c'), 'mode' => $mode, 'counts' => $this->counts),
            false
        );
        AuditLog::write('migration_' . $mode, array('counts' => $this->counts));
    }
}
