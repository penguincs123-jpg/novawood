'use client';

import React, { useState } from 'react';
import Link from 'next/link';
import { usePathname, useRouter } from 'next/navigation';

const NAV = [
  { href: '/admin',             label: 'Dashboard',   emoji: '📊', exact: true },
  { href: '/admin/products',    label: 'Products',    emoji: '🪑' },
  { href: '/admin/categories',  label: 'Categories',  emoji: '📁' },
  { href: '/admin/orders',      label: 'Orders',      emoji: '📦' },
  { href: '/admin/users',       label: 'Customers',   emoji: '👥' },
  { href: '/admin/reviews',     label: 'Reviews',     emoji: '⭐' },
  { href: '/admin/messages',    label: 'Messages',    emoji: '✉️' },
  { href: '/admin/sliders',     label: 'Sliders',     emoji: '🖼️' },
  { href: '/admin/coupons',     label: 'Coupons',     emoji: '🏷️' },
  { href: '/admin/newsletter',  label: 'Newsletter',  emoji: '📧' },
  { href: '/admin/settings',    label: 'Settings',    emoji: '⚙️' },
];

function SidebarLink({ href, label, emoji, exact }: { href: string; label: string; emoji: string; exact?: boolean }) {
  const pathname = usePathname();
  const active = exact ? pathname === href : pathname.startsWith(href) && href !== '/admin' || (href === '/admin' && pathname === '/admin');

  return (
    <Link href={href}
      className={`flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all ${
        active
          ? 'bg-[var(--nw-wood)] text-white shadow-md'
          : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'
      }`}
    >
      <span className="text-base w-5 text-center">{emoji}</span>
      {label}
    </Link>
  );
}

export default function AdminLayout({ children }: { children: React.ReactNode }) {
  const router = useRouter();
  const [sidebarOpen, setSidebarOpen] = useState(false);

  const logout = () => {
    localStorage.removeItem('nova_wood_token');
    localStorage.removeItem('nova_wood_user');
    router.push('/login');
  };

  return (
    <div className="flex h-screen bg-gray-50 overflow-hidden">
      {/* Sidebar */}
      <aside className={`fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 flex flex-col
        transition-transform duration-300 lg:static lg:translate-x-0 lg:flex
        ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'}`}>

        {/* Logo */}
        <div className="px-4 py-5 border-b border-gray-100">
          <Link href="/admin" className="flex items-center gap-2">
            <div className="w-8 h-8 rounded-lg bg-[var(--nw-wood)] flex items-center justify-center text-white font-bold text-sm">N</div>
            <div>
              <div className="font-extrabold text-gray-900 text-sm leading-tight">NOVA WOOD</div>
              <div className="text-xs text-gray-400">Admin Panel</div>
            </div>
          </Link>
        </div>

        {/* Nav */}
        <nav className="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
          {NAV.map(n => <SidebarLink key={n.href} {...n} />)}
        </nav>

        {/* Footer */}
        <div className="px-3 py-4 border-t border-gray-100 space-y-1">
          <Link href="/" target="_blank"
            className="flex items-center gap-3 px-3 py-2 rounded-xl text-sm text-gray-500 hover:bg-gray-100 transition-colors">
            <span>🌐</span> View Store
          </Link>
          <button onClick={logout}
            className="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-sm text-red-500 hover:bg-red-50 transition-colors">
            <span>🚪</span> Logout
          </button>
        </div>
      </aside>

      {/* Mobile overlay */}
      {sidebarOpen && (
        <div className="fixed inset-0 z-40 bg-black/50 lg:hidden" onClick={() => setSidebarOpen(false)} />
      )}

      {/* Main */}
      <div className="flex-1 flex flex-col overflow-hidden">
        {/* Top bar */}
        <header className="bg-white border-b border-gray-200 px-6 py-3.5 flex items-center justify-between flex-shrink-0">
          <button onClick={() => setSidebarOpen(v => !v)}
            className="lg:hidden w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-gray-600"
            aria-label="Toggle sidebar">
            ☰
          </button>
          <div className="flex items-center gap-3 ms-auto">
            <span className="text-sm text-gray-500">Admin Panel</span>
            <div className="w-8 h-8 rounded-full bg-[var(--nw-wood)] text-white flex items-center justify-center text-sm font-bold">A</div>
          </div>
        </header>

        {/* Page content */}
        <main className="flex-1 overflow-y-auto p-6">
          {children}
        </main>
      </div>
    </div>
  );
}
