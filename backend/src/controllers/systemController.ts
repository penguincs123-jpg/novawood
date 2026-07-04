import { Request, Response, NextFunction } from 'express';
import prisma from '../config/db';
import { z } from 'zod';

// ============================================================
// PUBLIC SLIDERS & BANNERS
// ============================================================
export const getSliders = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const sliders = await prisma.slider.findMany({
      where: { isActive: 1 },
      orderBy: { sortOrder: 'asc' }
    });
    return res.status(200).json({ success: true, sliders });
  } catch (error) {
    next(error);
  }
};

export const getBanners = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const banners = await prisma.banner.findMany({
      where: { isActive: 1 },
      orderBy: { sortOrder: 'asc' },
      take: 3
    });
    return res.status(200).json({ success: true, banners });
  } catch (error) {
    next(error);
  }
};

// ============================================================
// CONTACT MESSAGES
// ============================================================
const contactSchema = z.object({
  name: z.string().min(2),
  email: z.string().email(),
  phone: z.string().optional(),
  subject: z.string().min(3),
  message: z.string().min(10)
});

export const submitContactMessage = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const data = contactSchema.parse(req.body);

    const message = await prisma.contactMessage.create({
      data: {
        name: data.name,
        email: data.email,
        phone: data.phone || null,
        subject: data.subject,
        message: data.message,
        status: 'unread',
        ipAddress: req.ip || ''
      }
    });

    console.log(`[CONTACT] Message received from ${data.email}: ${data.subject}`);

    return res.status(201).json({
      success: true,
      message: 'Thank you! Your message has been sent. We will get back to you shortly.',
      messageId: message.id
    });
  } catch (error) {
    next(error);
  }
};

export const getContactMessages = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const messages = await prisma.contactMessage.findMany({
      orderBy: { createdAt: 'desc' }
    });
    return res.status(200).json({ success: true, messages });
  } catch (error) {
    next(error);
  }
};

export const deleteContactMessage = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    await prisma.contactMessage.delete({ where: { id: parseInt(id) } });
    return res.status(200).json({ success: true, message: 'Message deleted successfully.' });
  } catch (error) {
    next(error);
  }
};

// ============================================================
// NEWSLETTER
// ============================================================
export const subscribeNewsletter = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { email } = req.body;
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      return res.status(400).json({ success: false, message: 'Please provide a valid email address.' });
    }

    const existing = await prisma.newsletterSubscriber.findUnique({
      where: { email }
    });

    if (existing) {
      return res.status(200).json({ success: true, message: 'You are already subscribed to our newsletter!' });
    }

    await prisma.newsletterSubscriber.create({
      data: {
        email,
        isConfirmed: 1,
        subscribedAt: new Date()
      }
    });

    return res.status(201).json({
      success: true,
      message: 'Thank you for subscribing to our newsletter!'
    });
  } catch (error) {
    next(error);
  }
};

export const getNewsletterSubscribers = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const subscribers = await prisma.newsletterSubscriber.findMany({
      orderBy: { subscribedAt: 'desc' }
    });
    return res.status(200).json({ success: true, subscribers });
  } catch (error) {
    next(error);
  }
};
export const getAdminReviews = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const reviews = await prisma.review.findMany({
      include: {
        product: true,
        user: true
      },
      orderBy: { createdAt: 'desc' }
    });
    return res.status(200).json({ success: true, reviews });
  } catch (error) {
    next(error);
  }
};

export const approveReview = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    await prisma.review.update({
      where: { id: parseInt(id) },
      data: { isApproved: 1 }
    });
    return res.status(200).json({ success: true, message: 'Review approved successfully.' });
  } catch (error) {
    next(error);
  }
};

export const deleteReview = async (req: Request, res: Response, next: NextFunction) => {
  try {
    const { id } = req.params;
    await prisma.review.delete({
      where: { id: parseInt(id) }
    });
    return res.status(200).json({ success: true, message: 'Review deleted successfully.' });
  } catch (error) {
    next(error);
  }
};
