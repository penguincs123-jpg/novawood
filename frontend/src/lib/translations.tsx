'use client';

import React, { createContext, useContext, useState, useEffect } from 'react';

const en = {
  "nav": {
    "home": "Home",
    "office_furniture": "Office Furniture",
    "products": "Products",
    "categories": "Categories",
    "projects": "Projects",
    "about": "About",
    "contact": "Contact",
    "shop_now": "Shop Now",
    "search_placeholder": "Search furniture...",
    "wishlist": "Wishlist",
    "cart": "Cart",
    "login": "Login",
    "register": "Register",
    "logout": "Logout",
    "dashboard": "Dashboard",
    "my_orders": "My Orders",
    "profile": "Profile",
    "admin_panel": "Admin Panel",
    "signed_in_as": "Signed in as",
    "menu": "MENU"
  },
  "categories": {
    "office": "OFFICE",
    "home": "HOME",
    "office_furniture": "Office Furniture",
    "executive_desks": "Executive Desks",
    "office_chairs": "Office Chairs",
    "tv_units": "TV Units",
    "wardrobes_bedrooms": "Wardrobes & Bedrooms",
    "dining_kitchen": "Dining & Kitchen",
    "storage": "Storage",
    "accessories": "Accessories"
  },
  "product": {
    "add_to_cart": "Add to Cart",
    "add_to_wishlist": "Add to Wishlist",
    "remove_from_wishlist": "Remove from Wishlist",
    "view_details": "View Details",
    "out_of_stock": "Out of Stock",
    "in_stock": "In Stock",
    "sale": "Sale",
    "new": "New",
    "price": "Price",
    "quantity": "Quantity",
    "reviews": "Reviews",
    "no_reviews": "No reviews yet",
    "share": "Share",
    "description": "Description",
    "specifications": "Specifications",
    "related_products": "Related Products",
    "wood_type": "Wood Type",
    "sku": "SKU",
    "category": "Category",
    "no_products": "No products in this category",
    "browse_all": "Browse All Products",
    "added_to_cart": "Added to cart",
    "added_to_wishlist": "Added to wishlist",
    "removed_from_wishlist": "Removed from wishlist"
  },
  "cart": {
    "title": "Shopping Cart",
    "empty": "Your cart is empty",
    "empty_desc": "You haven't added any products yet. Start shopping now!",
    "continue_shopping": "Continue Shopping",
    "product": "Product",
    "price": "Price",
    "quantity": "Quantity",
    "subtotal": "Subtotal",
    "total": "Total",
    "shipping": "Shipping",
    "discount": "Discount",
    "grand_total": "Grand Total",
    "checkout": "Checkout",
    "remove": "Remove",
    "clear_cart": "Clear Cart",
    "coupon_code": "Coupon Code",
    "apply_coupon": "Apply",
    "update_cart": "Update Cart",
    "free_shipping": "Free Shipping",
    "items": "items"
  },
  "checkout": {
    "title": "Checkout",
    "shipping_info": "Shipping Information",
    "payment_method": "Payment Method",
    "order_summary": "Order Summary",
    "full_name": "Full Name",
    "email": "Email Address",
    "phone": "Phone Number",
    "address": "Address",
    "address_line2": "Address Line 2 (Optional)",
    "city": "City",
    "state": "State / Governorate",
    "country": "Country",
    "notes": "Notes (Optional)",
    "cash_on_delivery": "Cash on Delivery",
    "vodafone_cash": "Vodafone Cash",
    "instapay": "InstaPay",
    "visa_card": "Visa / Credit Card",
    "place_order": "Place Order",
    "upload_receipt": "Upload Transfer Screenshot",
    "processing": "Processing...",
    "required_fields": "Please fill in all required fields",
    "order_placed": "Order placed successfully!",
    "back_to_cart": "Back to Cart"
  },
  "orders": {
    "title": "My Orders",
    "order_id": "Order #",
    "date": "Date",
    "status": "Status",
    "total": "Total",
    "payment": "Payment",
    "action": "Action",
    "view_details": "View Details",
    "no_orders": "No orders yet",
    "no_orders_desc": "You haven't placed any orders yet. Start shopping!",
    "start_shopping": "Start Shopping",
    "order_details": "Order Details",
    "items": "Items",
    "shipping_address": "Shipping Address",
    "status_history": "Status History",
    "invoice": "Invoice",
    "pending": "Pending",
    "processing": "Processing",
    "confirmed": "Confirmed",
    "shipped": "Shipped",
    "delivered": "Delivered",
    "cancelled": "Cancelled",
    "refunded": "Refunded",
    "items_count": "Items",
    "order_placed_on": "Ordered on",
    "back_to_orders": "Back to Orders"
  },
  "account": {
    "dashboard": "Dashboard",
    "my_orders": "My Orders",
    "profile": "Profile",
    "password": "Password",
    "addresses": "Addresses",
    "notifications": "Notifications",
    "save_changes": "Save Changes",
    "current_password": "Current Password",
    "new_password": "New Password",
    "confirm_password": "Confirm Password"
  },
  "auth": {
    "login": "Login",
    "register": "Register",
    "email": "Email Address",
    "password": "Password",
    "forgot_password": "Forgot password?",
    "no_account": "Don't have an account?",
    "have_account": "Already have an account?"
  },
  "footer": {
    "tagline": "Premium Egyptian furniture crafted with natural wood, modern manufacturing, and timeless design. Built to last for years.",
    "quick_links": "Quick Links",
    "shop_all": "Shop All",
    "about_us": "About Us",
    "projects": "Projects",
    "contact": "Contact",
    "terms": "Terms",
    "categories": "Categories",
    "office_desks": "Office Desks",
    "tv_units": "TV Units",
    "wardrobes": "Wardrobes",
    "dining": "Dining",
    "custom_furniture": "Custom Furniture",
    "support": "Support",
    "returns_refunds": "Returns & Refunds",
    "privacy_policy": "Privacy Policy",
    "help_center": "Help Center",
    "rights": "All Rights Reserved",
    "craftsmanship": "Egyptian Craftsmanship"
  },
  "home": {
    "hero_title": "Transform Your Space",
    "hero_subtitle": "Premium Egyptian furniture handcrafted from the finest natural wood",
    "hero_cta": "Discover Collection",
    "hero_cta2": "View Projects",
    "featured_products": "Featured Products",
    "featured_subtitle": "Discover our finest collection of premium wooden furniture",
    "new_arrivals": "New Arrivals",
    "office_showcase": "Premium Office Furniture",
    "office_desc": "We design and craft complete office environments with the highest quality",
    "shop_now": "Shop Now",
    "explore_all": "Explore All",
    "our_projects": "Our Projects",
    "newsletter_title": "Subscribe to Our Newsletter",
    "newsletter_desc": "Get the latest offers and new designs directly in your inbox",
    "newsletter_placeholder": "Your email address",
    "subscribe": "Subscribe",
    "why_nova": "Why Nova Wood?",
    "feature_quality": "Premium Quality",
    "feature_quality_desc": "We use the finest sustainable wood materials",
    "feature_custom": "Custom Design",
    "feature_custom_desc": "We craft your furniture to your measurements and vision",
    "feature_delivery": "Fast Delivery",
    "feature_delivery_desc": "We deliver your furniture carefully to anywhere in Egypt"
  },
  "messages": {
    "success": "Operation completed successfully",
    "error": "Something went wrong. Please try again",
    "added_to_cart": "Added to shopping cart",
    "cart_updated": "Cart updated successfully",
    "item_removed": "Item removed from cart",
    "cart_cleared": "Cart cleared successfully",
    "coupon_applied": "Coupon applied successfully",
    "invalid_coupon": "Invalid or expired coupon code",
    "order_placed": "Your order has been placed successfully!",
    "login_required": "Please log in first",
    "empty_cart": "Your cart is empty",
    "out_of_stock": "This product is out of stock",
    "loading": "Loading..."
  }
};

