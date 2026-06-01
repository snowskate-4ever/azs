<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * @param mixed $default
 * @return mixed
 */
function almaz_field(string $name, $default = '', int|false $post_id = false)
{
    if (! function_exists('get_field')) {
        return $default;
    }

    $value = get_field($name, $post_id);

    return ($value === null || $value === false || $value === '') ? $default : $value;
}

/**
 * @param mixed $default
 * @return mixed
 */
function almaz_option(string $name, $default = '')
{
    if (! function_exists('get_field')) {
        return $default;
    }

    $value = get_field($name, 'option');

    return ($value === null || $value === false || $value === '') ? $default : $value;
}

function almaz_show_section(string $slug, int|false $post_id = false): bool
{
    $field = almaz_field('show_' . $slug, 1, $post_id);

    return (bool) $field;
}

function almaz_is_plex_layout(): bool
{
    return almaz_option('home_layout', 'plex') === 'plex';
}

function almaz_get_services_from_section(array $section): array
{
    return almaz_get_services_for_section($section);
}

function almaz_service_anchor(WP_Post $post): string
{
    $anchor = (string) almaz_field('anchor_id', '', $post->ID);
    if ($anchor !== '') {
        return sanitize_title($anchor);
    }

    return 'service-' . $post->post_name;
}

function almaz_service_brand(WP_Post $post): string
{
    $brand = (string) almaz_field('brand_label', '', $post->ID);

    return $brand !== '' ? $brand : get_the_title($post);
}

/**
 * @return list<string>
 */
function almaz_lead_interests(): array
{
    $lead = almaz_field('lead_form', []);
    if (! is_array($lead)) {
        $lead = [];
    }

    if (! empty($lead['use_service_list'])) {
        $services = get_posts([
            'post_type' => 'service',
            'posts_per_page' => 12,
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'post_status' => 'publish',
        ]);

        return array_map(static fn (WP_Post $p) => get_the_title($p), $services);
    }

    $items = [];
    for ($i = 1; $i <= 6; $i++) {
        $line = trim((string) ($lead['interest_' . $i] ?? ''));
        if ($line !== '') {
            $items[] = $line;
        }
    }

    if ($items === []) {
        return [
            'Электрощиты',
            'Пусконаладочные работы (ПНР)',
            'Терминалы АЗС',
            'Автоматизация АЗС',
            'Вентиляция',
        ];
    }

    return $items;
}

function almaz_feedback_link(): array
{
    return almaz_link_array(
        almaz_option('header_feedback_url'),
        home_url('/#zayavka'),
        (string) almaz_option('header_feedback_label', __('Обратная связь', 'almazservice'))
    );
}

/**
 * @return array{url: string, title: string, target: string}
 */
function almaz_link_array(mixed $link, string $fallback_url = '#', string $fallback_title = ''): array
{
    if (is_array($link) && ! empty($link['url'])) {
        return [
            'url' => (string) $link['url'],
            'title' => (string) ($link['title'] ?: $fallback_title),
            'target' => (string) ($link['target'] ?? ''),
        ];
    }

    return [
        'url' => $fallback_url,
        'title' => $fallback_title,
        'target' => '',
    ];
}

function almaz_primary_cta_link(): array
{
    return almaz_link_array(
        almaz_option('primary_cta_url'),
        function_exists('almaz_contacts_url') ? almaz_contacts_url() : home_url('/contacts/'),
        (string) almaz_option('primary_cta_label', __('Получить расчёт', 'almazservice'))
    );
}

/**
 * @return WP_Post[]
 */
function almaz_get_services_for_section(array $section): array
{
    $mode = $section['mode'] ?? 'auto';

    if ($mode === 'pick' && ! empty($section['picked']) && is_array($section['picked'])) {
        return array_values(array_filter($section['picked'], static fn ($p) => $p instanceof WP_Post));
    }

    return get_posts([
        'post_type' => 'service',
        'posts_per_page' => 12,
        'orderby' => 'menu_order',
        'order' => 'ASC',
        'post_status' => 'publish',
    ]);
}

/**
 * @return WP_Post[]
 */
function almaz_get_projects_teaser(array $teaser): array
{
    if (! empty($teaser['picked']) && is_array($teaser['picked'])) {
        return array_values(array_filter($teaser['picked'], static fn ($p) => $p instanceof WP_Post));
    }

    $count = (int) ($teaser['count'] ?? 3);
    $count = max(1, min(12, $count));

    return get_posts([
        'post_type' => 'project',
        'posts_per_page' => $count,
        'orderby' => 'date',
        'order' => 'DESC',
        'post_status' => 'publish',
    ]);
}

function almaz_render_shortcode(string $shortcode): string
{
    if ($shortcode === '') {
        return do_shortcode('[almaz_lead_form]');
    }

    return do_shortcode($shortcode);
}

/**
 * @return list<string>
 */
function almaz_lines(string $text): array
{
    $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];

    return array_values(array_filter(array_map('trim', $lines)));
}
