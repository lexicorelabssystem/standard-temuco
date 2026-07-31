<?php

declare(strict_types=1);

namespace StandardCore;

use StandardCore\Admin\Dashboard;
use StandardCore\Admin\ContentEditor;
use StandardCore\Admin\FrontendEditor;
use StandardCore\Admin\Settings;
use StandardCore\Admin\VisualDashboard;
use StandardCore\Fields\EventFields;
use StandardCore\Fields\GalleryFields;
use StandardCore\Fields\InstitutionalFields;
use StandardCore\Fields\PageFields;
use StandardCore\Frontend\Institutional;
use StandardCore\Migration\ImportCommand;
use StandardCore\PostTypes\Event;
use StandardCore\PostTypes\Gallery;
use StandardCore\PostTypes\ManagedContent;
use StandardCore\PostTypes\Slide;
use StandardCore\Taxonomies\Slider;

final class Plugin
{
    public static function boot(): void
    {
        add_action('init', array(self::class, 'registerContentModel'));
        add_action('init', array(ManagedContent::class, 'maybeUpgrade'), 20);
        add_action('init', array(EventFields::class, 'register'));
        add_action('init', array(GalleryFields::class, 'register'));
        add_action('init', array(PageFields::class, 'register'));
        add_action('admin_init', array(InstitutionalFields::class, 'register'));
        add_action('admin_menu', array(Settings::class, 'registerMenu'));
        add_filter('the_content', array(self::class, 'remapLegacyMediaShortcodes'), 8);
        add_action('wp_dashboard_setup', array(Dashboard::class, 'register'));
        ContentEditor::register();
        Institutional::register();
        FrontendEditor::register();
        VisualDashboard::register();

        if (defined('WP_CLI') && WP_CLI) {
            \WP_CLI::add_command('standard migrate', ImportCommand::class);
        }
    }

    public static function registerContentModel(): void
    {
        Event::register();
        Gallery::register();
        ManagedContent::register();
        Slide::register();
        Slider::register();
    }

    public static function remapLegacyMediaShortcodes(string $content): string
    {
        if (! str_contains($content, 'ids=')) return $content;
        return preg_replace_callback(
            '/(\bids=[\'])([0-9,\s]+)([\'])/i',
            static function (array $match): string {
                $mapped = array();
                foreach (preg_split('/\s*,\s*/', $match[2]) as $legacyId) {
                    $attachments = get_posts(array(
                        'post_type' => 'attachment', 'post_status' => 'inherit',
                        'meta_key' => '_standard_legacy_id', 'meta_value' => $legacyId,
                        'posts_per_page' => 1, 'fields' => 'ids',
                    ));
                    if ($attachments) $mapped[] = (int) $attachments[0];
                }
                return $mapped ? $match[1] . implode(',', $mapped) . $match[3] : $match[0];
            },
            $content
        ) ?? $content;
    }
}
