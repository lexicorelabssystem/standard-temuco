<?php

declare(strict_types=1);

if (! defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('standard_migration_last_report');

$role = get_role('administrator');
if ($role) {
    foreach (array('manage_standard_settings', 'run_standard_migration', 'view_standard_audit') as $capability) {
        $role->remove_cap($capability);
    }
}

// El contenido institucional, el mapa de IDs y los ajustes no se borran automáticamente.
