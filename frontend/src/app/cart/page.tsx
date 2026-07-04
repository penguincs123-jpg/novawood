'use client';

import React from 'react';
import Link from 'next/link';
import { useTranslation } from '@/lib/translations';
import { useCart } from '@/hooks/useCart';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

const IconTrash = () => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
  </svg>
);

export default function CartPage() {
  const { t } = useTranslation();
  const { items, updateQuantity, removeItem, clearCart, total, itemCount } = useCart();
  const [coupon, setCoupon]   = React.useState('');
  const [discount, setDiscount] = React.useState(0);
  const [couponMsg, setCouponMsg] = React.useState('');
  const [applying, setApplying] = React.useState(false);

  const shipping = total > 5000 || total === 0 ? 0 : 200;
  const grandTotal = total - discount + shipping;

  const applyCoupon = async () => {
    if (!coupon.trim()) return;
    setApplying(true);
    try {
      const sessionId = localStorage.getItem('nova_wood_session_id') ?? '';
      const r = await fetch(`${API}/cart/coupon`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'x-session-id': sessionId },
        body: JSON.stringify({ coupon_code: coupon }),
      });
      const j = await r.json();
      if (j.success) {
        setDiscount(j.discount_amount ?? 0);
        setCouponMsg(`✓ ${t('messages.coupon_applied')}`);
      } else {
        setCouponMsg(`✕ ${t('messages.invalid_coupon')}`);
        setDiscount(0);
      }
    } catch {
      setCouponMsg(`✕ ${t('messages.error')}`);
    }
    setApplying(false);
  };

  if (items.length === 0) {
    return (
      <div className="min-h-[70vh] flex items-center justify-center">
        <div className="text-center max-w-sm">
          <div className="text-6xl mb-5">🛒</div>
          <h1 className="text-2xl font-extrabold text-[var(--nw-dark)] mb-3">{t('cart.empty')}</h1>
          <p className="text-gray-500 mb-6">{t('cart.empty_desc')}</p>
          <Link href="/products" className="btn-primary-nw justify-center">
            {t('cart.continue_shopping')}
          </Link>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen">
      {/* Header */}
      <div className="py-12 bg-[var(--nw-dark)] text-center">
        <h1 className="text-3xl font-extrabold text-white mb-1">{t('cart.title')}</h1>
        <p className="text-white/50">{itemCount} {t('cart.items')}</p>
      </div>

      <div className="max-w-[1280px] mx-auto px-6 py-10">
        <div className="grid lg:grid-cols-3 gap-8">

          {/* Items */}
          <div className="lg:col-span-2 space-y-4">
            <div className="flex justify-end mb-2">
              <button
                onClick={clearCart}
                className="text-red-500 text-sm font-medium hover:text-red-600 flex items-center gap-1.5"
                id="clear-cart-btn"
              >
                <IconTrash /> {t('cart.clear_cart')}
              </button>
            </div>

            {items.map(item => {
              const imgSrc = item.image
                ? `${API.replace('/api', '')}/uploads/${item.image}`
                : 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=200';
              return (
                <div key={item.id} className="bg-white rounded-2xl p-5 border border-gray-100 flex gap-4 items-start hover:shadow-md transition-shadow">
                  <div className="w-24 h-24 rounded-xl overflow-hidden bg-[var(--nw-cream)] flex-shrink-0">
                    <img src={imgSrc} alt={item.name} className="w-full h-full object-cover" />
                  </div>
                  <div className="flex-1 min-w-0">
                    <Link href={`/products/${item.slug}`}
                      className="font-semibold text-[var(--nw-dark)] hover:text-[var(--nw-wood)] transition-colors line-clamp-2">
                      {item.name}
                    </Link>
                    <div className="text-[var(--nw-wood)] font-bold mt-1">
                      {item.price.toLocaleString()} EGP
                    </div>

                    <div className="flex items-center justify-between mt-3">
                      <div className="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                        <button
                          className="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-50 font-bold"
                          onClick={() => updateQuantity(item.id, item.quantity - 1)}
                          aria-label="Decrease"
                        >−</button>
                        <span className="w-10 text-center text-sm font-semibold">{item.quantity}</span>
                        <button
                          className="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-50 font-bold"
                          onClick={() => updateQuantity(item.id, item.quantity + 1)}
                          aria-label="Increase"
                        >+</button>
                      </div>
                      <div className="flex items-center gap-3">
                        <span className="font-bold text-gray-800">
                          {(item.price * item.quantity).toLocaleString()} EGP
                        </span>
                        <button
                          onClick={() => removeItem(item.id)}
                          className="text-red-400 hover:text-red-600 transition-colors"
                          aria-label={t('cart.remove')}
                        >
                          <IconTrash />
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>

          {/* Summary */}
          <div className="lg:col-span-1">
            <div className="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
              <h2 className="font-bold text-[var(--nw-dark)] text-lg mb-6">{t('checkout.order_summary')}</h2>

              <div className="space-y-3 text-sm mb-6">
                <div className="flex justify-between">
                  <span className="text-gray-500">{t('cart.subtotal')}</span>
                  <span className="font-semibold">{total.toLocaleString()} EGP</span>
                </div>
                {discount > 0 && (
                  <div className="flex justify-between text-green-600">
                    <span>{t('cart.discount')}</span>
                    <span>−{discount.toLocaleString()} EGP</span>
                  </div>
                )}
                <div className="flex justify-between">
                  <span className="text-gray-500">{t('cart.shipping')}</span>
                  <span className={shipping === 0 ? 'text-green-600 font-semibold' : 'font-semibold'}>
                    {shipping === 0 ? t('cart.free_shipping') : `${shipping.toLocaleString()} EGP`}
                  </span>
                </div>
                <div className="nw-divider my-1" />
                <div className="flex justify-between text-base">
                  <span className="font-bold text-[var(--nw-dark)]">{t('cart.grand_total')}</span>
                  <span className="font-extrabold text-[var(--nw-wood)]">{grandTotal.toLocaleString()} EGP</span>
                </div>
              </div>

              {/* Coupon */}
              <div className="mb-5">
                <label className="nw-label" htmlFor="coupon-input">{t('cart.coupon_code')}</label>
                <div className="flex gap-2">
                  <input
                    id="coupon-input"
                    type="text"
                    className="nw-input flex-1"
                    placeholder="NOVA20"
                    value={coupon}
                    onChange={e => setCoupon(e.target.value)}
                    onKeyDown={e => e.key === 'Enter' && applyCoupon()}
                  />
                  <button
                    className="btn-nw-cta flex-shrink-0 px-4"
                    onClick={applyCoupon}
                    disabled={applying}
                    id="apply-coupon-btn"
                  >
                    {applying ? '...' : t('cart.apply_coupon')}
                  </button>
                </div>
                {couponMsg && (
                  <p className={`text-xs mt-1.5 font-medium ${couponMsg.startsWith('✓') ? 'text-green-600' : 'text-red-500'}`}>
                    {couponMsg}
                  </p>
                )}
              </div>

              <Link href="/checkout" className="btn-primary-nw w-full justify-center py-3.5 text-base">
                {t('cart.checkout')} →
              </Link>
              <Link href="/products" className="btn-outline-nw w-full justify-center mt-2 text-sm">
                ← {t('cart.continue_shopping')}
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
