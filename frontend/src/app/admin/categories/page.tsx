'use client';

import React, { useEffect, useState } from 'react';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface Category {
  id: number; name: string; name_ar?: string; slug: string;
  is_active: boolean; is_featured: boolean; sort_order: number;
  product_count?: number; parent_id?: number;
}

const EMPTY = { name: '', name_ar: '', slug: '', is_active: true, is_featured: false, sort_order: 0, parent_id: '' };

export default function AdminCategoriesPage() {
  const [cats,   setCats]   = useState<Category[]>([]);
  const [form,   setForm]   = useState<typeof EMPTY>(EMPTY);
  const [editId, setEditId] = useState<number | null>(null);
  const [loading, setLoading] = useState(true);
  const [saving,  setSaving]  = useState(false);

  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const hdr   = () => ({ Authorization: `Bearer ${token()}`, 'Content-Type': 'application/json' });

  const load = () => {
    setLoading(true);
    fetch(`${API}/categories?limit=100`, { headers: hdr() }).then(r => r.json())
      .then(j => setCats(j.data ?? [])).catch(() => {}).finally(() => setLoading(false));
  };

  useEffect(load, []);

  const set = (k: string, v: any) => setForm(f => ({ ...f, [k]: v }));

  const startEdit = (cat: Category) => {
    setEditId(cat.id);
    setForm({ name: cat.name, name_ar: cat.name_ar ?? '', slug: cat.slug,
      is_active: cat.is_active, is_featured: cat.is_featured, sort_order: cat.sort_order,
      parent_id: String(cat.parent_id ?? ''),
    });
  };

  const save = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    const url    = editId ? `${API}/admin/categories/${editId}` : `${API}/admin/categories`;
    const method = editId ? 'PUT' : 'POST';
    await fetch(url, { method, headers: hdr(), body: JSON.stringify(form) });
    setForm(EMPTY); setEditId(null);
    load();
    setSaving(false);
  };

  const del = async (id: number) => {
    if (!confirm('Delete this category?')) return;
    await fetch(`${API}/admin/categories/${id}`, { method: 'DELETE', headers: hdr() });
    setCats(prev => prev.filter(c => c.id !== id));
  };

  return (
    <div className="space-y-5">
      <h1 className="text-xl font-extrabold text-gray-900">Categories</h1>

      <div className="grid md:grid-cols-5 gap-6">
        {/* Form */}
        <div className="md:col-span-2">
          <div className="bg-white rounded-xl border border-gray-100 p-5">
            <h2 className="font-bold text-gray-800 mb-4">{editId ? 'Edit Category' : 'New Category'}</h2>
            <form onSubmit={save} className="space-y-3">
              <div>
                <label className="nw-label text-xs" htmlFor="cat-name">Name (EN) *</label>
                <input id="cat-name" className="nw-input text-sm py-2" value={form.name}
                  onChange={e => set('name', e.target.value)} required />
              </div>
              <div>
                <label className="nw-label text-xs" htmlFor="cat-name-ar">Name (AR)</label>
                <input id="cat-name-ar" className="nw-input text-sm py-2" dir="rtl" value={form.name_ar}
                  onChange={e => set('name_ar', e.target.value)} />
              </div>
              <div>
                <label className="nw-label text-xs" htmlFor="cat-slug">Slug</label>
                <input id="cat-slug" className="nw-input text-sm py-2 font-mono" value={form.slug}
                  onChange={e => set('slug', e.target.value)} placeholder="auto-generated" />
              </div>
              <div>
                <label className="nw-label text-xs" htmlFor="cat-parent">Parent Category</label>
                <select id="cat-parent" className="nw-input text-sm py-2" value={form.parent_id}
                  onChange={e => set('parent_id', e.target.value)}>
                  <option value="">— None (top-level) —</option>
                  {cats.filter(c => c.id !== editId).map(c => (
                    <option key={c.id} value={String(c.id)}>{c.name}</option>
                  ))}
                </select>
              </div>
              <div>
                <label className="nw-label text-xs" htmlFor="cat-order">Sort Order</label>
                <input id="cat-order" type="number" className="nw-input text-sm py-2" value={form.sort_order}
                  onChange={e => set('sort_order', parseInt(e.target.value) || 0)} />
              </div>
              <div className="flex gap-4 pt-1">
                {[{k: 'is_active', l: 'Active'}, {k:'is_featured', l:'Featured'}].map(f => (
                  <label key={f.k} className="flex items-center gap-2 cursor-pointer text-sm">
                    <input type="checkbox" checked={!!(form as any)[f.k]}
                      onChange={e => set(f.k, e.target.checked)}
                      className="w-4 h-4 accent-[var(--nw-wood)]" />
                    {f.l}
                  </label>
                ))}
              </div>
              <div className="flex gap-2 pt-1">
                <button type="submit" className="btn-primary-nw py-2 text-sm flex-1" disabled={saving}>
                  {saving ? 'Saving…' : editId ? 'Update' : 'Create'}
                </button>
                {editId && (
                  <button type="button" onClick={() => { setEditId(null); setForm(EMPTY); }}
                    className="btn-outline-nw py-2 text-sm">Cancel</button>
                )}
              </div>
            </form>
          </div>
        </div>

        {/* List */}
        <div className="md:col-span-3">
          <div className="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div className="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
              <h2 className="font-bold text-gray-900 text-sm">All Categories ({cats.length})</h2>
            </div>
            {loading ? (
              <div className="p-8 text-center text-gray-400">Loading…</div>
            ) : (
              <div className="divide-y divide-gray-50">
                {cats.map(cat => (
                  <div key={cat.id} className="flex items-center justify-between px-5 py-3 hover:bg-gray-50/60 transition-colors">
                    <div>
                      <div className="font-semibold text-gray-900 text-sm">{cat.name}</div>
                      <div className="text-xs text-gray-400 font-mono">{cat.slug}</div>
                    </div>
                    <div className="flex items-center gap-2">
                      {cat.is_featured && <span className="text-xs bg-amber-50 text-amber-600 px-2 py-0.5 rounded-full font-semibold">Featured</span>}
                      <span className={`text-xs px-2 py-0.5 rounded-full font-semibold ${cat.is_active ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500'}`}>
                        {cat.is_active ? 'Active' : 'Hidden'}
                      </span>
                      <button onClick={() => startEdit(cat)}
                        className="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-xs font-semibold hover:bg-indigo-100 transition-colors">Edit</button>
                      <button onClick={() => del(cat.id)}
                        className="px-2.5 py-1 rounded-lg bg-red-50 text-red-500 text-xs font-semibold hover:bg-red-100 transition-colors">Del</button>
                    </div>
                  </div>
                ))}
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
