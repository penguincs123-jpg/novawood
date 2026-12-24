/**
 * Nova Wood — Global JavaScript
 * ─────────────────────────────────────────────────
 * Modules:
 *  1. Base URL helper
 *  2. CSRF setup
 *  3. Sticky Header
 *  4. Mobile Menu
 *  5. Cart — count, add, update, remove, clear
 *  6. Wishlist toggle
 *  7. Live Search
 *  8. Clickable Product Cards
 *  9. Smooth anchor scroll
 * 10. Toast Notifications
 * ─────────────────────────────────────────────────
 */

$(document).ready(function () {

    /* ══════════════════════════════════════════════
       1. BASE URL HELPER
       ══════════════════════════════════════════════ */
    function getUrl(path) {
        let basePath = '/';
        const parts  = window.location.pathname.split('/');
        const pubIdx = parts.indexOf('public');
        if (pubIdx !== -1) {
            basePath = parts.slice(0, pubIdx + 1).join('/') + '/';
        }
        return basePath + path.replace(/^\//, '');
    }

    /* ══════════════════════════════════════════════
       2. CSRF
       ══════════════════════════════════════════════ */
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } });

    /* ══════════════════════════════════════════════
       3. STICKY HEADER
       ══════════════════════════════════════════════ */
    const $header    = $('#nwHeader');
    const isHeroPage = $header.hasClass('nw-header--hero');

    function updateHeader() {
        if (!isHeroPage) return;
        $header.toggleClass('scrolled', $(window).scrollTop() > 60);
    }
    updateHeader();
    $(window).on('scroll', updateHeader);

    /* ══════════════════════════════════════════════
       4. MOBILE MENU
       ══════════════════════════════════════════════ */
    const $mobileToggle = $('#nwMobileToggle');
    const $mobileMenu   = $('#nwMobileMenu');
    const $mobileOverlay = $('#nwMobileOverlay');
    let mobileMenuReturnFocus = null;

    function openMobileMenu() {
        mobileMenuReturnFocus = document.activeElement;
        $mobileMenu.addClass('open').attr('aria-hidden', 'false');
        $mobileOverlay.addClass('open').attr('aria-hidden', 'false');
        $mobileToggle.attr({ 'aria-expanded': 'true', 'aria-label': 'Close menu' });
        $('body').addClass('nw-menu-open').css('overflow', 'hidden');
        $('#nwMobileClose').trigger('focus');
    }

    function closeMobileMenu() {
        $mobileMenu.removeClass('open').attr('aria-hidden', 'true');
        $mobileOverlay.removeClass('open').attr('aria-hidden', 'true');
        $mobileToggle.attr({ 'aria-expanded': 'false', 'aria-label': 'Open menu' });
        $('body').removeClass('nw-menu-open').css('overflow', '');
        if (mobileMenuReturnFocus && typeof mobileMenuReturnFocus.focus === 'function') {
            mobileMenuReturnFocus.focus();
        }
    }

    $mobileToggle.on('click', function () {
        $mobileMenu.hasClass('open') ? closeMobileMenu() : openMobileMenu();
    });
    $('#nwMobileClose').on('click', closeMobileMenu);
    $mobileOverlay.on('click', closeMobileMenu);
    $('#nwMobileMenu .nw-nav-link').on('click', function () { closeMobileMenu(); });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && $mobileMenu.hasClass('open')) closeMobileMenu();
    });

    /* ══════════════════════════════════════════════
       5. CART — COUNT, ADD, SYNC
       ══════════════════════════════════════════════ */

    /**
     * Update all cart count badges from the server.
     * Also caches to localStorage for instant rendering on next page load.
     */
    window.updateCartCount = function () {
        $.get(getUrl('cart/count'), function (res) {
            if (res && res.success) {
                const count = parseInt(res.data.count, 10) || 0;
                setCartBadge(count);
                localStorage.setItem('nw_cart_count', count);
            }
        }).fail(function () {
            // Fallback: use cached value
            const cached = parseInt(localStorage.getItem('nw_cart_count'), 10) || 0;
            setCartBadge(cached);
        });
    };

    /** Set the visual badge number on all cart icons with pop animation */
    function setCartBadge(count) {
        const $badge = $('.cart-count-badge');
        const currentCount = parseInt($badge.first().text(), 10) || 0;

        $badge.text(count > 0 ? count : '0');

        if (count > 0) {
            $badge.addClass('nw-badge--visible');
            if (count !== currentCount) {
                // Scale pop animation
                $badge.addClass('nw-badge--pop');
                setTimeout(function () {
                    $badge.removeClass('nw-badge--pop');
                }, 200);
            }
        } else {
            $badge.removeClass('nw-badge--visible');
        }
    }

    // On page load: show cached count instantly, then sync with server
    const cachedCount = parseInt(localStorage.getItem('nw_cart_count'), 10) || 0;
    setCartBadge(cachedCount);
    updateCartCount(); // refresh from server

    /**
     * Global handler for Add to Cart on product cards.
     * Prevents parent link navigation, does AJAX and updates count badge.
     */
    window.handleCardAddToCart = function (productId, element) {
        const $btn = $(element);
        if ($btn.prop('disabled') || $btn.hasClass('nw-atc--loading')) return;

        // Visual loading state
        $btn.addClass('nw-atc--loading').prop('disabled', true);

        $.ajax({
            url    : getUrl('cart/add'),
            method : 'POST',
            data   : { product_id: productId, quantity: 1 },
            success: function (res) {
                $btn.removeClass('nw-atc--loading').prop('disabled', false);

                if (res && res.success) {
                    $btn.addClass('nw-atc--success');
                    setTimeout(function () {
                        $btn.removeClass('nw-atc--success');
                    }, 1400);

                    // Update count badge & storage immediately using the returned value
                    const count = (res.data && res.data.cart_count !== undefined) ? parseInt(res.data.cart_count, 10) : null;
                    if (count !== null) {
                        setCartBadge(count);
                        localStorage.setItem('nw_cart_count', count);
                    } else {
                        updateCartCount();
                    }

                    const title = window.NW_LANG && window.NW_LANG.success ? window.NW_LANG.success : 'Success';
                    const message = window.NW_LANG && window.NW_LANG.added_to_cart ? window.NW_LANG.added_to_cart : 'Item added successfully.';
                    showToast(title, message, 'success');
                } else {
                    const title = window.NW_LANG && window.NW_LANG.error ? window.NW_LANG.error : 'Notice';
                    const message = (res && res.message) ? res.message : 'Could not add item.';
                    showToast(title, message, 'danger');
                }
            },
            error: function (xhr) {
                $btn.removeClass('nw-atc--loading').prop('disabled', false);
                if (xhr.status === 401) {
                    const title = window.NW_LANG && window.NW_LANG.login_required ? window.NW_LANG.login_required : 'Login Required';
                    const message = window.NW_LANG && window.NW_LANG.login_required ? window.NW_LANG.login_required : 'Please log in to add items to cart.';
                    showToast(title, message, 'warning');
                    setTimeout(function () { window.location.href = getUrl('login'); }, 1500);
                } else {
                    const title = window.NW_LANG && window.NW_LANG.error ? window.NW_LANG.error : 'Error';
                    const message = window.NW_LANG && window.NW_LANG.error ? window.NW_LANG.error : 'Could not add item. Please try again.';
                    showToast(title, message, 'danger');
                }
            }
        });
    };

    /**
     * Global handler for wishlist toggling on cards and product details.
     */
    window.handleWishlistToggle = function (productId, element) {
        const $btn = $(element);
        if ($btn.prop('disabled')) return;

        $btn.prop('disabled', true);

        $.ajax({
            url    : getUrl('wishlist/toggle'),
            method : 'POST',
            data   : { product_id: productId },
            success: function (res) {
                $btn.prop('disabled', false);
                if (res && res.success) {
                    showToast('Wishlist', res.message, 'success');
                    $btn.toggleClass('active');
                    $btn.find('i').toggleClass('far fas'); // heart outline <-> solid
                } else {
                    showToast('Notice', (res && res.message) ? res.message : 'Could not update wishlist.', 'warning');
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false);
                if (xhr.status === 401) {
                    window.location.href = getUrl('login');
                } else {
                    showToast('Error', 'Something went wrong.', 'danger');
                }
            }
        });
    };

    // Capture-phase event interceptor: guarantees inner actions do not trigger card link navigation
    document.addEventListener('click', function (e) {
        const atcBtn = e.target.closest('.btn-add-to-cart');
        if (atcBtn) {
            e.preventDefault();
            e.stopPropagation();
            const productId = atcBtn.getAttribute('data-id');
            if (productId) window.handleCardAddToCart(parseInt(productId, 10), atcBtn);
            return;
        }

        const wishlistBtn = e.target.closest('.btn-wishlist-toggle');
        if (wishlistBtn) {
            e.preventDefault();
            e.stopPropagation();
            const productId = wishlistBtn.getAttribute('data-id');
            if (productId) window.handleWishlistToggle(parseInt(productId, 10), wishlistBtn);
            return;
        }
    }, true); // true = capture phase (fires before card navigation can occur)

    /* ══════════════════════════════════════════════
       7. LIVE SEARCH
       ══════════════════════════════════════════════ */
    let searchTimer = null;

    function handleSearchInput($input) {
        $input.on('keyup', function () {
            clearTimeout(searchTimer);
            const query     = $(this).val().trim();
            const $dropdown = $(this).siblings('.list-group');

            if (query.length < 2) { $dropdown.hide(); return; }

            searchTimer = setTimeout(function () {
                $.get(getUrl('search/live'), { q: query }, function (res) {
                    if (res && res.success && res.data.length > 0) {
                        let html = '';
                        res.data.forEach(function (item) {
                            const thumb = item.thumbnail
                                ? getUrl(item.thumbnail.replace(/^\/?public\//, ''))
                                : 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=100';
                            const price = item.sale_price || item.price;
                            html += `
                                <a href="${getUrl('products/' + item.slug)}" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                                    <img src="${thumb}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:10px;" loading="lazy">
                                    <div>
                                        <div class="fw-medium small">${item.name}</div>
                                        <small class="text-muted">${price} EGP</small>
                                    </div>
                                </a>`;
                        });
                        $dropdown.html(html).show();
                    } else {
                        $dropdown.html('<div class="list-group-item text-muted small py-3">No products found</div>').show();
                    }
                });
            }, 280);
        });
    }

    handleSearchInput($('#search-input'));
    handleSearchInput($('#search-input-mobile'));

    $(document).on('click', function (e) {
        if (!$(e.target).closest('#search-wrapper').length) {
            $('#search-results-dropdown').hide();
        }
        if (!$(e.target).closest('#search-wrapper-mobile').length) {
            $('#search-results-dropdown-mobile').hide();
        }
    });

    /* ══════════════════════════════════════════════
       8. CLICKABLE PRODUCT CARDS
       Makes the entire .nw-clickable-card navigate to
       data-href when clicked (or Enter/Space pressed).
       Buttons/links inside the card stop propagation.
       ══════════════════════════════════════════════ */
    $(document).on('click', '.nw-clickable-card-wrapper .btn-add-to-cart, .nw-clickable-card-wrapper .btn-wishlist-toggle', function (e) {
        e.stopPropagation();
    });

    /* ══════════════════════════════════════════════
       9. SMOOTH ANCHOR SCROLL
       ══════════════════════════════════════════════ */
    $('a[href^="#"]').on('click', function (e) {
        const target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').animate({ scrollTop: target.offset().top - 80 }, 600, 'swing');
        }
    });

    /* ══════════════════════════════════════════════
       10. NEWSLETTER FORM
       ══════════════════════════════════════════════ */
    $('#newsletter-footer-form, #newsletter-home-form').on('submit', function (e) {
        e.preventDefault();
        const form  = $(this);
        const email = form.find('input[name="email"]').val();

        $.ajax({
            url    : getUrl('newsletter/subscribe'),
            method : 'POST',
            data   : { email: email, _csrf_token: csrfToken },
            success: function (res) {
                if (res && res.success) {
                    showToast('Success', res.message, 'success');
                    form.find('input[name="email"]').val('');
                } else {
                    showToast('Notice', (res && res.message) ? res.message : 'Could not subscribe.', 'warning');
                }
            },
            error: function () {
                showToast('Error', 'Failed to subscribe. Please try again.', 'danger');
            }
        });
    });

    /* ══════════════════════════════════════════════
       11. TOAST NOTIFICATIONS
       ══════════════════════════════════════════════ */
    window.showToast = function (title, message, type) {
        type = type || 'success';
        const id     = 'toast-' + Date.now();
        const colors = {
            success: { bg: '#4F6F52', icon: 'fa-check-circle' },
            danger : { bg: '#c0392b', icon: 'fa-exclamation-circle' },
            warning: { bg: '#C9A24D', icon: 'fa-info-circle' },
        };
        const c = colors[type] || colors.success;

        const html = `
            <div id="${id}" class="toast align-items-center border-0 shadow-lg" role="alert"
                 style="background:${c.bg};color:#fff;border-radius:14px;">
                <div class="d-flex">
                    <div class="toast-body py-3">
                        <i class="fas ${c.icon} me-2"></i>
                        <strong>${title}</strong> — ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>`;

        if (!$('.toast-container').length) {
            $('body').append('<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999;"></div>');
        }

        $('.toast-container').append(html);
        const el    = document.getElementById(id);
        const toast = new bootstrap.Toast(el, { delay: 4200 });
        toast.show();
        el.addEventListener('hidden.bs.toast', function () { el.remove(); });
    };

}); // end document.ready
