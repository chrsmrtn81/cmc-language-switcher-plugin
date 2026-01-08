<?php
/**
 * Helper Functions
 * Public API for themes to use
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get available languages
 * @return array
 */
function cm_lang_get_available_languages() {
    $config = CM_Language_Config::get_instance();
    return $config->get_all_languages();
}

/**
 * Get current language based on URL or default
 * @return string
 */
function cm_lang_get_current_language() {
    $config = CM_Language_Config::get_instance();
    $lang = get_query_var('lang', '');
    $available = $config->get_all_languages();

    // Validate and return, default to 'en'
    return in_array($lang, $available, true) ? $lang : $config->get_default_language();
}

/**
 * Get language data for JavaScript
 * Returns array with 'current', 'available', and 'default' keys
 * @return array
 */
function cm_lang_get_js_data() {
    $config = CM_Language_Config::get_instance();
    return [
        'current' => cm_lang_get_current_language(),
        'available' => cm_lang_get_available_languages(),
        'default' => $config->get_default_language(),
    ];
}

/**
 * Output language data as JSON for JavaScript
 * Use in header.php or wp_head
 */
function cm_lang_output_js_data() {
    $data = cm_lang_get_js_data();
    ?>
    <script>
    window.SITE_LANGUAGE = <?php echo wp_json_encode($data); ?>;
    </script>
    <?php
}
add_action('wp_head', 'cm_lang_output_js_data', 1);
