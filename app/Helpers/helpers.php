<?php
/**
 * Nova Wood - Global Helper Functions
 *
 * Utility functions available throughout the entire application.
 */

declare(strict_types=1);

use App\Core\Application;
use App\Core\Session;
use App\Core\Config;
use App\Core\Router;

if (!function_exists('app')) {
    function app(string $abstract = ''): mixed
    {
        $instance = Application::getInstance();
        return $abstract ? $instance->make($abstract) : $instance;
    }
}

if (!function_exists('session')) {
    function session(): Session
    {
        return app('session');
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return Config::get($key, $default);
    }
}

if (!function_exists('route')) {
    function route(string $name, array $params = []): string
    {
        return app('router')->route($name, $params);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url, int $code = 302): void
    {
        http_response_code($code);
        header("Location: {$url}");
        exit;
    }
}

if (!function_exists('abort')) {
    function abort(int $code = 404, string $message = ''): void
    {
        http_response_code($code);
        $view = VIEW_PATH . "/errors/{$code}.php";
        if (file_exists($view)) {
            require $view;
        } else {
            echo "<h1>{$code}</h1><p>{$message}</p>";
        }
        exit;
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate a hidden CSRF input field for forms.
     */
    function csrf_field(): string
    {
        $token = session()->csrfToken();
        return "<input type=\"hidden\" name=\"_csrf_token\" value=\"{$token}\">";
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return session()->csrfToken();
    }
}

if (!function_exists('method_field')) {
    /**
     * Generate a hidden _method field for PUT/PATCH/DELETE forms.
     */
    function method_field(string $method): string
    {
        return "<input type=\"hidden\" name=\"_method\" value=\"{$method}\">";
    }
}

if (!function_exists('asset')) {
    /**
     * Generate URL to a public asset.
     * Uses the dynamic HTTP_HOST so it works from any device on the network.
     */
    function asset(string $path): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $basePath = base_path();
        // base_path() returns e.g. /Nova-wood/public, we need /Nova-wood/public
        $base = rtrim("{$protocol}://{$host}{$basePath}", '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    /**
     * Generate absolute URL.
     */
    function url(string $path = ''): string
    {
        $base = rtrim(config('APP_URL', ''), '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('base_path')) {
    /**
     * Get the base path prefix (e.g., /Nova-wood/public) for use in redirects.
     */
    function base_path(): string
    {
        static $basePath = null;
        if ($basePath === null) {
            $script   = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
            $basePath = rtrim(dirname($script), '/\\');
        }
        return $basePath;
    }
}

if (!function_exists('base_url')) {
    /**
     * Detect the app base URL dynamically (useful on XAMPP).
     */
    function base_url(string $path = ''): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base     = rtrim("{$protocol}://{$host}" . base_path(), '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML special characters.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

if (!function_exists('currency')) {
    /**
     * Format a number as currency.
     */
    function currency(float|int $amount, string $symbol = 'EGP '): string
    {
        return $symbol . number_format((float) $amount, 2);
    }
}

if (!function_exists('slug')) {
    /**
     * Generate a URL-friendly slug.
     * Strips Arabic/non-ASCII characters and converts to ASCII-safe format.
     * If no ASCII characters remain, converts each word to its romanized length placeholder.
     */
    function slug(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');

        // Replace Arabic/Persian characters with ASCII transliteration map
        $arabicMap = [
            'أ'=>'a','ا'=>'a','إ'=>'e','آ'=>'a','ب'=>'b','ت'=>'t','ث'=>'th',
            'ج'=>'j','ح'=>'h','خ'=>'kh','د'=>'d','ذ'=>'th','ر'=>'r','ز'=>'z',
            'س'=>'s','ش'=>'sh','ص'=>'s','ض'=>'d','ط'=>'t','ظ'=>'z','ع'=>'a',
            'غ'=>'gh','ف'=>'f','ق'=>'q','ك'=>'k','ل'=>'l','م'=>'m','ن'=>'n',
            'ه'=>'h','و'=>'w','ي'=>'y','ى'=>'a','ة'=>'h','ء'=>'','ئ'=>'y',
            'ؤ'=>'w','لا'=>'la','لأ'=>'la','لإ'=>'le','لآ'=>'la',
            'ً'=>'','ٌ'=>'','ٍ'=>'','َ'=>'','ُ'=>'','ِ'=>'','ّ'=>'','ْ'=>'',
        ];
        $text = str_replace(array_keys($arabicMap), array_values($arabicMap), $text);

        // Keep only ASCII letters, digits, spaces, hyphens
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', trim($text));
        return trim($text, '-') ?: 'product';
    }
}


if (!function_exists('truncate')) {
    /**
     * Truncate a string to a given length.
     */
    function truncate(string $text, int $length = 100, string $suffix = '...'): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length) . $suffix;
    }
}

if (!function_exists('time_ago')) {
    /**
     * Convert a timestamp to a human-readable "time ago" string.
     */
    function time_ago(string $datetime): string
    {
        $diff = time() - strtotime($datetime);

        return match (true) {
            $diff < 60     => 'just now',
            $diff < 3600   => (int)($diff / 60) . ' minutes ago',
            $diff < 86400  => (int)($diff / 3600) . ' hours ago',
            $diff < 604800 => (int)($diff / 86400) . ' days ago',
            default        => date('M j, Y', strtotime($datetime)),
        };
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $date, string $format = 'M j, Y'): string
    {
        if (!$date) return '-';
        return date($format, strtotime($date));
    }
}

if (!function_exists('star_rating')) {
    /**
     * Render Font Awesome star rating HTML.
     */
    function star_rating(float $rating, int $max = 5): string
    {
        $html = '';
        for ($i = 1; $i <= $max; $i++) {
            if ($rating >= $i) {
                $html .= '<i class="fas fa-star text-warning"></i>';
            } elseif ($rating >= $i - 0.5) {
                $html .= '<i class="fas fa-star-half-alt text-warning"></i>';
            } else {
                $html .= '<i class="far fa-star text-warning"></i>';
            }
        }
        return $html;
    }
}

if (!function_exists('product_image')) {
    /**
     * Get product image URL with fallback, optimized to WebP.
     */
    function product_image(?string $image, string $size = 'medium'): string
    {
        if ($image) {
            $optimized = optimize_image($image);
            if (file_exists(PUBLIC_PATH . '/' . ltrim($optimized, '/'))) {
                return asset($optimized);
            }
        }
        return asset("images/products/placeholder-{$size}.jpg");
    }
}

if (!function_exists('order_status_badge')) {
    /**
     * Get Bootstrap badge class for an order status.
     */
    function order_status_badge(string $status): string
    {
        return match ($status) {
            'pending'    => 'warning',
            'processing' => 'info',
            'confirmed'  => 'primary',
            'shipped'    => 'secondary',
            'delivered'  => 'success',
            'cancelled'  => 'danger',
            'refunded'   => 'dark',
            default      => 'light',
        };
    }
}

if (!function_exists('dd')) {
    /**
     * Dump and die — debugging only.
     */
    function dd(mixed ...$vars): never
    {
        echo '<pre style="background:#0f0f23;color:#a8ff78;padding:20px;font-family:monospace;font-size:13px">';
        foreach ($vars as $var) {
            print_r($var);
            echo PHP_EOL;
        }
        echo '</pre>';
        exit;
    }
}

if (!function_exists('generate_uuid')) {
    function generate_uuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}

if (!function_exists('generate_order_number')) {
    function generate_order_number(): string
    {
        return 'NW-' . strtoupper(date('Ymd')) . '-' . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('optimize_image')) {
    /**
     * Convert PNG/JPEG/GIF to WebP on-the-fly, retaining the original file.
     */
    function optimize_image(?string $relativePath): string
    {
        if (empty($relativePath)) {
            return '';
        }

        // Standardize path separator to forward slash
        $relativePath = str_replace('\\', '/', $relativePath);
        $fullSrcPath = PUBLIC_PATH . '/' . ltrim($relativePath, '/');
        
        if (!file_exists($fullSrcPath) || is_dir($fullSrcPath)) {
            return $relativePath;
        }

        $ext = strtolower(pathinfo($fullSrcPath, PATHINFO_EXTENSION));
        if ($ext === 'webp') {
            return $relativePath;
        }

        $dirName = pathinfo($fullSrcPath, PATHINFO_DIRNAME);
        $fileName = pathinfo($fullSrcPath, PATHINFO_FILENAME);
        $webpFullPath = $dirName . '/' . $fileName . '.webp';
        
        // Construct relative WebP path
        $relDir = pathinfo($relativePath, PATHINFO_DIRNAME);
        $relDir = $relDir === '.' ? '' : $relDir;
        $webpRelativePath = ($relDir ? $relDir . '/' : '') . $fileName . '.webp';

        // Check if WebP already exists
        if (file_exists($webpFullPath)) {
            return $webpRelativePath;
        }

        // Convert
        try {
            $info = getimagesize($fullSrcPath);
            if (!$info) return $relativePath;

            $image = null;
            switch ($info['mime']) {
                case 'image/jpeg':
                    $image = @imagecreatefromjpeg($fullSrcPath);
                    break;
                case 'image/png':
                    $image = @imagecreatefrompng($fullSrcPath);
                    if ($image) {
                        imagepalettetotruecolor($image);
                        imagealphablending($image, true);
                        imagesavealpha($image, true);
                    }
                    break;
                case 'image/gif':
                    $image = @imagecreatefromgif($fullSrcPath);
                    break;
            }

            if ($image) {
                if (imagewebp($image, $webpFullPath, 80)) {
                    imagedestroy($image);
                    return $webpRelativePath;
                }
                imagedestroy($image);
            }
        } catch (\Throwable $e) {
            error_log('[ImageOptimizer] WebP conversion failed: ' . $e->getMessage());
        }

        return $relativePath;
    }
}
