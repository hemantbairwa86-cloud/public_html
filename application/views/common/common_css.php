<!-- Favicon -->
<link rel="shortcut icon" type="image/x-icon" href="<?php echo  base_url(); ?>assest/frontend/images/favicon.png">
<!-- CSS (Font, Vendor, Icon, Plugins & Style CSS files) -->
<!-- Fonts CSS -->
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400&family=Dosis:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700&family=Roboto:wght@400;500;700&family=Montserrat:wght@400;600;700&family=Poppins:wght@400;600;700&family=Lora:wght@400;600;700&display=swap" rel="stylesheet">
<!-- Vendor CSS -->
<link rel="stylesheet" href="<?php echo  base_url(); ?>assest/frontend/css/vendor/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo  base_url(); ?>assest/frontend/css/vendor/roadthemes-icon.css">
<link rel="stylesheet" href="<?php echo  base_url(); ?>assest/frontend/css/font-awesome.min.css">
<!-- Plugins Css -->
<link rel="stylesheet" href="<?php echo  base_url(); ?>assest/frontend/css/plugins/slick.css">
<link rel="stylesheet" href="<?php echo  base_url(); ?>assest/frontend/css/plugins/jquery-ui.min.css">
<link rel="stylesheet" href="<?php echo  base_url(); ?>assest/frontend/css/plugins/magnific-popup.css">
<!-- Style CSS -->
<link rel="stylesheet" href="<?php echo  base_url(); ?>assest/frontend/css/style.css">
<!-- Mobile Responsive CSS (must load after style.css to override) -->
<link rel="stylesheet" href="<?php echo  base_url(); ?>assest/frontend/css/mobile-responsive.css">
<style type="text/css">
/* ==========================================================================
   GLOBAL AYURVEDIC EMERALD & HERBAL GOLD THEME SYSTEM
   ========================================================================== */
:root {
  --venus-emerald-main: #0f4a29;
  --venus-emerald-dark: #09331b;
  --venus-emerald-deep: #072513;
  --venus-emerald-light: rgba(15, 74, 41, 0.08);
  --venus-emerald-border: rgba(15, 74, 41, 0.18);
  --venus-gold-accent: #f59e0b;
  --venus-gold-star: #eab308;
  --venus-gold-hover: #d97706;
  --venus-bg-page: #ffffff;
  --venus-bg-alt: #fafbfd;
  --venus-bg-subtle: #f8fafc;
  --venus-text-head: #0f172a;
  --venus-text-body: #334155;
  --venus-text-muted: #64748b;
  --venus-border-color: #e2e8f0;
}

/* Global Link & Accent Overrides */
a {
  color: #0f4a29;
  transition: color 0.25s ease;
}
a:hover, a:focus {
  color: #09331b;
}

/* Standard Buttons Overrides */
.btn--primary,
.btn-primary,
.submit-button,
.hero-btn-primary,
.bestseller-add-cart-btn,
.instagram-follow-btn,
.btn-manufacturing-primary {
  background-color: #0f4a29 !important;
  color: #ffffff !important;
  border-color: #0f4a29 !important;
  box-shadow: 0 4px 14px rgba(15, 74, 41, 0.18) !important;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
}
.btn--primary:hover,
.btn-primary:hover,
.submit-button:hover,
.hero-btn-primary:hover,
.bestseller-add-cart-btn:hover,
.instagram-follow-btn:hover,
.btn-manufacturing-primary:hover {
  background-color: #09331b !important;
  border-color: #09331b !important;
  box-shadow: 0 8px 20px rgba(15, 74, 41, 0.3) !important;
  transform: translateY(-2px) !important;
}

/* Secondary Outline Buttons */
.btn--secondary,
.btn-outline-primary,
.btn-manufacturing-secondary {
  background-color: #ffffff !important;
  color: #0f4a29 !important;
  border: 1.5px solid #0f4a29 !important;
  transition: all 0.25s ease !important;
}
.btn--secondary:hover,
.btn-outline-primary:hover,
.btn-manufacturing-secondary:hover {
  background-color: #0f4a29 !important;
  color: #ffffff !important;
  transform: translateY(-2px) !important;
}

/* Global Star Rating Color */
.fa-star.active,
.fa-star.checked,
.rating-stars .active,
.bestseller-stars .active,
.customer-stars .fa-star.active {
  color: #f59e0b !important;
}

/* Header Action Badges & Icons */
.header-action-btn .count,
.mini-cart-count,
.wishlist-count {
  background-color: #0f4a29 !important;
  color: #ffffff !important;
}
.header-action-btn:hover i {
  color: #0f4a29 !important;
}

/* Product Card Theme Polish */
.single-product-item,
.bestseller-glass-card,
.product-card {
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  background: #ffffff;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.single-product-item:hover,
.bestseller-glass-card:hover,
.product-card:hover {
  border-color: rgba(15, 74, 41, 0.3);
  box-shadow: 0 12px 28px rgba(15, 74, 41, 0.1);
  transform: translateY(-4px);
}

/* Product Prices */
.product-price,
.bestseller-price,
.new-price,
.price-box .price {
  color: #0f4a29 !important;
  font-weight: 800 !important;
}

/* Newsletter Section Theme */
.newsletter-section {
  background: linear-gradient(135deg, #0f4a29 0%, #09331b 100%) !important;
  color: #ffffff !important;
  padding: 45px 0 !important;
}
.newsletter-section h2,
.newsletter-section p {
  color: #ffffff !important;
}
.newsletter-form .submit-button {
  background-color: #f59e0b !important;
  color: #0f172a !important;
  border-color: #f59e0b !important;
  font-weight: 700 !important;
}
.newsletter-form .submit-button:hover {
  background-color: #d97706 !important;
  border-color: #d97706 !important;
  color: #ffffff !important;
}

/* Footer Section Theme */
.footer-section,
.footer-area {
  background-color: #072513 !important;
  color: #cbd5e1 !important;
}
.footer-widget-title,
.footer-title {
  color: #ffffff !important;
  font-family: 'Playfair Display', serif !important;
}
.footer-widget-menu li a {
  color: #cbd5e1 !important;
  transition: color 0.2s ease !important;
}
.footer-widget-menu li a:hover {
  color: #f59e0b !important;
  padding-left: 4px;
}
.footer-bottom-area {
  background-color: #04170c !important;
  border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
  color: #94a3b8 !important;
}

/* ==========================================================================
   EXACT HERO BANNER OVERLAY STYLING (Matching Reference Screenshot)
   ========================================================================== */
.hero-slider-one-active .single-hero-slider {
  position: relative;
  overflow: hidden;
  min-height: 540px;
}
.hero-slider-bg-image {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
}
.hero-slider-bg-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center right;
}
.hero-content-overlay-container {
  position: relative;
  z-index: 5;
  height: 100%;
  min-height: 540px;
  display: flex;
  align-items: center;
  padding: 50px 0;
}
.hero-content-box {
  background: transparent !important;
  backdrop-filter: none !important;
  -webkit-backdrop-filter: none !important;
  padding: 0 !important;
  border-radius: 0 !important;
  border: none !important;
  box-shadow: none !important;
  max-width: 540px;
  text-align: left;
}
<?php
  $s_sets = !empty($SliderSettings) ? $SliderSettings : SliderSettings();
  $t_font = !empty($s_sets['title_font_family']) ? $s_sets['title_font_family'] : 'Playfair Display';
  $t_size = !empty($s_sets['title_font_size']) ? $s_sets['title_font_size'] : '44px';
  $sub_font = !empty($s_sets['subtitle_font_family']) ? $s_sets['subtitle_font_family'] : 'Inter';
  $sub_size = !empty($s_sets['subtitle_font_size']) ? $s_sets['subtitle_font_size'] : '22px';
  $d_size = !empty($s_sets['desc_font_size']) ? $s_sets['desc_font_size'] : '15px';
?>
.hero-title {
  font-family: '<?php echo $t_font; ?>', serif !important;
  font-size: <?php echo $t_size; ?> !important;
  line-height: 1.2 !important;
  color: #0f4a29 !important;
  font-weight: 700 !important;
  margin-bottom: 12px !important;
  letter-spacing: -0.5px;
}
.hero-tagline {
  font-family: '<?php echo $sub_font; ?>', sans-serif !important;
  font-size: <?php echo $sub_size; ?> !important;
  color: #0f4a29 !important;
  font-weight: 700 !important;
  margin-bottom: 14px !important;
  text-transform: none !important;
  letter-spacing: 0 !important;
}
.hero-desc {
  font-family: 'Inter', sans-serif !important;
  font-size: <?php echo $d_size; ?> !important;
  color: #334155 !important;
  line-height: 1.55 !important;
  margin-bottom: 26px !important;
  font-weight: 400 !important;
  max-width: 480px;
}
.hero-btn-primary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 12px 28px;
  background-color: #0f4a29;
  color: #ffffff !important;
  font-size: 14px;
  font-weight: 700;
  border-radius: 6px;
  text-decoration: none !important;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  box-shadow: 0 4px 12px rgba(15, 74, 41, 0.2);
  transition: all 0.25s ease;
}
.hero-btn-primary:hover {
  background-color: #09331b;
  transform: translateY(-2px);
  box-shadow: 0 8px 18px rgba(15, 74, 41, 0.3);
}

