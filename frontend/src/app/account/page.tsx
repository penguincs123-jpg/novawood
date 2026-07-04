'use client';

import React, { useEffect, useState } from 'react';
import Link from 'next/link';
import { useRouter, usePathname } from 'next/navigation';
import { useTranslation } from '@/lib/translations';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface User {
  id: number; first_name: string; last_name: string;
  email: string; phone?: string; role: string;
}

interface Order {
  id: number; created_at: string; status: string;
  total_amount: number; payment_method: string;
  items_count: number;
}

const STATUS_COLORS: Record<string, string> = {
  pending:    'bg-yellow-100 text-yellow-700',
  processing: 'bg-blue-100 text-blue-700',
  confirmed:  'bg-indigo-100 text-indigo-700',
  shipped:    'bg-purple-100 text-purple-700',
  delivered:  'bg-green-100 text-green-700',
  cancelled:  'bg-red-100 text-red-700',
  refunded:   'bg-gray-100 text-gray-700',
};

const NAV_ITEMS = [
  { id: 'dashboard', label: 'Dashboard',    emoji: '📊', href: '/account' },
  { id: 'orders',    label: 'My Orders',    emoji: '📦', href: '/account/orders' },
  { id: 'profile',   label: 'Profile',      emoji: '👤', href: '/account/profile' },
  { id: 'wishlist',  label: 'Wishlist',     emoji: '❤️', href: '/wishlist' },
];

function AccountLayout({ children, user, activeTab }: {
  children: React.ReactNode; user: User; activeTab: string;
}) {
  const { t } = useTranslation();
  const router = useRouter();

  const logout = () => {
    localStorage.removeItem('nova_wood_token');
    localStorage.removeItem('nova_wood_user');
    router.push('/login');
  };

  return (
    <div className="min-h-screen">
      <div className="py-12 bg-[var(--nw-dark)] text-center">
        <h1 className="text-3xl font-extrabold text-white mb-1">{t('account.dashboard')}</h1>
        <p className="text-white/50">Welcome back, {user.first_name}!</p>
      </div>

      <div className="max-w-[1280px] mx-auto px-6 py-10">
        <div className="grid lg:grid-cols-4 gap-8">
          {/* Sidebar */}
          <aside className="lg:col-span-1">
            <div className="bg-white rounded-2xl border border-gray-100 overflow-hidden">
              {/* User info */}
              <div className="p-5 bg-[var(--nw-cream)] text-center border-b border-gray-100">
                <div className="w-16 h-16 rounded-full bg-[var(--nw-wood)] text-white flex items-center justify-center text-2xl font-bold mx-auto mb-3">
                  {user.first_name.charAt(0).toUpperCase()}
                </div>
                <div className="font-bold text-[var(--nw-dark)]">{user.first_name} {user.last_name}</div>
                <div className="text-gray-500 text-xs mt-0.5">{user.email}</div>
              </div>
              <nav className="p-2">
                {NAV_ITEMS.map(item => (
                  <Link
                    key={item.id}
                    href={item.href}
                    className={`flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all ${
                      activeTab === item.id
                        ? 'bg-[var(--nw-wood)] text-white'
                        : 'text-gray-700 hover:bg-[var(--nw-cream)]'
                    }`}
                  >
                    <span>{item.emoji}</span> {item.label}
                  </Link>
                ))}
                {user.role === 'admin' && (
                  <Link href="/admin"
                    className="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-[var(--nw-wood)] hover:bg-[var(--nw-cream)] transition-all">
                    <span>🛡️</span> Admin Panel
                  </Link>
                )}
                <button
                  onClick={logout}
                  className="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition-all mt-1"
                  id="logout-btn"
                >
                  <span>🚪</span> {t('nav.logout')}
                </button>
              </nav>
            </div>
          </aside>

          {/* Main content */}
          <main className="lg:col-span-3">{children}</main>
        </div>
      </div>
    </div>
  );
}

