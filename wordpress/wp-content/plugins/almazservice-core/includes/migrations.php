<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

final class Almaz_Migrations
{
    public static function register(): void
    {
        add_action('init', [self::class, 'run_slug_migration_v1'], 30);
    }

    public static function run_slug_migration_v1(): void
    {
        if (get_option('almaz_slug_migration_v1')) {
            return;
        }

        foreach (Almaz_Slugs::PAGE_MIGRATION as $old => $new) {
            self::rename_page_slug($old, $new);
        }

        self::migrate_service_anchors();
        self::migrate_service_post_slugs();

        flush_rewrite_rules(false);
        update_option('almaz_slug_migration_v1', 1, false);
    }

    private static function rename_page_slug(string $old, string $new): void
    {
        if ($old === $new) {
            return;
        }

        $existing_new = get_page_by_path($new, OBJECT, 'page');
        if ($existing_new instanceof WP_Post) {
            return;
        }

        $page = get_page_by_path($old, OBJECT, 'page');
        if (! $page instanceof WP_Post) {
            return;
        }

        wp_update_post([
            'ID' => $page->ID,
            'post_name' => $new,
        ]);
    }

    private static function migrate_service_anchors(): void
    {
        if (! function_exists('get_field') || ! function_exists('update_field')) {
            return;
        }

        $services = get_posts([
            'post_type' => 'service',
            'posts_per_page' => -1,
            'post_status' => 'any',
        ]);

        foreach ($services as $service) {
            if (! $service instanceof WP_Post) {
                continue;
            }

            $anchor = (string) get_field('anchor_id', $service->ID);
            if ($anchor !== '' && isset(Almaz_Slugs::ANCHOR_MIGRATION[$anchor])) {
                update_field('anchor_id', Almaz_Slugs::ANCHOR_MIGRATION[$anchor], $service->ID);
            }
        }
    }

    /** @var array<string, string> заголовок услуги → slug записи */
    private const SERVICE_SLUG_BY_TITLE = [
        'Электрощиты' => 'electrical-panels',
        'Пусконаладочные работы (ПНР)' => 'commissioning',
        'Терминалы АЗС' => 'fuel-terminals',
        'Автоматизация АЗС' => 'gas-station-automation',
        'Вентиляция' => 'ventilation',
    ];

    private static function migrate_service_post_slugs(): void
    {
        $services = get_posts([
            'post_type' => 'service',
            'posts_per_page' => -1,
            'post_status' => 'any',
        ]);

        foreach ($services as $service) {
            if (! $service instanceof WP_Post) {
                continue;
            }

            $slug = self::SERVICE_SLUG_BY_TITLE[$service->post_title] ?? null;
            if ($slug === null || $service->post_name === $slug) {
                continue;
            }

            wp_update_post([
                'ID' => $service->ID,
                'post_name' => $slug,
            ]);
        }
    }
}
