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
            <a href="<?php echo base_url(); ?>" class="vp-brand-lockup" style="background:#ffffff;padding:8px 10px;border-radius:10px;max-width:100%;gap:8px;box-sizing:border-box;">
              <img src="<?php echo base_url(); ?>assest/frontend/images/favicon.png" alt="<?php echo htmlspecialchars($firm_name); ?>" class="vp-brand-lockup-icon" style="height:36px !important;width:36px !important;padding:0 !important;box-shadow:none !important;flex-shrink:0;">
              <div class="vp-brand-lockup-text" style="min-width:0;">
                <div class="vp-brand-lockup-title" style="font-size:14px;letter-spacing:0.4px;white-space:normal;line-height:1.1;">VENUS <span>PRODUCTS</span><sup>&reg;</sup></div>
                <div class="vp-brand-lockup-sub" style="font-size:6.5px;letter-spacing:0.6px;white-space:normal;">PURE AYURVEDA &bull; SINCE 1987</div>
              </div>
            </a>
          </div>
          <div class="footer-tagline-text">
            "Nature's Goodness for a Healthier Tomorrow."<br>
            Manufacturer of Ayurvedic &amp; Herbal Medicines<br>
            Established 1987 | Junagadh, Gujarat
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div class="col-lg-2 col-md-4 col-6 mb-4 mb-lg-0" data-reveal="fade-up" data-reveal-delay="200">
          <h5 class="footer-col-title">Quick Links</h5>
          <ul class="footer-links-list">
            <li><a href="<?php echo base_url(); ?>">Home</a></li>
            <li><a href="<?php echo base_url(); ?>our-products">Shop All</a></li>
            <li><a href="<?php echo base_url(); ?>our-products">Best Sellers</a></li>
            <li><a href="<?php echo base_url(); ?>#combo-offers">Combo Offers</a></li>
            <li><a href="<?php echo base_url(); ?>about/company">About Us</a></li>
            <li><a href="<?php echo base_url(); ?>contact">Contact Us</a></li>
          </ul>
        </div>

        <!-- Column 3: Shop by Category -->
        <div class="col-lg-2 col-md-4 col-6 mb-4 mb-lg-0" data-reveal="fade-up" data-reveal-delay="300">
          <h5 class="footer-col-title">Shop by Category</h5>
          <ul class="footer-links-list">
            <?php
              $desired_cats = array(
                'Oils'      => 'oils',
                'Syrups'    => 'syrups',
                'Tablets'   => 'tablets',
                'Capsules'  => 'capsules',
                'Churna'    => 'churans',
                'Ointments' => 'ointments',
                'Shampoo'   => 'shampoo'
              );
              $slug_map = array();
              if (!empty($collections)) {
                foreach ($collections as $cval) {
                  $slug_map[strtolower(trim($cval['name']))] = $cval['slug'];
                }
              }
              foreach ($desired_cats as $label => $fallback_slug) {
                $key_lower = strtolower($label);
                $cat_slug = isset($slug_map[$key_lower]) ? $slug_map[$key_lower] : (isset($slug_map[$key_lower . 's']) ? $slug_map[$key_lower . 's'] : $fallback_slug);
            ?>
              <li><a href="<?php echo base_url(); ?>products/<?php echo $cat_slug; ?>"><?php echo $label; ?></a></li>
            <?php } ?>
          </ul>
        </div>

        <!-- Column 4: Customer Support -->
        <div class="col-lg-2 col-md-4 col-6 mb-4 mb-lg-0" data-reveal="fade-up" data-reveal-delay="400">
          <h5 class="footer-col-title">Customer Support</h5>
          <ul class="footer-links-list">
            <li><a href="<?php echo base_url(); ?>dashboard">My Account</a></li>
            <li><a href="<?php echo base_url(); ?>dashboard">Track My Order</a></li>
            <li><a href="<?php echo base_url(); ?>shipping-policy">Shipping Policy</a></li>
            <li><a href="<?php echo base_url(); ?>refund-policy">Return &amp; Refund Policy</a></li>
            <li><a href="<?php echo base_url(); ?>terms-and-conditions">Terms &amp; Conditions</a></li>
            <li><a href="<?php echo base_url(); ?>privacy-policy">Privacy Policy</a></li>
            <li><a href="<?php echo base_url(); ?>contact">FAQs</a></li>
          </ul>
        </div>

        <!-- Column 5: Business -->
        <div class="col-lg-2 col-md-4 col-6 mb-4 mb-lg-0" data-reveal="fade-up" data-reveal-delay="500">
          <h5 class="footer-col-title">Business</h5>
          <ul class="footer-links-list">
            <li><a href="<?php echo base_url(); ?>third-party-manufacturing">Third Party Manufacturing</a></li>
            <li><a href="<?php echo base_url(); ?>third-party-manufacturing">Private Label Manufacturing</a></li>
            <li><a href="<?php echo base_url(); ?>product-manufacturing">Bulk Orders</a></li>
            <li><a href="<?php echo base_url(); ?>contact">Distributor Enquiry</a></li>
            <li><a href="<?php echo base_url(); ?>contact">Become a Business Partner</a></li>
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

