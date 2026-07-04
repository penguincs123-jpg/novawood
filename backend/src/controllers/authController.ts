import { Request, Response, NextFunction } from 'express';
import bcrypt from 'bcrypt';
import jwt from 'jsonwebtoken';
import { z } from 'zod';
import prisma from '../config/db';

const JWT_SECRET = process.env.JWT_SECRET || 'super_secret_jwt_key_nova_wood_2026_dev';
const JWT_EXPIRES_IN = process.env.JWT_EXPIRES_IN || '7d';

const registerSchema = z.object({
  firstName: z.string().min(2, 'First name must be at least 2 characters'),
  lastName: z.string().min(2, 'Last name must be at least 2 characters'),
  email: z.string().email('Invalid email address'),
  phone: z.string().optional(),
  password: z.string().min(6, 'Password must be at least 6 characters'),
});

const loginSchema = z.object({
  email: z.string().email('Invalid email address'),
  password: z.string().min(1, 'Password is required'),
  remember: z.boolean().optional(),
});

export const register = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const validatedData = registerSchema.parse(req.body);

    const existingUser = await prisma.user.findUnique({
      where: { email: validatedData.email },
    });

    if (existingUser) {
      return res.status(400).json({ success: false, message: 'This email is already registered.' });
    }

    const passwordHash = bcrypt.hashSync(validatedData.password, 12);
    const verificationToken = Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);

    // Create the customer user (roleId = 3 is Customer)
    const user = await prisma.user.create({
      data: {
        roleId: 3,
        firstName: validatedData.firstName,
        lastName: validatedData.lastName,
        email: validatedData.email,
        phone: validatedData.phone || null,
        password: passwordHash,
        verificationToken,
        isActive: 1,
        isVerified: 0, // Needs email verification
      },
    });

    // Mock Send Verification Email (Log to console/winston logger)
    console.log(`[MAILER] Sent Verification Email to ${user.email} (token: ${verificationToken})`);

    return res.status(201).json({
      success: true,
      message: 'Account created successfully! Please verify your email.',
      userId: user.id,
    });
  } catch (error) {
    next(error);
  }
};

export const login = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const validatedData = loginSchema.parse(req.body);

    const user = await prisma.user.findFirst({
      where: {
        email: validatedData.email,
        deletedAt: null,
      },
      include: {
        role: true,
      },
    });

    if (!user) {
      return res.status(400).json({ success: false, message: 'Invalid email or password.' });
    }

    if (!bcrypt.compareSync(validatedData.password, user.password)) {
      return res.status(400).json({ success: false, message: 'Invalid email or password.' });
    }

    if (user.isActive !== 1) {
      return res.status(403).json({ success: false, message: 'Your account has been suspended. Please contact support.' });
    }

    // Customer must be verified
    if (user.roleId === 3 && user.isVerified !== 1) {
      return res.status(403).json({
        success: false,
        unverified: true,
        message: 'Your email address is not verified yet. Please check your inbox.',
      });
    }

    // Generate JWT
    const tokenPayload = {
      id: user.id,
      roleId: user.roleId,
      roleSlug: user.role.slug,
      email: user.email,
      firstName: user.firstName,
    };

    const token = jwt.sign(tokenPayload, JWT_SECRET, { expiresIn: JWT_EXPIRES_IN as any });

    const cookieMaxAge = validatedData.remember ? 30 * 24 * 60 * 60 * 1000 : 24 * 60 * 60 * 1000; // 30 days or 1 day
    res.cookie('token', token, {
      httpOnly: true,
      secure: process.env.NODE_ENV === 'production',
      maxAge: cookieMaxAge,
      sameSite: 'lax',
    });

    // Update last login
    await prisma.user.update({
      where: { id: user.id },
      data: {
        lastLoginAt: new Date(),
        lastLoginIp: req.ip || '',
      },
    });

    // Strip password
    const { password, rememberToken, passwordResetToken, verificationToken, ...safeUser } = user;

    return res.status(200).json({
      success: true,
      message: 'Welcome back!',
      token,
      user: safeUser,
    });
  } catch (error) {
    next(error);
  }
};

export const logout = async (req: Request, res: Response, next: NextFunction) => {
  try {
    res.clearCookie('token');
    return res.status(200).json({ success: true, message: 'Logged out successfully.' });
  } catch (error) {
    next(error);
  }
};

