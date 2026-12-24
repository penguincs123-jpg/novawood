<?php
/**
 * Nova Wood - Agent Service
 *
 * Machine-readable views of the store for search engines and AI agents:
 * JSON-LD, Markdown representations, llms.txt and the matching Link headers.
 *
 * Only publish facts here that are true: agents repeat them to customers.
 */

declare(strict_types=1);

namespace App\Services;

use App\Core\Config;

class AgentService
{
    public const NAME        = 'Nova Wood';
    public const DESCRIPTION = 'Nova Wood makes and sells wooden furniture in Egypt: office furniture, bedrooms, living room and kitchen furniture, doors, wood materials and custom designs.';
    public const EMAIL       = 'novawood70@gmail.com';
    public const CURRENCY    = 'EGP';

    /** Used when BUSINESS_PHONE is not set in .env. International format, digits only. */
    private const DEFAULT_PHONE = '201044105968';

    /** Profiles that really belong to Nova Wood. Never list a generic or guessed URL. */
    private const PROFILES = [
        'https://www.facebook.com/profile.php?id=61590947944087',
    ];

    // -------------------------------------------------------
    // Business facts
    // -------------------------------------------------------

    /** Phone as international digits, e.g. 201012345678 (the format wa.me expects). */
    public static function phoneDigits(): string
    {
        $digits = preg_replace('/\D/', '', (string) Config::get('BUSINESS_PHONE', '')) ?: self::DEFAULT_PHONE;

        // Egyptian local format: 01xxxxxxxxx, or 1xxxxxxxxx once .env casting drops the zero
        if (preg_match('/^0?(1\d{9})$/', $digits, $m)) {
            return '20' . $m[1];
        }
        return $digits;
    }

    /** Phone in E.164 format, e.g. +201012345678. */
    public static function phone(): string
    {
        return '+' . self::phoneDigits();
    }

    /** Public site root without a trailing slash. */
    public static function siteUrl(): string
    {
        $configured = rtrim((string) Config::get('APP_URL', ''), '/');
        $host       = (string) parse_url($configured, PHP_URL_HOST);

        if ($host !== '' && !in_array($host, ['localhost', '127.0.0.1'], true)) {
            return $configured;
        }
        // APP_URL missing or left at its development value: use the current request
        return preg_replace('#/public$#', '', rtrim(base_url(), '/'));
    }

    // -------------------------------------------------------
    // HTTP
    // -------------------------------------------------------

    /** True when the client prefers Markdown over HTML. */
    public static function wantsMarkdown(?string $accept = null): bool
    {
        $accept ??= $_SERVER['HTTP_ACCEPT'] ?? '';
        $q = ['text/markdown' => 0.0, 'text/html' => 0.0];

        foreach (explode(',', strtolower($accept)) as $part) {
            $params = array_map('trim', explode(';', $part));
            $type   = array_shift($params);
            if (!isset($q[$type])) {
                continue;
            }
            $weight = 1.0;
            foreach ($params as $param) {
                if (str_starts_with($param, 'q=')) {
                    $weight = (float) substr($param, 2);
                }
            }
            $q[$type] = $weight;
        }

        return $q['text/markdown'] > 0 && $q['text/markdown'] >= $q['text/html'];
    }

    /**
     * RFC 8288 Link headers for an HTML page.
     */
    public static function sendHtmlHeaders(bool $hasMarkdown): void
    {
        if (headers_sent()) {
            return;
        }
        header('Link: <' . self::siteUrl() . '/llms.txt>; rel="describedby"; type="text/markdown"', false);
        if ($hasMarkdown) {
            header('Link: <' . self::currentUrl() . '>; rel="alternate"; type="text/markdown"', false);
            header('Vary: Accept', false);
        }
    }

    public static function sendMarkdown(string $markdown): void
    {
        header('Content-Type: text/markdown; charset=utf-8');
        header('Vary: Accept', false);
        header('Link: <' . self::siteUrl() . '/llms.txt>; rel="describedby"; type="text/markdown"', false);
        echo $markdown;
        exit;
    }

