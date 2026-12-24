import { Request, Response, NextFunction } from 'express';
import prisma from '../config/db';

export const getCategories = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const categories = await prisma.category.findMany({
      where: {
        isActive: 1,
        parentId: null // Top level categories
      },
      include: {
        children: {
          where: { isActive: 1 },
          orderBy: { sortOrder: 'asc' }
        },
        _count: {
          select: {
            products: {
              where: { isActive: 1, deletedAt: null }
            }
          }
        }
      },
      orderBy: { sortOrder: 'asc' }
    });

    return res.status(200).json({
      success: true,
      categories
    });
  } catch (error) {
    next(error);
  }
};

export const getCategoryBySlug = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { slug } = req.params;

    const category = await prisma.category.findUnique({
      where: { slug },
      include: {
        parent: true,
        children: {
          where: { isActive: 1 },
          orderBy: { sortOrder: 'asc' }
        },
        products: {
          where: { isActive: 1, deletedAt: null },
          include: {
            brand: true,
            reviews: { where: { isApproved: 1 } }
          },
          take: 24 // Paginated limit fallback
        }
      }
    });

    if (!category) {
      return res.status(404).json({ success: false, message: 'Category not found.' });
    }

    // Process average ratings for products in this category
    const productsWithReviews = category.products.map(p => {
      const rpReviews = p.reviews.length;
      const rpSum = p.reviews.reduce((sum, r) => sum + r.rating, 0);
      return {
        ...p,
        avgRating: rpReviews > 0 ? rpSum / rpReviews : 0,
        totalReviews: rpReviews
      };
    });

    return res.status(200).json({
      success: true,
      category: {
        ...category,
        products: productsWithReviews
      }
    });
  } catch (error) {
    next(error);
  }
};
