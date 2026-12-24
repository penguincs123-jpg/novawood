'use client';

import React, { useEffect, useState, useCallback } from 'react';
import Link from 'next/link';
import { useRouter } from 'next/navigation';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface Product {
  id: number; name: string; slug: string; sku?: string;
  price: number; sale_price?: number; is_active: boolean;
  is_featured: boolean; primary_image?: string;
  category_name?: string; stock_quantity?: number;
}

interface Meta { total: number; page: number; totalPages: number; }
interface Category { id: number; name: string; }

function Badge({ active }: { active: boolean }) {
  return (
    <span className={`inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold ${
      active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'
    }`}>
      {active ? '✓ Active' : '✕ Hidden'}
    </span>
  );
}

export default function AdminProductsPage() {
  const router = useRouter();
  const [products, setProducts] = useState<Product[]>([]);
  const [cats,     setCats]     = useState<Category[]>([]);
  const [meta,     setMeta]     = useState<Meta | null>(null);
  const [loading,  setLoading]  = useState(true);
  const [search,   setSearch]   = useState('');
  const [catId,    setCatId]    = useState('');
  const [page,     setPage]     = useState(1);
  const [delId,    setDelId]    = useState<number | null>(null);

  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const headers = () => ({ Authorization: `Bearer ${token()}` });

  const load = useCallback(async () => {
    setLoading(true);
    const p = new URLSearchParams({ page: String(page), limit: '15',
      ...(search && { q: search }), ...(catId && { category_id: catId }) });
    try {
      const [pr, cr] = await Promise.all([
        fetch(`${API}/admin/products?${p}`, { headers: headers() }).then(r => r.json()),
        fetch(`${API}/categories?limit=100`, { headers: headers() }).then(r => r.json()),
      ]);
      setProducts(pr.data ?? []);
      setMeta(pr.meta ?? null);
      setCats(cr.data ?? []);
    } catch {}
    setLoading(false);
  }, [page, search, catId]);

  useEffect(() => { load(); }, [load]);

  const toggleActive = async (id: number, current: boolean) => {
    await fetch(`${API}/admin/products/${id}/toggle-active`, {
      method: 'PATCH',
      headers: { ...headers(), 'Content-Type': 'application/json' },
      body: JSON.stringify({ is_active: !current }),
    });
    setProducts(prev => prev.map(p => p.id === id ? { ...p, is_active: !current } : p));
  };

  const deleteProduct = async () => {
    if (!delId) return;
    await fetch(`${API}/admin/products/${delId}`, { method: 'DELETE', headers: headers() });
    setProducts(prev => prev.filter(p => p.id !== delId));
    setDelId(null);
  };

  return (
    <div className="space-y-5">
      {/* Header */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-xl font-extrabold text-gray-900">Products</h1>
          <p className="text-gray-500 text-sm">Manage your product catalog</p>
        </div>
        <Link href="/admin/products/new" className="btn-nw-cta text-sm">+ Add Product</Link>
      </div>

      {/* Filters */}
      <div className="bg-white rounded-xl border border-gray-100 p-4 flex flex-wrap gap-3">
        <input
          type="search" placeholder="Search by name, SKU…"
          className="nw-input flex-1 min-w-[200px] py-2 text-sm"
          value={search} onChange={e => { setSearch(e.target.value); setPage(1); }}
          id="admin-products-search"
        />
        <select className="nw-input w-auto py-2 text-sm" value={catId}
          onChange={e => { setCatId(e.target.value); setPage(1); }} id="admin-products-category">
          <option value="">All Categories</option>
          {cats.map(c => <option key={c.id} value={String(c.id)}>{c.name}</option>)}
        </select>
        <button onClick={() => { setSearch(''); setCatId(''); setPage(1); }}
          className="btn-outline-nw py-2 text-sm">Clear</button>
      </div>

      {/* Table */}
      <div className="bg-white rounded-xl border border-gray-100 overflow-hidden">
        {loading ? (
          <div className="p-8 text-center text-gray-400">Loading…</div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-sm">
              <thead>
                <tr className="border-b border-gray-100 bg-gray-50/60">
                  {['Image', 'Product', 'SKU', 'Category', 'Price', 'Stock', 'Status', 'Actions'].map(h => (
                    <th key={h} className="px-4 py-3 text-left text-xs text-gray-500 font-semibold uppercase tracking-wider whitespace-nowrap">{h}</th>
                  ))}
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-50">
                {products.length === 0 ? (
                  <tr><td colSpan={8} className="px-4 py-10 text-center text-gray-400">No products found</td></tr>
                ) : products.map(p => {
                  const imgSrc = p.primary_image
                    ? `${API.replace('/api','')}/uploads/${p.primary_image}`
                    : null;
                  const price = p.sale_price ?? p.price;
                  return (
                    <tr key={p.id} className="hover:bg-gray-50/50 transition-colors">
                      <td className="px-4 py-3">
                        <div className="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                          {imgSrc
                            ? <img src={imgSrc} alt={p.name} className="w-full h-full object-cover" />
                            : <div className="w-full h-full flex items-center justify-center text-gray-300 text-xl">🪑</div>}
                        </div>
                      </td>
                      <td className="px-4 py-3">
                        <div className="font-semibold text-gray-900 max-w-[180px] truncate">{p.name}</div>
                        {p.is_featured && <span className="text-xs text-amber-600 font-medium">⭐ Featured</span>}
                      </td>
                      <td className="px-4 py-3 text-gray-500 font-mono text-xs">{p.sku ?? '—'}</td>
                      <td className="px-4 py-3 text-gray-600">{p.category_name ?? '—'}</td>
                      <td className="px-4 py-3 font-semibold text-gray-900 whitespace-nowrap">
                        {price.toLocaleString()} EGP
                        {p.sale_price && <div className="text-xs text-gray-400 line-through">{p.price.toLocaleString()}</div>}
                      </td>
                      <td className="px-4 py-3">
                        <span className={`text-xs font-semibold ${
                          (p.stock_quantity ?? 0) <= 0 ? 'text-red-500' :
                          (p.stock_quantity ?? 0) <= 5 ? 'text-orange-500' : 'text-green-600'
                        }`}>
                          {p.stock_quantity ?? 0}
                        </span>
                      </td>
                      <td className="px-4 py-3">
                        <button onClick={() => toggleActive(p.id, p.is_active)}>
                          <Badge active={p.is_active} />
                        </button>
                      </td>
                      <td className="px-4 py-3">
                        <div className="flex items-center gap-1.5">
                          <Link href={`/admin/products/${p.id}/edit`}
                            className="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 text-xs font-semibold hover:bg-indigo-100 transition-colors">
                            Edit
                          </Link>
                          <Link href={`/products/${p.slug}`} target="_blank"
                            className="px-3 py-1.5 rounded-lg bg-gray-50 text-gray-600 text-xs font-semibold hover:bg-gray-100 transition-colors">
                            View
                          </Link>
                          <button onClick={() => setDelId(p.id)}
                            className="px-3 py-1.5 rounded-lg bg-red-50 text-red-500 text-xs font-semibold hover:bg-red-100 transition-colors">
                            Del
                          </button>
                        </div>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        )}

        {/* Pagination */}
        {(meta?.totalPages ?? 1) > 1 && (
          <div className="flex items-center justify-between px-5 py-3.5 border-t border-gray-50">
            <span className="text-xs text-gray-500">{meta?.total} products total</span>
            <div className="flex items-center gap-1.5">
              <button className="px-3 py-1.5 rounded-lg border border-gray-200 text-xs disabled:opacity-40"
                disabled={page === 1} onClick={() => setPage(p => p - 1)}>← Prev</button>
              <span className="text-xs text-gray-500 px-2">{page} / {meta?.totalPages}</span>
              <button className="px-3 py-1.5 rounded-lg border border-gray-200 text-xs disabled:opacity-40"
                disabled={page === meta?.totalPages} onClick={() => setPage(p => p + 1)}>Next →</button>
            </div>
          </div>
        )}
      </div>

      {/* Delete confirm modal */}
      {delId && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
          <div className="bg-white rounded-2xl p-6 max-w-sm w-full mx-4 shadow-2xl animate-fade-up">
            <h3 className="font-bold text-gray-900 text-lg mb-2">Delete Product?</h3>
            <p className="text-gray-500 text-sm mb-5">This action cannot be undone.</p>
            <div className="flex gap-2 justify-end">
              <button onClick={() => setDelId(null)} className="btn-outline-nw py-2 text-sm">Cancel</button>
              <button onClick={deleteProduct}
                className="px-5 py-2 rounded-xl bg-red-500 text-white text-sm font-semibold hover:bg-red-600 transition-colors">
                Delete
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
