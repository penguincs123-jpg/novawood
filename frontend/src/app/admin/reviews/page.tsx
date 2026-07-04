'use client';
import React, { useEffect, useState } from 'react';
const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';
interface Review { id: number; product_name?: string; user_name?: string; rating: number; comment?: string; is_approved: boolean; created_at: string; }
export default function AdminReviewsPage() {
  const [reviews, setReviews] = useState<Review[]>([]);
  const [loading, setLoading] = useState(true);
  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const hdr = () => ({ Authorization: `Bearer ${token()}` });
  useEffect(() => {
    fetch(`${API}/admin/reviews?limit=50`, { headers: hdr() }).then(r => r.json())
      .then(j => setReviews(j.data ?? [])).catch(() => {}).finally(() => setLoading(false));
  }, []);
  const approve = async (id: number, val: boolean) => {
    await fetch(`${API}/admin/reviews/${id}/approve`, { method: 'PATCH', headers: { ...hdr(), 'Content-Type': 'application/json' }, body: JSON.stringify({ is_approved: val }) });
    setReviews(prev => prev.map(r => r.id === id ? { ...r, is_approved: val } : r));
  };
  const del = async (id: number) => {
    if (!confirm('Delete review?')) return;
    await fetch(`${API}/admin/reviews/${id}`, { method: 'DELETE', headers: hdr() });
    setReviews(prev => prev.filter(r => r.id !== id));
  };
  const stars = (n: number) => '★'.repeat(n) + '☆'.repeat(5 - n);
  return (
    <div className="space-y-5">
      <h1 className="text-xl font-extrabold text-gray-900">Reviews</h1>
      <div className="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <table className="w-full text-sm">
          <thead>
            <tr className="border-b border-gray-100 bg-gray-50/60">
              {['Product', 'Customer', 'Rating', 'Comment', 'Status', 'Date', 'Actions'].map(h => (
                <th key={h} className="px-4 py-3 text-left text-xs text-gray-500 font-semibold uppercase">{h}</th>
              ))}
            </tr>
          </thead>
          <tbody className="divide-y divide-gray-50">
            {loading ? (
              <tr><td colSpan={7} className="px-4 py-10 text-center text-gray-400">Loading…</td></tr>
            ) : reviews.map(r => (
              <tr key={r.id} className="hover:bg-gray-50/50">
                <td className="px-4 py-3 font-medium text-gray-800 max-w-[160px] truncate">{r.product_name ?? '—'}</td>
                <td className="px-4 py-3 text-gray-600">{r.user_name ?? 'Guest'}</td>
                <td className="px-4 py-3 text-amber-500">{stars(r.rating)}</td>
                <td className="px-4 py-3 text-gray-500 max-w-[200px] truncate">{r.comment ?? '—'}</td>
                <td className="px-4 py-3">
                  <span className={`px-2 py-0.5 rounded-full text-xs font-semibold ${r.is_approved ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'}`}>
                    {r.is_approved ? 'Approved' : 'Pending'}
                  </span>
                </td>
                <td className="px-4 py-3 text-gray-400 text-xs">{new Date(r.created_at).toLocaleDateString()}</td>
                <td className="px-4 py-3 flex gap-1.5">
                  <button onClick={() => approve(r.id, !r.is_approved)}
                    className={`px-2.5 py-1 rounded-lg text-xs font-semibold ${r.is_approved ? 'bg-yellow-50 text-yellow-600' : 'bg-green-50 text-green-600'} hover:opacity-80`}>
                    {r.is_approved ? 'Unapprove' : 'Approve'}
                  </button>
                  <button onClick={() => del(r.id)} className="px-2.5 py-1 rounded-lg bg-red-50 text-red-500 text-xs font-semibold hover:bg-red-100">Del</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