    private static function currentUrl(): string
    {
        // Percent-encode anything that could break out of the <...> in the header
        $uri = preg_replace_callback(
            '/[^A-Za-z0-9\-._~:\/?#\[\]@!$&\'()*+,;=%]/',
            static fn(array $m): string => rawurlencode($m[0]),
            preg_replace('#^/public(?=/|$)#', '', $_SERVER['REQUEST_URI'] ?? '/')
        );
        return self::siteUrl() . '/' . ltrim($uri, '/');
    }

    // -------------------------------------------------------
    // JSON-LD
    // -------------------------------------------------------

    /**
     * Build the JSON-LD <script> for a page from the variables its view received.
     */
    public static function jsonLd(array $view, bool $isHome): string
    {
        $site  = self::siteUrl();
        $graph = [
            [
                '@type'        => ['Organization', 'OnlineStore'],
                '@id'          => $site . '/#organization',
                'name'         => self::NAME,
                'url'          => $site . '/',
                'description'  => self::DESCRIPTION,
                'email'        => self::EMAIL,
                'telephone'    => self::phone(),
                'address'      => ['@type' => 'PostalAddress', 'addressCountry' => 'EG'],
                'areaServed'   => ['@type' => 'Country', 'name' => 'Egypt'],
                'contactPoint' => [
                    '@type'             => 'ContactPoint',
                    'contactType'       => 'customer service',
                    'telephone'         => self::phone(),
                    'email'             => self::EMAIL,
                    'url'               => $site . '/contact',
                    'areaServed'        => 'EG',
                    'availableLanguage' => ['ar', 'en'],
                ],
                'sameAs'       => self::PROFILES,
            ],
            [
                '@type'           => 'WebSite',
                '@id'             => $site . '/#website',
                'name'            => self::NAME,
                'url'             => $site . '/',
                'publisher'       => ['@id' => $site . '/#organization'],
                'potentialAction' => [
                    '@type'       => 'SearchAction',
                    'target'      => ['@type' => 'EntryPoint', 'urlTemplate' => $site . '/search?q={search_term_string}'],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ];

        if ($isHome) {
            $products = self::homeProducts($view);
            $graph[] = [
                '@type' => 'WebPage',
                '@id'   => $site . '/#webpage',
                'url'   => $site . '/',
                'name'  => $view['title'] ?? self::NAME,
                'about' => ['@id' => $site . '/#organization'],
                'isPartOf' => ['@id' => $site . '/#website'],
            ];
            if ($products) {
                $graph[] = self::itemList('Products', $products);
            }
        } elseif (isset($view['product']['slug'])) {
            $product = $view['product'];
            $node    = self::productNode($product);
            if ((int) ($product['review_count'] ?? 0) > 0) {
                $node['aggregateRating'] = [
                    '@type'       => 'AggregateRating',
                    'ratingValue' => round((float) $product['avg_rating'], 1),
                    'reviewCount' => (int) $product['review_count'],
                ];
            }
            $graph[] = $node;

            $trail = ['Products' => $site . '/products'];
            if (!empty($product['category_slug'])) {
                $trail[$product['category_name']] = $site . '/category/' . $product['category_slug'];
            }
            $trail[$product['name']] = $site . '/products/' . $product['slug'];
            $graph[] = self::breadcrumbs($trail);
        } elseif (isset($view['category']['slug'])) {
            $url     = $site . '/category/' . $view['category']['slug'];
            $graph[] = [
                '@type'    => 'CollectionPage',
                'url'      => $url,
                'name'     => $view['category']['name'],
                'isPartOf' => ['@id' => $site . '/#website'],
            ];
            $graph[] = self::breadcrumbs(['Products' => $site . '/products', $view['category']['name'] => $url]);
            if (!empty($view['products'])) {
                $graph[] = self::itemList($view['category']['name'], $view['products']);
            }
        } elseif (!empty($view['products'])) {
            $graph[] = self::itemList('Products', $view['products']);
        }

        // JSON_HEX_TAG keeps product text from closing the <script> element
        $json = json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE
        );
        return '<script type="application/ld+json">' . $json . '</script>';
    }

    private static function itemList(string $name, array $products): array
    {
        $items = [];
        foreach (array_values($products) as $i => $product) {
            $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'item' => self::productNode($product)];
        }
        return ['@type' => 'ItemList', 'name' => $name, 'numberOfItems' => count($items), 'itemListElement' => $items];
    }

