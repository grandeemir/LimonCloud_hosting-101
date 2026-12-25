<?php
/**
 * Hosting 101 Theme Bootstrap
 *
 * @package Hosting101
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('H101_VERSION', '2.0.27');
define('H101_DIR', get_template_directory());
define('H101_URI', get_template_directory_uri());

$h101_modules = [
    '/inc/setup.php',
    '/inc/helpers.php',
    '/inc/customizer.php',
    '/inc/post-types.php',
    '/inc/rest-api.php',
    '/inc/schema.php',
    '/inc/seeder.php',
];

foreach ($h101_modules as $module) {
    $path = H101_DIR . $module;
    if (file_exists($path)) {
        require_once $path;
    }
}
