'use client';

import React, { useEffect, useState } from 'react';
import { useParams } from 'next/navigation';
import Link from 'next/link';
import { useTranslation } from '@/lib/translations';
import { useCart } from '@/hooks/useCart';
import ProductCard from '@/components/ProductCard';

const API = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost:4000/api';

interface Product {
  id: number; name: string; slug: string;
  description?: string; price: number; sale_price?: number;
  primary_image?: string; images?: string[];
  category_name?: string; category_slug?: string;
  sku?: string; wood_type?: string;
  avg_rating?: number; review_count?: number;
  stock_quantity?: number; is_new?: boolean;
  specifications?: Record<string, string>;
}

interface Review {
  id: number; user_name: string; rating: number;
  comment?: string; created_at: string;
}

const StarRating = ({ rating, size = 14 }: { rating: number; size?: number }) => (
  <div className="flex gap-0.5">
    {[1,2,3,4,5].map(s => (
      <svg key={s} width={size} height={size} viewBox="0 0 24 24"
        fill={s <= Math.round(rating) ? '#f59e0b' : 'none'}
        stroke="#f59e0b" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
      </svg>
    ))}
  </div>
);

export default function ProductDetailPage() {
  const { t } = useTranslation();
  const params = useParams();
  const slug   = params.slug as string;
  const { addItem } = useCart();

  const [product,  setProduct]  = useState<Product | null>(null);
  const [related,  setRelated]  = useState<Product[]>([]);
  const [reviews,  setReviews]  = useState<Review[]>([]);
  const [loading,  setLoading]  = useState(true);
  const [activeImg, setActiveImg] = useState(0);
  const [qty,       setQty]       = useState(1);
  const [tab,       setTab]       = useState<'desc' | 'spec' | 'reviews'>('desc');
  const [added,     setAdded]     = useState(false);
  const [newRating, setNewRating] = useState(5);
  const [newComment, setNewComment] = useState('');

  useEffect(() => {
    if (!slug) return;
    const load = async () => {
      setLoading(true);
      try {
        const [pr, rv] = await Promise.all([
          fetch(`${API}/products/${slug}`).then(r => r.json()),
          fetch(`${API}/products/${slug}/reviews`).then(r => r.json()),
        ]);
        setProduct(pr.data ?? pr);
        setReviews(rv.data ?? rv ?? []);
        if (pr.data?.category_slug || pr.data?.category_id) {
          const rel = await fetch(`${API}/products?category=${pr.data.category_slug}&limit=4`).then(r => r.json());
          setRelated((rel.data ?? rel ?? []).filter((p: Product) => p.id !== pr.data.id).slice(0, 4));
        }
      } catch { /* noop */ }
      setLoading(false);
    };
    load();
  }, [slug]);

  const handleAddToCart = () => {
    if (!product) return;
    const price = product.sale_price ?? product.price;
    for (let i = 0; i < qty; i++) {
      addItem({ id: product.id, name: product.name, price, image: product.primary_image, slug: product.slug });
    }
    setAdded(true);
    setTimeout(() => setAdded(false), 2000);
  };

  const handleWhatsApp = () => {
    if (!product) return;
    const price = (product.sale_price ?? product.price).toLocaleString();
    const text  = `Hello Nova Wood,\n\nI'd like to inquire about:\n🪑 ${product.name}\n💰 ${price} EGP\n🔖 SKU: ${product.sku ?? 'N/A'}\n\nIs it available?`;
    window.open(`https://wa.me/201044195968?text=${encodeURIComponent(text)}`, '_blank');
  };

  if (loading) {
    return (
      <div className="max-w-[1280px] mx-auto px-6 py-16">
        <div className="grid md:grid-cols-2 gap-12">
          <div className="nw-skeleton aspect-square rounded-2xl" />
          <div className="space-y-4">
            {[80, 60, 40, 90, 50].map((w, i) => (
              <div key={i} className={`nw-skeleton h-5 rounded`} style={{ width: `${w}%` }} />
            ))}
          </div>
        </div>
      </div>
    );
  }

  if (!product) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-center">
          <div className="text-5xl mb-4">🪑</div>
          <h1 className="text-2xl font-bold text-gray-700 mb-3">Product not found</h1>
          <Link href="/products" className="btn-primary-nw">Browse All Products</Link>
        </div>
      </div>
    );
  }

  const displayPrice = product.sale_price ?? product.price;
  const hasDiscount  = !!product.sale_price && product.sale_price < product.price;
  const discountPct  = hasDiscount ? Math.round(((product.price - product.sale_price!) / product.price) * 100) : 0;
  const images       = product.images?.length ? product.images : [product.primary_image].filter(Boolean) as string[];
  const inStock      = product.stock_quantity === undefined || product.stock_quantity > 0;

  return (
    <div className="min-h-screen">
      {/* Breadcrumb */}
      <div className="bg-[var(--nw-cream)] border-b border-gray-200 py-3">
        <div className="max-w-[1280px] mx-auto px-6">
          <nav className="flex items-center gap-2 text-sm text-gray-500">
            <Link href="/" className="hover:text-[var(--nw-wood)] transition-colors">Home</Link>
            <span>/</span>
            <Link href="/products" className="hover:text-[var(--nw-wood)] transition-colors">{t('nav.products')}</Link>
            {product.category_name && (
              <>
                <span>/</span>
                <Link href={`/category/${product.category_slug}`}
                  className="hover:text-[var(--nw-wood)] transition-colors">{product.category_name}</Link>
              </>
            )}
            <span>/</span>
            <span className="text-gray-800 font-medium truncate max-w-[200px]">{product.name}</span>
          </nav>
        </div>
      </div>

      <div className="max-w-[1280px] mx-auto px-6 py-12">
        <div className="grid md:grid-cols-2 gap-12 lg:gap-16">

          {/* Gallery */}
          <div className="space-y-3">
            <div className="relative rounded-2xl overflow-hidden bg-[var(--nw-cream)] aspect-square">
              <img
                src={images[activeImg]
                  ? `${API.replace('/api','')}/uploads/${images[activeImg]}`
                  : 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800'}
                alt={product.name}
                className="w-full h-full object-cover"
              />
              {hasDiscount && (
                <span className="absolute top-4 left-4 nw-product-badge nw-badge-sale text-sm px-3 py-1">
                  -{discountPct}%
                </span>
              )}
            </div>
            {images.length > 1 && (
              <div className="flex gap-2 overflow-x-auto pb-1">
                {images.map((img, i) => (
                  <button
                    key={i}
                    onClick={() => setActiveImg(i)}
                    className={`flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden border-2 transition-all ${
                      i === activeImg ? 'border-[var(--nw-wood)] scale-105' : 'border-gray-200 hover:border-gray-400'
                    }`}
                    aria-label={`Image ${i + 1}`}
                  >
                    <img
                      src={`${API.replace('/api','')}/uploads/${img}`}
                      alt="" className="w-full h-full object-cover" />
                  </button>
                ))}
              </div>
            )}
          </div>

          {/* Details */}
          <div>
            {product.category_name && (
              <div className="nw-product-category text-sm mb-2">{product.category_name}</div>
            )}
            <h1 className="text-2xl md:text-3xl font-extrabold text-[var(--nw-dark)] leading-tight mb-3">
              {product.name}
            </h1>

            {/* Rating */}
            {product.avg_rating !== undefined && product.avg_rating > 0 && (
              <div className="flex items-center gap-2 mb-4">
                <StarRating rating={product.avg_rating} size={16} />
                <span className="text-sm text-gray-500">
                  {product.avg_rating.toFixed(1)} ({product.review_count ?? reviews.length} {t('product.reviews')})
                </span>
              </div>
            )}

            {/* Price */}
            <div className="flex items-center gap-3 mb-6">
              <span className="text-3xl font-extrabold text-[var(--nw-dark)]">
                {displayPrice.toLocaleString()} EGP
              </span>
              {hasDiscount && (
                <>
                  <span className="text-xl text-gray-400 line-through">{product.price.toLocaleString()} EGP</span>
                  <span className="nw-price-save text-sm px-2 py-1">Save {discountPct}%</span>
                </>
              )}
            </div>

            {/* Meta */}
            <div className="flex flex-wrap gap-4 text-sm text-gray-600 mb-6 pb-6 border-b border-gray-100">
              {product.sku && (
                <span><strong className="text-gray-800">SKU:</strong> {product.sku}</span>
              )}
              {product.wood_type && (
                <span><strong className="text-gray-800">{t('product.wood_type')}:</strong> {product.wood_type}</span>
              )}
              <span className={`font-semibold ${inStock ? 'text-green-600' : 'text-red-500'}`}>
                {inStock ? `✓ ${t('product.in_stock')}` : t('product.out_of_stock')}
              </span>
            </div>

            {/* Quantity + Cart */}
            <div className="flex flex-col gap-3 mb-6">
              <div className="flex items-center gap-3">
                <label className="nw-label mb-0" htmlFor="product-qty">{t('product.quantity')}</label>
                <div className="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                  <button className="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-50 transition-colors font-bold text-lg"
                    onClick={() => setQty(q => Math.max(1, q - 1))} disabled={qty <= 1} aria-label="Decrease quantity">−</button>
                  <input
                    id="product-qty"
                    type="number" value={qty} min={1} max={product.stock_quantity ?? 99}
                    onChange={e => setQty(Math.max(1, parseInt(e.target.value) || 1))}
                    className="w-14 text-center border-x border-gray-200 py-2 font-semibold outline-none"
                  />
                  <button className="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-50 transition-colors font-bold text-lg"
                    onClick={() => setQty(q => q + 1)} aria-label="Increase quantity">+</button>
                </div>
              </div>

              <div className="flex gap-2">
                <button
                  className={`flex-1 btn-primary-nw justify-center py-3.5 text-base ${added ? 'bg-green-600' : ''}`}
                  onClick={handleAddToCart}
                  disabled={!inStock}
                  id="add-to-cart-btn"
                >
                  {added ? '✓ Added!' : t('product.add_to_cart')}
                </button>
                <button
                  onClick={handleWhatsApp}
                  className="px-4 py-3.5 rounded-xl bg-green-500 hover:bg-green-600 text-white transition-colors"
                  title="Order via WhatsApp"
                  aria-label="Order via WhatsApp"
                >
                  💬
                </button>
              </div>
            </div>

            {/* Share */}
            <div className="flex items-center gap-2 text-sm text-gray-500">
              <span>{t('product.share')}:</span>
              {[
                { label: 'Facebook', color: '#1877f2', icon: '📘', url: `https://facebook.com/sharer/sharer.php?u=${encodeURIComponent(window?.location?.href ?? '')}` },
                { label: 'WhatsApp', color: '#25D366', icon: '💬', url: `https://wa.me/?text=${encodeURIComponent(product.name + ' ' + (window?.location?.href ?? ''))}` },
              ].map(s => (
                <a key={s.label} href={s.url} target="_blank" rel="noopener noreferrer"
                  className="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs transition-transform hover:scale-110"
                  style={{ background: s.color }} aria-label={`Share on ${s.label}`}>
                  {s.icon}
                </a>
              ))}
            </div>
          </div>
        </div>

        {/* Tabs */}
        <div className="mt-16">
          <div className="flex border-b border-gray-200 mb-8">
            {(['desc', 'spec', 'reviews'] as const).map(tab_id => (
              <button
                key={tab_id}
                onClick={() => setTab(tab_id)}
                className={`px-6 py-3.5 font-semibold text-sm border-b-2 transition-all -mb-px ${
                  tab === tab_id
                    ? 'border-[var(--nw-wood)] text-[var(--nw-wood)]'
                    : 'border-transparent text-gray-500 hover:text-gray-700'
                }`}
              >
                {tab_id === 'desc' ? t('product.description') :
                 tab_id === 'spec' ? t('product.specifications') :
                 `${t('product.reviews')} (${reviews.length})`}
              </button>
            ))}
          </div>

          {tab === 'desc' && (
            <div className="prose max-w-none text-gray-700 leading-relaxed">
              {product.description
                ? <div dangerouslySetInnerHTML={{ __html: product.description }} />
                : <p className="text-gray-500 italic">No description available.</p>}
            </div>
          )}

          {tab === 'spec' && (
            <div className="grid sm:grid-cols-2 gap-3">
              {product.specifications && Object.keys(product.specifications).length > 0
                ? Object.entries(product.specifications).map(([k, v]) => (
                    <div key={k} className="flex gap-4 p-3 rounded-lg bg-gray-50">
                      <span className="font-semibold text-gray-700 w-32 flex-shrink-0">{k}:</span>
                      <span className="text-gray-600">{v}</span>
                    </div>
                  ))
                : [
                    ['Wood Type', product.wood_type ?? 'Natural Wood'],
                    ['SKU', product.sku ?? 'N/A'],
                    ['Category', product.category_name ?? 'N/A'],
                    ['Availability', inStock ? 'In Stock' : 'Out of Stock'],
                  ].map(([k, v]) => (
                    <div key={k} className="flex gap-4 p-3 rounded-lg bg-gray-50">
                      <span className="font-semibold text-gray-700 w-32 flex-shrink-0">{k}:</span>
                      <span className="text-gray-600">{v}</span>
                    </div>
                  ))
              }
            </div>
          )}

          {tab === 'reviews' && (
            <div className="space-y-6">
              {reviews.length === 0 ? (
                <p className="text-gray-500 text-center py-8">{t('product.no_reviews')}</p>
              ) : (
                reviews.map(r => (
                  <div key={r.id} className="bg-white border border-gray-100 rounded-2xl p-5">
                    <div className="flex items-center justify-between mb-3">
                      <div className="flex items-center gap-3">
                        <div className="w-9 h-9 rounded-full bg-[var(--nw-cream)] flex items-center justify-center font-bold text-[var(--nw-wood)]">
                          {r.user_name.charAt(0).toUpperCase()}
                        </div>
                        <div>
                          <div className="font-semibold text-gray-800 text-sm">{r.user_name}</div>
                          <div className="text-xs text-gray-400">{new Date(r.created_at).toLocaleDateString()}</div>
                        </div>
                      </div>
                      <StarRating rating={r.rating} />
                    </div>
                    {r.comment && <p className="text-gray-600 text-sm leading-relaxed">{r.comment}</p>}
                  </div>
                ))
              )}
            </div>
          )}
        </div>

        {/* Related Products */}
        {related.length > 0 && (
          <div className="mt-20">
            <div className="flex items-center justify-between mb-8">
              <h2 className="text-2xl font-extrabold text-[var(--nw-dark)]">{t('product.related_products')}</h2>
              <Link href={`/category/${product.category_slug}`} className="btn-outline-nw text-sm">View All</Link>
            </div>
            <div className="grid grid-cols-2 md:grid-cols-4 gap-5">
              {related.map(p => <ProductCard key={p.id} product={p} />)}
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
