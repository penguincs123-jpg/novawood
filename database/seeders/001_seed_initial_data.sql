-- ============================================================
-- Nova Wood Database Seeders - Initial Data (Modified for Hostinger)
-- ============================================================

-- ============================================================
-- Roles
-- ============================================================
INSERT INTO `roles` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Super Admin', 'super-admin', 'Full system access'),
(2, 'Admin',       'admin',       'Administrative access'),
(3, 'Customer',    'customer',    'Regular customer');

-- ============================================================
-- Permissions
-- ============================================================
INSERT INTO `permissions` (`name`, `slug`, `group`) VALUES
-- Products
('View Products',   'products.view',   'products'),
('Create Products', 'products.create', 'products'),
('Edit Products',   'products.edit',   'products'),
('Delete Products', 'products.delete', 'products'),
-- Orders
('View Orders',     'orders.view',     'orders'),
('Edit Orders',     'orders.edit',     'orders'),
('Delete Orders',   'orders.delete',   'orders'),
-- Customers
('View Customers',  'customers.view',  'customers'),
('Edit Customers',  'customers.edit',  'customers'),
('Delete Customers','customers.delete','customers'),
-- Settings
('Manage Settings', 'settings.manage', 'settings'),
-- Reports
('View Reports',    'reports.view',    'reports');

-- ============================================================
-- Super Admin gets all permissions
-- ============================================================
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 1, id FROM `permissions`;

-- Admin gets all except delete customers
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 2, id FROM `permissions` WHERE `slug` != 'customers.delete';

-- ============================================================
-- Default Admin User (password: Admin@123)
-- ============================================================
INSERT INTO `users` (`role_id`, `first_name`, `last_name`, `email`, `phone`, `password`, `is_active`, `is_verified`, `email_verified_at`) VALUES
(1, 'Nova', 'Admin',    'admin@novawood.com',    '+201000000001', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, NOW()),
(2, 'Store', 'Manager', 'manager@novawood.com',  '+201000000002', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, NOW()),
(3, 'Ahmed', 'Mohamed', 'customer@example.com',  '+201000000003', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, NOW());

-- ============================================================
-- Categories
-- ============================================================
INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `icon`, `is_active`, `is_featured`, `sort_order`) VALUES
-- Main Categories
(1,  NULL, 'Office Furniture',     'office-furniture',     'fa-briefcase',    1, 1, 1),
(2,  NULL, 'Bedroom',              'bedroom',               'fa-bed',          1, 1, 2),
(3,  NULL, 'Living Room',          'living-room',           'fa-couch',        1, 1, 3),
(4,  NULL, 'Kitchen',              'kitchen',               'fa-kitchen-set',  1, 1, 4),
(5,  NULL, 'Doors',                'doors',                 'fa-door-open',    1, 1, 5),
(6,  NULL, 'Wood Materials',       'wood-materials',        'fa-tree',         1, 1, 6),
(7,  NULL, 'Custom Designs',       'custom-designs',        'fa-pencil-ruler', 1, 0, 7),
(8,  NULL, 'Wood Accessories',     'wood-accessories',      'fa-screwdriver',  1, 0, 8),
-- Office Sub-Categories
(9,  1, 'Office Desks',        'office-desks',         'fa-desktop',      1, 0, 1),
(10, 1, 'Office Chairs',       'office-chairs',        'fa-chair',        1, 0, 2),
(11, 1, 'Filing Cabinets',     'filing-cabinets',      'fa-file-cabinet', 1, 0, 3),
(12, 1, 'Bookshelves',         'bookshelves',          'fa-book',         1, 0, 4),
-- Bedroom Sub-Categories
(13, 2, 'Bedroom Sets',        'bedroom-sets',         'fa-bed',          1, 0, 1),
(14, 2, 'Wardrobes',           'wardrobes',            'fa-shirt',        1, 0, 2),
(15, 2, 'Beds',                'beds',                 'fa-bed',          1, 0, 3),
(16, 2, 'Nightstands',         'nightstands',          'fa-lamp',         1, 0, 4),
-- Living Room Sub-Categories
(17, 3, 'Sofas & Sectionals',  'sofas-sectionals',     'fa-couch',        1, 0, 1),
(18, 3, 'Coffee Tables',       'coffee-tables',        'fa-table',        1, 0, 2),
(19, 3, 'TV Units',            'tv-units',             'fa-tv',           1, 0, 3),
-- Kitchen Sub-Categories
(20, 4, 'Kitchen Cabinets',    'kitchen-cabinets',     'fa-box',          1, 0, 1),
(21, 4, 'Kitchen Islands',     'kitchen-islands',      'fa-border-all',   1, 0, 2),
-- Materials Sub-Categories
(22, 6, 'MDF Boards',          'mdf-boards',            'fa-layer-group',  1, 0, 1),
(23, 6, 'Plywood',             'plywood',               'fa-layer-group',  1, 0, 2),
(24, 6, 'Solid Wood',          'solid-wood',            'fa-tree',         1, 0, 3);

-- ============================================================
-- Brands
-- ============================================================
INSERT INTO `brands` (`name`, `slug`, `is_active`, `sort_order`) VALUES
('Nova Craft',    'nova-craft',    1, 1),
('WoodMaster',    'woodmaster',    1, 2),
('TimberElite',   'timber-elite',  1, 3),
('GrainWorks',    'grain-works',   1, 4),
('PineCraft',     'pine-craft',    1, 5),
('OakStyle',      'oak-style',     1, 6);

