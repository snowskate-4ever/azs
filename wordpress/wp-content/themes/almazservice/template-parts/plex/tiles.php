<?php

declare(strict_types=1);

$post_id = (int) get_queried_object_id();
$tiles = almaz_field('tiles', [], $post_id);
if (! is_array($tiles)) {
    $tiles = [];
}

$services = almaz_get_services_from_section($tiles);
?>
<section class="plex-tiles" aria-label="<?php esc_attr_e('Направления', 'almazservice'); ?>">
    <div class="container">
        <div class="plex-tiles__grid">
            <?php foreach ($services as $service) : ?>
                <?php
                $anchor = almaz_service_anchor($service);
                $brand = almaz_service_brand($service);
                $sub = (string) almaz_field('tile_subtitle', get_the_excerpt($service), $service->ID);
                $thumb = get_the_post_thumbnail_url($service, 'almaz-card');
                ?>
                <a class="plex-tile" href="#<?php echo esc_attr($anchor); ?>">
                    <div class="plex-tile__media">
                        <?php if ($thumb) : ?>
                            <img src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy">
                        <?php else : ?>
                            <span class="plex-tile__ph"></span>
                        <?php endif; ?>
                    </div>
                    <div class="plex-tile__body">
                        <span class="plex-tile__brand"><?php echo esc_html($brand); ?></span>
                        <span class="plex-tile__title"><?php echo esc_html(get_the_title($service)); ?></span>
                        <?php if ($sub !== '') : ?>
                            <span class="plex-tile__sub"><?php echo esc_html($sub); ?></span>
                        <?php endif; ?>
                        <span class="plex-tile__more"><?php esc_html_e('Узнать больше', 'almazservice'); ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
