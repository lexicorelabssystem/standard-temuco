<?php
/**
 * Plugin Name: Standard Core
 * Description: Tipos de contenido, configuración institucional e importación segura para Escuela Standard.
 * Version: 1.5.2
 * Requires at least: 7.0
 * Requires PHP: 8.1
 * Author: Escuela Standard
 * License: GPL-2.0-or-later
 * Text Domain: standard-core
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

define('STANDARD_CORE_VERSION', '1.5.2');
define('STANDARD_CORE_FILE', __FILE__);
define('STANDARD_CORE_DIR', plugin_dir_path(__FILE__));

spl_autoload_register(
    static function (string $class): void {
        $prefix = 'StandardCore\\';

        if (! str_starts_with($class, $prefix)) {
            return;
        }

        $relative = substr($class, strlen($prefix));
        $path     = STANDARD_CORE_DIR . 'src/' . str_replace('\\', '/', $relative) . '.php';

        if (is_readable($path)) {
            require_once $path;
        }
    }
);

register_activation_hook(
    __FILE__,
    static function (): void {
        StandardCore\Admin\Capabilities::activate();
        StandardCore\Plugin::registerContentModel();
        StandardCore\PostTypes\ManagedContent::installDefaults();
        flush_rewrite_rules();
    }
);

register_deactivation_hook(
    __FILE__,
    static function (): void {
        flush_rewrite_rules();
    }
);

StandardCore\Plugin::boot();
