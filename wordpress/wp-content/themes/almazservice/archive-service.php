<?php

declare(strict_types=1);

get_header();

$title = (string) almaz_option('services_archive_title', __('Услуги', 'almazservice'));
$intro = (string) almaz_option('services_archive_intro');
?>
<div class="container section">
    <header class="archive-header">
        <h1 class="archive-header__title"><?php echo esc_html($title); ?></h1>
        <?php if ($intro !== '') : ?>
            <div class="archive-header__intro"><?php echo wp_kses_post($intro); ?></div>
        <?php endif; ?>
    </header>
    <?php if (have_posts()) : ?>
        <div class="grid grid--services">
            <?php while (have_posts()) : ?>
                <?php the_post(); ?>
                <?php almaz_service_card(get_post()); ?>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p class="almaz-notice"><?php esc_html_e('Услуги появятся после добавления в админке.', 'almazservice'); ?></p>
    <?php endif; ?>
</div>
<?php
get_footer();