const ar = {
  "nav": {
    "home": "الرئيسية",
    "office_furniture": "أثاث المكاتب",
    "products": "المنتجات",
    "categories": "التصنيفات",
    "projects": "مشاريعنا",
    "about": "من نحن",
    "contact": "تواصل معنا",
    "shop_now": "تسوق الآن",
    "search_placeholder": "ابحث عن أثاث...",
    "wishlist": "قائمة الأمنيات",
    "cart": "العربة",
    "login": "تسجيل الدخول",
    "register": "إنشاء حساب",
    "logout": "تسجيل الخروج",
    "dashboard": "لوحة التحكم",
    "my_orders": "طلباتي",
    "profile": "الملف الشخصي",
    "admin_panel": "لوحة الإدارة",
    "signed_in_as": "مسجل الدخول بـ",
    "menu": "القائمة"
  },
  "categories": {
    "office": "مكاتب",
    "home": "منزلي",
    "office_furniture": "أثاث مكتبي",
    "executive_desks": "مكاتب تنفيذية",
    "office_chairs": "كراسي مكتبية",
    "tv_units": "وحدات تلفزيون",
    "wardrobes_bedrooms": "خزائن وغرف نوم",
    "dining_kitchen": "طعام ومطبخ",
    "storage": "تخزين",
    "accessories": "إكسسوارات"
  },
  "product": {
    "add_to_cart": "أضف للعربة",
    "add_to_wishlist": "أضف للمفضلة",
    "remove_from_wishlist": "إزالة من المفضلة",
    "view_details": "عرض التفاصيل",
    "out_of_stock": "نفد من المخزون",
    "in_stock": "متوفر",
    "sale": "تخفيض",
    "new": "جديد",
    "price": "السعر",
    "quantity": "الكمية",
    "reviews": "تقييمات",
    "no_reviews": "لا توجد تقييمات بعد",
    "share": "مشاركة",
    "description": "الوصف",
    "specifications": "المواصفات",
    "related_products": "منتجات ذات صلة",
    "wood_type": "نوع الخشب",
    "sku": "رمز المنتج",
    "category": "التصنيف",
    "no_products": "لا توجد منتجات في هذا التصنيف",
    "browse_all": "تصفح جميع المنتجات",
    "added_to_cart": "تمت الإضافة إلى العربة",
    "added_to_wishlist": "تمت الإضافة إلى المفضلة",
    "removed_from_wishlist": "تمت الإزالة من المفضلة"
  },
  "cart": {
    "title": "عربة التسوق",
    "empty": "عربتك فارغة",
    "empty_desc": "لم تقم بإضافة أي منتجات بعد. ابدأ التسوق الآن!",
    "continue_shopping": "متابعة التسوق",
    "product": "المنتج",
    "price": "السعر",
    "quantity": "الكمية",
    "subtotal": "المجموع الفرعي",
    "total": "الإجمالي",
    "shipping": "الشحن",
    "discount": "الخصم",
    "grand_total": "الإجمالي الكلي",
    "checkout": "إتمام الشراء",
    "remove": "إزالة",
    "clear_cart": "إفراغ العربة",
    "coupon_code": "كود الخصم",
    "apply_coupon": "تطبيق الكود",
    "update_cart": "تحديث العربة",
    "free_shipping": "شحن مجاني",
    "items": "منتجات"
  },
  "checkout": {
    "title": "إتمام الشراء",
    "shipping_info": "معلومات الشحن",
    "payment_method": "طريقة الدفع",
    "order_summary": "ملخص الطلب",
    "full_name": "الاسم الكامل",
    "email": "البريد الإلكتروني",
    "phone": "رقم الهاتف",
    "address": "العنوان",
    "address_line2": "تفاصيل العنوان (اختياري)",
    "city": "المدينة",
    "state": "المحافظة",
    "country": "الدولة",
    "notes": "ملاحظات (اختياري)",
    "cash_on_delivery": "الدفع عند الاستلام",
    "vodafone_cash": "فودافون كاش",
    "instapay": "انستاباي",
    "visa_card": "بطاقة فيزا",
    "place_order": "تأكيد الطلب",
    "upload_receipt": "رفع صورة التحويل",
    "processing": "جاري المعالجة...",
    "required_fields": "يرجى ملء جميع الحقول المطلوبة",
    "order_placed": "تم تقديم الطلب بنجاح!",
    "back_to_cart": "العودة للعربة"
  },
  "orders": {
    "title": "طلباتي",
    "order_id": "رقم الطلب",
    "date": "التاريخ",
    "status": "الحالة",
    "total": "الإجمالي",
    "payment": "الدفع",
    "action": "إجراء",
    "view_details": "عرض التفاصيل",
    "no_orders": "لا توجد طلبات بعد",
    "no_orders_desc": "لم تقم بإجراء أي طلبات حتى الآن. ابدأ التسوق!",
    "start_shopping": "ابدأ التسوق",
    "order_details": "تفاصيل الطلب",
    "items": "المنتجات",
    "shipping_address": "عنوان الشحن",
    "status_history": "تاريخ الحالة",
    "invoice": "الفاتورة",
    "pending": "قيد الانتظار",
    "processing": "قيد المعالجة",
    "confirmed": "مؤكد",
    "shipped": "تم الشحن",
    "delivered": "تم التسليم",
    "cancelled": "ملغي",
    "refunded": "مسترد",
    "items_count": "عدد المنتجات",
    "order_placed_on": "تم الطلب في",
    "back_to_orders": "العودة للطلبات"
  },
  "account": {
    "dashboard": "لوحة التحكم",
    "my_orders": "طلباتي",
    "profile": "الملف الشخصي",
    "password": "كلمة المرور",
    "addresses": "العناوين",
    "notifications": "الإشعارات",
    "save_changes": "حفظ التغييرات",
    "current_password": "كلمة المرور الحالية",
    "new_password": "كلمة المرور الجديدة",
    "confirm_password": "تأكيد كلمة المرور"
  },
  "auth": {
    "login": "تسجيل الدخول",
    "register": "إنشاء حساب",
    "email": "البريد الإلكتروني",
    "password": "كلمة المرور",
    "forgot_password": "نسيت كلمة المرور؟",
    "no_account": "ليس لديك حساب؟",
    "have_account": "لديك حساب بالفعل؟"
  },
  "footer": {
    "tagline": "أثاث مصري فاخر مصنوع من الخشب الطبيعي بتصميم عصري ويدوم لسنوات.",
    "quick_links": "روابط سريعة",
    "shop_all": "تسوق الكل",
    "about_us": "من نحن",
    "projects": "مشاريعنا",
    "contact": "تواصل معنا",
    "terms": "الشروط والأحكام",
    "categories": "التصنيفات",
    "office_desks": "مكاتب مكتبية",
    "tv_units": "وحدات تلفزيون",
    "wardrobes": "خزائن",
    "dining": "طعام",
    "custom_furniture": "أثاث مخصص",
    "support": "الدعم",
    "returns_refunds": "الإرجاع والاسترداد",
    "privacy_policy": "سياسة الخصوصية",
    "help_center": "مركز المساعدة",
    "rights": "جميع الحقوق محفوظة",
    "craftsmanship": "الحرفية المصرية"
  },
  "home": {
    "hero_title": "حوّل مساحتك",
    "hero_subtitle": "أثاث مصري فاخر مصنوع يدوياً من أجود أنواع الخشب الطبيعي",
    "hero_cta": "اكتشف المجموعة",
    "hero_cta2": "شاهد مشاريعنا",
    "featured_products": "المنتجات المميزة",
    "featured_subtitle": "اكتشف أفضل تشكيلاتنا من الأثاث الخشبي الفاخر",
    "new_arrivals": "وصل حديثاً",
    "office_showcase": "أثاث المكاتب الفاخر",
    "office_desc": "نصمم ونصنع بيئات مكتبية متكاملة بأعلى جودة",
    "shop_now": "تسوق الآن",
    "explore_all": "استعرض الكل",
    "our_projects": "مشاريعنا",
    "newsletter_title": "اشترك في النشرة البريدية",
    "newsletter_desc": "احصل على أحدث العروض والتصاميم الجديدة مباشرة في بريدك",
    "newsletter_placeholder": "بريدك الإلكتروني",
    "subscribe": "اشتراك",
    "why_nova": "لماذا نوفا وود؟",
    "feature_quality": "جودة عالية",
    "feature_quality_desc": "نستخدم أجود أنواع الخشب المستدام",
    "feature_custom": "تصميم مخصص",
    "feature_custom_desc": "نصنع أثاثك وفق مقاساتك ورؤيتك",
    "feature_delivery": "توصيل سريع",
    "feature_delivery_desc": "نوصل أثاثك بعناية لأي مكان في مصر"
  },
  "messages": {
    "success": "تمت العملية بنجاح",
    "error": "حدث خطأ ما، يرجى المحاولة مرة أخرى",
    "added_to_cart": "تمت الإضافة إلى عربة التسوق",
    "cart_updated": "تم تحديث عربة التسوق",
    "item_removed": "تمت إزالة المنتج من العربة",
    "cart_cleared": "تم إفراغ عربة التسوق",
    "coupon_applied": "تم تطبيق كود الخصم بنجاح",
    "invalid_coupon": "كود الخصم غير صالح أو منتهي الصلاحية",
    "order_placed": "تم تقديم طلبك بنجاح!",
    "login_required": "يرجى تسجيل الدخول أولاً",
    "empty_cart": "عربتك فارغة",
    "out_of_stock": "هذا المنتج غير متوفر في المخزون",
    "loading": "جاري التحميل..."
  }
};

