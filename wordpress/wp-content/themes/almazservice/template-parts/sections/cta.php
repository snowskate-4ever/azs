<?php

declare(strict_types=1);

$post_id = (int) get_queried_object_id();
$cta = almaz_field('cta', [], $post_id);
if (! is_array($cta)) {
    $cta = [];
}

$title = (string) ($cta['title'] ?? __('Отправьте ТЗ — рассчитаем срок и стоимость', 'almazservice'));
$text = (string) ($cta['text'] ?? __('Перезвоним в течение рабочего дня', 'almazservice'));
$btn = almaz_link_array($cta['button'] ?? null, almaz_primary_cta_link()['url'], almaz_primary_cta_link()['title']);
$shortcode = (string) ($cta['form_shortcode'] ?? '');
?>
<section class="section section--cta">
    <div class="container cta">
        <div class="cta__content">
            <h2 class="cta__title"><?php echo esc_html($title); ?></h2>
            <?php if ($text !== '') : ?>
                <p class="cta__text"><?php echo esc_html($text); ?></p>
            <?php endif; ?>
            <?php almaz_button($btn); ?>
        </div>
        <div class="cta__form">
            <?php echo almaz_render_shortcode($shortcode); ?>
        </div>
    </div>
</section>