/* 3 Circular Feature Badges (Matching Screenshot) */
.hero-badge-group {
  display: flex;
  align-items: center;
  gap: 24px;
  margin-top: 32px;
}
.hero-badge-circle-item {
  display: flex;
  align-items: center;
  gap: 10px;
}
.hero-badge-icon-circle {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  border: 1.5px solid #0f4a29;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #0f4a29;
  font-size: 16px;
  flex-shrink: 0;
  background: transparent;
}
.hero-badge-text {
  font-size: 12.5px;
  font-weight: 600;
  color: #1e293b;
  line-height: 1.25;
}
@media (max-width: 767px) {
  .hero-slider-one-active .single-hero-slider,
  .hero-content-overlay-container {
    min-height: 440px;
  }
  .hero-title {
    font-size: 28px !important;
  }
  .hero-tagline {
    font-size: 18px !important;
  }
  .hero-badge-group {
    gap: 12px;
    flex-wrap: wrap;
  }
}

/* ==========================================================================
   SHOP BY CATEGORY REDESIGN (Matching Reference Screenshot)
   ========================================================================== */
.shop-by-category-section {
  background-color: #ffffff;
  padding: 55px 0 45px 0;
  border-top: 1px solid #f1f5f9;
  border-bottom: 1px solid #f1f5f9;
}
.category-header-wrap {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 32px;
}
.category-section-title {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 30px;
  font-weight: 700;
  color: #111827;
  margin: 0;
  letter-spacing: -0.3px;
}
.category-view-all-link {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: #0f4a29;
  text-decoration: none !important;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.25s ease;
}
.category-view-all-link i {
  font-size: 13px;
  transition: transform 0.25s ease;
}
.category-view-all-link:hover {
  color: #09331b;
}
.category-view-all-link:hover i {
  transform: translateX(4px);
}
.category-items-grid {
  display: flex;
  align-items: flex-start;
  justify-content: flex-start;
  gap: 28px;
  overflow-x: auto;
  padding: 8px 4px 18px 4px;
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 transparent;
}
.category-items-grid::-webkit-scrollbar {
  height: 6px;
}
.category-items-grid::-webkit-scrollbar-track {
  background: transparent;
}
.category-items-grid::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}
/* Category Card Slide Spacing & Modern UI */
.category-slide-item {
  box-sizing: border-box;
}
.category-item-card {
  background: #ffffff;
  border: 1.5px solid #e2e8f0;
  border-radius: 18px;
  padding: 24px 16px 20px 16px;
  text-align: center;
  transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
  position: relative;
}
.category-item-card:hover {
  transform: translateY(-8px);
  border-color: rgba(15, 74, 41, 0.35);
  box-shadow: 0 14px 30px rgba(15, 74, 41, 0.12), 0 0 15px rgba(245, 158, 11, 0.15);
}

.category-circle-link {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-decoration: none !important;
}

/* Category Circle Thumb Container (NO Cut-Off!) */
.category-circle-thumb {
  width: 110px;
  height: 110px;
  border-radius: 50%;
  background: linear-gradient(135deg, #fdfbf7 0%, #f4eee0 100%);
  border: 2px solid rgba(15, 74, 41, 0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  margin: 0 auto 14px auto;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
  transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
  overflow: hidden;
}

/* Category Image (object-fit: contain so PNGs are NEVER cropped!) */
.category-circle-thumb img {
  max-width: 85%;
  max-height: 85%;
  width: auto;
  height: auto;
  object-fit: contain !important;
  border-radius: 0 !important;
  background: transparent !important;
  transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.08));
}

/* On Card Hover: Background shift & smooth image zoom INSIDE the thumb */
.category-item-card:hover .category-circle-thumb {
  background: linear-gradient(135deg, #eaf5ee 0%, #fef7e8 100%);
  border-color: #0f4a29;
  box-shadow: 0 8px 22px rgba(15, 74, 41, 0.18);
}
.category-item-card:hover .category-circle-thumb img {
  transform: scale(1.14);
}

.category-title-text {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: #0f172a;
  margin-top: 6px;
  text-align: center;
  line-height: 1.3;
  transition: color 0.25s ease;
}
.category-item-card:hover .category-title-text {
  color: #0f4a29;
}
.category-carousel-slider-active {
  position: relative;
  padding: 0 10px;
}
.category-carousel-slider-active .slick-list {
  padding: 14px 0 !important;
  overflow: hidden;
}
.category-carousel-slider-active .slick-track {
  display: flex;
  align-items: center;
}
.category-carousel-slider-active .slick-prev,
.category-carousel-slider-active .slick-next {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  color: #0f4a29;
  font-size: 16px;
  z-index: 10;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
  display: flex !important;
  align-items: center;
  justify-content: center;
  transition: all 0.25s ease;
  position: absolute;
  top: 44%;
  transform: translateY(-50%);
  cursor: pointer;
}
.category-carousel-slider-active .slick-prev {
  left: -20px;
}
.category-carousel-slider-active .slick-next {
  right: -20px;
}
.category-carousel-slider-active .slick-prev:hover,
.category-carousel-slider-active .slick-next:hover {
  background: #0f4a29;
  color: #ffffff;
  border-color: #0f4a29;
  box-shadow: 0 6px 18px rgba(15, 74, 41, 0.28);
}
@media (max-width: 767px) {
  .category-section-title {
    font-size: 24px;
  }
  .category-circle-thumb {
    width: 100px;
    height: 100px;
    padding: 14px;
  }
  .category-item-card {
    width: 105px;
  }
  .category-title-text {
    font-size: 13px;
    margin-top: 10px;
  }
  .category-carousel-slider-active .slick-prev {
    left: -10px;
  }
  .category-carousel-slider-active .slick-next {
    right: -10px;
  }
}

/* ==========================================================================
   BEST SELLERS SECTION REDESIGN (Matching Reference Screenshot)
   ========================================================================== */
.bestsellers-section {
  background-color: #fafbfd;
  padding: 60px 0;
}
.bestsellers-header-wrap {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  margin-bottom: 32px;
}
.bestsellers-section-title {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 32px;
  font-weight: 700;
  color: #111827;
  margin: 0 0 4px 0;
  letter-spacing: -0.3px;
}
.bestsellers-section-subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  color: #64748b;
  margin: 0;
  font-weight: 400;
}
.bestsellers-view-all-link {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: #0f4a29;
  text-decoration: none !important;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.25s ease;
}
.bestsellers-view-all-link i {
  font-size: 13px;
  transition: transform 0.25s ease;
}
.bestsellers-view-all-link:hover {
  color: #09331b;
}
.bestsellers-view-all-link:hover i {
  transform: translateX(4px);
}
.bestsellers-carousel-active {
  position: relative;
  margin: 0 -10px;
}
.bestsellers-carousel-active .slick-list {
  padding: 16px 0 !important;
  overflow: hidden;
}
.bestseller-card-item {
  padding: 0 10px;
}
.bestseller-glass-card {
  background: #ffffff;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  padding: 16px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
  transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  flex-direction: column;
  height: 100%;
  position: relative;
}
.bestseller-glass-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 16px 32px rgba(15, 74, 41, 0.12);
  border-color: rgba(15, 74, 41, 0.25);
}
.bestseller-img-box {
  background: transparent !important;
  border-radius: 8px;
  height: 210px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 !important;
  position: relative;
  overflow: hidden;
  margin-bottom: 16px !important;
}
.bestseller-img-box img {
  max-height: 100%;
  max-width: 100%;
  object-fit: contain;
  transition: transform 0.35s ease;
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.06));
}
.bestseller-glass-card:hover .bestseller-img-box img {
  transform: scale(1.08);
}
.bestseller-action-buttons {
  position: absolute;
  top: 10px;
  right: 10px;
  display: flex;
  flex-direction: column;
  gap: 6px;
  opacity: 0;
  transform: translateX(10px);
  transition: all 0.3s ease;
}
.bestseller-glass-card:hover .bestseller-action-buttons {
  opacity: 1;
  transform: translateX(0);
}
.bestseller-action-btn {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: #ffffff;
  color: #0f4a29;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  text-decoration: none !important;
  transition: all 0.2s ease;
}
.bestseller-action-btn:hover {
  background: #0f4a29;
  color: #ffffff;
}
.bestseller-content-box {
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}
.bestseller-title {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: #1e293b;
  margin: 0 0 8px 0;
  line-height: 1.3;
  display: -webkit-box;
  -webkit-line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.bestseller-title a {
  color: #1e293b;
  text-decoration: none !important;
  transition: color 0.2s ease;
}
.bestseller-title a:hover {
  color: #0f4a29;
}
.bestseller-rating-row {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-bottom: 12px;
}
.bestseller-stars {
  color: #cbd5e1;
  font-size: 12px;
  display: flex;
  gap: 2px;
}
.bestseller-stars .fa-star.active {
  color: #f59e0b;
}
.bestseller-rating-count {
  font-family: 'Inter', sans-serif;
  font-size: 12px;
  color: #64748b;
  font-weight: 500;
}
.bestseller-price-row {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 16px;
  margin-top: auto;
}
.bestseller-price {
  font-family: 'Inter', sans-serif;
  font-size: 18px;
  font-weight: 800;
  color: #0f4a29;
}
.bestseller-old-price {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  color: #94a3b8;
  text-decoration: line-through;
}
.bestseller-discount-badge {
  font-family: 'Inter', sans-serif;
  font-size: 11px;
  font-weight: 700;
  color: #dc2626;
  background: #fef2f2;
  border: 1px solid #fee2e2;
  padding: 2px 7px;
  border-radius: 4px;
}
.bestseller-add-cart-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px !important;
  width: 100%;
  padding: 10px 16px;
  background-color: #0f4a29;
  color: #ffffff !important;
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 700;
  border-radius: 6px;
  border: none;
  text-decoration: none !important;
  transition: all 0.25s ease;
  box-shadow: 0 4px 10px rgba(15, 74, 41, 0.2);
}
.bestseller-add-cart-btn i {
  margin-left: 4px;
}
.bestseller-add-cart-btn:hover {
  background-color: #09331b;
  box-shadow: 0 6px 16px rgba(15, 74, 41, 0.35);
  transform: translateY(-2px);
}
.bestsellers-carousel-active .slick-prev,
.bestsellers-carousel-active .slick-next {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  color: #0f4a29;
  font-size: 16px;
  z-index: 10;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
  display: flex !important;
  align-items: center;
  justify-content: center;
  transition: all 0.25s ease;
  position: absolute;
  top: 45%;
  transform: translateY(-50%);
  cursor: pointer;
}
.bestsellers-carousel-active .slick-prev {
  left: -20px;
}
.bestsellers-carousel-active .slick-next {
  right: -20px;
}
.bestsellers-carousel-active .slick-prev:hover,
.bestsellers-carousel-active .slick-next:hover {
  background: #0f4a29;
  color: #ffffff;
  border-color: #0f4a29;
  box-shadow: 0 6px 18px rgba(15, 74, 41, 0.28);
}
.bestseller-card-top-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 8px;
}
.bestseller-badge-pill {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  background: rgba(15, 74, 41, 0.08);
  color: #0f4a29;
  font-family: 'Inter', sans-serif;
  font-size: 11px;
  font-weight: 700;
  padding: 3px 10px;
  border-radius: 20px;
  border: 1px solid rgba(15, 74, 41, 0.15);
  letter-spacing: 0.2px;
}
.bestseller-badge-pill i {
  color: #eab308;
  font-size: 11px;
}
.bestseller-card-item.float-up .bestseller-glass-card {
  transform: translateY(-4px);
}
.bestseller-card-item.float-down .bestseller-glass-card {
  transform: translateY(4px);
}
.bestseller-card-item.float-up .bestseller-glass-card:hover,
.bestseller-card-item.float-down .bestseller-glass-card:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 20px 40px rgba(15, 74, 41, 0.16);
  border-color: rgba(15, 74, 41, 0.35);
}
@media (max-width: 767px) {
  .bestsellers-section-title {
    font-size: 24px;
  }
  .bestsellers-carousel-active .slick-prev {
    left: -10px;
  }
  .bestsellers-carousel-active .slick-next {
    right: -10px;
  }
}