<!-- Floating WhatsApp Widget with Animated Ayurvedic Mascot -->
<style>
  .vp-wa-mascot-wrap {
    position: fixed;
    right: 22px;
    bottom: 22px;
    z-index: 9998;
    display: flex;
    align-items: flex-end;
    gap: 2px;
    pointer-events: none;
  }
  .vp-wa-mascot-wrap > * {
    pointer-events: auto;
  }
  .vp-wa-mascot-box {
    display: flex;
    align-items: flex-end;
    gap: 2px;
    animation: vpMascotSlideOut 0.8s cubic-bezier(0.16, 1, 0.3, 1) 1s both;
  }
  .vp-wa-speech {
    position: relative;
    background: #ffffff;
    color: #0f4a29;
    border: 1.5px solid #0f4a29;
    border-radius: 14px 14px 4px 14px;
    padding: 9px 26px 9px 12px;
    font-family: 'Inter', sans-serif;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.35;
    max-width: 210px;
    box-shadow: 0 10px 25px rgba(15, 74, 41, 0.18);
    text-decoration: none !important;
    transition: transform 0.2s ease;
  }
  .vp-wa-speech:hover {
    transform: translateY(-2px);
    color: #0f4a29;
  }
  .vp-wa-speech-close {
    position: absolute;
    top: 4px;
    right: 6px;
    background: transparent;
    border: none;
    color: #64748b;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
    padding: 2px;
  }
  .vp-wa-boy-svg {
    width: 48px;
    height: 60px;
    margin-right: -4px;
    flex-shrink: 0;
    filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.18));
    animation: vpMascotFloat 3s ease-in-out infinite;
    cursor: pointer;
  }
  .vp-wa-hand {
    transform-origin: 43px 38px;
    animation: vpMascotWave 1.4s ease-in-out infinite;
  }
  .vp-wa-mascot-wrap .floating-whatsapp-widget {
    position: relative !important;
    right: auto !important;
    bottom: auto !important;
    margin: 0 !important;
  }
  @keyframes vpMascotSlideOut {
    0% { opacity: 0; transform: translateX(45px) scale(0.75); }
    100% { opacity: 1; transform: translateX(0) scale(1); }
  }
  @keyframes vpMascotFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
  }
  @keyframes vpMascotWave {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(-18deg); }
    50% { transform: rotate(12deg); }
    75% { transform: rotate(-14deg); }
  }
  @media (max-width: 575px) {
    .vp-wa-mascot-wrap { right: 14px; bottom: 72px; }
    .vp-wa-speech { max-width: 165px; font-size: 11px; padding: 7px 22px 7px 10px; }
    .vp-wa-boy-svg { width: 46px; height: 58px; }
  }
</style>

