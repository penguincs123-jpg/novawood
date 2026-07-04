import { Request, Response, NextFunction } from 'express';
import { z } from 'zod';
import prisma from '../config/db';
import { v4 as uuidv4 } from 'uuid';

const checkoutSchema = z.object({
  email: z.string().email('Invalid email address'),
  fullName: z.string().min(2, 'Full name is required'),
  phone: z.string().min(5, 'Phone number is required'),
  addressLine1: z.string().min(5, 'Address is required'),
  addressLine2: z.string().optional(),
  city: z.string().min(2, 'City is required'),
  state: z.string().optional(),
  country: z.string().default('Egypt'),
  paymentMethod: z.enum(['cash', 'visa', 'mastercard', 'paypal', 'bank_transfer', 'vodafone_cash', 'instapay'] as const),
  notes: z.string().optional(),
  sessionId: z.string().optional()
});

const generateOrderNumber = () => {
  const dateStr = new Date().toISOString().slice(0, 10).replace(/-/g, '');
  const rand = Math.floor(1000 + Math.random() * 9000);
  return `NW-${dateStr}-${rand}`;
};

export const placeOrder = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const validatedData = checkoutSchema.parse(req.body);
    const userId = req.user?.id || null;
    const sId = validatedData.sessionId || (req.headers['x-session-id'] as string) || null;

    if (!userId && !sId) {
      return res.status(400).json({ success: false, message: 'User ID or Session ID is required.' });
    }

    // Get Cart
    const cart = await prisma.cart.findFirst({
      where: userId ? { userId } : { sessionId: sId },
      include: {
        coupon: true,
        cartItems: {
          include: {
            product: {
              include: {
                inventory: true
              }
            }
          }
        }
      }
    });

    if (!cart || cart.cartItems.length === 0) {
      return res.status(400).json({ success: false, message: 'Your cart is empty.' });
    }

    // Filter active and non-deleted products
    const validItems = cart.cartItems.filter(
      item => item.product && item.product.isActive === 1 && item.product.deletedAt === null
    );

    if (validItems.length === 0) {
      return res.status(400).json({ success: false, message: 'Your cart contains no active products.' });
    }

    // Validate Stock Availability
    for (const item of validItems) {
      const inv = item.product.inventory;
      if (inv && inv.manageStock === 1 && inv.quantity < item.quantity) {
        return res.status(400).json({
          success: false,
          message: `Oversold Alert: Only ${inv.quantity} units of [${item.product.name}] are available in inventory.`
        });
      }
    }

    // Calculate subtotal
    const subtotal = validItems.reduce((sum, item) => {
      return sum + Number(item.price) * item.quantity;
    }, 0);

    // Apply Coupon
    let discountAmount = 0;
    if (cart.coupon) {
      const coupon = cart.coupon;
      if (subtotal >= Number(coupon.minOrderValue)) {
        if (coupon.type === 'percentage') {
          discountAmount = subtotal * (Number(coupon.value) / 100);
          if (coupon.maxDiscount && discountAmount > Number(coupon.maxDiscount)) {
            discountAmount = Number(coupon.maxDiscount);
          }
        } else if (coupon.type === 'fixed') {
          discountAmount = Number(coupon.value);
        }
      }
    }

    // Shipping rules: standard 50 EGP, free above 500 EGP
    const shippingThreshold = 500;
    const standardShipping = 50;
    const shippingAmount = subtotal >= shippingThreshold ? 0 : standardShipping;

    const grandTotal = Math.max(0, subtotal + shippingAmount - discountAmount);

    // Initial payment status
    let paymentStatus: 'paid' | 'unpaid' = 'unpaid';
    if (validatedData.paymentMethod === 'visa' || validatedData.paymentMethod === 'mastercard' || validatedData.paymentMethod === 'paypal') {
      paymentStatus = 'paid';
    }

    const orderNumber = generateOrderNumber();
    const receiptPath = req.file ? `/uploads/${req.file.filename}` : '';

    const shippingAddress = {
      fullName: validatedData.fullName,
      phone: validatedData.phone,
      addressLine1: validatedData.addressLine1,
      addressLine2: validatedData.addressLine2 || '',
      city: validatedData.city,
      state: validatedData.state || '',
      country: validatedData.country
    };

    // Execute order creation in a transaction
    const finalOrder = await prisma.$transaction(async (tx) => {
      // 1. Create order
      const order = await tx.order.create({
        data: {
          orderNumber,
          userId,
          couponId: cart.couponId,
          status: 'pending',
          paymentStatus,
          paymentMethod: validatedData.paymentMethod,
          subtotal,
          taxAmount: 0.00,
          shippingAmount,
          discountAmount,
          grandTotal,
          currency: 'EGP',
          notes: validatedData.notes || null,
          shippingAddress,
          billingAddress: shippingAddress,
          ipAddress: req.ip || '',
          isGuest: userId ? 0 : 1,
          guestEmail: userId ? null : validatedData.email,
          guestName: userId ? null : validatedData.fullName,
          guestPhone: userId ? null : validatedData.phone
        }
      });

      // 2. Create payment record if custom transfer or simulated payment
      if (validatedData.paymentMethod === 'vodafone_cash' || validatedData.paymentMethod === 'instapay') {
        await tx.payment.create({
          data: {
            orderId: order.id,
            userId,
            transactionId: `TXN-${Date.now()}-${Math.floor(1000 + Math.random() * 9000)}`,
            gateway: validatedData.paymentMethod,
            method: 'transfer',
            amount: grandTotal,
            currency: 'EGP',
            status: 'pending',
            payload: { receiptImage: receiptPath }
          }
        });
      } else if (paymentStatus === 'paid') {
        await tx.payment.create({
          data: {
            orderId: order.id,
            userId,
            transactionId: `SIM-${Date.now()}`,
            gateway: 'simulation',
            method: 'card',
            amount: grandTotal,
            currency: 'EGP',
            status: 'success',
            payload: { simulated: true },
            paidAt: new Date()
          }
        });
      }

      // 3. Create order items and adjust stocks
      for (const item of validItems) {
        await tx.orderItem.create({
          data: {
            orderId: order.id,
            productId: item.productId,
            productName: item.product.name,
            sku: item.product.sku,
            thumbnail: item.product.thumbnail,
            quantity: item.quantity,
            unitPrice: item.price,
            taxRate: 0.00,
            discount: 0.00,
            total: Number(item.price) * item.quantity
          }
        });

        // Deduct inventory
        if (item.product.inventory && item.product.inventory.manageStock === 1) {
          const newQty = item.product.inventory.quantity - item.quantity;
          await tx.inventory.update({
            where: { productId: item.productId },
            data: { quantity: newQty }
          });

          // Log inventory transaction
          await tx.inventoryTransaction.create({
            data: {
              productId: item.productId,
              userId,
              type: 'sale',
              quantity: -item.quantity,
              beforeQty: item.product.inventory.quantity,
              afterQty: newQty,
              reference: orderNumber,
              notes: 'Website Checkout'
            }
          });
        }
      }

      // 4. Update Coupon used_count
      if (cart.couponId) {
        await tx.coupon.update({
          where: { id: cart.couponId },
          data: {
            usedCount: { increment: 1 }
          }
        });
      }

      // 5. Add order status history
      await tx.orderStatusHistory.create({
        data: {
          orderId: order.id,
          userId,
          status: 'pending',
          comment: 'Order placed on website'
        }
      });

      // 6. Create notification
      if (userId) {
        await tx.notification.create({
          data: {
            id: uuidv4(),
            userId,
            type: 'order_placed',
            title: 'Order Placed successfully!',
            body: `Your order #${orderNumber} of EGP ${grandTotal.toFixed(2)} has been placed and is pending confirmation.`
          }
        });
      }

      // 7. Clear cart items
      await tx.cartItem.deleteMany({
        where: { cartId: cart.id }
      });

      return order;
    });

    console.log(`[ORDER] Created Order #${orderNumber} successfully.`);

    return res.status(201).json({
      success: true,
      message: 'Order placed successfully!',
      orderNumber,
      orderId: finalOrder.id
    });
  } catch (error) {
    next(error);
  }
};

export const getOrderSuccessDetails = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { orderNumber } = req.params;

    const order = await prisma.order.findUnique({
      where: { orderNumber },
      include: {
        orderItems: true
      }
    });

    if (!order) {
      return res.status(404).json({ success: false, message: 'Order not found.' });
    }

    return res.status(200).json({
      success: true,
      order
    });
  } catch (error) {
    next(error);
  }
};

export const trackOrder = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { orderNumber } = req.params;

    const order = await prisma.order.findUnique({
      where: { orderNumber },
      select: {
        orderNumber: true,
        status: true,
        shippedAt: true,
        deliveredAt: true,
        trackingNumber: true,
        createdAt: true,
        orderStatusHistories: {
          orderBy: { createdAt: 'desc' }
        }
      }
    });

    if (!order) {
      return res.status(404).json({ success: false, message: 'Order not found.' });
    }

    return res.status(200).json({
      success: true,
      order
    });
  } catch (error) {
    next(error);
  }
};
