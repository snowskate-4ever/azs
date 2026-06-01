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
        $about_id = self::upsert_page('О компании', 'o-kompanii', 'publish');
        $contacts_id = self::upsert_page('Контакты', 'kontakty', 'publish');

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
            ['Электрощиты', 'Проектирование и производство щитового оборудования.', 'Щиты', 'usluga-shchity'],
            ['Пусконаладочные работы (ПНР)', 'Пусконаладка и сдача объектов под ключ.', 'ПНР', 'usluga-pnr'],
            ['Терминалы АЗС', 'Терминалы самообслуживания для АЗС.', 'Терминалы', 'usluga-terminy'],
            ['Автоматизация АЗС', 'Комплексная автоматизация заправочных комплексов.', 'АЗС', 'usluga-azs'],
            ['Вентиляция', 'Промышленная вентиляция и климатические системы.', 'Вентиляция', 'usluga-vent'],
        ];

        $order = 0;
        foreach ($services as [$title, $excerpt, $brand, $anchor]) {
            $exists = get_page_by_title($title, OBJECT, 'service');
            if ($exists instanceof WP_Post) {
                continue;
            }

            $id = wp_insert_post([
                'post_type' => 'service',
                'post_title' => $title,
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
            ['Услуги', 0, get_post_type_archive_link('service') ?: home_url('/uslugi/')],
            ['Проекты', 0, get_post_type_archive_link('project') ?: home_url('/proekty/')],
            ['О компании', $about_id ?: 0, home_url('/o-kompanii/')],
            ['Контакты', $contacts_id ?: 0, home_url('/kontakty/')],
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
