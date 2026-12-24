import { Request, Response, NextFunction } from 'express';
import prisma from '../config/db';
import { z } from 'zod';

// ============================================================
// DASHBOARD & STATS
// ============================================================
export const getDashboardStats = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const [
      totalOrders,
      pendingOrders,
      totalSalesSum,
      totalUsers,
      recentOrders,
      lowStockCount
    ] = await Promise.all([
      prisma.order.count(),
      prisma.order.count({ where: { status: 'pending' } }),
      prisma.order.aggregate({
        _sum: { grandTotal: true },
        where: { paymentStatus: 'paid' }
      }),
      prisma.user.count({ where: { roleId: 3 } }),
      prisma.order.findMany({
        take: 5,
        orderBy: { createdAt: 'desc' },
        include: { user: true }
      }),
      prisma.inventory.count({
        where: {
          quantity: { lte: prisma.inventory.fields.lowStockAlert }
        }
      })
    ]);

    return res.status(200).json({
      success: true,
      stats: {
        totalOrders,
        pendingOrders,
        totalSales: Number(totalSalesSum._sum.grandTotal || 0),
        totalUsers,
        lowStockCount
      },
      recentOrders
    });
  } catch (error) {
    next(error);
  }
};

export const getSalesChartData = async (req: Request, res: Response, next: NextFunction) => {
  try {
    // Return mock or calculated monthly sales for the last 6 months
    const now = new Date();
    const chartData = [];

    for (let i = 5; i >= 0; i--) {
      const startOfMonth = new Date(now.getFullYear(), now.getMonth() - i, 1);
      const endOfMonth = new Date(now.getFullYear(), now.getMonth() - i + 1, 0, 23, 59, 59);

      const sales = await prisma.order.aggregate({
        _sum: { grandTotal: true },
        where: {
          createdAt: {
            gte: startOfMonth,
            lte: endOfMonth
          },
          paymentStatus: 'paid'
        }
      });

      const monthName = startOfMonth.toLocaleString('default', { month: 'short' });
      chartData.push({
        month: monthName,
        sales: Number(sales._sum.grandTotal || 0)
      });
    }

    return res.status(200).json({ success: true, chartData });
  } catch (error) {
    next(error);
  }
};

// ============================================================
// PRODUCTS CRUD
// ============================================================
const productCreateSchema = z.object({
  name: z.string().min(2),
  slug: z.string().min(2),
  sku: z.string().min(2),
  categoryId: z.number().int().positive(),
  brandId: z.number().int().positive().optional().nullable(),
  supplierId: z.number().int().positive().optional().nullable(),
  shortDescription: z.string().optional().nullable(),
  description: z.string().optional().nullable(),
  price: z.number().positive(),
  salePrice: z.number().positive().optional().nullable(),
  material: z.string().optional().nullable(),
  woodType: z.string().optional().nullable(),
  color: z.string().optional().nullable(),
  dimensions: z.string().optional().nullable(),
  weight: z.number().optional().nullable(),
  thumbnail: z.string().optional().nullable(),
  isFeatured: z.boolean().optional(),
  isNewArrival: z.boolean().optional(),
  isBestSeller: z.boolean().optional(),
  quantity: z.number().int().nonnegative().default(0),
});

export const getAdminProducts = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const products = await prisma.product.findMany({
      where: { deletedAt: null },
      include: {
        category: true,
        brand: true,
        inventory: true
      },
      orderBy: { createdAt: 'desc' }
    });
    return res.status(200).json({ success: true, products });
  } catch (error) {
    next(error);
  }
};

export const createProduct = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const data = productCreateSchema.parse(req.body);

    const existingProduct = await prisma.product.findFirst({
      where: {
        OR: [
          { sku: data.sku },
          { slug: data.slug }
        ]
      }
    });

    if (existingProduct) {
      return res.status(400).json({ success: false, message: 'A product with this SKU or Slug already exists.' });
    }

    const product = await prisma.product.create({
      data: {
        name: data.name,
        slug: data.slug,
        sku: data.sku,
        categoryId: data.categoryId,
        brandId: data.brandId || null,
        supplierId: data.supplierId || null,
        shortDescription: data.shortDescription,
        description: data.description,
        price: data.price,
        salePrice: data.salePrice,
        material: data.material,
        woodType: data.woodType,
        color: data.color,
        dimensions: data.dimensions,
        weight: data.weight,
        thumbnail: data.thumbnail,
        isFeatured: data.isFeatured ? 1 : 0,
        isNewArrival: data.isNewArrival ? 1 : 0,
        isBestSeller: data.isBestSeller ? 1 : 0,
      }
    });

    // Create Inventory record
    await prisma.inventory.create({
      data: {
        productId: product.id,
        quantity: data.quantity,
        manageStock: 1
      }
    });

    // Log Activity
    await prisma.activityLog.create({
      data: {
        userId: req.user?.id,
        action: 'create_product',
        model: 'Product',
        modelId: product.id,
        description: `Created product: ${product.name}`,
        newValues: product as any
      }
    });

    return res.status(201).json({ success: true, message: 'Product created successfully!', product });
  } catch (error) {
    next(error);
  }
};

