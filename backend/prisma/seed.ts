import { PrismaClient, Gender, AddressType, TransactionType, CouponType, OrderStatus, PaymentStatus, PaymentMethod, PaymentGatewayStatus, MessageStatus } from '@prisma/client';
import * as bcrypt from 'bcrypt';

const prisma = new PrismaClient();

async function main() {
  console.log('Starting seeding database...');

  // 1. Roles
  const superAdminRole = await prisma.role.upsert({
    where: { id: 1 },
    update: {},
    create: { id: 1, name: 'Super Admin', slug: 'super-admin', description: 'Full system access' }
  });

  const adminRole = await prisma.role.upsert({
    where: { id: 2 },
    update: {},
    create: { id: 2, name: 'Admin', slug: 'admin', description: 'Administrative access' }
  });

  const customerRole = await prisma.role.upsert({
    where: { id: 3 },
    update: {},
    create: { id: 3, name: 'Customer', slug: 'customer', description: 'Regular customer' }
  });

  console.log('Roles seeded.');

  // 2. Permissions
  const permissionsData = [
    { name: 'View Products', slug: 'products.view', group: 'products' },
    { name: 'Create Products', slug: 'products.create', group: 'products' },
    { name: 'Edit Products', slug: 'products.edit', group: 'products' },
    { name: 'Delete Products', slug: 'products.delete', group: 'products' },
    { name: 'View Orders', slug: 'orders.view', group: 'orders' },
    { name: 'Edit Orders', slug: 'orders.edit', group: 'orders' },
    { name: 'Delete Orders', slug: 'orders.delete', group: 'orders' },
    { name: 'View Customers', slug: 'customers.view', group: 'customers' },
    { name: 'Edit Customers', slug: 'customers.edit', group: 'customers' },
    { name: 'Delete Customers', slug: 'customers.delete', group: 'customers' },
    { name: 'Manage Settings', slug: 'settings.manage', group: 'settings' },
    { name: 'View Reports', slug: 'reports.view', group: 'reports' }
  ];

  const permissions: any[] = [];
  for (const perm of permissionsData) {
    const p = await prisma.permission.upsert({
      where: { slug: perm.slug },
      update: {},
      create: perm
    });
    permissions.push(p);
  }
  console.log('Permissions seeded.');

  // 3. Role Permissions
  // Super admin gets all permissions
  for (const perm of permissions) {
    await prisma.rolePermission.upsert({
      where: {
        roleId_permissionId: { roleId: superAdminRole.id, permissionId: perm.id }
      },
      update: {},
      create: { roleId: superAdminRole.id, permissionId: perm.id }
    });
  }

  // Admin gets all except delete customers
  for (const perm of permissions) {
    if (perm.slug !== 'customers.delete') {
      await prisma.rolePermission.upsert({
        where: {
          roleId_permissionId: { roleId: adminRole.id, permissionId: perm.id }
        },
        update: {},
        create: { roleId: adminRole.id, permissionId: perm.id }
      });
    }
  }
  console.log('Role permissions seeded.');

  // 4. Default Users (password: Admin@123)
  const passwordHash = bcrypt.hashSync('Admin@123', 12);

  const adminUser = await prisma.user.upsert({
    where: { email: 'admin@novawood.com' },
    update: {},
    create: {
      roleId: superAdminRole.id,
      firstName: 'Nova',
      lastName: 'Admin',
      email: 'admin@novawood.com',
      phone: '+201000000001',
      password: passwordHash,
      isActive: 1,
      isVerified: 1,
      emailVerifiedAt: new Date()
    }
  });

  const managerUser = await prisma.user.upsert({
    where: { email: 'manager@novawood.com' },
    update: {},
    create: {
      roleId: adminRole.id,
      firstName: 'Store',
      lastName: 'Manager',
      email: 'manager@novawood.com',
      phone: '+201000000002',
      password: passwordHash,
      isActive: 1,
      isVerified: 1,
      emailVerifiedAt: new Date()
    }
  });

  const customerUser = await prisma.user.upsert({
    where: { email: 'customer@example.com' },
    update: {},
    create: {
      roleId: customerRole.id,
      firstName: 'Ahmed',
      lastName: 'Mohamed',
      email: 'customer@example.com',
      phone: '+201000000003',
      password: passwordHash,
      isActive: 1,
      isVerified: 1,
      emailVerifiedAt: new Date()
    }
  });

  console.log('Default users seeded.');

  // 5. Categories
  const mainCategories = [
    { id: 1, name: 'Office Furniture', slug: 'office-furniture', icon: 'fa-briefcase', isActive: 1, isFeatured: 1, sortOrder: 1 },
    { id: 2, name: 'Bedroom', slug: 'bedroom', icon: 'fa-bed', isActive: 1, isFeatured: 1, sortOrder: 2 },
    { id: 3, name: 'Living Room', slug: 'living-room', icon: 'fa-couch', isActive: 1, isFeatured: 1, sortOrder: 3 },
    { id: 4, name: 'Kitchen', slug: 'kitchen', icon: 'fa-kitchen-set', isActive: 1, isFeatured: 1, sortOrder: 4 },
    { id: 5, name: 'Doors', slug: 'doors', icon: 'fa-door-open', isActive: 1, isFeatured: 1, sortOrder: 5 },
    { id: 6, name: 'Wood Materials', slug: 'wood-materials', icon: 'fa-tree', isActive: 1, isFeatured: 1, sortOrder: 6 },
    { id: 7, name: 'Custom Designs', slug: 'custom-designs', icon: 'fa-pencil-ruler', isActive: 1, isFeatured: 0, sortOrder: 7 },
    { id: 8, name: 'Wood Accessories', slug: 'wood-accessories', icon: 'fa-screwdriver', isActive: 1, isFeatured: 0, sortOrder: 8 }
  ];

  for (const cat of mainCategories) {
    await prisma.category.upsert({
      where: { id: cat.id },
      update: {},
      create: cat
    });
  }

  const subCategories = [
    // Office sub
    { id: 9, parentId: 1, name: 'Office Desks', slug: 'office-desks', icon: 'fa-desktop', isActive: 1, isFeatured: 0, sortOrder: 1 },
    { id: 10, parentId: 1, name: 'Office Chairs', slug: 'office-chairs', icon: 'fa-chair', isActive: 1, isFeatured: 0, sortOrder: 2 },
    { id: 11, parentId: 1, name: 'Filing Cabinets', slug: 'filing-cabinets', icon: 'fa-file-cabinet', isActive: 1, isFeatured: 0, sortOrder: 3 },
    { id: 12, parentId: 1, name: 'Bookshelves', slug: 'bookshelves', icon: 'fa-book', isActive: 1, isFeatured: 0, sortOrder: 4 },
    // Bedroom sub
    { id: 13, parentId: 2, name: 'Bedroom Sets', slug: 'bedroom-sets', icon: 'fa-bed', isActive: 1, isFeatured: 0, sortOrder: 1 },
    { id: 14, parentId: 2, name: 'Wardrobes', slug: 'wardrobes', icon: 'fa-shirt', isActive: 1, isFeatured: 0, sortOrder: 2 },
    { id: 15, parentId: 2, name: 'Beds', slug: 'beds', icon: 'fa-bed', isActive: 1, isFeatured: 0, sortOrder: 3 },
    { id: 16, parentId: 2, name: 'Nightstands', slug: 'nightstands', icon: 'fa-lamp', isActive: 1, isFeatured: 0, sortOrder: 4 },
    // Living Room sub
    { id: 17, parentId: 3, name: 'Sofas & Sectionals', slug: 'sofas-sectionals', icon: 'fa-couch', isActive: 1, isFeatured: 0, sortOrder: 1 },
    { id: 18, parentId: 3, name: 'Coffee Tables', slug: 'coffee-tables', icon: 'fa-table', isActive: 1, isFeatured: 0, sortOrder: 2 },
    { id: 19, parentId: 3, name: 'TV Units', slug: 'tv-units', icon: 'fa-tv', isActive: 1, isFeatured: 0, sortOrder: 3 },
    // Kitchen sub
    { id: 20, parentId: 4, name: 'Kitchen Cabinets', slug: 'kitchen-cabinets', icon: 'fa-box', isActive: 1, isFeatured: 0, sortOrder: 1 },
    { id: 21, parentId: 4, name: 'Kitchen Islands', slug: 'kitchen-islands', icon: 'fa-border-all', isActive: 1, isFeatured: 0, sortOrder: 2 },
    // Wood Materials sub
    { id: 22, parentId: 6, name: 'MDF Boards', slug: 'mdf-boards', icon: 'fa-layer-group', isActive: 1, isFeatured: 0, sortOrder: 1 },
    { id: 23, parentId: 6, name: 'Plywood', slug: 'plywood', icon: 'fa-layer-group', isActive: 1, isFeatured: 0, sortOrder: 2 },
    { id: 24, parentId: 6, name: 'Solid Wood', slug: 'solid-wood', icon: 'fa-tree', isActive: 1, isFeatured: 0, sortOrder: 3 }
  ];

  for (const sub of subCategories) {
    await prisma.category.upsert({
      where: { id: sub.id },
      update: {},
      create: sub
    });
  }

  // Update category images to realistic Unsplash pictures
  const categoryImages = [
    { slug: 'office-furniture', img: 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1200&auto=format&fit=crop' },
    { slug: 'bedroom', img: 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=1200&auto=format&fit=crop' },
    { slug: 'living-room', img: 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=1200&auto=format&fit=crop' },
    { slug: 'kitchen', img: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=1200&auto=format&fit=crop' },
    { slug: 'doors', img: 'https://images.unsplash.com/photo-1513694203232-719a280e022f?q=80&w=1200&auto=format&fit=crop' },
    { slug: 'wood-materials', img: 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=1200&auto=format&fit=crop' }
  ];

  for (const catImg of categoryImages) {
    await prisma.category.update({
      where: { slug: catImg.slug },
      data: { image: catImg.img }
    });
  }

  console.log('Categories seeded.');

  // 6. Brands
  const brands = [
    { name: 'Nova Craft', slug: 'nova-craft', isActive: 1, sortOrder: 1 },
    { name: 'WoodMaster', slug: 'woodmaster', isActive: 1, sortOrder: 2 },
    { name: 'TimberElite', slug: 'timber-elite', isActive: 1, sortOrder: 3 },
    { name: 'GrainWorks', slug: 'grain-works', isActive: 1, sortOrder: 4 },
    { name: 'PineCraft', slug: 'pine-craft', isActive: 1, sortOrder: 5 },
    { name: 'OakStyle', slug: 'oak-style', isActive: 1, sortOrder: 6 }
  ];

  for (const b of brands) {
    await prisma.brand.upsert({
      where: { name: b.name },
      update: {},
      create: b
    });
  }
  console.log('Brands seeded.');

  // 7. Suppliers
  const suppliers = [
    { name: 'Hassan Timber Co.', company: 'Hassan Timber', email: 'supply@hassantimber.com', phone: '+201000000010', country: 'Egypt', isActive: 1 },
    { name: 'Delta Wood Supply', company: 'Delta Wood', email: 'info@deltawood.com', phone: '+201000000011', country: 'Egypt', isActive: 1 },
    { name: 'Euro Timber Import', company: 'Euro Timber GmbH', email: 'orders@eurotimber.de', phone: '+4930000000', country: 'Germany', isActive: 1 }
  ];

  for (const s of suppliers) {
    await prisma.supplier.create({
      data: s
    });
  }
  console.log('Suppliers seeded.');

  // 8. Settings
  const settings = [
    { group: 'general', key: 'site_name', value: 'Nova Wood', type: 'text', label: 'Site Name' },
    { group: 'general', key: 'site_tagline', value: 'Crafting Excellence in Every Grain', type: 'text', label: 'Tagline' },
    { group: 'general', key: 'site_email', value: 'info@novawood.com', type: 'email', label: 'Contact Email' },
    { group: 'general', key: 'site_phone', value: '+20 100 000 0000', type: 'text', label: 'Phone' },
    { group: 'general', key: 'site_address', value: 'Cairo, Egypt', type: 'text', label: 'Address' },
    { group: 'general', key: 'site_whatsapp', value: '+201000000000', type: 'text', label: 'WhatsApp' },
    { group: 'general', key: 'site_logo', value: '/images/logo/logo.png', type: 'text', label: 'Logo' },
    { group: 'general', key: 'site_favicon', value: '/images/logo/favicon.ico', type: 'text', label: 'Favicon' },
    { group: 'general', key: 'google_maps_url', value: '', type: 'text', label: 'Google Maps URL' },
    { group: 'general', key: 'maintenance_mode', value: '0', type: 'boolean', label: 'Maintenance Mode' },
    { group: 'seo', key: 'meta_title', value: 'Nova Wood - Premium Wooden Furniture', type: 'text', label: 'Default Meta Title' },
    { group: 'seo', key: 'meta_description', value: 'Nova Wood offers premium handcrafted wooden furniture, MDF, plywood and custom wood designs in Egypt.', type: 'textarea', label: 'Default Meta Description' },
    { group: 'seo', key: 'meta_keywords', value: 'wood furniture, office furniture, bedroom, kitchen, MDF, plywood, Egypt', type: 'text', label: 'Meta Keywords' },
    { group: 'seo', key: 'google_analytics', value: '', type: 'text', label: 'Google Analytics ID' },
    { group: 'social', key: 'facebook', value: 'https://facebook.com/novawood', type: 'text', label: 'Facebook' },
    { group: 'social', key: 'instagram', value: 'https://instagram.com/novawood', type: 'text', label: 'Instagram' },
    { group: 'social', key: 'twitter', value: '', type: 'text', label: 'Twitter' },
    { group: 'social', key: 'youtube', value: '', type: 'text', label: 'YouTube' },
    { group: 'shipping', key: 'free_shipping_threshold', value: '500', type: 'number', label: 'Free Shipping Above (EGP)' },
    { group: 'shipping', key: 'default_shipping_cost', value: '50', type: 'number', label: 'Default Shipping Cost (EGP)' },
    { group: 'shipping', key: 'estimated_days', value: '3-7', type: 'text', label: 'Estimated Delivery Days' },
    { group: 'currency', key: 'currency_code', value: 'EGP', type: 'text', label: 'Currency Code' },
    { group: 'currency', key: 'currency_symbol', value: 'EGP ', type: 'text', label: 'Currency Symbol' },
    { group: 'currency', key: 'currency_position', value: 'before', type: 'text', label: 'Symbol Position' }
  ];

  for (const set of settings) {
    await prisma.setting.upsert({
      where: { uq_settings_key: { group: set.group, key: set.key } },
      update: {},
      create: set
    });
  }
  console.log('Settings seeded.');

  // 9. Sliders
  const sliders = [
    { title: 'Crafting Excellence\nin Every Grain', subtitle: 'Premium Wooden Furniture', description: 'Discover our handcrafted collections made from the finest wood materials', image: 'https://images.unsplash.com/photo-1538688525198-9b88f6f53126?q=80&w=1200&auto=format&fit=crop', buttonText: 'Shop Now', buttonUrl: '/products', isActive: 1, sortOrder: 1 },
    { title: 'Custom Kitchen\nDesigns', subtitle: 'Made to Measure', description: 'Transform your kitchen with our bespoke cabinetry and precision-crafted solutions', image: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=1200&auto=format&fit=crop', buttonText: 'Explore Kitchens', buttonUrl: '/category/kitchen', isActive: 1, sortOrder: 2 },
    { title: 'Office Furniture\nFor Modern Workspaces', subtitle: 'Where Comfort Meets Productivity', description: 'Elevate your workspace with ergonomic and elegant office furniture', image: 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?q=80&w=1200&auto=format&fit=crop', buttonText: 'View Collection', buttonUrl: '/category/office-furniture', isActive: 1, sortOrder: 3 }
  ];

  for (const sl of sliders) {
    await prisma.slider.create({
      data: sl
    });
  }
  console.log('Sliders seeded.');

  // 10. Banners
  const banners = [
    { title: 'Special Offer - Up to 30% Off', image: 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=600&auto=format&fit=crop', url: '/products?sale=1', position: 'homepage_promo', isActive: 1, sortOrder: 1 },
    { title: 'New Arrivals - Bedroom Sets', image: 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?q=80&w=600&auto=format&fit=crop', url: '/category/bedroom', position: 'homepage_promo', isActive: 1, sortOrder: 2 },
    { title: 'Custom Wood Designs', image: 'https://images.unsplash.com/photo-1459865264687-595d652de67e?q=80&w=600&auto=format&fit=crop', url: '/category/custom-designs', position: 'homepage_promo', isActive: 1, sortOrder: 3 }
  ];

  for (const ban of banners) {
    await prisma.banner.create({
      data: ban
    });
  }
  console.log('Banners seeded.');

  // 11. Coupons
  const coupons = [
    { code: 'WELCOME10', type: CouponType.percentage, value: 10, minOrderValue: 100, usageLimit: null, isActive: 1 },
    { code: 'NOVA20', type: CouponType.percentage, value: 20, minOrderValue: 500, usageLimit: 500, isActive: 1 },
    { code: 'FLAT100', type: CouponType.fixed, value: 100, minOrderValue: 300, usageLimit: 200, isActive: 1 },
    { code: 'FREESHIP', type: CouponType.free_shipping, value: 0, minOrderValue: 200, usageLimit: null, isActive: 1 }
  ];

  for (const coup of coupons) {
    await prisma.coupon.upsert({
      where: { code: coup.code },
      update: {},
      create: coup
    });
  }
  console.log('Coupons seeded.');

  // 12. Products & Inventory
  const products = [
    {
      name: 'Ergonomic Mesh Office Chair',
      slug: 'ergonomic-mesh-office-chair',
      sku: 'OF-CH-001',
      categoryId: 10, // Office Chairs
      brandId: 1, // Nova Craft
      supplierId: 1, // Hassan Timber Co
      shortDescription: 'High-back ergonomic mesh office chair with lumber support, adjustable armrests and seat height.',
      description: 'Experience comfort during long working hours with our Ergonomic Mesh Office Chair. Designed with premium breathable mesh backing, adjustable lumbar support, 3D armrests, and dynamic tilt functionality. Perfectly fits any professional or home workspace.',
      price: 2450.00,
      salePrice: 1999.00,
      material: 'Nylon Mesh & Steel Frame',
      woodType: null,
      color: 'Black',
      dimensions: '65cm W x 65cm D x 115-125cm H',
      weight: 15.50,
      taxRate: 14.00,
      thumbnail: 'https://images.unsplash.com/photo-1580481072645-022f9a6dbf27?q=80&w=600&auto=format&fit=crop',
      isFeatured: 1,
      isNewArrival: 1,
      isBestSeller: 1,
      isActive: 1,
      specifications: {
        "Adjustable Height": "Yes (10cm dynamic range)",
        "Tilt Range": "90 to 135 degrees",
        "Base Type": "Heavy-duty 5-star chrome base with double caster wheels",
        "Warranty": "2 Years"
      }
    },
    {
      name: 'Executive Mahogany Desk',
      slug: 'executive-mahogany-desk',
      sku: 'OF-DS-002',
      categoryId: 9, // Office Desks
      brandId: 2, // WoodMaster
      supplierId: 2, // Delta Wood Supply
      shortDescription: 'Solid mahogany wood executive desk with integrated storage and wire management.',
      description: 'Portray professional excellence with our hand-polished Executive Mahogany Desk. Crafted from premium solid mahogany wood, featuring multiple felt-lined storage drawers, keyboard tray, and integrated cable routing ports. Built to last generations.',
      price: 8900.00,
      salePrice: 8200.00,
      material: 'Solid Mahogany Wood',
      woodType: 'Mahogany',
      color: 'Classic Cherry Red',
      dimensions: '180cm W x 85cm D x 76cm H',
      weight: 48.00,
      taxRate: 14.00,
      thumbnail: 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?q=80&w=600&auto=format&fit=crop',
      isFeatured: 1,
      isNewArrival: 0,
      isBestSeller: 1,
      isActive: 1,
      specifications: {
        "Wood Finish": "Polished Semi-Gloss Lacquer",
        "Number of Drawers": "5",
        "Cable Grommets": "2 Brass Grommets",
        "Warranty": "5 Years"
      }
    },
    {
      name: 'Minimalist Coffee Table',
      slug: 'minimalist-coffee-table',
      sku: 'LR-CT-003',
      categoryId: 18, // Coffee Tables
      brandId: 3, // TimberElite
      supplierId: 1, // Hassan Timber Co
      shortDescription: 'Modern coffee table with solid oak surface and matte black metal legs.',
      description: 'Rejuvenate your living space with the sleek Minimalist Coffee Table. Boasting a solid natural oak wood top and industrial steel hair-pin legs. The natural grain of the oak is preserved and highlighted, bringing organic beauty into your lounge.',
      price: 3100.00,
      salePrice: 2800.00,
      material: 'Oak Wood & Steel Legs',
      woodType: 'White Oak',
      color: 'Natural Wood & Black',
      dimensions: '110cm W x 60cm D x 42cm H',
      weight: 12.00,
      taxRate: 14.00,
      thumbnail: 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=600&auto=format&fit=crop',
      isFeatured: 1,
      isNewArrival: 1,
      isBestSeller: 0,
      isActive: 1,
      specifications: {
        "Tabletop Thickness": "3cm",
        "Leg Type": "Anti-scratch powder coated steel",
        "Max Load": "80 kg",
        "Assembly Required": "Screwing legs to top (tools included)"
      }
    },
    {
      name: 'Solid Oak Bed Frame',
      slug: 'solid-oak-bed-frame',
      sku: 'BD-BD-004',
      categoryId: 15, // Beds
      brandId: 4, // GrainWorks
      supplierId: 3, // Euro Timber Import
      shortDescription: 'King size bed frame crafted from solid European oak wood.',
      description: 'Sleep in absolute luxury with our King-size Solid Oak Bed Frame. Made from sustainable FSC-certified European white oak. Includes premium supportive wooden slats and solid legs. Sturdy construction guarantees a noiseless, peaceful night.',
      price: 12500.00,
      salePrice: null,
      material: 'Solid Oak Wood',
      woodType: 'European Oak',
      color: 'Natural Honey Oak',
      dimensions: '200cm W x 210cm D x 110cm H',
      weight: 75.00,
      taxRate: 14.00,
      thumbnail: 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=600&auto=format&fit=crop',
      isFeatured: 0,
      isNewArrival: 1,
      isBestSeller: 1,
      isActive: 1,
      specifications: {
        "Bed Size": "King (fits 180x200cm mattress)",
        "Slat Base": "Poplar Wood Flexi Slats included",
        "Headboard Height": "110cm",
        "Warranty": "10 Years"
      }
    },
    {
      name: 'Modular Kitchen Island',
      slug: 'modular-kitchen-island',
      sku: 'KT-IS-005',
      categoryId: 21, // Kitchen Islands
      brandId: 2, // WoodMaster
      supplierId: 2, // Delta Wood Supply
      shortDescription: 'Spacious kitchen island with marble top and solid ash drawers.',
      description: 'Expand your kitchen workspace with our stunning Modular Kitchen Island. Featuring a beautiful scratch-resistant white Carrara marble slab top, custom solid ash wood base cabinets with soft-close mechanisms, and double pull-out trash bins.',
      price: 19500.00,
      salePrice: 17500.00,
      material: 'Ash Wood & Marble',
      woodType: 'Ash Wood',
      color: 'Off-White & White Marble',
      dimensions: '150cm W x 90cm D x 90cm H',
      weight: 120.00,
      taxRate: 14.00,
      thumbnail: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=600&auto=format&fit=crop',
      isFeatured: 1,
      isNewArrival: 0,
      isBestSeller: 0,
      isActive: 1,
      specifications: {
        "Top Material": "20mm Carrara Quartz Marble",
        "Drawer Slides": "Blum Soft-Close runners",
        "Power outlets": "Optional built-in pop-up USB outlet",
        "Warranty": "5 Years"
      }
    }
  ];

  for (const prod of products) {
    const createdProduct = await prisma.product.upsert({
      where: { sku: prod.sku },
      update: {},
      create: {
        name: prod.name,
        slug: prod.slug,
        sku: prod.sku,
        categoryId: prod.categoryId,
        brandId: prod.brandId,
        supplierId: prod.supplierId,
        shortDescription: prod.shortDescription,
        description: prod.description,
        price: prod.price,
        salePrice: prod.salePrice,
        material: prod.material,
        woodType: prod.woodType,
        color: prod.color,
        dimensions: prod.dimensions,
        weight: prod.weight,
        taxRate: prod.taxRate,
        thumbnail: prod.thumbnail,
        isFeatured: prod.isFeatured,
        isNewArrival: prod.isNewArrival,
        isBestSeller: prod.isBestSeller,
        isActive: prod.isActive,
        specifications: prod.specifications
      }
    });

    // Create corresponding Inventory
    await prisma.inventory.upsert({
      where: { productId: createdProduct.id },
      update: {},
      create: {
        productId: createdProduct.id,
        quantity: 25,
        reserved: 0,
        lowStockAlert: 3,
        manageStock: 1,
        allowBackorder: 0
      }
    });

    // Seed product images
    await prisma.productImage.create({
      data: {
        productId: createdProduct.id,
        image: prod.thumbnail,
        alt: prod.name,
        sortOrder: 0,
        isPrimary: 1
      }
    });
  }

  console.log('Products and inventory seeded.');
  console.log('Database seeding successfully finished!');
}

main()
  .catch((e) => {
    console.error(e);
    process.exit(1);
  })
  .finally(async () => {
    await prisma.$disconnect();
  });
