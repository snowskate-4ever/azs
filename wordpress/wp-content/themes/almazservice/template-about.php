<?php
/**
 * Template Name: О компании
 */

declare(strict_types=1);

get_header();

while (have_posts()) :
    the_post();
    $hero_title = (string) almaz_field('about_hero_title', get_the_title());
    $hero_text = (string) almaz_field('about_hero_text');
    $image = almaz_field('about_image');
    ?>
    <article <?php post_class('entry entry--about'); ?>>
        <div class="container section">
            <header class="entry__header entry__header--split">
                <div>
                    <h1 class="entry__title"><?php echo esc_html($hero_title); ?></h1>
                    <?php if ($hero_text !== '') : ?>
                        <div class="entry__lead"><?php echo wp_kses_post($hero_text); ?></div>
                    <?php endif; ?>
                </div>
                <?php if (is_array($image) && ! empty($image['url'])) : ?>
                    <div class="entry__side-media">
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
                    </div>
                <?php endif; ?>
            </header>
            <div class="entry__content"><?php the_content(); ?></div>
            <ul class="values grid grid--values">
                <?php for ($i = 1; $i <= 6; $i++) : ?>
                    <?php
                    $row = almaz_field('about_value_' . $i);
                    if (! is_array($row) || (($row['title'] ?? '') === '' && ($row['text'] ?? '') === '')) {
                        continue;
                    }
                    ?>
                    <li class="card card--value">
                        <?php if (! empty($row['title'])) : ?>
                            <h3><?php echo esc_html((string) $row['title']); ?></h3>
                        <?php endif; ?>
                        <?php if (! empty($row['text'])) : ?>
                            <p><?php echo esc_html((string) $row['text']); ?></p>
                        <?php endif; ?>
                    </li>
                <?php endfor; ?>
            </ul>
            <?php
            $cta = almaz_field('about_cta');
            if (is_array($cta) && ! empty($cta['title'])) :
                ?>
                <section class="section section--cta section--cta-inline">
                    <div class="cta cta--compact">
                        <h2 class="cta__title"><?php echo esc_html((string) $cta['title']); ?></h2>
                        <?php almaz_button($cta['button'] ?? null, 'btn btn--primary'); ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    </article>
    <?php
endwhile;

get_footer();
