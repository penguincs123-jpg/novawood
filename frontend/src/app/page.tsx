'use client';

import React, { useEffect, useState, useRef } from 'react';
import Link from 'next/link';
import { useTranslation } from '@/lib/translations';
import { useCart } from '@/hooks/useCart';
import ProductCard from '@/components/ProductCard';

// ── Types ────────────────────────────────────────────────────────────────────
interface Product {
  id: number; name: string; slug: string;
  price: number; sale_price?: number;
  primary_image?: string; category_name?: string;
  is_featured?: boolean; is_new?: boolean;
  avg_rating?: number; stock_quantity?: number;
}

interface Slider  { id: number; title?: string; subtitle?: string; image: string; cta_url?: string; cta_text?: string; }
interface Category { id: number; name: string; slug: string; image?: string; product_count?: number; }

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

// ── Helpers ──────────────────────────────────────────────────────────────────
async function fetcher<T>(url: string): Promise<T | null> {
  try {
    const r = await fetch(url, { cache: 'no-store' });
    const j = await r.json();
    return j.data ?? j ?? null;
  } catch { return null; }
}

// ── Hero Slider ──────────────────────────────────────────────────────────────
const heroSlides = [
  {
    title: 'Transform Your\nWorkspace',
    subtitle: 'Premium Egyptian furniture handcrafted from the finest natural wood — built to last a lifetime.',
    gradient: 'from-[#12121f] via-[#1a1a2e] to-[#16213e]',
    accent: 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1400&auto=format&fit=crop',
  },
  {
    title: 'Craft Your\nDream Home',
    subtitle: 'Wardrobes, TV units, dining sets — every piece designed with purpose and built with passion.',
    gradient: 'from-[#0f1a0f] via-[#1a2e1a] to-[#12121f]',
    accent: 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=1400&auto=format&fit=crop',
  },
  {
    title: 'Bespoke\nDesigns',
    subtitle: 'Tell us your vision. We measure, design, and manufacture custom furniture that fits perfectly.',
    gradient: 'from-[#1a1206] via-[#2e1f06] to-[#12121f]',
    accent: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=1400&auto=format&fit=crop',
  },
];

function HeroSection() {
  const { t } = useTranslation();
  const [current, setCurrent] = useState(0);
  const timer = useRef<NodeJS.Timeout | null>(null);

  const go = (n: number) => setCurrent((n + heroSlides.length) % heroSlides.length);

  useEffect(() => {
    timer.current = setInterval(() => go(current + 1), 5500);
    return () => { if (timer.current) clearInterval(timer.current); };
  }, [current]);

  const slide = heroSlides[current];

  return (
    <section className="nw-hero" style={{ minHeight: '100vh' }}>
      {/* BG image */}
      <div
        className="absolute inset-0 transition-opacity duration-1000"
        style={{
          backgroundImage: `url(${slide.accent})`,
          backgroundSize: 'cover',
          backgroundPosition: 'center',
          opacity: 0.15,
        }}
      />
      <div className="nw-hero-bg" />

      {/* Content */}
      <div className="max-w-[1280px] mx-auto px-6 w-full relative z-10">
        <div className="grid lg:grid-cols-2 gap-12 items-center">
          <div>
            <div className="nw-hero-badge animate-fade-up">
              <span>✦</span> {t('footer.craftsmanship')}
            </div>

            <h1 className="nw-hero-title animate-fade-up animate-delay-100">
              {slide.title.split('\n').map((line, i) => (
                <React.Fragment key={i}>
                  {i === 0 ? line : <><br /><span>{line}</span></>}
                </React.Fragment>
              ))}
            </h1>

            <p className="nw-hero-subtitle animate-fade-up animate-delay-200">
              {slide.subtitle}
            </p>

            <div className="flex flex-wrap gap-3 animate-fade-up animate-delay-300">
              <Link href="/products" className="btn-primary-nw text-base px-8 py-3.5">
                {t('home.hero_cta')} →
              </Link>
              <Link href="/#projects" className="btn-secondary-nw text-base px-8 py-3.5">
                {t('home.hero_cta2')}
              </Link>
            </div>

            {/* Stats */}
            <div className="flex gap-8 mt-12 animate-fade-up animate-delay-400">
              {[
                { value: '500+', label: 'Products' },
                { value: '1000+', label: 'Happy Clients' },
                { value: '10+', label: 'Years Experience' },
              ].map(s => (
                <div key={s.label}>
                  <div className="text-2xl font-extrabold text-white">{s.value}</div>
                  <div className="text-xs text-white/50 mt-0.5">{s.label}</div>
                </div>
              ))}
            </div>
          </div>

          {/* Hero image */}
          <div className="hidden lg:flex justify-end animate-fade-in animate-delay-200">
            <div className="relative">
              <div className="w-[480px] h-[560px] rounded-3xl overflow-hidden shadow-2xl">
                <img
                  src={slide.accent}
                  alt="Nova Wood Furniture"
                  className="w-full h-full object-cover"
                />
              </div>
              {/* Floating card */}
              <div className="absolute -bottom-6 -left-8 bg-white rounded-2xl p-4 shadow-2xl max-w-[200px]">
                <div className="text-xs text-gray-500 mb-1 font-medium">Most Popular</div>
                <div className="font-bold text-gray-900 text-sm">Executive Office Desk</div>
                <div className="text-[var(--nw-wood)] font-bold mt-1">12,500 EGP</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Slide dots */}
      <div className="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-2 z-10">
        {heroSlides.map((_, i) => (
          <button
            key={i}
            onClick={() => go(i)}
            className={`transition-all duration-300 rounded-full ${i === current ? 'w-8 h-2 bg-[var(--nw-wood)]' : 'w-2 h-2 bg-white/30'}`}
            aria-label={`Slide ${i + 1}`}
          />
        ))}
      </div>
    </section>
  );
}