    private static function breadcrumbs(array $trail): array
    {
        $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => self::siteUrl() . '/']];
        foreach ($trail as $name => $url) {
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => (string) $name, 'item' => $url];
        }
        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    private static function productNode(array $p): array
    {
        $url  = self::siteUrl() . '/products/' . $p['slug'];
        $node = array_filter([
            '@type'       => 'Product',
            '@id'         => $url . '#product',
            'name'        => $p['name'],
            'url'         => $url,
            'sku'         => $p['sku'] ?? null,
            'image'       => self::imageUrl($p['thumbnail'] ?? null),
            'description' => self::plain($p['short_description'] ?? '') ?: self::plain($p['description'] ?? ''),
            'category'    => $p['category_name'] ?? null,
            'material'    => $p['wood_type'] ?? null,
            'color'       => $p['color'] ?? null,
        ]);

        $price = self::price($p);
        if ($price > 0) {
            $node['offers'] = array_filter([
                '@type'         => 'Offer',
                'url'           => $url,
                'price'         => number_format($price, 2, '.', ''),
                'priceCurrency' => self::CURRENCY,
                'availability'  => ($stock = self::availability($p)) ? 'https://schema.org/' . $stock : null,
                'seller'        => ['@id' => self::siteUrl() . '/#organization'],
            ]);
        }
        return $node;
    }

    // -------------------------------------------------------
    // Markdown
    // -------------------------------------------------------

    public static function homeMarkdown(array $data): string
    {
        $site = self::siteUrl();
        $md   = '# ' . self::NAME . "\n\n> " . self::DESCRIPTION . "\n\n" . self::contactMarkdown();

        if (!empty($data['categories'])) {
            $md .= "\n## Categories\n\n" . self::categoryLines($data['categories']);
        }
        $products = self::homeProducts($data);
        if ($products) {
            $md .= "\n## Products\n\n" . self::productLines($products);
        }
        return $md . "\nFull catalogue: {$site}/products\nSite guide for agents: {$site}/llms.txt\n";
    }

    public static function listMarkdown(string $heading, array $products, array $pagination): string
    {
        $md = '# ' . self::line($heading) . "\n\n";
        $md .= $products ? self::productLines($products) : "No products found.\n";

        $last = (int) ($pagination['last_page'] ?? 1);
        if ($last > 1) {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $md  .= "\nPage {$page} of {$last}. Add `?page=N` for other pages.\n";
        }
        return $md;
    }

    public static function productMarkdown(array $p): string
    {
        $stock = ['InStock' => 'In stock', 'OutOfStock' => 'Out of stock', 'BackOrder' => 'Available on back order'];
        $facts = [
            'Price'        => self::price($p) > 0 ? self::priceText($p) : 'On request',
            'Availability' => $stock[self::availability($p) ?? ''] ?? null,
            'Category'     => $p['category_name'] ?? null,
            'SKU'          => $p['sku'] ?? null,
            'Wood'         => $p['wood_type'] ?? null,
            'Material'     => $p['material'] ?? null,
            'Colour'       => $p['color'] ?? null,
            'Dimensions'   => $p['dimensions'] ?? null,
            'Product ID'   => $p['id'] ?? null,
        ];

        $md = '# ' . self::line($p['name']) . "\n\n";
        foreach (array_filter($facts) as $label => $value) {
            $md .= "- {$label}: " . self::line((string) $value) . "\n";
        }
        foreach (array_unique(array_filter([
            self::plain($p['short_description'] ?? ''),
            self::plain($p['description'] ?? ''),
        ])) as $text) {
            $md .= "\n{$text}\n";
        }
        return $md . "\nPage: " . self::siteUrl() . '/products/' . $p['slug'] . "\n\n" . self::contactMarkdown();
    }

    public static function llmsTxt(array $categories): string
    {
        $site = self::siteUrl();
        $md   = '# ' . self::NAME . "\n\n> " . self::DESCRIPTION . "\n\n";
        $md  .= 'Prices are in Egyptian pounds (' . self::CURRENCY . ") and shown without login. Product names are mostly in Arabic.\n";
        $md  .= "The homepage, product, and category pages return Markdown when requested with `Accept: text/markdown`.\n\n";
        $md  .= self::contactMarkdown();
        $md  .= "\n## Shop\n\n";
        $md  .= "- [All products]({$site}/products): full catalogue with prices\n";
        $md  .= "- [Search]({$site}/search?q=desk): search by product name, using the `q` parameter\n";
        if ($categories) {
            $md .= "\n## Categories\n\n" . self::categoryLines($categories);
        }
        $md .= "\n## Company and policies\n\n";
        $md .= "- [About]({$site}/about)\n";
        $md .= "- [Contact]({$site}/contact)\n";
        $md .= "- [Returns and refunds]({$site}/refund-policy)\n";
        $md .= "- [Terms]({$site}/terms)\n";
        $md .= "- [Privacy]({$site}/privacy)\n";
        $md .= "\n## Optional\n\n- [Sitemap]({$site}/sitemap.xml)\n";
        return $md;
    }

    private static function contactMarkdown(): string
    {
        return "## Contact\n\n"
            . '- Phone: [' . self::phone() . '](tel:' . self::phone() . ")\n"
            . '- WhatsApp: https://wa.me/' . self::phoneDigits() . "\n"
            . '- Email: [' . self::EMAIL . '](mailto:' . self::EMAIL . ")\n";
    }

    private static function categoryLines(array $categories): string
    {
        $md = '';
        foreach ($categories as $c) {
            $md .= '- [' . self::label($c['name']) . '](' . self::siteUrl() . '/category/' . $c['slug'] . ")\n";
        }
        return $md;
    }

    private static function productLines(array $products): string
    {
        $md = '';
        foreach ($products as $p) {
            $md .= '- [' . self::label($p['name']) . '](' . self::siteUrl() . '/products/' . $p['slug'] . ')';
            $md .= self::price($p) > 0 ? ': ' . self::priceText($p) . "\n" : ": price on request\n";
        }
        return $md;
    }

    // -------------------------------------------------------
    // Product helpers
    // -------------------------------------------------------

    /** The homepage's product tabs overlap, so merge them into one list. */
    private static function homeProducts(array $data): array
    {
        $products = [];
        foreach (['featuredProducts', 'officeProducts', 'newArrivals', 'bestSellers'] as $key) {
            foreach ($data[$key] ?? [] as $product) {
                $products[$product['id']] ??= $product;
            }
        }
        return array_values($products);
    }

    /** The price the cart charges (see CartController::add). */
    private static function price(array $p): float
    {
        return (float) (($p['sale_price'] ?? null) ?: ($p['price'] ?? 0));
    }

    private static function priceText(array $p): string
    {
        $price = self::price($p);
        $text  = number_format($price, 2) . ' ' . self::CURRENCY;
        $was   = (float) ($p['price'] ?? 0);
        return $was > $price ? $text . ' (was ' . number_format($was, 2) . ')' : $text;
    }

    /** schema.org availability name, or null when the row does not say. */
    private static function availability(array $p): ?string
    {
        if (!isset($p['stock_quantity'])) {
            return null;
        }
        if ((int) $p['stock_quantity'] > 0) {
            return 'InStock';
        }
        if (!isset($p['manage_stock'])) {
            return null;
        }
        if (!(int) $p['manage_stock']) {
            return 'InStock';
        }
        return (int) ($p['allow_backorder'] ?? 0) ? 'BackOrder' : 'OutOfStock';
    }

    private static function imageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }
        if (preg_match('#^https?://#', $path)) {
            return $path;
        }
        $path = ltrim($path, '/');
        return is_file(PUBLIC_PATH . '/' . $path) ? self::siteUrl() . '/' . $path : null;
    }

    // -------------------------------------------------------
    // Text helpers
    // -------------------------------------------------------

    private static function plain(?string $html): string
    {
        return trim(html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    private static function line(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', self::plain($text)) ?? '');
    }

    private static function label(string $text): string
    {
        return strtr(self::line($text), ['[' => '\[', ']' => '\]']);
    }
}
