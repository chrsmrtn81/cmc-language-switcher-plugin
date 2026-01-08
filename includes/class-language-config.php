<?php
/**
 * Language Configuration Class
 * Single source of truth for all language settings
 */

if (!defined('ABSPATH')) {
    exit;
}

class CM_Language_Config {
    private static $instance = null;

    /**
     * Available language codes (excluding default)
     * @var array
     */
    private $non_default_languages = [];

    /**
     * All available languages (including default)
     * @var array
     */
    private $all_languages = [];

    /**
     * Default language
     * @var string
     */
    private $default_language = 'en';

    /**
     * Custom post types that need language URL support
     * Format: ['post_type' => 'slug']
     * @var array
     */
    private $custom_post_types = [
        'event' => 'events',
    ];

    private function __construct() {
        // Load settings from admin settings or use defaults
        $settings = $this->get_settings_from_admin();

        $this->default_language = $settings['default_language'];
        $this->all_languages = $settings['available_languages'];

        // Non-default languages are all languages except the default
        $this->non_default_languages = array_filter(
            $this->all_languages,
            function($lang) {
                return $lang !== $this->default_language;
            }
        );

        // Allow filtering of configuration (for advanced users)
        $this->non_default_languages = apply_filters('cm_lang_switcher_non_default_languages', $this->non_default_languages);
        $this->all_languages = apply_filters('cm_lang_switcher_all_languages', $this->all_languages);
        $this->default_language = apply_filters('cm_lang_switcher_default_language', $this->default_language);
        $this->custom_post_types = apply_filters('cm_lang_switcher_custom_post_types', $this->custom_post_types);
    }

    /**
     * Get settings from admin settings page
     * @return array
     */
    private function get_settings_from_admin() {
        // Avoid circular dependency - check if admin settings class exists
        if (class_exists('CM_Language_Admin_Settings')) {
            return CM_Language_Admin_Settings::get_settings();
        }

        // Fallback to hardcoded defaults if admin class not loaded yet
        return [
            'default_language' => 'en',
            'available_languages' => ['en', 'th', 'zh'],
        ];
    }

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get languages for rewrite rules (non-default only)
     * @return array
     */
    public function get_non_default_languages() {
        return $this->non_default_languages;
    }

    /**
     * Get all available languages
     * @return array
     */
    public function get_all_languages() {
        return $this->all_languages;
    }

    /**
     * Get default language
     * @return string
     */
    public function get_default_language() {
        return $this->default_language;
    }

    /**
     * Get custom post types configuration
     * @return array
     */
    public function get_custom_post_types() {
        return $this->custom_post_types;
    }

    /**
     * Check if a language code is valid
     * @param string $lang_code
     * @return bool
     */
    public function is_valid_language($lang_code) {
        return in_array($lang_code, $this->all_languages, true);
    }

    /**
     * Check if language code is non-default (needs URL prefix)
     * @param string $lang_code
     * @return bool
     */
    public function is_non_default_language($lang_code) {
        return in_array($lang_code, $this->non_default_languages, true);
    }
}
