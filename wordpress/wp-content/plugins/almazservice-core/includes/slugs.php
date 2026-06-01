<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * URL-slug'и на английском (без транслита).
 */
final class Almaz_Slugs
{
    public const PAGE_ABOUT = 'about';
    public const PAGE_CONTACTS = 'contacts';

    public const ARCHIVE_SERVICES = 'services';
    public const ARCHIVE_PROJECTS = 'projects';
    public const TAX_PROJECT_CATEGORY = 'project-category';

    /** @var array<string, string> старый slug/якорь → новый */
    public const ANCHOR_MIGRATION = [
        'usluga-shchity' => 'service-panels',
        'usluga-pnr' => 'service-commissioning',
        'usluga-terminy' => 'service-terminals',
        'usluga-azs' => 'service-gas-station',
        'usluga-vent' => 'service-ventilation',
    ];

    /** @var array<string, string> старый slug страницы → новый */
    public const PAGE_MIGRATION = [
        'kontakty' => self::PAGE_CONTACTS,
        'o-kompanii' => self::PAGE_ABOUT,
    ];
}

function almaz_page_url(string $slug): string
{
    $page = get_page_by_path($slug, OBJECT, 'page');
    if ($page instanceof WP_Post) {
        return get_permalink($page);
    }

    return home_url('/' . trim($slug, '/') . '/');
}

function almaz_about_url(): string
{
    return almaz_page_url(Almaz_Slugs::PAGE_ABOUT);
}

function almaz_contacts_url(): string
{
    return almaz_page_url(Almaz_Slugs::PAGE_CONTACTS);
}

function almaz_services_archive_url(): string
{
    $link = get_post_type_archive_link('service');

    return $link ?: home_url('/' . Almaz_Slugs::ARCHIVE_SERVICES . '/');
}

function almaz_projects_archive_url(): string
{
    $link = get_post_type_archive_link('project');

    return $link ?: home_url('/' . Almaz_Slugs::ARCHIVE_PROJECTS . '/');
}
