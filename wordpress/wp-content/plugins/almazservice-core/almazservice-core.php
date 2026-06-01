<?php
/**
 * Plugin Name: АлмазСервис — ядро сайта
 * Description: Типы записей, поля ACF, настройки и первичная структура страниц. Контент редактируется из админки.
 * Version: 1.0.0
 * Author: Webastera / АлмазСервис
 * Text Domain: almazservice
 * Requires at least: 6.4
 * Requires PHP: 8.0
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

define('ALMAZ_CORE_VERSION', '1.0.0');
define('ALMAZ_CORE_PATH', plugin_dir_path(__FILE__));
define('ALMAZ_CORE_URL', plugin_dir_url(__FILE__));

require_once ALMAZ_CORE_PATH . 'includes/slugs.php';
require_once ALMAZ_CORE_PATH . 'includes/post-types.php';
require_once ALMAZ_CORE_PATH . 'includes/activator.php';
require_once ALMAZ_CORE_PATH . 'includes/migrations.php';
require_once ALMAZ_CORE_PATH . 'includes/acf-fields.php';
require_once ALMAZ_CORE_PATH . 'includes/forms.php';

register_activation_hook(__FILE__, ['Almaz_Activator', 'activate']);

add_action('plugins_loaded', static function (): void {
    Almaz_Post_Types::register();
    Almaz_Migrations::register();
    Almaz_ACF_Fields::register();
    Almaz_Forms::register();
});

add_action('init', static function (): void {
    if (get_option('almaz_contacts_demo_seeded')) {
        return;
    }
    Almaz_Activator::seed_contacts_demo();
    update_option('almaz_contacts_demo_seeded', 1, false);
}, 20);

add_action('admin_notices', static function (): void {
    if (! function_exists('acf_add_local_field_group')) {
        echo '<div class="notice notice-warning"><p>';
        echo esc_html__(
            'АлмазСервис: установите плагин Advanced Custom Fields (ACF) — без него поля главной и настроек не отобразятся.',
            'almazservice'
        );
        echo ' <a href="' . esc_url(admin_url('plugin-install.php?s=advanced+custom+fields&tab=search')) . '">';
        echo esc_html__('Установить ACF', 'almazservice');
        echo '</a></p></div>';
    }
});
