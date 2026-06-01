<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

final class Almaz_Post_Types
{
    public static function register(): void
    {
        add_action('init', [self::class, 'register_types']);
        add_filter('manage_service_posts_columns', [self::class, 'service_columns']);
        add_action('manage_service_posts_custom_column', [self::class, 'service_column_content'], 10, 2);
    }

    public static function register_types(): void
    {
        register_post_type('service', [
            'labels' => [
                'name' => 'Услуги',
                'singular_name' => 'Услуга',
                'add_new_item' => 'Добавить услугу',
                'edit_item' => 'Редактировать услугу',
                'menu_name' => 'Услуги',
            ],
            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-hammer',
            'menu_position' => 21,
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions'],
            'has_archive' => Almaz_Slugs::ARCHIVE_SERVICES,
            'rewrite' => ['slug' => Almaz_Slugs::ARCHIVE_SERVICES, 'with_front' => false],
            'show_in_nav_menus' => true,
        ]);

        register_post_type('project', [
            'labels' => [
                'name' => 'Проекты',
                'singular_name' => 'Проект',
                'add_new_item' => 'Добавить проект',
                'edit_item' => 'Редактировать проект',
                'menu_name' => 'Проекты',
            ],
            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-building',
            'menu_position' => 22,
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions'],
            'has_archive' => Almaz_Slugs::ARCHIVE_PROJECTS,
            'rewrite' => ['slug' => Almaz_Slugs::ARCHIVE_PROJECTS, 'with_front' => false],
            'show_in_nav_menus' => true,
        ]);

        register_taxonomy('project_category', 'project', [
            'labels' => [
                'name' => 'Категории проектов',
                'singular_name' => 'Категория',
            ],
            'public' => true,
            'show_in_rest' => true,
            'hierarchical' => true,
            'rewrite' => ['slug' => Almaz_Slugs::TAX_PROJECT_CATEGORY, 'with_front' => false],
        ]);
    }

    /** @param string[] $columns */
    public static function service_columns(array $columns): array
    {
        $columns['menu_order'] = 'Порядок';

        return $columns;
    }

    public static function service_column_content(string $column, int $post_id): void
    {
        if ($column === 'menu_order') {
            echo (int) get_post_field('menu_order', $post_id);
        }
    }
}
