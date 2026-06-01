<?php

declare(strict_types=1);

$post_id = (int) get_queried_object_id();
$teaser = almaz_field('projects_teaser', [], $post_id);
if (! is_array($teaser)) {
    $teaser = [];
}

$title = (string) ($teaser['title'] ?? __('Реализованные проекты', 'almazservice'));
$intro = (string) ($teaser['intro'] ?? '');
$projects = almaz_get_projects_teaser($teaser);
$link = almaz_link_array(
    $teaser['link'] ?? null,
    get_post_type_archive_link('project') ?: '#',
    __('Все проекты', 'almazservice')
);
?>
<section class="section section--projects">
    <div class="container">
        <div class="section__head">
            <div>
                <h2 class="section__title"><?php echo esc_html($title); ?></h2>
                <?php if ($intro !== '') : ?>
                    <p class="section__intro"><?php echo esc_html($intro); ?></p>
                <?php endif; ?>
            </div>
            <?php almaz_button($link, 'btn btn--outline'); ?>
        </div>
        <?php if ($projects !== []) : ?>
            <div class="grid grid--projects">
                <?php foreach ($projects as $project) : ?>
                    <?php almaz_project_card($project); ?>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="almaz-notice"><?php esc_html_e('Добавьте проекты в разделе «Проекты».', 'almazservice'); ?></p>
        <?php endif; ?>
    </div>
</section>
