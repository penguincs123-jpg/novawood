'use client';

import React, { useEffect, useState } from 'react';
import { useParams, useRouter } from 'next/navigation';
import Link from 'next/link';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface Category { id: number; name: string; }

interface ProductForm {
  name: string; name_ar: string; slug: string;
  description: string; description_ar: string;
  category_id: string; brand_id: string;
  price: string; sale_price: string; cost_price: string;
  sku: string; wood_type: string;
  is_active: boolean; is_featured: boolean; is_new: boolean; is_best_seller: boolean;
  stock_quantity: string; min_stock_alert: string;
  meta_title: string; meta_desc: string;
}

const DEFAULTS: ProductForm = {
  name: '', name_ar: '', slug: '', description: '', description_ar: '',
  category_id: '', brand_id: '', price: '', sale_price: '', cost_price: '',
  sku: '', wood_type: '', is_active: true, is_featured: false,
  is_new: false, is_best_seller: false, stock_quantity: '0', min_stock_alert: '5',
  meta_title: '', meta_desc: '',
};

export default function AdminProductFormPage() {
  const params = useParams();
  const router = useRouter();
  const isEdit = params?.id && params.id !== 'new';
  const productId = isEdit ? params.id as string : null;

  const [form,      setForm]     = useState<ProductForm>(DEFAULTS);
  const [cats,      setCats]     = useState<Category[]>([]);
  const [images,    setImages]   = useState<File[]>([]);
  const [previews,  setPreviews] = useState<string[]>([]);
  const [existing,  setExisting] = useState<string[]>([]);
  const [loading,   setLoading]  = useState(false);
  const [saving,    setSaving]   = useState(false);
  const [error,     setError]    = useState('');
  const [activeTab, setActiveTab] = useState<'basic' | 'media' | 'seo'>('basic');

  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const hdr   = () => ({ Authorization: `Bearer ${token()}` });

  useEffect(() => {
    const loadCats = fetch(`${API}/categories?limit=100`).then(r => r.json()).then(j => setCats(j.data ?? []));
    if (productId) {
      setLoading(true);
      fetch(`${API}/products/${productId}`, { headers: hdr() }).then(r => r.json()).then(j => {
        const p = j.data ?? j;
        setForm({
          name: p.name ?? '', name_ar: p.name_ar ?? '', slug: p.slug ?? '',
          description: p.description ?? '', description_ar: p.description_ar ?? '',
          category_id: String(p.category_id ?? ''), brand_id: String(p.brand_id ?? ''),
          price: String(p.price ?? ''), sale_price: String(p.sale_price ?? ''),
          cost_price: String(p.cost_price ?? ''), sku: p.sku ?? '', wood_type: p.wood_type ?? '',
          is_active: !!p.is_active, is_featured: !!p.is_featured,
          is_new: !!p.is_new, is_best_seller: !!p.is_best_seller,
          stock_quantity: String(p.stock_quantity ?? 0), min_stock_alert: String(p.min_stock_alert ?? 5),
          meta_title: p.meta_title ?? '', meta_desc: p.meta_desc ?? '',
        });
        setExisting(p.images ?? []);
        setLoading(false);
      }).catch(() => setLoading(false));
    }
  }, [productId]);

  const set = (k: keyof ProductForm, v: any) => setForm(f => ({ ...f, [k]: v }));

  const handleImages = (e: React.ChangeEvent<HTMLInputElement>) => {
    const files = Array.from(e.target.files ?? []);
    setImages(prev => [...prev, ...files]);
    files.forEach(f => {
      const reader = new FileReader();
      reader.onload = ev => setPreviews(prev => [...prev, ev.target?.result as string]);
      reader.readAsDataURL(f);
    });
  };

  const removeNewImage = (i: number) => {
    setImages(prev => prev.filter((_, idx) => idx !== i));
    setPreviews(prev => prev.filter((_, idx) => idx !== i));
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!form.name || !form.price) { setError('Name and price are required'); return; }
    setSaving(true); setError('');

    const fd = new FormData();
    (Object.keys(form) as (keyof ProductForm)[]).forEach(k => fd.append(k, String(form[k])));
    images.forEach(img => fd.append('images', img));

    try {
      const url    = productId ? `${API}/admin/products/${productId}` : `${API}/admin/products`;
      const method = productId ? 'PUT' : 'POST';
      const r = await fetch(url, { method, headers: hdr(), body: fd });
      const j = await r.json();
      if (j.success) {
        router.push('/admin/products');
      } else {
        setError(j.message ?? 'Something went wrong');
      }
    } catch { setError('Network error'); }
    setSaving(false);
  };

  if (loading) return <div className="text-center py-20 text-gray-400">Loading…</div>;

  const tabs = [
    { id: 'basic' as const, label: 'Basic Info' },
    { id: 'media' as const, label: 'Images' },
    { id: 'seo'   as const, label: 'SEO' },
  ];

  return (
    <div className="space-y-5 max-w-4xl">
      {/* Header */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-xl font-extrabold text-gray-900">{isEdit ? 'Edit Product' : 'Add New Product'}</h1>
          <p className="text-gray-500 text-sm mt-0.5">{isEdit ? `Editing ID: ${productId}` : 'Fill in the product details below'}</p>
        </div>
        <Link href="/admin/products" className="btn-outline-nw text-sm py-2">← Back</Link>
      </div>

      {error && (
        <div className="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">⚠️ {error}</div>
      )}

      {/* Tabs */}
      <div className="flex border-b border-gray-200">
        {tabs.map(t => (
          <button key={t.id} onClick={() => setActiveTab(t.id)}
            className={`px-5 py-2.5 text-sm font-semibold border-b-2 transition-all -mb-px ${
              activeTab === t.id ? 'border-[var(--nw-wood)] text-[var(--nw-wood)]' : 'border-transparent text-gray-500 hover:text-gray-700'
            }`}>
            {t.label}
          </button>
        ))}
      </div>

      <form onSubmit={handleSubmit}>
        {/* Basic Info */}
        {activeTab === 'basic' && (
          <div className="grid md:grid-cols-2 gap-5">
            <div className="md:col-span-2 grid md:grid-cols-2 gap-5">
              <div>
                <label className="nw-label" htmlFor="prod-name">Product Name (EN) *</label>
                <input id="prod-name" className="nw-input" value={form.name}
                  onChange={e => set('name', e.target.value)} required />
              </div>
              <div>
                <label className="nw-label" htmlFor="prod-name-ar">Product Name (AR)</label>
                <input id="prod-name-ar" className="nw-input" dir="rtl" value={form.name_ar}
                  onChange={e => set('name_ar', e.target.value)} />
              </div>
            </div>

            <div>
              <label className="nw-label" htmlFor="prod-slug">URL Slug</label>
              <input id="prod-slug" className="nw-input font-mono text-sm" value={form.slug}
                onChange={e => set('slug', e.target.value)} placeholder="auto-generated" />
            </div>
            <div>
              <label className="nw-label" htmlFor="prod-sku">SKU</label>
              <input id="prod-sku" className="nw-input font-mono text-sm" value={form.sku}
                onChange={e => set('sku', e.target.value)} />
            </div>

            <div>
              <label className="nw-label" htmlFor="prod-cat">Category</label>
              <select id="prod-cat" className="nw-input" value={form.category_id}
                onChange={e => set('category_id', e.target.value)}>
                <option value="">— Select Category —</option>
                {cats.map(c => <option key={c.id} value={String(c.id)}>{c.name}</option>)}
              </select>
            </div>
            <div>
              <label className="nw-label" htmlFor="prod-wood">Wood Type</label>
              <input id="prod-wood" className="nw-input" value={form.wood_type}
                onChange={e => set('wood_type', e.target.value)} placeholder="e.g. MDF, Solid Oak" />
            </div>

            <div>
              <label className="nw-label" htmlFor="prod-price">Price (EGP) *</label>
              <input id="prod-price" type="number" min="0" step="0.01" className="nw-input" value={form.price}
                onChange={e => set('price', e.target.value)} required />
            </div>
            <div>
              <label className="nw-label" htmlFor="prod-sale">Sale Price (EGP)</label>
              <input id="prod-sale" type="number" min="0" step="0.01" className="nw-input" value={form.sale_price}
                onChange={e => set('sale_price', e.target.value)} />
            </div>
            <div>
              <label className="nw-label" htmlFor="prod-cost">Cost Price (EGP)</label>
              <input id="prod-cost" type="number" min="0" step="0.01" className="nw-input" value={form.cost_price}
                onChange={e => set('cost_price', e.target.value)} />
            </div>
            <div>
              <label className="nw-label" htmlFor="prod-stock">Stock Quantity</label>
              <input id="prod-stock" type="number" min="0" className="nw-input" value={form.stock_quantity}
                onChange={e => set('stock_quantity', e.target.value)} />
            </div>

            <div className="md:col-span-2">
              <label className="nw-label" htmlFor="prod-desc">Description (EN)</label>
              <textarea id="prod-desc" rows={5} className="nw-input resize-none" value={form.description}
                onChange={e => set('description', e.target.value)} />
            </div>
            <div className="md:col-span-2">
              <label className="nw-label" htmlFor="prod-desc-ar">Description (AR)</label>
              <textarea id="prod-desc-ar" rows={4} className="nw-input resize-none" dir="rtl" value={form.description_ar}
                onChange={e => set('description_ar', e.target.value)} />
            </div>

            {/* Flags */}
            <div className="md:col-span-2 flex flex-wrap gap-5">
              {([
                { key: 'is_active',      label: 'Active' },
                { key: 'is_featured',    label: 'Featured' },
                { key: 'is_new',         label: 'New Arrival' },
                { key: 'is_best_seller', label: 'Best Seller' },
              ] as { key: keyof ProductForm; label: string }[]).map(f => (
                <label key={f.key} className="flex items-center gap-2 cursor-pointer">
                  <input type="checkbox" checked={!!form[f.key]}
                    onChange={e => set(f.key, e.target.checked)}
                    className="w-4 h-4 accent-[var(--nw-wood)] rounded" />
                  <span className="text-sm font-medium text-gray-700">{f.label}</span>
                </label>
              ))}
            </div>
          </div>
        )}

        {/* Media */}
        {activeTab === 'media' && (
          <div className="space-y-5">
            {existing.length > 0 && (
              <div>
                <p className="nw-label mb-3">Existing Images</p>
                <div className="flex flex-wrap gap-3">
                  {existing.map((img, i) => (
                    <div key={i} className="relative group w-24 h-24 rounded-xl overflow-hidden border border-gray-200">
                      <img src={`${API.replace('/api','')}/uploads/${img}`} alt="" className="w-full h-full object-cover" />
                    </div>
                  ))}
                </div>
              </div>
            )}
            <div>
              <label className="nw-label" htmlFor="prod-images">Upload New Images</label>
              <input id="prod-images" type="file" accept="image/*" multiple className="nw-input py-2"
                onChange={handleImages} />
            </div>
            {previews.length > 0 && (
              <div className="flex flex-wrap gap-3">
                {previews.map((src, i) => (
                  <div key={i} className="relative group w-24 h-24 rounded-xl overflow-hidden border border-gray-200">
                    <img src={src} alt="" className="w-full h-full object-cover" />
                    <button type="button" onClick={() => removeNewImage(i)}
                      className="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                      ×
                    </button>
                  </div>
                ))}
              </div>
            )}
          </div>
        )}

        {/* SEO */}
        {activeTab === 'seo' && (
          <div className="space-y-5 max-w-2xl">
            <div>
              <label className="nw-label" htmlFor="prod-meta-title">Meta Title</label>
              <input id="prod-meta-title" className="nw-input" value={form.meta_title}
                onChange={e => set('meta_title', e.target.value)} maxLength={60} />
              <p className="text-xs text-gray-400 mt-1">{form.meta_title.length}/60 characters</p>
            </div>
            <div>
              <label className="nw-label" htmlFor="prod-meta-desc">Meta Description</label>
              <textarea id="prod-meta-desc" rows={3} className="nw-input resize-none" value={form.meta_desc}
                onChange={e => set('meta_desc', e.target.value)} maxLength={160} />
              <p className="text-xs text-gray-400 mt-1">{form.meta_desc.length}/160 characters</p>
            </div>
          </div>
        )}

        {/* Footer buttons */}
        <div className="flex gap-3 pt-5 border-t border-gray-100 mt-5">
          <button type="submit" className="btn-primary-nw py-2.5 px-6" disabled={saving} id="save-product-btn">
            {saving ? 'Saving…' : isEdit ? 'Update Product' : 'Create Product'}
          </button>
          <Link href="/admin/products" className="btn-outline-nw py-2.5">Cancel</Link>
        </div>
      </form>
    </div>
  );
}
