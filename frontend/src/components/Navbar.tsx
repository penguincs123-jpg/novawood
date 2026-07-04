'use client';

import React, { useState, useRef, useEffect } from 'react';
import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { useTranslation } from '@/lib/translations';
import { useCart } from '@/hooks/useCart';

// ── Icons (inline SVG to avoid icon lib dependency) ──────────────────────────
const IconMenu = () => (
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <line x1="3" y1="6"  x2="21" y2="6"/>
    <line x1="3" y1="12" x2="21" y2="12"/>
    <line x1="3" y1="18" x2="21" y2="18"/>
  </svg>
);

const IconX = () => (
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <line x1="18" y1="6"  x2="6"  y2="18"/>
    <line x1="6"  y1="6"  x2="18" y2="18"/>
  </svg>
);

const IconSearch = () => (
  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <circle cx="11" cy="11" r="8"/>
    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
  </svg>
);

const IconHeart = () => (
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
  </svg>
);

const IconBag = () => (
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
    <line x1="3" y1="6" x2="21" y2="6"/>
    <path d="M16 10a4 4 0 0 1-8 0"/>
  </svg>
);

const IconUser = () => (
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
    <circle cx="12" cy="7" r="4"/>
  </svg>
);

const IconGlobe = () => (
  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <circle cx="12" cy="12" r="10"/>
    <line x1="2" y1="12" x2="22" y2="12"/>
    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
  </svg>
);

const IconDesk = () => (
  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <rect x="4" y="6" width="16" height="12" rx="2"/>
    <path d="M4 10h16"/>
  </svg>
);

const IconChevron = () => (
  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round">
    <polyline points="6 9 12 15 18 9"/>
  </svg>
);

// ─────────────────────────────────────────────────────────────────────────────

interface SearchResult {
  id: number;
  name: string;
  slug: string;
  price: number;
  sale_price?: number;
  primary_image?: string;
  category_name?: string;
}