/* ==========================================================================
   WHAT OUR CUSTOMERS SAY & INSTAGRAM SECTIONS (Matching Reference Screenshot)
   ========================================================================== */
.customer-reviews-section {
  background-color: #ffffff;
  padding: 55px 0 45px 0;
  border-top: 1px solid #f1f5f9;
}
.customer-reviews-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 28px;
}
.customer-reviews-title-box h2 {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 30px;
  font-weight: 700;
  color: #111827;
  margin: 0 0 4px 0;
  letter-spacing: -0.3px;
}
.customer-reviews-title-box p {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  color: #6b7280;
  margin: 0;
}
.customer-reviews-view-all {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: #0f4a29;
  text-decoration: none !important;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: all 0.2s ease;
}
.customer-reviews-view-all:hover {
  color: #09331b;
}
.customer-reviews-view-all i {
  font-size: 13px;
  transition: transform 0.2s ease;
}
.customer-reviews-view-all:hover i {
  transform: translateX(3px);
}
.customer-review-card {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 22px 24px;
  height: 100%;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
  transition: all 0.3s ease;
}
.customer-review-card:hover {
  border-color: rgba(15, 74, 41, 0.3);
  box-shadow: 0 8px 24px rgba(15, 74, 41, 0.08);
  transform: translateY(-3px);
}
.customer-review-header {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 12px;
}
.customer-avatar-circle {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: #d1d5db;
  color: #374151;
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 17px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  text-transform: uppercase;
}
.customer-avatar-img {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  object-fit: cover;
  flex-shrink: 0;
}
.customer-info-box {
  display: flex;
  flex-direction: column;
}
.customer-name {
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 15px;
  color: #111827;
  line-height: 1.2;
  margin-bottom: 4px;
}
.customer-stars {
  display: flex;
  gap: 3px;
  color: #f59e0b;
  font-size: 13px;
}
.customer-review-text {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  line-height: 1.55;
  color: #4b5563;
  margin: 0;
  font-style: normal;
}

/* Instagram Section */
.instagram-section {
  background-color: #ffffff;
  padding: 30px 0 60px 0;
}
.instagram-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
}
.instagram-title-box h2 {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 30px;
  font-weight: 700;
  color: #111827;
  margin: 0 0 4px 0;
  letter-spacing: -0.3px;
}
.instagram-title-box p {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  color: #6b7280;
  margin: 0;
}
.instagram-follow-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background-color: #0f4a29;
  color: #ffffff !important;
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 600;
  padding: 10px 22px;
  border-radius: 8px;
  text-decoration: none !important;
  transition: all 0.25s ease;
  box-shadow: 0 4px 12px rgba(15, 74, 41, 0.15);
}
.instagram-follow-btn:hover {
  background-color: #09331b;
  box-shadow: 0 6px 18px rgba(15, 74, 41, 0.25);
  transform: translateY(-2px);
}
.instagram-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 14px;
}
.instagram-item {
  position: relative;
  border-radius: 12px;
  overflow: hidden;
  aspect-ratio: 1 / 1;
  background: #f3f4f6;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}
.instagram-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.35s ease;
}
.instagram-item:hover img {
  transform: scale(1.08);
}
.instagram-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(15, 74, 41, 0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #ffffff;
  font-size: 22px;
  opacity: 0;
  transition: opacity 0.25s ease;
}
.instagram-item:hover .instagram-overlay {
  opacity: 1;
}

@media (max-width: 1200px) {
  .instagram-grid {
    grid-template-columns: repeat(5, 1fr);
  }
}
@media (max-width: 991px) {
  .instagram-grid {
    grid-template-columns: repeat(4, 1fr);
  }
}
@media (max-width: 767px) {
  .customer-reviews-header, .instagram-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
  }
  .instagram-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
  }
}

/* ==========================================================================
   THIRD PARTY & PRODUCT MANUFACTURING SECTION (Left Image + Right Content)
   ========================================================================== */
