'use client';

import React, { useState } from 'react';
import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useTranslation } from '@/lib/translations';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

type AuthMode = 'login' | 'register';

export default function LoginPage() {
  const { t } = useTranslation();
  const router = useRouter();
  const [mode, setMode] = useState<AuthMode>('login');

  // Login state
  const [email, setEmail]     = useState('');
  const [password, setPassword] = useState('');

  // Register state
  const [firstName, setFirstName] = useState('');
  const [lastName, setLastName]   = useState('');
  const [phone, setPhone]         = useState('');
  const [confirmPw, setConfirmPw] = useState('');

  const [loading, setLoading] = useState(false);
  const [error, setError]     = useState('');
  const [showPw, setShowPw]   = useState(false);

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true); setError('');
    try {
      const r = await fetch(`${API}/auth/login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password }),
      });
      const j = await r.json();
      if (j.success) {
        localStorage.setItem('nova_wood_token', j.token);
        localStorage.setItem('nova_wood_user', JSON.stringify(j.user));
        router.push('/account');
      } else {
        setError(j.message ?? t('messages.error'));
      }
    } catch { setError(t('messages.error')); }
    setLoading(false);
  };

  const handleRegister = async (e: React.FormEvent) => {
    e.preventDefault();
    if (password !== confirmPw) { setError('Passwords do not match'); return; }
    setLoading(true); setError('');
    try {
      const r = await fetch(`${API}/auth/register`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ first_name: firstName, last_name: lastName, email, password, phone }),
      });
      const j = await r.json();
      if (j.success) {
        localStorage.setItem('nova_wood_token', j.token);
        localStorage.setItem('nova_wood_user', JSON.stringify(j.user));
        router.push('/account');
      } else {
        setError(j.message ?? t('messages.error'));
      }
    } catch { setError(t('messages.error')); }
    setLoading(false);
  };

  return (
    <div className="min-h-screen flex">
      {/* Left panel */}
      <div className="hidden lg:flex lg:w-1/2 bg-[var(--nw-dark)] items-center justify-center relative overflow-hidden">
        <div
          className="absolute inset-0 opacity-10"
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1200)',
            backgroundSize: 'cover', backgroundPosition: 'center',
          }}
        />
        <div className="relative z-10 text-center px-12 max-w-md">
          <div className="text-4xl font-extrabold text-white tracking-widest mb-3">NOVA WOOD</div>
          <div className="w-12 h-0.5 bg-[var(--nw-wood)] mx-auto mb-6" />
          <p className="text-white/60 leading-relaxed">
            Premium Egyptian furniture handcrafted from the finest natural wood — built to last a lifetime.
          </p>
          <div className="mt-10 grid grid-cols-2 gap-4">
            {[
              { n: '500+', l: 'Products' },
              { n: '1000+', l: 'Happy Clients' },
              { n: '10+', l: 'Years Experience' },
              { n: '24/7', l: 'Support' },
            ].map(s => (
              <div key={s.l} className="bg-white/5 rounded-xl p-4 text-center">
                <div className="text-2xl font-extrabold text-[var(--nw-wood-light)]">{s.n}</div>
                <div className="text-white/50 text-xs mt-1">{s.l}</div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Right panel */}
      <div className="flex-1 flex items-center justify-center p-8">
        <div className="w-full max-w-md animate-fade-up">
          {/* Mode tabs */}
          <div className="flex rounded-xl bg-gray-100 p-1 mb-8">
            {(['login', 'register'] as AuthMode[]).map(m => (
              <button
                key={m}
                onClick={() => { setMode(m); setError(''); }}
                className={`flex-1 py-2.5 rounded-lg text-sm font-semibold transition-all ${
                  mode === m ? 'bg-white shadow text-[var(--nw-dark)]' : 'text-gray-500 hover:text-gray-700'
                }`}
              >
                {m === 'login' ? t('auth.login') : t('auth.register')}
              </button>
            ))}
          </div>

          <h1 className="text-2xl font-extrabold text-[var(--nw-dark)] mb-1">
            {mode === 'login' ? t('auth.login') : t('auth.register')}
          </h1>
          <p className="text-gray-500 text-sm mb-6">
            {mode === 'login' ? t('auth.no_account') : t('auth.have_account')}
            {' '}
            <button onClick={() => setMode(mode === 'login' ? 'register' : 'login')}
              className="text-[var(--nw-wood)] font-semibold hover:underline">
              {mode === 'login' ? t('auth.register') : t('auth.login')}
            </button>
          </p>

          {error && (
            <div className="bg-red-50 border border-red-200 rounded-xl p-3 text-red-700 text-sm mb-4">
              ⚠️ {error}
            </div>
          )}

          {mode === 'login' ? (
            <form onSubmit={handleLogin} className="space-y-4">
              <div>
                <label htmlFor="login-email" className="nw-label">{t('auth.email')}</label>
                <input id="login-email" type="email" className="nw-input" value={email}
                  onChange={e => setEmail(e.target.value)} required autoComplete="email" />
              </div>
              <div>
                <div className="flex justify-between mb-1">
                  <label htmlFor="login-password" className="nw-label mb-0">{t('auth.password')}</label>
                  <button type="button" className="text-xs text-[var(--nw-wood)] hover:underline">
                    {t('auth.forgot_password')}
                  </button>
                </div>
                <div className="relative">
                  <input id="login-password" type={showPw ? 'text' : 'password'} className="nw-input pe-10"
                    value={password} onChange={e => setPassword(e.target.value)} required autoComplete="current-password" />
                  <button type="button" onClick={() => setShowPw(v => !v)}
                    className="absolute end-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-lg leading-none"
                    aria-label="Toggle password visibility">
                    {showPw ? '🙈' : '👁️'}
                  </button>
                </div>
              </div>
              <button type="submit" className="btn-primary-nw w-full justify-center py-3.5" disabled={loading} id="login-submit-btn">
                {loading ? 'Signing in…' : t('auth.login')}
              </button>
            </form>
          ) : (
            <form onSubmit={handleRegister} className="space-y-4">
              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label htmlFor="reg-first" className="nw-label">First Name</label>
                  <input id="reg-first" type="text" className="nw-input" value={firstName}
                    onChange={e => setFirstName(e.target.value)} required />
                </div>
                <div>
                  <label htmlFor="reg-last" className="nw-label">Last Name</label>
                  <input id="reg-last" type="text" className="nw-input" value={lastName}
                    onChange={e => setLastName(e.target.value)} required />
                </div>
              </div>
              <div>
                <label htmlFor="reg-email" className="nw-label">{t('auth.email')}</label>
                <input id="reg-email" type="email" className="nw-input" value={email}
                  onChange={e => setEmail(e.target.value)} required />
              </div>
              <div>
                <label htmlFor="reg-phone" className="nw-label">Phone Number</label>
                <input id="reg-phone" type="tel" className="nw-input" value={phone}
                  onChange={e => setPhone(e.target.value)} placeholder="+20..." />
              </div>
              <div>
                <label htmlFor="reg-pw" className="nw-label">{t('auth.password')}</label>
                <div className="relative">
                  <input id="reg-pw" type={showPw ? 'text' : 'password'} className="nw-input pe-10"
                    value={password} onChange={e => setPassword(e.target.value)} required minLength={8} />
                  <button type="button" onClick={() => setShowPw(v => !v)}
                    className="absolute end-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-lg leading-none">
                    {showPw ? '🙈' : '👁️'}
                  </button>
                </div>
              </div>
              <div>
                <label htmlFor="reg-cpw" className="nw-label">Confirm Password</label>
                <input id="reg-cpw" type={showPw ? 'text' : 'password'} className="nw-input"
                  value={confirmPw} onChange={e => setConfirmPw(e.target.value)} required />
              </div>
              <button type="submit" className="btn-primary-nw w-full justify-center py-3.5" disabled={loading} id="register-submit-btn">
                {loading ? 'Creating account…' : t('auth.register')}
              </button>
            </form>
          )}
        </div>
      </div>
    </div>
  );
}
