<?php

declare(strict_types=1);

namespace StandardCore\Migration;

use RuntimeException;
use StandardCore\Fields\InstitutionalFields;
use StandardCore\Security\AuditLog;
use StandardCore\Security\FilePolicy;
use WP_CLI;

/**
 * Importa exclusivamente un SANITIZED_MIGRATION_BUNDLE validado.
 */
final class ImportCommand
{
    private Validator $validator;
    private Sanitizer $sanitizer;

    public function __construct()
    {
        $this->validator = new Validator();
        $this->sanitizer = new Sanitizer();
    }

    /**
     * Ejecuta dry-run, importaciÃ³n o verificaciÃ³n.
     *
     * ## OPTIONS
     *
     * [--bundle=<path>]
     * : Ruta local absoluta al bundle sanitizado.
     *
     * [--dry-run]
     * : Valida sin escribir en la base de datos.
     *
     * [--execute]
     * : Ejecuta la importaciÃ³n. Requiere --author.
     *
     * [--verify]
     * : Verifica el Ãºltimo resultado y, si se entrega --bundle, lo compara.
     *
     * [--author=<id>]
     * : ID de una cuenta nueva y legÃ­tima a la que asignar el contenido.
     *
     * ## EXAMPLES
     *
     *     wp standard migrate --bundle="C:\ruta\bundle" --dry-run
     *     wp standard migrate --bundle="C:\ruta\bundle" --execute --author=2
     *     wp standard migrate --bundle="C:\ruta\bundle" --verify
     *
     * @when after_wp_load
     */
    public function __invoke(array $args, array $assocArgs): void
    {
        unset($args);
        $modes = array_filter(
            array(
                'dry-run' => isset($assocArgs['dry-run']),
                'execute' => isset($assocArgs['execute']),
                'verify'  => isset($assocArgs['verify']),
            )
        );

        if (1 !== count($modes)) {
            WP_CLI::error('Indique exactamente uno: --dry-run, --execute o --verify.');
        }

        $mode = (string) array_key_first($modes);
        if ('verify' === $mode) {
            $this->verify(isset($assocArgs['bundle']) ? (string) $assocArgs['bundle'] : null);
            return;
        }

        if (empty($assocArgs['bundle'])) {
            WP_CLI::error('--bundle es obligatorio.');
        }

        try {
            $validated = $this->validator->validateBundle((string) $assocArgs['bundle']);
            if ('dry-run' === $mode) {
                $this->dryRun($validated);
                return;
            }

            $author = isset($assocArgs['author']) ? absint($assocArgs['author']) : 0;
            if ($author < 1 || ! get_user_by('id', $author)) {
                WP_CLI::error('--author debe identificar una cuenta nueva existente.');
            }

            if (! user_can($author, 'edit_posts')) {
                WP_CLI::error('La cuenta indicada no puede editar publicaciones.');
            }

            $this->execute($validated, $author);
        } catch (\Throwable $exception) {
            AuditLog::write('migration_failed', array('type' => get_class($exception)));
            WP_CLI::error($exception->getMessage());
        }
    }

