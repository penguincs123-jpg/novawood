'use client';

import React, { useEffect, useState } from 'react';
import { useParams } from 'next/navigation';
import Link from 'next/link';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

const STATUS_CHIP: Record<string, string> = {
  pending:'bg-yellow-100 text-yellow-700', processing:'bg-blue-100 text-blue-700',
  confirmed:'bg-indigo-100 text-indigo-700', shipped:'bg-purple-100 text-purple-700',
  delivered:'bg-green-100 text-green-700', cancelled:'bg-red-100 text-red-700', refunded:'bg-gray-100 text-gray-600',
};

const ALL_STATUSES = ['pending','processing','confirmed','shipped','delivered','cancelled','refunded'];

export default function AdminOrderDetailPage() {
  const params = useParams();
  const orderId = params.id as string;
  const [order, setOrder] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const [status, setStatus] = useState('');
  const [note,   setNote]   = useState('');
  const [saving, setSaving] = useState(false);

  const token = () => localStorage.getItem('nova_wood_token') ?? '';

  useEffect(() => {
    fetch(`${API}/admin/orders/${orderId}`, { headers: { Authorization: `Bearer ${token()}` } })
      .then(r => r.json()).then(j => { setOrder(j.data ?? j); setStatus(j.data?.status ?? j.status ?? ''); })
      .catch(() => {}).finally(() => setLoading(false));
  }, [orderId]);

  const saveStatus = async () => {
    setSaving(true);
    await fetch(`${API}/admin/orders/${orderId}/status`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token()}` },
      body: JSON.stringify({ status, note }),
    });
    setOrder((o: any) => ({ ...o, status }));
    setSaving(false);
  };

  if (loading) return <div className="text-center py-20 text-gray-400">Loading…</div>;
  if (!order)  return <div className="text-center py-20 text-gray-400">Order not found.</div>;

  const items = order.items ?? [];

  return (
    <div className="space-y-5 max-w-4xl">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-xl font-extrabold text-gray-900">Order #{order.order_number ?? orderId}</h1>
          <p className="text-gray-500 text-sm">{new Date(order.created_at).toLocaleString()}</p>
        </div>
        <Link href="/admin/orders" className="btn-outline-nw py-2 text-sm">← Back</Link>
      </div>

      <div className="grid md:grid-cols-3 gap-5">
        {/* Customer */}
        <div className="bg-white rounded-xl border border-gray-100 p-5">
          <h3 className="font-bold text-gray-700 text-sm uppercase tracking-wider mb-3">Customer</h3>
          <div className="space-y-1 text-sm text-gray-600">
            <p className="font-semibold text-gray-900">{order.full_name ?? `${order.first_name ?? ''} ${order.last_name ?? ''}`}</p>
            <p>{order.email}</p>
            <p>{order.phone}</p>
          </div>
        </div>

        {/* Shipping */}
        <div className="bg-white rounded-xl border border-gray-100 p-5">
          <h3 className="font-bold text-gray-700 text-sm uppercase tracking-wider mb-3">Shipping Address</h3>
          <div className="text-sm text-gray-600 space-y-0.5">
            <p>{order.address}</p>
            {order.address_line2 && <p>{order.address_line2}</p>}
            <p>{order.city}, {order.state}</p>
            <p>{order.country}</p>
          </div>
        </div>

        {/* Payment */}
        <div className="bg-white rounded-xl border border-gray-100 p-5">
          <h3 className="font-bold text-gray-700 text-sm uppercase tracking-wider mb-3">Payment</h3>
          <div className="text-sm text-gray-600 space-y-1.5">
            <p className="capitalize">{order.payment_method?.replace(/_/g,' ')}</p>
            <div className="flex justify-between">
              <span>Subtotal:</span><span className="font-semibold">{order.subtotal?.toLocaleString()} EGP</span>
            </div>
            {order.discount_amount > 0 && (
              <div className="flex justify-between text-green-600">
                <span>Discount:</span><span>-{order.discount_amount?.toLocaleString()} EGP</span>
              </div>
            )}
            <div className="flex justify-between">
              <span>Shipping:</span><span className="font-semibold">{order.shipping_cost > 0 ? `${order.shipping_cost} EGP` : 'Free'}</span>
            </div>
            <div className="flex justify-between text-base font-bold border-t border-gray-100 pt-1.5 mt-1.5">
              <span>Total:</span><span className="text-[var(--nw-wood)]">{order.total_amount?.toLocaleString()} EGP</span>
            </div>
          </div>
        </div>
      </div>

      {/* Items */}
      <div className="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div className="px-5 py-4 border-b border-gray-50">
          <h3 className="font-bold text-gray-900">Order Items ({items.length})</h3>
        </div>
        <table className="w-full text-sm">
          <thead>
            <tr className="border-b border-gray-50 bg-gray-50/60">
              {['Product', 'SKU', 'Qty', 'Unit Price', 'Total'].map(h => (
                <th key={h} className="px-4 py-2.5 text-left text-xs text-gray-500 font-semibold">{h}</th>
              ))}
            </tr>
          </thead>
          <tbody className="divide-y divide-gray-50">
            {items.map((item: any, i: number) => (
              <tr key={i} className="hover:bg-gray-50/50">
                <td className="px-4 py-3 font-medium text-gray-800">{item.product_name ?? item.name}</td>
                <td className="px-4 py-3 text-gray-400 font-mono text-xs">{item.sku ?? '—'}</td>
                <td className="px-4 py-3 text-gray-600">{item.quantity}</td>
                <td className="px-4 py-3 text-gray-600">{item.unit_price?.toLocaleString()} EGP</td>
                <td className="px-4 py-3 font-semibold text-gray-900">{(item.unit_price * item.quantity).toLocaleString()} EGP</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {/* Status Update */}
      <div className="bg-white rounded-xl border border-gray-100 p-5">
        <h3 className="font-bold text-gray-900 mb-4">Update Status</h3>
        <div className="flex flex-wrap gap-3 items-end">
          <div>
            <label className="nw-label text-xs" htmlFor="order-status-sel">New Status</label>
            <select id="order-status-sel" className="nw-input py-2 text-sm" value={status} onChange={e => setStatus(e.target.value)}>
              {ALL_STATUSES.map(s => <option key={s} value={s}>{s}</option>)}
            </select>
          </div>
          <div className="flex-1 min-w-[200px]">
            <label className="nw-label text-xs" htmlFor="order-status-note">Note (optional)</label>
            <input id="order-status-note" className="nw-input py-2 text-sm" value={note}
              onChange={e => setNote(e.target.value)} placeholder="Add a note…" />
          </div>
          <button onClick={saveStatus} disabled={saving} className="btn-primary-nw py-2.5 text-sm" id="update-order-status-btn">
            {saving ? 'Saving…' : 'Update Status'}
          </button>
        </div>
        <div className="mt-3">
          <span className={`px-3 py-1.5 rounded-full text-xs font-semibold ${STATUS_CHIP[order.status] ?? 'bg-gray-100 text-gray-600'}`}>
            Current: {order.status}
          </span>
        </div>
      </div>

      {/* Notes */}
      {order.notes && (
        <div className="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800">
          <strong>Customer Notes:</strong> {order.notes}
        </div>
      )}
    </div>
  );
}
