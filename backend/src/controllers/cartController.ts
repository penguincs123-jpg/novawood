import { Request, Response, NextFunction } from 'express';
import prisma from '../config/db';

const getOrCreateCart = async (userId: number | null, sessionId: string | null) => {
  if (userId) {
    // If logged in, find cart by user ID
    let cart = await prisma.cart.findFirst({
      where: { userId },
      include: { coupon: true }
    });
    if (!cart) {
      cart = await prisma.cart.create({
        data: { userId },
        include: { coupon: true }
      });
    }
    return cart;
  } else if (sessionId) {
    // If guest, find cart by session ID
    let cart = await prisma.cart.findFirst({
      where: { sessionId },
      include: { coupon: true }
    });
    if (!cart) {
      cart = await prisma.cart.create({
        data: { sessionId },
        include: { coupon: true }
      });
    }
    return cart;
  }
  throw new Error('User ID or Session ID is required to access cart.');
};

export const getCart = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const userId = req.user?.id || null;
    const sessionId = (req.query.sessionId as string) || (req.headers['x-session-id'] as string) || null;

    if (!userId && !sessionId) {
      return res.status(200).json({ success: true, cart: { cartItems: [], subtotal: 0, grandTotal: 0 } });
    }

    const cart = await getOrCreateCart(userId, sessionId);

    const cartItems = await prisma.cartItem.findMany({
      where: { cartId: cart.id },
      include: {
        product: {
          select: {
            id: true,
            name: true,
            slug: true,
            sku: true,
            price: true,
            salePrice: true,
            thumbnail: true,
            isActive: true,
            deletedAt: true
          }
        }
      }
    });

    // Clean up items if product is inactive or deleted
    const validItems = cartItems.filter(item => item.product && item.product.isActive === 1 && item.product.deletedAt === null);

    const subtotal = validItems.reduce((sum, item) => {
      const price = Number(item.price);
      return sum + price * item.quantity;
    }, 0);

    let discountAmount = 0;
    if (cart.coupon) {
      const coupon = cart.coupon;
      if (coupon.type === 'percentage') {
        discountAmount = subtotal * (Number(coupon.value) / 100);
        if (coupon.maxDiscount && discountAmount > Number(coupon.maxDiscount)) {
          discountAmount = Number(coupon.maxDiscount);
        }
      } else if (coupon.type === 'fixed') {
        discountAmount = Number(coupon.value);
      }
      // If order value is below min order value, ignore coupon
      if (subtotal < Number(coupon.minOrderValue)) {
        discountAmount = 0;
        // Strip coupon from cart in DB
        await prisma.cart.update({
          where: { id: cart.id },
          data: { couponId: null }
        });
        cart.coupon = null;
      }
    }

    const grandTotal = Math.max(0, subtotal - discountAmount);

    return res.status(200).json({
      success: true,
      cart: {
        id: cart.id,
        userId: cart.userId,
        sessionId: cart.sessionId,
        couponCode: cart.coupon?.code || null,
        couponType: cart.coupon?.type || null,
        couponValue: cart.coupon?.value || null,
        discountAmount,
        subtotal,
        grandTotal,
        items: validItems
      }
    });
  } catch (error) {
    next(error);
  }
};

export const addToCart = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const userId = req.user?.id || null;
    const { productId, quantity = 1, sessionId } = req.body;

    if (!productId) {
      return res.status(400).json({ success: false, message: 'Product ID is required.' });
    }

    const product = await prisma.product.findUnique({
      where: { id: parseInt(productId), isActive: 1, deletedAt: null }
    });

    if (!product) {
      return res.status(404).json({ success: false, message: 'Product not found.' });
    }

    const sId = sessionId || (req.headers['x-session-id'] as string) || null;
    if (!userId && !sId) {
      return res.status(400).json({ success: false, message: 'User ID or Session ID is required.' });
    }

    const cart = await getOrCreateCart(userId, sId);
    const price = product.salePrice ? Number(product.salePrice) : Number(product.price);

    // Upsert Cart Item
    const existingItem = await prisma.cartItem.findUnique({
      where: {
        uq_cart_product: {
          cartId: cart.id,
          productId: product.id
        }
      }
    });

    if (existingItem) {
      await prisma.cartItem.update({
        where: { id: existingItem.id },
        data: { quantity: existingItem.quantity + parseInt(quantity) }
      });
    } else {
      await prisma.cartItem.create({
        data: {
          cartId: cart.id,
          productId: product.id,
          quantity: parseInt(quantity),
          price
        }
      });
    }

    // Get count
    const count = await prisma.cartItem.count({ where: { cartId: cart.id } });

    return res.status(200).json({
      success: true,
      message: 'Product added to cart.',
      cartCount: count
    });
  } catch (error) {
    next(error);
  }
};

