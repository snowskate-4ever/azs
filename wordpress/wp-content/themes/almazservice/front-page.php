<?php

declare(strict_types=1);

get_header();

$post_id = (int) get_queried_object_id();

if (almaz_is_plex_layout()) {
    if (almaz_show_section('intro', $post_id)) {
        get_template_part('template-parts/plex/intro');
    }
    if (almaz_show_section('tiles', $post_id)) {
        get_template_part('template-parts/plex/tiles');
    }
    if (almaz_show_section('spotlights', $post_id)) {
        get_template_part('template-parts/plex/spotlights');
    }
    if (almaz_show_section('stats', $post_id)) {
        get_template_part('template-parts/sections/stats');
    }
    if (almaz_show_section('projects', $post_id)) {
        get_template_part('template-parts/sections/projects-teaser');
    }
    if (almaz_show_section('lead', $post_id)) {
        get_template_part('template-parts/plex/lead-form');
    }
} else {
    if (almaz_show_section('hero', $post_id)) {
        get_template_part('template-parts/sections/hero');
    }
    if (almaz_show_section('stats', $post_id)) {
        get_template_part('template-parts/sections/stats');
    }
    if (almaz_show_section('services', $post_id)) {
        get_template_part('template-parts/sections/services');
    }
    if (almaz_show_section('projects', $post_id)) {
        get_template_part('template-parts/sections/projects-teaser');
    }
    if (almaz_show_section('cta', $post_id)) {
        get_template_part('template-parts/sections/cta');
    }
}

get_footer();
