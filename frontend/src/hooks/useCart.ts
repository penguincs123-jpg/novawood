import { useState, useEffect, useCallback } from 'react';
import { apiFetch } from '../lib/api';

export interface CartItem {
  id: number;
  productId: number;
  quantity: number;
  price: string;
  product: {
    id: number;
    name: string;
    slug: string;
    sku: string;
    price: string;
    salePrice: string | null;
    thumbnail: string | null;
  };
}

export interface CartData {
  id: number;
  couponCode: string | null;
  couponType: string | null;
  couponValue: string | null;
  discountAmount: number;
  subtotal: number;
  grandTotal: number;
  items: CartItem[];
}

export interface ClientCartItem {
  id: number; // mapped from productId
  name: string;
  price: number;
  image?: string;
  slug: string;
  quantity: number;
}

export const useCart = () => {
  const [cart, setCart] = useState<CartData | null>(null);
  const [loading, setLoading] = useState(true);
  const [cartCount, setCartCount] = useState(0);

  const fetchCart = useCallback(async () => {
    try {
      setLoading(true);
      const data = await apiFetch('/cart');
      if (data.success && data.cart) {
        setCart(data.cart);
        const count = data.cart.items.reduce((sum: number, item: CartItem) => sum + item.quantity, 0);
        setCartCount(count);
      } else {
        setCart(null);
        setCartCount(0);
      }
    } catch (err) {
      console.error('Error fetching cart:', err);
    } finally {
      setLoading(false);
    }
  }, []);

  const addToCart = async (productId: number, quantity: number = 1) => {
    try {
      const data = await apiFetch('/cart/add', {
        method: 'POST',
        body: JSON.stringify({ productId, quantity })
      });
      if (data.success) {
        await fetchCart();
      }
      return data;
    } catch (err: any) {
      return { success: false, message: err.message };
    }
  };

  const addItem = async (item: { id: number; name: string; price: number; image?: string; slug: string }) => {
    return addToCart(item.id, 1);
  };

  const updateQuantity = async (productId: number, quantity: number) => {
    if (quantity <= 0) {
      return removeItem(productId);
    }
    try {
      const data = await apiFetch('/cart/update', {
        method: 'POST',
        body: JSON.stringify({ productId, quantity })
      });
      if (data.success) {
        await fetchCart();
      }
      return data;
    } catch (err: any) {
      return { success: false, message: err.message };
    }
  };

  const removeItem = async (productId: number) => {
    try {
      const data = await apiFetch('/cart/remove', {
        method: 'POST',
        body: JSON.stringify({ productId })
      });
      if (data.success) {
        await fetchCart();
      }
      return data;
    } catch (err: any) {
      return { success: false, message: err.message };
    }
  };

  const clearCart = async () => {
    try {
      const data = await apiFetch('/cart/clear', {
        method: 'POST'
      });
      if (data.success) {
        setCart(null);
        setCartCount(0);
      }
      return data;
    } catch (err: any) {
      return { success: false, message: err.message };
    }
  };

  const applyCouponCode = async (couponCode: string) => {
    try {
      const data = await apiFetch('/cart/coupon', {
        method: 'POST',
        body: JSON.stringify({ couponCode })
      });
      if (data.success) {
        await fetchCart();
      }
      return data;
    } catch (err: any) {
      return { success: false, message: err.message };
    }
  };

  useEffect(() => {
    fetchCart();
  }, [fetchCart]);

  // Map backend items to frontend items
  const items: ClientCartItem[] = cart?.items.map(item => ({
    id: item.productId,
    name: item.product.name,
    price: item.product.salePrice ? parseFloat(item.product.salePrice) : parseFloat(item.product.price),
    image: item.product.thumbnail || undefined,
    slug: item.product.slug,
    quantity: item.quantity
  })) || [];

  return {
    cart,
    items,
    itemCount: cartCount,
    total: cart?.subtotal || 0,
    loading,
    addToCart,
    addItem,
    updateQuantity,
    removeItem,
    clearCart,
    applyCouponCode,
    refreshCart: fetchCart
  };
};
