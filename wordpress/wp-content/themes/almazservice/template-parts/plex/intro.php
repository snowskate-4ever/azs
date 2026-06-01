<?php

declare(strict_types=1);

$post_id = (int) get_queried_object_id();
$intro = almaz_field('intro', [], $post_id);
if (! is_array($intro)) {
    $intro = [];
}

$title = (string) ($intro['title'] ?? __('Электрощиты, автоматизация АЗС и ПНР под ключ', 'almazservice'));
$subtitle = (string) ($intro['subtitle'] ?? '');
$client_btn = almaz_link_array(
    $intro['client_btn'] ?? null,
    '#zayavka',
    (string) almaz_option('primary_cta_label', __('Стать клиентом', 'almazservice'))
);
?>
<section class="plex-intro">
    <div class="container">
        <h1 class="plex-intro__title"><?php echo esc_html($title); ?></h1>
        <?php if ($subtitle !== '') : ?>
            <p class="plex-intro__sub"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>
        <div class="plex-intro__cta">
            <?php almaz_button($client_btn, 'btn btn--primary btn--lg'); ?>
        </div>
    </div>
</section>
