<?php require VIEW_PATH . '/layouts/header.php'; ?>

<section class="py-5 bg-light" style="min-height: 80vh;">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="text-success fw-bold uppercase tracking-wider small">Get In Touch</span>
            <h2 class="fw-bold text-primary display-5" style="font-family: 'Outfit', sans-serif;">Contact Our Team</h2>
            <p class="text-muted col-lg-6 mx-auto">Have questions about our premium wooden designs, office furniture range, or material imports? Fill out the form and we'll get back to you within 24 hours.</p>
        </div>

        <div class="row g-4 justify-content-center align-items-stretch">
            <!-- Contact Info Sidebar -->
            <div class="col-lg-4 col-md-5" data-aos="fade-right">
                <div class="card border-0 shadow-sm h-100 p-4 text-white" style="background-color: var(--primary-dark); border-radius: var(--radius-md); min-height: 350px;">
                    <h4 class="fw-bold mb-4" style="font-family: 'Outfit', sans-serif;">Contact Information</h4>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-success text-white p-2.5 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Our Showroom</h6>
                            <p class="text-white-50 small mb-0">123 Industrial Area, Cairo, Egypt</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-success text-white p-2.5 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Call Us</h6>
                            <p class="text-white-50 small mb-0">+20 100 000 0000</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-success text-white p-2.5 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Us</h6>
                            <p class="text-white-50 small mb-0">info@novawood.com</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start">
                        <div class="bg-success text-white p-2.5 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">WhatsApp Chat</h6>
                            <a href="https://wa.me/201000000000" class="text-white-50 small text-decoration-none">+20 100 000 0000</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form Card -->
            <div class="col-lg-6 col-md-7" data-aos="fade-left">
                <div class="luxury-card border-0 shadow-sm p-4 p-md-5 bg-white h-100" style="border-radius: var(--radius-md);">
                    <h3 class="fw-bold text-primary mb-4" style="font-family: 'Outfit', sans-serif;">Send a Message</h3>

                    <form action="<?= base_url('contact') ?>" method="POST" id="contact-form">
                        <?= csrf_field() ?>

                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold small">Your Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="John Doe" value="<?= isset($_SESSION['_flash']['old']['name']) ? e($_SESSION['_flash']['old']['name']) : '' ?>" required>
                                <?php if (isset($_SESSION['_flash']['errors']['name'])): ?>
                                    <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['name'][0] ?></small>
                                <?php endif; ?>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold small">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="john@example.com" value="<?= isset($_SESSION['_flash']['old']['email']) ? e($_SESSION['_flash']['old']['email']) : '' ?>" required>
                                <?php if (isset($_SESSION['_flash']['errors']['email'])): ?>
                                    <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['email'][0] ?></small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Subject -->
                        <div class="mb-3">
                            <label for="subject" class="form-label fw-bold small">Subject</label>
                            <input type="text" name="subject" id="subject" class="form-control" placeholder="How can we help you?" value="<?= isset($_SESSION['_flash']['old']['subject']) ? e($_SESSION['_flash']['old']['subject']) : '' ?>" required>
                            <?php if (isset($_SESSION['_flash']['errors']['subject'])): ?>
                                <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['subject'][0] ?></small>
                            <?php endif; ?>
                        </div>

                        <!-- Message -->
                        <div class="mb-4">
                            <label for="message" class="form-label fw-bold small">Message</label>
                            <textarea name="message" id="message" rows="5" class="form-control" placeholder="Type your message here..." required><?= isset($_SESSION['_flash']['old']['message']) ? e($_SESSION['_flash']['old']['message']) : '' ?></textarea>
                            <?php if (isset($_SESSION['_flash']['errors']['message'])): ?>
                                <small class="text-danger mt-1 d-block"><?= $_SESSION['_flash']['errors']['message'][0] ?></small>
                            <?php endif; ?>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-primary px-4 py-3 fw-bold w-100" style="border-radius: var(--radius-sm);">
                            Send Message <i class="fas fa-paper-plane ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