export const updateProduct = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    const data = productCreateSchema.partial().parse(req.body);
    const productId = parseInt(id);

    const product = await prisma.product.findUnique({ where: { id: productId } });
    if (!product) {
      return res.status(404).json({ success: false, message: 'Product not found.' });
    }

    const updateData: any = {};
    if (data.name !== undefined) updateData.name = data.name;
    if (data.slug !== undefined) updateData.slug = data.slug;
    if (data.sku !== undefined) updateData.sku = data.sku;
    if (data.categoryId !== undefined) updateData.categoryId = data.categoryId;
    if (data.brandId !== undefined) updateData.brandId = data.brandId;
    if (data.supplierId !== undefined) updateData.supplierId = data.supplierId;
    if (data.shortDescription !== undefined) updateData.shortDescription = data.shortDescription;
    if (data.description !== undefined) updateData.description = data.description;
    if (data.price !== undefined) updateData.price = data.price;
    if (data.salePrice !== undefined) updateData.salePrice = data.salePrice;
    if (data.material !== undefined) updateData.material = data.material;
    if (data.woodType !== undefined) updateData.woodType = data.woodType;
    if (data.color !== undefined) updateData.color = data.color;
    if (data.dimensions !== undefined) updateData.dimensions = data.dimensions;
    if (data.weight !== undefined) updateData.weight = data.weight;
    if (data.thumbnail !== undefined) updateData.thumbnail = data.thumbnail;
    if (data.isFeatured !== undefined) updateData.isFeatured = data.isFeatured ? 1 : 0;
    if (data.isNewArrival !== undefined) updateData.isNewArrival = data.isNewArrival ? 1 : 0;
    if (data.isBestSeller !== undefined) updateData.isBestSeller = data.isBestSeller ? 1 : 0;

    const updated = await prisma.product.update({
      where: { id: productId },
      data: updateData
    });

    if (data.quantity !== undefined) {
      await prisma.inventory.upsert({
        where: { productId },
        update: { quantity: data.quantity },
        create: { productId, quantity: data.quantity }
      });
    }

    await prisma.activityLog.create({
      data: {
        userId: req.user?.id,
        action: 'update_product',
        model: 'Product',
        modelId: productId,
        description: `Updated product: ${updated.name}`,
        oldValues: product as any,
        newValues: updated as any
      }
    });

    return res.status(200).json({ success: true, message: 'Product updated successfully!', product: updated });
  } catch (error) {
    next(error);
  }
};

export const deleteProduct = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    const productId = parseInt(id);

    const product = await prisma.product.findUnique({ where: { id: productId } });
    if (!product) {
      return res.status(404).json({ success: false, message: 'Product not found.' });
    }

    // Soft delete product
    await prisma.product.update({
      where: { id: productId },
      data: { deletedAt: new Date() }
    });

    await prisma.activityLog.create({
      data: {
        userId: req.user?.id,
        action: 'delete_product',
        model: 'Product',
        modelId: productId,
        description: `Soft deleted product: ${product.name}`
      }
    });

    return res.status(200).json({ success: true, message: 'Product deleted successfully.' });
  } catch (error) {
    next(error);
  }
};

export const toggleProductActive = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    const productId = parseInt(id);

    const product = await prisma.product.findUnique({ where: { id: productId } });
    if (!product) {
      return res.status(404).json({ success: false, message: 'Product not found.' });
    }

    const newActive = product.isActive === 1 ? 0 : 1;
    await prisma.product.update({
      where: { id: productId },
      data: { isActive: newActive }
    });

    return res.status(200).json({
      success: true,
      message: `Product ${newActive ? 'activated' : 'deactivated'} successfully.`
    });
  } catch (error) {
    next(error);
  }
};

// ============================================================
// CATEGORIES CRUD
// ============================================================
const categorySchema = z.object({
  name: z.string().min(2),
  slug: z.string().min(2),
  parentId: z.number().int().positive().optional().nullable(),
  image: z.string().optional().nullable(),
  icon: z.string().optional().nullable(),
  description: z.string().optional().nullable(),
  metaTitle: z.string().optional().nullable(),
  metaDesc: z.string().optional().nullable(),
  isFeatured: z.boolean().optional(),
  isActive: z.boolean().optional(),
});