.manufacturing-home-section {
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  padding: 65px 0;
  border-top: 1px solid #e2e8f0;
  border-bottom: 1px solid #e2e8f0;
  position: relative;
  overflow: hidden;
}
.manufacturing-img-container {
  position: relative;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 20px 45px rgba(15, 74, 41, 0.14);
  border: 1px solid #cbd5e1;
  background: #ffffff;
  min-height: 380px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.manufacturing-hero-img {
  width: 100%;
  height: 100%;
  min-height: 380px;
  object-fit: cover;
  display: block;
  transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
.manufacturing-img-container:hover .manufacturing-hero-img {
  transform: scale(1.04);
}
.manufacturing-floating-badge-bar {
  display: flex;
  gap: 12px;
  margin-top: 16px;
}
.manufacturing-badge-chip {
  flex: 1;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 14px;
  padding: 12px 16px;
  display: flex;
  align-items: center;
  gap: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
  transition: all 0.25s ease;
}
.manufacturing-badge-chip:hover {
  transform: translateY(-2px);
  border-color: #0f4a29;
  box-shadow: 0 8px 20px rgba(15, 74, 41, 0.1);
}
.manufacturing-badge-chip .chip-icon {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: #0f4a29;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 15px;
  flex-shrink: 0;
}
.manufacturing-badge-chip .chip-text .title {
  display: block;
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 13.5px;
  color: #0f172a;
  line-height: 1.25;
}
.manufacturing-badge-chip .chip-text .sub {
  display: block;
  font-family: 'Inter', sans-serif;
  font-size: 12px;
  color: #0f4a29;
  font-weight: 600;
}

.manufacturing-eyebrow-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(15, 74, 41, 0.08);
  color: #0f4a29;
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 700;
  padding: 6px 18px;
  border-radius: 30px;
  border: 1px solid rgba(15, 74, 41, 0.18);
  margin-bottom: 16px;
  letter-spacing: 0.2px;
}
.manufacturing-main-title {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 34px;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 16px 0;
  line-height: 1.25;
  letter-spacing: -0.3px;
}
.manufacturing-lead-desc {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  line-height: 1.65;
  color: #475569;
  margin-bottom: 24px;
}
.manufacturing-features-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
  margin-bottom: 28px;
}
.manufacturing-feature-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  background: #ffffff;
  padding: 16px 18px;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 2px 6px rgba(0,0,0,0.02);
  transition: all 0.25s ease;
}
.manufacturing-feature-item:hover {
  border-color: rgba(15, 74, 41, 0.3);
  box-shadow: 0 6px 16px rgba(15, 74, 41, 0.08);
  transform: translateY(-2px);
}
.manufacturing-feature-item .feature-icon-box {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: rgba(15, 74, 41, 0.1);
  color: #0f4a29;
  font-size: 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  margin-top: 2px;
}
.manufacturing-feature-item h5 {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 700;
  color: #1e293b;
  margin: 0 0 4px 0;
}
.manufacturing-feature-item p {
  font-family: 'Inter', sans-serif;
  font-size: 12.5px;
  color: #64748b;
  margin: 0;
  line-height: 1.45;
}
.manufacturing-stats-container {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  background: #ffffff;
  border-radius: 14px;
  padding: 20px 16px;
  border: 1px solid #cbd5e1;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
  margin-bottom: 28px;
}
.stat-counter-block {
  text-align: center;
  border-right: 1px dashed #cbd5e1;
}
.stat-counter-block:last-child {
  border-right: none;
}
.stat-counter-block .stat-number {
  display: block;
  font-family: 'Inter', sans-serif;
  font-size: 28px;
  font-weight: 800;
  color: #0f4a29;
  line-height: 1;
  margin-bottom: 4px;
}
.stat-counter-block .stat-label {
  display: block;
  font-family: 'Inter', sans-serif;
  font-size: 12px;
  font-weight: 600;
  color: #64748b;
}
.manufacturing-actions-wrap {
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
}
.btn-manufacturing-primary {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background-color: #0f4a29;
  color: #ffffff !important;
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 700;
  padding: 12px 26px;
  border-radius: 8px;
  text-decoration: none !important;
  transition: all 0.25s ease;
  box-shadow: 0 4px 14px rgba(15, 74, 41, 0.2);
}
.btn-manufacturing-primary:hover {
  background-color: #09331b;
  transform: translateY(-2px);
  box-shadow: 0 8px 22px rgba(15, 74, 41, 0.32);
}
.btn-manufacturing-secondary {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background-color: #ffffff;
  color: #0f4a29 !important;
  border: 1.5px solid #0f4a29;
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 700;
  padding: 11px 24px;
  border-radius: 8px;
  text-decoration: none !important;
  transition: all 0.25s ease;
}
.btn-manufacturing-secondary:hover {
  background-color: #0f4a29;
  color: #ffffff !important;
  transform: translateY(-2px);
}

@media (max-width: 991px) {
  .manufacturing-features-grid {
    grid-template-columns: 1fr;
  }
  .manufacturing-stats-container {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }
  .stat-counter-block:nth-child(2) {
    border-right: none;
  }
  .manufacturing-badge-chip {
    padding: 10px 12px;
  }
}
@media (max-width: 575px) {
  .manufacturing-main-title {
    font-size: 26px;
  }
  .manufacturing-stats-container {
    grid-template-columns: 1fr;
  }
  .stat-counter-block {
    border-right: none;
    border-bottom: 1px dashed #cbd5e1;
    padding-bottom: 12px;
  }
  .stat-counter-block:last-child {
    border-bottom: none;
  }
  .manufacturing-floating-badge-bar {
    flex-direction: column;
  }
}

/* ==========================================================================
   REDESIGNED USER FOOTER SECTION (Matching Reference Screenshot)
   ========================================================================== */
.footer-section-redesign {
  background-color: #0f4a29;
  color: #ffffff;
  position: relative;
  font-family: 'Inter', sans-serif;
}
.footer-top-main {
  padding: 50px 0 45px 0;
}
.footer-brand-logo-box {
  margin-bottom: 14px;
}
.footer-brand-logo-box img {
  max-width: 165px;
  height: auto;
  background: #ffffff;
  padding: 7px 12px;
  border-radius: 8px;
  display: inline-block;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  transition: transform 0.25s ease;
}
.footer-brand-logo-box img:hover {
  transform: translateY(-2px);
}
.footer-brand-title {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 700;
  color: #ffffff;
  letter-spacing: 0.5px;
  margin: 0 0 2px 0;
}
.footer-brand-subtitle {
  font-family: 'Playfair Display', serif;
  font-size: 12px;
  color: #d1e5d9;
  letter-spacing: 1px;
  text-transform: uppercase;
}
.footer-tagline-text {
  font-size: 13px;
  color: #d1e5d9;
  margin-top: 8px;
  font-style: italic;
}

.footer-col-title {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: #ffffff;
  margin-bottom: 18px;
  position: relative;
  letter-spacing: 0.2px;
}
.footer-links-list {
  list-style: none;
  padding: 0;
  margin: 0;
}
.footer-links-list li {
  margin-bottom: 9px;
}
.footer-links-list li a {
  color: #d1e5d9 !important;
  font-size: 13.5px;
  text-decoration: none !important;
  transition: all 0.2s ease;
  display: inline-block;
}
.footer-links-list li a:hover {
  color: #f59e0b !important;
  transform: translateX(3px);
}

.footer-contact-info-list {
  list-style: none;
  padding: 0;
  margin: 0 0 16px 0;
}
.footer-contact-info-list li {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  color: #d1e5d9;
  font-size: 13px;
  margin-bottom: 10px;
  line-height: 1.4;
}
.footer-contact-info-list li i {
  color: #ffffff;
  font-size: 14px;
  margin-top: 3px;
  flex-shrink: 0;
}
.footer-contact-info-list li a {
  color: #d1e5d9 !important;
  text-decoration: none !important;
}
.footer-contact-info-list li a:hover {
  color: #f59e0b !important;
}

.footer-social-icons-row {
  display: flex;
  align-items: center;
  gap: 10px;
}
.footer-social-btn {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.15);
  color: #ffffff !important;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  text-decoration: none !important;
  transition: all 0.25s ease;
}
.footer-social-btn:hover {
  background: #f59e0b;
  color: #0f172a !important;
  transform: translateY(-2px);
}

/* Scroll to top button fix */
#scrollUp {
  position: fixed !important;
  bottom: 24px !important;
  right: 24px !important;
  width: 48px !important;
  height: 48px !important;
  line-height: 48px !important;
  background-color: #ffffff !important;
  color: #0f4a29 !important;
  border: 1.5px solid #0f4a29 !important;
  border-radius: 50% !important;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15) !important;
  z-index: 9998 !important;
  transition: all 0.3s ease !important;
}
#scrollUp i {
  line-height: 45px !important;
  color: #0f4a29 !important;
  font-size: 18px !important;
}
#scrollUp:hover {
  background-color: #0f4a29 !important;
  border-color: #0f4a29 !important;
  box-shadow: 0 6px 20px rgba(15, 74, 41, 0.3) !important;
}
#scrollUp:hover i {
  color: #ffffff !important;
}

/* Floating WhatsApp Badge Button */
.floating-whatsapp-widget {
  position: fixed !important;
  bottom: 84px !important;
  right: 24px !important;
  width: 48px !important;
  height: 48px !important;
  border-radius: 50% !important;
  background-color: #25d366 !important;
  color: #ffffff !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  font-size: 26px !important;
  box-shadow: 0 6px 18px rgba(37, 211, 102, 0.4) !important;
  z-index: 9999 !important;
  text-decoration: none !important;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}
