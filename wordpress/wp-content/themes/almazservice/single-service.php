<?php

declare(strict_types=1);

get_header();

while (have_posts()) :
    the_post();
    $features = almaz_lines((string) almaz_field('features', ''));
    $cta = almaz_field('cta');
    ?>
    <article <?php post_class('entry entry--service'); ?>>
        <div class="container section">
            <header class="entry__header">
                <h1 class="entry__title"><?php the_title(); ?></h1>
                <?php if (has_excerpt()) : ?>
                    <p class="entry__lead"><?php echo esc_html(get_the_excerpt()); ?></p>
                <?php endif; ?>
            </header>
            <?php if (has_post_thumbnail()) : ?>
                <div class="entry__hero-media"><?php the_post_thumbnail('almaz-hero'); ?></div>
            <?php endif; ?>
            <div class="entry__content"><?php the_content(); ?></div>
            <?php if ($features !== []) : ?>
                <ul class="feature-list">
                    <?php foreach ($features as $line) : ?>
                        <li><?php echo esc_html($line); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <div class="entry__cta">
                <?php
                if ($cta) {
                    almaz_button($cta);
                } else {
                    almaz_button(almaz_primary_cta_link());
                }
                ?>
            </div>
        </div>
    </article>
    <?php
endwhile;

get_footer();
