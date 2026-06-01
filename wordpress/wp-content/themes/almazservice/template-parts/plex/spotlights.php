<?php

declare(strict_types=1);

$post_id = (int) get_queried_object_id();
$section = almaz_field('spotlights', [], $post_id);
if (! is_array($section)) {
    $section = [];
}

$services = almaz_get_services_from_section($section);
$index = 0;
?>
<div class="plex-spotlights">
    <?php foreach ($services as $service) : ?>
        <?php
        $anchor = almaz_service_anchor($service);
        $brand = almaz_service_brand($service);
        $text = (string) almaz_field('spotlight_text', get_the_excerpt($service), $service->ID);
        $reverse = ($index % 2) === 1;
        $index++;
        ?>
        <section class="plex-spotlight<?php echo $reverse ? ' plex-spotlight--reverse' : ''; ?>" id="<?php echo esc_attr($anchor); ?>">
            <div class="container plex-spotlight__inner">
                <div class="plex-spotlight__media">
                    <?php if (has_post_thumbnail($service)) : ?>
                        <?php echo get_the_post_thumbnail($service, 'almaz-hero', ['loading' => 'lazy']); ?>
                    <?php else : ?>
                        <div class="plex-spotlight__ph"><?php echo esc_html(get_the_title($service)); ?></div>
                    <?php endif; ?>
                </div>
                <div class="plex-spotlight__content">
                    <p class="plex-spotlight__eyebrow"><?php echo esc_html($brand); ?></p>
                    <h2 class="plex-spotlight__title"><?php echo esc_html(get_the_title($service)); ?></h2>
                    <?php if ($text !== '') : ?>
                        <p class="plex-spotlight__text"><?php echo esc_html($text); ?></p>
                    <?php endif; ?>
                    <a class="btn btn--primary" href="<?php echo esc_url(get_permalink($service)); ?>">
                        <?php esc_html_e('Узнать больше', 'almazservice'); ?>
                    </a>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
</div>
