'use client';

import React, { useEffect, useState, useCallback } from 'react';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface Message {
  id: number; name: string; email: string; phone?: string;
  subject?: string; message: string; is_read: boolean; created_at: string;
}
interface Meta { total: number; page: number; totalPages: number; }

export default function AdminMessagesPage() {
  const [msgs,     setMsgs]     = useState<Message[]>([]);
  const [meta,     setMeta]     = useState<Meta | null>(null);
  const [selected, setSelected] = useState<Message | null>(null);
  const [loading,  setLoading]  = useState(true);
  const [page,     setPage]     = useState(1);

  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const hdr   = () => ({ Authorization: `Bearer ${token()}` });

  const load = useCallback(async () => {
    setLoading(true);
    try {
      const r = await fetch(`${API}/admin/messages?page=${page}&limit=20`, { headers: hdr() });
      const j = await r.json();
      setMsgs(j.data ?? []);
      setMeta(j.meta ?? null);
    } catch {}
    setLoading(false);
  }, [page]);

  useEffect(() => { load(); }, [load]);

  const markRead = async (id: number) => {
    await fetch(`${API}/admin/messages/${id}/read`, { method: 'PATCH', headers: hdr() });
    setMsgs(prev => prev.map(m => m.id === id ? { ...m, is_read: true } : m));
    setSelected(prev => prev?.id === id ? { ...prev, is_read: true } : prev);
  };

  const del = async (id: number) => {
    if (!confirm('Delete this message?')) return;
    await fetch(`${API}/admin/messages/${id}`, { method: 'DELETE', headers: hdr() });
    setMsgs(prev => prev.filter(m => m.id !== id));
    if (selected?.id === id) setSelected(null);
  };

  return (
    <div className="space-y-5">
      <div>
        <h1 className="text-xl font-extrabold text-gray-900">Contact Messages</h1>
        <p className="text-gray-500 text-sm">{meta?.total ?? 0} messages total</p>
      </div>

      <div className="grid md:grid-cols-5 gap-5 h-[65vh]">
        {/* Message list */}
        <div className="md:col-span-2 bg-white rounded-xl border border-gray-100 overflow-hidden flex flex-col">
          <div className="overflow-y-auto flex-1 divide-y divide-gray-50">
            {loading ? (
              <div className="p-8 text-center text-gray-400">Loading…</div>
            ) : msgs.length === 0 ? (
              <div className="p-8 text-center text-gray-400">No messages</div>
            ) : msgs.map(m => (
              <button key={m.id}
                onClick={() => { setSelected(m); if (!m.is_read) markRead(m.id); }}
                className={`w-full text-left p-4 hover:bg-gray-50 transition-colors ${selected?.id === m.id ? 'bg-indigo-50/60 border-l-2 border-indigo-500' : ''}`}
              >
                <div className="flex items-center justify-between mb-0.5">
                  <span className={`text-sm font-semibold ${!m.is_read ? 'text-gray-900' : 'text-gray-600'}`}>{m.name}</span>
                  {!m.is_read && <span className="w-2 h-2 rounded-full bg-[var(--nw-wood)] flex-shrink-0" />}
                </div>
                <div className="text-xs text-gray-500 truncate">{m.subject ?? m.message.slice(0, 40)}</div>
                <div className="text-xs text-gray-300 mt-0.5">{new Date(m.created_at).toLocaleDateString()}</div>
              </button>
            ))}
          </div>
          {(meta?.totalPages ?? 1) > 1 && (
            <div className="flex items-center justify-center gap-2 p-3 border-t border-gray-50">
              <button disabled={page === 1} onClick={() => setPage(p => p - 1)}
                className="px-3 py-1 rounded text-xs border border-gray-200 disabled:opacity-40">←</button>
              <span className="text-xs text-gray-400">{page}/{meta?.totalPages}</span>
              <button disabled={page === meta?.totalPages} onClick={() => setPage(p => p + 1)}
                className="px-3 py-1 rounded text-xs border border-gray-200 disabled:opacity-40">→</button>
            </div>
          )}
        </div>

        {/* Message detail */}
        <div className="md:col-span-3 bg-white rounded-xl border border-gray-100 overflow-hidden">
          {!selected ? (
            <div className="h-full flex items-center justify-center text-gray-300 flex-col gap-2">
              <span className="text-4xl">✉️</span>
              <p className="text-sm">Select a message to read</p>
            </div>
          ) : (
            <div className="p-6 flex flex-col h-full">
              <div className="flex items-start justify-between mb-5">
                <div>
                  <h2 className="font-bold text-gray-900 text-base">{selected.subject ?? 'No subject'}</h2>
                  <p className="text-sm text-gray-500 mt-0.5">{new Date(selected.created_at).toLocaleString()}</p>
                </div>
                <button onClick={() => del(selected.id)}
                  className="px-3 py-1.5 rounded-lg bg-red-50 text-red-500 text-xs font-semibold hover:bg-red-100 transition-colors">
                  Delete
                </button>
              </div>

              <div className="grid grid-cols-2 gap-4 mb-5 text-sm">
                {[['From', selected.name], ['Email', selected.email], ['Phone', selected.phone ?? '—']].map(([l, v]) => (
                  <div key={l}>
                    <div className="text-xs text-gray-400 font-medium uppercase tracking-wider">{l}</div>
                    <div className="text-gray-800 font-medium mt-0.5">{v}</div>
                  </div>
                ))}
              </div>

              <div className="flex-1 bg-gray-50 rounded-xl p-4 text-sm text-gray-700 leading-relaxed overflow-y-auto">
                {selected.message}
              </div>

              <div className="mt-4 flex gap-2">
                <a href={`mailto:${selected.email}`}
                  className="btn-primary-nw py-2.5 text-sm">
                  ✉️ Reply via Email
                </a>
                {selected.phone && (
                  <a href={`https://wa.me/${selected.phone.replace(/[^0-9]/g,'')}`} target="_blank" rel="noopener noreferrer"
                    className="px-4 py-2.5 rounded-xl bg-green-500 text-white text-sm font-semibold hover:bg-green-600 transition-colors">
                    💬 WhatsApp
                  </a>
                )}
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
