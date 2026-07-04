'use client';

import React, { useEffect, useState, useCallback } from 'react';
import Link from 'next/link';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface Order {
  id: number; order_number?: string; created_at: string; status: string;
  total_amount: number; payment_method: string;
  first_name?: string; last_name?: string; email?: string; phone?: string;
  items_count?: number;
}

interface Meta { total: number; page: number; totalPages: number; }

const STATUSES = ['', 'pending', 'processing', 'confirmed', 'shipped', 'delivered', 'cancelled', 'refunded'];

const STATUS_CHIP: Record<string, string> = {
  pending:    'bg-yellow-100 text-yellow-700',
  processing: 'bg-blue-100 text-blue-700',
  confirmed:  'bg-indigo-100 text-indigo-700',
  shipped:    'bg-purple-100 text-purple-700',
  delivered:  'bg-green-100 text-green-700',
  cancelled:  'bg-red-100 text-red-700',
  refunded:   'bg-gray-100 text-gray-600',
};

export default function AdminOrdersPage() {
  const [orders,  setOrders]  = useState<Order[]>([]);
  const [meta,    setMeta]    = useState<Meta | null>(null);
  const [loading, setLoading] = useState(true);
  const [status,  setStatus]  = useState('');
  const [page,    setPage]    = useState(1);

  const token = () => localStorage.getItem('nova_wood_token') ?? '';

  const load = useCallback(async () => {
    setLoading(true);
    const p = new URLSearchParams({ page: String(page), limit: '20', ...(status && { status }) });
    try {
      const r = await fetch(`${API}/admin/orders?${p}`, { headers: { Authorization: `Bearer ${token()}` } });
      const j = await r.json();
      setOrders(j.data ?? []);
      setMeta(j.meta ?? null);
    } catch {}
    setLoading(false);
  }, [page, status]);

  useEffect(() => { load(); }, [load]);

  const updateStatus = async (id: number, newStatus: string) => {
    await fetch(`${API}/admin/orders/${id}/status`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token()}` },
      body: JSON.stringify({ status: newStatus }),
    });
    setOrders(prev => prev.map(o => o.id === id ? { ...o, status: newStatus } : o));
  };

  return (
    <div className="space-y-5">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-xl font-extrabold text-gray-900">Orders</h1>
          <p className="text-gray-500 text-sm">Manage and update customer orders</p>
        </div>
        {meta && <span className="text-sm text-gray-400">{meta.total} total orders</span>}
      </div>

      {/* Status filter tabs */}
      <div className="flex flex-wrap gap-2 bg-white rounded-xl border border-gray-100 p-3">
        {STATUSES.map(s => (
          <button key={s || 'all'}
            onClick={() => { setStatus(s); setPage(1); }}
            className={`px-3 py-1.5 rounded-lg text-xs font-semibold transition-all ${
              status === s ? 'bg-[var(--nw-wood)] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
            }`}>
            {s || 'All Orders'}
          </button>
        ))}
      </div>

      {/* Table */}
      <div className="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50/60">
                {['Order', 'Customer', 'Date', 'Items', 'Total', 'Payment', 'Status', 'Action'].map(h => (
                  <th key={h} className="px-4 py-3 text-left text-xs text-gray-500 font-semibold uppercase tracking-wider whitespace-nowrap">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {loading ? (
                <tr><td colSpan={8} className="px-4 py-10 text-center text-gray-400">Loading…</td></tr>
              ) : orders.length === 0 ? (
                <tr><td colSpan={8} className="px-4 py-10 text-center text-gray-400">No orders found</td></tr>
              ) : orders.map(o => (
                <tr key={o.id} className="hover:bg-gray-50/50 transition-colors">
                  <td className="px-4 py-3 font-bold text-gray-900">#{o.order_number ?? o.id}</td>
                  <td className="px-4 py-3">
                    <div className="font-medium text-gray-800">{o.first_name} {o.last_name}</div>
                    <div className="text-xs text-gray-400">{o.email}</div>
                    {o.phone && <div className="text-xs text-gray-400">{o.phone}</div>}
                  </td>
                  <td className="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">
                    {new Date(o.created_at).toLocaleDateString()}<br />
                    <span className="text-gray-300">{new Date(o.created_at).toLocaleTimeString()}</span>
                  </td>
                  <td className="px-4 py-3 text-gray-600">{o.items_count ?? '—'}</td>
                  <td className="px-4 py-3 font-bold text-gray-900 whitespace-nowrap">{o.total_amount.toLocaleString()} EGP</td>
                  <td className="px-4 py-3 text-xs text-gray-500 capitalize">{o.payment_method?.replace(/_/g, ' ')}</td>
                  <td className="px-4 py-3">
                    <select
                      value={o.status}
                      onChange={e => updateStatus(o.id, e.target.value)}
                      className={`text-xs font-semibold rounded-full px-2.5 py-1.5 border-0 outline-none cursor-pointer ${STATUS_CHIP[o.status] ?? 'bg-gray-100 text-gray-600'}`}
                      aria-label={`Order ${o.id} status`}
                    >
                      {STATUSES.slice(1).map(s => <option key={s} value={s}>{s}</option>)}
                    </select>
                  </td>
                  <td className="px-4 py-3">
                    <Link href={`/admin/orders/${o.id}`}
                      className="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 text-xs font-semibold hover:bg-indigo-100 transition-colors">
                      View
                    </Link>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        {/* Pagination */}
        {(meta?.totalPages ?? 1) > 1 && (
          <div className="flex items-center justify-between px-5 py-3.5 border-t border-gray-50">
            <span className="text-xs text-gray-500">Page {page} of {meta?.totalPages}</span>
            <div className="flex gap-2">
              <button disabled={page === 1} onClick={() => setPage(p => p - 1)}
                className="px-3 py-1.5 rounded-lg border border-gray-200 text-xs disabled:opacity-40">← Prev</button>
              <button disabled={page === meta?.totalPages} onClick={() => setPage(p => p + 1)}
                className="px-3 py-1.5 rounded-lg border border-gray-200 text-xs disabled:opacity-40">Next →</button>
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
