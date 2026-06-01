<?php

declare(strict_types=1);

get_header();

while (have_posts()) :
    the_post();
    $client = (string) almaz_field('client');
    $year = (string) almaz_field('year');
    $location = (string) almaz_field('location');
    $gallery = almaz_field('gallery');
    $related = almaz_field('related_services');
    ?>
    <article <?php post_class('entry entry--project'); ?>>
        <div class="container section">
            <header class="entry__header">
                <h1 class="entry__title"><?php the_title(); ?></h1>
                <ul class="entry__meta-list">
                    <?php if ($client !== '') : ?><li><strong><?php esc_html_e('Заказчик:', 'almazservice'); ?></strong> <?php echo esc_html($client); ?></li><?php endif; ?>
                    <?php if ($year !== '') : ?><li><strong><?php esc_html_e('Год:', 'almazservice'); ?></strong> <?php echo esc_html($year); ?></li><?php endif; ?>
                    <?php if ($location !== '') : ?><li><strong><?php esc_html_e('Локация:', 'almazservice'); ?></strong> <?php echo esc_html($location); ?></li><?php endif; ?>
                </ul>
            </header>
            <?php if (has_post_thumbnail()) : ?>
                <div class="entry__hero-media"><?php the_post_thumbnail('almaz-hero'); ?></div>
            <?php endif; ?>
            <?php if (is_array($gallery) && $gallery !== []) : ?>
                <div class="gallery grid grid--gallery">
                    <?php foreach ($gallery as $image) : ?>
                        <?php if (! empty($image['url'])) : ?>
                            <figure class="gallery__item">
                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>" loading="lazy">
                            </figure>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="entry__content"><?php the_content(); ?></div>
            <?php if (is_array($related) && $related !== []) : ?>
                <section class="related">
                    <h2><?php esc_html_e('Услуги в проекте', 'almazservice'); ?></h2>
                    <ul>
                        <?php foreach ($related as $service) : ?>
                            <?php if ($service instanceof WP_Post) : ?>
                                <li><a href="<?php echo esc_url(get_permalink($service)); ?>"><?php echo esc_html(get_the_title($service)); ?></a></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>
        </div>
    </article>
    <?php
endwhile;

get_footer();
