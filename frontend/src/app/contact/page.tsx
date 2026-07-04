'use client';

import React, { useState } from 'react';
import Link from 'next/link';
import { useTranslation } from '@/lib/translations';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

export default function ContactPage() {
  const { t } = useTranslation();
  const [form, setForm] = useState({ name: '', email: '', phone: '', subject: '', message: '' });
  const [loading, setLoading] = useState(false);
  const [sent, setSent]       = useState(false);
  const [error, setError]     = useState('');

  const handle = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) =>
    setForm(f => ({ ...f, [e.target.name]: e.target.value }));

  const submit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true); setError('');
    try {
      const r = await fetch(`${API}/contact`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
      const j = await r.json();
      if (j.success) { setSent(true); setForm({ name: '', email: '', phone: '', subject: '', message: '' }); }
      else setError(j.message ?? t('messages.error'));
    } catch { setError(t('messages.error')); }
    setLoading(false);
  };

  return (
    <div className="min-h-screen">
      {/* Header */}
      <div className="py-16 bg-[var(--nw-dark)] text-center">
        <div className="nw-section-badge justify-center mb-2" style={{ color: 'var(--nw-wood-light)' }}>✦ Get In Touch</div>
        <h1 className="text-3xl md:text-4xl font-extrabold text-white mb-3">{t('nav.contact')}</h1>
        <p className="text-white/50 max-w-md mx-auto">We'd love to hear from you. Fill out the form or reach us directly.</p>
      </div>

      <div className="max-w-[1280px] mx-auto px-6 py-16">
        <div className="grid lg:grid-cols-3 gap-12">

          {/* Contact info */}
          <div className="space-y-6">
            <h2 className="text-2xl font-extrabold text-[var(--nw-dark)]">Contact Information</h2>
            {[
              { icon: '📍', label: 'Address', value: 'Egypt — Greater Cairo Area' },
              { icon: '📞', label: 'Phone / WhatsApp', value: '+20 104 419 5968' },
              { icon: '✉️', label: 'Email', value: 'noreply@novawood.com' },
              { icon: '🕐', label: 'Working Hours', value: 'Sun–Thu: 9am – 6pm' },
            ].map(item => (
              <div key={item.label} className="flex gap-4">
                <div className="w-11 h-11 rounded-xl bg-[var(--nw-cream)] flex items-center justify-center text-xl flex-shrink-0">
                  {item.icon}
                </div>
                <div>
                  <div className="font-semibold text-gray-800 text-sm">{item.label}</div>
                  <div className="text-gray-500 text-sm mt-0.5">{item.value}</div>
                </div>
              </div>
            ))}

            <div className="pt-4">
              <a
                href="https://wa.me/201044195968?text=Hello Nova Wood, I would like to inquire about your products."
                target="_blank" rel="noopener noreferrer"
                className="btn-primary-nw justify-center w-full"
                style={{ background: '#25D366' }}
              >
                💬 Chat on WhatsApp
              </a>
            </div>

            <div className="flex gap-2 pt-2">
              <a href="https://www.facebook.com/profile.php?id=61590947944087" target="_blank" rel="noopener noreferrer"
                className="nw-social-btn" style={{ background: '#1877f2', color: '#fff' }} aria-label="Facebook">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                </svg>
              </a>
              <a href="https://instagram.com/novawood" target="_blank" rel="noopener noreferrer"
                className="nw-social-btn" style={{ background: 'linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888)', color: '#fff' }}
                aria-label="Instagram">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                  <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                  <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                  <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                </svg>
              </a>
            </div>
          </div>

          {/* Form */}
          <div className="lg:col-span-2">
            <div className="bg-white rounded-2xl border border-gray-100 p-8">
              {sent ? (
                <div className="text-center py-12 animate-fade-up">
                  <div className="text-5xl mb-4">✅</div>
                  <h3 className="text-xl font-bold text-[var(--nw-dark)] mb-2">Message Sent!</h3>
                  <p className="text-gray-500">We'll get back to you as soon as possible.</p>
                  <button onClick={() => setSent(false)} className="btn-outline-nw mt-5">Send Another</button>
                </div>
              ) : (
                <form onSubmit={submit} className="space-y-5">
                  <div className="grid sm:grid-cols-2 gap-5">
                    <div>
                      <label htmlFor="contact-name" className="nw-label">Full Name *</label>
                      <input id="contact-name" name="name" type="text" className="nw-input"
                        value={form.name} onChange={handle} required />
                    </div>
                    <div>
                      <label htmlFor="contact-email" className="nw-label">Email *</label>
                      <input id="contact-email" name="email" type="email" className="nw-input"
                        value={form.email} onChange={handle} required />
                    </div>
                    <div>
                      <label htmlFor="contact-phone" className="nw-label">Phone</label>
                      <input id="contact-phone" name="phone" type="tel" className="nw-input"
                        value={form.phone} onChange={handle} placeholder="+20..." />
                    </div>
                    <div>
                      <label htmlFor="contact-subject" className="nw-label">Subject *</label>
                      <select id="contact-subject" name="subject" className="nw-input" value={form.subject} onChange={handle} required>
                        <option value="">Select a topic</option>
                        <option value="product_inquiry">Product Inquiry</option>
                        <option value="custom_order">Custom Order</option>
                        <option value="order_status">Order Status</option>
                        <option value="complaint">Complaint</option>
                        <option value="other">Other</option>
                      </select>
                    </div>
                  </div>
                  <div>
                    <label htmlFor="contact-message" className="nw-label">Message *</label>
                    <textarea id="contact-message" name="message" rows={5} className="nw-input resize-none"
                      value={form.message} onChange={handle} required
                      placeholder="Tell us how we can help..." />
                  </div>
                  {error && <p className="text-red-500 text-sm">⚠️ {error}</p>}
                  <button type="submit" className="btn-primary-nw py-3.5 px-8" disabled={loading} id="contact-submit-btn">
                    {loading ? 'Sending…' : 'Send Message →'}
                  </button>
                </form>
              )}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
