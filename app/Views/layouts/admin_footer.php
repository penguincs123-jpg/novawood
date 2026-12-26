    </div> <!-- End Page Content Wrapper -->

    <?php if (!empty($enable_image_cropper)): ?>
    <!-- Shared Image Cropper Modal -->
    <div class="modal fade" id="nwCropperModal" tabindex="-1" aria-labelledby="nwCropperModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-bottom py-3">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="nwCropperModalLabel">
                            <i class="fas fa-crop-alt text-success me-2"></i>قص وتعديل الصورة <span class="text-muted fw-normal small ms-1">/ Crop Image</span>
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-nw-crop-action="cancel" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="nw-cropper-stage">
                        <img id="nwCropperImage" src="" alt="Crop preview">
                    </div>

                    <div class="nw-cropper-toolbar">
                        <!-- Aspect Ratio Presets -->
                        <div class="nw-cropper-btn-group" role="group" aria-label="Aspect Ratio">
                            <button type="button" class="btn btn-outline-secondary btn-sm active" data-nw-ratio="1">1:1 مربع</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-nw-ratio="1.3333333">4:3</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-nw-ratio="1.7777778">16:9</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-nw-ratio="free">حر / Free</button>
                        </div>

                        <!-- Transform Tools -->
                        <div class="nw-cropper-btn-group" role="group" aria-label="Crop Tools">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-nw-tool="zoom-in" title="Zoom In"><i class="fas fa-search-plus"></i></button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-nw-tool="zoom-out" title="Zoom Out"><i class="fas fa-search-minus"></i></button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-nw-tool="rotate-left" title="Rotate Left"><i class="fas fa-undo"></i></button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-nw-tool="rotate-right" title="Rotate Right"><i class="fas fa-redo"></i></button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-nw-tool="flip-x" title="Flip Horizontal"><i class="fas fa-arrows-alt-h"></i></button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-nw-tool="reset" title="Reset"><i class="fas fa-sync-alt"></i></button>
                        </div>

                        <div class="nw-cropper-meta" id="nwCropperDimensions">— × — px</div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2 px-3">
                    <button type="button" class="btn btn-outline-secondary" data-nw-crop-action="cancel">إلغاء / Cancel</button>
                    <button type="button" class="btn btn-outline-dark" data-nw-crop-action="original">بدون قص / Original</button>
                    <button type="button" class="btn btn-success fw-bold px-4 nw-crop-apply-btn" data-nw-crop-action="apply">
                        <i class="fas fa-check me-1"></i> قص واعتماد / Crop &amp; Save
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- JQuery and Bootstrap 5 scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Admin Mobile Sidebar Drawer Script -->
    <script>
        (function () {
            const sidebar = document.getElementById('sidebar-wrapper');
            const toggleBtn = document.getElementById('adminSidebarToggle');
            const closeBtn = document.getElementById('adminSidebarClose');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            if (!sidebar || !toggleBtn || !backdrop) return;

            function openSidebar() {
                sidebar.classList.add('show');
                backdrop.classList.add('show');
                backdrop.setAttribute('aria-hidden', 'false');
                document.body.classList.add('admin-sidebar-open');
                toggleBtn.setAttribute('aria-expanded', 'true');
            }

            function closeSidebar() {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
                backdrop.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('admin-sidebar-open');
                toggleBtn.setAttribute('aria-expanded', 'false');
            }

            toggleBtn.addEventListener('click', function () {
                if (sidebar.classList.contains('show')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            backdrop.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                    closeSidebar();
                }
            });

            sidebar.querySelectorAll('a.list-group-item-action').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 992) closeSidebar();
                });
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992 && sidebar.classList.contains('show')) {
                    closeSidebar();
                }
            });
        })();
    </script>

    <?php if (!empty($enable_image_cropper)): ?>
        <!-- Cropper.js & Admin Image Cropper -->
        <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
        <script src="<?= asset('js/admin-cropper.js') ?>?v=<?= filemtime(PUBLIC_PATH . '/js/admin-cropper.js') ?>"></script>
    <?php endif; ?>

    <?php if (isset($extra_js)): ?>
        <?= $extra_js ?>
    <?php endif; ?>
</body>
</html>
