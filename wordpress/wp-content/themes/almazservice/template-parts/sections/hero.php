<?php

declare(strict_types=1);

$post_id = (int) get_queried_object_id();
$hero = almaz_field('hero', [], $post_id);
if (! is_array($hero)) {
    $hero = [];
}

$defaults = [
    'badge' => '10+ лет · Россия',
    'title' => 'Электрощиты, автоматизация АЗС и ПНР под ключ',
    'text' => 'Проектирование, производство, пусконаладка и вентиляция для промышленных объектов и сетей АЗС.',
];
$hero = array_merge($defaults, $hero);

$btn_primary = almaz_link_array($hero['btn_primary'] ?? null, almaz_primary_cta_link()['url'], almaz_primary_cta_link()['title']);
$btn_secondary = almaz_link_array($hero['btn_secondary'] ?? null, get_post_type_archive_link('project') ?: '#', __('Наши проекты', 'almazservice'));
?>
<section class="section section--hero">
    <div class="container hero">
        <div class="hero__content">
            <?php if (! empty($hero['badge'])) : ?>
                <p class="hero__badge"><?php echo esc_html((string) $hero['badge']); ?></p>
            <?php endif; ?>
            <h1 class="hero__title"><?php echo esc_html((string) $hero['title']); ?></h1>
            <?php if (! empty($hero['text'])) : ?>
                <p class="hero__text"><?php echo esc_html((string) $hero['text']); ?></p>
            <?php endif; ?>
            <div class="hero__actions">
                <?php almaz_button($btn_primary); ?>
                <?php almaz_button($btn_secondary, 'btn btn--outline'); ?>
            </div>
        </div>
        <div class="hero__media">
            <?php
            if (! empty($hero['image']['url'])) {
                printf(
                    '<img src="%s" alt="%s" width="%d" height="%d" loading="eager">',
                    esc_url($hero['image']['url']),
                    esc_attr($hero['image']['alt'] ?? ''),
                    (int) ($hero['image']['width'] ?? 0),
                    (int) ($hero['image']['height'] ?? 0)
                );
            } else {
                echo '<div class="hero__placeholder">' . esc_html__('Фото: электрощит / объект', 'almazservice') . '</div>';
            }
            ?>
        </div>
    </div>
</section>
