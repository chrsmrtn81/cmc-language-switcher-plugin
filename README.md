# CM Language Switcher

Multi-language URL-based language switching system with ACF field translation support.

## Features

- **URL-based language switching**: `/th/about`, `/zh/events`, etc.
- **ACF translation pattern support**: Handles `field.translations.{lang_code}` structure
- **Custom post type support**: Works with Events and other CPTs
- **Automatic template routing**: Language homepages load correct front-page template
- **No query parameters**: Clean URLs without `?lang=th`
- **Cookie persistence**: Remembers user's language preference
- **JavaScript integration**: Provides `window.SITE_LANGUAGE` for Vue/React components

## Installation

1. Upload the `cm-language-switcher` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Rewrite rules will flush automatically on activation

## Configuration

### Adding/Removing Languages

Edit `includes/class-language-config.php`:

```php
private $non_default_languages = ['th', 'zh', 'de', 'ar', 'pt'];
private $all_languages = ['en', 'th', 'zh'];
```

Or use filters in your theme's `functions.php`:

```php
add_filter('cm_lang_switcher_all_languages', function($languages) {
    return ['en', 'th', 'zh', 'ja', 'ko'];
});
```

### Adding Custom Post Types

Edit `includes/class-language-config.php`:

```php
private $custom_post_types = [
    'event' => 'events',
    'news' => 'news',
    'staff' => 'staff',
];
```

Or use filter:

```php
add_filter('cm_lang_switcher_custom_post_types', function($post_types) {
    $post_types['news'] = 'news';
    return $post_types;
});
```

## Theme Integration

### PHP Functions

```php
// Get all available languages
$languages = cm_lang_get_available_languages();
// Returns: ['en', 'th', 'zh']

// Get current language
$current_lang = cm_lang_get_current_language();
// Returns: 'en', 'th', 'zh', etc.

// Get language data for JavaScript
$js_data = cm_lang_get_js_data();
// Returns: ['current' => 'th', 'available' => ['en', 'th', 'zh']]
```

### JavaScript Integration

The plugin automatically outputs `window.SITE_LANGUAGE` via `wp_head`:

```javascript
console.log(window.SITE_LANGUAGE.current);    // 'th'
console.log(window.SITE_LANGUAGE.available);  // ['en', 'th', 'zh']
```

### Vue.js Composable

Use the `useLanguage` composable in your Vue components (stays in theme):

```javascript
import { useLanguage } from './composables/useLanguage'

const { t, currentLanguage, switchLanguage } = useLanguage()

// Translate ACF field
const heading = t(hero.heading)  // Handles .translations.{lang} pattern

// Switch language
switchLanguage('th')  // Navigates to /th version of current page
```

## URL Structure

### Default Language (English)
- Homepage: `/`
- Page: `/about`
- Events archive: `/events`
- Single event: `/events/summer-camp`

### Non-Default Languages (Thai, Chinese, etc.)
- Homepage: `/th`, `/zh`
- Page: `/th/about`, `/zh/about`
- Events archive: `/th/events`, `/zh/events`
- Single event: `/th/events/summer-camp`, `/zh/events/summer-camp`

## ACF Translation Pattern

The plugin supports this ACF field structure:

```php
[
    'heading' => [
        'translations' => [
            'en' => 'Welcome to our school',
            'th' => 'ยินดีต้อนรับสู่โรงเรียนของเรา',
            'zh' => '欢迎来到我们的学校'
        ]
    ]
]
```

Use the Vue composable's `t()` function to automatically select the correct translation based on current language.

## Architecture

### Plugin Files

```
cm-language-switcher/
├── cm-language-switcher.php          # Main plugin file
├── includes/
│   ├── class-language-config.php     # Central configuration (DRY)
│   ├── class-rewrite-rules.php       # URL routing
│   ├── class-query-handler.php       # WordPress query modifications
│   ├── class-template-loader.php     # Template forcing
│   └── functions.php                 # Public API functions
└── README.md
```

### Design Principles

- **DRY (Don't Repeat Yourself)**: Language configuration in one place
- **Separation of Concerns**: Each class handles one responsibility
- **Singleton Pattern**: Classes instantiated once
- **Filter Hooks**: Extensible via WordPress filters
- **Backwards Compatibility**: Theme fallback functions if plugin deactivated

## Troubleshooting

### Language URLs show 404
- Go to Settings → Permalinks and click "Save Changes" to flush rewrite rules
- Or deactivate and reactivate the plugin

### Front page blank on language URLs
- Check that you have a "pages/front-page.php" or "front-page.php" template
- The plugin forces this template for language homepages

### Translations not showing
- Verify ACF field has `.translations.{lang_code}` structure
- Check that `useLanguage` composable is imported and `t()` function is used
- Verify `window.SITE_LANGUAGE` is available in browser console

## Compatibility

- WordPress 5.0+
- ACF Pro (for translation fields)
- Vue 3 (for frontend composable)

## Changelog

### 1.0.0
- Initial release
- URL-based language switching
- Custom post type support
- ACF translation pattern support
- Vue.js integration
