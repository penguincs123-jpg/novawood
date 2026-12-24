<?php
/**
 * Nova Wood — Translation / i18n Library
 *
 * Loads JSON locale files from public/lang/{locale}.json
 * Usage: Lang::get('nav.home') or via the global t() helper.
 */

declare(strict_types=1);

namespace App\Libraries;

class Lang
{
    /** @var string Current active locale */
    private static string $locale = 'ar';

    /** @var array<string, array> Loaded translation arrays keyed by locale */
    private static array $translations = [];

    /** @var array<string, string> Supported locales and their display names */
    public static array $supported = [
        'ar' => 'عربي',
        'en' => 'English',
    ];

    /** @var string Default fallback locale */
    private static string $fallback = 'en';

    // -------------------------------------------------------
    // Setup
    // -------------------------------------------------------

    /**
     * Initialize the language system from a session/cookie value.
     * Call this once at boot time (e.g. in Controller or bootstrap).
     */
    public static function init(string $locale = 'ar'): void
    {
        self::$locale = in_array($locale, array_keys(self::$supported), true)
            ? $locale
            : 'ar';

        self::load(self::$locale);

        // Always pre-load fallback for missing keys
        if (self::$locale !== self::$fallback) {
            self::load(self::$fallback);
        }
    }

    /**
     * Load a locale file into memory.
     */
    private static function load(string $locale): void
    {
        if (isset(self::$translations[$locale])) {
            return; // Already loaded
        }

        $file = PUBLIC_PATH . "/lang/{$locale}.json";

        if (!file_exists($file)) {
            self::$translations[$locale] = [];
            error_log("[Lang] Locale file not found: {$file}");
            return;
        }

        $decoded = json_decode(file_get_contents($file), true);
        self::$translations[$locale] = is_array($decoded) ? $decoded : [];
    }

    // -------------------------------------------------------
    // Translation
    // -------------------------------------------------------

    /**
     * Get a translated string by dot-notation key.
     *
     * @param string $key   Dot-notation key e.g. 'nav.home', 'product.add_to_cart'
     * @param array  $vars  Variables to interpolate e.g. ['name' => 'Ahmed']
     * @param string|null $locale  Force a specific locale (optional)
     *
     * @return string  Translated text, or the key itself if not found
     */
    public static function get(string $key, array $vars = [], ?string $locale = null): string
    {
        $locale ??= self::$locale;

        $text = self::resolve($key, $locale);

        // Fallback to default locale
        if ($text === null && $locale !== self::$fallback) {
            $text = self::resolve($key, self::$fallback);
        }

        // Final fallback: return the key
        if ($text === null) {
            return $key;
        }

        // Interpolate variables: :name → value
        foreach ($vars as $placeholder => $value) {
            $text = str_replace(':' . $placeholder, (string) $value, $text);
            $text = str_replace('{' . $placeholder . '}', (string) $value, $text);

        }

        return $text;
    }

    /**
     * Resolve a dot-key from a locale's translation array.
     */
    private static function resolve(string $key, string $locale): ?string
    {
        if (!isset(self::$translations[$locale])) {
            self::load($locale);
        }

        $parts  = explode('.', $key);
        $cursor = self::$translations[$locale] ?? [];

        foreach ($parts as $part) {
            if (!is_array($cursor) || !array_key_exists($part, $cursor)) {
                return null;
            }
            $cursor = $cursor[$part];
        }

        return is_string($cursor) ? $cursor : null;
    }

    // -------------------------------------------------------
    // Locale Management
    // -------------------------------------------------------

    public static function getLocale(): string
    {
        return self::$locale;
    }

    public static function getDir(): string
    {
        return self::$locale === 'ar' ? 'rtl' : 'ltr';
    }

    public static function getLang(): string
    {
        return self::$locale;
    }

    public static function isRtl(): bool
    {
        return self::$locale === 'ar';
    }

    public static function setLocale(string $locale): void
    {
        if (in_array($locale, array_keys(self::$supported), true)) {
            self::$locale = $locale;
            self::load($locale);
        }
    }

    /**
     * Get all translation strings for the current locale
     * (used to inject into JS as window.NW_LANG).
     */
    public static function all(): array
    {
        return self::$translations[self::$locale] ?? [];
    }
}
