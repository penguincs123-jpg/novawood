import { Request, Response, NextFunction } from 'express';
import jwt from 'jsonwebtoken';
import { AuthUser } from '../types/express';
import prisma from '../config/db';

const JWT_SECRET = process.env.JWT_SECRET || 'super_secret_jwt_key_nova_wood_2026_dev';

export interface DecodedToken {
  id: number;
  roleId: number;
  roleSlug: string;
  email: string;
  firstName: string;
  lastName: string;
}

export const authenticateToken = async (req: Request, res: Response, next: NextFunction) => {
  try {
    let token = '';

    // Check auth header
    const authHeader = req.headers['authorization'];
    if (authHeader && authHeader.startsWith('Bearer ')) {
      token = authHeader.split(' ')[1];
    }

    // Check cookie
    if (!token) {
      const cookieHeader = req.headers.cookie;
      if (cookieHeader) {
        const cookies = cookieHeader.split(';').reduce((acc, c) => {
          const [key, val] = c.trim().split('=');
          if (key && val) {
            acc[key] = decodeURIComponent(val);
          }
          return acc;
        }, {} as Record<string, string>);
        token = cookies.token;
      }
    }

    if (!token) {
      return next(); // Continue without setting req.user
    }

    const decoded = jwt.verify(token, JWT_SECRET) as DecodedToken;

    // Verify user is active and not deleted
    const user = await prisma.user.findFirst({
      where: {
        id: decoded.id,
        isActive: 1,
        deletedAt: null
      },
      include: {
        role: true
      }
    });

    if (!user) {
      return next(); // User doesn't exist, is disabled, or deleted
    }

    req.user = {
      id: user.id,
      roleId: user.roleId,
      roleSlug: user.role.slug,
      email: user.email,
      firstName: user.firstName,
      lastName: user.lastName
    };

    next();
  } catch (error) {
    // If token is invalid/expired, we just proceed as guest (controllers will check requireAuth if needed)
    next();
  }
};

export const requireAuth = (req: Request, res: Response, next: NextFunction) => {
  if (!req.user) {
    return res.status(401).json({ success: false, message: 'Authentication required. Please log in.' });
  }
  next();
};

export const requireAdmin = (req: Request, res: Response, next: NextFunction) => {
  if (!req.user) {
    return res.status(401).json({ success: false, message: 'Authentication required. Please log in.' });
  }

  const role = req.user.roleSlug;
  if (role !== 'admin' && role !== 'super-admin') {
    return res.status(403).json({ success: false, message: 'Access denied. Administrator privileges required.' });
  }
  next();
};
