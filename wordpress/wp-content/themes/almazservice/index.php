<?php

declare(strict_types=1);

get_header();
?>
<div class="container section">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : ?>
            <?php the_post(); ?>
            <article <?php post_class('entry'); ?>>
                <h1 class="entry__title"><?php the_title(); ?></h1>
                <div class="entry__content"><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p><?php esc_html_e('Записей пока нет.', 'almazservice'); ?></p>
    <?php endif; ?>
</div>
<?php
get_footer();