// ── Dashboard ─────────────────────────────────────────────────────────────────
function Dashboard({ user, orders }: { user: User; orders: Order[] }) {
  const stats = [
    { label: 'Total Orders',   value: orders.length,                          icon: '📦', color: 'bg-blue-50 text-blue-600' },
    { label: 'Delivered',      value: orders.filter(o => o.status === 'delivered').length, icon: '✅', color: 'bg-green-50 text-green-600' },
    { label: 'Total Spent',    value: `${orders.reduce((a, o) => a + o.total_amount, 0).toLocaleString()} EGP`, icon: '💰', color: 'bg-amber-50 text-amber-600' },
    { label: 'Wishlist Items', value: 0,                                       icon: '❤️', color: 'bg-red-50 text-red-600' },
  ];

  return (
    <div className="space-y-6">
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        {stats.map(s => (
          <div key={s.label} className={`rounded-2xl p-5 ${s.color} bg-opacity-10 border border-current border-opacity-10`}>
            <div className="text-2xl mb-2">{s.icon}</div>
            <div className="text-xl font-extrabold">{s.value}</div>
            <div className="text-xs opacity-70 mt-0.5">{s.label}</div>
          </div>
        ))}
      </div>

      {/* Recent orders */}
      <div className="bg-white rounded-2xl border border-gray-100 p-6">
        <div className="flex items-center justify-between mb-4">
          <h2 className="font-bold text-[var(--nw-dark)]">Recent Orders</h2>
          <Link href="/account/orders" className="text-sm text-[var(--nw-wood)] hover:underline">View All →</Link>
        </div>
        {orders.slice(0, 3).length === 0 ? (
          <p className="text-gray-400 text-center py-6 text-sm">No orders yet</p>
        ) : (
          <div className="space-y-3">
            {orders.slice(0, 3).map(o => (
              <div key={o.id} className="flex items-center justify-between p-3 rounded-xl bg-gray-50">
                <div>
                  <div className="font-semibold text-sm text-[var(--nw-dark)]">Order #{o.id}</div>
                  <div className="text-xs text-gray-400">{new Date(o.created_at).toLocaleDateString()}</div>
                </div>
                <span className={`px-2.5 py-1 rounded-full text-xs font-semibold ${STATUS_COLORS[o.status] ?? 'bg-gray-100 text-gray-600'}`}>
                  {o.status}
                </span>
                <div className="font-bold text-sm">{o.total_amount.toLocaleString()} EGP</div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}

// ── Orders ────────────────────────────────────────────────────────────────────
function Orders({ orders }: { orders: Order[] }) {
  const { t } = useTranslation();

  if (orders.length === 0) {
    return (
      <div className="bg-white rounded-2xl border border-gray-100 p-12 text-center">
        <div className="text-5xl mb-4">📦</div>
        <h2 className="font-bold text-gray-700 mb-2">{t('orders.no_orders')}</h2>
        <p className="text-gray-400 text-sm mb-5">{t('orders.no_orders_desc')}</p>
        <Link href="/products" className="btn-primary-nw">{t('orders.start_shopping')}</Link>
      </div>
    );
  }

  return (
    <div className="bg-white rounded-2xl border border-gray-100 overflow-hidden">
      <div className="p-5 border-b border-gray-100">
        <h2 className="font-bold text-[var(--nw-dark)]">{t('orders.title')}</h2>
      </div>
      <div className="divide-y divide-gray-50">
        {orders.map(o => (
          <div key={o.id} className="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
              <div className="font-semibold text-[var(--nw-dark)]">{t('orders.order_id')}{o.id}</div>
              <div className="text-xs text-gray-400 mt-0.5">{new Date(o.created_at).toLocaleDateString()} · {o.items_count} items</div>
            </div>
            <span className={`px-3 py-1 rounded-full text-xs font-semibold self-start ${STATUS_COLORS[o.status] ?? 'bg-gray-100 text-gray-600'}`}>
              {o.status}
            </span>
            <div className="text-right">
              <div className="font-bold text-[var(--nw-dark)]">{o.total_amount.toLocaleString()} EGP</div>
              <Link href={`/account/orders/${o.id}`} className="text-xs text-[var(--nw-wood)] hover:underline mt-0.5 block">
                {t('orders.view_details')} →
              </Link>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

// ── Profile ───────────────────────────────────────────────────────────────────
function Profile({ user }: { user: User }) {
  const { t } = useTranslation();
  const [form, setForm] = useState({ first_name: user.first_name, last_name: user.last_name, phone: user.phone ?? '' });
  const [saving, setSaving] = useState(false);
  const [saved,  setSaved]  = useState(false);

  const save = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    const token = localStorage.getItem('nova_wood_token') ?? '';
    try {
      await fetch(`${API}/account/profile`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
        body: JSON.stringify(form),
      });
      setSaved(true);
      setTimeout(() => setSaved(false), 2500);
    } catch {}
    setSaving(false);
  };

  return (
    <div className="bg-white rounded-2xl border border-gray-100 p-6">
      <h2 className="font-bold text-[var(--nw-dark)] mb-5">{t('account.profile')}</h2>
      <form onSubmit={save} className="space-y-4 max-w-md">
        <div className="grid grid-cols-2 gap-4">
          <div>
            <label className="nw-label" htmlFor="prof-first">First Name</label>
            <input id="prof-first" className="nw-input" value={form.first_name}
              onChange={e => setForm(f => ({ ...f, first_name: e.target.value }))} />
          </div>
          <div>
            <label className="nw-label" htmlFor="prof-last">Last Name</label>
            <input id="prof-last" className="nw-input" value={form.last_name}
              onChange={e => setForm(f => ({ ...f, last_name: e.target.value }))} />
          </div>
        </div>
        <div>
          <label className="nw-label">Email (read-only)</label>
          <input className="nw-input bg-gray-50" value={user.email} readOnly />
        </div>
        <div>
          <label className="nw-label" htmlFor="prof-phone">Phone</label>
          <input id="prof-phone" className="nw-input" value={form.phone}
            onChange={e => setForm(f => ({ ...f, phone: e.target.value }))} />
        </div>
        <button type="submit" className="btn-primary-nw" disabled={saving} id="save-profile-btn">
          {saving ? 'Saving…' : saved ? '✓ Saved!' : t('account.save_changes')}
        </button>
      </form>
    </div>
  );
}

// ── Main Account Page ─────────────────────────────────────────────────────────
export default function AccountPage() {
  const router = useRouter();
  const pathname = usePathname();
  const [user, setUser]     = useState<User | null>(null);
  const [orders, setOrders] = useState<Order[]>([]);
  const [loading, setLoading] = useState(true);

  const activeTab = pathname.includes('/orders') ? 'orders'
    : pathname.includes('/profile') ? 'profile'
    : 'dashboard';

  useEffect(() => {
    const u = localStorage.getItem('nova_wood_user');
    const t = localStorage.getItem('nova_wood_token');
    if (!u || !t) { router.push('/login'); return; }
    setUser(JSON.parse(u));

    (async () => {
      try {
        const r = await fetch(`${API}/account/orders`, {
          headers: { Authorization: `Bearer ${t}` },
        });
        const j = await r.json();
        setOrders(j.data ?? j ?? []);
      } catch {}
      setLoading(false);
    })();
  }, [router]);

  if (!user || loading) {
    return (
      <div className="min-h-[60vh] flex items-center justify-center">
        <div className="animate-spin w-8 h-8 border-3 border-[var(--nw-wood)] border-t-transparent rounded-full" />
      </div>
    );
  }

  const content = activeTab === 'orders' ? <Orders orders={orders} />
    : activeTab === 'profile' ? <Profile user={user} />
    : <Dashboard user={user} orders={orders} />;

  return <AccountLayout user={user} activeTab={activeTab}>{content}</AccountLayout>;
}
