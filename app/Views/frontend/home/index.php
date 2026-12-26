<?php require VIEW_PATH . '/layouts/header.php'; ?>

<?php
$ar = locale() === 'ar';
$waDigits = \App\Services\AgentService::phoneDigits();
// Temporary stock photos until Nova Wood's own room photos are uploaded.
$stock = static fn(string $id, int $w = 800): string => "https://images.unsplash.com/photo-{$id}?q=80&w={$w}&auto=format&fit=crop";

// Products: featured first, then new arrivals and office pieces, without repeats.
$showcase = [];
foreach ([$featuredProducts ?? [], $newArrivals ?? [], $officeProducts ?? []] as $group) {
    foreach ($group as $p) {
        $showcase[$p['id']] ??= $p;
    }
}
$showcase = array_slice(array_values($showcase), 0, 8);

// Hero: a slide with an uploaded picture wins; otherwise the lead office product.
$slide = null;
foreach ($sliders ?? [] as $s) {
    $path = ltrim(preg_replace('#^/?public/#', '', (string) ($s['image'] ?? '')), '/');
    if ($path !== '' && is_file(PUBLIC_PATH . '/' . $path)) {
        $slide = $s;
        $slide['src'] = asset($path);
        break;
    }
}
$lead = ($officeProducts ?? [])[0] ?? $showcase[0] ?? null;
foreach ($officeProducts ?? [] as $p) {
    // Landscape photos fill the hero without cropping the piece.
    $file = PUBLIC_PATH . '/' . ltrim((string) $p['thumbnail'], '/');
    $size = is_file($file) ? @getimagesize($file) : false;
    if ($size && $size[0] > $size[1]) { $lead = $p; break; }
}
$leadSize = $lead ? product_dimensions($lead['dimensions'] ?? null) : null;

$rooms = [
    'office-furniture' => [$ar ? 'المكاتب' : 'Office', $ar ? 'مكاتب ووحدات تخزين لشغلك ومذاكرتك' : 'Desks and storage for work and study', asset('images/categories/office-storage.png')],
    'bedroom'          => [$ar ? 'غرف النوم' : 'Bedroom', $ar ? 'سراير ودواليب على مقاس الأوضة' : 'Beds and wardrobes sized to the room', $stock('1616594039964-ae9021a400a0')],
    'living-room'      => [$ar ? 'غرفة المعيشة' : 'Living room', $ar ? 'وحدات تلفزيون ومكتبات وترابيزات' : 'TV units, bookcases and tables', $stock('1586023492125-27b2c045efd7')],
    'kitchen'          => [$ar ? 'المطابخ' : 'Kitchen', $ar ? 'وحدات مطبخ بتستغل كل سنتي' : 'Units that use every centimetre', $stock('1556911220-e15b29be8c8f')],
];
$counts = array_column($categories ?? [], 'product_count', 'slug');
?>

<section class="nb-hero">
    <div class="container nb-hero-grid">
        <div class="nb-hero-copy">
            <?php if ($slide): ?>
                <h1><?= nl2br(e($slide['title'])) ?></h1>
                <p><?= e($slide['subtitle']) ?></p>
            <?php else: ?>
                <h1><?= $ar ? 'مكتبك، على مقاس مكانك.' : 'Your desk, cut to fit your space.' ?></h1>
                <p><?= $ar ? 'اختار من المكاتب الجاهزة، أو ادّينا مقاسات مساحتك ونصنعلك القطعة عليها في مصر.' : 'Pick a ready design, or give us your measurements and we build the piece around them in Egypt.' ?></p>
            <?php endif; ?>
            <div class="nb-actions">
                <a class="nb-btn nb-btn-pencil" href="<?= base_url('products') ?>"><?= $ar ? 'شوف المكاتب' : 'Shop desks' ?></a>
                <a class="nb-btn nb-btn-line" href="#custom"><?= $ar ? 'صمّم على مقاسك' : 'Plan your own size' ?></a>
            </div>
        </div>
        <?php if ($slide): ?>
            <figure class="nb-hero-figure"><a class="nb-hero-photo" href="<?= e($slide['button_url'] ?: base_url('products')) ?>"><img src="<?= e($slide['src']) ?>" alt="<?= e($slide['title']) ?>" fetchpriority="high"></a></figure>
        <?php elseif ($lead): ?>
            <figure class="nb-hero-figure">
                <a class="nb-hero-photo" href="<?= base_url('products/' . e($lead['slug'])) ?>">
                    <img src="<?= product_image($lead['thumbnail']) ?>" alt="<?= e($lead['name']) ?>" fetchpriority="high">
                    <span class="nb-hero-tag"><strong><?= e($lead['name']) ?></strong><span><?= currency((float) ($lead['sale_price'] ?: $lead['price'])) ?></span></span>
                </a>
                <?php if ($leadSize): ?>
                    <span class="nb-dim" title="<?= $ar ? 'العرض × العمق × الارتفاع' : 'Width × depth × height' ?>"><bdi dir="ltr"><?= implode(' × ', $leadSize) ?></bdi> <?= $ar ? 'سم' : 'cm' ?></span>
                <?php endif; ?>
            </figure>
        <?php endif; ?>
    </div>
