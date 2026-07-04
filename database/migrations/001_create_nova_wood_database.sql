-- ============================================================
-- Nova Wood E-Commerce Database Schema
-- Version: 1.0.0
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET time_zone = '+00:00';

CREATE DATABASE IF NOT EXISTS `nova_wood`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `nova_wood`;

-- ============================================================
-- TABLE: roles
-- ============================================================
CREATE TABLE `roles` (
    `id`          TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(50)  NOT NULL UNIQUE,
    `slug`        VARCHAR(50)  NOT NULL UNIQUE,
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: permissions
-- ============================================================
CREATE TABLE `permissions` (
    `id`          SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(100) NOT NULL UNIQUE,
    `slug`        VARCHAR(100) NOT NULL UNIQUE,
    `group`       VARCHAR(50)  NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: role_permissions (pivot)
-- ============================================================
CREATE TABLE `role_permissions` (
    `role_id`       TINYINT UNSIGNED  NOT NULL,
    `permission_id` SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (`role_id`, `permission_id`),
    CONSTRAINT `fk_rp_role`       FOREIGN KEY (`role_id`)       REFERENCES `roles`       (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE `users` (
    `id`                    INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `role_id`               TINYINT UNSIGNED NOT NULL DEFAULT 3,
    `first_name`            VARCHAR(80)     NOT NULL,
    `last_name`             VARCHAR(80)     NOT NULL,
    `email`                 VARCHAR(180)    NOT NULL UNIQUE,
    `phone`                 VARCHAR(20)     DEFAULT NULL,
    `password`              VARCHAR(255)    NOT NULL,
    `avatar`                VARCHAR(255)    DEFAULT NULL,
    `gender`                ENUM('male','female','other') DEFAULT NULL,
    `date_of_birth`         DATE            DEFAULT NULL,
    `is_active`             TINYINT(1)      NOT NULL DEFAULT 1,
    `is_verified`           TINYINT(1)      NOT NULL DEFAULT 0,
    `email_verified_at`     TIMESTAMP NULL DEFAULT NULL,
    `remember_token`        VARCHAR(100)    DEFAULT NULL,
    `password_reset_token`  VARCHAR(100)    DEFAULT NULL,
    `password_reset_expires` TIMESTAMP NULL DEFAULT NULL,
    `verification_token`    VARCHAR(100)    DEFAULT NULL,
    `last_login_at`         TIMESTAMP NULL DEFAULT NULL,
    `last_login_ip`         VARCHAR(45)     DEFAULT NULL,
    `created_at`            TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_users_email`       (`email`),
    KEY `idx_users_role`        (`role_id`),
    KEY `idx_users_active`      (`is_active`),
    KEY `idx_users_deleted`     (`deleted_at`),
    CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: addresses
-- ============================================================
CREATE TABLE `addresses` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`       INT UNSIGNED NOT NULL,
    `type`          ENUM('billing','shipping','both') NOT NULL DEFAULT 'both',
    `is_default`    TINYINT(1)   NOT NULL DEFAULT 0,
    `full_name`     VARCHAR(160) NOT NULL,
    `phone`         VARCHAR(20)  NOT NULL,
    `address_line1` VARCHAR(255) NOT NULL,
    `address_line2` VARCHAR(255) DEFAULT NULL,
    `city`          VARCHAR(100) NOT NULL,
    `state`         VARCHAR(100) DEFAULT NULL,
    `country`       VARCHAR(100) NOT NULL DEFAULT 'Egypt',
    `postal_code`   VARCHAR(20)  DEFAULT NULL,
    `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_addr_user` (`user_id`),
    CONSTRAINT `fk_addr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: suppliers
-- ============================================================
CREATE TABLE `suppliers` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`         VARCHAR(160) NOT NULL,
    `company`      VARCHAR(160) DEFAULT NULL,
    `email`        VARCHAR(180) DEFAULT NULL,
    `phone`        VARCHAR(20)  DEFAULT NULL,
    `address`      TEXT         DEFAULT NULL,
    `country`      VARCHAR(100) DEFAULT NULL,
    `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
    `notes`        TEXT         DEFAULT NULL,
    `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: brands
-- ============================================================
CREATE TABLE `brands` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(100) NOT NULL UNIQUE,
    `slug`        VARCHAR(110) NOT NULL UNIQUE,
    `logo`        VARCHAR(255) DEFAULT NULL,
    `description` TEXT         DEFAULT NULL,
    `website`     VARCHAR(255) DEFAULT NULL,
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `sort_order`  SMALLINT     NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_brands_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: categories
-- ============================================================
CREATE TABLE `categories` (
    `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `parent_id`   INT UNSIGNED  DEFAULT NULL,
    `name`        VARCHAR(100)  NOT NULL,
    `slug`        VARCHAR(110)  NOT NULL UNIQUE,
    `image`       VARCHAR(255)  DEFAULT NULL,
    `icon`        VARCHAR(100)  DEFAULT NULL,
    `description` TEXT          DEFAULT NULL,
    `meta_title`  VARCHAR(160)  DEFAULT NULL,
    `meta_desc`   VARCHAR(320)  DEFAULT NULL,
    `is_active`   TINYINT(1)    NOT NULL DEFAULT 1,
    `is_featured` TINYINT(1)    NOT NULL DEFAULT 0,
    `sort_order`  SMALLINT      NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_cat_slug`      (`slug`),
    KEY `idx_cat_parent`    (`parent_id`),
    KEY `idx_cat_featured`  (`is_featured`),
    CONSTRAINT `fk_cat_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: products
-- ============================================================
CREATE TABLE `products` (
    `id`               INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `category_id`      INT UNSIGNED    NOT NULL,
    `brand_id`         INT UNSIGNED    DEFAULT NULL,
    `supplier_id`      INT UNSIGNED    DEFAULT NULL,
    `name`             VARCHAR(255)    NOT NULL,
    `slug`             VARCHAR(270)    NOT NULL UNIQUE,
    `sku`              VARCHAR(80)     NOT NULL UNIQUE,
    `barcode`          VARCHAR(80)     DEFAULT NULL,
    `short_description` VARCHAR(500)   DEFAULT NULL,
    `description`      LONGTEXT        DEFAULT NULL,
    `specifications`   JSON            DEFAULT NULL,
    `material`         VARCHAR(100)    DEFAULT NULL,
    `wood_type`        VARCHAR(100)    DEFAULT NULL,
    `color`            VARCHAR(100)    DEFAULT NULL,
    `dimensions`       VARCHAR(150)    DEFAULT NULL,
    `weight`           DECIMAL(8,2)    DEFAULT NULL COMMENT 'kg',
    `price`            DECIMAL(12,2)   NOT NULL,
    `sale_price`       DECIMAL(12,2)   DEFAULT NULL,
    `cost_price`       DECIMAL(12,2)   DEFAULT NULL,
    `tax_rate`         DECIMAL(5,2)    NOT NULL DEFAULT 0.00,
    `thumbnail`        VARCHAR(255)    DEFAULT NULL,
    `gallery`          JSON            DEFAULT NULL,
    `warranty`         VARCHAR(100)    DEFAULT NULL,
    `is_active`        TINYINT(1)      NOT NULL DEFAULT 1,
    `is_featured`      TINYINT(1)      NOT NULL DEFAULT 0,
    `is_new_arrival`   TINYINT(1)      NOT NULL DEFAULT 0,
    `is_best_seller`   TINYINT(1)      NOT NULL DEFAULT 0,
    `allow_review`     TINYINT(1)      NOT NULL DEFAULT 1,
    `views`            INT UNSIGNED    NOT NULL DEFAULT 0,
    `meta_title`       VARCHAR(160)    DEFAULT NULL,
    `meta_desc`        VARCHAR(320)    DEFAULT NULL,
    `meta_keywords`    VARCHAR(255)    DEFAULT NULL,
    `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`       TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_prod_slug`        (`slug`),
    KEY `idx_prod_sku`         (`sku`),
    KEY `idx_prod_category`    (`category_id`),
    KEY `idx_prod_brand`       (`brand_id`),
    KEY `idx_prod_featured`    (`is_featured`),
    KEY `idx_prod_new`         (`is_new_arrival`),
    KEY `idx_prod_bestseller`  (`is_best_seller`),
    KEY `idx_prod_active`      (`is_active`),
    KEY `idx_prod_deleted`     (`deleted_at`),
    FULLTEXT KEY `ft_products` (`name`, `description`, `short_description`),
    CONSTRAINT `fk_prod_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
    CONSTRAINT `fk_prod_brand`    FOREIGN KEY (`brand_id`)    REFERENCES `brands`     (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_prod_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`  (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: product_images
-- ============================================================
CREATE TABLE `product_images` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` INT UNSIGNED NOT NULL,
    `image`      VARCHAR(255) NOT NULL,
    `alt`        VARCHAR(160) DEFAULT NULL,
    `sort_order` SMALLINT     NOT NULL DEFAULT 0,
    `is_primary` TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pimg_product` (`product_id`),
    CONSTRAINT `fk_pimg_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: inventory
-- ============================================================
CREATE TABLE `inventory` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id`       INT UNSIGNED NOT NULL UNIQUE,
    `quantity`         INT          NOT NULL DEFAULT 0,
    `reserved`         INT          NOT NULL DEFAULT 0,
    `low_stock_alert`  INT          NOT NULL DEFAULT 5,
    `manage_stock`     TINYINT(1)   NOT NULL DEFAULT 1,
    `allow_backorder`  TINYINT(1)   NOT NULL DEFAULT 0,
    `updated_at`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_inv_product` (`product_id`),
    CONSTRAINT `fk_inv_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: inventory_transactions
-- ============================================================
CREATE TABLE `inventory_transactions` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id`  INT UNSIGNED NOT NULL,
    `user_id`     INT UNSIGNED DEFAULT NULL,
    `type`        ENUM('purchase','sale','return','adjustment','damage') NOT NULL,
    `quantity`    INT          NOT NULL,
    `before_qty`  INT          NOT NULL,
    `after_qty`   INT          NOT NULL,
    `reference`   VARCHAR(100) DEFAULT NULL,
    `notes`       TEXT         DEFAULT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_invt_product` (`product_id`),
    KEY `idx_invt_type`    (`type`),
    CONSTRAINT `fk_invt_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_invt_user`    FOREIGN KEY (`user_id`)    REFERENCES `users`    (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: coupons
-- ============================================================
CREATE TABLE `coupons` (
    `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `code`            VARCHAR(50)   NOT NULL UNIQUE,
    `type`            ENUM('percentage','fixed','free_shipping') NOT NULL DEFAULT 'percentage',
    `value`           DECIMAL(10,2) NOT NULL,
    `min_order_value` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `max_discount`    DECIMAL(10,2) DEFAULT NULL,
    `usage_limit`     INT           DEFAULT NULL,
    `used_count`      INT           NOT NULL DEFAULT 0,
    `per_user_limit`  INT           NOT NULL DEFAULT 1,
    `user_id`         INT UNSIGNED  DEFAULT NULL COMMENT 'NULL = all users',
    `starts_at`       TIMESTAMP NULL DEFAULT NULL,
    `expires_at`      TIMESTAMP NULL DEFAULT NULL,
    `is_active`       TINYINT(1)    NOT NULL DEFAULT 1,
    `created_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_coupon_code`   (`code`),
    KEY `idx_coupon_active` (`is_active`),
    CONSTRAINT `fk_coupon_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: carts
-- ============================================================
CREATE TABLE `carts` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED DEFAULT NULL,
    `session_id` VARCHAR(128) DEFAULT NULL,
    `coupon_id`  INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_cart_user`    (`user_id`),
    KEY `idx_cart_session` (`session_id`),
    CONSTRAINT `fk_cart_user`   FOREIGN KEY (`user_id`)   REFERENCES `users`    (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cart_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons`  (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: cart_items
-- ============================================================
CREATE TABLE `cart_items` (
    `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `cart_id`    INT UNSIGNED  NOT NULL,
    `product_id` INT UNSIGNED  NOT NULL,
    `quantity`   SMALLINT      NOT NULL DEFAULT 1,
    `price`      DECIMAL(12,2) NOT NULL,
    `options`    JSON          DEFAULT NULL,
    `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cart_product` (`cart_id`, `product_id`),
    KEY `idx_ci_product` (`product_id`),
    CONSTRAINT `fk_ci_cart`    FOREIGN KEY (`cart_id`)    REFERENCES `carts`    (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ci_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: orders
-- ============================================================
CREATE TABLE `orders` (
    `id`                 INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `order_number`       VARCHAR(30)   NOT NULL UNIQUE,
    `user_id`            INT UNSIGNED  DEFAULT NULL,
    `coupon_id`          INT UNSIGNED  DEFAULT NULL,
    `status`             ENUM('pending','processing','confirmed','shipped','delivered','cancelled','refunded') NOT NULL DEFAULT 'pending',
    `payment_status`     ENUM('unpaid','paid','partially_paid','refunded','failed') NOT NULL DEFAULT 'unpaid',
    `payment_method`     ENUM('cash','visa','mastercard','paypal','bank_transfer') NOT NULL DEFAULT 'cash',
    `subtotal`           DECIMAL(12,2) NOT NULL,
    `tax_amount`         DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `shipping_amount`    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `discount_amount`    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `grand_total`        DECIMAL(12,2) NOT NULL,
    `currency`           CHAR(3)       NOT NULL DEFAULT 'EGP',
    `notes`              TEXT          DEFAULT NULL,
    `shipping_address`   JSON          NOT NULL,
    `billing_address`    JSON          NOT NULL,
    `ip_address`         VARCHAR(45)   DEFAULT NULL,
    `is_guest`           TINYINT(1)    NOT NULL DEFAULT 0,
    `guest_email`        VARCHAR(180)  DEFAULT NULL,
    `guest_name`         VARCHAR(160)  DEFAULT NULL,
    `guest_phone`        VARCHAR(20)   DEFAULT NULL,
    `shipped_at`         TIMESTAMP NULL DEFAULT NULL,
    `delivered_at`       TIMESTAMP NULL DEFAULT NULL,
    `tracking_number`    VARCHAR(100)  DEFAULT NULL,
    `invoice_number`     VARCHAR(30)   DEFAULT NULL,
    `created_at`         TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`         TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_order_number`  (`order_number`),
    KEY `idx_order_user`    (`user_id`),
    KEY `idx_order_status`  (`status`),
    KEY `idx_order_payment` (`payment_status`),
    KEY `idx_order_date`    (`created_at`),
    CONSTRAINT `fk_order_user`   FOREIGN KEY (`user_id`)   REFERENCES `users`   (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_order_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: order_items
-- ============================================================
CREATE TABLE `order_items` (
    `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `order_id`     INT UNSIGNED  NOT NULL,
    `product_id`   INT UNSIGNED  DEFAULT NULL,
    `product_name` VARCHAR(255)  NOT NULL,
    `sku`          VARCHAR(80)   NOT NULL,
    `thumbnail`    VARCHAR(255)  DEFAULT NULL,
    `quantity`     INT           NOT NULL,
    `unit_price`   DECIMAL(12,2) NOT NULL,
    `tax_rate`     DECIMAL(5,2)  NOT NULL DEFAULT 0.00,
    `discount`     DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total`        DECIMAL(12,2) NOT NULL,
    `options`      JSON          DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_oi_order`   (`order_id`),
    KEY `idx_oi_product` (`product_id`),
    CONSTRAINT `fk_oi_order`   FOREIGN KEY (`order_id`)   REFERENCES `orders`   (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_oi_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: order_status_history
-- ============================================================
CREATE TABLE `order_status_history` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id`   INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED DEFAULT NULL,
    `status`     VARCHAR(50)  NOT NULL,
    `comment`    TEXT         DEFAULT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_osh_order` (`order_id`),
    CONSTRAINT `fk_osh_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_osh_user`  FOREIGN KEY (`user_id`)  REFERENCES `users`  (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: payments
-- ============================================================
CREATE TABLE `payments` (
    `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `order_id`       INT UNSIGNED  NOT NULL,
    `user_id`        INT UNSIGNED  DEFAULT NULL,
    `transaction_id` VARCHAR(100)  DEFAULT NULL,
    `gateway`        VARCHAR(50)   NOT NULL DEFAULT 'cash',
    `method`         VARCHAR(50)   NOT NULL,
    `amount`         DECIMAL(12,2) NOT NULL,
    `currency`       CHAR(3)       NOT NULL DEFAULT 'EGP',
    `status`         ENUM('pending','success','failed','refunded') NOT NULL DEFAULT 'pending',
    `payload`        JSON          DEFAULT NULL COMMENT 'Gateway response',
    `paid_at`        TIMESTAMP NULL DEFAULT NULL,
    `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pay_order`       (`order_id`),
    KEY `idx_pay_transaction` (`transaction_id`),
    CONSTRAINT `fk_pay_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pay_user`  FOREIGN KEY (`user_id`)  REFERENCES `users`  (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: wishlists
-- ============================================================
CREATE TABLE `wishlists` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_wishlist` (`user_id`, `product_id`),
    KEY `idx_wl_product` (`product_id`),
    CONSTRAINT `fk_wl_user`    FOREIGN KEY (`user_id`)    REFERENCES `users`    (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_wl_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: reviews
-- ============================================================
CREATE TABLE `reviews` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id`  INT UNSIGNED NOT NULL,
    `user_id`     INT UNSIGNED NOT NULL,
    `order_id`    INT UNSIGNED DEFAULT NULL,
    `rating`      TINYINT      NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
    `title`       VARCHAR(160) DEFAULT NULL,
    `body`        TEXT         NOT NULL,
    `is_approved` TINYINT(1)   NOT NULL DEFAULT 0,
    `is_verified` TINYINT(1)   NOT NULL DEFAULT 0 COMMENT 'verified purchase',
    `helpful`     INT          NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_review` (`product_id`, `user_id`, `order_id`),
    KEY `idx_rev_product`  (`product_id`),
    KEY `idx_rev_user`     (`user_id`),
    KEY `idx_rev_approved` (`is_approved`),
    CONSTRAINT `fk_rev_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_rev_user`    FOREIGN KEY (`user_id`)    REFERENCES `users`    (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_rev_order`   FOREIGN KEY (`order_id`)   REFERENCES `orders`   (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: sliders
-- ============================================================
CREATE TABLE `sliders` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`        VARCHAR(160) DEFAULT NULL,
    `subtitle`     VARCHAR(255) DEFAULT NULL,
    `description`  TEXT         DEFAULT NULL,
    `image`        VARCHAR(255) NOT NULL,
    `image_mobile` VARCHAR(255) DEFAULT NULL,
    `button_text`  VARCHAR(80)  DEFAULT NULL,
    `button_url`   VARCHAR(255) DEFAULT NULL,
    `btn_style`    VARCHAR(50)  DEFAULT 'btn-primary',
    `text_color`   VARCHAR(20)  DEFAULT '#ffffff',
    `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
    `sort_order`   SMALLINT     NOT NULL DEFAULT 0,
    `starts_at`    TIMESTAMP NULL DEFAULT NULL,
    `ends_at`      TIMESTAMP NULL DEFAULT NULL,
    `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: banners
-- ============================================================
CREATE TABLE `banners` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`      VARCHAR(160) DEFAULT NULL,
    `image`      VARCHAR(255) NOT NULL,
    `url`        VARCHAR(255) DEFAULT NULL,
    `position`   VARCHAR(80)  DEFAULT NULL COMMENT 'e.g. homepage_top, sidebar',
    `is_active`  TINYINT(1)   NOT NULL DEFAULT 1,
    `sort_order` SMALLINT     NOT NULL DEFAULT 0,
    `starts_at`  TIMESTAMP NULL DEFAULT NULL,
    `ends_at`    TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: newsletter_subscribers
-- ============================================================
CREATE TABLE `newsletter_subscribers` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email`        VARCHAR(180) NOT NULL UNIQUE,
    `name`         VARCHAR(160) DEFAULT NULL,
    `is_confirmed` TINYINT(1)   NOT NULL DEFAULT 0,
    `token`        VARCHAR(100) DEFAULT NULL,
    `subscribed_at` TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `unsubscribed_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_news_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: contact_messages
-- ============================================================
CREATE TABLE `contact_messages` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(160) NOT NULL,
    `email`      VARCHAR(180) NOT NULL,
    `phone`      VARCHAR(20)  DEFAULT NULL,
    `subject`    VARCHAR(255) NOT NULL,
    `message`    TEXT         NOT NULL,
    `status`     ENUM('unread','read','replied','archived') NOT NULL DEFAULT 'unread',
    `ip_address` VARCHAR(45)  DEFAULT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_contact_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: notifications
-- ============================================================
CREATE TABLE `notifications` (
    `id`          CHAR(36)     NOT NULL,
    `user_id`     INT UNSIGNED NOT NULL,
    `type`        VARCHAR(100) NOT NULL,
    `title`       VARCHAR(255) NOT NULL,
    `body`        TEXT         DEFAULT NULL,
    `data`        JSON         DEFAULT NULL,
    `read_at`     TIMESTAMP NULL DEFAULT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_notif_user` (`user_id`),
    KEY `idx_notif_read` (`read_at`),
    CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: settings
-- ============================================================
CREATE TABLE `settings` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `group`       VARCHAR(50)  NOT NULL DEFAULT 'general',
    `key`         VARCHAR(100) NOT NULL,
    `value`       LONGTEXT     DEFAULT NULL,
    `type`        VARCHAR(30)  NOT NULL DEFAULT 'text',
    `label`       VARCHAR(160) DEFAULT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_settings_key` (`group`, `key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: activity_logs
-- ============================================================
CREATE TABLE `activity_logs` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED    DEFAULT NULL,
    `action`      VARCHAR(100)    NOT NULL,
    `model`       VARCHAR(100)    DEFAULT NULL,
    `model_id`    INT UNSIGNED    DEFAULT NULL,
    `description` TEXT            DEFAULT NULL,
    `old_values`  JSON            DEFAULT NULL,
    `new_values`  JSON            DEFAULT NULL,
    `ip_address`  VARCHAR(45)     DEFAULT NULL,
    `user_agent`  VARCHAR(255)    DEFAULT NULL,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_log_user`  (`user_id`),
    KEY `idx_log_model` (`model`, `model_id`),
    KEY `idx_log_date`  (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: recently_viewed
-- ============================================================
CREATE TABLE `recently_viewed` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED DEFAULT NULL,
    `session_id` VARCHAR(128) DEFAULT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `viewed_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_rv_user_product`    (`user_id`,    `product_id`),
    UNIQUE KEY `uq_rv_session_product` (`session_id`, `product_id`),
    KEY `idx_rv_product` (`product_id`),
    CONSTRAINT `fk_rv_user`    FOREIGN KEY (`user_id`)    REFERENCES `users`    (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_rv_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: compare_list
-- ============================================================
CREATE TABLE `compare_list` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `session_id` VARCHAR(128) NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `added_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_compare` (`session_id`, `product_id`),
    CONSTRAINT `fk_cmp_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
