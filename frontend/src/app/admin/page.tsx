'use client';

import React, { useEffect, useState } from 'react';
import Link from 'next/link';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface Stats {
  total_products: number; total_orders: number;
  total_customers: number; total_revenue: number;
  pending_orders: number; low_stock_count: number;
  unread_messages: number; monthly_revenue: number;
}

interface RecentOrder {
  id: number; order_number?: string; created_at: string;
  status: string; total_amount: number;
  first_name?: string; last_name?: string; email?: string;
}

const STATUS_CHIP: Record<string, string> = {
  pending:    'bg-yellow-100 text-yellow-700',
  processing: 'bg-blue-100 text-blue-700',
  confirmed:  'bg-indigo-100 text-indigo-700',
  shipped:    'bg-purple-100 text-purple-700',
  delivered:  'bg-green-100 text-green-700',
  cancelled:  'bg-red-100 text-red-700',
  refunded:   'bg-gray-100 text-gray-600',
};

function StatCard({ label, value, icon, trend, color = 'bg-blue-50 text-blue-600' }: {
  label: string; value: string | number; icon: string; trend?: string; color?: string;
}) {
  return (
    <div className="bg-white rounded-2xl border border-gray-100 p-5 hover:shadow-md transition-shadow">
      <div className="flex items-start justify-between">
        <div>
          <p className="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">{label}</p>
          <p className="text-2xl font-extrabold text-gray-900">{value}</p>
          {trend && <p className="text-xs text-green-600 font-medium mt-1">{trend}</p>}
        </div>
        <div className={`w-11 h-11 rounded-xl flex items-center justify-center text-xl ${color} bg-opacity-15`}>
          {icon}
        </div>
      </div>
    </div>
  );
}

export default function AdminDashboard() {
  const [stats,   setStats]   = useState<Stats | null>(null);
  const [orders,  setOrders]  = useState<RecentOrder[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const token = localStorage.getItem('nova_wood_token') ?? '';
    const headers = { Authorization: `Bearer ${token}` };

    Promise.all([
      fetch(`${API}/admin/dashboard`, { headers }).then(r => r.json()),
      fetch(`${API}/admin/orders?limit=8&page=1`,  { headers }).then(r => r.json()),
    ]).then(([s, o]) => {
      setStats(s.data ?? s);
      setOrders(o.data ?? []);
    }).catch(() => {}).finally(() => setLoading(false));
  }, []);

  if (loading) {
    return (
      <div className="space-y-6 animate-pulse">
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
          {Array.from({ length: 8 }).map((_, i) => (
            <div key={i} className="h-28 bg-gray-100 rounded-2xl" />
          ))}
        </div>
      </div>
    );
  }

  const statCards = [
    { label: 'Total Revenue',     value: `${(stats?.total_revenue ?? 0).toLocaleString()} EGP`, icon: '💰', color: 'bg-green-50 text-green-600' },
    { label: 'Monthly Revenue',   value: `${(stats?.monthly_revenue ?? 0).toLocaleString()} EGP`, icon: '📈', color: 'bg-emerald-50 text-emerald-600' },
    { label: 'Total Orders',      value: stats?.total_orders ?? 0,      icon: '📦', color: 'bg-blue-50 text-blue-600' },
    { label: 'Pending Orders',    value: stats?.pending_orders ?? 0,    icon: '⏳', color: 'bg-yellow-50 text-yellow-600' },
    { label: 'Products',          value: stats?.total_products ?? 0,    icon: '🪑', color: 'bg-indigo-50 text-indigo-600' },
    { label: 'Low Stock',         value: stats?.low_stock_count ?? 0,   icon: '⚠️', color: 'bg-red-50 text-red-600' },
    { label: 'Customers',         value: stats?.total_customers ?? 0,   icon: '👥', color: 'bg-purple-50 text-purple-600' },
    { label: 'Unread Messages',   value: stats?.unread_messages ?? 0,   icon: '✉️', color: 'bg-orange-50 text-orange-600' },
  ];

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-extrabold text-gray-900">Dashboard</h1>
          <p className="text-gray-500 text-sm mt-0.5">Welcome back! Here's what's happening.</p>
        </div>
        <div className="text-sm text-gray-400">{new Date().toLocaleDateString('en-EG', { weekday: 'long', day: 'numeric', month: 'long' })}</div>
      </div>

      {/* Stats Grid */}
      <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {statCards.map(s => <StatCard key={s.label} {...s} />)}
      </div>

      {/* Quick actions */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-3">
        {[
          { href: '/admin/products/new', label: 'Add Product',    icon: '➕', bg: 'bg-[var(--nw-wood)] text-white' },
          { href: '/admin/orders',       label: 'View Orders',    icon: '📦', bg: 'bg-indigo-600 text-white' },
          { href: '/admin/messages',     label: 'Messages',       icon: '✉️', bg: 'bg-orange-500 text-white' },
          { href: '/admin/settings',     label: 'Settings',       icon: '⚙️', bg: 'bg-gray-700 text-white' },
        ].map(a => (
          <Link key={a.href} href={a.href}
            className={`flex items-center gap-3 p-4 rounded-xl font-semibold text-sm transition-all hover:opacity-90 hover:shadow-md ${a.bg}`}>
            <span className="text-lg">{a.icon}</span> {a.label}
          </Link>
        ))}
      </div>

      {/* Recent Orders */}
      <div className="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div className="flex items-center justify-between px-6 py-4 border-b border-gray-50">
          <h2 className="font-bold text-gray-900">Recent Orders</h2>
          <Link href="/admin/orders" className="text-sm text-[var(--nw-wood)] hover:underline font-medium">View all →</Link>
        </div>
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-50">
                {['Order', 'Customer', 'Date', 'Status', 'Total', 'Action'].map(h => (
                  <th key={h} className="px-5 py-3 text-left text-xs text-gray-500 font-semibold uppercase tracking-wider">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {orders.length === 0 ? (
                <tr>
                  <td colSpan={6} className="px-5 py-10 text-center text-gray-400">No orders yet</td>
                </tr>
              ) : orders.map(o => (
                <tr key={o.id} className="hover:bg-gray-50/60 transition-colors">
                  <td className="px-5 py-3.5 font-semibold text-gray-900">#{o.order_number ?? o.id}</td>
                  <td className="px-5 py-3.5">
                    <div className="font-medium text-gray-800">{o.first_name} {o.last_name}</div>
                    <div className="text-xs text-gray-400">{o.email}</div>
                  </td>
                  <td className="px-5 py-3.5 text-gray-500 whitespace-nowrap">
                    {new Date(o.created_at).toLocaleDateString()}
                  </td>
                  <td className="px-5 py-3.5">
                    <span className={`px-2.5 py-1 rounded-full text-xs font-semibold ${STATUS_CHIP[o.status] ?? 'bg-gray-100 text-gray-600'}`}>
                      {o.status}
                    </span>
                  </td>
                  <td className="px-5 py-3.5 font-bold text-gray-900">{o.total_amount.toLocaleString()} EGP</td>
                  <td className="px-5 py-3.5">
                    <Link href={`/admin/orders/${o.id}`}
                      className="text-xs text-[var(--nw-wood)] hover:underline font-medium">View →</Link>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