</section>

<section class="nb-facts" aria-label="<?= $ar ? 'مميزات الشراء' : 'Why buy here' ?>">
    <div class="container">
        <ul>
            <li><?= $ar ? 'شحن مجاني' : 'Free delivery' ?><small><?= $ar ? 'للطلبات فوق 500 جنيه' : 'On orders over EGP 500' ?></small></li>
            <li><?= $ar ? 'الدفع عند الاستلام' : 'Cash on delivery' ?><small><?= $ar ? 'أو فودافون كاش وإنستاباي' : 'Or Vodafone Cash and InstaPay' ?></small></li>
            <li><?= $ar ? 'تصنيع على مقاسك' : 'Made to your size' ?><small><?= $ar ? 'الطول والعمق والارتفاع واللون' : 'Width, depth, height and colour' ?></small></li>
            <li><?= $ar ? 'كلّمنا قبل ما تطلب' : 'Talk to us first' ?><small><?= $ar ? 'على واتساب' : 'On WhatsApp' ?> <bdi><?= e(\App\Services\AgentService::phone()) ?></bdi></small></li>
        </ul>
    </div>
</section>

<section class="nb-section" id="products">
    <div class="container">
        <div class="nb-section-head">
            <div>
                <h2><?= $ar ? 'مكاتب جاهزة للطلب' : 'Ready to order' ?></h2>
                <p><?= $ar ? 'كل قطعة ومقاسها بالسنتيمتر، عشان تتأكد إنها داخلة مكانها.' : 'Every piece with its size in centimetres, so you know it fits.' ?></p>
            </div>
            <a class="nb-link" href="<?= base_url('products') ?>"><?= t('home.view_all_products') ?></a>
        </div>
        <?php if ($showcase): ?>
            <div class="nb-products"><?php foreach ($showcase as $product) { require VIEW_PATH . '/frontend/products/_card.php'; } unset($product); ?></div>
        <?php else: ?>
            <p class="text-muted"><?= t('home.products_coming_soon') ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="nb-section nb-planner" id="custom">
    <div class="container">
        <h2 class="nb-h2"><?= $ar ? 'ارسم قطعتك بالمقاس' : 'Draw your piece to size' ?></h2>
        <p class="nb-planner-intro"><?= $ar ? 'حرّك المقاسات ولفّ القطعة 360° لتشوف شكلها الحقيقي، وابعتها لنا على واتساب نرد عليك بالسعر.' : 'Adjust the sizes, rotate the 3D model 360° to inspect every angle, then send it on WhatsApp for a price.' ?></p>
    </div>
    <div class="container nb-planner-grid">
        <form id="nbPlanner" data-wa="<?= e($waDigits) ?>" data-textures="<?= e(asset('images/textures')) ?>">
            <fieldset>
                <legend><?= $ar ? 'القطعة' : 'Piece' ?></legend>
                <div class="nb-chips">
                    <?php foreach (['desk' => ['مكتب', 'Desk'], 'shelf' => ['مكتب بأرفف', 'Desk with shelves'], 'case' => ['مكتبة', 'Bookcase'], 'tv' => ['وحدة تلفزيون', 'TV unit']] as $k => $n): ?>
                        <label><input type="radio" name="piece" value="<?= $k ?>" data-name="<?= $ar ? $n[0] : $n[1] ?>" <?= $k === 'desk' ? 'checked' : '' ?>><span><?= $ar ? $n[0] : $n[1] ?></span></label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <fieldset>
                <legend><?= $ar ? 'المقاس بالسنتيمتر' : 'Size in centimetres' ?></legend>
                <?php foreach (['w' => ['العرض', 'Width'], 'd' => ['العمق', 'Depth'], 'h' => ['الارتفاع', 'Height']] as $k => $n): ?>
                    <div class="nb-range">
                        <label for="nb-<?= $k ?>"><?= $ar ? $n[0] : $n[1] ?></label>
                        <input type="range" id="nb-<?= $k ?>" name="<?= $k ?>" step="1">
                        <div class="nb-num-wrap">
                            <input type="number" class="nb-num-input" id="nb-<?= $k ?>-num" data-dim="<?= $k ?>" step="1" inputmode="numeric" aria-label="<?= $ar ? $n[0] . ' بالسنتيمتر' : $n[1] . ' in cm' ?>">
                            <span class="nb-num-unit"><?= $ar ? 'سم' : 'cm' ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </fieldset>
            <fieldset>
                <div class="nb-legend-row">
                    <legend><?= $ar ? 'اللون المبدئي' : 'Base colour' ?></legend>
                    <label class="nb-mix-toggle">
                        <input type="checkbox" name="custom_parts" id="nbMixToggle">
                        <span><?= $ar ? 'تخصيص ألوان القطع' : 'Customise part colours' ?></span>
                    </label>
                </div>
                <div class="nb-chips">
                    <?php foreach ([
                        '#F7F6F2' => ['أبيض', 'White'],
                        '#D6AE78' => ['خشبي فاتح', 'Light wood'],
                        '#7A4E2D' => ['بني غامق', 'Dark brown'],
                        '#8B918E' => ['رمادي', 'Grey'],
                        '#232629' => ['أسود مطفي', 'Matte black'],
                        '#D8CFC2' => ['بيج كشمير', 'Cashmere'],
                    ] as $hex => $n): ?>
                        <label><input type="radio" name="colour" value="<?= $hex ?>" data-name="<?= $ar ? $n[0] : $n[1] ?>" <?= $hex === '#D6AE78' ? 'checked' : '' ?>><span><i class="nb-swatch" style="background:<?= $hex ?>"></i><?= $ar ? $n[0] : $n[1] ?></span></label>
                    <?php endforeach; ?>
                </div>
                <div class="nb-mix-panel" id="nbMixPanel" hidden>
                    <div class="nb-mix-head">
                        <p class="nb-mix-label"><?= $ar ? 'اختار الجزء (أو اضغط عليه مباشرة في المجسم)' : 'Pick a part (or click it directly on the 3D model)' ?></p>
                        <button type="button" class="nb-reset-parts" id="nbResetParts"><?= $ar ? 'توحيد الكل' : 'Reset all' ?></button>
                    </div>
                    <div class="nb-part-chips" id="nbPartChips"></div>
                    <div class="nb-part-active-row">
                        <span class="nb-part-active-name" id="nbActivePartLabel"></span>
                    </div>
                    <div class="nb-chips nb-part-palette" id="nbPartPalette"></div>
                </div>
            </fieldset>
            <button class="nb-btn nb-btn-pencil" type="submit"><?= $ar ? 'ابعت المقاس على واتساب' : 'Send this size on WhatsApp' ?></button>
        </form>
        <div class="nb-preview-col">
            <div class="nb-sheet nb-sheet-3d" id="nbStage"><svg id="nbDrawing" viewBox="0 0 560 440" role="img" aria-label="<?= $ar ? 'معاينة ثلاثية الأبعاد للقطعة بالمقاسات المختارة' : 'Interactive 3D preview at the chosen size' ?>"></svg></div>
            <div class="nb-stage-toolbar" id="nbStageBar"></div>
            <p class="nb-decor-note"><?= $ar ? 'الديكور للتوضيح فقط' : 'Decor is for illustration only' ?></p>
        </div>
    </div>
