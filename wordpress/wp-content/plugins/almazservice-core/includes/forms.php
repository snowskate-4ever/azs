<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

final class Almaz_Forms
{
    public static function register(): void
    {
        add_shortcode('almaz_lead_form', [self::class, 'lead_form_placeholder']);
    }

    public static function lead_form_placeholder(): string
    {
        if (shortcode_exists('contact-form-7')) {
            return '<p class="almaz-notice">' . esc_html__(
                'Укажите шорткод Contact Form 7 в поле «Шорткод формы» на главной или на странице контактов.',
                'almazservice'
            ) . '</p>';
        }

        return '<form class="almaz-lead-form almaz-lead-form--placeholder" method="post" action="#">
            <p class="almaz-lead-form__row">
                <label for="almaz-ph-name">' . esc_html__('Имя', 'almazservice') . '</label>
                <input id="almaz-ph-name" type="text" name="name" required placeholder="' . esc_attr__('Ваше имя', 'almazservice') . '">
            </p>
            <p class="almaz-lead-form__row">
                <label for="almaz-ph-phone">' . esc_html__('Телефон', 'almazservice') . '</label>
                <input id="almaz-ph-phone" type="tel" name="phone" required placeholder="+7">
            </p>
            <p class="almaz-lead-form__row">
                <label for="almaz-ph-message">' . esc_html__('Сообщение', 'almazservice') . '</label>
                <textarea id="almaz-ph-message" name="message" rows="4" placeholder="' . esc_attr__('Кратко опишите задачу', 'almazservice') . '"></textarea>
            </p>
            <p><button type="submit" class="btn btn--primary btn--lg">' . esc_html__('Отправить', 'almazservice') . '</button></p>
            <p class="almaz-lead-form__hint">' . esc_html__(
                'Демо-форма без отправки. Подключите Contact Form 7 и укажите шорткод в настройках страницы.',
                'almazservice'
            ) . '</p>
        </form>';
    }
}
