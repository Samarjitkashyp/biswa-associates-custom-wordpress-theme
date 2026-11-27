# Biswa Associates — Custom WordPress Theme (`biswathem`)

A custom, lightweight, and responsive WordPress + WooCommerce theme built for **Biswa Associates** (Safety, Firefighting, Security & Disaster Management Solutions).

---

## Key Features

- **Custom Homepage (`front-page.php`)**: Modular sections for Hero Slider integration, About Us, Authorized Distributors, Featured Products Carousel, Industries We Empower, Why Choose Us, Recent Projects / Case Studies, and AJAX Inquiry Form.
- **Website Options Admin Panel (`inc/website-options.php`)**: Full backend customization under **Website Option** in WP Admin:
  - **Homepage**
  - **Footer**
  - **Contact Page**
  - **Enquiry Page**
  - **Industries / Projects**
  - **Login** (Dynamic split-screen login page settings excluding the core WordPress form)
- **Custom Split-Screen Login Page (`inc/login-style.php`)**: Modern responsive `wp-login.php` design with dynamic background image, gradient overlay, brand logo, hero messaging, feature tiles, and compact login card.
- **WooCommerce Integration (`woocommerce/`)**: Custom product archive (`archive-product.php`), single product page with specifications table & Get a Quote form (`single-product.php`), and reusable product cards (`template-parts/product-card.php`) with Quick View modal.
- **Performance & Smooth UX (`assets/css/biswathem.css`, `assets/js/biswathem.js`)**: Clean CSS/JS without unnecessary bloat, custom page loader, smooth animations, and mobile-first responsive layouts.

---

## Detailed Changelog (One-by-One Updates)

1. **Header & Navigation Alignment**: Centered desktop navigation and refined header layout spacing for balanced visual alignment.
2. **Smooth Mobile Slide-Over Sidebar Menu**: Added a right-side slide-in drawer with backdrop blur and smooth CSS transitions when tapping the mobile hamburger menu.
3. **Professional Loading Animation**: Replaced the legacy page preloader with a clean, lightweight, professional loading animation.
4. **Codebase Cleanup & Unused File Audit**: Audited the entire project and removed unused template/plugin/asset files to keep the theme lean and maintainable.
5. **Performance & Smoothness Optimization**: Eliminated layout jank and heavy scripts/styles so scrolling, transitions, and interactions run smoothly across desktop and mobile.
6. **Product Card Image Box Enhancement**: Set product card image containers to a uniform `150px` height with full-width `object-fit: cover` image framing.
7. **Category Sidebar Cleanup**: Removed the redundant search bar from the left product category sidebar on archive/category pages.
8. **Mobile Category Layout & 2-Column Product Grid**: Moved the product category sidebar below the product grid on mobile viewports and configured a 2-card-per-row grid (`grid-template-columns: repeat(2, 1fr)`).
9. **Custom Split-Screen `wp-login.php` Design**:
   - Built a modern split-screen login interface with left hero branding/feature tiles and right floating rounded login card.
   - Removed "Lost your password?", `#backtoblog`, and the extra support footer badge for a clean, compact form card (`350px` desktop).
   - Added padding to the `WELCOME TO BISWA ASSOCIATES` pill badge and prevented overlap with the `Secure Access` heading using flex column stacking.
   - Optimized mobile responsiveness on `wp-login.php` so the hero header sits above the login card and the 4 feature tiles sit cleanly below the form.
10. **Dynamic Login Settings in Website Options**: Added **Website Option → Login** (`biswathem-login-page`) in WP Admin to dynamically control background image, overlay gradient colors, card logo, card heading/subtitle, pill badge, hero heading/description, and 4 feature tiles (excluding the core WordPress form).
11. **Unified Button Sizing Across Site**: Standardized button sizing across product cards, the single product **Get a Quote** form, and all homepage sections (`padding: 8px 18px; font-size: 13.5px` on desktop; `padding: 7px 14px; font-size: 12px` on mobile).

---

## Directory Structure

```text
biswathem/
├── assets/
│   ├── css/biswathem.css
│   └── js/biswathem.js
├── inc/
│   ├── login-style.php
│   └── website-options.php
├── template-parts/
│   ├── product-card.php
│   └── project-card.php
├── woocommerce/
│   ├── archive-product.php
│   └── single-product.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page-all-products.php
├── page-all-recent-projects.php
├── page-contact-us.php
├── page-enquiry.php
├── page.php
├── single-recent-projects.php
├── style.css
├── taxonomy-project-categories.php
└── README.md
```