</section>

<section class="nb-section" id="categories">
    <div class="container">
        <div class="nb-section-head"><div><h2><?= $ar ? 'تسوّق حسب المكان' : 'Shop by room' ?></h2></div></div>
        <div class="nb-rooms">
            <?php foreach ($rooms as $slug => [$name, $text, $img]):
                $stocked = !empty($counts[$slug]); ?>
                <a class="nb-room" href="<?= $stocked ? base_url('category/' . $slug) : 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($ar ? "مرحبا Nova Wood، عايز أستفسر عن {$name}" : "Hello Nova Wood, I am interested in: {$name}") ?>"<?= $stocked ? '' : ' target="_blank" rel="noopener"' ?>>
                    <span class="nb-room-photo"><img src="<?= e($img) ?>" alt="" loading="lazy"></span>
                    <strong><?= e($name) ?></strong>
                    <small><?= e($text) ?><?= $stocked ? '' : ($ar ? '. اسألنا على واتساب' : '. Ask on WhatsApp') ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="nb-section bg-light">
    <div class="container">
        <div class="nb-section-head"><div><h2><?= $ar ? 'من المقاس لحد باب بيتك' : 'From measurement to your door' ?></h2></div></div>
        <ol class="nb-steps">
            <?php foreach ($ar ? [
                ['المقاس والتصميم', 'تبعت مقاساتك، ونتفق على الشكل واللون والخامة.'],
                ['التصنيع', 'نقطّع ونجمّع ونشطّب القطعة في الورشة.'],
                ['الفحص', 'نراجع المقاسات والتشطيب قبل الخروج.'],
                ['التوصيل والتركيب', 'توصلك القطعة وتتركب في مكانها.'],
            ] : [
                ['Measure and design', 'Send your sizes and we agree the shape, colour and material.'],
                ['Build', 'We cut, assemble and finish the piece in the workshop.'],
                ['Check', 'Sizes and finish are checked before it leaves.'],
                ['Deliver and fit', 'The piece arrives and is fitted in place.'],
            ] as [$h, $d]): ?>
                <li><h3><?= $h ?></h3><p><?= $d ?></p></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="nb-section" id="projects">
    <div class="container">
        <div class="nb-section-head"><div>
            <h2><?= $ar ? 'أفكار لمساحتك' : 'Ideas for your space' ?></h2>
            <p><?= $ar ? 'صور للإلهام. عجبك شكل؟ ابعته لنا ونشوف ننفذه على مقاسك.' : 'Pictures for inspiration. Send us one you like and we will see how to build it to your size.' ?></p>
        </div></div>
        <div class="nb-ideas">
            <?php foreach ([['1518455027359-f3f8164ba6bd', 'مكتب منزلي هادي', 'A calm home office'], ['1586023492125-27b2c045efd7', 'ركن قراءة', 'A reading corner'], ['1616594039964-ae9021a400a0', 'أوضة نوم دافية', 'A warm bedroom']] as [$id, $a, $b]): ?>
                <figure><img src="<?= e($stock($id, 1000)) ?>" alt="<?= $ar ? $a : $b ?>" loading="lazy"><figcaption><?= $ar ? $a : $b ?></figcaption></figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($reviews)): ?>
