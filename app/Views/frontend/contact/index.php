<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5 text-center">
            <div class="col-12" data-aos="fade-up">
                <h1 class="display-4 fw-bold text-primary mb-3" style="font-family: 'Outfit', sans-serif;"><?= locale() === 'ar' ? 'تواصل معنا' : 'Contact Us' ?></h1>
                <p class="lead text-muted mx-auto" style="max-width: 600px;"><?= locale() === 'ar' ? 'هل لديك أي استفسار أو ترغب في تصميم مخصص؟ تواصل مع فريق خبراء الأثاث الفاخر لدينا.' : 'Have a question or need a custom design? Get in touch with our team of luxury furniture experts.' ?></p>
            </div>
        </div>

        <div class="row g-5">
            <div class="col-lg-5" data-aos="fade-right" data-aos-delay="100">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4"><?= locale() === 'ar' ? 'معلومات الاتصال' : 'Get In Touch' ?></h3>
                        <div class="d-flex mb-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1"><?= locale() === 'ar' ? 'معرضنا الرئيسي' : 'Our Showroom' ?></h6>
                                <p class="text-muted mb-0"><?= locale() === 'ar' ? 'القاهرة، مصر' : 'Cairo, Egypt' ?></p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px;">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1"><?= locale() === 'ar' ? 'اتصل بنا' : 'Call Us' ?></h6>
                                <p class="text-muted mb-0"><a href="tel:<?= \App\Services\AgentService::phone() ?>" class="text-reset text-decoration-none" dir="ltr"><?= \App\Services\AgentService::phone() ?></a></p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1"><?= locale() === 'ar' ? 'بريدنا الإلكتروني' : 'Email Us' ?></h6>
                                <p class="text-muted mb-0"><a href="mailto:<?= \App\Services\AgentService::EMAIL ?>" class="text-reset text-decoration-none"><?= \App\Services\AgentService::EMAIL ?></a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left" data-aos-delay="200">
                <div class="card border-0 shadow-sm rounded-4 bg-white">
                    <div class="card-body p-5">
                        <form action="<?= base_url('contact') ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold"><?= locale() === 'ar' ? 'الاسم الأول' : 'First Name' ?></label>
                                    <input type="text" name="first_name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold"><?= locale() === 'ar' ? 'الاسم الأخير' : 'Last Name' ?></label>
                                    <input type="text" name="last_name" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold"><?= locale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' ?></label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold"><?= locale() === 'ar' ? 'الرسالة' : 'Message' ?></label>
                                    <textarea name="message" class="form-control" rows="5" required></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary px-5 py-3 fw-bold w-100"><?= locale() === 'ar' ? 'إرسال الرسالة' : 'Send Message' ?></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
