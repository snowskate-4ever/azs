<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function almaz_the_logo(): void
{
    $custom = almaz_option('logo');
    if (is_array($custom) && ! empty($custom['url'])) {
        printf(
            '<a class="site-logo" href="%s"><img src="%s" alt="%s" width="%d" height="%d"></a>',
            esc_url(home_url('/')),
            esc_url($custom['url']),
            esc_attr($custom['alt'] ?: (string) almaz_option('company_name', 'АлмазСервис')),
            (int) ($custom['width'] ?? 0),
            (int) ($custom['height'] ?? 0)
        );

        return;
    }

    if (has_custom_logo()) {
        the_custom_logo();

        return;
    }

    printf(
        '<a class="site-logo site-logo--text" href="%s">%s</a>',
        esc_url(home_url('/')),
        esc_html((string) almaz_option('company_name', 'АлмазСервис'))
    );
}

function almaz_nav_primary(): void
{
    wp_nav_menu([
        'theme_location' => 'primary',
        'container' => 'nav',
        'container_id' => 'site-nav-panel',
        'container_class' => 'site-nav',
        'menu_class' => 'site-nav__list',
        'fallback_cb' => static function (): void {
            echo '<nav class="site-nav"><ul class="site-nav__list">';
            echo '<li><a href="' . esc_url(get_post_type_archive_link('service')) . '">' . esc_html__('Услуги', 'almazservice') . '</a></li>';
            echo '<li><a href="' . esc_url(get_post_type_archive_link('project')) . '">' . esc_html__('Проекты', 'almazservice') . '</a></li>';
            echo '<li><a href="' . esc_url(function_exists('almaz_about_url') ? almaz_about_url() : home_url('/about/')) . '">' . esc_html__('О компании', 'almazservice') . '</a></li>';
            echo '<li><a href="' . esc_url(function_exists('almaz_contacts_url') ? almaz_contacts_url() : home_url('/contacts/')) . '">' . esc_html__('Контакты', 'almazservice') . '</a></li>';
            echo '</ul></nav>';
        },
    ]);
}

function almaz_button(mixed $link, string $class = 'btn btn--primary'): void
{
    $l = almaz_link_array($link, '#', '');
    if ($l['title'] === '') {
        return;
    }

    printf(
        '<a class="%s" href="%s"%s>%s</a>',
        esc_attr($class),
        esc_url($l['url']),
        $l['target'] ? ' target="' . esc_attr($l['target']) . '" rel="noopener"' : '',
        esc_html($l['title'])
    );
}

function almaz_service_card(WP_Post $post): void
{
    $teaser = (string) almaz_field('teaser', get_the_excerpt($post), $post->ID);
    ?>
    <article class="card card--service">
        <?php if (has_post_thumbnail($post)) : ?>
            <a class="card__media" href="<?php echo esc_url(get_permalink($post)); ?>">
                <?php echo get_the_post_thumbnail($post, 'almaz-card', ['loading' => 'lazy']); ?>
            </a>
        <?php endif; ?>
        <h3 class="card__title"><a href="<?php echo esc_url(get_permalink($post)); ?>"><?php echo esc_html(get_the_title($post)); ?></a></h3>
        <?php if ($teaser !== '') : ?>
            <p class="card__text"><?php echo esc_html($teaser); ?></p>
        <?php endif; ?>
        <a class="card__link" href="<?php echo esc_url(get_permalink($post)); ?>"><?php esc_html_e('Подробнее →', 'almazservice'); ?></a>
    </article>
    <?php
}

function almaz_project_card(WP_Post $post): void
{
    $year = (string) almaz_field('year', '', $post->ID);
    ?>
    <article class="card card--project">
        <?php if (has_post_thumbnail($post)) : ?>
            <a class="card__media" href="<?php echo esc_url(get_permalink($post)); ?>">
                <?php echo get_the_post_thumbnail($post, 'almaz-card', ['loading' => 'lazy']); ?>
            </a>
        <?php endif; ?>
        <h3 class="card__title"><a href="<?php echo esc_url(get_permalink($post)); ?>"><?php echo esc_html(get_the_title($post)); ?></a></h3>
        <?php if ($year !== '') : ?>
            <p class="card__meta"><?php echo esc_html($year); ?></p>
        <?php endif; ?>
    </article>
    <?php
}
