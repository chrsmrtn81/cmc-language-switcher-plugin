<?php
/**
 * Plugin Name: CM Language Switcher
 * Plugin URI: https://example.com
 * Description: Multi-language URL-based language switching system with ACF field translation support
 * Version: 1.0.0
 * Author: CM Codeworks
 * Author URI: https://example.com
 * Text Domain: cm-language-switcher
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('CM_LANG_SWITCHER_VERSION', '1.0.0');
define('CM_LANG_SWITCHER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CM_LANG_SWITCHER_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include core files
require_once CM_LANG_SWITCHER_PLUGIN_DIR . 'includes/class-admin-settings.php';
require_once CM_LANG_SWITCHER_PLUGIN_DIR . 'includes/class-language-config.php';
require_once CM_LANG_SWITCHER_PLUGIN_DIR . 'includes/class-rewrite-rules.php';
require_once CM_LANG_SWITCHER_PLUGIN_DIR . 'includes/class-query-handler.php';
require_once CM_LANG_SWITCHER_PLUGIN_DIR . 'includes/class-template-loader.php';
require_once CM_LANG_SWITCHER_PLUGIN_DIR . 'includes/functions.php';

// Initialize admin settings (only in admin)
if (is_admin()) {
    CM_Language_Admin_Settings::get_instance();
}

// Initialize plugin immediately (not on plugins_loaded)
// This ensures query vars are registered early enough
CM_Language_Config::get_instance();
CM_Rewrite_Rules::get_instance();
CM_Query_Handler::get_instance();
CM_Template_Loader::get_instance();

// Activation hook
register_activation_hook(__FILE__, function() {
    // Initialize components if not already done
    CM_Language_Config::get_instance();
    CM_Rewrite_Rules::get_instance();
    CM_Query_Handler::get_instance();
    CM_Template_Loader::get_instance();

    // Manually add rewrite rules before flushing
    // The init action doesn't fire during activation, so we need to call this directly
    $rewrite_rules = CM_Rewrite_Rules::get_instance();
    $rewrite_rules->add_rewrite_rules();

    flush_rewrite_rules();
});

// Deactivation hook
register_deactivation_hook(__FILE__, function() {
    flush_rewrite_rules();
});
