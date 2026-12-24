import { Router } from 'express';
import * as authController from '../controllers/authController';
import * as productController from '../controllers/productController';
import * as categoryController from '../controllers/categoryController';
import * as cartController from '../controllers/cartController';
import * as checkoutController from '../controllers/checkoutController';
import * as adminController from '../controllers/adminController';
import * as systemController from '../controllers/systemController';
import { requireAuth, requireAdmin } from '../middlewares/auth';
import { upload } from '../middlewares/upload';

const router = Router();

// ============================================================
// PUBLIC ROUTES
// ============================================================

// Authentication
router.post('/auth/register', authController.register);
router.post('/auth/login', authController.login);
router.post('/auth/logout', authController.logout);
router.post('/auth/forgot-password', authController.forgotPassword);
router.post('/auth/reset-password', authController.resetPassword);
router.get('/auth/verify-email/:token', authController.verifyEmail);

// Products & Catalog
router.get('/products', productController.getProducts);
router.get('/products/live-search', productController.liveSearch);
router.get('/products/:slug', productController.getProductBySlug);

// Categories
router.get('/categories', categoryController.getCategories);
router.get('/categories/:slug', categoryController.getCategoryBySlug);

// Cart
router.get('/cart', cartController.getCart);
router.post('/cart/add', cartController.addToCart);
router.post('/cart/update', cartController.updateCartItem);
router.post('/cart/remove', cartController.removeFromCart);
router.post('/cart/clear', cartController.clearCart);
router.post('/cart/coupon', cartController.applyCoupon);
router.get('/cart/count', cartController.getCartCount);

// Checkout & Tracking
router.post('/checkout/place-order', upload.single('payment_receipt'), checkoutController.placeOrder);
router.get('/checkout/success/:orderNumber', checkoutController.getOrderSuccessDetails);
router.get('/checkout/track/:orderNumber', checkoutController.trackOrder);

// System / General
router.get('/system/sliders', systemController.getSliders);
router.get('/system/banners', systemController.getBanners);
router.post('/system/contact', systemController.submitContactMessage);
router.post('/system/newsletter/subscribe', systemController.subscribeNewsletter);

// ============================================================
// AUTHENTICATED USER ROUTES
// ============================================================
router.get('/auth/profile', requireAuth, authController.getProfile);
router.post('/auth/profile/update', requireAuth, authController.updateProfile);
router.post('/auth/password/update', requireAuth, authController.updatePassword);
router.post('/products/review', requireAuth, productController.addReview);

// ============================================================
// ADMIN PANEL ROUTES
// ============================================================
router.get('/admin/stats', requireAdmin, adminController.getDashboardStats);
router.get('/admin/chart/sales', requireAdmin, adminController.getSalesChartData);

// Admin Products CRUD
router.get('/admin/products', requireAdmin, adminController.getAdminProducts);
router.post('/admin/products', requireAdmin, adminController.createProduct);
router.put('/admin/products/:id', requireAdmin, adminController.updateProduct);
router.delete('/admin/products/:id', requireAdmin, adminController.deleteProduct);
router.post('/admin/products/:id/toggle', requireAdmin, adminController.toggleProductActive);

// Admin Categories CRUD
router.post('/admin/categories', requireAdmin, adminController.createCategory);
router.put('/admin/categories/:id', requireAdmin, adminController.updateCategory);
router.delete('/admin/categories/:id', requireAdmin, adminController.deleteCategory);

// Admin Orders
router.get('/admin/orders', requireAdmin, adminController.getAdminOrders);
router.get('/admin/orders/:id', requireAdmin, adminController.getAdminOrderDetails);
router.post('/admin/orders/:id/status', requireAdmin, adminController.updateOrderStatus);

// Admin Settings
router.get('/admin/settings', requireAdmin, adminController.getSettings);
router.post('/admin/settings', requireAdmin, adminController.updateSettings);

// Admin System Messages & Newsletter
router.get('/admin/messages', requireAdmin, systemController.getContactMessages);
router.delete('/admin/messages/:id', requireAdmin, systemController.deleteContactMessage);
router.get('/admin/newsletter', requireAdmin, systemController.getNewsletterSubscribers);

// Admin Reviews
router.get('/admin/reviews', requireAdmin, systemController.getAdminReviews);
router.post('/admin/reviews/:id/approve', requireAdmin, systemController.approveReview);
router.delete('/admin/reviews/:id', requireAdmin, systemController.deleteReview);

// Admin File Upload Helper
router.post('/admin/upload', requireAdmin, upload.single('file'), (req, res) => {
  if (!req.file) {
    return res.status(400).json({ success: false, message: 'No file uploaded.' });
  }
  return res.status(200).json({
    success: true,
    message: 'File uploaded successfully!',
    filePath: `/uploads/${req.file.filename}`
  });
});

export default router;
