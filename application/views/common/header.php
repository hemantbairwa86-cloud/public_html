<style type="text/css">
/* ==========================================================================
   VENUS PRODUCTS MODERN HEADER STYLING (Matching Reference Design)
   ========================================================================== */
.vp-top-announcement {
  background-color: #0A5C36;
  color: #ffffff;
  font-size: 13px;
  font-family: 'Inter', sans-serif;
  padding: 6px 0;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
.vp-top-announcement a {
  color: #ffffff !important;
  text-decoration: none;
  transition: opacity 0.2s ease;
}
.vp-top-announcement a:hover {
  opacity: 0.85;
}
.vp-top-announcement .sep {
  opacity: 0.4;
  margin: 0 10px;
}

/* Header Middle Section */
.vp-header-middle {
  background: #ffffff;
  padding: 16px 0;
  border-bottom: 1px solid #f0f2f5;
}
.vp-logo a {
  display: inline-block;
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), filter 0.3s ease;
}
.vp-logo a:hover {
  transform: scale(1.03);
  filter: drop-shadow(0 4px 12px rgba(15, 74, 41, 0.16));
}
.vp-logo img {
  max-height: 66px;
  width: auto;
}
/* Brand Lockup using favicon.png + Animated Text */
.vp-brand-lockup,
.vp-logo a.vp-brand-lockup {
  display: inline-flex !important;
  flex-direction: row !important;
  align-items: center !important;
  gap: 10px;
  text-decoration: none !important;
}
.vp-brand-lockup-icon {
  height: 46px;
  width: 46px;
  object-fit: contain;
  flex-shrink: 0;
  border-radius: 4px;
}
.vp-brand-lockup-text {
  display: flex;
  flex-direction: column;
  line-height: 1.05;
}
.vp-brand-lockup-title {
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 24px;
  font-weight: 800;
  letter-spacing: 0.8px;
  color: #0f4a29;
  white-space: nowrap;
}
.vp-brand-lockup-title span {
  font-family: 'Inter', 'Segoe UI', sans-serif;
  color: #111827;
  font-weight: 800;
}
.vp-brand-lockup-title sup {
  font-size: 11px;
  color: #0f4a29;
  margin-left: 2px;
}
.vp-brand-lockup-sub {
  font-family: 'Inter', 'Segoe UI', sans-serif;
  font-size: 9.5px;
  font-weight: 700;
  letter-spacing: 1.8px;
  color: #0f4a29;
  margin-top: 3px;
  border-top: 1.5px solid #f59e0b;
  padding-top: 2px;
}
.vp-header-middle .vp-brand-lockup-title {
  font-size: 21px;
}
@media (max-width: 1199px) {
  .vp-header-middle .vp-brand-lockup-icon {
    height: 38px;
    width: 38px;
  }
  .vp-header-middle .vp-brand-lockup-title {
    font-size: 18px;
  }
  .vp-header-middle .vp-brand-lockup-sub {
    font-size: 8.5px;
    letter-spacing: 1.3px;
  }
}
.mobile-header .vp-brand-lockup {
  max-width: 100%;
  gap: 6px;
}
.mobile-header .vp-brand-lockup-text {
  min-width: 0;
}
.mobile-header .vp-brand-lockup-icon {
  height: 26px;
  width: 26px;
}
.mobile-header .vp-brand-lockup-title {
  font-size: 12.5px;
  letter-spacing: 0.3px;
}
.mobile-header .vp-brand-lockup-sub {
  font-size: 6px;
  letter-spacing: 0.5px;
}

/* Search Suggestions Dropdown */
.vp-search-suggestions {
  display: none;
  position: absolute;
  top: calc(100% + 6px);
  left: 0;
  right: 0;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  box-shadow: 0 14px 36px rgba(15, 74, 41, 0.14);
  z-index: 9999;
  max-height: 360px;
  overflow-y: auto;
}
.vp-search-suggestions.show {
  display: block;
}
.vp-sugg-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 14px;
  border-bottom: 1px solid #f1f5f9;
  text-decoration: none !important;
  color: #1e293b !important;
  transition: background-color 0.2s ease;
}
.vp-sugg-item:last-child {
  border-bottom: none;
}
.vp-sugg-item:hover {
  background-color: #f0f9f4;
}
.vp-sugg-item img {
  width: 44px;
  height: 44px;
  object-fit: contain;
  border-radius: 8px;
  border: 1px solid #e2e8f0;
  background: #ffffff;
  flex-shrink: 0;
}
.vp-sugg-info {
  flex: 1;
  min-width: 0;
}
.vp-sugg-name {
  font-size: 13.5px;
  font-weight: 700;
  color: #0f172a;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.vp-sugg-cat {
  font-size: 11.5px;
  color: #64748b;
}
.vp-sugg-price {
  font-size: 13.5px;
  font-weight: 800;
  color: #0f4a29;
  flex-shrink: 0;
}
.vp-sugg-empty {
  padding: 14px 16px;
  font-size: 13px;
  color: #64748b;
  text-align: center;
}

