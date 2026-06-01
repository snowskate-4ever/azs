<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

final class Almaz_Activator
{
    public static function activate(): void
    {
        Almaz_Post_Types::register_types();
        flush_rewrite_rules();

        if (get_option('almaz_structure_seeded')) {
            return;
        }

        self::seed_structure();
        update_option('almaz_structure_seeded', 1, false);
    }

    private static function seed_structure(): void
    {
        $home_id = self::upsert_page('Главная', 'home', 'publish');
        $about_id = self::upsert_page('О компании', Almaz_Slugs::PAGE_ABOUT, 'publish');
        $contacts_id = self::upsert_page('Контакты', Almaz_Slugs::PAGE_CONTACTS, 'publish');

        if ($home_id) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $home_id);
        }

        if ($contacts_id) {
            update_post_meta($contacts_id, '_wp_page_template', 'template-contacts.php');
        }
        if ($about_id) {
            update_post_meta($about_id, '_wp_page_template', 'template-about.php');
        }

        self::seed_services();
        self::seed_menu($about_id, $contacts_id);
        self::seed_theme_defaults();
        self::seed_contacts_demo($contacts_id);
    }

    /**
     * Демо-контакты для локального просмотра (идемпотентно).
     */
    public static function seed_contacts_demo(?int $contacts_page_id = null): void
    {
        if (! function_exists('update_field')) {
            return;
        }

        if (! (string) get_field('phone', 'option')) {
            update_field('phone', '+7 (800) 000-00-00', 'option');
            update_field('phone_link', '+78000000000', 'option');
        }
        if (! (string) get_field('email', 'option')) {
            update_field('email', 'info@almazservice.ru', 'option');
        }
        if (! (string) get_field('address', 'option')) {
            update_field('address', "г. Москва\nул. Примерная, д. 1, офис 100", 'option');
        }

        if ($contacts_page_id === null) {
            $page = get_page_by_path(Almaz_Slugs::PAGE_CONTACTS, OBJECT, 'page');
            $contacts_page_id = $page instanceof WP_Post ? (int) $page->ID : null;
        }

        if ($contacts_page_id && ! (string) get_field('contacts_intro', $contacts_page_id)) {
            update_field(
                'contacts_intro',
                '<p>ООО «АлмазСервис» — проектирование, производство и пусконаладка инженерных систем. Оставьте заявку или позвоните — подготовим коммерческое предложение.</p>',
                $contacts_page_id
            );
        }
    }

    private static function seed_theme_defaults(): void
    {
        if (! function_exists('update_field')) {
            return;
        }

        update_field('home_layout', 'plex', 'option');
        update_field('visual_concept', 'C', 'option');
        update_field('header_cta_label', 'Стать клиентом', 'option');
        update_field('header_feedback_label', 'Обратная связь', 'option');
        update_field('primary_cta_label', 'Получить расчёт', 'option');
        update_field('footer_cta_title', 'Первый шаг к сотрудничеству — оставьте заявку', 'option');
    }

    private static function upsert_page(string $title, string $slug, string $status, string $content = ''): ?int
    {
        $existing = $slug !== '' ? get_page_by_path($slug, OBJECT, 'page') : null;
        if ($existing instanceof WP_Post) {
            return (int) $existing->ID;
        }

        $id = wp_insert_post([
            'post_title' => $title,
            'post_name' => $slug,
            'post_status' => $status,
            'post_type' => 'page',
            'post_content' => $content,
        ], true);

        return is_wp_error($id) ? null : (int) $id;
    }

    private static function seed_services(): void
    {
        $services = [
            ['Электрощиты', 'Проектирование и производство щитового оборудования.', 'Щиты', 'service-panels', 'electrical-panels'],
            ['Пусконаладочные работы (ПНР)', 'Пусконаладка и сдача объектов под ключ.', 'ПНР', 'service-commissioning', 'commissioning'],
            ['Терминалы АЗС', 'Терминалы самообслуживания для АЗС.', 'Терминалы', 'service-terminals', 'fuel-terminals'],
            ['Автоматизация АЗС', 'Комплексная автоматизация заправочных комплексов.', 'АЗС', 'service-gas-station', 'gas-station-automation'],
            ['Вентиляция', 'Промышленная вентиляция и климатические системы.', 'Вентиляция', 'service-ventilation', 'ventilation'],
        ];

        $order = 0;
        foreach ($services as [$title, $excerpt, $brand, $anchor, $post_slug]) {
            $exists = get_page_by_title($title, OBJECT, 'service');
            if ($exists instanceof WP_Post) {
                continue;
            }

            $id = wp_insert_post([
                'post_type' => 'service',
                'post_title' => $title,
                'post_name' => $post_slug,
                'post_status' => 'publish',
                'post_excerpt' => $excerpt,
                'menu_order' => $order++,
            ]);

            if ($id && ! is_wp_error($id) && function_exists('update_field')) {
                update_field('brand_label', $brand, $id);
                update_field('tile_subtitle', $excerpt, $id);
                update_field('anchor_id', $anchor, $id);
                update_field('spotlight_text', $excerpt, $id);
            }
        }
    }

    private static function seed_menu(?int $about_id, ?int $contacts_id): void
    {
        $menu_name = 'Основное меню';
        $menu = wp_get_nav_menu_object($menu_name);
        $menu_id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu($menu_name);

        if (! $menu_id) {
            return;
        }

        $locations = get_theme_mod('nav_menu_locations', []);
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);

        $items = [
            ['Услуги', 0, almaz_services_archive_url()],
            ['Проекты', 0, almaz_projects_archive_url()],
            ['О компании', $about_id ?: 0, almaz_about_url()],
            ['Контакты', $contacts_id ?: 0, almaz_contacts_url()],
        ];

        foreach ($items as [$title, $object_id, $fallback_url]) {
            if ($object_id > 0) {
                wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title' => $title,
                    'menu-item-object' => 'page',
                    'menu-item-object-id' => $object_id,
                    'menu-item-type' => 'post_type',
                    'menu-item-status' => 'publish',
                ]);
            } elseif ($fallback_url) {
                wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title' => $title,
                    'menu-item-url' => $fallback_url,
                    'menu-item-type' => 'custom',
                    'menu-item-status' => 'publish',
                ]);
            }
        }
    }
}
