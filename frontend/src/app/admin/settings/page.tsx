'use client';

import React, { useEffect, useState } from 'react';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface Setting { key: string; value: string; label?: string; type?: string; group?: string; }

const GROUPS = ['General', 'Contact', 'Social', 'Payment', 'Shipping', 'SEO'];

export default function AdminSettingsPage() {
  const [settings, setSettings] = useState<Setting[]>([]);
  const [loading,  setLoading]  = useState(true);
  const [saving,   setSaving]   = useState(false);
  const [saved,    setSaved]    = useState(false);
  const [activeGroup, setActiveGroup] = useState('General');

  const token = () => localStorage.getItem('nova_wood_token') ?? '';
  const hdr   = () => ({ Authorization: `Bearer ${token()}`, 'Content-Type': 'application/json' });

  useEffect(() => {
    fetch(`${API}/admin/settings`, { headers: hdr() })
      .then(r => r.json())
      .then(j => setSettings(j.data ?? j ?? []))
      .catch(() => {})
      .finally(() => setLoading(false));
  }, []);

  const updateSetting = (key: string, value: string) => {
    setSettings(prev => prev.map(s => s.key === key ? { ...s, value } : s));
  };

  const save = async () => {
    setSaving(true);
    const payload = settings.reduce<Record<string, string>>((acc, s) => {
      acc[s.key] = s.value; return acc;
    }, {});
    try {
      await fetch(`${API}/admin/settings`, { method: 'PUT', headers: hdr(), body: JSON.stringify(payload) });
      setSaved(true);
      setTimeout(() => setSaved(false), 3000);
    } catch {}
    setSaving(false);
  };

  const grouped = settings.reduce<Record<string, Setting[]>>((acc, s) => {
    const g = s.group ?? 'General';
    if (!acc[g]) acc[g] = [];
    acc[g].push(s);
    return acc;
  }, {});

  const currentSettings = grouped[activeGroup] ?? [];

  if (loading) return <div className="text-center py-20 text-gray-400">Loading settings…</div>;

  return (
    <div className="space-y-5 max-w-4xl">
      <div className="flex items-center justify-between">
        <h1 className="text-xl font-extrabold text-gray-900">Settings</h1>
        <button onClick={save} disabled={saving} className="btn-primary-nw py-2.5 text-sm" id="save-settings-btn">
          {saving ? 'Saving…' : saved ? '✓ Saved!' : 'Save Changes'}
        </button>
      </div>

      <div className="grid md:grid-cols-4 gap-5">
        {/* Group nav */}
        <div className="bg-white rounded-xl border border-gray-100 p-2 h-fit">
          {GROUPS.map(g => (
            <button key={g} onClick={() => setActiveGroup(g)}
              className={`w-full text-left px-3 py-2.5 rounded-lg text-sm font-medium transition-all ${
                activeGroup === g ? 'bg-[var(--nw-wood)] text-white' : 'text-gray-600 hover:bg-gray-100'
              }`}>
              {g}
            </button>
          ))}
        </div>

        {/* Settings fields */}
        <div className="md:col-span-3 bg-white rounded-xl border border-gray-100 p-5">
          <h2 className="font-bold text-gray-900 mb-5">{activeGroup} Settings</h2>
          {currentSettings.length === 0 ? (
            <p className="text-gray-400 text-sm">No settings in this group.</p>
          ) : (
            <div className="space-y-4">
              {currentSettings.map(s => (
                <div key={s.key}>
                  <label className="nw-label text-xs" htmlFor={`setting-${s.key}`}>
                    {s.label ?? s.key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase())}
                  </label>
                  {s.type === 'textarea' ? (
                    <textarea id={`setting-${s.key}`} rows={3} className="nw-input resize-none text-sm"
                      value={s.value} onChange={e => updateSetting(s.key, e.target.value)} />
                  ) : s.type === 'boolean' ? (
                    <label className="flex items-center gap-2 cursor-pointer mt-1">
                      <input type="checkbox" checked={s.value === '1' || s.value === 'true'}
                        onChange={e => updateSetting(s.key, e.target.checked ? '1' : '0')}
                        className="w-4 h-4 accent-[var(--nw-wood)]" id={`setting-${s.key}`} />
                      <span className="text-sm text-gray-600">Enabled</span>
                    </label>
                  ) : (
                    <input id={`setting-${s.key}`} type={s.type ?? 'text'} className="nw-input text-sm py-2"
                      value={s.value} onChange={e => updateSetting(s.key, e.target.value)} />
                  )}
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
