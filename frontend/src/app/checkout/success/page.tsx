'use client';

import React, { Suspense } from 'react';
import Link from 'next/link';
import { useSearchParams } from 'next/navigation';

function SuccessContent() {
  const searchParams = useSearchParams();
  const orderId = searchParams.get('order');

  return (
    <div className="min-h-[80vh] flex items-center justify-center">
      <div className="text-center max-w-md px-6 animate-fade-up">
        <div className="w-24 h-24 rounded-full bg-green-100 flex items-center justify-center text-5xl mx-auto mb-6">
          ✅
        </div>
        <h1 className="text-3xl font-extrabold text-[var(--nw-dark)] mb-3">Order Placed!</h1>
        <p className="text-gray-500 mb-2 leading-relaxed">
          Thank you for your order. Our team will contact you shortly to confirm delivery details.
        </p>
        {orderId && (
          <p className="text-sm font-semibold text-[var(--nw-wood)] mb-6">
            Order #{orderId}
          </p>
        )}
        <div className="flex flex-col sm:flex-row gap-3 justify-center mt-6">
          <Link href="/account/orders" className="btn-primary-nw">View My Orders</Link>
          <Link href="/products" className="btn-outline-nw">Continue Shopping</Link>
        </div>
        <p className="text-xs text-gray-400 mt-6">
          Questions? Contact us via{' '}
          <a href="https://wa.me/201044195968" target="_blank" rel="noopener noreferrer"
            className="text-green-500 font-semibold hover:underline">WhatsApp</a>
        </p>
      </div>
    </div>
  );
}

export default function CheckoutSuccessPage() {
  return (
    <Suspense fallback={<div className="text-center py-20 text-gray-400">Loading order status…</div>}>
      <SuccessContent />
    </Suspense>
  );
}
