<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

final class Almaz_Theme_Setup
{
    public static function init(): void
    {
        add_action('after_setup_theme', [self::class, 'setup']);
        add_action('wp_enqueue_scripts', [self::class, 'assets']);
        add_action('init', [self::class, 'register_menus']);
    }

    public static function setup(): void
    {
        load_theme_textdomain('almazservice', ALMAZ_THEME_PATH . '/languages');

        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
        add_theme_support('custom-logo', [
            'height' => 80,
            'width' => 240,
            'flex-height' => true,
            'flex-width' => true,
        ]);

        add_image_size('almaz-card', 640, 400, true);
        add_image_size('almaz-hero', 1280, 720, true);

        add_filter('body_class', static function (array $classes): array {
            $classes[] = 'almaz-theme-c';
            if (is_front_page() && almaz_is_plex_layout()) {
                $classes[] = 'almaz-layout-plex';
            }

            return $classes;
        });
    }

    public static function register_menus(): void
    {
        register_nav_menus([
            'primary' => __('Основное меню', 'almazservice'),
            'footer' => __('Меню в подвале', 'almazservice'),
        ]);
    }

    public static function assets(): void
    {
        wp_enqueue_style(
            'almazservice-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
            [],
            null
        );
        wp_enqueue_style(
            'almazservice-base',
            ALMAZ_THEME_URI . '/assets/css/base.css',
            ['almazservice-fonts'],
            ALMAZ_THEME_VERSION
        );
        wp_enqueue_script(
            'almazservice-site',
            ALMAZ_THEME_URI . '/assets/js/site.js',
            [],
            ALMAZ_THEME_VERSION,
            true
        );
    }
}