export const updateCartItem = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const userId = req.user?.id || null;
    const { productId, quantity, sessionId } = req.body;

    if (!productId || quantity === undefined) {
      return res.status(400).json({ success: false, message: 'Product ID and quantity are required.' });
    }

    const sId = sessionId || (req.headers['x-session-id'] as string) || null;
    const cart = await getOrCreateCart(userId, sId);

    const qty = parseInt(quantity);
    if (qty <= 0) {
      // Remove item
      await prisma.cartItem.delete({
        where: {
          uq_cart_product: {
            cartId: cart.id,
            productId: parseInt(productId)
          }
        }
      });
    } else {
      await prisma.cartItem.update({
        where: {
          uq_cart_product: {
            cartId: cart.id,
            productId: parseInt(productId)
          }
        },
        data: { quantity: qty }
      });
    }

    const count = await prisma.cartItem.count({ where: { cartId: cart.id } });

    return res.status(200).json({
      success: true,
      message: 'Cart updated.',
      cartCount: count
    });
  } catch (error) {
    next(error);
  }
};

export const removeFromCart = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const userId = req.user?.id || null;
    const { productId, sessionId } = req.body;

    if (!productId) {
      return res.status(400).json({ success: false, message: 'Product ID is required.' });
    }

    const sId = sessionId || (req.headers['x-session-id'] as string) || null;
    const cart = await getOrCreateCart(userId, sId);

    await prisma.cartItem.delete({
      where: {
        uq_cart_product: {
          cartId: cart.id,
          productId: parseInt(productId)
        }
      }
    });

    const count = await prisma.cartItem.count({ where: { cartId: cart.id } });

    return res.status(200).json({
      success: true,
      message: 'Item removed from cart.',
      cartCount: count
    });
  } catch (error) {
    next(error);
  }
};

export const clearCart = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const userId = req.user?.id || null;
    const { sessionId } = req.body;

    const sId = sessionId || (req.headers['x-session-id'] as string) || null;
    const cart = await getOrCreateCart(userId, sId);

    await prisma.cartItem.deleteMany({
      where: { cartId: cart.id }
    });

    return res.status(200).json({
      success: true,
      message: 'Cart cleared.',
      cartCount: 0
    });
  } catch (error) {
    next(error);
  }
};

export const applyCoupon = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const userId = req.user?.id || null;
    const { couponCode, sessionId } = req.body;

    if (!couponCode) {
      return res.status(400).json({ success: false, message: 'Coupon code is required.' });
    }

    const coupon = await prisma.coupon.findUnique({
      where: { code: couponCode, isActive: 1 }
    });

    if (!coupon) {
      return res.status(400).json({ success: false, message: 'Invalid or expired coupon.' });
    }

    if (coupon.startsAt && new Date() < coupon.startsAt) {
      return res.status(400).json({ success: false, message: 'Invalid or expired coupon.' });
    }

    if (coupon.expiresAt && new Date() > coupon.expiresAt) {
      return res.status(400).json({ success: false, message: 'Invalid or expired coupon.' });
    }

    if (coupon.usageLimit !== null && coupon.usedCount >= coupon.usageLimit) {
      return res.status(400).json({ success: false, message: 'This coupon has reached its usage limit.' });
    }

    const sId = sessionId || (req.headers['x-session-id'] as string) || null;
    const cart = await getOrCreateCart(userId, sId);

    await prisma.cart.update({
      where: { id: cart.id },
      data: { couponId: coupon.id }
    });

    return res.status(200).json({
      success: true,
      message: 'Coupon applied successfully!'
    });
  } catch (error) {
    next(error);
  }
};

export const getCartCount = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const userId = req.user?.id || null;
    const sessionId = (req.query.sessionId as string) || (req.headers['x-session-id'] as string) || null;

    if (!userId && !sessionId) {
      return res.status(200).json({ success: true, count: 0 });
    }

    const cart = await getOrCreateCart(userId, sessionId);
    const count = await prisma.cartItem.count({ where: { cartId: cart.id } });

    return res.status(200).json({ success: true, count });
  } catch (error) {
    next(error);
  }
};
