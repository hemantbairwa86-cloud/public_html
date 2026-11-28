<?php 
  $firm = is_array($firm ?? null) ? $firm : getFirmDetails();
  $firm_address = !empty($firm['address']) ? $firm['address'] : 'G.I.D.C., Junagadh, Gujarat, India';
  $firm_mobile = !empty($firm['contactno']) ? $firm['contactno'] : (defined('FIRM_MOBILE') ? FIRM_MOBILE : '+91 8485910026');
  $firm_email  = !empty($firm['cemail']) ? $firm['cemail'] : (defined('FIRM_EMAIL') ? FIRM_EMAIL : 'info@venusproducts.in');
  $firm_name   = defined('FIRM_NAME') ? FIRM_NAME : 'Venus Products';
  $collections = is_array($CollectionDetails ?? null) ? $CollectionDetails : CollectionDetails();
  $raw_whatsapp_num = preg_replace('/[^0-9]/', '', $firm_mobile);
  if (empty($raw_whatsapp_num)) { $raw_whatsapp_num = '918485910026'; }
?>

<footer class="footer-section-redesign">
  <!-- Top Main Dark Green Footer Section -->
  <div class="footer-top-main">
    <div class="container-fluid px-lg-5">
      <div class="row g-4">
        
        <!-- Column 1: Brand Logo & Tagline -->
        <div class="col-lg-2 col-md-6 col-12 mb-4 mb-lg-0" data-reveal="fade-up" data-reveal-delay="100">
          <div class="footer-brand-logo-box">
            <a href="<?php echo base_url(); ?>">
              <img src="<?php echo base_url(); ?>assest/frontend/images/logo.svg" alt="<?php echo htmlspecialchars($firm_name); ?>">
            </a>
          </div>
          <div class="footer-tagline-text">
            Ayurveda for a Healthier Tomorrow &bull; Established 1987
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div class="col-lg-2 col-md-4 col-6 mb-4 mb-lg-0" data-reveal="fade-up" data-reveal-delay="200">
          <h5 class="footer-col-title">Quick Links</h5>
          <ul class="footer-links-list">
            <li><a href="<?php echo base_url(); ?>">Home</a></li>
            <li><a href="<?php echo base_url(); ?>our-products">Shop All</a></li>
            <li><a href="<?php echo base_url(); ?>about/company">About Us</a></li>
            <li><a href="<?php echo base_url(); ?>product-manufacturing">Manufacturing</a></li>
            <li><a href="<?php echo base_url(); ?>contact">Contact Us</a></li>
          </ul>
        </div>

        <!-- Column 3: Shop by Category -->
        <div class="col-lg-2 col-md-4 col-6 mb-4 mb-lg-0" data-reveal="fade-up" data-reveal-delay="300">
          <h5 class="footer-col-title">Shop by Category</h5>
          <ul class="footer-links-list">
            <?php 
              $cat_count = 0;
              foreach ($collections as $ckey => $cvalue) { 
                if ($cat_count >= 6) break;
                $cat_count++;
            ?>
              <li><a href="<?php echo base_url(); ?>products/<?php echo $cvalue['slug'];?>"><?php echo ucwords($cvalue['name']);?></a></li>
            <?php } ?>
          </ul>
        </div>

        <!-- Column 4: Customer Support -->
        <div class="col-lg-2 col-md-4 col-6 mb-4 mb-lg-0" data-reveal="fade-up" data-reveal-delay="400">
          <h5 class="footer-col-title">Customer Support</h5>
          <ul class="footer-links-list">
            <li><a href="<?php echo base_url(); ?>dashboard">My Account</a></li>
            <li><a href="<?php echo base_url(); ?>dashboard">Track Order</a></li>
            <li><a href="<?php echo base_url(); ?>shipping-policy">Shipping Policy</a></li>
            <li><a href="<?php echo base_url(); ?>refund-policy">Return & Refund</a></li>
            <li><a href="<?php echo base_url(); ?>terms-and-conditions">Terms & Conditions</a></li>
          </ul>
        </div>

        <!-- Column 5: Business -->
        <div class="col-lg-2 col-md-4 col-6 mb-4 mb-lg-0" data-reveal="fade-up" data-reveal-delay="500">
          <h5 class="footer-col-title">Business</h5>
          <ul class="footer-links-list">
            <li><a href="<?php echo base_url(); ?>third-party-manufacturing">Third-Party Mfg</a></li>
            <li><a href="<?php echo base_url(); ?>product-manufacturing">Bulk Orders</a></li>
            <li><a href="<?php echo base_url(); ?>contact">Distributor Enquiry</a></li>
          </ul>
        </div>

        <!-- Column 6: Contact Us & Social Icons -->
        <div class="col-lg-2 col-md-6 col-12" data-reveal="fade-up" data-reveal-delay="600">
          <h5 class="footer-col-title">Contact Us</h5>
          <ul class="footer-contact-info-list">
            <li>
              <i class="fa fa-map-marker"></i>
              <span><?php echo $firm_address; ?></span>
            </li>
            <li>
              <i class="fa fa-phone"></i>
              <a href="tel:<?php echo $firm_mobile; ?>"><?php echo $firm_mobile; ?></a>
            </li>
            <li>
              <i class="fa fa-envelope"></i>
              <a href="mailto:<?php echo $firm_email; ?>"><?php echo $firm_email; ?></a>
            </li>
          </ul>

          <div class="footer-social-icons-row">
            <?php if(!empty($firm['facebook'])){ ?>
              <a href="<?php echo $firm['facebook']; ?>" target="_blank" rel="noopener" class="footer-social-btn" title="Facebook"><i class="fa fa-facebook"></i></a>
            <?php } ?>
            <?php if(!empty($firm['instagram'])){ ?>
              <a href="<?php echo $firm['instagram']; ?>" target="_blank" rel="noopener" class="footer-social-btn" title="Instagram"><i class="fa fa-instagram"></i></a>
            <?php } ?>
            <?php if(!empty($firm['youtube'])){ ?>
              <a href="<?php echo $firm['youtube']; ?>" target="_blank" rel="noopener" class="footer-social-btn" title="YouTube"><i class="fa fa-youtube-play"></i></a>
            <?php } ?>
            <a href="https://api.whatsapp.com/send?phone=<?php echo $raw_whatsapp_num; ?>&text=Hello%20Venus%20Products" target="_blank" rel="noopener" class="footer-social-btn" title="WhatsApp"><i class="fa fa-whatsapp"></i></a>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Sub-Footer Bottom Light Bar -->
  <div class="footer-bottom-subbar">
    <div class="container-fluid px-lg-5">
      <div class="footer-bottom-flex">
        <p class="footer-bottom-left">© <?php echo date('Y'); ?> <?php echo $firm_name; ?>. All Rights Reserved.</p>
        <p class="footer-bottom-right">Pure Ayurveda. A Healthier Tomorrow.</p>
      </div>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp Widget -->
<a href="https://api.whatsapp.com/send?phone=<?php echo $raw_whatsapp_num; ?>&text=Hello%20Venus%20Products" target="_blank" rel="noopener" class="floating-whatsapp-widget" title="Chat on WhatsApp">
  <i class="fa fa-whatsapp"></i>
</a>
