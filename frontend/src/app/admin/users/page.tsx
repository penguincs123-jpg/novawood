'use client';
import React, { useEffect, useState, useCallback } from 'react';
const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';
interface User { id: number; first_name: string; last_name: string; email: string; phone?: string; role: string; is_active: boolean; created_at: string; orders_count?: number; }
export default function AdminUsersPage() {
  const [users, setUsers] = useState<User[]>([]);
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);
  const [total, setTotal] = useState(0);
  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const hdr = () => ({ Authorization: `Bearer ${token()}` });
  const load = useCallback(async () => {
    setLoading(true);
    const p = new URLSearchParams({ page: String(page), limit: '20', ...(search && { q: search }) });
    try {
      const r = await fetch(`${API}/admin/users?${p}`, { headers: hdr() });
      const j = await r.json();
      setUsers(j.data ?? []); setTotal(j.meta?.total ?? 0);
    } catch {} setLoading(false);
  }, [page, search]);
  useEffect(() => { load(); }, [load]);
  const toggleActive = async (id: number, cur: boolean) => {
    await fetch(`${API}/admin/users/${id}/toggle-active`, { method: 'PATCH', headers: { ...hdr(), 'Content-Type': 'application/json' }, body: JSON.stringify({ is_active: !cur }) });
    setUsers(prev => prev.map(u => u.id === id ? { ...u, is_active: !cur } : u));
  };
  return (
    <div className="space-y-5">
      <div className="flex items-center justify-between">
        <div><h1 className="text-xl font-extrabold text-gray-900">Customers</h1><p className="text-gray-500 text-sm">{total} registered users</p></div>
      </div>
      <div className="bg-white rounded-xl border border-gray-100 p-3">
        <input type="search" className="nw-input py-2 text-sm max-w-xs" placeholder="Search customers…" value={search} onChange={e => { setSearch(e.target.value); setPage(1); }} id="admin-users-search" />
      </div>
      <div className="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50/60">
                {['#', 'Name', 'Email', 'Phone', 'Role', 'Orders', 'Joined', 'Status'].map(h => (
                  <th key={h} className="px-4 py-3 text-left text-xs text-gray-500 font-semibold uppercase tracking-wider">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {loading ? (
                <tr><td colSpan={8} className="px-4 py-10 text-center text-gray-400">Loading…</td></tr>
              ) : users.map(u => (
                <tr key={u.id} className="hover:bg-gray-50/50 transition-colors">
                  <td className="px-4 py-3 text-gray-400 text-xs">{u.id}</td>
                  <td className="px-4 py-3 font-medium text-gray-900">{u.first_name} {u.last_name}</td>
                  <td className="px-4 py-3 text-gray-500">{u.email}</td>
                  <td className="px-4 py-3 text-gray-500">{u.phone ?? '—'}</td>
                  <td className="px-4 py-3"><span className={`px-2 py-0.5 rounded-full text-xs font-semibold ${u.role === 'admin' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'}`}>{u.role}</span></td>
                  <td className="px-4 py-3 text-gray-500">{u.orders_count ?? 0}</td>
                  <td className="px-4 py-3 text-gray-400 text-xs">{new Date(u.created_at).toLocaleDateString()}</td>
                  <td className="px-4 py-3">
                    <button onClick={() => toggleActive(u.id, u.is_active)}
                      className={`px-2.5 py-1 rounded-full text-xs font-semibold ${u.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-500'}`}>
                      {u.is_active ? 'Active' : 'Blocked'}
                    </button>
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