/* Rounded Search Bar */
.vp-search-box-wrap {
  position: relative;
  width: 100%;
  max-width: 580px;
  margin: 0 auto;
}
.vp-search-input {
  width: 100%;
  height: 46px;
  padding: 0 54px 0 20px;
  border: 1.5px solid #dcdfe6;
  border-radius: 25px;
  font-size: 14px;
  color: #2c3e50;
  background-color: #ffffff;
  transition: all 0.25s ease;
  outline: none;
}
.vp-search-input:focus {
  border-color: #0A5C36;
  box-shadow: 0 0 0 3px rgba(10, 92, 54, 0.12);
}
.vp-search-input::placeholder {
  color: #909399;
}
.vp-search-btn {
  position: absolute;
  right: 4px;
  top: 4px;
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background-color: #0A5C36;
  color: #ffffff;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 15px;
  cursor: pointer;
  transition: background-color 0.2s ease, transform 0.1s ease;
}
.vp-search-btn:hover {
  background-color: #08492b;
  transform: scale(1.03);
}

/* Header Right Utility Items */
.vp-header-actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 22px;
}
.vp-action-link {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #2c3e50 !important;
  text-decoration: none !important;
  font-size: 14px;
  font-weight: 500;
  position: relative;
  transition: color 0.2s ease;
}
.vp-action-link:hover {
  color: #0A5C36 !important;
}
.vp-action-icon-wrap {
  position: relative;
  font-size: 20px;
  line-height: 1;
  color: #2c3e50;
}
.vp-action-link:hover .vp-action-icon-wrap {
  color: #0A5C36;
}
.vp-badge {
  position: absolute; 
  top: -7px;
  right: -10px;
  background-color: #e74c3c;
  color: #ffffff;
  font-size: 11px;
  font-weight: 700;
  height: 18px;
  min-width: 18px;
  border-radius: 9px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 4px;
  box-shadow: 0 2px 4px rgba(231, 76, 60, 0.3);
}

/* Main Navigation Bar */
.vp-nav-bar {
  background-color: #ffffff;
  border-bottom: 1px solid #eef0f4;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
}
.vp-nav-list {
  display: flex;
  align-items: center;
  list-style: none;
  margin: 0;
  padding: 0;
  gap: 22px;
  flex-wrap: nowrap;
}
.vp-nav-item {
  position: relative;
}
.vp-nav-link {
  display: block;
  padding: 14px 0;
  font-family: 'Inter', sans-serif;
  font-size: 14.5px;
  font-weight: 600;
  white-space: nowrap;
  color: #2c3e50 !important;
  text-decoration: none !important;
  position: relative;
  transition: color 0.2s ease;
}
.vp-nav-link:hover,
.vp-nav-item.active .vp-nav-link,
.vp-nav-link.activemenu {
  color: #0A5C36 !important;
}
.vp-nav-link::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 0;
  height: 3px;
  background-color: #0A5C36;
  border-radius: 3px 3px 0 0;
  transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}
.vp-nav-link:hover::after,
.vp-nav-item.active .vp-nav-link::after,
.vp-nav-link.activemenu::after {
  width: 100%;
}

/* Dropdown styling */
.vp-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  min-width: 220px;
  background: #ffffff;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  padding: 10px 0;
  opacity: 0;
  visibility: hidden;
  transform: translateY(10px);
  transition: all 0.25s ease;
  z-index: 999;
}
.vp-nav-item:hover .vp-dropdown {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}
.vp-dropdown li {
  list-style: none;
}
.vp-dropdown li a {
  display: block;
  padding: 9px 20px;
  font-size: 14px;
  color: #4a5568 !important;
  text-decoration: none !important;
  font-weight: 500;
  transition: background-color 0.2s ease, color 0.2s ease;
}
.vp-dropdown li a:hover {
  background-color: #f7fafc;
  color: #0A5C36 !important;
}
</style>

