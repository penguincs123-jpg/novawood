'use client';

import React from 'react';
import Link from 'next/link';
import { useTranslation } from '@/lib/translations';
import { useCart } from '@/hooks/useCart';

interface Product {
  id: number; name: string; slug: string;
  price: number; sale_price?: number;
  primary_image?: string; category_name?: string;
  is_new?: boolean; avg_rating?: number; stock_quantity?: number;
  dark?: boolean;
}

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

const IconHeart = () => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
  </svg>
);

const IconEye = () => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
    <circle cx="12" cy="12" r="3"/>
  </svg>
);

const IconCart = () => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
  </svg>
);

const StarRating = ({ rating }: { rating: number }) => (
  <div className="flex gap-0.5">
    {[1,2,3,4,5].map(s => (
      <svg key={s} width="11" height="11" viewBox="0 0 24 24"
        fill={s <= Math.round(rating) ? '#f59e0b' : 'none'}
        stroke="#f59e0b" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
      </svg>
    ))}
  </div>
);

export default function ProductCard({ product, dark }: { product: Product; dark?: boolean }) {
  const { t } = useTranslation();
  const { addItem } = useCart();

  if (!product) {
    return (
      <div className="nw-product-card">
        <div className="nw-skeleton aspect-[4/3]" />
        <div className="p-4 space-y-2">
          <div className="nw-skeleton h-3 w-16 rounded" />
          <div className="nw-skeleton h-4 w-full rounded" />
          <div className="nw-skeleton h-5 w-24 rounded mt-4" />
        </div>
      </div>
    );
  }

  const displayPrice = product.sale_price ?? product.price;
  const hasDiscount  = !!product.sale_price && product.sale_price < product.price;
  const discountPct  = hasDiscount
    ? Math.round(((product.price - product.sale_price!) / product.price) * 100)
    : 0;
  const inStock = product.stock_quantity === undefined || product.stock_quantity > 0;
  const imgSrc  = product.primary_image
    ? `${API.replace('/api', '')}/uploads/${product.primary_image}`
    : 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600&auto=format&fit=crop';

  const handleAddToCart = (e: React.MouseEvent) => {
    e.preventDefault();
    addItem({
      id: product.id,
      name: product.name,
      price: displayPrice,
      image: product.primary_image,
      slug: product.slug,
    });
  };

  const cardStyle: React.CSSProperties = dark ? {
    background: 'rgba(255,255,255,0.05)',
    border: '1px solid rgba(255,255,255,0.08)',
  } : {};

  const textColor = dark ? 'text-white' : 'text-[var(--nw-dark)]';
  const subColor  = dark ? 'text-white/60' : 'text-[var(--nw-gray)]';

  return (
    <div className="nw-product-card" style={cardStyle}>
      {/* Image */}
      <div className="nw-product-img-wrap">
        <Link href={`/products/${product.slug}`} tabIndex={-1} aria-hidden>
          <img src={imgSrc} alt={product.name} loading="lazy" />
        </Link>

        {/* Badges */}
        {hasDiscount && (
          <span className="nw-product-badge nw-badge-sale">{t('product.sale')}</span>
        )}
        {product.is_new && !hasDiscount && (
          <span className="nw-product-badge nw-badge-new">{t('product.new')}</span>
        )}

        {/* Action buttons */}
        <div className="nw-product-actions">
          <button className="nw-product-action-btn" title={t('product.add_to_wishlist')} aria-label="Add to wishlist">
            <IconHeart />
          </button>
          <Link href={`/products/${product.slug}`} className="nw-product-action-btn" title={t('product.view_details')} aria-label="View details">
            <IconEye />
          </Link>
        </div>
      </div>

      {/* Info */}
      <div className="nw-product-info">
        {product.category_name && (
          <div className="nw-product-category">{product.category_name}</div>
        )}

        <Link href={`/products/${product.slug}`}>
          <h3 className={`nw-product-name hover:text-[var(--nw-wood)] transition-colors ${textColor}`}>
            {product.name}
          </h3>
        </Link>

        {product.avg_rating !== undefined && product.avg_rating > 0 && (
          <div className="flex items-center gap-1.5 mb-2">
            <StarRating rating={product.avg_rating} />
            <span className={`text-xs ${subColor}`}>({product.avg_rating.toFixed(1)})</span>
          </div>
        )}

        <div className="nw-product-price">
          <span className="nw-price-main" style={dark ? { color: '#fff' } : {}}>
            {displayPrice.toLocaleString()} EGP
          </span>
          {hasDiscount && (
            <>
              <span className="nw-price-old">{product.price.toLocaleString()}</span>
              <span className="nw-price-save">-{discountPct}%</span>
            </>
          )}
        </div>

        <button
          className="nw-btn-add-cart"
          onClick={handleAddToCart}
          disabled={!inStock}
          style={!inStock ? { opacity: 0.5, cursor: 'not-allowed' } : {}}
          aria-label={inStock ? t('product.add_to_cart') : t('product.out_of_stock')}
        >
          <IconCart />
          {inStock ? t('product.add_to_cart') : t('product.out_of_stock')}
        </button>
      </div>
    </div>
  );
}
