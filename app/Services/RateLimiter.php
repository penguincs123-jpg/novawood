<?php
/**
 * Nova Wood - Rate Limiter Service
 *
 * File-based rate limiter to protect endpoints (like login & password reset)
 * from brute-force attacks.
 */

declare(strict_types=1);

namespace App\Services;

class RateLimiter
{
    private string $storageDir;

    public function __construct()
    {
        $this->storageDir = STORAGE_PATH . '/framework/rate_limits';
        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0777, true);
        }
    }

    /**
     * Check if the rate limit is exceeded for a given key.
     *
     * @param string $key Unique key for rate limiting (e.g., 'login:127.0.0.1')
     * @param int $maxAttempts Maximum attempts allowed
     * @param int $decaySeconds Window time in seconds
     * @return bool True if exceeded, false otherwise
     */
    public function tooManyAttempts(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        $file = $this->getFilePath($key);
        if (!file_exists($file)) {
            return false;
        }

        $data = json_decode(file_get_contents($file), true) ?? [];
        $now = time();
        
        // Filter out expired attempts
        $attempts = array_filter($data, function ($timestamp) use ($now, $decaySeconds) {
            return ($now - $timestamp) < $decaySeconds;
        });

        // Save filtered attempts back to file
        file_put_contents($file, json_encode(array_values($attempts)));

        return count($attempts) >= $maxAttempts;
    }

    /**
     * Record a new attempt for the given key.
     */
    public function hit(string $key): void
    {
        $file = $this->getFilePath($key);
        $data = [];
        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true) ?? [];
        }
        $data[] = time();
        file_put_contents($file, json_encode($data));
    }

    /**
     * Clear attempts for a key.
     */
    public function clear(string $key): void
    {
        $file = $this->getFilePath($key);
        if (file_exists($file)) {
            @unlink($file);
        }
    }

    /**
     * Get remaining seconds before the rate limit resets.
     */
    public function availableIn(string $key, int $decaySeconds): int
    {
        $file = $this->getFilePath($key);
        if (!file_exists($file)) {
            return 0;
        }

        $data = json_decode(file_get_contents($file), true) ?? [];
        if (empty($data)) {
            return 0;
        }

        $oldest = min($data);
        $diff = time() - $oldest;
        return (int) max(0, $decaySeconds - $diff);
    }

    private function getFilePath(string $key): string
    {
        return $this->storageDir . '/' . md5($key) . '.json';
    }
}
