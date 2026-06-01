<?php

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

define('ALMAZ_THEME_VERSION', '1.0.0');
define('ALMAZ_THEME_PATH', get_template_directory());
define('ALMAZ_THEME_URI', get_template_directory_uri());

require_once ALMAZ_THEME_PATH . '/inc/setup.php';
require_once ALMAZ_THEME_PATH . '/inc/helpers.php';
require_once ALMAZ_THEME_PATH . '/inc/template-tags.php';

Almaz_Theme_Setup::init();
