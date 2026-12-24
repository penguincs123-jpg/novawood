'use client';

import React, { useState } from 'react';
import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useTranslation } from '@/lib/translations';
import { useCart } from '@/hooks/useCart';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

type PayMethod = 'cash_on_delivery' | 'vodafone_cash' | 'instapay' | 'visa';

interface Form {
  full_name: string; email: string; phone: string;
  address: string; address_line2: string;
  city: string; state: string; country: string;
  notes: string;
}

const EGYPT_GOVERNORATES = [
  'Cairo', 'Giza', 'Alexandria', 'Dakahlia', 'Sharqia', 'Gharbia',
  'Monufia', 'Beheira', 'Kafr el-Sheikh', 'Damietta', 'Port Said',
  'Ismailia', 'Suez', 'Sinai', 'Fayoum', 'Beni Suef', 'Minya',
  'Assiut', 'Sohag', 'Qena', 'Luxor', 'Aswan', 'Red Sea', 'Matruh',
];

export default function CheckoutPage() {
  const { t } = useTranslation();
  const router = useRouter();
  const { items, total, clearCart } = useCart();

  const [form, setForm] = useState<Form>({
    full_name: '', email: '', phone: '', address: '', address_line2: '',
    city: '', state: '', country: 'Egypt', notes: '',
  });
  const [payMethod, setPayMethod] = useState<PayMethod>('cash_on_delivery');
  const [receipt, setReceipt]     = useState<File | null>(null);
  const [loading, setLoading]     = useState(false);
  const [error, setError]         = useState('');

  const shipping   = total > 5000 ? 0 : 200;
  const grandTotal = total + shipping;

  if (items.length === 0) {
    return (
      <div className="min-h-[70vh] flex items-center justify-center">
        <div className="text-center">
          <div className="text-5xl mb-4">🛒</div>
          <h1 className="text-xl font-bold text-gray-700 mb-3">{t('cart.empty')}</h1>
          <Link href="/products" className="btn-primary-nw">{t('cart.continue_shopping')}</Link>
        </div>
      </div>
    );
  }

  const handleInput = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    setForm(f => ({ ...f, [e.target.name]: e.target.value }));
    setError('');
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    const required: (keyof Form)[] = ['full_name', 'email', 'phone', 'address', 'city', 'state'];
    if (required.some(k => !form[k])) {
      setError(t('checkout.required_fields'));
      return;
    }

    setLoading(true);
    try {
      const token     = localStorage.getItem('nova_wood_token') ?? '';
      const sessionId = localStorage.getItem('nova_wood_session_id') ?? '';

      const fd = new FormData();
      Object.entries(form).forEach(([k, v]) => fd.append(k, v));
      fd.append('payment_method', payMethod);
      fd.append('items', JSON.stringify(items.map(i => ({ product_id: i.id, quantity: i.quantity, price: i.price }))));
      fd.append('subtotal', String(total));
      fd.append('shipping_cost', String(shipping));
      fd.append('total_amount', String(grandTotal));
      if (receipt) fd.append('payment_screenshot', receipt);

      const r = await fetch(`${API}/checkout/place-order`, {
        method: 'POST',
        headers: {
          ...(token && { Authorization: `Bearer ${token}` }),
          'x-session-id': sessionId,
        },
        body: fd,
      });
      const j = await r.json();
      if (j.success) {
        clearCart();
        router.push(`/checkout/success?order=${j.order_id}`);
      } else {
        setError(j.message ?? t('messages.error'));
      }
    } catch {
      setError(t('messages.error'));
    }
    setLoading(false);
  };

  const payMethods: { id: PayMethod; label: string; icon: string; showUpload: boolean }[] = [
    { id: 'cash_on_delivery', label: t('checkout.cash_on_delivery'), icon: '💵', showUpload: false },
    { id: 'vodafone_cash',    label: t('checkout.vodafone_cash'),    icon: '📱', showUpload: true },
    { id: 'instapay',         label: t('checkout.instapay'),         icon: '⚡', showUpload: true },
    { id: 'visa',             label: t('checkout.visa_card'),        icon: '💳', showUpload: true },
  ];

  return (
    <div className="min-h-screen">
      <div className="py-12 bg-[var(--nw-dark)] text-center">
        <h1 className="text-3xl font-extrabold text-white mb-1">{t('checkout.title')}</h1>
        <nav className="flex items-center justify-center gap-2 text-white/40 text-sm mt-2">
          <Link href="/cart" className="hover:text-white/70">{t('cart.title')}</Link>
          <span>→</span>
          <span className="text-white/70">{t('checkout.title')}</span>
        </nav>
      </div>

      <div className="max-w-[1280px] mx-auto px-6 py-10">
        <form onSubmit={handleSubmit}>
          <div className="grid lg:grid-cols-3 gap-8">

            {/* Shipping Info */}
            <div className="lg:col-span-2 space-y-6">
              {/* Shipping */}
              <div className="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 className="font-bold text-[var(--nw-dark)] text-lg mb-5 flex items-center gap-2">
                  <span className="w-7 h-7 rounded-full bg-[var(--nw-wood)] text-white flex items-center justify-center text-sm font-bold">1</span>
                  {t('checkout.shipping_info')}
                </h2>
                <div className="grid sm:grid-cols-2 gap-4">
                  {[
                    { name: 'full_name',     label: t('checkout.full_name'), type: 'text',  req: true },
                    { name: 'email',         label: t('checkout.email'),     type: 'email', req: true },
                    { name: 'phone',         label: t('checkout.phone'),     type: 'tel',   req: true },
                    { name: 'address',       label: t('checkout.address'),   type: 'text',  req: true, full: true },
                    { name: 'address_line2', label: t('checkout.address_line2'), type: 'text', req: false, full: true },
                    { name: 'city',          label: t('checkout.city'),      type: 'text',  req: true },
                  ].map(f => (
                    <div key={f.name} className={f.full ? 'sm:col-span-2' : ''}>
                      <label htmlFor={`checkout-${f.name}`} className="nw-label">
                        {f.label}{f.req && <span className="text-red-500 ml-0.5">*</span>}
                      </label>
                      <input
                        id={`checkout-${f.name}`}
                        type={f.type} name={f.name}
                        value={(form as any)[f.name]}
                        onChange={handleInput}
                        className="nw-input"
                        required={f.req}
                      />
                    </div>
                  ))}
                  <div>
                    <label htmlFor="checkout-state" className="nw-label">
                      {t('checkout.state')}<span className="text-red-500 ml-0.5">*</span>
                    </label>
                    <select id="checkout-state" name="state" value={form.state} onChange={handleInput} className="nw-input" required>
                      <option value="">Select governorate</option>
                      {EGYPT_GOVERNORATES.map(g => <option key={g} value={g}>{g}</option>)}
                    </select>
                  </div>
                  <div>
                    <label htmlFor="checkout-country" className="nw-label">{t('checkout.country')}</label>
                    <input id="checkout-country" type="text" name="country" value={form.country} onChange={handleInput} className="nw-input" />
                  </div>
                  <div className="sm:col-span-2">
                    <label htmlFor="checkout-notes" className="nw-label">{t('checkout.notes')}</label>
                    <textarea
                      id="checkout-notes" name="notes" rows={3}
                      value={form.notes} onChange={handleInput}
                      className="nw-input resize-none"
                    />
                  </div>
                </div>
              </div>

              {/* Payment */}
              <div className="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 className="font-bold text-[var(--nw-dark)] text-lg mb-5 flex items-center gap-2">
                  <span className="w-7 h-7 rounded-full bg-[var(--nw-wood)] text-white flex items-center justify-center text-sm font-bold">2</span>
                  {t('checkout.payment_method')}
                </h2>
                <div className="grid sm:grid-cols-2 gap-3 mb-4">
                  {payMethods.map(pm => (
                    <label
                      key={pm.id}
                      className={`flex items-center gap-3 p-4 rounded-xl border-2 cursor-pointer transition-all ${
                        payMethod === pm.id
                          ? 'border-[var(--nw-wood)] bg-[var(--nw-cream)]'
                          : 'border-gray-200 hover:border-gray-300'
                      }`}
                    >
                      <input type="radio" name="payment_method" value={pm.id}
                        checked={payMethod === pm.id} onChange={() => setPayMethod(pm.id)}
                        className="sr-only" />
                      <span className="text-xl">{pm.icon}</span>
                      <span className="font-medium text-sm text-gray-700">{pm.label}</span>
                      {payMethod === pm.id && <span className="ms-auto text-[var(--nw-wood)]">✓</span>}
                    </label>
                  ))}
                </div>
                {payMethods.find(p => p.id === payMethod)?.showUpload && (
                  <div className="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <p className="text-sm text-amber-800 mb-3 font-medium">
                      ℹ️ Please transfer to: <strong>01044195968</strong> and upload the screenshot below.
                    </p>
                    <label htmlFor="receipt-upload" className="nw-label">{t('checkout.upload_receipt')}</label>
                    <input
                      id="receipt-upload"
                      type="file" accept="image/*"
                      className="nw-input py-2"
                      onChange={e => setReceipt(e.target.files?.[0] ?? null)}
                    />
                  </div>
                )}
              </div>

              {error && (
                <div className="bg-red-50 border border-red-200 rounded-xl p-4 text-red-700 text-sm font-medium">
                  ⚠️ {error}
                </div>
              )}
            </div>

            {/* Order Summary */}
            <div>
              <div className="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
                <h2 className="font-bold text-[var(--nw-dark)] text-lg mb-5">{t('checkout.order_summary')}</h2>
                <div className="space-y-3 mb-5">
                  {items.map(item => (
                    <div key={item.id} className="flex items-center gap-3 text-sm">
                      <div className="w-12 h-12 rounded-lg bg-[var(--nw-cream)] flex-shrink-0 overflow-hidden">
                        {item.image && (
                          <img src={`${API.replace('/api','')}/uploads/${item.image}`}
                            alt={item.name} className="w-full h-full object-cover" />
                        )}
                      </div>
                      <div className="flex-1 min-w-0">
                        <div className="font-medium text-gray-800 truncate">{item.name}</div>
                        <div className="text-gray-500">x{item.quantity}</div>
                      </div>
                      <div className="font-semibold text-gray-800 flex-shrink-0">
                        {(item.price * item.quantity).toLocaleString()} EGP
                      </div>
                    </div>
                  ))}
                </div>

                <div className="nw-divider mb-4" />

                <div className="space-y-2 text-sm mb-6">
                  <div className="flex justify-between">
                    <span className="text-gray-500">{t('cart.subtotal')}</span>
                    <span>{total.toLocaleString()} EGP</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-gray-500">{t('cart.shipping')}</span>
                    <span className={shipping === 0 ? 'text-green-600 font-medium' : ''}>
                      {shipping === 0 ? t('cart.free_shipping') : `${shipping} EGP`}
                    </span>
                  </div>
                  <div className="flex justify-between text-base font-bold mt-2 pt-2 border-t border-gray-100">
                    <span className="text-[var(--nw-dark)]">{t('cart.grand_total')}</span>
                    <span className="text-[var(--nw-wood)]">{grandTotal.toLocaleString()} EGP</span>
                  </div>
                </div>

                <button
                  type="submit"
                  disabled={loading}
                  className="btn-primary-nw w-full justify-center py-3.5 text-base"
                  id="place-order-btn"
                >
                  {loading ? t('checkout.processing') : t('checkout.place_order')}
                </button>
                <Link href="/cart" className="btn-outline-nw w-full justify-center mt-2 text-sm">
                  ← {t('checkout.back_to_cart')}
                </Link>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  );
}
