<?php
/**
 * Rewrite Rules Handler
 * Manages URL routing for language prefixes
 */

if (!defined('ABSPATH')) {
    exit;
}

class CM_Rewrite_Rules {
    private static $instance = null;
    private $config;

    private function __construct() {
        $this->config = CM_Language_Config::get_instance();

        add_action('init', [$this, 'add_rewrite_rules']);
        add_filter('query_vars', [$this, 'add_query_vars']);
        add_filter('redirect_canonical', [$this, 'prevent_canonical_redirect'], 1, 2);
    }

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Add rewrite rules for language prefixes
     */
    public function add_rewrite_rules() {
        $languages = $this->config->get_non_default_languages();
        $post_types = $this->config->get_custom_post_types();

        foreach ($languages as $lang) {
            // Homepage: /{lang}/
            add_rewrite_rule(
                "^{$lang}/?$",
                'index.php?lang=' . $lang . '&cm_lang_home=1',
                'top'
            );

            // Custom post type archives and singles
            foreach ($post_types as $post_type => $slug) {
                // Archive: /{lang}/events
                add_rewrite_rule(
                    "^{$lang}/{$slug}/?$",
                    'index.php?post_type=' . $post_type . '&lang=' . $lang,
                    'top'
                );

                // Single: /{lang}/events/event-slug
                add_rewrite_rule(
                    "^{$lang}/{$slug}/([^/]+)/?$",
                    'index.php?' . $post_type . '=$matches[1]&lang=' . $lang,
                    'top'
                );
            }

            // General pages: /{lang}/pagename
            add_rewrite_rule(
                "^{$lang}/(.+?)/?$",
                'index.php?pagename=$matches[1]&lang=' . $lang,
                'top'
            );
        }
    }

    /**
     * Register custom query vars
     * @param array $vars
     * @return array
     */
    public function add_query_vars($vars) {
        $vars[] = 'lang';
        $vars[] = 'cm_lang_home';
        return $vars;
    }

    /**
     * Prevent canonical redirects for language URLs
     * @param string|false $redirect_url
     * @param string $requested_url
     * @return string|false
     */
    public function prevent_canonical_redirect($redirect_url, $requested_url) {
        $path = parse_url($requested_url, PHP_URL_PATH);
        $languages = $this->config->get_non_default_languages();
        $path_parts = explode('/', trim($path, '/'));

        error_log('[Canonical Redirect Check]');
        error_log('Requested URL: ' . $requested_url);
        error_log('Redirect URL: ' . var_export($redirect_url, true));
        error_log('Path: ' . $path);
        error_log('Path parts: ' . var_export($path_parts, true));

        // Don't redirect if URL starts with a language code
        if (!empty($path_parts) && in_array($path_parts[0], $languages, true)) {
            error_log('PREVENTING REDIRECT - Language URL detected: ' . $path_parts[0]);
            return false;
        }

        error_log('Allowing redirect');
        return $redirect_url;
    }
}
