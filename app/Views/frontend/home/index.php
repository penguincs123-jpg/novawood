<?php require VIEW_PATH . '/layouts/header.php'; ?>

<?php
$categoryIcons = [
    'office-furniture' => 'fa-desktop',
    'living-room'      => 'fa-tv',
    'bedroom'          => 'fa-bed',
    'kitchen'          => 'fa-utensils',
    'wood-materials'   => 'fa-box',
    'custom-designs'   => 'fa-gem',
];
$fallbackCategories = [
    ['name' => 'Office Desks',   'slug' => 'office-furniture', 'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-desktop'],
    ['name' => 'TV Units',       'slug' => 'living-room',      'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-tv'],
    ['name' => 'Wardrobes',      'slug' => 'bedroom',          'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-door-closed'],
    ['name' => 'Bedrooms',       'slug' => 'bedroom',          'image' => 'https://images.unsplash.com/photo-1617325247661-675ab4b64c02?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-bed'],
    ['name' => 'Dining',         'slug' => 'kitchen',          'image' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-utensils'],
    ['name' => 'Storage',        'slug' => 'wood-materials',   'image' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-box'],
    ['name' => 'Accessories',    'slug' => 'custom-designs',   'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-gem'],
];

$allCategories = !empty($categories) ? $categories : $fallbackCategories;
$officeCategory = null;
$otherCategories = [];
foreach ($allCategories as $cat) {
    if (($cat['slug'] ?? '') === 'office-furniture') {
        $officeCategory = $cat;
    } else {
        $otherCategories[] = $cat;
    }
}

$projectImages = [
    ['title' => 'Modern Executive Office', 'img' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=1200&auto=format&fit=crop'],
    ['title' => 'Scandinavian Living Room', 'img' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=800&auto=format&fit=crop'],
    ['title' => 'Warm Bedroom Suite', 'img' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=800&auto=format&fit=crop'],
    ['title' => 'Custom Kitchen Design', 'img' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?q=80&w=800&auto=format&fit=crop'],
    ['title' => 'Minimal Home Office', 'img' => 'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?q=80&w=800&auto=format&fit=crop'],
    ['title' => 'Luxury Dining Space', 'img' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?q=80&w=800&auto=format&fit=crop'],
];

$instaImages = [
    'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1595428774223-ef52624120d2?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1538688525198-9b88f6f53126?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=600&auto=format&fit=crop',
];

$officeSubcategories = [
    ['name' => 'Executive Desks',      'slug' => 'office-furniture', 'img' => 'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?q=80&w=600&auto=format&fit=crop', 'desc' => 'Premium wooden executive desks built for command.'],
    ['name' => 'Office Workstations',  'slug' => 'office-furniture', 'img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600&auto=format&fit=crop', 'desc' => 'Modern open-plan workstations for teams.'],
    ['name' => 'Office Chairs',        'slug' => 'office-chairs',    'img' => 'https://images.unsplash.com/photo-1589786742291-f9de4b65bde4?q=80&w=600&auto=format&fit=crop', 'desc' => 'Ergonomic, supportive chairs for long workdays.'],
    ['name' => 'Meeting Tables',       'slug' => 'office-furniture', 'img' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=600&auto=format&fit=crop', 'desc' => 'Large oval and rectangular meeting tables.'],
    ['name' => 'Reception Desks',      'slug' => 'office-furniture', 'img' => 'https://images.unsplash.com/photo-1568992688065-536aad8a12f6?q=80&w=600&auto=format&fit=crop', 'desc' => 'Sophisticated reception counters for your lobby.'],
    ['name' => 'Office Storage',       'slug' => 'office-furniture', 'img' => 'https://images.unsplash.com/photo-1580710956543-3f1c3e8e7f93?q=80&w=600&auto=format&fit=crop', 'desc' => 'Filing cabinets, shelving, and storage solutions.'],
];

$categorySvgs = [
    'office-furniture' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="6" width="16" height="12" rx="2"/><path d="M4 10h16M9 10v8M15 10v8"/></svg>',
    'bedroom'          => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16M22 10v10M2 11h20M2 15h20M6 7h4v4H6z"/></svg>',
    'living-room'      => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18v7H3zM3 14H1v5h2zM21 14h2v5h-2zM6 10V6h12v4M4 17v2h16v-2"/></svg>',
    'kitchen'          => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M12 9v12"/></svg>',
    'doors'            => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18H5zM15 12h.01"/></svg>',
    'wood-materials'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5h18v4H3zM3 11h18v4H3zM3 17h18v4H3z"/></svg>',
];
$fallbackDescriptions = [
    'bedroom'        => 'Luxury beds, wardrobes & bedside setups',
    'living-room'    => 'Modern TV units, coffee tables & shelves',
    'kitchen'        => 'Premium wooden kitchen cabinets',
    'doors'          => 'Elegant solid wood interior doors',
    'wood-materials' => 'Premium natural wood boards & textures',
];
?>

<!-- ============================================================
     2. OFFICE FURNITURE SHOWCASE
     ============================================================ -->
<section class="nw-office-showcase" id="office-furniture" aria-label="Office Furniture Showcase">
    <div class="container">

        <!-- Section Header -->
        <div class="nw-office-header" data-aos="fade-up">
            <div>
                <span class="section-label">Our Specialty</span>
                <h2 class="section-title" style="max-width:none;">Premium Office Furniture</h2>
                <p class="section-subtitle" style="max-width:640px;">Discover executive desks, ergonomic workstations, office storage solutions, meeting tables, and custom office furniture crafted for productivity and elegance.</p>
            </div>
            <a href="<?= base_url('category/office-furniture') ?>" class="btn btn-outline-secondary d-none d-md-inline-flex align-items-center gap-2 px-4 py-2" style="border-radius:var(--radius-btn);font-weight:600;flex-shrink:0;">
                Explore All <span>→</span>
            </a>
        </div>

        <!-- Hero + Subcategory Grid -->
        <div class="nw-office-grid" data-aos="fade-up" data-aos-delay="80">

            <!-- Hero Office Card (Left - large) -->
            <a href="<?= base_url('category/office-furniture') ?>" class="nw-office-hero-card" aria-label="Explore Office Furniture Collection">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1400&auto=format&fit=crop"
                     alt="Premium Office Furniture by Nova Wood" loading="lazy">
                <div class="nw-office-hero-overlay"></div>
                <div class="nw-office-hero-badge">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    Most Popular
                </div>
                <div class="nw-office-hero-content">
                    <h2>Premium<br>Office Furniture</h2>
                    <p>Built for productivity and elegance.</p>
                    <span class="nw-office-hero-cta">Explore Collection <span class="nw-arrow">→</span></span>
                </div>
            </a>

            <!-- Subcategory Cards Grid (Right) -->
            <div class="nw-office-sub-grid">
                <?php foreach ($officeSubcategories as $i => $sub): ?>
                <a href="<?= base_url('category/' . e($sub['slug'])) ?>" class="nw-office-sub-card" data-aos="fade-up" data-aos-delay="<?= 100 + $i * 60 ?>" aria-label="<?= e($sub['name']) ?>">
                    <img src="<?= $sub['img'] ?>" alt="<?= e($sub['name']) ?>" loading="lazy">
                    <div class="nw-office-sub-overlay"></div>
                    <div class="nw-office-sub-content">
                        <h5><?= e($sub['name']) ?></h5>
                        <p><?= e($sub['desc']) ?></p>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Office Products Row -->
        <?php if (!empty($officeProducts)): ?>
        <div class="mt-5 pt-2" data-aos="fade-up">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="fw-bold mb-0" style="font-family:'Outfit',sans-serif;font-size:1.2rem;">Best Selling Office Products</h4>
                <a href="<?= base_url('category/office-furniture') ?>" class="text-decoration-none small fw-semibold" style="color:var(--nw-wood);">View All →</a>
            </div>
            <div class="row g-3 row-cols-lg-4 row-cols-md-2 row-cols-2">
                <?php foreach (array_slice($officeProducts, 0, 8) as $product): ?>
                <div class="col">
                    <?php require VIEW_PATH . '/frontend/products/_card.php'; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Office CTA Banner -->
        <div class="nw-office-cta-banner" data-aos="fade-up">
            <div class="nw-office-cta-text">
                <h3>Build Your Perfect Workspace</h3>
                <p>Custom office furniture designed to fit your brand, team, and productivity goals.</p>
            </div>
            <div class="nw-office-cta-actions">
                <a href="<?= base_url('category/office-furniture') ?>" class="btn btn-primary btn-lg btn-ripple">
                    Explore Office Collection →
                </a>
                <a href="<?= base_url('contact') ?>" class="btn btn-outline-secondary btn-lg">
                    Request a Quote
                </a>
            </div>
        </div>

    </div>
</section>

<!-- ============================================================
     3. WHY NOVA WOOD
     ============================================================ -->
<section class="nw-section bg-white">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">Our Promise</span>
            <h2 class="section-title">Why Nova Wood</h2>
            <p class="section-subtitle">Trust, durability, and premium quality in every detail.</p>
        </div>

        <div class="nw-why-grid" data-aos="fade-up" data-aos-delay="100">
            <?php
            $whyItems = [
                ['icon' => 'fa-tree',           'title' => 'Premium Materials',       'desc' => 'Finest natural wood and premium panels.'],
                ['icon' => 'fa-industry',       'title' => 'Modern Manufacturing',    'desc' => 'Precision engineering meets tradition.'],
                ['icon' => 'fa-hammer',         'title' => 'Skilled Craftsmen',       'desc' => 'Hand-finished by expert Egyptian artisans.'],
                ['icon' => 'fa-pencil-ruler',   'title' => 'Custom Design',           'desc' => 'Tailored furniture for your space.'],
                ['icon' => 'fa-shield-check',   'title' => 'Warranty',                'desc' => 'Quality guaranteed on every piece.'],
                ['icon' => 'fa-truck',          'title' => 'Fast Delivery',           'desc' => 'Reliable delivery across Egypt.'],
                ['icon' => 'fa-headset',        'title' => 'After-Sales Support',     'desc' => 'Dedicated care long after purchase.'],
                ['icon' => 'fa-flag',           'title' => 'Egypt Made',              'desc' => 'Proudly crafted in Egypt.'],
            ];
            foreach ($whyItems as $item): ?>
            <div class="nw-why-card">
                <div class="nw-why-icon"><i class="far <?= $item['icon'] ?>"></i></div>
                <h5><?= $item['title'] ?></h5>
                <p><?= $item['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     4. OTHER CATEGORIES (Secondary)
     ============================================================ -->
<?php
$catSvgFallback = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/></svg>';
?>
<section class="nw-category-section" id="categories">
    <div class="container">
        <div class="nw-section-header text-center" data-aos="fade-up">
            <span class="section-label">Collections</span>
            <h2 class="section-title">Browse Our Collections</h2>
            <p class="section-subtitle">Discover beautifully crafted furniture designed for every space in your home.</p>
        </div>

        <div class="row g-3 row-cols-lg-5 row-cols-md-3 row-cols-2">
            <?php foreach ($otherCategories as $index => $cat): ?>
                <?php
                $slug = $cat['slug'] ?? '';
                $svgIcon = $categorySvgs[$slug] ?? $catSvgFallback;
                $img = !empty($cat['image']) ? (str_starts_with($cat['image'], 'http') ? $cat['image'] : asset($cat['image'])) : 'https://images.unsplash.com/photo-1540518614846-7eded433c457?q=80&w=600';
                $productCount = isset($cat['product_count']) ? (int) $cat['product_count'] : 0;
                $desc = !empty($cat['description']) ? $cat['description'] : ($fallbackDescriptions[$slug] ?? 'Premium handcrafted solutions');
                ?>
                <div class="col" data-aos="fade-up" data-aos-delay="<?= $index * 60 ?>">
                    <a href="<?= base_url('category/' . e($slug)) ?>" class="nw-cat-card-wrapper" aria-label="Explore <?= e($cat['name']) ?>">
                        <div class="nw-cat-premium-card nw-cat-secondary">
                            <img src="<?= $img ?>" alt="<?= e($cat['name']) ?>" loading="lazy" class="nw-cat-card-img">
                            <div class="nw-cat-card-overlay"></div>
                            <span class="nw-cat-count-badge"><?= $productCount ?> Products</span>
                            <div class="nw-cat-card-body">
                                <div class="nw-cat-card-icon"><?= $svgIcon ?></div>
                                <h3 class="nw-cat-card-title"><?= e($cat['name']) ?></h3>
                                <span class="nw-cat-explore">Explore <span class="nw-arrow">→</span></span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4" data-aos="fade-up">
            <a href="<?= base_url('products') ?>" class="btn btn-outline-secondary px-5 py-2" style="border-radius:var(--radius-btn);font-weight:600;font-size:0.9rem;">
                View All Categories
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     5. FEATURED PRODUCTS
     ============================================================ -->
<section class="nw-section bg-surface">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">Handpicked</span>
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Large-format craftsmanship. Every piece built with premium materials.</p>
        </div>

        <ul class="nav nav-tabs justify-content-center border-0 mb-5 premium-nav-tabs" id="productShowcaseTabs" role="tablist" data-aos="fade-up">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#featured-pane" type="button">Featured</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#new-pane" type="button">New Arrivals</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#bestseller-pane" type="button">Best Sellers</button></li>
        </ul>

        <div class="tab-content" data-aos="fade-up" data-aos-delay="80">
            <?php
            $tabs = [
                'featured-pane'   => $featuredProducts ?? [],
                'new-pane'        => $newArrivals ?? [],
                'bestseller-pane' => $bestSellers ?? [],
            ];
            $first = true;
            foreach ($tabs as $paneId => $products):
            ?>
            <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="<?= $paneId ?>">
                <div class="row g-4">
                    <?php if (empty($products)): ?>
                        <div class="col-12 text-center py-5 text-muted">Products coming soon.</div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="col-lg-3 col-md-6">
                                <?php require VIEW_PATH . '/frontend/products/_card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php $first = false; endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= base_url('products') ?>" class="btn btn-outline-primary btn-lg btn-ripple">View All Products</a>
        </div>
    </div>
</section>

<!-- ============================================================
     6. MANUFACTURING PROCESS
     ============================================================ -->
<section class="nw-section bg-wood">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">How We Work</span>
            <h2 class="section-title">Our Manufacturing Process</h2>
            <p class="section-subtitle">From design to delivery — quality at every step.</p>
        </div>

        <div class="nw-process" data-aos="fade-up" data-aos-delay="100">
            <?php
            $steps = [
                ['num' => '01', 'title' => 'Design',              'desc' => 'Collaborative design tailored to your vision.'],
                ['num' => '02', 'title' => 'Manufacturing',       'desc' => 'Precision cutting, assembly & finishing.'],
                ['num' => '03', 'title' => 'Quality Inspection',  'desc' => 'Rigorous checks before it leaves our workshop.'],
                ['num' => '04', 'title' => 'Delivery',            'desc' => 'Safe delivery and professional installation.'],
            ];
            foreach ($steps as $step): ?>
            <div class="nw-process-step">
                <div class="nw-process-num"><?= $step['num'] ?></div>
                <h5><?= $step['title'] ?></h5>
                <p><?= $step['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     7. CUSTOM FURNITURE CTA
     ============================================================ -->
<section class="nw-section bg-surface">
    <div class="container" data-aos="fade-up">
        <div class="nw-custom-cta">
            <div class="nw-custom-cta-bg" style="background-image: url('https://images.unsplash.com/photo-1616046229473-48ed473c9a41?q=80&w=1600&auto=format&fit=crop');"></div>
            <div class="nw-custom-cta-content">
                <span class="section-label" style="color:var(--nw-gold);">Bespoke</span>
                <h2>Custom Furniture<br>Made for You</h2>
                <p>From concept to creation — we design and build furniture that fits your space, style, and lifestyle perfectly.</p>
                <a href="<?= base_url('contact') ?>" class="btn btn-primary btn-lg btn-ripple me-2">Request a Quote</a>
                <a href="<?= base_url('about') ?>" class="btn btn-nw-secondary btn-lg btn-ripple">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     8. PROJECTS GALLERY
     ============================================================ -->
<section class="nw-section bg-white" id="projects">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">Portfolio</span>
            <h2 class="section-title">Our Projects</h2>
            <p class="section-subtitle">Real interiors. Real craftsmanship. Inspiration for your next space.</p>
        </div>

        <div class="nw-projects-grid" data-aos="fade-up" data-aos-delay="100">
            <?php foreach ($projectImages as $proj): ?>
            <div class="nw-project-item">
                <img src="<?= $proj['img'] ?>" alt="<?= e($proj['title']) ?>" loading="lazy">
                <div class="nw-project-overlay"><span><?= e($proj['title']) ?></span></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     9. TESTIMONIALS
     ============================================================ -->
<section class="nw-section bg-surface">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">Reviews</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">Trusted by homeowners and businesses across Egypt.</p>
        </div>

        <div class="swiper reviews-swiper py-2" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper">
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $rev): ?>
                    <div class="swiper-slide">
                        <div class="nw-testimonial-card mx-1">
                            <div class="text-warning mb-3 small"><?= star_rating((float) $rev['rating']) ?></div>
                            <p class="text-muted mb-4" style="font-size:0.92rem;line-height:1.75;">"<?= e($rev['body']) ?>"</p>
                            <div class="d-flex align-items-center gap-3">
                                <div class="nw-testimonial-avatar"><?= strtoupper(substr($rev['first_name'], 0, 1)) ?></div>
                                <div>
                                    <strong class="small d-block"><?= e($rev['first_name'] . ' ' . $rev['last_name']) ?></strong>
                                    <small class="text-muted"><?= e($rev['product_name'] ?? 'Verified Customer') ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php
                    $fallbackReviews = [
                        ['name' => 'Ahmed M.', 'text' => 'Exceptional quality. Our office furniture looks premium and feels solid. Nova Wood delivered exactly what they promised.', 'rating' => 5],
                        ['name' => 'Sarah K.', 'text' => 'The custom wardrobe exceeded our expectations. Beautiful wood finish and perfect fit for our bedroom.', 'rating' => 5],
                        ['name' => 'Karim H.', 'text' => 'Professional team, fast delivery, and furniture that truly lasts. Highly recommend for any home project.', 'rating' => 5],
                    ];
                    foreach ($fallbackReviews as $rev): ?>
                    <div class="swiper-slide">
                        <div class="nw-testimonial-card mx-1">
                            <div class="text-warning mb-3 small"><?= star_rating((float) $rev['rating']) ?></div>
                            <p class="text-muted mb-4" style="font-size:0.92rem;line-height:1.75;">"<?= e($rev['text']) ?>"</p>
                            <div class="d-flex align-items-center gap-3">
                                <div class="nw-testimonial-avatar"><?= strtoupper(substr($rev['name'], 0, 1)) ?></div>
                                <div><strong class="small d-block"><?= e($rev['name']) ?></strong><small class="text-muted">Verified Customer</small></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="swiper-pagination mt-4"></div>
        </div>
    </div>
</section>

<!-- ============================================================
     10. INSTAGRAM
     ============================================================ -->
<section class="nw-section bg-white">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">@novawood</span>
            <h2 class="section-title">Follow Our Journey</h2>
            <p class="section-subtitle">Real furniture. Real homes. Natural light.</p>
        </div>

        <div class="nw-instagram-grid" data-aos="fade-up" data-aos-delay="100">
            <?php foreach ($instaImages as $img): ?>
            <a href="https://instagram.com/novawood" target="_blank" rel="noopener" class="nw-insta-item">
                <img src="<?= $img ?>" alt="Nova Wood on Instagram" loading="lazy">
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     11. NEWSLETTER
     ============================================================ -->
<section class="nw-section bg-surface pb-0">
    <div class="container" data-aos="fade-up">
        <div class="nw-newsletter mb-0">
            <span class="section-label">Stay Connected</span>
            <h2 class="section-title mb-2">Join Our Newsletter</h2>
            <p class="section-subtitle">Design inspiration, new collections, and exclusive offers — delivered to your inbox.</p>
            <form id="newsletter-home-form" class="nw-newsletter-form">
                <input type="email" name="email" placeholder="Your email address" required aria-label="Email address">
                <button type="submit" class="btn btn-primary btn-ripple">Subscribe</button>
            </form>
        </div>
    </div>
</section>

<!-- Swiper Init -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.hero-swiper', {
        loop: true,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        speed: 900,
        pagination: { el: '.hero-swiper .swiper-pagination', clickable: true },
        navigation: { nextEl: '.hero-swiper .swiper-button-next', prevEl: '.hero-swiper .swiper-button-prev' },
        autoplay: { delay: 6000, disableOnInteraction: false }
    });

    new Swiper('.reviews-swiper', {
        slidesPerView: 1,
        spaceBetween: 24,
        loop: true,
        pagination: { el: '.reviews-swiper .swiper-pagination', clickable: true },
        breakpoints: {
            768:  { slidesPerView: 2 },
            1024: { slidesPerView: 3 }
        }
    });
});
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>

    'office-furniture' => 'fa-desktop',
    'living-room'      => 'fa-tv',
    'bedroom'          => 'fa-bed',
    'kitchen'          => 'fa-utensils',
    'wood-materials'   => 'fa-box',
    'custom-designs'   => 'fa-gem',
];
$fallbackCategories = [
    ['name' => 'Office Desks',   'slug' => 'office-furniture', 'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-desktop'],
    ['name' => 'TV Units',       'slug' => 'living-room',      'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-tv'],
    ['name' => 'Wardrobes',      'slug' => 'bedroom',          'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-door-closed'],
    ['name' => 'Bedrooms',       'slug' => 'bedroom',          'image' => 'https://images.unsplash.com/photo-1617325247661-675ab4b64c02?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-bed'],
    ['name' => 'Dining',         'slug' => 'kitchen',          'image' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-utensils'],
    ['name' => 'Storage',        'slug' => 'wood-materials',   'image' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-box'],
    ['name' => 'Accessories',    'slug' => 'custom-designs',   'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=800&auto=format&fit=crop', 'icon' => 'fa-gem'],
];
$displayCategories = !empty($categories) ? $categories : $fallbackCategories;

$projectImages = [
    ['title' => 'Modern Executive Office', 'img' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=1200&auto=format&fit=crop'],
    ['title' => 'Scandinavian Living Room', 'img' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=800&auto=format&fit=crop'],
    ['title' => 'Warm Bedroom Suite', 'img' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=800&auto=format&fit=crop'],
    ['title' => 'Custom Kitchen Design', 'img' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?q=80&w=800&auto=format&fit=crop'],
    ['title' => 'Minimal Home Office', 'img' => 'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?q=80&w=800&auto=format&fit=crop'],
    ['title' => 'Luxury Dining Space', 'img' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?q=80&w=800&auto=format&fit=crop'],
];

$instaImages = [
    'https://images.unsplash.com/photo-1538688525198-9b88f6f53126?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1595428774223-ef52624120d2?q=80&w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=600&auto=format&fit=crop',
];
?>

<!-- ============================================================
     HERO — Full Viewport Premium
     ============================================================ -->
<section class="hero-section" aria-label="Hero">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <?php if (empty($sliders)): ?>
                <div class="swiper-slide hero-slide d-flex align-items-center" style="background-image: url('<?= $heroImage ?>');">
                    <div class="container">
                        <div class="nw-hero-content" data-aos="fade-up">
                            <div class="nw-hero-badge"><span class="dot"></span> Egyptian Craftsmanship</div>
                            <h1>Crafted for Comfort.<br>Built to Last.</h1>
                            <p class="nw-hero-subtitle">Premium Egyptian furniture combining timeless craftsmanship with modern design.</p>
                            <div class="nw-hero-actions">
                                <a href="<?= base_url('products') ?>" class="btn btn-primary btn-lg btn-ripple">Shop Collection</a>
                                <a href="#projects" class="btn btn-nw-secondary btn-lg btn-ripple">Explore Projects</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($sliders as $i => $slide): ?>
                    <div class="swiper-slide hero-slide d-flex align-items-center" style="background-image: url('<?= asset($slide['image']) ?>');">
                        <div class="container">
                            <div class="nw-hero-content" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                                <?php if ($i === 0): ?>
                                    <div class="nw-hero-badge"><span class="dot"></span> Nova Wood</div>
                                <?php endif; ?>
                                <h1 style="color: <?= e($slide['text_color'] ?: '#fff') ?>;"><?= e($slide['title']) ?></h1>
                                <p class="nw-hero-subtitle" style="color: <?= e($slide['text_color'] ?: 'rgba(255,255,255,0.88)') ?>;"><?= e($slide['subtitle']) ?></p>
                                <?php if (!empty($slide['button_text'])): ?>
                                    <div class="nw-hero-actions">
                                        <a href="<?= e($slide['button_url']) ?>" class="btn btn-primary btn-lg btn-ripple"><?= e($slide['button_text']) ?></a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next d-none d-md-flex"></div>
        <div class="swiper-button-prev d-none d-md-flex"></div>
    </div>
    <div class="nw-hero-scroll d-none d-md-flex"><i class="fas fa-chevron-down"></i> Scroll</div>
</section>

<!-- ============================================================
     FEATURED CATEGORIES
     ============================================================ -->
<?php
$categorySvgs = [
    'office-furniture' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="6" width="16" height="12" rx="2"/><path d="M4 10h16M9 10v8M15 10v8"/></svg>',
    'bedroom' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16M22 10v10M2 11h20M2 15h20M6 7h4v4H6z"/></svg>',
    'living-room' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18v7H3zM3 14H1v5h2zM21 14h2v5h-2zM6 10V6h12v4M4 17v2h16v-2"/></svg>',
    'kitchen' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M12 9v12M8 6h.01M16 6h.01"/></svg>',
    'doors' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18H5zM15 12h.01"/></svg>',
    'wood-materials' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5h18v4H3zM3 11h18v4H3zM3 17h18v4H3zM7 7h.01M17 7h.01M12 13h.01M6 19h.01M15 19h.01"/></svg>',
];
$fallbackDescriptions = [
    'office-furniture' => 'Premium executive desks and workspaces',
    'bedroom'          => 'Luxury beds, wardrobes, and bedside setups',
    'living-room'      => 'Modern TV units, coffee tables, and shelves',
    'kitchen'          => 'Premium wooden kitchen cabinets',
    'doors'            => 'Elegant solid wood interior doors',
    'wood-materials'   => 'Close-up of premium natural wood boards',
];
?>
<section class="nw-category-section" id="categories">
    <div class="container">
        <div class="nw-section-header text-center" data-aos="fade-up">
            <span class="section-label">Collections</span>
            <h2 class="section-title">Browse Our Collections</h2>
            <p class="section-subtitle">Discover beautifully crafted furniture designed for every space in your home.</p>
        </div>

        <div class="row g-4 row-cols-lg-4 row-cols-md-2 row-cols-1">
            <?php foreach ($displayCategories as $index => $cat): ?>
                <?php
                $slug = $cat['slug'] ?? '';
                $svgIcon = $categorySvgs[$slug] ?? '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/></svg>';
                $img = !empty($cat['image']) ? (str_starts_with($cat['image'], 'http') ? $cat['image'] : asset($cat['image'])) : 'https://images.unsplash.com/photo-1540518614846-7eded433c457?q=80&w=600';
                $productCount = isset($cat['product_count']) ? (int) $cat['product_count'] : 0;
                $desc = !empty($cat['description']) ? $cat['description'] : ($fallbackDescriptions[$slug] ?? 'Premium handcrafted wood solutions');
                ?>
                <div class="col" data-aos="fade-up" data-aos-delay="<?= $index * 80 ?>">
                    <a href="<?= base_url('category/' . e($slug)) ?>" class="nw-cat-card-wrapper" aria-label="Explore <?= e($cat['name']) ?> category">
                        <div class="nw-cat-premium-card">
                            <!-- Background Image -->
                            <img src="<?= $img ?>" alt="<?= e($cat['name']) ?>" loading="lazy" class="nw-cat-card-img">
                            
                            <!-- Gradient Overlay -->
                            <div class="nw-cat-card-overlay"></div>
                            
                            <!-- Product Count Badge -->
                            <span class="nw-cat-count-badge">
                                <?= $productCount ?> Products
                            </span>
                            
                            <!-- Content inside Card -->
                            <div class="nw-cat-card-body">
                                <div class="nw-cat-card-icon">
                                    <?= $svgIcon ?>
                                </div>
                                <h3 class="nw-cat-card-title"><?= e($cat['name']) ?></h3>
                                <p class="nw-cat-card-desc"><?= e(truncate($desc, 60)) ?></p>
                                <span class="nw-cat-explore">
                                    Explore Collection <span class="nw-arrow">→</span>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= base_url('products') ?>" class="btn btn-outline-secondary px-5 py-3" style="border-radius: var(--radius-btn); font-weight: 600;">
                View All Categories
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     FEATURED PRODUCTS
     ============================================================ -->
<section class="nw-section bg-surface">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">Handpicked</span>
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Large-format craftsmanship. Every piece built with premium materials.</p>
        </div>

        <ul class="nav nav-tabs justify-content-center border-0 mb-5 premium-nav-tabs" id="productShowcaseTabs" role="tablist" data-aos="fade-up">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#featured-pane" type="button">Featured</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#new-pane" type="button">New Arrivals</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#bestseller-pane" type="button">Best Sellers</button></li>
        </ul>

        <div class="tab-content" data-aos="fade-up" data-aos-delay="80">
            <?php
            $tabs = [
                'featured-pane'   => $featuredProducts ?? [],
                'new-pane'        => $newArrivals ?? [],
                'bestseller-pane' => $bestSellers ?? [],
            ];
            $first = true;
            foreach ($tabs as $paneId => $products):
            ?>
            <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="<?= $paneId ?>">
                <div class="row g-4">
                    <?php if (empty($products)): ?>
                        <div class="col-12 text-center py-5 text-muted">Products coming soon.</div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="col-lg-3 col-md-6">
                                <?php require VIEW_PATH . '/frontend/products/_card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php $first = false; endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= base_url('products') ?>" class="btn btn-outline-primary btn-lg btn-ripple">View All Products</a>
        </div>
    </div>
</section>

<!-- ============================================================
     WHY NOVA WOOD
     ============================================================ -->
<section class="nw-section bg-white">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">Our Promise</span>
            <h2 class="section-title">Why Nova Wood</h2>
            <p class="section-subtitle">Trust, durability, and premium quality in every detail.</p>
        </div>

        <div class="nw-why-grid" data-aos="fade-up" data-aos-delay="100">
            <?php
            $whyItems = [
                ['icon' => 'fa-tree',           'title' => 'Premium Materials',       'desc' => 'Finest natural wood and premium panels.'],
                ['icon' => 'fa-industry',       'title' => 'Modern Manufacturing',    'desc' => 'Precision engineering meets tradition.'],
                ['icon' => 'fa-hammer',         'title' => 'Skilled Craftsmen',       'desc' => 'Hand-finished by expert Egyptian artisans.'],
                ['icon' => 'fa-pencil-ruler',   'title' => 'Custom Design',           'desc' => 'Tailored furniture for your space.'],
                ['icon' => 'fa-shield-check',   'title' => 'Warranty',                'desc' => 'Quality guaranteed on every piece.'],
                ['icon' => 'fa-truck',          'title' => 'Fast Delivery',           'desc' => 'Reliable delivery across Egypt.'],
                ['icon' => 'fa-headset',        'title' => 'After-Sales Support',     'desc' => 'Dedicated care long after purchase.'],
                ['icon' => 'fa-flag',           'title' => 'Egypt Made',              'desc' => 'Proudly crafted in Egypt.'],
            ];
            foreach ($whyItems as $item): ?>
            <div class="nw-why-card">
                <div class="nw-why-icon"><i class="far <?= $item['icon'] ?>"></i></div>
                <h5><?= $item['title'] ?></h5>
                <p><?= $item['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     MANUFACTURING PROCESS
     ============================================================ -->
<section class="nw-section bg-wood">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">How We Work</span>
            <h2 class="section-title">Our Manufacturing Process</h2>
            <p class="section-subtitle">From design to delivery — quality at every step.</p>
        </div>

        <div class="nw-process" data-aos="fade-up" data-aos-delay="100">
            <?php
            $steps = [
                ['num' => '01', 'title' => 'Design',              'desc' => 'Collaborative design tailored to your vision.'],
                ['num' => '02', 'title' => 'Manufacturing',       'desc' => 'Precision cutting, assembly & finishing.'],
                ['num' => '03', 'title' => 'Quality Inspection',  'desc' => 'Rigorous checks before it leaves our workshop.'],
                ['num' => '04', 'title' => 'Delivery',            'desc' => 'Safe delivery and professional installation.'],
            ];
            foreach ($steps as $step): ?>
            <div class="nw-process-step">
                <div class="nw-process-num"><?= $step['num'] ?></div>
                <h5><?= $step['title'] ?></h5>
                <p><?= $step['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     CUSTOM FURNITURE CTA
     ============================================================ -->
<section class="nw-section bg-surface">
    <div class="container" data-aos="fade-up">
        <div class="nw-custom-cta">
            <div class="nw-custom-cta-bg" style="background-image: url('https://images.unsplash.com/photo-1616046229473-48ed473c9a41?q=80&w=1600&auto=format&fit=crop');"></div>
            <div class="nw-custom-cta-content">
                <span class="section-label" style="color:var(--nw-gold);">Bespoke</span>
                <h2>Custom Furniture<br>Made for You</h2>
                <p>From concept to creation — we design and build furniture that fits your space, style, and lifestyle perfectly.</p>
                <a href="<?= base_url('contact') ?>" class="btn btn-primary btn-lg btn-ripple me-2">Request a Quote</a>
                <a href="<?= base_url('about') ?>" class="btn btn-nw-secondary btn-lg btn-ripple">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     PROJECTS GALLERY
     ============================================================ -->
<section class="nw-section bg-white" id="projects">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">Portfolio</span>
            <h2 class="section-title">Our Projects</h2>
            <p class="section-subtitle">Real interiors. Real craftsmanship. Inspiration for your next space.</p>
        </div>

        <div class="nw-projects-grid" data-aos="fade-up" data-aos-delay="100">
            <?php foreach ($projectImages as $proj): ?>
            <div class="nw-project-item">
                <img src="<?= $proj['img'] ?>" alt="<?= e($proj['title']) ?>" loading="lazy">
                <div class="nw-project-overlay"><span><?= e($proj['title']) ?></span></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     TESTIMONIALS
     ============================================================ -->
<section class="nw-section bg-surface">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">Reviews</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">Trusted by homeowners and businesses across Egypt.</p>
        </div>

        <div class="swiper reviews-swiper py-2" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper">
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $rev): ?>
                    <div class="swiper-slide">
                        <div class="nw-testimonial-card mx-1">
                            <div class="text-warning mb-3 small"><?= star_rating((float) $rev['rating']) ?></div>
                            <p class="text-muted mb-4" style="font-size:0.92rem;line-height:1.75;">"<?= e($rev['body']) ?>"</p>
                            <div class="d-flex align-items-center gap-3">
                                <div class="nw-testimonial-avatar"><?= strtoupper(substr($rev['first_name'], 0, 1)) ?></div>
                                <div>
                                    <strong class="small d-block"><?= e($rev['first_name'] . ' ' . $rev['last_name']) ?></strong>
                                    <small class="text-muted"><?= e($rev['product_name'] ?? 'Verified Customer') ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php
                    $fallbackReviews = [
                        ['name' => 'Ahmed M.', 'text' => 'Exceptional quality. Our office furniture looks premium and feels solid. Nova Wood delivered exactly what they promised.', 'rating' => 5],
                        ['name' => 'Sarah K.', 'text' => 'The custom wardrobe exceeded our expectations. Beautiful wood finish and perfect fit for our bedroom.', 'rating' => 5],
                        ['name' => 'Karim H.', 'text' => 'Professional team, fast delivery, and furniture that truly lasts. Highly recommend for any home project.', 'rating' => 5],
                    ];
                    foreach ($fallbackReviews as $rev): ?>
                    <div class="swiper-slide">
                        <div class="nw-testimonial-card mx-1">
                            <div class="text-warning mb-3 small"><?= star_rating((float) $rev['rating']) ?></div>
                            <p class="text-muted mb-4" style="font-size:0.92rem;line-height:1.75;">"<?= e($rev['text']) ?>"</p>
                            <div class="d-flex align-items-center gap-3">
                                <div class="nw-testimonial-avatar"><?= strtoupper(substr($rev['name'], 0, 1)) ?></div>
                                <div><strong class="small d-block"><?= e($rev['name']) ?></strong><small class="text-muted">Verified Customer</small></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="swiper-pagination mt-4"></div>
        </div>
    </div>
</section>

<!-- ============================================================
     INSTAGRAM
     ============================================================ -->
<section class="nw-section bg-white">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">@novawood</span>
            <h2 class="section-title">Follow Our Journey</h2>
            <p class="section-subtitle">Real furniture. Real homes. Natural light.</p>
        </div>

        <div class="nw-instagram-grid" data-aos="fade-up" data-aos-delay="100">
            <?php foreach ($instaImages as $img): ?>
            <a href="https://instagram.com/novawood" target="_blank" rel="noopener" class="nw-insta-item">
                <img src="<?= $img ?>" alt="Nova Wood on Instagram" loading="lazy">
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     NEWSLETTER
     ============================================================ -->
<section class="nw-section bg-surface pb-0">
    <div class="container" data-aos="fade-up">
        <div class="nw-newsletter mb-0">
            <span class="section-label">Stay Connected</span>
            <h2 class="section-title mb-2">Join Our Newsletter</h2>
            <p class="section-subtitle">Design inspiration, new collections, and exclusive offers — delivered to your inbox.</p>
            <form id="newsletter-home-form" class="nw-newsletter-form">
                <input type="email" name="email" placeholder="Your email address" required aria-label="Email address">
                <button type="submit" class="btn btn-primary btn-ripple">Subscribe</button>
            </form>
        </div>
    </div>
</section>

<!-- Swiper Init -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.hero-swiper', {
        loop: true,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        speed: 900,
        pagination: { el: '.hero-swiper .swiper-pagination', clickable: true },
        navigation: { nextEl: '.hero-swiper .swiper-button-next', prevEl: '.hero-swiper .swiper-button-prev' },
        autoplay: { delay: 6000, disableOnInteraction: false }
    });

    new Swiper('.reviews-swiper', {
        slidesPerView: 1,
        spaceBetween: 24,
        loop: true,
        pagination: { el: '.reviews-swiper .swiper-pagination', clickable: true },
        breakpoints: {
            768:  { slidesPerView: 2 },
            1024: { slidesPerView: 3 }
        }
    });
});
</script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
