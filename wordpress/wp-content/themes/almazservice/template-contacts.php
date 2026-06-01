<?php
/**
 * Template Name: Контакты
 */

declare(strict_types=1);

get_header();

$phone = (string) almaz_option('phone');
$email = (string) almaz_option('email');
$address = (string) almaz_option('address');
$phone_link = (string) almaz_option('phone_link');
if ($phone_link === '' && $phone !== '') {
    $phone_link = preg_replace('/[^\d+]/', '', $phone) ?: '';
}

while (have_posts()) :
    the_post();
    $intro = (string) almaz_field('contacts_intro');
    $form = (string) almaz_field('contacts_form_shortcode');
    $map = (string) almaz_field('contacts_map_embed');
    $has_contact_info = $phone !== '' || $email !== '' || $address !== '';
    ?>
    <article <?php post_class('entry entry--contacts'); ?>>
        <header class="page-hero page-hero--contacts">
            <div class="container">
                <h1 class="page-hero__title"><?php the_title(); ?></h1>
                <?php if ($intro !== '') : ?>
                    <div class="page-hero__lead"><?php echo wp_kses_post($intro); ?></div>
                <?php elseif (has_excerpt() || get_the_content() !== '') : ?>
                    <div class="page-hero__lead entry__content"><?php the_content(); ?></div>
                <?php else : ?>
                    <p class="page-hero__lead"><?php esc_html_e('Свяжитесь с нами по телефону, email или оставьте заявку — ответим в рабочее время.', 'almazservice'); ?></p>
                <?php endif; ?>
            </div>
        </header>

        <div class="container section contacts-section">
            <div class="contacts-layout">
                <aside class="contacts-layout__info">
                    <?php if ($has_contact_info) : ?>
                        <div class="contacts-card">
                            <h2 class="contacts-card__title"><?php esc_html_e('Реквизиты', 'almazservice'); ?></h2>
                            <ul class="contacts-list">
                                <?php if ($phone !== '') : ?>
                                    <li class="contacts-list__item">
                                        <span class="contacts-list__label"><?php esc_html_e('Телефон', 'almazservice'); ?></span>
                                        <?php if ($phone_link !== '') : ?>
                                            <a class="contacts-list__value" href="tel:<?php echo esc_attr($phone_link); ?>"><?php echo esc_html($phone); ?></a>
                                        <?php else : ?>
                                            <span class="contacts-list__value"><?php echo esc_html($phone); ?></span>
                                        <?php endif; ?>
                                    </li>
                                <?php endif; ?>
                                <?php if ($email !== '') : ?>
                                    <li class="contacts-list__item">
                                        <span class="contacts-list__label"><?php esc_html_e('Email', 'almazservice'); ?></span>
                                        <a class="contacts-list__value" href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if ($address !== '') : ?>
                                    <li class="contacts-list__item">
                                        <span class="contacts-list__label"><?php esc_html_e('Адрес', 'almazservice'); ?></span>
                                        <span class="contacts-list__value"><?php echo nl2br(esc_html($address)); ?></span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= 3; $i++) : ?>
                        <?php
                        $office = almaz_field('office_' . $i);
                        if (! is_array($office) || empty($office['title'])) {
                            continue;
                        }
                        ?>
                        <div class="contacts-card office-card">
                            <h3 class="office-card__title"><?php echo esc_html((string) $office['title']); ?></h3>
                            <?php if (! empty($office['address'])) : ?>
                                <p class="office-card__line"><?php echo nl2br(esc_html((string) $office['address'])); ?></p>
                            <?php endif; ?>
                            <?php if (! empty($office['phone'])) : ?>
                                <p class="office-card__line"><?php echo esc_html((string) $office['phone']); ?></p>
                            <?php endif; ?>
                            <?php if (! empty($office['hours'])) : ?>
                                <p class="office-card__line office-card__line--muted"><?php echo esc_html((string) $office['hours']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </aside>

                <div class="contacts-layout__form">
                    <div class="contacts-card contacts-card--form">
                        <h2 class="contacts-card__title"><?php esc_html_e('Напишите нам', 'almazservice'); ?></h2>
                        <?php echo almaz_render_shortcode($form); ?>
                    </div>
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
