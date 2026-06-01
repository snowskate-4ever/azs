<?php

declare(strict_types=1);

$post_id = (int) get_queried_object_id();
$lead = almaz_field('lead_form', [], $post_id);
if (! is_array($lead)) {
    $lead = [];
}

$title = (string) ($lead['title'] ?? __('Оставьте заявку', 'almazservice'));
$subtitle = (string) ($lead['subtitle'] ?? __('Свяжемся с вами в ближайшее время', 'almazservice'));
$interests_label = (string) ($lead['interests_label'] ?? __('Что вас интересует?', 'almazservice'));
$submit = (string) ($lead['submit_label'] ?? __('Оставить заявку', 'almazservice'));
$shortcode = (string) ($lead['form_shortcode'] ?? '');
$interests = almaz_lead_interests();
?>
<section class="plex-lead" id="zayavka">
    <div class="container">
        <header class="plex-lead__head">
            <h2 class="plex-lead__title"><?php echo esc_html($title); ?></h2>
            <?php if ($subtitle !== '') : ?>
                <p class="plex-lead__sub"><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>
        </header>
        <?php if ($shortcode !== '') : ?>
            <div class="plex-lead__form"><?php echo almaz_render_shortcode($shortcode); ?></div>
        <?php else : ?>
            <form class="plex-lead__form almaz-lead-form" method="post" action="#">
                <p class="almaz-lead-form__row">
                    <label for="lead-phone"><?php esc_html_e('Телефон', 'almazservice'); ?></label>
                    <input id="lead-phone" type="tel" name="phone" required placeholder="+7">
                </p>
                <p class="almaz-lead-form__row">
                    <label for="lead-city"><?php esc_html_e('Населённый пункт', 'almazservice'); ?></label>
                    <input id="lead-city" type="text" name="city" placeholder="<?php esc_attr_e('Ваш город', 'almazservice'); ?>">
                </p>
                <?php if ($interests !== []) : ?>
                    <fieldset class="almaz-lead-form__checks">
                        <legend><?php echo esc_html($interests_label); ?></legend>
                        <ul>
                            <?php foreach ($interests as $interest) : ?>
                                <li>
                                    <label>
                                        <input type="checkbox" name="interest[]" value="<?php echo esc_attr($interest); ?>">
                                        <?php echo esc_html($interest); ?>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </fieldset>
                <?php endif; ?>
                <p><button type="submit" class="btn btn--primary btn--lg"><?php echo esc_html($submit); ?></button></p>
                <p class="almaz-lead-form__hint"><?php esc_html_e('Заглушка формы. Подключите Contact Form 7 в поле «Шорткод CF7».', 'almazservice'); ?></p>
            </form>
        <?php endif; ?>
    </div>
</section>
