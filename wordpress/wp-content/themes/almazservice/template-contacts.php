<?php
/**
 * Template Name: Контакты
 */

declare(strict_types=1);

get_header();

$phone = (string) almaz_option('phone');
$email = (string) almaz_option('email');
$address = (string) almaz_option('address');

while (have_posts()) :
    the_post();
    $intro = (string) almaz_field('contacts_intro');
    $form = (string) almaz_field('contacts_form_shortcode');
    $map = (string) almaz_field('contacts_map_embed');
    ?>
    <article <?php post_class('entry entry--contacts'); ?>>
        <div class="container section">
            <h1 class="entry__title"><?php the_title(); ?></h1>
            <?php if ($intro !== '') : ?>
                <div class="entry__lead"><?php echo wp_kses_post($intro); ?></div>
            <?php else : ?>
                <div class="entry__content"><?php the_content(); ?></div>
            <?php endif; ?>
            <div class="contacts-layout">
                <div class="contacts-layout__info">
                    <ul class="contacts-list">
                        <?php if ($phone !== '') : ?>
                            <li><strong><?php esc_html_e('Телефон', 'almazservice'); ?>:</strong> <?php echo esc_html($phone); ?></li>
                        <?php endif; ?>
                        <?php if ($email !== '') : ?>
                            <li><strong><?php esc_html_e('Email', 'almazservice'); ?>:</strong> <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li>
                        <?php endif; ?>
                        <?php if ($address !== '') : ?>
                            <li><strong><?php esc_html_e('Адрес', 'almazservice'); ?>:</strong> <?php echo nl2br(esc_html($address)); ?></li>
                        <?php endif; ?>
                    </ul>
                    <?php for ($i = 1; $i <= 3; $i++) : ?>
                        <?php
                        $office = almaz_field('office_' . $i);
                        if (! is_array($office) || empty($office['title'])) {
                            continue;
                        }
                        ?>
                        <div class="office card">
                            <h3><?php echo esc_html((string) $office['title']); ?></h3>
                            <?php if (! empty($office['address'])) : ?><p><?php echo nl2br(esc_html((string) $office['address'])); ?></p><?php endif; ?>
                            <?php if (! empty($office['phone'])) : ?><p><?php echo esc_html((string) $office['phone']); ?></p><?php endif; ?>
                            <?php if (! empty($office['hours'])) : ?><p><?php echo esc_html((string) $office['hours']); ?></p><?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
                <div class="contacts-layout__form">
                    <?php echo almaz_render_shortcode($form); ?>
                </div>
            </div>
            <?php if ($map !== '') : ?>
                <div class="contacts-map">
                    <?php
                    echo wp_kses($map, [
                        'iframe' => [
                            'src' => true,
                            'width' => true,
                            'height' => true,
                            'style' => true,
                            'allowfullscreen' => true,
                            'loading' => true,
                            'referrerpolicy' => true,
                        ],
                    ]);
                    ?>
                </div>
            <?php endif; ?>
        </div>
    </article>
    <?php
endwhile;

get_footer();