    /**
     * @param array{root:string,manifest:array<string,mixed>} $validated
     */
    private function dryRun(array $validated): void
    {
        $root   = $validated['root'];
        $report = new Reporter();

        foreach (
            array(
                'posts'         => 'posts.jsonl',
                'postmeta'      => 'postmeta.jsonl',
                'terms'         => 'terms.jsonl',
                'relationships' => 'relationships.jsonl',
                'menus'         => 'menus.jsonl',
                'forms'         => 'forms.jsonl',
                'media'         => 'media-manifest.jsonl',
            ) as $key => $file
        ) {
            foreach ($this->validator->jsonLines(FilePolicy::resolveInside($root, $file)) as $row) {
                $report->increment($key);
                if ('posts' === $key) {
                    $this->sanitizer->postType((string) ($row['post_type'] ?? ''));
                    $this->sanitizer->status((string) ($row['status'] ?? ''));
                    $this->sanitizer->content((string) ($row['content'] ?? ''));
                }
                if ('media' === $key && 'ALLOW' === ($row['decision'] ?? null)) {
                    $path = FilePolicy::resolveInside($root, (string) $row['target_relative_path']);
                    FilePolicy::assertHash($path, (string) $row['target_sha256']);
                    $report->increment('media_allowed');
                }
                if ('postmeta' === $key && 'REVIEW_BEFORE_IMPORT' === ($row['decision'] ?? null)) {
                    $report->increment('postmeta_review_skipped');
                }
            }
        }

        $options = $this->readJson(FilePolicy::resolveInside($root, 'options.json'));
        foreach ($options as $option) {
            $report->increment('options');
            if ('REVIEW_SERIALIZED_BEFORE_IMPORT' === ($option['decision'] ?? null)) {
                $report->increment('options_review_skipped');
            }
        }

        AuditLog::write('migration_dry_run', array('counts' => $report->counts()));
        WP_CLI::log(wp_json_encode($report->counts(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        WP_CLI::success('Dry-run vÃ¡lido. No se escribiÃ³ contenido.');
    }

    /**
     * @param array{root:string,manifest:array<string,mixed>} $validated
     */
    private function execute(array $validated, int $author): void
    {
        global $wpdb;

        $root     = $validated['root'];
        $idMap    = new IdMap();
        $report   = new Reporter();
        $started  = false;

        try {
            $wpdb->query('START TRANSACTION');
            $started = true;

            $this->importTerms($root, $idMap, $report);
            $this->importMedia($root, $author, $idMap, $report);
            $this->importPosts($root, $author, $idMap, $report);
            $this->importPostMeta($root, $idMap, $report);
            $this->importRelationships($root, $idMap, $report);
            $this->importForms($root, $author, $idMap, $report);
            $this->importMenus($root, $idMap, $report);
            $this->importOptions($root, $report);

            $wpdb->query('COMMIT');
            $started = false;
            $report->persist('execute');
            WP_CLI::log(wp_json_encode($report->counts(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            WP_CLI::success('ImportaciÃ³n completada. Ejecute --verify.');
        } catch (\Throwable $exception) {
            if ($started) {
                $wpdb->query('ROLLBACK');
            }
            throw $exception;
        }
    }

    private function importTerms(string $root, IdMap $idMap, Reporter $report): void
    {
        foreach ($this->validator->jsonLines(FilePolicy::resolveInside($root, 'terms.jsonl')) as $row) {
            $legacyId = (string) ($row['legacy_term_id'] ?? '');
            $taxonomy = sanitize_key((string) ($row['taxonomy'] ?? ''));
            $slug     = sanitize_title((string) ($row['slug'] ?? ''));

            if ('' === $legacyId || '' === $taxonomy || '' === $slug || ! taxonomy_exists($taxonomy)) {
                $report->increment('terms_skipped');
                continue;
            }

            if ($idMap->get('term', $legacyId)) {
                $report->increment('terms_existing');
                continue;
            }

            $existing = get_term_by('slug', $slug, $taxonomy);
            if ($existing instanceof \WP_Term) {
                $idMap->set('term', $legacyId, $existing->term_id);
                $report->increment('terms_existing');
                continue;
            }

            $result = wp_insert_term(
                sanitize_text_field((string) ($row['name'] ?? $slug)),
                $taxonomy,
                array('slug' => $slug)
            );
            if (is_wp_error($result)) {
                throw new RuntimeException($result->get_error_message());
            }

            $idMap->set('term', $legacyId, (int) $result['term_id']);
            $report->increment('terms_created');
        }
    }

    private function importPosts(string $root, int $author, IdMap $idMap, Reporter $report): void
    {
        foreach ($this->validator->jsonLines(FilePolicy::resolveInside($root, 'posts.jsonl')) as $row) {
            $legacyId = (string) ($row['legacy_id'] ?? '');
            $postType = $this->sanitizer->postType((string) ($row['post_type'] ?? ''));

            if ('attachment' === $postType) {
                continue;
            }
            if ($idMap->get('post', $legacyId)) {
                $report->increment('posts_existing');
                continue;
            }

            $parent = $idMap->get('post', (string) ($row['parent_legacy_id'] ?? '0')) ?? 0;
            $postId = wp_insert_post(
                array(
                    'post_type'      => $postType,
                    'post_status'    => $this->sanitizer->status((string) $row['status']),
                    'post_title'     => sanitize_text_field((string) $row['title']),
                    'post_name'      => sanitize_title((string) $row['slug']),
                    'post_content'   => $this->remapContentMedia($this->sanitizer->content((string) $row['content']), $idMap),
                    'post_excerpt'   => $this->sanitizer->content((string) $row['excerpt']),
                    'post_date'      => sanitize_text_field((string) $row['date']),
                    'post_date_gmt'  => sanitize_text_field((string) $row['date_gmt']),
                    'post_author'    => $author,
                    'post_parent'    => $parent,
                    'menu_order'     => (int) ($row['menu_order'] ?? 0),
                    'comment_status' => in_array($row['comment_status'] ?? 'closed', array('open', 'closed'), true) ? $row['comment_status'] : 'closed',
                    'ping_status'    => 'closed',
                ),
                true
            );
            if (is_wp_error($postId)) {
                throw new RuntimeException($postId->get_error_message());
            }

            add_post_meta($postId, '_standard_legacy_id', $legacyId, true);
            $idMap->set('post', $legacyId, $postId);
            $report->increment('posts_created');
        }
    }

    private function importMedia(string $root, int $author, IdMap $idMap, Reporter $report): void
    {
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'docx', 'xlsx', 'pptx', 'txt', 'csv', 'mp3', 'mp4');

        foreach ($this->validator->jsonLines(FilePolicy::resolveInside($root, 'media-manifest.jsonl')) as $row) {
            if ('ALLOW' !== ($row['decision'] ?? null) || empty($row['legacy_attachment_id'])) {
                continue;
            }

            $legacyId = (string) $row['legacy_attachment_id'];
            if ($idMap->get('attachment', $legacyId)) {
                $report->increment('media_existing');
                continue;
            }

            $source = FilePolicy::resolveInside($root, (string) $row['target_relative_path']);
            FilePolicy::assertHash($source, (string) $row['target_sha256']);
            $extension = strtolower((string) pathinfo($source, PATHINFO_EXTENSION));
            if (! in_array($extension, $allowed, true)) {
                throw new RuntimeException('ExtensiÃ³n multimedia no permitida en ejecuciÃ³n.');
            }

            $uploads = wp_upload_dir();
            if (! empty($uploads['error'])) {
                throw new RuntimeException((string) $uploads['error']);
            }

            $filename = wp_unique_filename($uploads['path'], basename($source));
            $target   = trailingslashit($uploads['path']) . $filename;
            if (! copy($source, $target)) {
                throw new RuntimeException('No se pudo copiar un archivo multimedia validado.');
            }

            FilePolicy::assertHash($target, (string) $row['target_sha256']);
            $filetype     = wp_check_filetype($filename);
            $attachmentId = wp_insert_attachment(
                array(
                    'post_mime_type' => (string) ($filetype['type'] ?? 'application/octet-stream'),
                    'post_title'     => sanitize_text_field(pathinfo($filename, PATHINFO_FILENAME)),
                    'post_status'    => 'inherit',
                    'post_author'    => $author,
                ),
                $target,
                0,
                true
            );
            if (is_wp_error($attachmentId)) {
                throw new RuntimeException($attachmentId->get_error_message());
            }

            $metadata = wp_generate_attachment_metadata($attachmentId, $target);
            if (is_array($metadata)) {
                wp_update_attachment_metadata($attachmentId, $metadata);
            }

            add_post_meta($attachmentId, '_standard_legacy_id', $legacyId, true);
            $idMap->set('attachment', $legacyId, $attachmentId);
            $idMap->set('post', $legacyId, $attachmentId);
            $report->increment('media_created');
        }
    }

    private function remapContentMedia(string $content, IdMap $idMap): string
    {
        $content = preg_replace_callback(
            '/(\bids=[\'])([0-9,\s]+)([\'])/i',
            static function (array $match) use ($idMap): string {
                $mapped = array();
                foreach (preg_split('/\s*,\s*/', $match[2]) as $legacyId) {
                    $newId = $idMap->get('attachment', $legacyId);
                    if ($newId) $mapped[] = $newId;
                }
                return $mapped ? $match[1] . implode(',', $mapped) . $match[3] : $match[0];
            },
            $content
        ) ?? $content;

        return preg_replace_callback(
            '/\bwp-image-([0-9]+)\b/',
            static function (array $match) use ($idMap): string {
                $newId = $idMap->get('attachment', $match[1]);
                return $newId ? 'wp-image-' . $newId : $match[0];
            },
            $content
        ) ?? $content;
    }

    private function importPostMeta(string $root, IdMap $idMap, Reporter $report): void
    {
        foreach ($this->validator->jsonLines(FilePolicy::resolveInside($root, 'postmeta.jsonl')) as $row) {
            if ('ALLOWLIST_CANDIDATE' !== ($row['decision'] ?? null)) {
                $report->increment('postmeta_review_skipped');
                continue;
            }

            $postId = $idMap->get('post', (string) ($row['legacy_post_id'] ?? ''));
            if (! $postId) {
                $report->increment('postmeta_orphaned');
                continue;
            }

            $key   = sanitize_key((string) ($row['meta_key'] ?? ''));
            $value = (string) ($row['value'] ?? '');
            if ('_thumbnail_id' === $key) {
                $mapped = $idMap->get('attachment', $value);
                if (! $mapped) {
                    $report->increment('featured_media_missing');
                    continue;
                }
                $value = (string) $mapped;
            }

            update_post_meta($postId, $key, wp_kses_post($value));
            $report->increment('postmeta_imported');
        }
    }

    private function importRelationships(string $root, IdMap $idMap, Reporter $report): void
    {
        foreach ($this->validator->jsonLines(FilePolicy::resolveInside($root, 'relationships.jsonl')) as $row) {
            $postId   = $idMap->get('post', (string) ($row['legacy_post_id'] ?? ''));
            $taxonomy = sanitize_key((string) ($row['taxonomy'] ?? ''));
            $slug     = sanitize_title((string) ($row['term_slug'] ?? ''));
            if (! $postId || ! taxonomy_exists($taxonomy) || '' === $slug) {
                $report->increment('relationships_skipped');
                continue;
            }

            $term = get_term_by('slug', $slug, $taxonomy);
            if ($term instanceof \WP_Term) {
                wp_set_object_terms($postId, array($term->term_id), $taxonomy, true);
                $report->increment('relationships_imported');
            }
        }
    }

    private function importForms(string $root, int $author, IdMap $idMap, Reporter $report): void
    {
        foreach ($this->validator->jsonLines(FilePolicy::resolveInside($root, 'forms.jsonl')) as $row) {
            $legacyId = (string) ($row['legacy_id'] ?? '');
            if (! post_type_exists('wpcf7_contact_form')) {
                $report->increment('forms_plugin_missing');
                continue;
            }
            if ($idMap->get('form', $legacyId)) {
                continue;
            }

            $postId = wp_insert_post(
                array(
                    'post_type'    => 'wpcf7_contact_form',
                    'post_status'  => 'publish',
                    'post_title'   => sanitize_text_field((string) $row['title']),
                    'post_name'    => sanitize_title((string) $row['slug']),
                    'post_content' => wp_kses_post((string) $row['form_markup']),
                    'post_author'  => $author,
                ),
                true
            );
            if (is_wp_error($postId)) {
                throw new RuntimeException($postId->get_error_message());
            }
            $idMap->set('form', $legacyId, $postId);
            $report->increment('forms_created');
        }
    }

    private function importMenus(string $root, IdMap $idMap, Reporter $report): void
    {
        foreach ($this->validator->jsonLines(FilePolicy::resolveInside($root, 'menus.jsonl')) as $row) {
            $legacyId = (string) ($row['legacy_id'] ?? '');
            if ($idMap->get('menu_item', $legacyId)) {
                continue;
            }

            $meta   = is_array($row['meta'] ?? null) ? $row['meta'] : array();
            $object = $idMap->get('post', (string) ($meta['_menu_item_object_id'] ?? '')) ?? 0;
            $postId = wp_insert_post(
                array(
                    'post_type'   => 'nav_menu_item',
                    'post_status' => 'publish',
                    'post_title'  => sanitize_text_field((string) ($row['title'] ?? '')),
                    'menu_order'  => (int) ($row['menu_order'] ?? 0),
                ),
                true
            );
            if (is_wp_error($postId)) {
                throw new RuntimeException($postId->get_error_message());
            }

            foreach ($meta as $key => $value) {
                $safeKey = sanitize_key((string) $key);
                if ('_menu_item_object_id' === $safeKey && $object) {
                    $value = (string) $object;
                }
                update_post_meta($postId, $safeKey, sanitize_text_field((string) $value));
            }
            $idMap->set('menu_item', $legacyId, $postId);
            $report->increment('menu_items_created');
        }
    }

    private function importOptions(string $root, Reporter $report): void
    {
        $values = get_option(InstitutionalFields::OPTION, array());
        $values = is_array($values) ? $values : array();

        foreach ($this->readJson(FilePolicy::resolveInside($root, 'options.json')) as $row) {
            if ('ALLOWLIST_CANDIDATE' !== ($row['decision'] ?? null) || 'scalar' !== ($row['encoding'] ?? null)) {
                $report->increment('options_review_skipped');
                continue;
            }
            $key = sanitize_key((string) ($row['canonical_field'] ?? ''));
            if ('' !== $key && is_scalar($row['value'] ?? null)) {
                $values[$key] = wp_kses_post((string) $row['value']);
                $report->increment('options_imported');
            }
        }

        update_option(InstitutionalFields::OPTION, $values, false);
    }

    private function verify(?string $bundle): void
    {
        if ($bundle) {
            $this->validator->validateBundle($bundle);
        }

        $report = get_option('standard_migration_last_report');
        $map    = (new IdMap())->all();
        if (! is_array($report)) {
            WP_CLI::error('No existe un informe previo de migraciÃ³n.');
        }

        WP_CLI::log(wp_json_encode(array('last_report' => $report, 'mapped_entities' => array_map('count', $map)), JSON_PRETTY_PRINT));
        WP_CLI::success('VerificaciÃ³n estructural completada.');
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function readJson(string $path): array
    {
        $value = json_decode((string) file_get_contents($path), true);
        if (! is_array($value)) {
            throw new RuntimeException('JSON invÃ¡lido en ' . basename($path));
        }
        return array_values(array_filter($value, 'is_array'));
    }
}
