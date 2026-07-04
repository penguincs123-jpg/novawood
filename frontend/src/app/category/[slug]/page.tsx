'use client';

import React, { useEffect, useState, useCallback } from 'react';
import { useParams } from 'next/navigation';
import Link from 'next/link';
import { useTranslation } from '@/lib/translations';
import ProductCard from '@/components/ProductCard';

interface Product {
  id: number; name: string; slug: string;
  price: number; sale_price?: number;
  primary_image?: string; category_name?: string;
  is_new?: boolean; avg_rating?: number; stock_quantity?: number;
}

interface Category {
  id: number; name: string; slug: string;
  description?: string; image?: string;
  children?: Category[];
}

interface Meta { total: number; page: number; limit: number; totalPages: number; }

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

export default function CategoryPage() {
  const { t } = useTranslation();
  const params = useParams();
  const slug = params.slug as string;

  const [category,  setCategory]  = useState<Category | null>(null);
  const [products,  setProducts]  = useState<Product[]>([]);
  const [meta,      setMeta]      = useState<Meta | null>(null);
  const [loading,   setLoading]   = useState(true);
  const [sort,      setSort]      = useState('newest');
  const [page,      setPage]      = useState(1);

  const load = useCallback(async () => {
    setLoading(true);
    try {
      const params2 = new URLSearchParams({ page: String(page), limit: '12', sort, category: slug });
      const [catRes, prodRes] = await Promise.all([
        fetch(`${API}/categories/${slug}`).then(r => r.json()),
        fetch(`${API}/products?${params2}`).then(r => r.json()),
      ]);
      setCategory(catRes.data ?? catRes);
      setProducts(prodRes.data ?? []);
      setMeta(prodRes.meta ?? null);
    } catch {}
    setLoading(false);
  }, [slug, page, sort]);

  useEffect(() => { load(); }, [load]);

  const sortOptions = [
    { value: 'newest',     label: 'Newest First' },
    { value: 'price_asc',  label: 'Price: Low → High' },
    { value: 'price_desc', label: 'Price: High → Low' },
    { value: 'rating',     label: 'Best Rated' },
  ];

  const catImage = category?.image ?? 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1400';

  return (
    <div className="min-h-screen">
      {/* Hero banner */}
      <div className="relative py-20 overflow-hidden bg-[var(--nw-dark)]">
        <div className="absolute inset-0"
          style={{ backgroundImage: `url(${catImage})`, backgroundSize: 'cover', backgroundPosition: 'center', opacity: 0.15 }} />
        <div className="relative max-w-[1280px] mx-auto px-6 text-center">
          <div className="nw-section-badge justify-center mb-3" style={{ color: 'var(--nw-wood-light)' }}>
            ✦ {t('nav.categories')}
          </div>
          <h1 className="text-3xl md:text-4xl font-extrabold text-white mb-3">
            {loading ? '...' : category?.name ?? slug}
          </h1>
          {category?.description && (
            <p className="text-white/50 max-w-lg mx-auto">{category.description}</p>
          )}
          <nav className="flex items-center justify-center gap-2 text-white/30 text-sm mt-4">
            <Link href="/" className="hover:text-white/60">Home</Link>
            <span>/</span>
            <Link href="/products" className="hover:text-white/60">{t('nav.products')}</Link>
            <span>/</span>
            <span className="text-white/60">{category?.name ?? slug}</span>
          </nav>
        </div>
      </div>

      {/* Sub-categories */}
      {category?.children && category.children.length > 0 && (
        <div className="bg-[var(--nw-cream)] border-b border-gray-200">
          <div className="max-w-[1280px] mx-auto px-6 py-4 flex gap-3 overflow-x-auto pb-4">
            {category.children.map(c => (
              <Link key={c.id} href={`/category/${c.slug}`}
                className="flex-shrink-0 px-4 py-2 rounded-full bg-white border border-gray-200 text-sm font-medium text-gray-700 hover:border-[var(--nw-wood)] hover:text-[var(--nw-wood)] transition-all">
                {c.name}
              </Link>
            ))}
          </div>
        </div>
      )}

      <div className="max-w-[1280px] mx-auto px-6 py-10">
        {/* Toolbar */}
        <div className="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3">
          <p className="text-sm text-gray-500">
            {loading ? 'Loading…' : `${meta?.total ?? products.length} products`}
          </p>
          <div className="flex items-center gap-2">
            <label htmlFor="cat-sort" className="text-sm text-gray-600">Sort:</label>
            <select id="cat-sort" className="nw-input w-auto py-2 text-sm" value={sort}
              onChange={e => { setSort(e.target.value); setPage(1); }}>
              {sortOptions.map(o => <option key={o.value} value={o.value}>{o.label}</option>)}
            </select>
          </div>
        </div>

        {/* Grid */}
        {loading ? (
          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            {Array.from({ length: 8 }).map((_, i) => (
              <div key={i} className="nw-product-card">
                <div className="nw-skeleton aspect-[4/3]" />
                <div className="p-4 space-y-2">
                  <div className="nw-skeleton h-3 w-16 rounded" />
                  <div className="nw-skeleton h-4 w-full rounded" />
                  <div className="nw-skeleton h-5 w-24 rounded mt-4" />
                </div>
              </div>
            ))}
          </div>
        ) : products.length === 0 ? (
          <div className="text-center py-24">
            <div className="text-5xl mb-4">🪑</div>
            <h3 className="text-xl font-bold text-gray-700 mb-2">{t('product.no_products')}</h3>
            <Link href="/products" className="btn-primary-nw mt-4">{t('product.browse_all')}</Link>
          </div>
        ) : (
          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            {products.map(p => <ProductCard key={p.id} product={p} />)}
          </div>
        )}

        {/* Pagination */}
        {(meta?.totalPages ?? 1) > 1 && (
          <div className="flex items-center justify-center gap-2 mt-10">
            <button className="nw-icon-btn" style={{ width: 40, height: 40 }}
              disabled={page === 1} onClick={() => setPage(p => p - 1)} aria-label="Prev">←</button>
            {Array.from({ length: meta!.totalPages }, (_, i) => i + 1).map(p => (
              <button key={p} onClick={() => setPage(p)}
                className={`w-10 h-10 rounded-full text-sm font-semibold transition-all ${
                  p === page ? 'bg-[var(--nw-wood)] text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50'
                }`} aria-label={`Page ${p}`} aria-current={p === page ? 'page' : undefined}>
                {p}
              </button>
            ))}
            <button className="nw-icon-btn" style={{ width: 40, height: 40 }}
              disabled={page === (meta?.totalPages ?? 1)} onClick={() => setPage(p => p + 1)} aria-label="Next">→</button>
          </div>
        )}
      </div>
    </div>
  );
}
