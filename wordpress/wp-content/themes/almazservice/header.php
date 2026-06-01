<?php

declare(strict_types=1);

$phone = (string) almaz_option('phone');
$phone_link = (string) almaz_option('phone_link', preg_replace('/\D+/', '', $phone));
$header_cta_default = almaz_is_plex_layout()
    ? home_url('/#zayavka')
    : (function_exists('almaz_contacts_url') ? almaz_contacts_url() : home_url('/contacts/'));
$header_cta_label = almaz_is_plex_layout()
    ? (string) almaz_option('header_cta_label', __('Стать клиентом', 'almazservice'))
    : (string) almaz_option('header_cta_label', __('Получить расчёт', 'almazservice'));
$header_cta = almaz_link_array(almaz_option('header_cta_url'), $header_cta_default, $header_cta_label);
$feedback = almaz_feedback_link();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="container site-header__inner">
        <?php almaz_the_logo(); ?>
        <?php almaz_nav_primary(); ?>
        <div class="site-header__actions">
            <?php if ($phone !== '') : ?>
                <a class="site-header__phone" href="tel:<?php echo esc_attr($phone_link); ?>"><?php echo esc_html($phone); ?></a>
            <?php endif; ?>
            <?php if (almaz_is_plex_layout() && $feedback['title'] !== '') : ?>
                <?php almaz_button($feedback, 'btn btn--ghost btn--sm'); ?>
            <?php endif; ?>
            <?php almaz_button($header_cta, 'btn btn--primary btn--sm'); ?>
            <button type="button" class="site-header__burger" aria-expanded="false" aria-controls="site-nav-panel" data-nav-toggle>
                <span class="screen-reader-text"><?php esc_html_e('Меню', 'almazservice'); ?></span>
                <span aria-hidden="true"></span>
            </button>
        </div>
    </div>
</header>
<main class="site-main" id="content">
