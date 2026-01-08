<?php
/**
 * Template Loader
 * Forces correct template for language homepages
 */

if (!defined('ABSPATH')) {
    exit;
}

class CM_Template_Loader {
    private static $instance = null;

    private function __construct() {
        add_filter('template_include', [$this, 'force_language_homepage_template'], 99);
    }

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Force front-page template for language homepages
     * WordPress's is_front_page() doesn't work reliably with custom query vars
     *
     * @param string $template
     * @return string
     */
    public function force_language_homepage_template($template) {
        // Check for language homepage directly (bypasses WordPress conditional tag caching issues)
        if (get_query_var('cm_lang_home') && get_query_var('lang')) {
            $new_template = locate_template(['pages/front-page.php', 'front-page.php']);
            if ($new_template) {
                return $new_template;
            }
        }

        return $template;
    }
}