<!-- Global Page Loader Overlay -->
<div id="vp-page-loader">
  <div class="vp-loader-content">
    <div class="vp-brand-lockup mb-3">
      <img src="<?php echo base_url(); ?>assest/frontend/images/favicon.png" alt="Venus Products" class="vp-brand-lockup-icon">
      <div class="vp-brand-lockup-text text-start">
        <div class="vp-brand-lockup-title">VENUS <span>PRODUCTS</span><sup>&reg;</sup></div>
        <div class="vp-brand-lockup-sub">PURE AYURVEDA &bull; SINCE 1987</div>
      </div>
    </div>
    <div class="vp-loader-spinner-ring"></div>
    <div class="vp-loader-text">Pure Ayurveda &bull; Wellness 1987</div>
  </div>
</div>

<!-- ==========================================
     DESKTOP HEADER SECTION
     ========================================== -->
<div class="desktop-header d-none d-lg-block">
  <!-- 1. Top Announcement Bar -->
  <div class="vp-top-announcement">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <div class="top-announcement-left fw-500">
          <i class="fa fa-leaf text-warning mr-1"></i> Trusted Ayurvedic Manufacturing Since 1987
        </div>
        <div class="top-announcement-right">
          <span><i class="fa fa-truck mr-1"></i> Shipping Available Across India</span>
          <span class="sep">|</span>
          <a href="tel:<?php echo FIRM_MOBILE ; ?>"><i class="fa fa-phone mr-1"></i> <?php echo FIRM_MOBILE ; ?></a>
          <span class="sep">|</span>
          <a href="https://wa.me/919876543210" target="_blank"><i class="fa fa-whatsapp text-success mr-1"></i> WhatsApp Us</a>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. Main Middle Header Bar -->
  <div class="vp-header-middle">
    <div class="container">
      <div class="row align-items-center">
        <!-- Logo -->
        <div class="col-lg-4 col-xl-4">
          <div class="vp-logo">
            <a href="<?php echo base_url(); ?>" class="vp-brand-lockup">
              <img src="<?php echo base_url(); ?>assest/frontend/images/favicon.png" alt="Venus Products" class="vp-brand-lockup-icon">
              <div class="vp-brand-lockup-text">
                <div class="vp-brand-lockup-title">VENUS <span>PRODUCTS</span><sup>&reg;</sup></div>
                <div class="vp-brand-lockup-sub">PURE AYURVEDA &bull; SINCE 1987</div>
              </div>
            </a>
          </div>
        </div>

        <!-- Center Rounded Search Bar -->
        <div class="col-lg-5 col-xl-5">
            <div class="vp-search-box-wrap">
              <input type="text" id="txt_search" class="vp-search-input" placeholder="Search for products (e.g. hair oil, churna, syrup...)" autocomplete="off" value="<?php if(isset($_SESSION['txt_search']) && $_SESSION['txt_search']!=""){ echo trim($_SESSION['txt_search']); } ?>">
              <button class="vp-search-btn" type="button" onclick="set_search_value();" title="Search">
              <i class="fa fa-search"></i>
            </button>
            <div id="vp-search-suggestions" class="vp-search-suggestions"></div>
          </div>
        </div>

        <!-- Right User Actions -->
        <div class="col-lg-3">
          <div class="vp-header-actions">
            <!-- Account -->
            <?php if(!is_login_user_front()) { ?>
              <a href="<?php echo base_url()."login"; ?>" class="vp-action-link" title="Login / Register">
                <span class="vp-action-icon-wrap"><i class="fa fa-user-o"></i></span>
                <span>Login / Register</span>
              </a>
            <?php } else { ?>
              <a href="<?php echo base_url()."dashboard"; ?>" class="vp-action-link" title="My Account">
                <span class="vp-action-icon-wrap"><i class="fa fa-user"></i></span>
                <span>Dashboard</span>
              </a>
            <?php } ?>

            <!-- Wishlist -->
            <?php $whish_list = get_wishlist(); ?>
            <a href="javascript:void(0);" class="vp-action-link" title="Wishlist">
              <span class="vp-action-icon-wrap">
                <i class="fa fa-heart-o"></i>
                <?php if(!empty($whish_list)){ ?>
                  <span class="vp-badge" id="wishlist_count_span"><?php echo count($whish_list); ?></span>
                <?php } ?>
              </span>
              <span>Wishlist</span>
            </a>

            <!-- Cart -->
            <?php $cart = $this->cart->contents(); ?>
            <a href="#miniCart" class="vp-action-link toolbar-btn" id="header_min_cart_link" title="Cart">
              <span class="vp-action-icon-wrap">
                <i class="fa fa-shopping-basket"></i>
                <span class="vp-badge header_min_cart_count"><?php echo count($cart); ?></span>
              </span>
              <span>Cart</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 3. Navigation Bar -->
  <div class="vp-nav-bar header-sticky">
    <div class="container">
      <div class="d-flex align-items-center justify-content-start">
        <ul class="vp-nav-list">
          <!-- 1. Home -->
          <li class="vp-nav-item <?php if(isset($act_page) && $act_page=='home') { echo 'active'; } ?>">
            <a href="<?php echo base_url(); ?>" class="vp-nav-link <?php if(isset($act_page) && $act_page=='home') { echo 'activemenu'; } ?>">Home</a>
          </li>

          <!-- 2. About Us -->
          <li class="vp-nav-item <?php if(isset($act_page) && $act_page=='about') { echo 'active'; } ?>">
            <a href="<?php echo base_url(); ?>about/company" class="vp-nav-link <?php if(isset($act_page) && $act_page=='about') { echo 'activemenu'; } ?>">About Us <i class="fa fa-angle-down ml-1"></i></a>
            <ul class="vp-dropdown">
              <li><a href="<?php echo base_url(); ?>about/company">About Company</a></li>
              <li><a href="<?php echo base_url(); ?>product-manufacturing">Product Manufacturing</a></li>
            </ul>
          </li>

          <!-- 3. Shop -->
          <li class="vp-nav-item <?php if(isset($act_page) && $act_page=='our-products') { echo 'active'; } ?>">
            <a href="<?php echo base_url()."our-products"; ?>" class="vp-nav-link <?php if(isset($act_page) && $act_page=='our-products') { echo 'activemenu'; } ?>">Shop</a>
          </li>

          <!-- 4. Our Products (Categories Dropdown) -->
          <li class="vp-nav-item <?php if(isset($act_page) && $act_page=='products') { echo 'active'; } ?>">
            <a href="<?php echo base_url()."our-products"; ?>" class="vp-nav-link <?php if(isset($act_page) && $act_page=='products') { echo 'activemenu'; } ?>">Our Products <i class="fa fa-angle-down ml-1"></i></a>
            <ul class="vp-dropdown">
              <?php if(!empty($CollectionDetails)){ foreach ($CollectionDetails as $ckey => $cvalue) { ?>
                <li><a href="<?php echo base_url(); ?>products/<?php echo $cvalue['slug'];?>"><?php echo ucwords($cvalue['name']);?></a></li>
              <?php } } ?>
              <li><a href="<?php echo base_url()."our-products"; ?>" class="fw-bold text-success">+ View All Products</a></li>
            </ul>
          </li>

          <!-- 5. Best Sellers -->
          <li class="vp-nav-item">
            <a href="<?php echo base_url(); ?>our-products" class="vp-nav-link">Best Sellers</a>
          </li>

          <!-- 6. Combo Offers -->
          <li class="vp-nav-item">
            <a href="<?php echo base_url(); ?>#combo-offers" class="vp-nav-link">Combo Offers</a>
          </li>

          <!-- 7. Third Party Manufacturing -->
          <li class="vp-nav-item <?php if(isset($act_page) && $act_page=='third_party') { echo 'active'; } ?>">
            <a href="<?php echo base_url(); ?>third-party-manufacturing" class="vp-nav-link <?php if(isset($act_page) && $act_page=='third_party') { echo 'activemenu'; } ?>">Third Party Manufacturing</a>
          </li>

          <!-- 8. Contact Us -->
          <li class="vp-nav-item <?php if(isset($act_page) && $act_page=='contact') { echo 'active'; } ?>">
            <a href="<?php echo base_url(); ?>contact" class="vp-nav-link <?php if(isset($act_page) && $act_page=='contact') { echo 'activemenu'; } ?>">Contact Us</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- ==========================================
     MOBILE HEADER SECTION
     ========================================== -->