const translations: Record<string, any> = { en, ar };

interface TranslationContextType {
  locale: string;
  setLocale: (lang: string) => void;
  t: (path: string) => string;
  isRtl: boolean;
}

const TranslationContext = createContext<TranslationContextType | undefined>(undefined);

export const TranslationProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const [locale, setLocaleState] = useState('en');

  useEffect(() => {
    const saved = localStorage.getItem('nova_wood_locale');
    if (saved === 'ar' || saved === 'en') {
      setLocaleState(saved);
    }
  }, []);

  const setLocale = (lang: string) => {
    setLocaleState(lang);
    localStorage.setItem('nova_wood_locale', lang);
  };

  const isRtl = locale === 'ar';

  useEffect(() => {
    if (typeof document !== 'undefined') {
      document.documentElement.dir = isRtl ? 'rtl' : 'ltr';
      document.documentElement.lang = locale;
    }
  }, [locale, isRtl]);

  const t = (path: string): string => {
    const keys = path.split('.');
    let current = translations[locale];

    for (const key of keys) {
      if (current && typeof current === 'object' && key in current) {
        current = current[key];
      } else {
        return path; // Fallback to path key itself
      }
    }

    return typeof current === 'string' ? current : path;
  };

  return (
    <TranslationContext.Provider value={{ locale, setLocale, t, isRtl }}>
      {children}
    </TranslationContext.Provider>
  );
};

export const useTranslation = () => {
  const context = useContext(TranslationContext);
  if (!context) {
    throw new Error('useTranslation must be used within a TranslationProvider');
  }
  return context;
};
