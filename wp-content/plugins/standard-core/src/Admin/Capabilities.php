<?php

declare(strict_types=1);

namespace StandardCore\Admin;

final class Capabilities
{
    public static function activate(): void
    {
        $role = get_role('administrator');

        if (! $role) {
            return;
        }

        foreach (array('manage_standard_settings', 'run_standard_migration', 'view_standard_audit') as $capability) {
            $role->add_cap($capability);
        }
    }
}
