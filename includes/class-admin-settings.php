<?php
/**
 * Admin Settings Page
 * Manages plugin configuration in WordPress admin
 */

if (!defined('ABSPATH')) {
    exit;
}

class CM_Language_Admin_Settings {
    private static $instance = null;
    private $option_name = 'cm_lang_switcher_settings';

    private function __construct() {
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);
    }

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Add settings page to WordPress admin menu
     */
    public function add_settings_page() {
        add_options_page(
            'Language Switcher Settings',
            'Language Switcher',
            'manage_options',
            'cm-language-switcher',
            [$this, 'render_settings_page']
        );
    }

    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting(
            'cm_lang_switcher_settings_group',
            $this->option_name,
            [$this, 'sanitize_settings']
        );

        // General Settings Section
        add_settings_section(
            'cm_lang_general_section',
            'General Settings',
            [$this, 'render_general_section'],
            'cm-language-switcher'
        );

        // Default Language Field
        add_settings_field(
            'default_language',
            'Default Language',
            [$this, 'render_default_language_field'],
            'cm-language-switcher',
            'cm_lang_general_section'
        );

        // Available Languages Field
        add_settings_field(
            'available_languages',
            'Available Languages',
            [$this, 'render_available_languages_field'],
            'cm-language-switcher',
            'cm_lang_general_section'
        );
    }

    /**
     * Sanitize settings before saving
     */
    public function sanitize_settings($input) {
        $sanitized = [];

        // Sanitize default language
        if (isset($input['default_language'])) {
            $sanitized['default_language'] = sanitize_text_field($input['default_language']);
        }

        // Sanitize available languages
        if (isset($input['available_languages']) && is_array($input['available_languages'])) {
            $sanitized['available_languages'] = array_map('sanitize_text_field', $input['available_languages']);
        } else {
            $sanitized['available_languages'] = [];
        }

        // Ensure default language is included in available languages
        if (!in_array($sanitized['default_language'], $sanitized['available_languages'])) {
            $sanitized['available_languages'][] = $sanitized['default_language'];
        }

        return $sanitized;
    }

    /**
     * Render general section description
     */
    public function render_general_section() {
        echo '<p>Configure the languages available on your site and set the default language.</p>';
    }

    /**
     * Render default language field
     */
    public function render_default_language_field() {
        $settings = get_option($this->option_name, []);
        $default_language = $settings['default_language'] ?? 'en';
        $all_languages = $this->get_all_supported_languages();
        ?>
        <select name="<?php echo esc_attr($this->option_name); ?>[default_language]">
            <?php foreach ($all_languages as $code => $name) : ?>
                <option value="<?php echo esc_attr($code); ?>" <?php selected($default_language, $code); ?>>
                    <?php echo esc_html($name); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p class="description">The default language for your site (used when no language prefix is in the URL).</p>
        <?php
    }

    /**
     * Render available languages field
     */
    public function render_available_languages_field() {
        $settings = get_option($this->option_name, []);
        $available_languages = $settings['available_languages'] ?? ['en'];
        $all_languages = $this->get_all_supported_languages();
        ?>
        <fieldset>
            <?php foreach ($all_languages as $code => $name) : ?>
                <label style="display: block; margin-bottom: 5px;">
                    <input
                        type="checkbox"
                        name="<?php echo esc_attr($this->option_name); ?>[available_languages][]"
                        value="<?php echo esc_attr($code); ?>"
                        <?php checked(in_array($code, $available_languages)); ?>
                    />
                    <?php echo esc_html($name); ?> (<?php echo esc_html($code); ?>)
                </label>
            <?php endforeach; ?>
        </fieldset>
        <p class="description">Select which languages are available for visitors to choose from.</p>
        <?php
    }

    /**
     * Get all supported languages
     * @return array
     */
    private function get_all_supported_languages() {
        return [
            'en' => 'English',
            'th' => 'ไทย (Thai)',
            'zh' => '中文 (Chinese)',
            'es' => 'Español (Spanish)',
            'fr' => 'Français (French)',
            'de' => 'Deutsch (German)',
            'ar' => 'العربية (Arabic)',
            'pt' => 'Português (Portuguese)',
            'it' => 'Italiano (Italian)',
            'nl' => 'Nederlands (Dutch)',
            'pl' => 'Polski (Polish)',
            'ru' => 'Русский (Russian)',
            'ja' => '日本語 (Japanese)',
            'ko' => '한국어 (Korean)',
        ];
    }

    /**
     * Render settings page
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        // Show success message after saving
        if (isset($_GET['settings-updated'])) {
            add_settings_error(
                'cm_lang_switcher_messages',
                'cm_lang_switcher_message',
                'Settings Saved. Remember to flush permalinks by visiting Settings → Permalinks and clicking "Save Changes".',
                'success'
            );
        }

        settings_errors('cm_lang_switcher_messages');
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('cm_lang_switcher_settings_group');
                do_settings_sections('cm-language-switcher');
                submit_button('Save Settings');
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Get saved settings
     * @return array
     */
    public static function get_settings() {
        $defaults = [
            'default_language' => 'en',
            'available_languages' => ['en', 'th', 'zh'],
        ];

        $settings = get_option('cm_lang_switcher_settings', []);
        return wp_parse_args($settings, $defaults);
    }
}
