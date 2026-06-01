<?php

declare(strict_types=1);

$post_id = (int) get_queried_object_id();
$title = (string) almaz_field('stats_title', '', $post_id);

$defaults = [
    ['value' => '10+', 'label' => __('лет на рынке', 'almazservice')],
    ['value' => '5', 'label' => __('направлений', 'almazservice')],
    ['value' => '24ч', 'label' => __('расчёт проекта', 'almazservice')],
    ['value' => 'РФ', 'label' => __('география работ', 'almazservice')],
];

$items = [];
for ($i = 1; $i <= 4; $i++) {
    $row = almaz_field('stat_' . $i, [], $post_id);
    if (is_array($row) && (! empty($row['value']) || ! empty($row['label']))) {
        $items[] = $row;
    } elseif (isset($defaults[$i - 1])) {
        $items[] = $defaults[$i - 1];
    }
}
?>
<section class="section section--stats">
    <div class="container">
        <?php if ($title !== '') : ?>
            <h2 class="section__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>
        <ul class="stats">
            <?php foreach ($items as $item) : ?>
                <li class="stats__item">
                    <span class="stats__value"><?php echo esc_html((string) ($item['value'] ?? '')); ?></span>
                    <span class="stats__label"><?php echo esc_html((string) ($item['label'] ?? '')); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
