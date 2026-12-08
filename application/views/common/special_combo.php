<?php 
  $combos = SpecialComboOffers();
?>
<!-- Special Combo Offers Section Start (Matching Reference Design) -->
<section id="combo-offers" class="vp-combo-section" data-reveal="fade-up">
  <div class="container">
    <!-- Header -->
    <div class="vp-combo-header-wrap" data-reveal="fade-up" data-reveal-delay="100">
      <div class="vp-combo-title-box">
        <h2>Exclusive Combo Deals</h2>
        <p>Get More Value with Our Specially Curated Product Combos. Shop More, Save More!</p>
      </div>
      <a href="<?php echo base_url('our-products'); ?>" class="vp-combo-view-all">
        <span>View All Combos</span> <i class="fa fa-arrow-right"></i>
      </a>
    </div>

    <!-- Combo Cards Row -->
    <div class="row g-4 mb-4">
      <?php 
      $c_index = 0;
      foreach ($combos as $cb) { 
        $c_index++;
        $price = (float)$cb['price'];
        $old_price = (float)$cb['old_price'];
        $save_amt = (float)$cb['save_amount'];
        if ($old_price <= $price || $save_amt <= 0) {
          $old_price = round($price * 1.25);
          $save_amt = $old_price - $price;
        }
      ?>
      <div class="col-lg-4 col-md-6 col-12" data-reveal="fade-up" data-reveal-delay="<?php echo ($c_index * 150); ?>">
        <div class="vp-combo-card">
          <!-- Dual Product Image Box -->
          <div class="vp-combo-img-box">
            <img src="<?php echo $cb['img1']; ?>" alt="<?php echo htmlspecialchars($cb['title']); ?>" loading="lazy">
            <span class="vp-combo-plus-badge">+</span>
            <img src="<?php echo $cb['img2']; ?>" alt="<?php echo htmlspecialchars($cb['title']); ?>" loading="lazy">
          </div>

          <!-- Combo Details Right -->
          <div class="vp-combo-content">
            <h4 class="vp-combo-card-title"><?php echo htmlspecialchars($cb['title']); ?></h4>
            <p class="vp-combo-card-subtitle"><?php echo htmlspecialchars($cb['subtitle']); ?></p>
            
            <div class="vp-combo-price-row">
              <span class="vp-combo-price-main">₹<?php echo number_format($price, 0); ?></span>
              <s class="vp-combo-price-old">₹<?php echo number_format($old_price, 0); ?></s>
              <span class="vp-combo-save-badge">Save ₹<?php echo number_format($save_amt, 0); ?></span>
            </div>

            <a href="<?php echo !empty($cb['prod1_url']) ? $cb['prod1_url'] : base_url('our-products'); ?>" class="vp-combo-cart-btn">
              <span>Add to Cart</span> <i class="fa fa-shopping-basket"></i>
            </a>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>

    <!-- 5 Pillar Trust Badges Bar -->
    <div class="vp-trust-features-bar" data-reveal="fade-up" data-reveal-delay="400">
      <div class="vp-trust-feature-item">
        <div class="vp-trust-icon-circle"><i class="fa fa-building-o"></i></div>
        <div class="vp-trust-text-box">
          <span class="title">Direct from Manufacturer</span>
          <span class="desc">Authentic Venus Products</span>
        </div>
      </div>

      <div class="vp-trust-feature-item">
        <div class="vp-trust-icon-circle"><i class="fa fa-shield"></i></div>
        <div class="vp-trust-text-box">
          <span class="title">Quality You Can Trust</span>
          <span class="desc">Carefully manufactured</span>
        </div>
      </div>

      <div class="vp-trust-feature-item">
        <div class="vp-trust-icon-circle"><i class="fa fa-credit-card"></i></div>
        <div class="vp-trust-text-box">
          <span class="title">Secure &amp; Safe Payments</span>
          <span class="desc">100% secure transactions</span>
        </div>
      </div>

      <div class="vp-trust-feature-item">
        <div class="vp-trust-icon-circle"><i class="fa fa-truck"></i></div>
        <div class="vp-trust-text-box">
          <span class="title">Shipping Across India</span>
          <span class="desc">Fast &amp; Reliable Delivery</span>
        </div>
      </div>

      <div class="vp-trust-feature-item">
        <div class="vp-trust-icon-circle"><i class="fa fa-headphones"></i></div>
        <div class="vp-trust-text-box">
          <span class="title">Customer Support</span>
          <span class="desc">We're here to help</span>
        </div>
      </div>
    </div>

  </div>
</section>
<!-- Special Combo Offers Section End -->
