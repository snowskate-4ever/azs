<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

final class Almaz_ACF_Fields
{
    public static function register(): void
    {
        add_action('acf/init', [self::class, 'register_fields']);
    }

    public static function register_fields(): void
    {
        if (! function_exists('acf_add_options_page')) {
            return;
        }

        acf_add_options_page([
            'page_title' => 'Настройки сайта',
            'menu_title' => 'Настройки сайта',
            'menu_slug' => 'almaz-settings',
            'capability' => 'edit_pages',
            'redirect' => false,
            'position' => 59,
            'icon_url' => 'dashicons-admin-generic',
        ]);

        self::options_fields();
        self::homepage_fields();
        self::service_fields();
        self::project_fields();
        self::about_page_fields();
        self::contacts_page_fields();
    }

    private static function options_fields(): void
    {
        acf_add_local_field_group([
            'key' => 'group_almaz_options',
            'title' => 'Контакты и шапка',
            'fields' => [
                [
                    'key' => 'field_almaz_company_name',
                    'label' => 'Название компании',
                    'name' => 'company_name',
                    'type' => 'text',
                    'default_value' => 'АлмазСервис',
                ],
                [
                    'key' => 'field_almaz_logo',
                    'label' => 'Логотип',
                    'name' => 'logo',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                ],
                [
                    'key' => 'field_almaz_phone',
                    'label' => 'Телефон (шапка)',
                    'name' => 'phone',
                    'type' => 'text',
                    'default_value' => '+7 (800) 000-00-00',
                ],
                [
                    'key' => 'field_almaz_phone_link',
                    'label' => 'Телефон для ссылки tel:',
                    'name' => 'phone_link',
                    'type' => 'text',
                    'instructions' => 'Только цифры и +, например +78000000000',
                ],
                [
                    'key' => 'field_almaz_email',
                    'label' => 'Email',
                    'name' => 'email',
                    'type' => 'email',
                ],
                [
                    'key' => 'field_almaz_address',
                    'label' => 'Адрес',
                    'name' => 'address',
                    'type' => 'textarea',
                    'rows' => 2,
                ],
                [
                    'key' => 'field_almaz_header_cta_label',
                    'label' => 'Кнопка в шапке',
                    'name' => 'header_cta_label',
                    'type' => 'text',
                    'default_value' => 'Стать клиентом',
                ],
                [
                    'key' => 'field_almaz_header_cta_url',
                    'label' => 'Ссылка кнопки в шапке',
                    'name' => 'header_cta_url',
                    'type' => 'link',
                ],
                [
                    'key' => 'field_almaz_header_feedback_label',
                    'label' => 'Кнопка «Обратная связь»',
                    'name' => 'header_feedback_label',
                    'type' => 'text',
                    'default_value' => 'Обратная связь',
                ],
                [
                    'key' => 'field_almaz_header_feedback_url',
                    'label' => 'Ссылка «Обратная связь»',
                    'name' => 'header_feedback_url',
                    'type' => 'link',
                    'instructions' => 'Обычно якорь #zayavka на главной',
                ],
                [
                    'key' => 'field_almaz_home_layout',
                    'label' => 'Макет главной страницы',
                    'name' => 'home_layout',
                    'type' => 'select',
                    'choices' => [
                        'plex' => 'PlexPoint-стиль (плитки + spotlight + форма)',
                        'classic' => 'Классический (hero + сетка карточек)',
                    ],
                    'default_value' => 'plex',
                ],
                [
                    'key' => 'field_almaz_primary_cta_label',
                    'label' => 'Основной CTA (по умолчанию)',
                    'name' => 'primary_cta_label',
                    'type' => 'text',
                    'default_value' => 'Получить расчёт',
                ],
                [
                    'key' => 'field_almaz_visual_concept',
                    'label' => 'Визуальная концепция',
                    'name' => 'visual_concept',
                    'type' => 'select',
                    'choices' => ['C' => 'C — Светлый минимализм (утверждено)'],
                    'default_value' => 'C',
                    'instructions' => 'Утверждено заказчиком. Стили темы зафиксированы под C.',
                ],
                [
                    'key' => 'field_almaz_primary_cta_url',
                    'label' => 'Ссылка основного CTA',
                    'name' => 'primary_cta_url',
                    'type' => 'link',
                ],
                [
                    'key' => 'field_almaz_footer_text',
                    'label' => 'Текст в подвале',
                    'name' => 'footer_text',
                    'type' => 'textarea',
                    'rows' => 2,
                    'default_value' => '© ООО «АлмазСервис». Все права защищены.',
                ],
                [
                    'key' => 'field_almaz_social',
                    'label' => 'Соцсети',
                    'name' => 'social_links',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => self::social_subfields(),
                ],
                [
                    'key' => 'field_almaz_tab_archives',
                    'label' => 'Архивы услуг и проектов',
                    'type' => 'tab',
                ],
                ['key' => 'field_almaz_services_archive_title', 'label' => 'Заголовок архива услуг', 'name' => 'services_archive_title', 'type' => 'text', 'default_value' => 'Услуги'],
                ['key' => 'field_almaz_services_archive_intro', 'label' => 'Текст архива услуг', 'name' => 'services_archive_intro', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic'],
                ['key' => 'field_almaz_projects_archive_title', 'label' => 'Заголовок архива проектов', 'name' => 'projects_archive_title', 'type' => 'text', 'default_value' => 'Проекты'],
                ['key' => 'field_almaz_projects_archive_intro', 'label' => 'Текст архива проектов', 'name' => 'projects_archive_intro', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic'],
                [
                    'key' => 'field_almaz_tab_footer',
                    'label' => 'Подвал (PlexPoint-стиль)',
                    'type' => 'tab',
                ],
                ['key' => 'field_almaz_footer_cta_title', 'label' => 'Заголовок блока контактов', 'name' => 'footer_cta_title', 'type' => 'text', 'default_value' => 'Первый шаг к сотрудничеству — оставьте заявку'],
                ['key' => 'field_almaz_footer_secondary_cta', 'label' => 'Вторая кнопка в подвале', 'name' => 'footer_secondary_cta', 'type' => 'link', 'instructions' => 'Напр. «Записаться на презентацию»'],
            ],
            'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'almaz-settings']]],
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    private static function social_subfields(): array
    {
        $items = [];
        for ($i = 1; $i <= 4; $i++) {
            $items[] = [
                'key' => 'field_almaz_social_' . $i,
                'label' => 'Ссылка ' . $i,
                'name' => 'link_' . $i,
                'type' => 'link',
            ];
        }

        return $items;
    }

    private static function homepage_fields(): void
    {
        acf_add_local_field_group([
            'key' => 'group_almaz_home',
            'title' => 'Главная — блоки страницы',
            'fields' => array_merge(
                self::section_toggle('intro', 'Заголовок (PlexPoint)'),
                self::intro_fields(),
                self::section_toggle('tiles', 'Плитки направлений'),
                self::tiles_fields(),
                self::section_toggle('spotlights', 'Блоки «Узнать больше»'),
                self::spotlights_fields(),
                self::section_toggle('hero', 'Hero классический'),
                self::hero_fields(),
                self::section_toggle('stats', 'Блок цифр'),
                self::stats_fields(),
                self::section_toggle('services', 'Сетка услуг (классика)'),
                self::services_section_fields(),
                self::section_toggle('projects', 'Тизер проектов'),
                self::projects_teaser_fields(),
                self::section_toggle('lead', 'Форма заявки'),
                self::lead_form_fields(),
                self::section_toggle('cta', 'CTA полоса (классика)'),
                self::cta_fields(),
            ),
            'location' => [[['param' => 'page_type', 'operator' => '==', 'value' => 'front_page']]],
            'position' => 'acf_after_title',
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    private static function section_toggle(string $slug, string $label): array
    {
        return [[
            'key' => 'field_almaz_show_' . $slug,
            'label' => 'Показать: ' . $label,
            'name' => 'show_' . $slug,
            'type' => 'true_false',
            'default_value' => 1,
            'ui' => 1,
        ]];
    }

    /** @return array<int, array<string, mixed>> */
    private static function intro_fields(): array
    {
        return [
            [
                'key' => 'field_almaz_intro',
                'label' => 'Вступление',
                'name' => 'intro',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_almaz_intro_title', 'label' => 'H1', 'name' => 'title', 'type' => 'text', 'default_value' => 'Электрощиты, автоматизация АЗС и ПНР под ключ'],
                    ['key' => 'field_almaz_intro_sub', 'label' => 'Подзаголовок (необяз.)', 'name' => 'subtitle', 'type' => 'text'],
                    ['key' => 'field_almaz_intro_client_btn', 'label' => 'Кнопка «Стать клиентом»', 'name' => 'client_btn', 'type' => 'link'],
                ],
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private static function tiles_fields(): array
    {
        return [
            [
                'key' => 'field_almaz_tiles',
                'label' => 'Плитки',
                'name' => 'tiles',
                'type' => 'group',
                'sub_fields' => [
                    [
                        'key' => 'field_almaz_tiles_mode',
                        'label' => 'Источник',
                        'name' => 'mode',
                        'type' => 'select',
                        'choices' => [
                            'auto' => 'Все услуги из раздела «Услуги»',
                            'pick' => 'Выбрать вручную',
                        ],
                        'default_value' => 'auto',
                    ],
                    [
                        'key' => 'field_almaz_tiles_pick',
                        'label' => 'Услуги на плитках',
                        'name' => 'picked',
                        'type' => 'relationship',
                        'post_type' => ['service'],
                        'return_format' => 'object',
                        'conditional_logic' => [[[
                            'field' => 'field_almaz_tiles_mode',
                            'operator' => '==',
                            'value' => 'pick',
                        ]]],
                    ],
                ],
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private static function spotlights_fields(): array
    {
        return [
            [
                'key' => 'field_almaz_spotlights',
                'label' => 'Spotlight-секции',
                'name' => 'spotlights',
                'type' => 'group',
                'sub_fields' => [
                    [
                        'key' => 'field_almaz_spotlights_mode',
                        'label' => 'Какие услуги показывать',
                        'name' => 'mode',
                        'type' => 'select',
                        'choices' => [
                            'auto' => 'Все услуги по порядку',
                            'pick' => 'Выбрать вручную',
                        ],
                        'default_value' => 'auto',
                    ],
                    [
                        'key' => 'field_almaz_spotlights_pick',
                        'label' => 'Выбранные',
                        'name' => 'picked',
                        'type' => 'relationship',
                        'post_type' => ['service'],
                        'return_format' => 'object',
                        'conditional_logic' => [[[
                            'field' => 'field_almaz_spotlights_mode',
                            'operator' => '==',
                            'value' => 'pick',
                        ]]],
                    ],
                ],
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private static function lead_form_fields(): array
    {
        $interest_fields = [];
        for ($i = 1; $i <= 6; $i++) {
            $interest_fields[] = [
                'key' => 'field_almaz_interest_' . $i,
                'label' => 'Пункт ' . $i,
                'name' => 'interest_' . $i,
                'type' => 'text',
            ];
        }

        return [
            [
                'key' => 'field_almaz_lead',
                'label' => 'Форма заявки',
                'name' => 'lead_form',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array_merge(
                    [
                        ['key' => 'field_almaz_lead_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text', 'default_value' => 'Оставьте заявку'],
                        ['key' => 'field_almaz_lead_sub', 'label' => 'Подзаголовок', 'name' => 'subtitle', 'type' => 'text', 'default_value' => 'Свяжемся с вами в ближайшее время'],
                        ['key' => 'field_almaz_lead_interests_label', 'label' => 'Подпись к чекбоксам', 'name' => 'interests_label', 'type' => 'text', 'default_value' => 'Что вас интересует?'],
                        ['key' => 'field_almaz_lead_use_service_list', 'label' => 'Чекбоксы из списка услуг', 'name' => 'use_service_list', 'type' => 'true_false', 'default_value' => 1, 'ui' => 1],
                    ],
                    $interest_fields,
                    [
                        ['key' => 'field_almaz_lead_shortcode', 'label' => 'Шорткод CF7 (заменяет заглушку)', 'name' => 'form_shortcode', 'type' => 'text'],
                        ['key' => 'field_almaz_lead_btn', 'label' => 'Текст кнопки отправки', 'name' => 'submit_label', 'type' => 'text', 'default_value' => 'Оставить заявку'],
                    ]
                ),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private static function hero_fields(): array
    {
        return [
            [
                'key' => 'field_almaz_hero',
                'label' => 'Hero',
                'name' => 'hero',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_almaz_hero_badge', 'label' => 'Бейдж', 'name' => 'badge', 'type' => 'text', 'default_value' => '10+ лет · Россия'],
                    ['key' => 'field_almaz_hero_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text', 'default_value' => 'Электрощиты, автоматизация АЗС и ПНР под ключ'],
                    ['key' => 'field_almaz_hero_text', 'label' => 'Подзаголовок', 'name' => 'text', 'type' => 'textarea', 'rows' => 3],
                    ['key' => 'field_almaz_hero_image', 'label' => 'Изображение', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'],
                    ['key' => 'field_almaz_hero_btn_primary', 'label' => 'Кнопка основная', 'name' => 'btn_primary', 'type' => 'link'],
                    ['key' => 'field_almaz_hero_btn_secondary', 'label' => 'Кнопка вторичная', 'name' => 'btn_secondary', 'type' => 'link'],
                ],
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private static function stats_fields(): array
    {
        $fields = [
            [
                'key' => 'field_almaz_stats_title',
                'label' => 'Заголовок секции (необязательно)',
                'name' => 'stats_title',
                'type' => 'text',
            ],
        ];

        for ($i = 1; $i <= 4; $i++) {
            $fields[] = [
                'key' => 'field_almaz_stat_' . $i,
                'label' => 'Показатель ' . $i,
                'name' => 'stat_' . $i,
                'type' => 'group',
                'layout' => 'row',
                'sub_fields' => [
                    ['key' => 'field_almaz_stat_' . $i . '_value', 'label' => 'Число', 'name' => 'value', 'type' => 'text', 'wrapper' => ['width' => '30']],
                    ['key' => 'field_almaz_stat_' . $i . '_label', 'label' => 'Подпись', 'name' => 'label', 'type' => 'text', 'wrapper' => ['width' => '70']],
                ],
            ];
        }

        return $fields;
    }

    /** @return array<int, array<string, mixed>> */
    private static function services_section_fields(): array
    {
        return [
            [
                'key' => 'field_almaz_services_section',
                'label' => 'Секция услуг',
                'name' => 'services_section',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_almaz_services_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text', 'default_value' => 'Услуги'],
                    ['key' => 'field_almaz_services_intro', 'label' => 'Вступление', 'name' => 'intro', 'type' => 'textarea', 'rows' => 2],
                    [
                        'key' => 'field_almaz_services_mode',
                        'label' => 'Откуда брать карточки',
                        'name' => 'mode',
                        'type' => 'select',
                        'choices' => [
                            'auto' => 'Все услуги (по порядку из раздела «Услуги»)',
                            'pick' => 'Выбрать вручную',
                        ],
                        'default_value' => 'auto',
                    ],
                    [
                        'key' => 'field_almaz_services_pick',
                        'label' => 'Выбранные услуги',
                        'name' => 'picked',
                        'type' => 'relationship',
                        'post_type' => ['service'],
                        'filters' => ['search'],
                        'min' => 0,
                        'max' => 12,
                        'return_format' => 'object',
                        'conditional_logic' => [[[
                            'field' => 'field_almaz_services_mode',
                            'operator' => '==',
                            'value' => 'pick',
                        ]]],
                    ],
                ],
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private static function projects_teaser_fields(): array
    {
        return [
            [
                'key' => 'field_almaz_projects_teaser',
                'label' => 'Тизер проектов',
                'name' => 'projects_teaser',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_almaz_projects_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text', 'default_value' => 'Реализованные проекты'],
                    ['key' => 'field_almaz_projects_intro', 'label' => 'Текст', 'name' => 'intro', 'type' => 'textarea', 'rows' => 2],
                    [
                        'key' => 'field_almaz_projects_count',
                        'label' => 'Сколько карточек',
                        'name' => 'count',
                        'type' => 'number',
                        'default_value' => 3,
                        'min' => 1,
                        'max' => 12,
                    ],
                    [
                        'key' => 'field_almaz_projects_pick',
                        'label' => 'Или выберите проекты вручную',
                        'name' => 'picked',
                        'type' => 'relationship',
                        'post_type' => ['project'],
                        'return_format' => 'object',
                    ],
                    ['key' => 'field_almaz_projects_link', 'label' => 'Кнопка «Все проекты»', 'name' => 'link', 'type' => 'link'],
                ],
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private static function cta_fields(): array
    {
        return [
            [
                'key' => 'field_almaz_cta',
                'label' => 'CTA-блок',
                'name' => 'cta',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_almaz_cta_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text', 'default_value' => 'Отправьте ТЗ — рассчитаем срок и стоимость'],
                    ['key' => 'field_almaz_cta_text', 'label' => 'Подзаголовок', 'name' => 'text', 'type' => 'text', 'default_value' => 'Перезвоним в течение рабочего дня'],
                    ['key' => 'field_almaz_cta_btn', 'label' => 'Кнопка', 'name' => 'button', 'type' => 'link'],
                    ['key' => 'field_almaz_cta_form_shortcode', 'label' => 'Шорткод формы (CF7 и др.)', 'name' => 'form_shortcode', 'type' => 'text', 'instructions' => 'Например: [contact-form-7 id="123"]'],
                ],
            ],
        ];
    }

    private static function service_fields(): void
    {
        acf_add_local_field_group([
            'key' => 'group_almaz_service',
            'title' => 'Карточка услуги',
            'fields' => [
                ['key' => 'field_almaz_service_brand', 'label' => 'Бренд на плитке (коротко)', 'name' => 'brand_label', 'type' => 'text', 'instructions' => 'Напр. «ПНР», «Терминалы»'],
                ['key' => 'field_almaz_service_tile_sub', 'label' => 'Подзаголовок на плитке', 'name' => 'tile_subtitle', 'type' => 'text'],
                ['key' => 'field_almaz_service_anchor', 'label' => 'Якорь секции', 'name' => 'anchor_id', 'type' => 'text', 'instructions' => 'Латиница, без #: service-commissioning'],
                ['key' => 'field_almaz_service_spotlight', 'label' => 'Текст блока «Узнать больше»', 'name' => 'spotlight_text', 'type' => 'textarea', 'rows' => 4],
                ['key' => 'field_almaz_service_icon', 'label' => 'Иконка (SVG/PNG)', 'name' => 'icon', 'type' => 'image', 'return_format' => 'array'],
                ['key' => 'field_almaz_service_teaser', 'label' => 'Краткое описание (карточка)', 'name' => 'teaser', 'type' => 'textarea', 'rows' => 3],
                ['key' => 'field_almaz_service_features', 'label' => 'Преимущества (по одному в строке)', 'name' => 'features', 'type' => 'textarea', 'instructions' => 'Каждый пункт с новой строки'],
                ['key' => 'field_almaz_service_cta', 'label' => 'Кнопка на странице услуги', 'name' => 'cta', 'type' => 'link'],
            ],
            'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'service']]],
        ]);
    }

    private static function project_fields(): void
    {
        acf_add_local_field_group([
            'key' => 'group_almaz_project',
            'title' => 'Карточка проекта',
            'fields' => [
                ['key' => 'field_almaz_project_client', 'label' => 'Заказчик', 'name' => 'client', 'type' => 'text'],
                ['key' => 'field_almaz_project_year', 'label' => 'Год', 'name' => 'year', 'type' => 'text'],
                ['key' => 'field_almaz_project_location', 'label' => 'Локация', 'name' => 'location', 'type' => 'text'],
                [
                    'key' => 'field_almaz_project_gallery',
                    'label' => 'Галерея',
                    'name' => 'gallery',
                    'type' => 'gallery',
                    'return_format' => 'array',
                    'instructions' => 'Требует ACF PRO. Без PRO используйте «Изображение записи» + контент.',
                ],
                [
                    'key' => 'field_almaz_project_related_services',
                    'label' => 'Услуги в проекте',
                    'name' => 'related_services',
                    'type' => 'relationship',
                    'post_type' => ['service'],
                    'return_format' => 'object',
                ],
            ],
            'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'project']]],
        ]);
    }

    private static function about_page_fields(): void
    {
        acf_add_local_field_group([
            'key' => 'group_almaz_about',
            'title' => 'О компании — доп. блоки',
            'fields' => [
                ['key' => 'field_almaz_about_hero_title', 'label' => 'Заголовок H1 (если пусто — заголовок страницы)', 'name' => 'about_hero_title', 'type' => 'text'],
                ['key' => 'field_almaz_about_hero_text', 'label' => 'Лид-абзац', 'name' => 'about_hero_text', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0],
                ['key' => 'field_almaz_about_image', 'label' => 'Фото', 'name' => 'about_image', 'type' => 'image', 'return_format' => 'array'],
                [
                    'key' => 'field_almaz_about_values',
                    'label' => 'Ценности / факты (до 6)',
                    'name' => 'about_values',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => self::numbered_groups('about_value', 'Пункт', ['title' => 'text', 'text' => 'textarea'], 6),
                ],
                [
                    'key' => 'field_almaz_about_cta',
                    'label' => 'CTA внизу страницы',
                    'name' => 'about_cta',
                    'type' => 'group',
                    'sub_fields' => [
                        ['key' => 'field_almaz_about_cta_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'],
                        ['key' => 'field_almaz_about_cta_btn', 'label' => 'Кнопка', 'name' => 'button', 'type' => 'link'],
                    ],
                ],
            ],
            'location' => [[['param' => 'page_template', 'operator' => '==', 'value' => 'template-about.php']]],
        ]);
    }

    private static function contacts_page_fields(): void
    {
        acf_add_local_field_group([
            'key' => 'group_almaz_contacts',
            'title' => 'Контакты',
            'fields' => [
                ['key' => 'field_almaz_contacts_intro', 'label' => 'Текст над формой', 'name' => 'contacts_intro', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic'],
                ['key' => 'field_almaz_contacts_form', 'label' => 'Шорткод формы', 'name' => 'contacts_form_shortcode', 'type' => 'text'],
                ['key' => 'field_almaz_contacts_map', 'label' => 'Код карты (iframe)', 'name' => 'contacts_map_embed', 'type' => 'textarea', 'rows' => 4],
                [
                    'key' => 'field_almaz_contacts_offices',
                    'label' => 'Офисы / филиалы',
                    'name' => 'contacts_offices',
                    'type' => 'group',
                    'sub_fields' => self::numbered_groups('office', 'Офис', [
                        'title' => 'text',
                        'address' => 'textarea',
                        'phone' => 'text',
                        'hours' => 'text',
                    ], 3),
                ],
            ],
            'location' => [[['param' => 'page_template', 'operator' => '==', 'value' => 'template-contacts.php']]],
        ]);
    }

    /**
     * @param array<string, string> $subfield_types
     * @return array<int, array<string, mixed>>
     */
    private static function numbered_groups(string $prefix, string $label, array $subfield_types, int $count): array
    {
        $groups = [];
        for ($i = 1; $i <= $count; $i++) {
            $sub = [];
            foreach ($subfield_types as $name => $type) {
                $sub[] = [
                    'key' => 'field_almaz_' . $prefix . '_' . $i . '_' . $name,
                    'label' => ucfirst($name),
                    'name' => $name,
                    'type' => $type,
                    'rows' => $type === 'textarea' ? 2 : null,
                ];
            }
            $groups[] = [
                'key' => 'field_almaz_' . $prefix . '_' . $i,
                'label' => $label . ' ' . $i,
                'name' => $prefix . '_' . $i,
                'type' => 'group',
                'layout' => 'row',
                'sub_fields' => $sub,
            ];
        }

        return $groups;
    }

}