// ── Category Grid ─────────────────────────────────────────────────────────────
const fallbackCats = [
  { id: 1, name: 'Office Furniture', slug: 'office-furniture', product_count: 0,
    image: 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600&auto=format&fit=crop' },
  { id: 2, name: 'Wardrobes & Bedrooms', slug: 'bedroom', product_count: 0,
    image: 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=600&auto=format&fit=crop' },
  { id: 3, name: 'TV Units', slug: 'living-room', product_count: 0,
    image: 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=600&auto=format&fit=crop' },
  { id: 4, name: 'Dining & Kitchen', slug: 'kitchen', product_count: 0,
    image: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=600&auto=format&fit=crop' },
  { id: 5, name: 'Storage', slug: 'wood-materials', product_count: 0,
    image: 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=600&auto=format&fit=crop' },
  { id: 6, name: 'Custom Designs', slug: 'custom-designs', product_count: 0,
    image: 'https://images.unsplash.com/photo-1513694203232-719a280e022f?q=80&w=600&auto=format&fit=crop' },
];

function CategoryGrid({ cats }: { cats: Category[] }) {
  const { t } = useTranslation();
  const display = cats.length > 0 ? cats : fallbackCats;

  return (
    <section className="py-24 bg-[var(--nw-cream)]">
      <div className="max-w-[1280px] mx-auto px-6">
        <div className="text-center mb-14">
          <div className="nw-section-badge justify-center">✦ {t('nav.categories')}</div>
          <h2 className="nw-section-title">{t('home.explore_all')}</h2>
          <p className="nw-section-subtitle mx-auto mt-3">{t('home.featured_subtitle')}</p>
        </div>

        <div className="grid grid-cols-2 md:grid-cols-3 gap-4 lg:gap-6">
          {display.map((cat, i) => (
            <Link
              key={cat.id}
              href={`/category/${cat.slug}`}
              className={`group relative overflow-hidden rounded-2xl aspect-[4/3] hover-lift
                ${i === 0 ? 'md:col-span-2 md:row-span-2 aspect-square md:aspect-auto' : ''}`}
            >
              <img
                src={cat.image ?? 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600'}
                alt={cat.name}
                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" />
              <div className="absolute bottom-0 left-0 right-0 p-5">
                <h3 className="text-white font-bold text-lg leading-tight">{cat.name}</h3>
                {cat.product_count !== undefined && cat.product_count > 0 && (
                  <p className="text-white/60 text-sm mt-0.5">{cat.product_count} {t('product.reviews')}</p>
                )}
                <span className="inline-flex items-center gap-1.5 mt-2 text-[var(--nw-wood-light)] text-sm font-semibold
                  opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                  {t('home.explore_all')} →
                </span>
              </div>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}

// ── Features Bar ─────────────────────────────────────────────────────────────
function FeaturesBar() {
  const { t } = useTranslation();
  const features = [
    { icon: '🏆', title: t('home.feature_quality'),  desc: t('home.feature_quality_desc') },
    { icon: '✏️', title: t('home.feature_custom'),   desc: t('home.feature_custom_desc') },
    { icon: '🚚', title: t('home.feature_delivery'), desc: t('home.feature_delivery_desc') },
    { icon: '💬', title: 'Expert Support',           desc: 'WhatsApp consultations 7 days a week' },
  ];

  return (
    <section className="py-16 bg-[var(--nw-dark)]">
      <div className="max-w-[1280px] mx-auto px-6">
        <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
          {features.map(f => (
            <div key={f.title} className="text-center">
              <div className="text-3xl mb-3">{f.icon}</div>
              <h4 className="text-white font-bold text-sm mb-1">{f.title}</h4>
              <p className="text-white/50 text-xs leading-relaxed">{f.desc}</p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}

// ── Products Grid Section ─────────────────────────────────────────────────────
function ProductsSection({ title, subtitle, products, loading }: {
  title: string; subtitle?: string;
  products: Product[]; loading: boolean;
}) {
  return (
    <section className="py-24">
      <div className="max-w-[1280px] mx-auto px-6">
        <div className="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
          <div>
            <div className="nw-section-badge">✦ Featured</div>
            <h2 className="nw-section-title">{title}</h2>
            {subtitle && <p className="nw-section-subtitle mt-2">{subtitle}</p>}
          </div>
          <Link href="/products" className="btn-outline-nw flex-shrink-0">
            View All →
          </Link>
        </div>

        {loading ? (
          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            {Array.from({ length: 8 }).map((_, i) => (
              <div key={i} className="nw-product-card">
                <div className="nw-skeleton aspect-[4/3]" />
                <div className="p-4 space-y-2">
                  <div className="nw-skeleton h-3 w-16 rounded" />
                  <div className="nw-skeleton h-4 w-full rounded" />
                  <div className="nw-skeleton h-4 w-3/4 rounded" />
                  <div className="nw-skeleton h-5 w-24 rounded mt-4" />
                </div>
              </div>
            ))}
          </div>
        ) : (
          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            {products.map(p => (
              <ProductCard key={p.id} product={p} />
            ))}
          </div>
        )}
      </div>
    </section>
  );
}

// ── Office Showcase ───────────────────────────────────────────────────────────
function OfficeShowcase({ products }: { products: Product[] }) {
  const { t } = useTranslation();

  return (
    <section className="py-24 bg-[var(--nw-dark)] relative overflow-hidden">
      <div
        className="absolute inset-0 opacity-5"
        style={{
          backgroundImage: `url(https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1600)`,
          backgroundSize: 'cover', backgroundPosition: 'center',
        }}
      />
      <div className="max-w-[1280px] mx-auto px-6 relative z-10">
        <div className="grid lg:grid-cols-2 gap-16 items-center mb-14">
          <div>
            <div className="nw-section-badge" style={{ color: 'var(--nw-wood-light)' }}>
              ✦ {t('categories.office')}
            </div>
            <h2 className="nw-section-title text-white mt-2">{t('home.office_showcase')}</h2>
            <p className="nw-section-subtitle mt-4" style={{ color: 'rgba(255,255,255,0.6)' }}>
              {t('home.office_desc')}
            </p>
          </div>
          <div className="flex justify-end">
            <Link href="/category/office-furniture" className="btn-nw-cta text-base px-8 py-3.5">
              {t('home.shop_now')} →
            </Link>
          </div>
        </div>

        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
          {(products.length > 0 ? products : Array.from({ length: 4 })).slice(0, 4).map((p: any, i) => (
            <ProductCard key={p?.id ?? i} product={p} dark />
          ))}
        </div>
      </div>
    </section>
  );
}

// ── Projects Gallery ──────────────────────────────────────────────────────────
const projectImages = [
  'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=800&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=800&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=800&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=800&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1513694203232-719a280e022f?q=80&w=800&auto=format&fit=crop',
];

function ProjectsGallery() {
  const { t } = useTranslation();
  return (
    <section id="projects" className="py-24 bg-[var(--nw-cream)]">
      <div className="max-w-[1280px] mx-auto px-6">
        <div className="text-center mb-14">
          <div className="nw-section-badge justify-center">✦ Portfolio</div>
          <h2 className="nw-section-title">{t('home.our_projects')}</h2>
        </div>
        <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
          {projectImages.map((img, i) => (
            <div key={i} className={`group relative overflow-hidden rounded-2xl hover-lift
              ${i === 0 ? 'md:row-span-2' : ''}`}
              style={{ aspectRatio: i === 0 ? '4/5' : '4/3' }}>
              <img src={img} alt={`Project ${i + 1}`}
                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
              <div className="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-center justify-center">
                <span className="text-white font-bold text-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                  View Project
                </span>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}

// ── Why Nova Wood ─────────────────────────────────────────────────────────────
function WhyNovaWood() {
  const { t } = useTranslation();
  return (
    <section className="py-24">
      <div className="max-w-[1280px] mx-auto px-6">
        <div className="text-center mb-16">
          <div className="nw-section-badge justify-center">✦ Why Us</div>
          <h2 className="nw-section-title">{t('home.why_nova')}</h2>
        </div>
        <div className="grid md:grid-cols-3 gap-8">
          {[
            { icon: '🌳', title: t('home.feature_quality'),  desc: t('home.feature_quality_desc'), color: '#dcfce7' },
            { icon: '📐', title: t('home.feature_custom'),   desc: t('home.feature_custom_desc'),  color: '#fef3c7' },
            { icon: '🚚', title: t('home.feature_delivery'), desc: t('home.feature_delivery_desc'),color: '#dbeafe' },
          ].map(f => (
            <div key={f.title} className="p-8 rounded-2xl border border-gray-100 hover-lift text-center">
              <div className="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-5"
                style={{ background: f.color }}>
                {f.icon}
              </div>
              <h3 className="font-bold text-xl text-[var(--nw-dark)] mb-3">{f.title}</h3>
              <p className="text-gray-500 leading-relaxed">{f.desc}</p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}

// ── Main Home Page ────────────────────────────────────────────────────────────
export default function HomePage() {
  const { t } = useTranslation();
  const [featured, setFeatured] = useState<Product[]>([]);
  const [office,   setOffice]   = useState<Product[]>([]);
  const [cats,     setCats]     = useState<Category[]>([]);
  const [loading,  setLoading]  = useState(true);

  useEffect(() => {
    const load = async () => {
      const [fp, op, cp] = await Promise.all([
        fetcher<{ data: Product[] }>(`${API}/products?featured=1&limit=8`),
        fetcher<{ data: Product[] }>(`${API}/products?category=office-furniture&limit=4`),
        fetcher<{ data: Category[] }>(`${API}/categories?featured=1&limit=6`),
      ]);

      setFeatured((fp as any)?.data ?? (fp as any) ?? []);
      setOffice((op as any)?.data   ?? (op as any) ?? []);
      setCats((cp as any)?.data     ?? (cp as any) ?? []);
      setLoading(false);
    };
    load();
  }, []);

  return (
    <>
      <HeroSection />
      <FeaturesBar />
      <CategoryGrid cats={cats} />
      <ProductsSection
        title={t('home.featured_products')}
        subtitle={t('home.featured_subtitle')}
        products={featured}
        loading={loading}
      />
      <OfficeShowcase products={office} />
      <ProjectsGallery />
      <WhyNovaWood />
    </>
  );
}
