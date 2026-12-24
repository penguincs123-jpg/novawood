'use client';

import React, { useEffect, useState, useCallback, Suspense } from 'react';
import { useSearchParams } from 'next/navigation';
import Link from 'next/link';
import { useTranslation } from '@/lib/translations';
import ProductCard from '@/components/ProductCard';

interface Product {
  id: number; name: string; slug: string;
  price: number; sale_price?: number;
  primary_image?: string; category_name?: string;
  is_new?: boolean; avg_rating?: number; stock_quantity?: number;
}

interface Meta {
  total: number; page: number; limit: number; totalPages: number;
}

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

const sortOptions = [
  { value: 'newest',    label: 'Newest First' },
  { value: 'price_asc', label: 'Price: Low to High' },
  { value: 'price_desc', label: 'Price: High to Low' },
  { value: 'rating',    label: 'Best Rated' },
  { value: 'name_asc',  label: 'Name A–Z' },
];

function ProductsContent() {
  const { t } = useTranslation();
  const searchParams = useSearchParams();

  const [products, setProducts] = useState<Product[]>([]);
  const [meta, setMeta]         = useState<Meta | null>(null);
  const [loading, setLoading]   = useState(true);
  const [sort, setSort]         = useState('newest');
  const [page, setPage]         = useState(1);
  const [search, setSearch]     = useState(searchParams.get('q') ?? '');
  const [minPrice, setMinPrice] = useState('');
  const [maxPrice, setMaxPrice] = useState('');
  const [inStock, setInStock]   = useState(false);

  const load = useCallback(async () => {
    setLoading(true);
    const params = new URLSearchParams({
      page: String(page), limit: '12', sort,
      ...(search   && { q: search }),
      ...(minPrice && { min_price: minPrice }),
      ...(maxPrice && { max_price: maxPrice }),
      ...(inStock  && { in_stock: '1' }),
    });
    try {
      const r = await fetch(`${API}/products?${params}`);
      const j = await r.json();
      setProducts(j.data ?? []);
      setMeta(j.meta ?? null);
    } catch { setProducts([]); }
    setLoading(false);
  }, [page, sort, search, minPrice, maxPrice, inStock]);

  useEffect(() => { load(); }, [load]);

  const totalPages = meta?.totalPages ?? 1;

  return (
    <div className="min-h-screen">
      {/* Page Header */}
      <div className="py-14 bg-[var(--nw-dark)] text-center">
        <h1 className="text-3xl md:text-4xl font-extrabold text-white mb-2">{t('nav.products')}</h1>
        <p className="text-white/50">{t('home.featured_subtitle')}</p>
        <div className="flex items-center justify-center gap-2 text-white/30 text-sm mt-3">
          <Link href="/" className="hover:text-white/60 transition-colors">Home</Link>
          <span>/</span>
          <span className="text-white/60">{t('nav.products')}</span>
        </div>
      </div>

      <div className="max-w-[1280px] mx-auto px-6 py-10">
        <div className="flex flex-col lg:flex-row gap-8">

          {/* Sidebar Filters */}
          <aside className="lg:w-64 flex-shrink-0">
            <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-24">
              <h2 className="font-bold text-[var(--nw-dark)] mb-5 text-sm uppercase tracking-wider">Filters</h2>

              {/* Search */}
              <div className="mb-5">
                <label className="nw-label">Search</label>
                <input
                  type="search"
                  className="nw-input"
                  placeholder={t('nav.search_placeholder')}
                  value={search}
                  onChange={e => { setSearch(e.target.value); setPage(1); }}
                  id="products-search"
                />
              </div>

              {/* Price Range */}
              <div className="mb-5">
                <label className="nw-label">Price Range (EGP)</label>
                <div className="flex gap-2">
                  <input type="number" className="nw-input" placeholder="Min"
                    value={minPrice} onChange={e => { setMinPrice(e.target.value); setPage(1); }} id="filter-min-price" />
                  <input type="number" className="nw-input" placeholder="Max"
                    value={maxPrice} onChange={e => { setMaxPrice(e.target.value); setPage(1); }} id="filter-max-price" />
                </div>
              </div>

              {/* In Stock */}
              <div className="mb-5">
                <label className="flex items-center gap-2.5 cursor-pointer">
                  <input
                    type="checkbox"
                    className="w-4 h-4 accent-[var(--nw-wood)] rounded"
                    checked={inStock}
                    onChange={e => { setInStock(e.target.checked); setPage(1); }}
                    id="filter-in-stock"
                  />
                  <span className="text-sm text-gray-700 font-medium">In Stock Only</span>
                </label>
              </div>

              <button
                className="w-full btn-outline-nw text-sm"
                onClick={() => { setSearch(''); setMinPrice(''); setMaxPrice(''); setInStock(false); setPage(1); }}
              >
                Clear Filters
              </button>
            </div>
          </aside>

          {/* Main */}
          <div className="flex-1 min-w-0">
            {/* Toolbar */}
            <div className="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3">
              <p className="text-sm text-gray-500">
                {loading ? 'Loading…' : `${meta?.total ?? 0} products found`}
              </p>
              <div className="flex items-center gap-2">
                <label className="text-sm text-gray-600" htmlFor="sort-select">Sort:</label>
                <select
                  id="sort-select"
                  className="nw-input w-auto py-2 text-sm"
                  value={sort}
                  onChange={e => { setSort(e.target.value); setPage(1); }}
                >
                  {sortOptions.map(o => (
                    <option key={o.value} value={o.value}>{o.label}</option>
                  ))}
                </select>
              </div>
            </div>

            {/* Grid */}
            {loading ? (
              <div className="grid grid-cols-2 md:grid-cols-3 gap-5">
                {Array.from({ length: 6 }).map((_, i) => (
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
              <div className="grid grid-cols-2 md:grid-cols-3 gap-5">
                {products.map(p => <ProductCard key={p.id} product={p} />)}
              </div>
            )}

            {/* Pagination */}
            {totalPages > 1 && (
              <div className="flex items-center justify-center gap-2 mt-10">
                <button
                  className="nw-icon-btn" disabled={page === 1}
                  onClick={() => setPage(p => p - 1)} aria-label="Previous page"
                  style={{ width: 40, height: 40 }}
                >
                  ←
                </button>
                {Array.from({ length: Math.min(totalPages, 7) }, (_, i) => {
                  const p = totalPages <= 7 ? i + 1 :
                    page <= 4 ? i + 1 :
                    page >= totalPages - 3 ? totalPages - 6 + i :
                    page - 3 + i;
                  return (
                    <button
                      key={p}
                      onClick={() => setPage(p)}
                      className={`w-10 h-10 rounded-full text-sm font-semibold transition-all ${
                        p === page
                          ? 'bg-[var(--nw-wood)] text-white shadow-md'
                          : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200'
                      }`}
                      aria-label={`Page ${p}`}
                      aria-current={p === page ? 'page' : undefined}
                    >
                      {p}
                    </button>
                  );
                })}
                <button
                  className="nw-icon-btn" disabled={page === totalPages}
                  onClick={() => setPage(p => p + 1)} aria-label="Next page"
                  style={{ width: 40, height: 40 }}
                >
                  →
                </button>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}

export default function ProductsPage() {
  return (
    <Suspense fallback={<div className="text-center py-24 text-gray-400">Loading products…</div>}>
      <ProductsContent />
    </Suspense>
  );
}