-- ============================================================
-- Suppliers
-- ============================================================
INSERT INTO `suppliers` (`name`, `company`, `email`, `phone`, `country`, `is_active`) VALUES
('Hassan Timber Co.',  'Hassan Timber',       'supply@hassantimber.com',   '+201000000010', 'Egypt', 1),
('Delta Wood Supply',  'Delta Wood',          'info@deltawood.com',        '+201000000011', 'Egypt', 1),
('Euro Timber Import', 'Euro Timber GmbH',    'orders@eurotimber.de',      '+4930000000',   'Germany', 1);

-- ============================================================
-- Settings
-- ============================================================
INSERT INTO `settings` (`group`, `key`, `value`, `type`, `label`) VALUES
-- General
('general', 'site_name',         'Nova Wood',                                         'text',  'Site Name'),
('general', 'site_tagline',      'Crafting Excellence in Every Grain',                'text',  'Tagline'),
('general', 'site_email',        'info@novawood.com',                                 'email', 'Contact Email'),
('general', 'site_phone',        '+20 100 000 0000',                                  'text',  'Phone'),
('general', 'site_address',      'Cairo, Egypt',                                      'text',  'Address'),
('general', 'site_whatsapp',     '+201000000000',                                     'text',  'WhatsApp'),
('general', 'site_logo',         '/public/images/logo/logo.png',                      'text',  'Logo'),
('general', 'site_favicon',      '/public/images/logo/favicon.ico',                   'text',  'Favicon'),
('general', 'google_maps_url',   '',                                                  'text',  'Google Maps URL'),
('general', 'maintenance_mode',  '0',                                                 'boolean','Maintenance Mode'),
-- SEO
('seo', 'meta_title',       'Nova Wood - Premium Wooden Furniture',  'text', 'Default Meta Title'),
('seo', 'meta_description', 'Nova Wood offers premium handcrafted wooden furniture, MDF, plywood and custom wood designs in Egypt.', 'textarea', 'Default Meta Description'),
('seo', 'meta_keywords',    'wood furniture, office furniture, bedroom, kitchen, MDF, plywood, Egypt', 'text', 'Meta Keywords'),
('seo', 'google_analytics', '',  'text', 'Google Analytics ID'),
-- Social
('social', 'facebook',   'https://facebook.com/novawood',   'text', 'Facebook'),
('social', 'instagram',  'https://instagram.com/novawood',  'text', 'Instagram'),
('social', 'twitter',    '',                                'text', 'Twitter'),
('social', 'youtube',    '',                                'text', 'YouTube'),
-- Shipping
('shipping', 'free_shipping_threshold', '500',  'number', 'Free Shipping Above (EGP)'),
('shipping', 'default_shipping_cost',  '50',   'number', 'Default Shipping Cost (EGP)'),
('shipping', 'estimated_days',         '3-7',  'text',   'Estimated Delivery Days'),
-- Currency
('currency', 'currency_code',   'EGP',  'text', 'Currency Code'),
('currency', 'currency_symbol', 'EGP ', 'text', 'Currency Symbol'),
('currency', 'currency_position', 'before', 'text', 'Symbol Position');

-- ============================================================
-- Sample Sliders
-- ============================================================
INSERT INTO `sliders` (`title`, `subtitle`, `description`, `image`, `button_text`, `button_url`, `is_active`, `sort_order`) VALUES
('Crafting Excellence\nin Every Grain',     'Premium Wooden Furniture',       'Discover our handcrafted collections made from the finest wood materials', '/public/images/sliders/slider1.jpg', 'Shop Now',     '/products',                 1, 1),
('Custom Kitchen\nDesigns',                  'Made to Measure',                'Transform your kitchen with our bespoke cabinetry and precision-crafted solutions','/public/images/sliders/slider2.jpg','Explore Kitchens','/category/kitchen',       1, 2),
('Office Furniture\nFor Modern Workspaces',  'Where Comfort Meets Productivity','Elevate your workspace with ergonomic and elegant office furniture',            '/public/images/sliders/slider3.jpg','View Collection','/category/office-furniture',1, 3);

-- ============================================================
-- Sample Banners
-- ============================================================
INSERT INTO `banners` (`title`, `image`, `url`, `position`, `is_active`, `sort_order`) VALUES
('Special Offer - Up to 30% Off',  '/public/images/banners/banner1.jpg', '/products?sale=1',     'homepage_promo', 1, 1),
('New Arrivals - Bedroom Sets',    '/public/images/banners/banner2.jpg', '/category/bedroom',    'homepage_promo', 1, 2),
('Custom Wood Designs',            '/public/images/banners/banner3.jpg', '/category/custom-designs','homepage_promo',1, 3);

-- ============================================================
-- Sample Coupons
-- ============================================================
INSERT INTO `coupons` (`code`, `type`, `value`, `min_order_value`, `usage_limit`, `is_active`) VALUES
('WELCOME10',  'percentage',    10,  100,  NULL,  1),
('NOVA20',     'percentage',    20,  500,  500,   1),
('FLAT100',    'fixed',         100, 300,  200,   1),
('FREESHIP',   'free_shipping', 0,  200,  NULL,  1);
