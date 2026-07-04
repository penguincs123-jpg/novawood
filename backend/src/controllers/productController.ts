import { Request, Response, NextFunction } from 'express';
import { Prisma } from '@prisma/client';
import prisma from '../config/db';

export const getProducts = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { category, brand, sale, q, sort, limit = '12', page = '1' } = req.query;

    const limitNum = parseInt(limit as string) || 12;
    const pageNum = parseInt(page as string) || 1;
    const skipNum = (pageNum - 1) * limitNum;

    const where: any = {
      isActive: 1,
      deletedAt: null
    };

    // Category Filter (can be parent or subcategory)
    if (category) {
      const categoryRecord = await prisma.category.findUnique({
        where: { slug: category as string }
      });
      if (categoryRecord) {
        // Find subcategories if it's a parent category
        const subcategories = await prisma.category.findMany({
          where: { parentId: categoryRecord.id }
        });
        const categoryIds = [categoryRecord.id, ...subcategories.map(s => s.id)];
        where.categoryId = { in: categoryIds };
      }
    }

    // Brand Filter
    if (brand) {
      const brandRecord = await prisma.brand.findUnique({
        where: { slug: brand as string }
      });
      if (brandRecord) {
        where.brandId = brandRecord.id;
      }
    }

    // On Sale Filter
    if (sale === '1' || sale === 'true') {
      where.salePrice = { not: null };
    }

    // Search Query (Name, description, short description)
    if (q) {
      const queryStr = q as string;
      where.OR = [
        { name: { contains: queryStr } },
        { shortDescription: { contains: queryStr } },
        { description: { contains: queryStr } }
      ];
    }

    // Order By / Sorting
    let orderBy: any = { createdAt: 'desc' };
    if (sort === 'price-asc') {
      orderBy = { price: 'asc' };
    } else if (sort === 'price-desc') {
      orderBy = { price: 'desc' };
    } else if (sort === 'rating') {
      // Handled manually or fallback, let's fallback to created_at
      orderBy = { createdAt: 'desc' };
    } else if (sort === 'name-asc') {
      orderBy = { name: 'asc' };
    } else if (sort === 'name-desc') {
      orderBy = { name: 'desc' };
    }

    const [products, total] = await Promise.all([
      prisma.product.findMany({
        where,
        include: {
          category: true,
          brand: true,
          inventory: true,
          reviews: {
            where: { isApproved: 1 }
          }
        },
        orderBy,
        take: limitNum,
        skip: skipNum
      }),
      prisma.product.count({ where })
    ]);

    // Map averages
    const formattedProducts = products.map(prod => {
      const totalReviews = prod.reviews.length;
      const sumRatings = prod.reviews.reduce((sum, r) => sum + r.rating, 0);
      const avgRating = totalReviews > 0 ? sumRatings / totalReviews : 0;

      return {
        ...prod,
        avgRating,
        totalReviews,
        stockQuantity: prod.inventory?.quantity || 0
      };
    });

    return res.status(200).json({
      success: true,
      products: formattedProducts,
      pagination: {
        total,
        page: pageNum,
        limit: limitNum,
        pages: Math.ceil(total / limitNum)
      }
    });
  } catch (error) {
    next(error);
  }
};

export const getProductBySlug = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { slug } = req.params;

    const product = await prisma.product.findUnique({
      where: { slug, deletedAt: null },
      include: {
        category: true,
        brand: true,
        images: {
          orderBy: { sortOrder: 'asc' }
        },
        inventory: true,
        reviews: {
          where: { isApproved: 1 },
          include: {
            user: {
              select: { firstName: true, lastName: true }
            }
          },
          orderBy: { createdAt: 'desc' }
        }
      }
    });

    if (!product) {
      return res.status(404).json({ success: false, message: 'Product not found.' });
    }

    // Increment view count asynchronously
    prisma.product.update({
      where: { id: product.id },
      data: { views: { increment: 1 } }
    }).catch(console.error);

    // Calculate rating details
    const totalReviews = product.reviews.length;
    const sumRatings = product.reviews.reduce((sum, r) => sum + r.rating, 0);
    const avgRating = totalReviews > 0 ? sumRatings / totalReviews : 0;

    // Fetch related products
    const relatedProducts = await prisma.product.findMany({
      where: {
        categoryId: product.categoryId,
        id: { not: product.id },
        isActive: 1,
        deletedAt: null
      },
      take: 4,
      include: {
        category: true,
        brand: true,
        reviews: { where: { isApproved: 1 } }
      }
    });

    const formattedRelated = relatedProducts.map(rp => {
      const rpReviews = rp.reviews.length;
      const rpSum = rp.reviews.reduce((sum, r) => sum + r.rating, 0);
      return {
        ...rp,
        avgRating: rpReviews > 0 ? rpSum / rpReviews : 0,
        totalReviews: rpReviews
      };
    });

    return res.status(200).json({
      success: true,
      product: {
        ...product,
        avgRating,
        totalReviews,
        stockQuantity: product.inventory?.quantity || 0
      },
      relatedProducts: formattedRelated
    });
  } catch (error) {
    next(error);
  }
};

export const liveSearch = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { q } = req.query;
    if (!q || (q as string).length < 2) {
      return res.status(200).json({ success: true, products: [] });
    }

    const queryStr = q as string;
    const products = await prisma.product.findMany({
      where: {
        isActive: 1,
        deletedAt: null,
        OR: [
          { name: { contains: queryStr } },
          { sku: { contains: queryStr } }
        ]
      },
      select: {
        id: true,
        name: true,
        slug: true,
        price: true,
        salePrice: true,
        thumbnail: true
      },
      take: 5
    });

    return res.status(200).json({ success: true, products });
  } catch (error) {
    next(error);
  }
};

export const addReview = async (req: Request, res: Response, next: NextFunction) => {
  try {
    if (!req.user) {
      return res.status(401).json({ success: false, message: 'Not authenticated.' });
    }

    const { productId, rating, title, body } = req.body;

    if (!productId || !rating || !body) {
      return res.status(400).json({ success: false, message: 'Product ID, rating (1-5), and review text are required.' });
    }

    const parsedRating = parseInt(rating);
    if (parsedRating < 1 || parsedRating > 5) {
      return res.status(400).json({ success: false, message: 'Rating must be between 1 and 5.' });
    }

    // Verify if product exists
    const product = await prisma.product.findUnique({
      where: { id: parseInt(productId), deletedAt: null }
    });

    if (!product) {
      return res.status(404).json({ success: false, message: 'Product not found.' });
    }

    // Check if user has already reviewed the product
    const existingReview = await prisma.review.findFirst({
      where: {
        productId: product.id,
        userId: req.user.id
      }
    });

    if (existingReview) {
      return res.status(400).json({ success: false, message: 'You have already submitted a review for this product.' });
    }

    // Check if verified purchase (has a delivered order containing this product)
    const verifiedOrder = await prisma.order.findFirst({
      where: {
        userId: req.user.id,
        status: 'delivered',
        orderItems: {
          some: {
            productId: product.id
          }
        }
      }
    });

    const isVerified = verifiedOrder ? 1 : 0;

    const review = await prisma.review.create({
      data: {
        productId: product.id,
        userId: req.user.id,
        orderId: verifiedOrder ? verifiedOrder.id : null,
        rating: parsedRating,
        title: title || null,
        body,
        isApproved: 0, // Admin must approve
        isVerified,
        helpful: 0
      }
    });

    return res.status(201).json({
      success: true,
      message: 'Review submitted successfully! It will appear once approved by an administrator.',
      review
    });
  } catch (error) {
    next(error);
  }
};