.floating-whatsapp-widget:hover {
  transform: scale(1.1) !important;
  background-color: #128c7e !important;
  box-shadow: 0 10px 24px rgba(37, 211, 102, 0.6) !important;
}

/* Sub-Footer Bottom Bar */
.footer-bottom-subbar {
  background-color: #f4f5f7;
  color: #475569;
  padding: 14px 0;
  font-size: 13px;
  border-top: 1px solid #e2e8f0;
}
.footer-bottom-flex {
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.footer-bottom-left {
  color: #64748b;
  margin: 0;
}
.footer-bottom-right {
  color: #64748b;
  margin: 0;
  font-weight: 500;
}

@media (max-width: 991px) {
  .footer-top-main .row > div {
    margin-bottom: 24px;
  }
}
@media (max-width: 767px) {
  .footer-bottom-flex {
    flex-direction: column;
    text-align: center;
    gap: 8px;
  }
}

/* ==========================================================================
   VENUS PRODUCTS 2026 MODERN ANIMATION & PREMIUM UI DESIGN SYSTEM
   ========================================================================== */

/* 1. Global Page Loader Overlay */
#vp-page-loader {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: #ffffff;
  z-index: 999999;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  transition: opacity 0.5s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.5s ease;
}
#vp-page-loader.loaded {
  opacity: 0;
  visibility: hidden;
  pointer-events: none;
}
.vp-loader-content {
  text-align: center;
}
.vp-loader-logo {
  width: 130px;
  height: auto;
  margin-bottom: 20px;
  animation: vpPulseLogo 1.5s infinite ease-in-out;
}
.vp-loader-spinner-ring {
  width: 48px;
  height: 48px;
  border: 3px solid rgba(15, 74, 41, 0.12);
  border-top-color: #0f4a29;
  border-right-color: #f59e0b;
  border-radius: 50%;
  animation: vpSpin 0.9s linear infinite;
  margin: 0 auto 14px auto;
}
.vp-loader-text {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: #0f4a29;
}

@keyframes vpPulseLogo {
  0%, 100% { transform: scale(1); filter: drop-shadow(0 0 0px rgba(15,74,41,0)); }
  50% { transform: scale(1.06); filter: drop-shadow(0 8px 20px rgba(15,74,41,0.25)); }
}
@keyframes vpSpin {
  to { transform: rotate(360deg); }
}

/* 2. Global IntersectionObserver Scroll Reveal System */
[data-reveal] {
  opacity: 0;
  will-change: transform, opacity, filter;
  transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), 
              transform 0.8s cubic-bezier(0.16, 1, 0.3, 1), 
              filter 0.8s ease;
}
[data-reveal="fade-up"] {
  transform: translateY(35px);
}
[data-reveal="fade-down"] {
  transform: translateY(-35px);
}
[data-reveal="fade-left"] {
  transform: translateX(45px);
}
[data-reveal="fade-right"] {
  transform: translateX(-45px);
}
[data-reveal="scale-up"] {
  transform: scale(0.92);
}
[data-reveal="blur-in"] {
  filter: blur(12px);
  transform: translateY(20px);
}

[data-reveal].revealed {
  opacity: 1;
  transform: translateY(0) translateX(0) scale(1);
  filter: blur(0);
}

/* 3. Sticky Glassmorphism Header Effects */
.vp-nav-bar.vp-header-scrolled,
.desktop-header.vp-header-scrolled .vp-nav-bar {
  position: fixed !important;
  top: 0 !important;
  left: 0 !important;
  width: 100% !important;
  z-index: 9999 !important;
  background: rgba(255, 255, 255, 0.88) !important;
  backdrop-filter: blur(18px) saturate(180%) !important;
  -webkit-backdrop-filter: blur(18px) saturate(180%) !important;
  box-shadow: 0 10px 30px rgba(15, 74, 41, 0.08), 0 1px 0 rgba(15, 74, 41, 0.06) !important;
  animation: vpSlideDownNav 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes vpSlideDownNav {
  from { transform: translateY(-100%); }
  to { transform: translateY(0); }
}

/* 4. Ambient Floating Orbs & Background Particles */
.vp-hero-ambient-wrap {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  overflow: hidden;
  pointer-events: none;
  z-index: 2;
}
.vp-ambient-orb-1 {
  position: absolute;
  top: -10%;
  left: -5%;
  width: 380px;
  height: 380px;
  background: radial-gradient(circle, rgba(15, 74, 41, 0.14) 0%, rgba(245, 158, 11, 0.08) 50%, rgba(255,255,255,0) 70%);
  border-radius: 50%;
  filter: blur(40px);
  animation: vpOrbFloat 14s infinite ease-in-out alternate;
}
.vp-ambient-orb-2 {
  position: absolute;
  bottom: -15%;
  right: -5%;
  width: 450px;
  height: 450px;
  background: radial-gradient(circle, rgba(245, 158, 11, 0.16) 0%, rgba(15, 74, 41, 0.06) 50%, rgba(255,255,255,0) 70%);
  border-radius: 50%;
  filter: blur(50px);
  animation: vpOrbFloat 18s infinite ease-in-out alternate-reverse;
}
@keyframes vpOrbFloat {
  0% { transform: translate(0, 0) scale(1); }
  50% { transform: translate(40px, -30px) scale(1.12); }
  100% { transform: translate(-30px, 40px) scale(0.95); }
}

/* 5. Modern Pill Badges & Glowing Typography */
.vp-eyebrow-pill {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 16px;
  border-radius: 30px;
  background: rgba(15, 74, 41, 0.07);
  border: 1px solid rgba(15, 74, 41, 0.15);
  color: #0f4a29;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 16px;
  box-shadow: 0 2px 10px rgba(15, 74, 41, 0.05);
}
.vp-eyebrow-pill i {
  color: #f59e0b;
  font-size: 14px;
}
.hero-title-animated {
  background: linear-gradient(135deg, #0f4a29 0%, #166534 50%, #d97706 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  display: inline-block;
}

/* 6. Modern Glass Cards & Micro Hover Interactions */
.vp-glass-card,
.bestseller-glass-card,
.customer-review-card,
.category-item-card {
  position: relative;
  background: rgba(255, 255, 255, 0.92);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(15, 74, 41, 0.12);
  border-radius: 16px;
  transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
  overflow: hidden;
}
.vp-glass-card:hover,
.bestseller-glass-card:hover,
.customer-review-card:hover {
  transform: translateY(-8px) scale(1.01);
  border-color: rgba(15, 74, 41, 0.3);
  box-shadow: 0 16px 36px rgba(15, 74, 41, 0.12), 0 0 20px rgba(245, 158, 11, 0.15);
}

/* Product Card Actions Glow Overlay */
.bestseller-img-box {
  position: relative;
  overflow: hidden;
  border-radius: 14px 14px 0 0;
}
.bestseller-img-box img {
  transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}
.bestseller-glass-card:hover .bestseller-img-box img {
  transform: scale(1.08) rotate(-0.5deg);
}
.bestseller-action-btn {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: #ffffff;
  color: #0f4a29;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  text-decoration: none !important;
}
.bestseller-action-btn:hover {
  background: #0f4a29;
  color: #ffffff !important;
  transform: scale(1.15);
}



/* 7. Button Hover Micro-Interactions */
.hero-btn-primary,
.bestseller-add-cart-btn,
.btn-manufacturing-primary {
  position: relative;
  overflow: hidden;
  transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
}
.hero-btn-primary::after,
.bestseller-add-cart-btn::after,
.btn-manufacturing-primary::after {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: linear-gradient(60deg, transparent, rgba(255, 255, 255, 0.25), transparent);
  transform: rotate(30deg) translateX(-100%);
  transition: transform 0.6s ease;
}
.hero-btn-primary:hover::after,
.bestseller-add-cart-btn:hover::after,
.btn-manufacturing-primary:hover::after {
  transform: rotate(30deg) translateX(100%);
}

.hero-btn-primary i,
.bestseller-add-cart-btn i,
.btn-manufacturing-primary i {
  transition: transform 0.25s ease;
}
.hero-btn-primary:hover i,
.bestseller-add-cart-btn:hover i,
.btn-manufacturing-primary:hover i {
  transform: translateX(5px);
}

/* 8. Floating Live WhatsApp Pulse Ripple Animation */
.floating-whatsapp-widget::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background: rgba(37, 211, 102, 0.5);
  z-index: -1;
  animation: vpPulseRipple 2s infinite ease-out;
}
@keyframes vpPulseRipple {
  0% { transform: scale(1); opacity: 0.8; }
  100% { transform: scale(1.7); opacity: 0; }
}

/* 9. Floating Back to Top Button Styling */
#vp-back-to-top {
  position: fixed;
  bottom: 24px;
  right: 24px;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: #ffffff;
  color: #0f4a29;
  border: 1.5px solid #0f4a29;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  box-shadow: 0 6px 20px rgba(15, 74, 41, 0.15);
  z-index: 9998;
  cursor: pointer;
  opacity: 0;
  visibility: hidden;
  transform: translateY(15px);
  transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}
