'use client';
import React, { useEffect, useState } from 'react';
const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';
interface Subscriber { id: number; email: string; is_active: boolean; created_at: string; }
export default function AdminNewsletterPage() {
  const [subs, setSubs] = useState<Subscriber[]>([]);
  const [loading, setLoading] = useState(true);
  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const hdr = () => ({ Authorization: `Bearer ${token()}` });
  useEffect(() => {
    fetch(`${API}/admin/newsletter?limit=100`, { headers: hdr() }).then(r => r.json())
      .then(j => setSubs(j.data ?? [])).catch(() => {}).finally(() => setLoading(false));
  }, []);
  const del = async (id: number) => {
    if (!confirm('Remove subscriber?')) return;
    await fetch(`${API}/admin/newsletter/${id}`, { method: 'DELETE', headers: hdr() });
    setSubs(prev => prev.filter(s => s.id !== id));
  };
  const active = subs.filter(s => s.is_active).length;
  return (
    <div className="space-y-5">
      <div className="flex items-center justify-between">
        <div><h1 className="text-xl font-extrabold text-gray-900">Newsletter</h1><p className="text-gray-500 text-sm">{active} active subscribers</p></div>
        <a href={`${API}/admin/newsletter/export?token=${token()}`} className="btn-outline-nw py-2 text-sm">⬇ Export CSV</a>
      </div>
      <div className="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <table className="w-full text-sm">
          <thead>
            <tr className="border-b border-gray-100 bg-gray-50/60">
              {['Email', 'Status', 'Subscribed On', 'Action'].map(h => (
                <th key={h} className="px-4 py-3 text-left text-xs text-gray-500 font-semibold uppercase">{h}</th>
              ))}
            </tr>
          </thead>
          <tbody className="divide-y divide-gray-50">
            {loading ? (
              <tr><td colSpan={4} className="px-4 py-10 text-center text-gray-400">Loading…</td></tr>
            ) : subs.map(s => (
              <tr key={s.id} className="hover:bg-gray-50/50">
                <td className="px-4 py-3 text-gray-800">{s.email}</td>
                <td className="px-4 py-3"><span className={`px-2 py-0.5 rounded-full text-xs font-semibold ${s.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'}`}>{s.is_active ? 'Active' : 'Unsubscribed'}</span></td>
                <td className="px-4 py-3 text-gray-400 text-xs">{new Date(s.created_at).toLocaleDateString()}</td>
                <td className="px-4 py-3">
                  <button onClick={() => del(s.id)} className="px-2.5 py-1 rounded-lg bg-red-50 text-red-500 text-xs font-semibold hover:bg-red-100">Remove</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