export const createCategory = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const data = categorySchema.parse(req.body);

    const existing = await prisma.category.findUnique({ where: { slug: data.slug } });
    if (existing) {
      return res.status(400).json({ success: false, message: 'A category with this slug already exists.' });
    }

    const category = await prisma.category.create({
      data: {
        name: data.name,
        slug: data.slug,
        parentId: data.parentId || null,
        image: data.image,
        icon: data.icon,
        description: data.description,
        metaTitle: data.metaTitle,
        metaDesc: data.metaDesc,
        isFeatured: data.isFeatured ? 1 : 0,
        isActive: data.isActive === false ? 0 : 1
      }
    });

    return res.status(201).json({ success: true, message: 'Category created.', category });
  } catch (error) {
    next(error);
  }
};

export const updateCategory = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    const categoryId = parseInt(id);
    const data = categorySchema.partial().parse(req.body);

    const category = await prisma.category.findUnique({ where: { id: categoryId } });
    if (!category) {
      return res.status(404).json({ success: false, message: 'Category not found.' });
    }

    const updated = await prisma.category.update({
      where: { id: categoryId },
      data: {
        name: data.name,
        slug: data.slug,
        parentId: data.parentId !== undefined ? data.parentId : undefined,
        image: data.image,
        icon: data.icon,
        description: data.description,
        metaTitle: data.metaTitle,
        metaDesc: data.metaDesc,
        isFeatured: data.isFeatured !== undefined ? (data.isFeatured ? 1 : 0) : undefined,
        isActive: data.isActive !== undefined ? (data.isActive ? 1 : 0) : undefined
      }
    });

    return res.status(200).json({ success: true, message: 'Category updated.', category: updated });
  } catch (error) {
    next(error);
  }
};

export const deleteCategory = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    const categoryId = parseInt(id);

    const category = await prisma.category.findUnique({ where: { id: categoryId } });
    if (!category) {
      return res.status(404).json({ success: false, message: 'Category not found.' });
    }

    // Set children parentId to null or delete cascade, in our schema onDelete SetNull is specified
    await prisma.category.delete({ where: { id: categoryId } });

    return res.status(200).json({ success: true, message: 'Category deleted successfully.' });
  } catch (error) {
    next(error);
  }
};

// ============================================================
// ORDERS ADMINISTRATION
// ============================================================
export const getAdminOrders = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const orders = await prisma.order.findMany({
      include: {
        user: { select: { firstName: true, lastName: true, email: true } }
      },
      orderBy: { createdAt: 'desc' }
    });
    return res.status(200).json({ success: true, orders });
  } catch (error) {
    next(error);
  }
};

export const getAdminOrderDetails = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    const orderId = parseInt(id);

    const order = await prisma.order.findUnique({
      where: { id: orderId },
      include: {
        user: true,
        coupon: true,
        orderItems: true,
        orderStatusHistories: {
          orderBy: { createdAt: 'desc' }
        },
        payments: true
      }
    });

    if (!order) {
      return res.status(404).json({ success: false, message: 'Order not found.' });
    }

    return res.status(200).json({ success: true, order });
  } catch (error) {
    next(error);
  }
};

export const updateOrderStatus = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    const { status, comment } = req.body;
    const orderId = parseInt(id);

    const order = await prisma.order.findUnique({ where: { id: orderId } });
    if (!order) {
      return res.status(404).json({ success: false, message: 'Order not found.' });
    }

    const updated = await prisma.order.update({
      where: { id: orderId },
      data: {
        status,
        shippedAt: status === 'shipped' ? new Date() : undefined,
        deliveredAt: status === 'delivered' ? new Date() : undefined,
        paymentStatus: status === 'delivered' ? 'paid' : undefined
      }
    });

    // Create history
    await prisma.orderStatusHistory.create({
      data: {
        orderId,
        userId: req.user?.id,
        status,
        comment: comment || `Status updated to ${status}`
      }
    });

    return res.status(200).json({ success: true, message: 'Order status updated successfully!', order: updated });
  } catch (error) {
    next(error);
  }
};

// ============================================================
// SYSTEM SETTINGS
// ============================================================
export const getSettings = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const settings = await prisma.setting.findMany();
    return res.status(200).json({ success: true, settings });
  } catch (error) {
    next(error);
  }
};

export const updateSettings = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const settingsArray = req.body.settings; // Array of { group, key, value }

    if (!Array.isArray(settingsArray)) {
      return res.status(400).json({ success: false, message: 'Invalid settings payload format.' });
    }

    for (const item of settingsArray) {
      await prisma.setting.upsert({
        where: { uq_settings_key: { group: item.group, key: item.key } },
        update: { value: String(item.value) },
        create: {
          group: item.group,
          key: item.key,
          value: String(item.value)
        }
      });
    }

    return res.status(200).json({ success: true, message: 'Settings updated successfully!' });
  } catch (error) {
    next(error);
  }
};