#vp-back-to-top.visible {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}
#vp-back-to-top:hover {
  background: #0f4a29;
  color: #ffffff;
  transform: translateY(-4px);
  box-shadow: 0 10px 25px rgba(15, 74, 41, 0.3);
}

/* 10. Reduced Motion Media Query */
@media (prefers-reduced-motion: reduce) {
  [data-reveal],
  .vp-ambient-orb-1,
  .vp-ambient-orb-2,
  .category-circle-thumb,
  .bestseller-img-box img {
    animation: none !important;
    transition: none !important;
    transform: none !important;
    opacity: 1 !important;
    filter: none !important;
  }
}

/* ==========================================================================
   PRODUCT LISTING & SHOP PAGES MODERNIZATION SYSTEM (2026 UI)
   ========================================================================== */

/* 1. Modern Breadcrumb Hero Banner */
.vp-shop-hero-banner {
  position: relative;
  background: linear-gradient(135deg, #f6faf7 0%, #edf5ef 50%, #fdfbf7 100%);
  padding: 48px 0;
  border-bottom: 1px solid #e2e8f0;
  overflow: hidden;
  margin-bottom: 40px;
}
.vp-shop-hero-title {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 38px;
  font-weight: 800;
  color: #0f4a29;
  line-height: 1.25;
  margin-bottom: 10px;
  letter-spacing: -0.5px;
}
.vp-shop-breadcrumb-list {
  display: flex;
  align-items: center;
  gap: 8px;
  list-style: none;
  padding: 0;
  margin: 0;
  font-size: 14px;
  font-weight: 500;
}
.vp-shop-breadcrumb-list a {
  color: #64748b;
  text-decoration: none !important;
  transition: color 0.2s ease;
}
.vp-shop-breadcrumb-list a:hover {
  color: #0f4a29;
}
.vp-shop-breadcrumb-list .sep {
  color: #cbd5e1;
}
.vp-shop-breadcrumb-list .active {
  color: #0f4a29;
  font-weight: 700;
}

/* 2. Modern Sidebar Widgets */
.vp-sidebar-card {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1.5px solid #e2e8f0;
  border-radius: 18px;
  padding: 22px 20px;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
  margin-bottom: 30px;
  transition: all 0.3s ease;
}
.vp-sidebar-card:hover {
  border-color: rgba(15, 74, 41, 0.25);
  box-shadow: 0 10px 28px rgba(15, 74, 41, 0.08);
}
.vp-sidebar-title {
  font-family: 'Playfair Display', serif;
  font-size: 20px;
  font-weight: 700;
  color: #0f4a29;
  padding-bottom: 12px;
  margin-bottom: 18px;
  border-bottom: 2px solid #0f4a29;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.vp-sidebar-cat-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.vp-sidebar-cat-item a {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 14px;
  border-radius: 10px;
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: #334155 !important;
  text-decoration: none !important;
  background: transparent;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}
.vp-sidebar-cat-item a:hover,
.vp-sidebar-cat-item.active a {
  background: rgba(15, 74, 41, 0.08);
  color: #0f4a29 !important;
  transform: translateX(4px);
}
.vp-sidebar-cat-item a i {
  font-size: 12px;
  transition: transform 0.2s ease;
  color: #94a3b8;
}
.vp-sidebar-cat-item a:hover i {
  transform: translateX(3px);
  color: #0f4a29;
}

/* 3. Modern Product Grid & Card Refinements */
.vp-product-grid-card {
  background: #ffffff;
  border: 1.5px solid #e2e8f0;
  border-radius: 18px;
  overflow: hidden;
  transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
  height: 100%;
  display: flex;
  flex-direction: column;
}
.vp-product-grid-card:hover {
  transform: translateY(-8px);
  border-color: rgba(15, 74, 41, 0.3);
  box-shadow: 0 16px 36px rgba(15, 74, 41, 0.12), 0 0 20px rgba(245, 158, 11, 0.15);
}
.vp-product-img-wrap {
  position: relative;
  height: 220px;
  background: #fafafa;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
}
.vp-product-img-wrap img {
  max-width: 90%;
  max-height: 90%;
  object-fit: contain;
  transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.06));
}
.vp-product-grid-card:hover .vp-product-img-wrap img {
  transform: scale(1.09);
}
.vp-product-card-body {
  padding: 20px;
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}
.vp-product-cat-tag {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  color: #f59e0b;
  margin-bottom: 6px;
}
.vp-product-card-title {
  font-family: 'Inter', sans-serif;
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
  line-height: 1.35;
  margin-bottom: 10px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-decoration: none !important;
  transition: color 0.2s ease;
}
.vp-product-card-title a {
  color: #0f172a !important;
  text-decoration: none !important;
  transition: color 0.2s ease;
}
.vp-product-card-title a:hover {
  color: #0f4a29 !important;
}
.vp-product-price-box {
  margin-top: auto;
  padding-top: 12px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.vp-product-price {
  font-size: 18px;
  font-weight: 800;
  color: #0f4a29;
}

/* Pagination Overrides */
.page-pagination-numbers {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  list-style: none;
  padding: 0;
  margin: 30px 0 0 0;
}
.page-pagination-numbers li a,
.page-pagination-numbers li span {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background: #ffffff;
  border: 1.5px solid #cbd5e1;
  color: #0f4a29;
  font-weight: 700;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none !important;
  transition: all 0.25s ease;
}
.page-pagination-numbers li a:hover,
.page-pagination-numbers li .current {
  background: #0f4a29 !important;
  color: #ffffff !important;
  border-color: #0f4a29 !important;
  box-shadow: 0 4px 14px rgba(15, 74, 41, 0.25);
}

/* Fix product grid card spacing & gaps */
.archive-products {
  margin-left: -12px !important;
  margin-right: -12px !important;
  border: none !important;
}
.archive-products [class*="col-"] {
  padding-left: 12px !important;
  padding-right: 12px !important;
  margin-bottom: 24px !important;
  border: none !important;
}
.archive-products .bestseller-glass-card {
  margin-bottom: 0 !important;
}

/* ==========================================================================
   OUR PRODUCTS PAGE MODERNISED STYLING
   ========================================================================== */
.vp-our-products-hero {
  background: linear-gradient(135deg, #062b16 0%, #0f4a29 50%, #176839 100%);
  padding: 55px 0 45px 0;
  position: relative;
  overflow: hidden;
  color: #ffffff;
  margin-bottom: 10px;
}
.vp-our-products-hero::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, rgba(245, 158, 11, 0.18) 0%, rgba(245, 158, 11, 0) 70%);
  border-radius: 50%;
  pointer-events: none;
}
.vp-our-products-hero .page-title {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 38px;
  font-weight: 800;
  color: #ffffff;
  margin-bottom: 8px;
  letter-spacing: -0.5px;
}
.vp-our-products-hero .hero-subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  color: #a7f3d0;
  max-width: 600px;
  margin: 0 auto 18px auto;
  line-height: 1.5;
}
.vp-our-products-hero .breadcrumb-page-list {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  list-style: none;
  padding: 0;
  margin: 0;
  font-family: 'Inter', sans-serif;
  font-size: 14px;
}
.vp-our-products-hero .breadcrumb-item a {
  color: rgba(255, 255, 255, 0.75);
  text-decoration: none;
  transition: color 0.2s ease;
}
.vp-our-products-hero .breadcrumb-item a:hover {
  color: #ffffff;
}
.vp-our-products-hero .breadcrumb-item.active {
  color: #f59e0b;
  font-weight: 600;
}
.vp-our-products-hero .breadcrumb-item + .breadcrumb-item::before {
  content: '/';
  color: rgba(255, 255, 255, 0.4);
  margin-right: 8px;
}

