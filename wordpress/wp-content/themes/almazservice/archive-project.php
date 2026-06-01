<?php

declare(strict_types=1);

get_header();

$title = (string) almaz_option('projects_archive_title', __('Проекты', 'almazservice'));
$intro = (string) almaz_option('projects_archive_intro');
?>
<div class="container section">
    <header class="archive-header">
        <h1 class="archive-header__title"><?php echo esc_html($title); ?></h1>
        <?php if ($intro !== '') : ?>
            <div class="archive-header__intro"><?php echo wp_kses_post($intro); ?></div>
        <?php endif; ?>
    </header>
    <?php if (have_posts()) : ?>
        <div class="grid grid--projects">
            <?php while (have_posts()) : ?>
                <?php the_post(); ?>
                <?php almaz_project_card(get_post()); ?>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p class="almaz-notice"><?php esc_html_e('Добавьте проекты в разделе «Проекты».', 'almazservice'); ?></p>
    <?php endif; ?>
</div>
<?php
get_footer();
