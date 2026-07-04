'use client';
import React, { useEffect, useState } from 'react';
const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';
interface Slider { id: number; title?: string; subtitle?: string; image: string; cta_url?: string; cta_text?: string; is_active: boolean; sort_order: number; }
export default function AdminSlidersPage() {
  const [sliders, setSliders] = useState<Slider[]>([]);
  const [loading, setLoading] = useState(true);
  const [file, setFile] = useState<File | null>(null);
  const [form, setForm] = useState({ title: '', subtitle: '', cta_url: '', cta_text: '', sort_order: '0', is_active: true });
  const [saving, setSaving] = useState(false);
  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const hdr = () => ({ Authorization: `Bearer ${token()}` });
  const load = () => {
    setLoading(true);
    fetch(`${API}/admin/sliders`, { headers: hdr() }).then(r => r.json()).then(j => setSliders(j.data ?? [])).catch(() => {}).finally(() => setLoading(false));
  };
  useEffect(load, []);
  const set = (k: string, v: any) => setForm(f => ({ ...f, [k]: v }));
  const save = async (e: React.FormEvent) => {
    e.preventDefault(); setSaving(true);
    const fd = new FormData();
    Object.entries(form).forEach(([k, v]) => fd.append(k, String(v)));
    if (file) fd.append('image', file);
    await fetch(`${API}/admin/sliders`, { method: 'POST', headers: hdr(), body: fd });
    setForm({ title: '', subtitle: '', cta_url: '', cta_text: '', sort_order: '0', is_active: true });
    setFile(null); load(); setSaving(false);
  };
  const del = async (id: number) => {
    if (!confirm('Delete slider?')) return;
    await fetch(`${API}/admin/sliders/${id}`, { method: 'DELETE', headers: hdr() });
    setSliders(prev => prev.filter(s => s.id !== id));
  };
  const toggle = async (id: number, cur: boolean) => {
    await fetch(`${API}/admin/sliders/${id}`, { method: 'PATCH', headers: { ...hdr(), 'Content-Type': 'application/json' }, body: JSON.stringify({ is_active: !cur }) });
    setSliders(prev => prev.map(s => s.id === id ? { ...s, is_active: !cur } : s));
  };
  return (
    <div className="space-y-5">
      <h1 className="text-xl font-extrabold text-gray-900">Hero Sliders</h1>
      <div className="grid md:grid-cols-5 gap-5">
        <div className="md:col-span-2 bg-white rounded-xl border border-gray-100 p-5">
          <h2 className="font-bold text-gray-800 mb-4 text-sm">Add Slider</h2>
          <form onSubmit={save} className="space-y-3">
            <div><label className="nw-label text-xs">Title</label><input className="nw-input py-2 text-sm" value={form.title} onChange={e => set('title', e.target.value)} /></div>
            <div><label className="nw-label text-xs">Subtitle</label><textarea className="nw-input py-2 text-sm resize-none" rows={2} value={form.subtitle} onChange={e => set('subtitle', e.target.value)} /></div>
            <div><label className="nw-label text-xs">CTA Text</label><input className="nw-input py-2 text-sm" value={form.cta_text} onChange={e => set('cta_text', e.target.value)} /></div>
            <div><label className="nw-label text-xs">CTA URL</label><input className="nw-input py-2 text-sm" value={form.cta_url} onChange={e => set('cta_url', e.target.value)} /></div>
            <div><label className="nw-label text-xs">Sort Order</label><input type="number" className="nw-input py-2 text-sm" value={form.sort_order} onChange={e => set('sort_order', e.target.value)} /></div>
            <div><label className="nw-label text-xs">Image *</label><input type="file" accept="image/*" className="nw-input py-2 text-sm" onChange={e => setFile(e.target.files?.[0] ?? null)} required /></div>
            <label className="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" checked={form.is_active} onChange={e => set('is_active', e.target.checked)} className="w-4 h-4 accent-[var(--nw-wood)]" />Active</label>
            <button type="submit" className="btn-primary-nw w-full py-2 text-sm" disabled={saving}>{saving ? 'Uploading…' : 'Add Slider'}</button>
          </form>
        </div>
        <div className="md:col-span-3 space-y-3">
          {loading ? <div className="text-gray-400 text-center py-10">Loading…</div>
           : sliders.map(s => (
            <div key={s.id} className="bg-white rounded-xl border border-gray-100 p-4 flex gap-4 items-center">
              <div className="w-24 h-16 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                <img src={`${API.replace('/api','')}/uploads/${s.image}`} alt="" className="w-full h-full object-cover" />
              </div>
              <div className="flex-1 min-w-0">
                <div className="font-semibold text-gray-900 text-sm truncate">{s.title ?? 'Untitled'}</div>
                <div className="text-xs text-gray-400 truncate">{s.subtitle}</div>
                <div className="text-xs text-gray-300 mt-0.5">Order: {s.sort_order}</div>
              </div>
              <div className="flex gap-2 flex-shrink-0">
                <button onClick={() => toggle(s.id, s.is_active)} className={`px-2.5 py-1 rounded-full text-xs font-semibold ${s.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'}`}>{s.is_active ? 'Active' : 'Hidden'}</button>
                <button onClick={() => del(s.id)} className="px-2.5 py-1 rounded-lg bg-red-50 text-red-500 text-xs font-semibold hover:bg-red-100">Del</button>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}