/* Category Feature Card (Left Column) */
.vp-category-feature-card {
  background: linear-gradient(145deg, #0f4a29 0%, #186e3c 100%);
  border-radius: 16px;
  padding: 32px 20px;
  min-height: 380px;
  height: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  position: relative;
  overflow: hidden;
  box-shadow: 0 12px 30px rgba(15, 74, 41, 0.22);
  border: 1px solid rgba(255, 255, 255, 0.15);
  transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.vp-category-feature-card::before {
  content: '';
  position: absolute;
  top: -40px;
  right: -40px;
  width: 140px;
  height: 140px;
  background: rgba(255, 255, 255, 0.08);
  border-radius: 50%;
  pointer-events: none;
}
.vp-category-feature-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 40px rgba(15, 74, 41, 0.32);
  border-color: rgba(245, 158, 11, 0.4);
}
.vp-category-badge-icon {
  width: 54px;
  height: 54px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(8px);
  color: #f59e0b;
  font-size: 22px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 16px;
  border: 1px solid rgba(255, 255, 255, 0.25);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.vp-category-feature-card .cat-title {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 26px;
  font-weight: 800;
  color: #ffffff;
  margin-bottom: 6px;
  line-height: 1.25;
}
.vp-category-feature-card .cat-desc {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  color: #a7f3d0;
  margin-bottom: 22px;
  letter-spacing: 0.3px;
}
.vp-category-feature-card .vp-cat-btn {
  background: #ffffff;
  color: #0f4a29 !important;
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  font-weight: 700;
  padding: 10px 22px;
  border-radius: 30px;
  text-decoration: none !important;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
  transition: all 0.3s ease;
}
.vp-category-feature-card .vp-cat-btn:hover {
  background: #f59e0b;
  color: #ffffff !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
}
.vp-category-feature-card .vp-cat-btn i {
  transition: transform 0.25s ease;
}
.vp-category-feature-card .vp-cat-btn:hover i {
  transform: translateX(4px);
}

/* Section Title styling for Our Products Category blocks */
.vp-category-section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
  padding-bottom: 12px;
  border-bottom: 1px solid #f1f5f9;
}
.vp-category-section-header .sec-title {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 28px;
  font-weight: 700;
  color: #0f4a29;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 12px;
}
.vp-category-section-header .sec-title::before {
  content: '';
  display: inline-block;
  width: 4px;
  height: 26px;
  background: #f59e0b;
  border-radius: 4px;
}

/* Slick Slider Formatting for product-slider-active-4 */
.product-slider-active-4 {
  position: relative;
  margin: 0 -10px;
}
.product-slider-active-4 .slick-list {
  padding: 14px 0 !important;
  overflow: hidden;
}
.product-slider-active-4 .slick-slide {
  padding: 0 10px !important;
}
.product-slider-active-4 .slick-prev,
.product-slider-active-4 .slick-next {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  color: #0f4a29;
  font-size: 16px;
  z-index: 10;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
  display: flex !important;
  align-items: center;
  justify-content: center;
  transition: all 0.25s ease;
  position: absolute;
  top: 45%;
  transform: translateY(-50%);
  cursor: pointer;
}
.product-slider-active-4 .slick-prev {
  left: -20px;
}
.product-slider-active-4 .slick-next {
  right: -20px;
}
.product-slider-active-4 .slick-prev:hover,
.product-slider-active-4 .slick-next:hover {
  background: #0f4a29;
  color: #ffffff;
  border-color: #0f4a29;
  box-shadow: 0 6px 18px rgba(15, 74, 41, 0.3);
}
@media (max-width: 991px) {
  .product-slider-active-4 .slick-prev { left: -10px; }
  .product-slider-active-4 .slick-next { right: -10px; }
}

/* ==========================================================================
   FIX BACKGROUND BOX & LEGACY BORDER OVERRIDES
   ========================================================================== */
.product-border-box,
.product-border-box-two,
.single-product-item,
.single-product-item--three,
.single-product-item--four {
  border: none !important;
  background: transparent !important;
  box-shadow: none !important;
}
.single-product-item:after,
.single-product-item:before,
.single-product-item:hover:after,
.single-product-item:hover:before,
.product-border-box:after,
.product-border-box:before,
.product-border-box .slick-list .slick-slide:before,
.product-border-box .slick-list .slick-slide:after {
  display: none !important;
  content: none !important;
  border: none !important;
  background: transparent !important;
  width: 0 !important;
  height: 0 !important;
}

/* Ensure clean isolated glass card styling without outer boxes */
.bestseller-glass-card {
  background: #ffffff !important;
  border-radius: 14px !important;
  border: 1px solid #e2e8f0 !important;
  padding: 18px !important;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03) !important;
  transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
  display: flex !important;
  flex-direction: column !important;
  height: 100% !important;
  position: relative !important;
  z-index: 2 !important;
}
.bestseller-glass-card:hover {
  transform: translateY(-6px) !important;
  box-shadow: 0 16px 32px rgba(15, 74, 41, 0.12) !important;
  border-color: rgba(15, 74, 41, 0.25) !important;
}

/* ==========================================================================
   SPECIAL COMBO OFFERS SECTION (Matching Reference Screenshot)
   ========================================================================== */
.vp-combo-section {
  background: #ffffff;
  padding: 55px 0 45px 0;
  border-top: 1px solid #f1f5f9;
}
.vp-combo-header-wrap {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  margin-bottom: 28px;
}
.vp-combo-title-box h2 {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 30px;
  font-weight: 700;
  color: #111827;
  margin: 0 0 4px 0;
  letter-spacing: -0.3px;
}
.vp-combo-title-box p {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  color: #64748b;
  margin: 0;
}
.vp-combo-view-all {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: #0f4a29;
  text-decoration: none !important;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: all 0.25s ease;
}
.vp-combo-view-all:hover {
  color: #09331b;
}
.vp-combo-view-all i {
  font-size: 13px;
  transition: transform 0.25s ease;
}
.vp-combo-view-all:hover i {
  transform: translateX(4px);
}

/* Combo Card Styling */
.vp-combo-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 16px 18px;
  height: 100%;
  display: flex;
  align-items: center;
  gap: 16px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
  transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}
.vp-combo-card:hover {
  transform: translateY(-5px);
  border-color: rgba(15, 74, 41, 0.3);
  box-shadow: 0 14px 28px rgba(15, 74, 41, 0.1);
}

/* Combo Card Images Side-by-Side */
.vp-combo-img-box {
  width: 125px;
  height: 115px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: space-evenly;
  gap: 2px;
  background: #f8fafc;
  border-radius: 10px;
  padding: 6px;
  overflow: hidden;
  border: 1px solid #f1f5f9;
  position: relative;
}
.vp-combo-img-box img {
  max-height: 95%;
  max-width: 44%;
  object-fit: contain;
  transition: transform 0.3s ease;
  filter: drop-shadow(0 2px 4px rgba(0,0,0,0.06));
}
.vp-combo-plus-badge {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 800;
  color: #0f4a29;
  background: rgba(15, 74, 41, 0.1);
  width: 20px;
  height: 20px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.vp-combo-card:hover .vp-combo-img-box img {
  transform: scale(1.08);
}

/* Combo Card Content Right */
.vp-combo-content {
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}
.vp-combo-card-title {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 4px 0;
  line-height: 1.3;
}
.vp-combo-card-subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 12px;
  color: #64748b;
  margin: 0 0 10px 0;
  line-height: 1.35;
}
.vp-combo-price-row {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 12px;
  flex-wrap: wrap;
}
.vp-combo-price-main {
  font-family: 'Inter', sans-serif;
  font-size: 20px;
  font-weight: 800;
  color: #0f172a;
}
.vp-combo-price-old {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  color: #94a3b8;
  text-decoration: line-through;
}
.vp-combo-save-badge {
  font-family: 'Inter', sans-serif;
  font-size: 11px;
  font-weight: 700;
  color: #ffffff;
  background: #dc2626;
  padding: 3px 8px;
  border-radius: 4px;
  letter-spacing: 0.2px;
}
/* ==========================================================================
   SUPER PREMIUM MODERN BUTTON STYLING (Ultra-Compact Sleek Size)
   ========================================================================== */
.vp-combo-cart-btn,
.bestseller-add-cart-btn {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 6px !important;
  padding: 8px 14px !important;
  min-height: 34px !important;
  background: linear-gradient(135deg, #0f4a29 0%, #186e3c 100%) !important;
  color: #ffffff !important;
  font-family: 'Inter', sans-serif !important;
  font-size: 11px !important;
  font-weight: 700 !important;
  letter-spacing: 0.3px !important;
  text-transform: uppercase !important;
  line-height: 1.2 !important;
  border-radius: 16px !important;
  border: 1px solid rgba(255, 255, 255, 0.2) !important;
  text-decoration: none !important;
  position: relative !important;
  overflow: hidden !important;
  box-shadow: 0 3px 10px rgba(15, 74, 41, 0.2) !important;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
  cursor: pointer !important;
  width: auto !important;
}

/* Shimmer Light Sweep on Hover */
.vp-combo-cart-btn::before,
.bestseller-add-cart-btn::before {
  content: '' !important;
  position: absolute !important;
  top: 0 !important;
  left: -100% !important;
  width: 100% !important;
  height: 100% !important;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent) !important;
  transition: transform 0.6s ease !important;
}

.vp-combo-cart-btn:hover::before,
.bestseller-add-cart-btn:hover::before {
  transform: translateX(200%) !important;
}

.vp-combo-cart-btn:hover,
.bestseller-add-cart-btn:hover {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 4px 10px rgba(245, 158, 11, 0.35) !important;
  transform: translateY(-1px) scale(1.02) !important;
  border-color: rgba(255, 255, 255, 0.4) !important;
}

