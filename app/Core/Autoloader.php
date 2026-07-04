<?php
/**
 * Nova Wood - PSR-4 Compatible Autoloader
 * 
 * Maps namespace prefixes to directory paths.
 * Eliminates the need for Composer during development.
 */

declare(strict_types=1);

namespace App\Core;

class Autoloader
{
    /** @var array<string, string> Namespace-to-directory map */
    private static array $namespaceMap = [];

    /**
     * Register the autoloader and define namespace mappings.
     */
    public static function register(): void
    {
        // Map App\ namespace to the app/ directory
        self::addNamespace('App', BASE_PATH . '/app');

        // Map PHPMailer namespace to Libraries directory
        self::addNamespace('PHPMailer\\PHPMailer', BASE_PATH . '/app/Libraries/PHPMailer');

        spl_autoload_register([static::class, 'load']);
    }

    /**
     * Add a namespace mapping.
     */
    public static function addNamespace(string $prefix, string $baseDir): void
    {
        self::$namespaceMap[trim($prefix, '\\')] = rtrim($baseDir, '/\\');
    }

    /**
     * Load the class file for a given fully qualified class name.
     */
    public static function load(string $class): bool
    {
        foreach (self::$namespaceMap as $prefix => $baseDir) {
            $len = strlen($prefix);

            if (strncmp($prefix, $class, $len) !== 0) {
                continue;
            }

            $relativeClass = substr($class, $len + 1);
            $file = $baseDir . '/' . str_replace('\\', '/', $relativeClass) . '.php';

            if (file_exists($file)) {
                require $file;
                return true;
            }
        }

        return false;
    }
}