<section class="nb-section bg-light">
    <div class="container">
        <div class="nb-section-head"><div><h2><?= $ar ? 'قالوا عن شغلنا' : 'What customers say' ?></h2></div></div>
        <div class="nb-reviews">
            <?php foreach (array_slice($reviews, 0, 3) as $rev): ?>
                <blockquote class="nb-review"><?= star_rating((float) $rev['rating']) ?><p><?= e($rev['body']) ?></p><footer><?= e($rev['first_name']) ?><small><?= e($rev['product_name']) ?></small></footer></blockquote>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="nb-section">
    <div class="container nb-news">
        <div class="nb-section-head mb-0"><div><h2><?= $ar ? 'اعرف الجديد أول ما ينزل' : 'Hear about new pieces first' ?></h2></div></div>
        <form id="newsletter-home-form">
            <input class="form-control" type="email" name="email" required autocomplete="email" placeholder="name@example.com" aria-label="<?= $ar ? 'البريد الإلكتروني' : 'Email address' ?>">
            <button class="btn btn-primary px-4" type="submit"><?= $ar ? 'اشترك' : 'Subscribe' ?></button>
        </form>
    </div>
</section>

<script type="importmap">
{
    "imports": {
        "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.min.js",
        "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/"
    }
}
</script>
<script type="module" src="<?= asset('js/planner.js') ?>?v=<?= filemtime(PUBLIC_PATH . '/js/planner.js') ?>"></script>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