.vp-combo-cart-btn i,
.bestseller-add-cart-btn i {
  font-size: 9.5px !important;
  transition: transform 0.3s ease !important;
}

.vp-combo-cart-btn:hover i,
.bestseller-add-cart-btn:hover i {
  transform: scale(1.15) rotate(-8deg) !important;
}

/* 5 Feature Pill Badges Bar (Matching Screenshot) */
.vp-trust-features-bar {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 16px;
  margin-top: 36px;
  padding-top: 24px;
  border-top: 1px solid #f1f5f9;
}
.vp-trust-feature-item {
  display: flex;
  align-items: center;
  gap: 12px;
  background: #ffffff;
}
.vp-trust-icon-circle {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  border: 1.5px solid #0f4a29;
  color: #0f4a29;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
  background: rgba(15, 74, 41, 0.04);
}
.vp-trust-text-box .title {
  display: block;
  font-family: 'Inter', sans-serif;
  font-weight: 700;
  font-size: 13px;
  color: #0f172a;
  line-height: 1.2;
}
.vp-trust-text-box .desc {
  display: block;
  font-family: 'Inter', sans-serif;
  font-size: 11.5px;
  color: #64748b;
  line-height: 1.25;
  margin-top: 2px;
}
@media (max-width: 1199px) {
  .vp-trust-features-bar { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 767px) {
  .vp-trust-features-bar { grid-template-columns: repeat(1, 1fr); gap: 14px; }
  .vp-combo-card { flex-direction: column; text-align: center; }
  .vp-combo-img-box { width: 100%; height: 130px; }
  .vp-combo-cart-btn { width: 100%; }
  .vp-combo-price-row { justify-content: center; }
}

/* ==========================================================================
   SUPER PREMIUM MODERN MANUFACTURING & CONTACT UI STYLING
   ========================================================================== */
.vp-mfg-hero,
.vp-contact-hero {
  background: linear-gradient(135deg, #062615 0%, #0f4a29 50%, #186e3c 100%);
  padding: 60px 0 50px 0;
  position: relative;
  overflow: hidden;
  color: #ffffff;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
.vp-mfg-hero::before,
.vp-contact-hero::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, rgba(245, 158, 11, 0.15) 0%, transparent 70%);
  border-radius: 50%;
  pointer-events: none;
}
.vp-hero-pill-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(8px);
  padding: 6px 16px;
  border-radius: 30px;
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 600;
  color: #f59e0b;
  border: 1px solid rgba(245, 158, 11, 0.3);
  margin-bottom: 16px;
}
.vp-mfg-hero h1,
.vp-contact-hero h1 {
  font-family: 'Playfair Display', serif;
  font-size: 38px;
  font-weight: 700;
  color: #ffffff;
  margin-bottom: 12px;
  letter-spacing: -0.5px;
}
.vp-mfg-hero p,
.vp-contact-hero p {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  color: #d1e5d9;
  max-width: 680px;
  margin: 0 auto 20px auto;
  line-height: 1.6;
}

/* Manufacturing Strengths Grid */
.vp-mfg-strength-card {
  background: #ffffff;
  border-radius: 16px;
  padding: 28px 24px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  height: 100%;
}
.vp-mfg-strength-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 28px rgba(15, 74, 41, 0.12);
  border-color: #0f4a29;
}
.vp-mfg-icon-box {
  width: 52px;
  height: 52px;
  border-radius: 14px;
  background: linear-gradient(135deg, rgba(15, 74, 41, 0.08) 0%, rgba(245, 158, 11, 0.12) 100%);
  color: #0f4a29;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  margin-bottom: 18px;
  transition: all 0.3s ease;
}
.vp-mfg-strength-card:hover .vp-mfg-icon-box {
  background: linear-gradient(135deg, #0f4a29 0%, #186e3c 100%);
  color: #ffffff;
}
.vp-mfg-strength-card h4 {
  font-family: 'Inter', sans-serif;
  font-size: 17px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 8px;
}
.vp-mfg-strength-card p {
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  color: #64748b;
  line-height: 1.55;
  margin: 0;
}

/* Manufacturing Process Steps */
.vp-process-step-card {
  background: #ffffff;
  border-radius: 16px;
  padding: 24px 20px;
  border: 1px solid #e2e8f0;
  position: relative;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
  height: 100%;
}
.vp-process-step-num {
  font-family: 'Inter', sans-serif;
  font-size: 32px;
  font-weight: 800;
  color: rgba(15, 74, 41, 0.15);
  position: absolute;
  top: 16px;
  right: 20px;
  line-height: 1;
}
.vp-process-step-card h5 {
  font-family: 'Inter', sans-serif;
  font-size: 16px;
  font-weight: 700;
  color: #0f4a29;
  margin-bottom: 8px;
}
.vp-process-step-card p {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  color: #64748b;
  line-height: 1.5;
  margin: 0;
}

/* Stat Counter Box */
.vp-mfg-stat-box {
  background: #ffffff;
  border-radius: 16px;
  padding: 24px;
  border: 1px solid #e2e8f0;
  text-center;
  box-shadow: 0 4px 14px rgba(0,0,0,0.04);
}
.vp-mfg-stat-box .count {
  font-family: 'Playfair Display', serif;
  font-size: 36px;
  font-weight: 800;
  color: #0f4a29;
  line-height: 1;
  margin-bottom: 6px;
}
.vp-mfg-stat-box .label {
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  font-weight: 600;
  color: #64748b;
}

/* Contact Us Modern Styling */
.vp-contact-info-card {
  background: #ffffff;
  border-radius: 16px;
  padding: 28px 24px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
  transition: all 0.3s ease;
  height: 100%;
  display: flex;
  align-items: flex-start;
  gap: 18px;
}
.vp-contact-info-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 24px rgba(15, 74, 41, 0.1);
  border-color: #0f4a29;
}
.vp-contact-icon-circle {
  width: 52px;
  height: 52px;
  border-radius: 50%;
  background: linear-gradient(135deg, #0f4a29 0%, #186e3c 100%);
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(15, 74, 41, 0.2);
}
.vp-contact-info-content h4 {
  font-family: 'Inter', sans-serif;
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 6px;
}
.vp-contact-info-content p {
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  color: #475569;
  line-height: 1.5;
  margin-bottom: 8px;
}
.vp-contact-info-content a {
  color: #0f4a29;
  font-weight: 600;
  text-decoration: none;
  font-size: 13px;
  transition: color 0.2s ease;
}
.vp-contact-info-content a:hover {
  color: #f59e0b;
}

/* Contact Form & Map Containers */
.vp-contact-form-card {
  background: #ffffff;
  border-radius: 20px;
  padding: 36px 32px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 6px 24px rgba(0, 0, 0, 0.05);
}
.vp-contact-form-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 26px;
  font-weight: 700;
  color: #0f4a29;
  margin-bottom: 6px;
}
.vp-contact-form-card p {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  color: #64748b;
  margin-bottom: 24px;
}
.vp-form-group {
  margin-bottom: 20px;
}
.vp-form-group label {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 600;
  color: #1e293b;
  margin-bottom: 6px;
  display: block;
}
.vp-form-input,
.vp-form-select,
.vp-form-textarea {
  width: 100%;
  padding: 11px 16px;
  border-radius: 10px;
  border: 1.5px solid #cbd5e1;
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  color: #0f172a;
  background-color: #f8fafc;
  transition: all 0.25s ease;
  outline: none;
}
.vp-form-input:focus,
.vp-form-select:focus,
.vp-form-textarea:focus {
  border-color: #0f4a29;
  background-color: #ffffff;
  box-shadow: 0 0 0 3.5px rgba(15, 74, 41, 0.12);
}
.vp-form-submit-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 13px 24px;
  background: linear-gradient(135deg, #0f4a29 0%, #186e3c 100%);
  color: #ffffff;
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  font-weight: 700;
  border-radius: 12px;
  border: none;
  cursor: pointer;
  box-shadow: 0 4px 14px rgba(15, 74, 41, 0.25);
  transition: all 0.3s ease;
}
.vp-form-submit-btn:hover {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
  box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
  transform: translateY(-1.5px);
}

.vp-map-wrap {
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 6px 24px rgba(0, 0, 0, 0.06);
  border: 1px solid #e2e8f0;
  height: 100%;
  min-height: 440px;
}
.vp-map-wrap iframe {
  width: 100%;
  height: 100%;
  min-height: 440px;
  border: 0;
}

@media (max-width: 991px) {
  .vp-mfg-hero h1, .vp-contact-hero h1 { font-size: 28px; }
  .vp-contact-form-card { padding: 24px 20px; }
  .vp-map-wrap { min-height: 350px; }
}
</style>