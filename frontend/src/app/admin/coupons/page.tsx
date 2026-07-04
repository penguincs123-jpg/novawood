'use client';
import React, { useEffect, useState } from 'react';
const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';
interface Coupon { id: number; code: string; type: string; value: number; min_order?: number; max_uses?: number; uses_count: number; is_active: boolean; expires_at?: string; }
const EMPTY = { code: '', type: 'percentage', value: '', min_order: '', max_uses: '', expires_at: '', is_active: true };
export default function AdminCouponsPage() {
  const [coupons, setCoupons] = useState<Coupon[]>([]);
  const [form, setForm] = useState<typeof EMPTY>(EMPTY);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const hdr = () => ({ Authorization: `Bearer ${token()}`, 'Content-Type': 'application/json' });
  const load = () => {
    setLoading(true);
    fetch(`${API}/admin/coupons`, { headers: hdr() }).then(r => r.json()).then(j => setCoupons(j.data ?? [])).catch(() => {}).finally(() => setLoading(false));
  };
  useEffect(load, []);
  const save = async (e: React.FormEvent) => {
    e.preventDefault(); setSaving(true);
    await fetch(`${API}/admin/coupons`, { method: 'POST', headers: hdr(), body: JSON.stringify(form) });
    setForm(EMPTY); load(); setSaving(false);
  };
  const del = async (id: number) => {
    if (!confirm('Delete coupon?')) return;
    await fetch(`${API}/admin/coupons/${id}`, { method: 'DELETE', headers: hdr() });
    setCoupons(prev => prev.filter(c => c.id !== id));
  };
  const set = (k: string, v: any) => setForm(f => ({ ...f, [k]: v }));
  return (
    <div className="space-y-5">
      <h1 className="text-xl font-extrabold text-gray-900">Coupons</h1>
      <div className="grid md:grid-cols-5 gap-5">
        <div className="md:col-span-2 bg-white rounded-xl border border-gray-100 p-5">
          <h2 className="font-bold text-gray-800 mb-4 text-sm">Create Coupon</h2>
          <form onSubmit={save} className="space-y-3">
            <div><label className="nw-label text-xs" htmlFor="coup-code">Code *</label><input id="coup-code" className="nw-input py-2 text-sm font-mono uppercase" value={form.code} onChange={e => set('code', e.target.value.toUpperCase())} required /></div>
            <div><label className="nw-label text-xs" htmlFor="coup-type">Type</label>
              <select id="coup-type" className="nw-input py-2 text-sm" value={form.type} onChange={e => set('type', e.target.value)}>
                <option value="percentage">Percentage %</option>
                <option value="fixed">Fixed Amount (EGP)</option>
              </select>
            </div>
            <div><label className="nw-label text-xs" htmlFor="coup-val">Value *</label><input id="coup-val" type="number" min="0" step="0.01" className="nw-input py-2 text-sm" value={form.value} onChange={e => set('value', e.target.value)} required /></div>
            <div><label className="nw-label text-xs" htmlFor="coup-min">Min Order (EGP)</label><input id="coup-min" type="number" min="0" className="nw-input py-2 text-sm" value={form.min_order} onChange={e => set('min_order', e.target.value)} /></div>
            <div><label className="nw-label text-xs" htmlFor="coup-max">Max Uses</label><input id="coup-max" type="number" min="0" className="nw-input py-2 text-sm" value={form.max_uses} onChange={e => set('max_uses', e.target.value)} /></div>
            <div><label className="nw-label text-xs" htmlFor="coup-exp">Expiry Date</label><input id="coup-exp" type="date" className="nw-input py-2 text-sm" value={form.expires_at} onChange={e => set('expires_at', e.target.value)} /></div>
            <label className="flex items-center gap-2 cursor-pointer text-sm"><input type="checkbox" checked={form.is_active} onChange={e => set('is_active', e.target.checked)} className="w-4 h-4 accent-[var(--nw-wood)]" />Active</label>
            <button type="submit" className="btn-primary-nw w-full py-2 text-sm" disabled={saving}>{saving ? 'Saving…' : 'Create Coupon'}</button>
          </form>
        </div>
        <div className="md:col-span-3 bg-white rounded-xl border border-gray-100 overflow-hidden">
          <table className="w-full text-sm">
            <thead><tr className="border-b border-gray-100 bg-gray-50/60">{['Code','Type','Value','Uses','Expires','Status',''].map(h => <th key={h} className="px-4 py-3 text-left text-xs text-gray-500 font-semibold uppercase">{h}</th>)}</tr></thead>
            <tbody className="divide-y divide-gray-50">
              {loading ? <tr><td colSpan={7} className="px-4 py-10 text-center text-gray-400">Loading…</td></tr>
               : coupons.map(c => (
                <tr key={c.id} className="hover:bg-gray-50/50">
                  <td className="px-4 py-3 font-mono font-bold text-gray-900">{c.code}</td>
                  <td className="px-4 py-3 capitalize text-gray-600">{c.type}</td>
                  <td className="px-4 py-3 text-gray-800 font-semibold">{c.value}{c.type === 'percentage' ? '%' : ' EGP'}</td>
                  <td className="px-4 py-3 text-gray-500">{c.uses_count}/{c.max_uses ?? '∞'}</td>
                  <td className="px-4 py-3 text-gray-400 text-xs">{c.expires_at ? new Date(c.expires_at).toLocaleDateString() : '—'}</td>
                  <td className="px-4 py-3"><span className={`px-2 py-0.5 rounded-full text-xs font-semibold ${c.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'}`}>{c.is_active ? 'Active' : 'Off'}</span></td>
                  <td className="px-4 py-3"><button onClick={() => del(c.id)} className="px-2.5 py-1 rounded-lg bg-red-50 text-red-500 text-xs font-semibold">Del</button></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