export const getProfile = async (req: Request, res: Response, next: NextFunction) => {
  try {
    if (!req.user) {
      return res.status(401).json({ success: false, message: 'Not authenticated.' });
    }

    const user = await prisma.user.findUnique({
      where: { id: req.user.id },
      include: { role: true },
    });

    if (!user) {
      return res.status(404).json({ success: false, message: 'User not found.' });
    }

    const { password, ...safeUser } = user;
    return res.status(200).json({ success: true, user: safeUser });
  } catch (error) {
    next(error);
  }
};

export const updateProfile = async (req: Request, res: Response, next: NextFunction) => {
  try {
    if (!req.user) {
      return res.status(401).json({ success: false, message: 'Not authenticated.' });
    }

    const updateSchema = z.object({
      firstName: z.string().min(2).optional(),
      lastName: z.string().min(2).optional(),
      phone: z.string().optional(),
    });

    const validatedData = updateSchema.parse(req.body);

    const updatedUser = await prisma.user.update({
      where: { id: req.user.id },
      data: validatedData,
    });

    const { password, ...safeUser } = updatedUser;
    return res.status(200).json({
      success: true,
      message: 'Profile updated successfully!',
      user: safeUser,
    });
  } catch (error) {
    next(error);
  }
};

export const updatePassword = async (req: Request, res: Response, next: NextFunction) => {
  try {
    if (!req.user) {
      return res.status(401).json({ success: false, message: 'Not authenticated.' });
    }

    const passSchema = z.object({
      currentPassword: z.string().min(1),
      newPassword: z.string().min(6),
    });

    const validatedData = passSchema.parse(req.body);

    const user = await prisma.user.findUnique({
      where: { id: req.user.id },
    });

    if (!user) {
      return res.status(404).json({ success: false, message: 'User not found.' });
    }

    if (!bcrypt.compareSync(validatedData.currentPassword, user.password)) {
      return res.status(400).json({ success: false, message: 'Current password is incorrect.' });
    }

    const newPasswordHash = bcrypt.hashSync(validatedData.newPassword, 12);
    await prisma.user.update({
      where: { id: req.user.id },
      data: { password: newPasswordHash },
    });

    return res.status(200).json({ success: true, message: 'Password updated successfully!' });
  } catch (error) {
    next(error);
  }
};

export const forgotPassword = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { email } = req.body;
    if (!email) {
      return res.status(400).json({ success: false, message: 'Email address is required.' });
    }

    const user = await prisma.user.findUnique({
      where: { email },
    });

    if (!user) {
      // Return success to avoid email enumeration
      return res.status(200).json({ success: true, message: 'If an account exists, a reset link has been sent.' });
    }

    const resetToken = Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
    const expires = new Date(Date.now() + 3600 * 1000); // 1 hour

    await prisma.user.update({
      where: { id: user.id },
      data: {
        passwordResetToken: resetToken,
        passwordResetExpires: expires,
      },
    });

    console.log(`[MAILER] Sent Password Reset Email to ${user.email} (token: ${resetToken})`);

    return res.status(200).json({ success: true, message: 'If an account exists, a reset link has been sent.' });
  } catch (error) {
    next(error);
  }
};

export const resetPassword = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { token, password } = req.body;
    if (!token || !password || password.length < 6) {
      return res.status(400).json({ success: false, message: 'Token and new password (min 6 chars) are required.' });
    }

    const user = await prisma.user.findFirst({
      where: {
        passwordResetToken: token,
        passwordResetExpires: {
          gt: new Date(),
        },
      },
    });

    if (!user) {
      return res.status(400).json({ success: false, message: 'Invalid or expired password reset token.' });
    }

    const passwordHash = bcrypt.hashSync(password, 12);
    await prisma.user.update({
      where: { id: user.id },
      data: {
        password: passwordHash,
        passwordResetToken: null,
        passwordResetExpires: null,
      },
    });

    return res.status(200).json({ success: true, message: 'Password has been reset. You can now log in.' });
  } catch (error) {
    next(error);
  }
};

export const verifyEmail = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { token } = req.params;
    if (!token) {
      return res.status(400).json({ success: false, message: 'Verification token is required.' });
    }

    const user = await prisma.user.findFirst({
      where: { verificationToken: token },
    });

    if (!user) {
      return res.status(400).json({ success: false, message: 'Invalid email verification link.' });
    }

    await prisma.user.update({
      where: { id: user.id },
      data: {
        isVerified: 1,
        emailVerifiedAt: new Date(),
        verificationToken: null,
      },
    });

    return res.status(200).json({ success: true, message: 'Your email has been verified! You can now log in.' });
  } catch (error) {
    next(error);
  }
};
