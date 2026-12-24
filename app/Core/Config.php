<?php
/**
 * Nova Wood - Configuration & Environment Loader
 *
 * Parses .env file and provides typed access to config values.
 */

declare(strict_types=1);

namespace App\Core;

class Config
{
    /** @var array<string, mixed> All config values */
    private static array $config = [];

    /** @var bool Whether .env has been loaded */
    private static bool $loaded = false;

    /**
     * Load an .env file into the config store.
     */
    public static function load(string $envFile): void
    {
        if (self::$loaded) {
            return;
        }

        if (!file_exists($envFile)) {
            // Fall back to environment variables only
            self::$loaded = true;
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            // Skip comments
            if (str_starts_with(trim($line), '#')) {
                continue;
            }

            if (!str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $key   = trim($key);
            $value = trim($value);

            // Strip surrounding quotes
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }

            self::$config[$key] = self::castValue($value);

            // Also set as environment variable for getenv() compatibility
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
                putenv("{$key}={$value}");
            }
        }

        self::$loaded = true;
    }

    /**
     * Find the settings file, keeping a copy outside public_html on the live server.
     *
     * A deploy replaces everything in public_html, including .env. The copy one
     * level up is outside the web root and survives, so the site keeps working.
     * A .env in the project always wins and refreshes the copy.
     */
    public static function resolveEnvFile(string $basePath): string
    {
        $envFile = $basePath . '/.env';
        if (basename($basePath) !== 'public_html') {
            return $envFile;
        }

        $saved = dirname($basePath) . '/.env.novawood';
        if (!is_file($envFile)) {
            return @is_file($saved) ? $saved : $envFile;
        }

        $current = (string) file_get_contents($envFile);
        if ($current !== '' && $current !== @file_get_contents($saved)) {
            $temp = $saved . '.' . bin2hex(random_bytes(4));
            if (@file_put_contents($temp, $current) === strlen($current)) {
                @chmod($temp, 0600);
                @rename($temp, $saved);
            } else {
                @unlink($temp);
            }
        }
        return $envFile;
    }

    /**
     * Get a config value by key with an optional default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$config[$key] ?? getenv($key) ?: $default;
    }

    /**
     * Set a runtime config value.
     */
    public static function set(string $key, mixed $value): void
    {
        self::$config[$key] = $value;
    }

    /**
     * Cast string values to appropriate PHP types.
     */
    private static function castValue(string $value): mixed
    {
        return match (strtolower($value)) {
            'true', 'yes', 'on'  => true,
            'false', 'no', 'off' => false,
            'null', ''           => null,
            default              => is_numeric($value) ? (
                str_contains($value, '.') ? (float) $value : (int) $value
            ) : $value,
        };
    }

    /**
     * Check if a key exists.
     */
    public static function has(string $key): bool
    {
        return isset(self::$config[$key]);
    }
}
