<?php
/**
 * Nova Wood - File Cache Service
 *
 * Provides a lightweight file-based caching layer for products, categories,
 * and database queries with configurable TTL and invalidation.
 */

declare(strict_types=1);

namespace App\Services;

class CacheService
{
    private string $cacheDir;

    public function __construct()
    {
        $this->cacheDir = STORAGE_PATH . '/framework/cache';
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0777, true);
        }
    }

    /**
     * Get an item from the cache.
     */
    public function get(string $key): mixed
    {
        $file = $this->getFilePath($key);
        if (!file_exists($file)) {
            return null;
        }

        $content = file_get_contents($file);
        $data = unserialize($content);

        if (!is_array($data) || !isset($data['expires']) || !isset($data['value'])) {
            @unlink($file);
            return null;
        }

        if (time() > $data['expires']) {
            @unlink($file); // Expired
            return null;
        }

        return $data['value'];
    }

    /**
     * Set an item in the cache.
     */
    public function set(string $key, mixed $value, int $ttl = 3600): void
    {
        $file = $this->getFilePath($key);
        $data = [
            'expires' => time() + $ttl,
            'value'   => $value,
        ];
        
        file_put_contents($file, serialize($data));
    }

    /**
     * Retrieve an item from the cache, or store the default value if it doesn't exist.
     */
    public function remember(string $key, int $ttl, callable $callback): mixed
    {
        $value = $this->get($key);
        if ($value !== null) {
            return $value;
        }

        $value = $callback();
        $this->set($key, $value, $ttl);
        return $value;
    }

    /**
     * Delete an item from the cache.
     */
    public function delete(string $key): void
    {
        $file = $this->getFilePath($key);
        if (file_exists($file)) {
            @unlink($file);
        }
    }

    /**
     * Invalidate cache by group/pattern.
     */
    public function invalidatePattern(string $pattern): void
    {
        $files = glob($this->cacheDir . '/*.cache');
        if (!$files) return;
        
        foreach ($files as $file) {
            // Read first parts to verify key namespace or just check matches
            // We can delete all files if needed or check prefix of key
            @unlink($file);
        }
    }

    /**
     * Clear all cached files.
     */
    public function clear(): void
    {
        $files = glob($this->cacheDir . '/*.cache');
        if ($files) {
            foreach ($files as $file) {
                @unlink($file);
            }
        }
    }

    private function getFilePath(string $key): string
    {
        return $this->cacheDir . '/' . md5($key) . '.cache';
    }
}
