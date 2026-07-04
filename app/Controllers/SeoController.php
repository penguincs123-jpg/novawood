<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class SeoController extends Controller
{
    public function sitemap(Request $request, Response $response): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $db = \App\Core\Database::getInstance();
        $products = $db->fetchAll("SELECT slug, updated_at FROM `products` WHERE is_active=1 AND deleted_at IS NULL");
        $categories = $db->fetchAll("SELECT slug, updated_at FROM `categories` WHERE is_active=1 AND deleted_at IS NULL");
        $base = rtrim((string) \App\Core\Config::get('APP_URL', 'http://localhost'), '/');

        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $staticPages = ['/', '/products', '/about', '/contact'];
        foreach ($staticPages as $page) {
            echo "<url><loc>{$base}{$page}</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>";
        }
        foreach ($products as $p) {
            echo "<url><loc>{$base}/products/{$p['slug']}</loc><lastmod>" . date('Y-m-d', strtotime($p['updated_at'])) . "</lastmod><changefreq>weekly</changefreq><priority>0.7</priority></url>";
        }
        foreach ($categories as $c) {
            echo "<url><loc>{$base}/category/{$c['slug']}</loc><lastmod>" . date('Y-m-d', strtotime($c['updated_at'])) . "</lastmod><changefreq>weekly</changefreq><priority>0.6</priority></url>";
        }
        echo '</urlset>';
        exit;
    }

    public function robots(Request $request, Response $response): void
    {
        header('Content-Type: text/plain');
        $base = rtrim((string) \App\Core\Config::get('APP_URL', 'http://localhost'), '/');
        echo "User-agent: *\n";
        echo "Disallow: /admin/\n";
        echo "Disallow: /account/\n";
        echo "Disallow: /cart\n";
        echo "Disallow: /checkout\n";
        echo "Sitemap: {$base}/sitemap.xml\n";
        exit;
    }
}
