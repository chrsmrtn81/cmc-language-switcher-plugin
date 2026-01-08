<?php
/**
 * Query Handler
 * Manages WordPress query modifications for language URLs
 */

if (!defined('ABSPATH')) {
    exit;
}

class CM_Query_Handler {
    private static $instance = null;
    private $config;

    private function __construct() {
        $this->config = CM_Language_Config::get_instance();

        add_action('parse_query', [$this, 'set_query_flags'], 1);
        add_action('parse_request', [$this, 'handle_language_homepage']);
        add_action('wp', [$this, 'set_global_query_flags'], 1);
    }

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Set query flags early (before WordPress caches them)
     * @param WP_Query $query
     */
    public function set_query_flags($query) {
        if (!isset($query->query_vars['lang']) || !isset($query->query_vars['cm_lang_home'])) {
            return;
        }

        // Set flags BEFORE WordPress caches conditional tag results
        $query->is_home = true;
        $query->is_front_page = true;
        $query->is_posts_page = false;

        $front_page_id = get_option('page_on_front');
        if ($front_page_id) {
            $query->query_vars['page_id'] = $front_page_id;
            $query->queried_object_id = $front_page_id;
        }
    }

    /**
     * Handle language homepage requests
     * @param WP $wp
     */
    public function handle_language_homepage($wp) {
        if (get_query_var('cm_lang_home') && get_query_var('lang')) {
            $front_page_id = get_option('page_on_front');

            if ($front_page_id) {
                $wp->query_vars['page_id'] = $front_page_id;
                $wp->query_vars['pagename'] = '';
            } else {
                $wp->query_vars['error'] = '';
                unset($wp->query_vars['pagename']);
            }
        }
    }

    /**
     * Set global query flags (backup for WordPress versions that reset them)
     */
    public function set_global_query_flags() {
        if (get_query_var('cm_lang_home') && get_query_var('lang')) {
            global $wp_query;
            $wp_query->is_home = true;
            $wp_query->is_front_page = true;
            $wp_query->is_posts_page = false;

            $front_page_id = get_option('page_on_front');
            if ($front_page_id) {
                $wp_query->queried_object_id = $front_page_id;
                $wp_query->queried_object = get_post($front_page_id);
            }
        }
    }
}
