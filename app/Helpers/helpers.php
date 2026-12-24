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
    function method_field(string $method): string
    {
        return "<input type=\"hidden\" name=\"_method\" value=\"{$method}\">";
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $basePath = base_path();
        $base = rtrim("{$protocol}://{$host}{$basePath}", '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = rtrim(config('APP_URL', ''), '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('base_path')) {
    /**
     * Returns the application's URL subdirectory.
     *
     * Local XAMPP example: http://localhost/nova-wood  => /nova-wood
     * Production example: https://novawoodeg.com     => empty string
     *
     * Keep APP_URL correct in each environment:
     * Local:      APP_URL=http://localhost/nova-wood
     * Production: APP_URL=https://novawoodeg.com
     */
    function base_path(): string
    {
        $configuredUrl = trim((string) config('APP_URL', ''));

        if ($configuredUrl !== '') {
            $configuredPath = parse_url($configuredUrl, PHP_URL_PATH);

            if (is_string($configuredPath) && $configuredPath !== '' && $configuredPath !== '/') {
                return '/' . trim($configuredPath, '/');
            }
        }

        // Safe fallback for local XAMPP when APP_URL is missing.
        $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        if ($host === 'localhost' || str_starts_with($host, 'localhost:') || $host === '127.0.0.1' || str_starts_with($host, '127.0.0.1:')) {
            return '/nova-wood';
        }

        return '';
    }
}

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base     = rtrim("{$protocol}://{$host}" . base_path(), '/');

        return $path === ''
            ? $base . '/'
            : $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

if (!function_exists('currency')) {
    function currency(float|int $amount, string $symbol = 'EGP '): string
    {
        $amount = (float) $amount;
        $number = number_format($amount, floor($amount) === $amount ? 0 : 2);
        return $symbol === 'EGP ' && locale() === 'ar' ? $number . ' ج.م' : $symbol . $number;
    }
}

if (!function_exists('slug')) {
    function slug(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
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
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', trim($text));
        return trim($text, '-') ?: 'product';
    }
}

if (!function_exists('truncate')) {
    function truncate(string $text, int $length = 100, string $suffix = '...'): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length) . $suffix;
    }
}

if (!function_exists('time_ago')) {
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
    function product_image(?string $image, string $size = 'medium'): string
    {
        if ($image) {
            $optimized = optimize_image($image);
            if (file_exists(PUBLIC_PATH . '/' . ltrim($optimized, '/'))) {
                return asset($optimized);
            }
        }
        return asset('images/products/placeholder.svg');
    }
}

if (!function_exists('order_status_badge')) {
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

// -------------------------------------------------------
// Translation / i18n Helpers
// -------------------------------------------------------

if (!function_exists('t')) {
    function t(string $key, array $vars = []): string
    {
        return \App\Libraries\Lang::get($key, $vars);
    }
}

if (!function_exists('locale')) {
    function locale(): string
    {
        return \App\Libraries\Lang::getLocale();
    }
}

if (!function_exists('is_rtl')) {
    function is_rtl(): bool
    {
        return \App\Libraries\Lang::isRtl();
    }
}

if (!function_exists('html_dir')) {
    function html_dir(): string
    {
        return \App\Libraries\Lang::getDir();
    }
}

if (!function_exists('translate_status')) {
    function translate_status(string $status): string
    {
        $map = [
            'pending'    => 'orders.pending',
            'processing' => 'orders.processing',
            'confirmed'  => 'orders.confirmed',
            'shipped'    => 'orders.shipped',
            'delivered'  => 'orders.delivered',
            'cancelled'  => 'orders.cancelled',
            'refunded'   => 'orders.refunded',
        ];
        return t($map[$status] ?? 'orders.' . $status, []);
    }
}

if (!function_exists('category_label')) {
    /** Category name in the visitor's language; falls back to the stored name. */
    function category_label(?string $slug, ?string $name): string
    {
        $arabic = [
            'office-furniture' => 'أثاث مكتبي', 'office-desks' => 'مكاتب', 'office-chairs' => 'كراسي مكتبية',
            'filing-cabinets' => 'وحدات ملفات', 'bedroom' => 'غرف النوم', 'bedroom-sets' => 'أطقم غرف النوم',
            'wardrobes' => 'دواليب', 'beds' => 'سراير', 'living-room' => 'غرفة المعيشة',
            'sofas-sectionals' => 'كنب وركنات', 'coffee-tables' => 'ترابيزات قهوة', 'tv-units' => 'وحدات تلفزيون',
            'kitchen' => 'المطابخ', 'kitchen-cabinets' => 'وحدات مطبخ', 'kitchen-islands' => 'جزر مطبخ',
            'doors' => 'الأبواب', 'wood-materials' => 'خامات الأخشاب', 'mdf-boards' => 'ألواح MDF',
            'plywood' => 'أبلكاش', 'solid-wood' => 'خشب طبيعي', 'custom-designs' => 'تصاميم خاصة',
            'wood-accessories' => 'إكسسوارات خشبية',
        ];
        return locale() === 'ar' ? ($arabic[$slug] ?? (string) $name) : (string) $name;
    }
}

if (!function_exists('product_dimensions')) {
    /**
     * Width, depth and height in cm from a stored size such as "120*60*72".
     *
     * @return array{0: string, 1: string, 2: string}|null
     */
    function product_dimensions(?string $value): ?array
    {
        return preg_match('/^\D*(\d+(?:\.\d+)?)\s*[*x×]\s*(\d+(?:\.\d+)?)\s*[*x×]\s*(\d+(?:\.\d+)?)/iu', (string) $value, $m)
            ? [$m[1], $m[2], $m[3]] : null;
    }
}

if (!function_exists('payment_method_label')) {
    /**
     * Readable payment method for an order. Wallet transfers are stored on the
     * order as "bank_transfer" (blank on older orders); the exact method is in payments.gateway.
     */
    function payment_method_label(array $order): string
    {
        $method = (string) ($order['payment_method'] ?? '');
        if (($method === '' || $method === 'bank_transfer') && !empty($order['id'])) {
            $row = \App\Core\Database::getInstance()->fetchOne(
                'SELECT `gateway` FROM `payments` WHERE `order_id` = ? ORDER BY `id` DESC LIMIT 1',
                [$order['id']]
            );
            $method = $row['gateway'] ?? $method;
        }

        return match ($method) {
            'cash'          => t('checkout.cash_on_delivery'),
            'vodafone_cash' => t('checkout.vodafone_cash'),
            'instapay'      => t('checkout.instapay'),
            ''              => '—',
            default         => ucwords(str_replace('_', ' ', $method)),
        };
    }
}

if (!function_exists('optimize_image')) {
    function optimize_image(?string $relativePath): string
    {
        if (empty($relativePath)) {
            return '';
        }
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
        
        $relDir = pathinfo($relativePath, PATHINFO_DIRNAME);
        $relDir = $relDir === '.' ? '' : $relDir;
        $webpRelativePath = ($relDir ? $relDir . '/' : '') . $fileName . '.webp';

        if (file_exists($webpFullPath)) {
            return $webpRelativePath;
        }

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
