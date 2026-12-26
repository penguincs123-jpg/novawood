/**
 * Nova Wood Admin — Interactive Image Cropper
 * Automatically opens a touch-friendly Cropper.js modal when selecting a product
 * photo, writes the cropped File back into the <input type="file"> via DataTransfer,
 * and falls back gracefully if Cropper.js fails to load.
 */
(function () {
    'use strict';

    const modalEl = document.getElementById('nwCropperModal');
    const modalImg = document.getElementById('nwCropperImage');
    const dimsEl = document.getElementById('nwCropperDimensions');
    const inputs = document.querySelectorAll('input[type="file"][data-image-cropper]');

    if (!inputs.length) return;

    const MAX_EXPORT_SIZE = 1400;
    const JPEG_QUALITY = 0.90;

    let bsModal = null;
    let cropperInstance = null;
    let activeCtx = null;
    let pendingSource = null; // { dataUrl, fileName, mimeType, isNewSelection }
    let scaleX = 1;
    let currentRatio = 1;

    const contexts = new WeakMap();

    function getBootstrapModal() {
        if (!modalEl || !window.bootstrap || !window.bootstrap.Modal) return null;
        if (!bsModal) {
            bsModal = new window.bootstrap.Modal(modalEl, {
                backdrop: 'static',
                keyboard: true
            });
        }
        return bsModal;
    }

    function setInputFile(input, file) {
        if (typeof DataTransfer === 'undefined') return false;
        const dt = new DataTransfer();
        if (file) dt.items.add(file);
        input.files = dt.files;
        return true;
    }

    function readFileAsDataUrl(file) {
        return new Promise(function (resolve, reject) {
            const reader = new FileReader();
            reader.onload = function (e) { resolve(e.target.result); };
            reader.onerror = function () { reject(new Error('Failed to read image file')); };
            reader.readAsDataURL(file);
        });
    }

    function updateStatusBadge(ctx, text, variant) {
        if (!ctx.statusEl) return;
        if (!text) {
            ctx.statusEl.classList.add('d-none');
            ctx.statusEl.textContent = '';
            return;
        }
        ctx.statusEl.className = 'badge mt-2 d-inline-block ' + (variant || 'bg-success-subtle text-success');
        ctx.statusEl.textContent = text;
    }

    function syncRatioButtons(ratioValue) {
        if (!modalEl) return;
        modalEl.querySelectorAll('[data-nw-ratio]').forEach(function (btn) {
            const val = btn.getAttribute('data-nw-ratio');
            const isMatch = (ratioValue === 'free' && val === 'free') ||
                (ratioValue !== 'free' && Math.abs(parseFloat(val) - parseFloat(ratioValue)) < 0.01);
            btn.classList.toggle('active', isMatch);
        });
    }

    function parseRatio(val) {
        if (!val || val === 'free' || isNaN(parseFloat(val))) return NaN;
        return parseFloat(val);
    }

    function destroyCropper() {
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }
        scaleX = 1;
    }

    function openCropperModal(ctx, source) {
        const modal = getBootstrapModal();
        if (!modal || !modalImg || typeof window.Cropper !== 'function') {
            // Graceful fallback when Cropper.js CDN is unavailable
            if (ctx.previewEl && source.dataUrl) {
                ctx.previewEl.src = source.dataUrl;
            }
            if (source.file) {
                ctx.lastConfirmedFile = source.file;
                ctx.lastConfirmedSrc = source.dataUrl;
            }
            updateStatusBadge(ctx, 'Original image ready (cropper offline)', 'bg-secondary-subtle text-secondary');
            return;
        }

        activeCtx = ctx;
        pendingSource = source;
        currentRatio = ctx.defaultRatio;
        syncRatioButtons(currentRatio);

        if (dimsEl) dimsEl.textContent = '— × — px';

        // Reset modal image before showing modal
        destroyCropper();
        modalImg.src = source.dataUrl;
        modal.show();
    }

    function initCropperInsideModal() {
        if (!modalImg || !pendingSource || typeof window.Cropper !== 'function') return;
        destroyCropper();
        scaleX = 1;

        cropperInstance = new window.Cropper(modalImg, {
            viewMode: 1,
            dragMode: 'move',
            aspectRatio: parseRatio(currentRatio),
            autoCropArea: 0.9,
            responsive: true,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
            background: true,
            crop: function (event) {
                if (!dimsEl) return;
                const w = Math.max(1, Math.round(event.detail.width || 0));
                const h = Math.max(1, Math.round(event.detail.height || 0));
                const scale = Math.min(1, MAX_EXPORT_SIZE / Math.max(w, h));
                const outW = Math.round(w * scale);
                const outH = Math.round(h * scale);
                dimsEl.textContent = outW + ' × ' + outH + ' px';
            }
        });
    }

    function resolveOutputFormat(originalMime, originalName) {
        if (originalMime === 'image/png') {
            return { mime: 'image/png', ext: 'png' };
        }
        if (originalMime === 'image/webp') {
            return { mime: 'image/webp', ext: 'webp' };
        }
        const base = (originalName || 'product').replace(/\.[^/.]+$/, '');
        return { mime: 'image/jpeg', ext: 'jpg', base: base };
    }

    function buildCroppedFileName(originalName, ext) {
        const cleanBase = (originalName || 'product')
            .replace(/\.[^/.]+$/, '')
            .replace(/[^a-zA-Z0-9_-]/g, '_')
            .slice(0, 48) || 'product';
        return cleanBase + '_cropped.' + ext;
    }

    function handleApplyCrop(applyBtn) {
        if (!cropperInstance || !activeCtx || !pendingSource) return;

        const fmt = resolveOutputFormat(pendingSource.mimeType, pendingSource.fileName);
        const origHtml = applyBtn ? applyBtn.innerHTML : '';
        if (applyBtn) {
            applyBtn.disabled = true;
            applyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> جاري القص...';
        }

        const canvas = cropperInstance.getCroppedCanvas({
            maxWidth: MAX_EXPORT_SIZE,
            maxHeight: MAX_EXPORT_SIZE,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
            fillColor: fmt.mime === 'image/jpeg' ? '#ffffff' : undefined
        });

        if (!canvas) {
            if (applyBtn) {
                applyBtn.disabled = false;
                applyBtn.innerHTML = origHtml;
            }
            return;
        }

        const finalW = canvas.width;
        const finalH = canvas.height;
        const quality = fmt.mime === 'image/png' ? undefined : JPEG_QUALITY;

        canvas.toBlob(function (blob) {
            if (applyBtn) {
                applyBtn.disabled = false;
                applyBtn.innerHTML = origHtml;
            }
            if (!blob || !activeCtx) return;

            const fileName = buildCroppedFileName(pendingSource.fileName, fmt.ext);
            const croppedFile = new File([blob], fileName, {
                type: fmt.mime,
                lastModified: Date.now()
            });

            setInputFile(activeCtx.input, croppedFile);

            const previewDataUrl = canvas.toDataURL(fmt.mime, quality);
            if (activeCtx.previewEl) {
                activeCtx.previewEl.src = previewDataUrl;
            }

            activeCtx.lastConfirmedFile = croppedFile;
            activeCtx.lastConfirmedSrc = previewDataUrl;

            if (activeCtx.recropBtn) {
                activeCtx.recropBtn.classList.remove('d-none');
            }

            updateStatusBadge(
                activeCtx,
                '✓ تم القص — ' + finalW + '×' + finalH + ' px',
                'bg-success-subtle text-success border border-success-subtle'
            );

            pendingSource = null;
            const modal = getBootstrapModal();
            if (modal) modal.hide();
        }, fmt.mime, quality);
    }

    function handleUseOriginal() {
        if (!activeCtx || !pendingSource) return;

        if (pendingSource.file) {
            setInputFile(activeCtx.input, pendingSource.file);
            activeCtx.lastConfirmedFile = pendingSource.file;
        }
        if (activeCtx.previewEl && pendingSource.dataUrl) {
            activeCtx.previewEl.src = pendingSource.dataUrl;
            activeCtx.lastConfirmedSrc = pendingSource.dataUrl;
        }
        if (activeCtx.recropBtn) {
            activeCtx.recropBtn.classList.remove('d-none');
        }
        updateStatusBadge(
            activeCtx,
            'الصورة الأصلية بدون قص / Original',
            'bg-secondary-subtle text-secondary'
        );

        pendingSource = null;
        const modal = getBootstrapModal();
        if (modal) modal.hide();
    }

    function handleCancel() {
        if (activeCtx && pendingSource && pendingSource.isNewSelection) {
            // Revert back to the previously confirmed file and preview
            setInputFile(activeCtx.input, activeCtx.lastConfirmedFile || null);
            if (activeCtx.previewEl && activeCtx.lastConfirmedSrc) {
                activeCtx.previewEl.src = activeCtx.lastConfirmedSrc;
            }
        }
        pendingSource = null;
        const modal = getBootstrapModal();
        if (modal) modal.hide();
    }

    // Bind modal lifecycle and controls once
    if (modalEl) {
        modalEl.addEventListener('shown.bs.modal', initCropperInsideModal);
        modalEl.addEventListener('hidden.bs.modal', function () {
            if (pendingSource && activeCtx && pendingSource.isNewSelection) {
                setInputFile(activeCtx.input, activeCtx.lastConfirmedFile || null);
                if (activeCtx.previewEl && activeCtx.lastConfirmedSrc) {
                    activeCtx.previewEl.src = activeCtx.lastConfirmedSrc;
                }
            }
            pendingSource = null;
            destroyCropper();
        });

        modalEl.addEventListener('click', function (e) {
            const ratioBtn = e.target.closest('[data-nw-ratio]');
            if (ratioBtn && cropperInstance) {
                const ratioVal = ratioBtn.getAttribute('data-nw-ratio');
                currentRatio = ratioVal;
                cropperInstance.setAspectRatio(parseRatio(ratioVal));
                syncRatioButtons(ratioVal);
                return;
            }

            const toolBtn = e.target.closest('[data-nw-tool]');
            if (toolBtn && cropperInstance) {
                const tool = toolBtn.getAttribute('data-nw-tool');
                switch (tool) {
                    case 'zoom-in':
                        cropperInstance.zoom(0.15);
                        break;
                    case 'zoom-out':
                        cropperInstance.zoom(-0.15);
                        break;
                    case 'rotate-left':
                        cropperInstance.rotate(-90);
                        break;
                    case 'rotate-right':
                        cropperInstance.rotate(90);
                        break;
                    case 'flip-x':
                        scaleX = scaleX * -1;
                        cropperInstance.scaleX(scaleX);
                        break;
                    case 'reset':
                        scaleX = 1;
                        cropperInstance.reset();
                        break;
                }
                return;
            }

            const actionBtn = e.target.closest('[data-nw-crop-action]');
            if (actionBtn) {
                const action = actionBtn.getAttribute('data-nw-crop-action');
                if (action === 'apply') handleApplyCrop(actionBtn);
                else if (action === 'original') handleUseOriginal();
                else if (action === 'cancel') handleCancel();
            }
        });
    }

    // Attach to every marked file input
    inputs.forEach(function (input) {
        const previewSelector = input.getAttribute('data-crop-preview') || '#image-preview';
        const recropSelector = input.getAttribute('data-crop-trigger') || '#btn-recrop-image';
        const statusSelector = input.getAttribute('data-crop-status') || '#crop-status-badge';
        const defaultRatio = input.getAttribute('data-crop-aspect') || '1';

        const previewEl = document.querySelector(previewSelector);
        const recropBtn = document.querySelector(recropSelector);
        const statusEl = document.querySelector(statusSelector);

        const ctx = {
            input: input,
            previewEl: previewEl,
            recropBtn: recropBtn,
            statusEl: statusEl,
            defaultRatio: defaultRatio,
            originalFile: null,
            originalDataUrl: null,
            lastConfirmedFile: null,
            lastConfirmedSrc: previewEl ? previewEl.getAttribute('src') : null
        };
        contexts.set(input, ctx);

        input.addEventListener('change', function () {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];
            if (!file.type || !file.type.startsWith('image/')) return;

            readFileAsDataUrl(file).then(function (dataUrl) {
                ctx.originalFile = file;
                ctx.originalDataUrl = dataUrl;
                openCropperModal(ctx, {
                    dataUrl: dataUrl,
                    file: file,
                    fileName: file.name,
                    mimeType: file.type,
                    isNewSelection: true
                });
            }).catch(function () {
                // Keep native file input untouched on read error
            });
        });

        if (recropBtn) {
            recropBtn.addEventListener('click', function () {
                // Re-crop from the untouched original uploaded photo whenever available
                if (ctx.originalDataUrl) {
                    openCropperModal(ctx, {
                        dataUrl: ctx.originalDataUrl,
                        file: ctx.originalFile,
                        fileName: ctx.originalFile ? ctx.originalFile.name : 'product.jpg',
                        mimeType: ctx.originalFile ? ctx.originalFile.type : 'image/jpeg',
                        isNewSelection: false
                    });
                    return;
                }

                // On Edit Product page: fetch the existing saved thumbnail so admin can crop it too
                if (previewEl && previewEl.src && !previewEl.src.includes('placehold.co')) {
                    fetch(previewEl.src)
                        .then(function (res) {
                            if (!res.ok) throw new Error('Image fetch failed');
                            return res.blob();
                        })
                        .then(function (blob) {
                            const mime = blob.type && blob.type.startsWith('image/') ? blob.type : 'image/jpeg';
                            return readFileAsDataUrl(blob).then(function (dataUrl) {
                                const file = new File([blob], 'existing_product.jpg', { type: mime });
                                ctx.originalFile = file;
                                ctx.originalDataUrl = dataUrl;
                                openCropperModal(ctx, {
                                    dataUrl: dataUrl,
                                    file: file,
                                    fileName: 'existing_product.jpg',
                                    mimeType: mime,
                                    isNewSelection: false
                                });
                            });
                        })
                        .catch(function () {
                            updateStatusBadge(ctx, 'اختر صورة جديدة من جهازك للقص', 'bg-warning-subtle text-dark');
                        });
                }
            });
        }
    });
})();