<div class="vp-wa-mascot-wrap" id="vpWaMascotWrap">
  <div class="vp-wa-mascot-box" id="vpWaMascotBox">
    <div class="vp-wa-speech">
      <button type="button" class="vp-wa-speech-close" aria-label="Close" onclick="document.getElementById('vpWaMascotBox').style.display='none';">&times;</button>
      <a href="https://api.whatsapp.com/send?phone=<?php echo $raw_whatsapp_num; ?>&text=Hello%20Venus%20Products%2C%20how%20can%20I%20inquire%20about%20Ayurvedic%20Manufacturing%3F" target="_blank" rel="noopener" style="color:inherit;text-decoration:none;display:block;">
        Namaste! Need help with Ayurvedic Manufacturing? Click on this icon!
      </a>
    </div>
    <a href="https://api.whatsapp.com/send?phone=<?php echo $raw_whatsapp_num; ?>&text=Hello%20Venus%20Products%2C%20how%20can%20I%20inquire%20about%20Ayurvedic%20Manufacturing%3F" target="_blank" rel="noopener" title="Chat on WhatsApp">
      <svg class="vp-wa-boy-svg" viewBox="0 0 64 80" xmlns="http://www.w3.org/2000/svg">
        <!-- Head -->
        <circle cx="30" cy="20" r="12" fill="#f7c8a0"/>
        <!-- Hair -->
        <path d="M18 18 C18 9, 42 9, 42 18 C38 13, 22 13, 18 18 Z" fill="#1e293b"/>
        <!-- Eyes & Smile -->
        <circle cx="26" cy="20" r="1.6" fill="#0f172a"/>
        <circle cx="34" cy="20" r="1.6" fill="#0f172a"/>
        <path d="M26 25 Q30 28 34 25" stroke="#0f172a" stroke-width="1.6" fill="none" stroke-linecap="round"/>
        <!-- Tilak (Ayurvedic touch) -->
        <rect x="29.2" y="13" width="1.6" height="3.5" rx="0.8" fill="#0f4a29"/>
        <!-- Body / Green Herbal Coat -->
        <path d="M18 33 C18 30, 42 30, 42 33 L44 58 L16 58 Z" fill="#0f4a29"/>
        <path d="M27 32 L30 42 L33 32 Z" fill="#ffffff"/>
        <!-- Leaf badge -->
        <circle cx="24" cy="41" r="2.5" fill="#f59e0b"/>
        <!-- Legs -->
        <rect x="21" y="58" width="6" height="14" rx="3" fill="#1e293b"/>
        <rect x="33" y="58" width="6" height="14" rx="3" fill="#1e293b"/>
        <!-- Left Arm -->
        <path d="M18 35 L11 46" stroke="#0f4a29" stroke-width="4.5" stroke-linecap="round"/>
        <circle cx="11" cy="47" r="2.8" fill="#f7c8a0"/>
        <!-- Waving Right Arm & Hand -->
        <g class="vp-wa-hand">
          <path d="M42 36 L52 24" stroke="#0f4a29" stroke-width="4.5" stroke-linecap="round"/>
          <circle cx="53" cy="23" r="3.2" fill="#f7c8a0"/>
        </g>
      </svg>
    </a>
  </div>
  <a href="https://api.whatsapp.com/send?phone=<?php echo $raw_whatsapp_num; ?>&text=Hello%20Venus%20Products" target="_blank" rel="noopener" class="floating-whatsapp-widget" title="Chat on WhatsApp">
    <i class="fa fa-whatsapp"></i>
  </a>
</div>
<script>
  (function(){
    var box = document.getElementById('vpWaMascotBox');
    if (!box) return;
    try {
      if (localStorage.getItem('vp_wa_mascot_shown') === '1') {
        box.style.display = 'none';
        return;
      }
      localStorage.setItem('vp_wa_mascot_shown', '1');
    } catch (e) {}
    setTimeout(function(){
      box.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      box.style.opacity = '0';
      box.style.transform = 'translateX(40px) scale(0.8)';
      setTimeout(function(){ box.style.display = 'none'; }, 500);
    }, 6000);
  })();
</script>