export default function Navbar() {
  const { t, locale, setLocale, isRtl } = useTranslation();
  const { itemCount } = useCart();
  const pathname = usePathname();
  const isHome = pathname === '/';

  const [scrolled, setScrolled] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [searchResults, setSearchResults] = useState<SearchResult[]>([]);
  const [searchOpen, setSearchOpen] = useState(false);
  const [catOpen, setCatOpen] = useState(false);
  const searchDebounce = useRef<NodeJS.Timeout | null>(null);

  // Scroll listener
  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 40);
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  // Lock body scroll when mobile menu open
  useEffect(() => {
    document.body.style.overflow = mobileOpen ? 'hidden' : '';
    return () => { document.body.style.overflow = ''; };
  }, [mobileOpen]);

  // Debounced live search
  const handleSearch = (val: string) => {
    setSearchQuery(val);
    if (searchDebounce.current) clearTimeout(searchDebounce.current);
    if (!val.trim()) { setSearchResults([]); setSearchOpen(false); return; }

    searchDebounce.current = setTimeout(async () => {
      try {
        const res = await fetch(
          `${process.env.NEXT_PUBLIC_API_URL}/products/search?q=${encodeURIComponent(val)}&limit=6`
        );
        const data = await res.json();
        setSearchResults(data.data || []);
        setSearchOpen(true);
      } catch { setSearchResults([]); }
    }, 300);
  };

  const headerClass = [
    'nw-header',
    isHome && !scrolled ? 'nw-header--hero' : 'nw-header--solid scrolled',
  ].join(' ');

  const navLinks = [
    { href: '/products',                     label: t('nav.products') },
    { href: '/about',                        label: t('nav.about') },
    { href: '/#projects',                    label: t('nav.projects') },
    { href: '/contact',                      label: t('nav.contact') },
  ];

  const catGroups = {
    office: [
      { href: '/category/office-furniture', label: t('categories.office_furniture'), icon: '🪑' },
      { href: '/category/office-desks',     label: t('categories.executive_desks'),  icon: '🖥️' },
      { href: '/category/office-chairs',    label: t('categories.office_chairs'),    icon: '💺' },
    ],
    home: [
      { href: '/category/living-room',  label: t('categories.tv_units'),           icon: '📺' },
      { href: '/category/bedroom',      label: t('categories.wardrobes_bedrooms'), icon: '🛏️' },
      { href: '/category/kitchen',      label: t('categories.dining_kitchen'),     icon: '🍽️' },
      { href: '/category/wood-materials',  label: t('categories.storage'),         icon: '📦' },
      { href: '/category/custom-designs',  label: t('categories.accessories'),     icon: '✨' },
    ],
  };

  return (
    <>
      <header className={headerClass} id="nwHeader" role="banner">
        <div className="nw-header-inner">

          {/* Logo */}
          <Link href="/" className="nw-logo" aria-label="Nova Wood Home">
            <span className="nw-logo-text">NOVA WOOD</span>
          </Link>

          {/* Desktop Nav */}
          <nav className="nw-nav-desktop hidden xl:flex mx-auto" aria-label="Main navigation">
            <ul className="nw-nav">

              {/* Office Furniture (highlighted) */}
              <li>
                <Link
                  href="/category/office-furniture"
                  className="nw-nav-link nw-nav-office-link"
                >
                  <IconDesk />
                  {t('nav.office_furniture')}
                </Link>
              </li>

              {/* Categories dropdown */}
              <li className="relative nw-nav-has-dropdown" onMouseLeave={() => setCatOpen(false)}>
                <button
                  className="nw-nav-link gap-1"
                  onMouseEnter={() => setCatOpen(true)}
                  onClick={() => setCatOpen(v => !v)}
                  aria-expanded={catOpen}
                >
                  {t('nav.categories')}
                  <span className={`transition-transform duration-200 ${catOpen ? 'rotate-180' : ''}`}>
                    <IconChevron />
                  </span>
                </button>

                {catOpen && (
                  <div className="nw-dropdown" style={{ opacity: 1, pointerEvents: 'auto', transform: 'translateX(-50%) translateY(0)' }}>
                    <div className="nw-dropdown-label wood">{t('categories.office')}</div>
                    {catGroups.office.map(l => (
                      <Link key={l.href} href={l.href} className="nw-dropdown-item" onClick={() => setCatOpen(false)}>
                        <span>{l.icon}</span> {l.label}
                      </Link>
                    ))}
                    <div className="nw-dropdown-divider" />
                    <div className="nw-dropdown-label">{t('categories.home')}</div>
                    {catGroups.home.map(l => (
                      <Link key={l.href} href={l.href} className="nw-dropdown-item" onClick={() => setCatOpen(false)}>
                        <span>{l.icon}</span> {l.label}
                      </Link>
                    ))}
                  </div>
                )}
              </li>

              {/* Static links */}
              {navLinks.map(l => (
                <li key={l.href}>
                  <Link
                    href={l.href}
                    className={`nw-nav-link ${pathname === l.href ? 'active' : ''}`}
                  >
                    {l.label}
                  </Link>
                </li>
              ))}
            </ul>
          </nav>

          {/* Desktop Search */}
          <div className="nw-search nw-search-desktop hidden xl:flex relative">
            <span className="nw-search-icon"><IconSearch /></span>
            <input
              id="search-input"
              type="search"
              className="nw-search-input"
              placeholder={t('nav.search_placeholder')}
              value={searchQuery}
              onChange={e => handleSearch(e.target.value)}
              onFocus={() => searchResults.length > 0 && setSearchOpen(true)}
              onBlur={() => setTimeout(() => setSearchOpen(false), 200)}
              autoComplete="off"
              aria-label="Search products"
            />
            {searchOpen && searchResults.length > 0 && (
              <div className="nw-search-dropdown">
                {searchResults.map(r => (
                  <Link
                    key={r.id}
                    href={`/products/${r.slug}`}
                    className="flex items-center gap-3 p-3 hover:bg-[var(--nw-cream)] transition-colors border-b border-gray-50 last:border-0"
                    onClick={() => { setSearchOpen(false); setSearchQuery(''); }}
                  >
                    {r.primary_image ? (
                      <img src={`${process.env.NEXT_PUBLIC_API_URL}/uploads/${r.primary_image}`}
                        alt={r.name} className="w-10 h-10 rounded-md object-cover bg-gray-100" />
                    ) : (
                      <div className="w-10 h-10 rounded-md bg-gray-100 flex items-center justify-center text-gray-400 text-xs">🪑</div>
                    )}
                    <div>
                      <div className="text-sm font-semibold text-gray-800">{r.name}</div>
                      <div className="text-xs text-[var(--nw-wood)] font-bold">
                        {r.sale_price ? `${r.sale_price} EGP` : `${r.price} EGP`}
                      </div>
                    </div>
                  </Link>
                ))}
              </div>
            )}
          </div>

          {/* Right icons */}
          <div className="flex items-center gap-2 ms-auto xl:ms-0">

            {/* Language pill */}
            <button
              className="nw-lang-pill"
              onClick={() => setLocale(locale === 'ar' ? 'en' : 'ar')}
              title={locale === 'ar' ? 'Switch to English' : 'تغيير للعربية'}
              aria-label="Switch language"
            >
              <IconGlobe />
              <span>{locale === 'ar' ? 'EN' : 'العربية'}</span>
            </button>

            {/* Wishlist */}
            <Link href="/wishlist" className="nw-icon-btn hidden md:flex" title={t('nav.wishlist')} aria-label="Wishlist">
              <IconHeart />
            </Link>

            {/* Cart */}
            <Link href="/cart" className="nw-icon-btn" title={t('nav.cart')} aria-label="Shopping cart">
              <IconBag />
              {itemCount > 0 && <span className="nw-badge">{itemCount > 99 ? '99+' : itemCount}</span>}
            </Link>

            {/* Account */}
            <Link href="/account" className="nw-icon-btn hidden md:flex" title={t('nav.dashboard')} aria-label="Account">
              <IconUser />
            </Link>

            {/* Shop CTA — desktop only */}
            <Link href="/products" className="btn-nw-cta hidden lg:inline-flex ms-1">
              {t('nav.shop_now')}
            </Link>

            {/* Mobile hamburger */}
            <button
              className="nw-mobile-toggle xl:hidden"
              onClick={() => setMobileOpen(true)}
              aria-label="Open menu"
            >
              <IconMenu />
            </button>
          </div>
        </div>
      </header>

      {/* ── Mobile Menu ── */}
      <div
        className={`nw-mobile-backdrop ${mobileOpen ? 'open' : ''}`}
        onClick={() => setMobileOpen(false)}
        aria-hidden="true"
      />
      <div className={`nw-mobile-menu ${mobileOpen ? 'open' : ''}`} aria-hidden={!mobileOpen}>
        {/* Header row */}
        <div className="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
          <span className="font-bold text-[var(--nw-dark)] tracking-wide">
            {t('nav.menu')}
          </span>
          <button
            className="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center"
            onClick={() => setMobileOpen(false)}
            aria-label="Close menu"
          >
            <IconX />
          </button>
        </div>

        {/* Mobile search */}
        <div className="relative mb-4">
          <span className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
            <IconSearch />
          </span>
          <input
            type="search"
            className="nw-input ps-9"
            placeholder={t('nav.search_placeholder')}
            id="search-input-mobile"
          />
        </div>

        {/* Mobile nav links */}
        <nav className="flex flex-col flex-1 gap-0.5" aria-label="Mobile navigation">
          {[
            { href: '/',                              label: t('nav.home'),               emoji: '🏠' },
            { href: '/category/office-furniture',     label: t('nav.office_furniture'),   emoji: '💼' },
            { href: '/products',                      label: t('nav.products'),            emoji: '🪑' },
            { href: '/category/bedroom',              label: t('categories.wardrobes_bedrooms'), emoji: '🛏️' },
            { href: '/category/living-room',          label: t('categories.tv_units'),    emoji: '📺' },
            { href: '/category/kitchen',              label: t('categories.dining_kitchen'), emoji: '🍽️' },
            { href: '/#projects',                     label: t('nav.projects'),            emoji: '🖼️' },
            { href: '/about',                         label: t('nav.about'),               emoji: 'ℹ️' },
            { href: '/contact',                       label: t('nav.contact'),             emoji: '✉️' },
            { href: '/wishlist',                      label: t('nav.wishlist'),            emoji: '❤️' },
            { href: '/cart',                          label: t('nav.cart'),                emoji: '🛒' },
            { href: '/account',                       label: t('nav.dashboard'),           emoji: '👤' },
          ].map(l => (
            <Link
              key={l.href}
              href={l.href}
              className="nw-mobile-nav-link"
              onClick={() => setMobileOpen(false)}
            >
              <span style={{ fontSize: '1.1rem', width: 24, textAlign: 'center' }}>{l.emoji}</span>
              {l.label}
            </Link>
          ))}
        </nav>

        {/* Language + CTA */}
        <div className="mt-4 pt-4 border-t border-gray-100 flex flex-col gap-3">
          <button
            className="nw-lang-pill justify-center w-full"
            onClick={() => { setLocale(locale === 'ar' ? 'en' : 'ar'); setMobileOpen(false); }}
          >
            <IconGlobe />
            <span>{locale === 'ar' ? 'Switch to English' : 'تغيير إلى العربية'}</span>
          </button>
          <Link
            href="/products"
            className="btn-primary-nw justify-center"
            onClick={() => setMobileOpen(false)}
          >
            {t('nav.shop_now')}
          </Link>
        </div>
      </div>
    </>
  );
}
