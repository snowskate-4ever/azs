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

        return '<form class="almaz-form almaz-form--placeholder" method="post" action="#">
            <p><label>' . esc_html__('Имя', 'almazservice') . '<input type="text" name="name" required></label></p>
            <p><label>' . esc_html__('Телефон', 'almazservice') . '<input type="tel" name="phone" required></label></p>
            <p><button type="submit">' . esc_html__('Отправить', 'almazservice') . '</button></p>
            <p class="almaz-form__hint">' . esc_html__(
                'Заглушка. Подключите Contact Form 7 или другой плагин форм.',
                'almazservice'
            ) . '</p>
        </form>';
    }
}
