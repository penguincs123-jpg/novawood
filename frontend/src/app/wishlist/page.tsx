'use client';

import React, { useState, useEffect } from 'react';
import Link from 'next/link';
import { useTranslation } from '@/lib/translations';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface WishlistItem {
  product_id: number; name: string; slug: string;
  price: number; sale_price?: number; primary_image?: string;
  stock_quantity?: number;
}

export default function WishlistPage() {
  const { t } = useTranslation();
  const [items, setItems] = useState<WishlistItem[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const token = localStorage.getItem('nova_wood_token') ?? '';
    if (!token) { setLoading(false); return; }
    fetch(`${API}/wishlist`, { headers: { Authorization: `Bearer ${token}` } })
      .then(r => r.json())
      .then(j => { setItems(j.data ?? j ?? []); })
      .catch(() => setItems([]))
      .finally(() => setLoading(false));
  }, []);

  const remove = async (productId: number) => {
    const token = localStorage.getItem('nova_wood_token') ?? '';
    await fetch(`${API}/wishlist/${productId}`, { method: 'DELETE', headers: { Authorization: `Bearer ${token}` } });
    setItems(prev => prev.filter(i => i.product_id !== productId));
  };

  if (loading) {
    return (
      <div className="min-h-[60vh] flex items-center justify-center">
        <div className="animate-spin w-8 h-8 border-2 border-[var(--nw-wood)] border-t-transparent rounded-full" />
      </div>
    );
  }

  return (
    <div className="min-h-screen">
      <div className="py-14 bg-[var(--nw-dark)] text-center">
        <h1 className="text-3xl font-extrabold text-white mb-1">{t('nav.wishlist')}</h1>
        <p className="text-white/50">{items.length} {items.length === 1 ? 'item' : 'items'}</p>
      </div>

      <div className="max-w-[1280px] mx-auto px-6 py-10">
        {items.length === 0 ? (
          <div className="text-center py-20">
            <div className="text-5xl mb-4">❤️</div>
            <h2 className="text-xl font-bold text-gray-700 mb-2">{t('nav.wishlist')} is empty</h2>
            <p className="text-gray-500 mb-6">Save products you love to your wishlist</p>
            <Link href="/products" className="btn-primary-nw">{t('home.explore_all')}</Link>
          </div>
        ) : (
          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            {items.map(item => {
              const price = item.sale_price ?? item.price;
              const imgSrc = item.primary_image
                ? `${API.replace('/api','')}/uploads/${item.primary_image}`
                : 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=400';
              return (
                <div key={item.product_id} className="nw-product-card group">
                  <div className="nw-product-img-wrap">
                    <Link href={`/products/${item.slug}`}>
                      <img src={imgSrc} alt={item.name} className="w-full h-full object-cover" />
                    </Link>
                    <button
                      onClick={() => remove(item.product_id)}
                      className="absolute top-2 right-2 w-9 h-9 rounded-full bg-red-500 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:scale-110"
                      aria-label="Remove from wishlist"
                    >
                      ✕
                    </button>
                  </div>
                  <div className="nw-product-info">
                    <Link href={`/products/${item.slug}`}>
                      <h3 className="nw-product-name hover:text-[var(--nw-wood)] transition-colors">{item.name}</h3>
                    </Link>
                    <div className="nw-product-price">
                      <span className="nw-price-main">{price.toLocaleString()} EGP</span>
                      {item.sale_price && <span className="nw-price-old">{item.price.toLocaleString()}</span>}
                    </div>
                    <Link href={`/products/${item.slug}`} className="nw-btn-add-cart">
                      {t('product.view_details')}
                    </Link>
                  </div>
                </div>
              );
            })}
          </div>
        )}
      </div>
    </div>
  );
}
