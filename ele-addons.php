<?php
/**
 * Plugin Name: Ele Addons for Elementor
 * Plugin URI: https://github.com/WebDevStudios/custom-post-type-ui/
 * Description: Admin UI panel for registering custom post types and taxonomies
 * Author: WebDevStudios
 * Version: 1.18.1
 * Author URI: https://webdevstudios.com/
 * Text Domain: custom-post-type-ui
 * Domain Path: /languages
 * License: GPL-2.0+
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 */


namespace Saki\EleAddons;

if (!defined('ABSPATH')) {
    exit;
}

define('ELE_ADDONS_VERSION', time());
define('ELE_ADDONS_PATH', plugin_dir_path(__FILE__));
define('ELE_ADDONS_URL', plugin_dir_url(__FILE__));

// if (file_exists(__DIR__ . '/includes/EleAddons.php')) {
//     include_once __DIR__ . '/includes/EleAddons.php';
// }

// $ele_addons = new EleAddons();
// $ele_addons->init();

if (!class_exists(EleAddons::class) && is_readable(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

// if (class_exists(EleAddons::class)) {
//     // $ele_addons = new EleAddons();
//     // $ele_addons->init();

//     EleAddons::get_instance()->init();
// }

class_exists(EleAddons::class) && EleAddons::get_instance()->init();