<div class="mobile-header main-header m-header-1 d-block d-lg-none">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-3 mobile-header-start">
        <div class="d-flex gap-2">
          <div class="menu-mobile"> <a href="#moible-menu" class="m-menu-btn mobile-menu-active"> <i class="icon-rt-bars-solid"></i> </a> </div>
          <div class="m-menu-side" id="moible-menu">
            <div class="mobile-menu-inner"> <a href="#" class="side-close-icon"><i class="icon-rt-close-outline"></i></a>
              <div class="mobile-top-text-message">
                <p class="text-message"> <i class="icon-rt-call-outline"></i> Need help? Call Us: <a href="tel:<?php echo FIRM_MOBILE ; ?>"><?php echo FIRM_MOBILE ; ?></a></p>
              </div>
              <div class="mobile-tab-wrap">
                <div class="mobile-tab-menu">
                  <ul class="nav" role="tablist">
                    <li class="tab__item nav-item"> <a class="active" data-bs-toggle="tab" href="#menu_tab" role="tab">Menu</a> </li>
                    <li class="tab__item nav-item"> <a data-bs-toggle="tab" href="#categories_tab" role="tab">Categories</a> </li>
                  </ul>
                </div>
                <div class="tab-content">
                  <div class="tab-pane fade show active" id="menu_tab" role="tabpanel">
                    <nav class="offcanvas-navigation">
                      <ul>
                        <li><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li><a href="<?php echo base_url(); ?>about/company">About Us</a></li>
                        <li><a href="<?php echo base_url(); ?>our-products">Shop</a></li>
                        <li><a href="<?php echo base_url(); ?>our-products">Our Products</a></li>
                        <li><a href="<?php echo base_url(); ?>our-products">Best Sellers</a></li>
                        <li><a href="<?php echo base_url(); ?>#combo-offers">Combo Offers</a></li>
                        <li><a href="<?php echo base_url(); ?>third-party-manufacturing">Third Party Manufacturing</a></li>
                        <li><a href="<?php echo base_url(); ?>contact">Contact Us</a></li>
                      </ul>
                    </nav>
                  </div>
                  <div class="tab-pane fade" id="categories_tab" role="tabpanel">
                    <div class="categories_menu_toggle mobile_categories_menu_toggle">
                      <ul>
                        <?php if(!empty($CollectionDetails)){ foreach ($CollectionDetails as $ckey => $cvalue) { ?>
                          <li><a href="<?php echo base_url(); ?>products/<?php echo $cvalue['slug'];?>"><img src="<?php echo base_url(); ?>assest/frontend/images/categories-icons/almond.svg" alt=""><?php echo ucwords($cvalue['name']);?></a></li>
                        <?php } } ?>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="header-block search-block-mobile search-sidebar">
            <button class="mobile-search-popup"><i class="icon-rt-loupe"></i></button>
          </div>
          <div class="popup-search-wrapper"> <a href="<?php echo base_url(); ?>products/listing" class="search-close-button"><i class="icon-rt-close-outline"></i></a>
            <div class="search-box">
              <div class="search-form searchbox" autocomplete="off" style="position:relative;">
                <div class="input-wrapper">
                  <input type="text" class="search-field" id="txt_search_mob" placeholder="Search for products..." autocomplete="off" value="<?php if(isset($_SESSION['txt_search']) && $_SESSION['txt_search']!=""){ echo trim($_SESSION['txt_search']); } ?>">
                  <button class="search-submit" type="button" onclick="set_search_value_mobile();"> <i class="icon-rt-loupe"></i> </button>
                </div>
                <div id="vp-search-suggestions-mob" class="vp-search-suggestions"></div>
              </div>
              
              <div class="search_content">
                <div class="search-keywords-list">
                  <p>Popular searches :</p>
                  <ul class="header-search-popular">
                    <?php if(!empty($CollectionDetails)){ foreach ($CollectionDetails as $ckey => $cvalue) { ?>
                      <li><a href="<?php echo base_url(); ?>products/<?php echo $cvalue['slug'];?>"><?php echo ucwords($cvalue['name']);?></a></li>
                    <?php } } ?>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6 mobile-header-mobile">
        <div class="logo text-center">
          <a href="<?php echo base_url(); ?>" class="vp-brand-lockup">
            <img src="<?php echo base_url(); ?>assest/frontend/images/favicon.png" alt="Venus Products" class="vp-brand-lockup-icon">
            <div class="vp-brand-lockup-text text-start">
              <div class="vp-brand-lockup-title">VENUS <span>PRODUCTS</span><sup>&reg;</sup></div>
              <div class="vp-brand-lockup-sub">PURE AYURVEDA &bull; SINCE 1987</div>
            </div>
          </a>
        </div>
      </div>
      <div class="col-3 mobile-header-right">
        <div class="header-middle-right-area">
          <div class="my-account"> 
            <?php if(!is_login_user_front()) { ?>
              <a href="<?php echo base_url()."login"; ?>" class="header-action-item"><i class="icon-rt-user"></i></a> 
            <?php } else { ?>
              <a href="<?php echo base_url()."dashboard"; ?>" class="header-action-item"><i class="icon-rt-user"></i></a> 
            <?php } ?>
          </div>
          <div class="cart"> <a href="#miniCart" class="header-action-item toolbar-btn" id="header_min_cart"><i class="icon-rt-basket-outline"></i> <span class="wishlist-count header_min_cart_count"><?php echo count($cart); ?></span></a></div>
        </div>
      </div>
    </div>
  </div>
</div>
