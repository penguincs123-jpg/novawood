<?php require VIEW_PATH . '/layouts/header.php'; ?>

<?php
$heroImage = 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2000&auto=format&fit=crop';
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
<section class="nw-section bg-white" id="categories">
    <div class="container">
        <div class="nw-section-header" data-aos="fade-up">
            <span class="section-label">Collections</span>
            <h2 class="section-title">Featured Categories</h2>
            <p class="section-subtitle">Explore our curated range of premium wood furniture for every room.</p>
        </div>

        <div class="row g-4 nw-cat-grid">
            <?php foreach ($displayCategories as $index => $cat): ?>
                <?php
                $slug = $cat['slug'] ?? '';
                $icon = $cat['icon'] ?? ($categoryIcons[$slug] ?? 'fa-chair');
                $img  = !empty($cat['image']) ? (str_starts_with($cat['image'], 'http') ? $cat['image'] : asset($cat['image'])) : 'https://images.unsplash.com/photo-1540518614846-7eded433c457?q=80&w=600';
                ?>
                <div class="col-lg-3 col-md-4 col-6" data-aos="fade-up" data-aos-delay="<?= ($index % 4) * 80 ?>">
                    <a href="<?= base_url('category/' . e($slug)) ?>" class="text-decoration-none">
                        <div class="category-luxury-card">
                            <img src="<?= $img ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
                            <div class="category-overlay-gradient"></div>
                            <div class="category-content-wrap">
                                <div class="category-icon"><i class="far <?= e($icon) ?>"></i></div>
                                <div class="category-accent-line"></div>
                                <h5 class="text-white fw-semibold mb-0"><?= e($cat['name']) ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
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
