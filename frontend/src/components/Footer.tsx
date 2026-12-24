'use client';

import React, { useState } from 'react';
import Link from 'next/link';
import { useTranslation } from '@/lib/translations';

const IconFb = () => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
  </svg>
);

const IconIg = () => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
  </svg>
);

const IconPi = () => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
    <path d="M9.04 21.54c.96.29 1.93.46 2.96.46a10 10 0 0 0 10-10A10 10 0 0 0 12 2 10 10 0 0 0 2 12c0 4.25 2.67 7.9 6.44 9.34-.09-.78-.18-2.07.04-2.96l1.15-4.94s-.29-.58-.29-1.45c0-1.36.79-2.37 1.77-2.37.84 0 1.24.63 1.24 1.38 0 .84-.53 2.1-.81 3.27-.23.98.48 1.77 1.44 1.77 1.73 0 2.89-2.22 2.89-4.86 0-2.01-1.36-3.51-3.82-3.51a4.17 4.17 0 0 0-4.33 4.19c0 .76.22 1.29.56 1.71.16.19.18.26.12.49l-.18.73c-.06.24-.24.32-.44.23-1.25-.51-1.83-1.88-1.83-3.41 0-2.54 2.15-5.6 6.43-5.6 3.44 0 5.73 2.47 5.73 5.13 0 3.51-1.96 6.15-4.82 6.15-.96 0-1.87-.52-2.18-1.11l-.62 2.38c-.22.85-.82 1.91-1.22 2.56z"/>
  </svg>
);

const IconMail  = () => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
    <polyline points="22,6 12,13 2,6"/>
  </svg>
);

const IconWa = () => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
  </svg>
);

export default function Footer() {
  const { t, isRtl } = useTranslation();
  const [email, setEmail] = useState('');
  const [subStatus, setSubStatus] = useState<'idle' | 'loading' | 'done' | 'error'>('idle');
  const year = new Date().getFullYear();

  const handleNewsletter = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!email) return;
    setSubStatus('loading');
    try {
      const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/newsletter/subscribe`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email }),
      });
      const data = await res.json();
      if (data.success) { setSubStatus('done'); setEmail(''); }
      else setSubStatus('error');
    } catch { setSubStatus('error'); }
    setTimeout(() => setSubStatus('idle'), 4000);
  };

  return (
    <footer className="nw-footer mt-0">
      <div className="max-w-[1280px] mx-auto px-6">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-14 pb-12">

          {/* Brand Column */}
          <div className="lg:col-span-1">
            <div className="mb-4">
              <span className="text-2xl font-extrabold text-white tracking-widest">NOVA WOOD</span>
            </div>
            <p className="text-sm leading-7 mb-6 text-white/60">
              {t('footer.tagline')}
            </p>

            {/* Social links */}
            <div className="flex gap-2">
              <a href="https://www.facebook.com/profile.php?id=61590947944087"
                className="nw-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                <IconFb />
              </a>
              <a href="https://instagram.com/novawood"
                className="nw-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                <IconIg />
              </a>
              <a href="https://pinterest.com"
                className="nw-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Pinterest">
                <IconPi />
              </a>
            </div>
          </div>

          {/* Quick Links */}
          <div>
            <h6 className="nw-footer-heading">{t('footer.quick_links')}</h6>
            <ul className="nw-footer-links">
              <li><Link href="/products">{t('footer.shop_all')}</Link></li>
              <li><Link href="/about">{t('footer.about_us')}</Link></li>
              <li><Link href="/#projects">{t('footer.projects')}</Link></li>
              <li><Link href="/contact">{t('footer.contact')}</Link></li>
              <li><Link href="/terms">{t('footer.terms')}</Link></li>
            </ul>
          </div>

          {/* Categories */}
          <div>
            <h6 className="nw-footer-heading">{t('footer.categories')}</h6>
            <ul className="nw-footer-links">
              <li><Link href="/category/office-furniture">{t('footer.office_desks')}</Link></li>
              <li><Link href="/category/living-room">{t('footer.tv_units')}</Link></li>
              <li><Link href="/category/bedroom">{t('footer.wardrobes')}</Link></li>
              <li><Link href="/category/kitchen">{t('footer.dining')}</Link></li>
              <li><Link href="/category/custom-designs">{t('footer.custom_furniture')}</Link></li>
            </ul>
          </div>

          {/* Support + Newsletter */}
          <div>
            <h6 className="nw-footer-heading">{t('footer.support')}</h6>
            <ul className="nw-footer-links mb-6">
              <li><Link href="/refund-policy">{t('footer.returns_refunds')}</Link></li>
              <li><Link href="/privacy">{t('footer.privacy_policy')}</Link></li>
              <li><Link href="/contact">{t('footer.help_center')}</Link></li>
            </ul>

            <div className="flex flex-col gap-2 text-white/50 text-sm">
              <a href="mailto:noreply@novawood.com" className="flex items-center gap-2 hover:text-[var(--nw-wood-light)] transition-colors">
                <IconMail /> <span>noreply@novawood.com</span>
              </a>
              <a href="https://wa.me/201044195968" target="_blank" rel="noopener noreferrer"
                className="flex items-center gap-2 hover:text-[var(--nw-wood-light)] transition-colors">
                <IconWa /> <span>+20 104 419 5968</span>
              </a>
            </div>
          </div>
        </div>

        {/* Newsletter bar */}
        <div className="py-8 border-t border-white/[0.06] border-b border-white/[0.06]">
          <div className="flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
              <h5 className="text-white font-bold text-lg mb-1">{t('home.newsletter_title')}</h5>
              <p className="text-white/50 text-sm">{t('home.newsletter_desc')}</p>
            </div>
            <form onSubmit={handleNewsletter} className="flex gap-2 w-full md:w-auto">
              <input
                type="email"
                value={email}
                onChange={e => setEmail(e.target.value)}
                placeholder={t('home.newsletter_placeholder')}
                required
                className="nw-input bg-white/10 border-white/15 text-white placeholder-white/40 min-w-[220px]"
                id="footer-newsletter-email"
              />
              <button
                type="submit"
                disabled={subStatus === 'loading'}
                className="btn-nw-cta flex-shrink-0"
              >
                {subStatus === 'loading' ? '...' :
                 subStatus === 'done'    ? '✓' :
                 t('home.subscribe')}
              </button>
            </form>
          </div>
        </div>

        {/* Bottom bar */}
        <div className="nw-footer-bottom">
          <p>© {year} Nova Wood. {t('footer.craftsmanship')}. {t('footer.rights')}.</p>
          <div className="flex items-center gap-4">
            {['Visa', 'Vodafone Cash', 'InstaPay'].map(m => (
              <span key={m} className="flex items-center gap-1.5 text-white/30 text-xs">
                💳 {m}
              </span>
            ))}
          </div>
        </div>
      </div>

      {/* WhatsApp float */}
      <a
        href={`https://wa.me/201044195968?text=${encodeURIComponent('Hello Nova Wood, I would like to inquire about products')}`}
        className="nw-whatsapp-float"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat on WhatsApp"
      >
        <IconWa />
      </a>
    </footer>
  );
}
