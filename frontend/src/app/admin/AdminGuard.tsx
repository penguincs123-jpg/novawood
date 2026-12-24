'use client';

import React, { useEffect, useState } from 'react';
import { useRouter } from 'next/navigation';
import AdminLayout from './AdminLayout';

export default function AdminGuard({ children }: { children: React.ReactNode }) {
  const router = useRouter();
  const [ready, setReady] = useState(false);

  useEffect(() => {
    const token = localStorage.getItem('nova_wood_token');
    const user  = localStorage.getItem('nova_wood_user');
    if (!token || !user) { router.replace('/login'); return; }
    try {
      const u = JSON.parse(user);
      if (u.role !== 'admin' && u.role !== 'super_admin') {
        router.replace('/account');
        return;
      }
    } catch {
      router.replace('/login');
      return;
    }
    setReady(true);
  }, [router]);

  if (!ready) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-gray-50">
        <div className="animate-spin w-8 h-8 border-2 border-[var(--nw-wood)] border-t-transparent rounded-full" />
      </div>
    );
  }

  return <AdminLayout>{children}</AdminLayout>;
}
