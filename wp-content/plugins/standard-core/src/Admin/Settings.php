<?php

declare(strict_types=1);

namespace StandardCore\Admin;

use StandardCore\Fields\InstitutionalFields;

final class Settings
{
    public static function registerMenu(): void
    {
        add_options_page(
            __('Datos institucionales', 'standard-core'),
            __('Datos institucionales', 'standard-core'),
            'manage_standard_settings',
            'standard-institutional',
            array(self::class, 'render')
        );
    }

    public static function render(): void
    {
        if (! current_user_can('manage_standard_settings')) {
            wp_die(esc_html__('No autorizado.', 'standard-core'));
        }

        $values = get_option(InstitutionalFields::OPTION, array());
        $fields = array('frase_header', 'frase_footer', 'direccion_header', 'direccion_footer', 'telefonos_header', 'telefonos_footer', 'emails_header', 'emails_footer');
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('Datos institucionales', 'standard-core'); ?></h1>
            <form method="post" action="options.php">
                <?php settings_fields('standard_institutional'); ?>
                <table class="form-table" role="presentation">
                    <?php foreach ($fields as $field) : ?>
                        <tr>
                            <th scope="row"><label for="<?php echo esc_attr($field); ?>"><?php echo esc_html($field); ?></label></th>
                            <td><textarea class="large-text" id="<?php echo esc_attr($field); ?>" name="<?php echo esc_attr(InstitutionalFields::OPTION . '[' . $field . ']'); ?>" rows="3"><?php echo esc_textarea((string) ($values[$field] ?? '')); ?></textarea></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
