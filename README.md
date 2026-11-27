# Biswa Associates — Custom WordPress Theme (`biswathem`)

Enterprise custom WordPress and WooCommerce theme engineered for **Biswa Associates** (Safety, Firefighting, Security & Disaster Management Solutions).

---

## Architecture Overview

- **Core Theme (`functions.php`, `style.css`, `header.php`, `footer.php`)**: Lightweight theme bootstrap, custom post type/taxonomy integration, and performance-optimized asset loading.
- **Homepage (`front-page.php`)**: Modular landing sections covering Hero Slider, About Us, Authorized Distributors, Featured Products Carousel, Industries, Why Choose Us, Recent Projects, and AJAX Inquiry Form.
- **WooCommerce Templates (`woocommerce/`)**: Custom product archive (`archive-product.php`), single product specification & quote view (`single-product.php`), and reusable product cards (`template-parts/product-card.php`).
- **Admin Options Framework (`inc/website-options.php`)**: Centralized **Website Option** settings panel in WP Admin for Homepage, Footer, Contact Page, Enquiry Page, Industries/Projects, and Login Page customization.
- **Custom Authentication UI (`inc/login-style.php`)**: Responsive split-screen `wp-login.php` interface driven dynamically by **Website Option → Login** while preserving native WordPress authentication.

---

## Changelog

1. **Navigation & Header**: Centered desktop navigation and refined responsive header spacing.
2. **Mobile Drawer**: Implemented a right-side slide-over navigation drawer with backdrop blur and smooth CSS transitions.
3. **Preloader**: Replaced legacy preloader with a lightweight, professional loading animation.
4. **Codebase Optimization**: Removed unused templates/assets and eliminated render/transition bottlenecks for smooth scrolling and interactions.
5. **Product Catalog & Grid**:
   - Standardized product card media containers to `150px` height with full-width `object-fit: cover` scaling.
   - Removed redundant search input from the category archive sidebar.
   - Configured a 2-column product grid on mobile with the category sidebar positioned below the catalog.
6. **Custom Login Experience (`wp-login.php`)**:
   - Built a split-screen layout featuring a `350px` floating login card, custom brand logo, and responsive hero panel.
   - Added **Website Option → Login** in WP Admin to manage background imagery, gradient overlays, logo, headings, and feature tiles dynamically.
   - Optimized mobile stacking order (hero header above form, feature tiles below form).
7. **Design System Consistency**: Unified button dimensions across homepage sections, product cards, and single product quote forms (`8px 18px` / `13.5px` desktop; `7px 14px` / `12px` mobile).
