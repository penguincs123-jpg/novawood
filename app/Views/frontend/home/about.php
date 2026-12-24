<?php require VIEW_PATH . '/layouts/header.php'; ?>

<?php $ar = locale() === 'ar'; ?>
<section class="nb-page-head">
    <div class="container">
        <h1><?= $ar ? 'عن نوفا وود' : 'About Nova Wood' ?></h1>
        <p><?= $ar ? 'بنصنع مكاتب وأثاث خشبي في مصر على مقاس مساحتك، من سنة 2015.' : 'Making desks and wood furniture in Egypt, sized to your space, since 2015.' ?></p>
    </div>
</section>

<!-- Our Story -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="fw-bold mb-4" style="font-family: 'Outfit', sans-serif;"><?= locale() === 'ar' ? 'من الشغف إلى دقة وحرفية التصنيع' : 'From Passion to Premium Craftsmanship' ?></h2>
                <p class="text-muted mb-3"><?= locale() === 'ar' ? 'تأسست شركة نوفا وود (Nova Wood) برؤية واضحة: وهي توفير أثاث خشبي وتصميمات داخلية مصنعة خصيصاً بمقاييس عالمية للمنازل والمكاتب المصرية. ما بدأ كورشة صغيرة نما ليصبح الوجهة الأولى للأثاث الفاخر في مصر.' : 'Nova Wood was founded with a single vision: to bring world-class wooden furniture and bespoke interior designs to Egyptian homes and offices. What started as a small workshop has grown into Egypt\'s premier destination for luxury wood products.' ?></p>
                <p class="text-muted mb-3"><?= locale() === 'ar' ? 'نحن متخصصون في تصنيع مكاتب العمل الفاخرة، غرف النوم، المطابخ الذكية، والديكورات الخشبية المخصصة — جميعها تُصنع حسب الطلب وبأعلى المعايير والمقاييس لتدوم لسنوات.' : 'We specialize in premium MDF and plywood panels, custom bedroom sets, modular kitchens, office furniture, and custom wood designs — all crafted to your specifications with the finest materials available.' ?></p>
                <p class="text-muted"><?= locale() === 'ar' ? 'كل قطعة نصنعها تروي قصة تميز — عن عمالة ماهرة، خامات مستدامة، والتزام صارم بأعلى معايير الجودة التي يشعر بها عملاؤنا بمجرد تركيب الأثاث في مساحاتهم.' : 'Every piece we create tells a story — of meticulous craftsmanship, sustainable materials, and an unwavering commitment to quality that our customers can feel the moment they walk into their transformed spaces.' ?></p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img class="nb-about-photo" src="<?= asset('images/categories/office-storage.png') ?>" alt="<?= $ar ? 'مكتبة ووحدة أدراج خشبية' : 'Wooden bookcase and drawer unit' ?>" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="nb-section bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold" style="font-family: 'Outfit', sans-serif;"><?= locale() === 'ar' ? 'لماذا تختار نوفا وود؟' : 'Why Choose Nova Wood?' ?></h2>
            <p class="text-muted"><?= locale() === 'ar' ? 'ما يميّزنا ويجعلنا الاختيار الأول في عالم الأثاث الراقي' : 'What sets us apart in the world of luxury furniture' ?></p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="nb-value h-100" style="border-radius: var(--radius-md);">
                    <div class="mb-3"><i class="fas fa-star fs-4"></i></div>
                    <h5 class="fw-bold"><?= locale() === 'ar' ? 'جودة ممتازة' : 'Premium Quality' ?></h5>
                    <p class="text-muted small"><?= locale() === 'ar' ? 'بنختار الخامة المناسبة لكل قطعة، من الكونتر والميلامين للـMDF، وبنهتم بتشطيب الحواف.' : 'We pick the right board for each piece, from blockboard and melamine to MDF, and take care over the edges.' ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="nb-value h-100" style="border-radius: var(--radius-md);">
                    <div class="mb-3"><i class="fas fa-drafting-compass fs-4"></i></div>
                    <h5 class="fw-bold"><?= locale() === 'ar' ? 'تصنيع مخصص' : 'Custom Designs' ?></h5>
                    <p class="text-muted small"><?= locale() === 'ar' ? 'كل مساحة فريدة من نوعها. نعمل معك يدوياً لتصميم وتصنيع أثاث يناسب ذوقك وأبعاد بيتك بالمليمتر.' : 'Every space is unique. We work with you to create bespoke furniture tailored to your exact vision and dimensions.' ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="nb-value h-100" style="border-radius: var(--radius-md);">
                    <div class="mb-3"><i class="fas fa-truck fs-4"></i></div>
                    <h5 class="fw-bold"><?= locale() === 'ar' ? 'توصيل موثوق وآمن' : 'Reliable Delivery' ?></h5>
                    <p class="text-muted small"><?= locale() === 'ar' ? 'شحن احترافي مع خدمة التوصيل والتركيب لجميع المحافظات مع الحفاظ على سلامة الأثاث.' : 'Professional delivery and installation across Egypt. We ensure your furniture arrives safely and on time.' ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="nb-value h-100" style="border-radius: var(--radius-md);">
                    <div class="mb-3"><i class="fas fa-headset fs-4"></i></div>
                    <h5 class="fw-bold"><?= locale() === 'ar' ? 'دعم مستمر' : 'Expert Support' ?></h5>
                    <p class="text-muted small"><?= locale() === 'ar' ? 'فريق خدمة العملاء جاهز للإجابة على استفساراتك واستشارتك في كل مرحلة من مراحل اختيار وتصنيع أثاثك.' : 'Our team of interior design experts is available to guide you through every step of your purchase journey.' ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="nb-section nb-planner">
    <div class="container">
        <h2 class="nb-h2"><?= $ar ? 'عندك مساحة ومحتار فيها؟' : 'Have a space to fill?' ?></h2>
        <p class="nb-planner-intro"><?= $ar ? 'ارسم القطعة بمقاساتك وابعتها لنا، أو شوف المكاتب الجاهزة.' : 'Draw the piece at your size and send it to us, or browse the ready designs.' ?></p>
        <div class="nb-actions">
            <a class="nb-btn nb-btn-pencil" href="<?= base_url('#custom') ?>"><?= $ar ? 'صمّم على مقاسك' : 'Plan your own size' ?></a>
            <a class="nb-btn nb-btn-line" href="<?= base_url('products') ?>"><?= $ar ? 'شوف المكاتب' : 'Shop desks' ?></a>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
