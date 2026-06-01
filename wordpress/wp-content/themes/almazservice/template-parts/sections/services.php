<?php

declare(strict_types=1);

$post_id = (int) get_queried_object_id();
$section = almaz_field('services_section', [], $post_id);
if (! is_array($section)) {
    $section = [];
}

$title = (string) ($section['title'] ?? __('Услуги', 'almazservice'));
$intro = (string) ($section['intro'] ?? '');
$services = almaz_get_services_for_section($section);
?>
<section class="section section--services" id="services">
    <div class="container">
        <h2 class="section__title"><?php echo esc_html($title); ?></h2>
        <?php if ($intro !== '') : ?>
            <p class="section__intro"><?php echo esc_html($intro); ?></p>
        <?php endif; ?>
        <?php if ($services !== []) : ?>
            <div class="grid grid--services">
                <?php foreach ($services as $service) : ?>
                    <?php almaz_service_card($service); ?>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="almaz-notice"><?php esc_html_e('Добавьте услуги в разделе «Услуги» в админке.', 'almazservice'); ?></p>
        <?php endif; ?>
    </div>
</section>
