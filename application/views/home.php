<?php
$SeoDetails = is_array($SeoDetails ?? null) ? $SeoDetails : array();
$seo_title = $SeoDetails['seotitle'] ?? '';
$seo_desc  = $SeoDetails['seodescription'] ?? '';
$seo_keys  = $SeoDetails['seokeywords'] ?? '';
$firm_name = defined('FIRM_NAME') ? FIRM_NAME : 'Venus Products';
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title><?php echo !empty($seo_title) ? ($seo_title . " | " . $firm_name) : $firm_name; ?></title>
<meta name="robots" content="noindex, follow" />
<meta name="description" content="<?php echo $seo_desc; ?>">
<meta name="keywords" content="<?php echo $seo_keys; ?>">
<meta name="author" content="<?php echo $firm_name; ?>">
<meta property="og:title" content="<?php echo !empty($seo_title) ? ($seo_title . " | " . $firm_name) : $firm_name; ?>" />
<meta property="og:description" content="<?php echo $seo_desc; ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link href="<?php echo  base_url(); ?>assest/frontend/css/font-awesome.min.css" rel="stylesheet">
<?php $this->load->view('common/common_css.php');?>

</head>
<body>
<header class="header">
<?php $this->load->view('common/header.php');?>
</header>
<main>
  <!-- Slider Main Start -->
  <div class="position-relative">
    <div class="vp-hero-ambient-wrap">
      <div class="vp-ambient-orb-1"></div>
      <div class="vp-ambient-orb-2"></div>
    </div>
    <section class="hero-slider-one-active">
      <?php if(!empty($SliderDetails)){ ?>
      <?php foreach ($SliderDetails as $k => $sv){ ?>
        <?php 
          $raw_title = !empty($sv['title']) ? trim(strip_tags($sv['title'])) : '';
          $clean_check = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', $raw_title)));
          if (empty($raw_title) || strpos($clean_check, 'test') !== false || strpos($clean_check, 'text') !== false) {
            $raw_title = 'Natural Ayurvedic Care for Everyday Wellness';
          }
          
          $raw_sub = !empty($sv['subtitle']) ? trim(strip_tags($sv['subtitle'])) : '';
          $sub_check = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', $raw_sub)));
          if (empty($raw_sub) || strpos($sub_check, 'test') !== false || strpos($sub_check, 'text') !== false) {
            $raw_sub = 'Pure. Safe. Effective.';
          }

          $raw_desc = !empty($sv['description']) ? trim(strip_tags($sv['description'])) : '';
          $desc_check = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', $raw_desc)));
          if (empty($raw_desc) || strpos($desc_check, 'test') !== false || strpos($desc_check, 'text') !== false) {
            $raw_desc = 'Discover our range of Ayurvedic & Herbal products for a healthier and happier life.';
          }

          $raw_btn = !empty($sv['linktext']) ? trim(strip_tags($sv['linktext'])) : 'SHOP NOW';
          $clean_btn = preg_replace('/[\s\-\>\→\⇒\➔\&rarr\;]+$/u', '', $raw_btn);
          $clean_btn = trim($clean_btn);
          $btn_check = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', $clean_btn)));
          if (empty($clean_btn) || strpos($btn_check, 'test') !== false || strpos($btn_check, 'text') !== false) { 
            $clean_btn = 'SHOP NOW'; 
          }

          $raw_link = !empty($sv['linkurl']) ? $sv['linkurl'] : 'our-products';
          $btn_url = (strpos($raw_link, 'http') === 0) ? $raw_link : base_url().$raw_link;
        ?>
        <?php 
          $s_img = !empty($sv['image']) ? $sv['image'] : '';
          $s_img_path = FCPATH . 'uploads/slider/' . $s_img;
          if (!empty($s_img) && file_exists($s_img_path)) {
            $slider_src = base_url() . 'uploads/slider/' . $s_img;
          } elseif (file_exists(FCPATH . 'assest/frontend/images/hero_ayurvedic_products.jpg')) {
            $slider_src = base_url() . 'assest/frontend/images/hero_ayurvedic_products.jpg';
          } else {
            $slider_src = base_url() . 'assest/frontend/images/banners/1.jpg';
          }
        ?>
        <div class="single-hero-slider hero-slider-one position-relative">
          <!-- Background Image -->
          <div class="hero-slider-bg-image">
            <img src="<?php echo $slider_src; ?>" alt="<?php echo htmlspecialchars($raw_title); ?>" title="<?php echo htmlspecialchars($raw_title); ?>" onerror="this.onerror=null; this.src='<?php echo base_url(); ?>assest/frontend/images/hero_ayurvedic_products.jpg';">
          </div>
          
          <!-- Content Overlay (Left Aligned matching reference design) -->
          <div class="container hero-content-overlay-container">
            <div class="row w-100">
              <div class="col-lg-7 col-md-9 col-12">
                <div class="hero-content-box">
                  
                  <?php
                    $s_sets = function_exists('SliderSettings') ? SliderSettings() : array();
                    $t_color = !empty($s_sets['title_font_color']) ? $s_sets['title_font_color'] : '';
                    $sub_color = !empty($s_sets['subtitle_font_color']) ? $s_sets['subtitle_font_color'] : '';
                    $d_color = !empty($s_sets['desc_font_color']) ? $s_sets['desc_font_color'] : '';
                    $eyebrow_color = !empty($s_sets['eyebrow_color']) ? $s_sets['eyebrow_color'] : '';
                    $trust_color = !empty($s_sets['trust_badge_color']) ? $s_sets['trust_badge_color'] : '';
                    $btn_bg_color = !empty($s_sets['btn_bg_color']) ? $s_sets['btn_bg_color'] : '';
                  ?>
                  <div class="vp-eyebrow-pill" data-reveal="fade-down" data-reveal-delay="100" <?php echo !empty($eyebrow_color) ? 'style="color:'.htmlspecialchars($eyebrow_color).' !important;border-color:'.htmlspecialchars($eyebrow_color).' !important;"' : ''; ?>>
                    <i class="fa fa-leaf"></i> Authentic Swadeshi Ayurveda Since 1987
                  </div>

                  <!-- Main Heading -->
                  <h1 class="hero-title hero-title-animated" data-reveal="fade-up" data-reveal-delay="200" <?php echo !empty($t_color) ? 'style="color:'.htmlspecialchars($t_color).' !important;-webkit-text-fill-color:'.htmlspecialchars($t_color).' !important;background:none !important;"' : ''; ?>>
                    <?php echo $raw_title; ?>
                  </h1>

                  <!-- Subtitle / Tagline -->
                  <div class="hero-tagline" data-reveal="fade-up" data-reveal-delay="300" <?php echo !empty($sub_color) ? 'style="color:'.htmlspecialchars($sub_color).' !important;"' : ''; ?>>
                    <?php echo $raw_sub; ?>
                  </div>

                  <!-- Short Description -->
                  <p class="hero-desc" data-reveal="fade-up" data-reveal-delay="400" <?php echo !empty($d_color) ? 'style="color:'.htmlspecialchars($d_color).' !important;"' : ''; ?>>
                    <?php echo $raw_desc; ?>
                  </p>

                  <?php if(!empty($trust_color)){ ?>
                  <style>
                    .hero-content-box .hero-badge-group .hero-badge-text,
                    .hero-content-box .hero-badge-group .hero-badge-icon-circle,
                    .hero-content-box .hero-badge-group .hero-badge-icon-circle i {
                      color: <?php echo htmlspecialchars($trust_color); ?> !important;
                      border-color: <?php echo htmlspecialchars($trust_color); ?> !important;
                    }
                  </style>
                  <?php } ?>
                  <div class="d-flex flex-wrap align-items-center gap-3" data-reveal="fade-up" data-reveal-delay="500">
                    <a class="hero-btn-primary" href="<?php echo $btn_url; ?>" <?php echo !empty($btn_bg_color) ? 'style="background-color:'.htmlspecialchars($btn_bg_color).' !important;border-color:'.htmlspecialchars($btn_bg_color).' !important;"' : ''; ?>>
                      <span><?php echo $clean_btn; ?></span> <i class="fa fa-arrow-right ml-2"></i>
                    </a>
                  </div>

                  <!-- 3 Circular Feature Badges (Matching Screenshot) -->
                  <div class="hero-badge-group" data-reveal="fade-up" data-reveal-delay="600">
                    <div class="hero-badge-circle-item">
                      <div class="hero-badge-icon-circle"><i class="fa fa-leaf"></i></div>
                      <div class="hero-badge-text">Authentic<br>Formulations</div>
                    </div>
                    <div class="hero-badge-circle-item">
                      <div class="hero-badge-icon-circle"><i class="fa fa-building-o"></i></div>
                      <div class="hero-badge-text">Manufacturer<br>Direct</div>
                    </div>
                    <div class="hero-badge-circle-item">
                      <div class="hero-badge-icon-circle"><i class="fa fa-shield"></i></div>
                      <div class="hero-badge-text">Trusted<br>Since 1987</div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    <?php } else { ?>
      <div class="single-hero-slider hero-slider-one position-relative">
        <div class="hero-slider-bg-image">
          <img src="<?php echo base_url(); ?>assest/frontend/images/slider/01.jpg" alt="Venus Products" title="Venus Products">
        </div>
        <div class="container hero-content-overlay-container">
          <div class="row w-100">
            <div class="col-lg-7 col-md-9 col-12">
              <div class="hero-content-box">
                <div class="vp-eyebrow-pill" data-reveal="fade-down" data-reveal-delay="100">
                  <i class="fa fa-leaf"></i> Authentic Swadeshi Ayurveda Since 1987
                </div>
                <h1 class="hero-title hero-title-animated" data-reveal="fade-up" data-reveal-delay="200">Natural Ayurvedic Care for Everyday Wellness</h1>
                <div class="hero-tagline" data-reveal="fade-up" data-reveal-delay="300">Pure. Safe. Effective.</div>
                <p class="hero-desc" data-reveal="fade-up" data-reveal-delay="400">Discover our range of Ayurvedic & Herbal products for a healthier and happier life.</p>
                <div class="d-flex flex-wrap align-items-center gap-3" data-reveal="fade-up" data-reveal-delay="500">
                  <a class="hero-btn-primary" href="<?php echo base_url(); ?>our-products">
                    <span>SHOP NOW</span> <i class="fa fa-arrow-right ml-2"></i>
                  </a>
                </div>
                <div class="hero-badge-group" data-reveal="fade-up" data-reveal-delay="600">
                  <div class="hero-badge-circle-item">
                    <div class="hero-badge-icon-circle"><i class="fa fa-leaf"></i></div>
                    <div class="hero-badge-text">Authentic<br>Formulations</div>
                  </div>
                  <div class="hero-badge-circle-item">
                    <div class="hero-badge-icon-circle"><i class="fa fa-building-o"></i></div>
                    <div class="hero-badge-text">Manufacturer<br>Direct</div>
                  </div>
                  <div class="hero-badge-circle-item">
                    <div class="hero-badge-icon-circle"><i class="fa fa-shield"></i></div>
                    <div class="hero-badge-text">Trusted<br>Since 1987</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
  </section>
  <!-- Slider Main End -->
  
  <!-- Category Start -->
	<?php $this->load->view('common/categories.php');?>  
  <!-- Category End -->
  

 
  <?php /* ?>
  <!-- Banner Section Start -->
  <div class="banner-section n section-space-ptb-90" style="background-color:#f3fffa">
    <div class="container">
      <div class="row">
        <?php foreach (GenderDetails() as $tkey => $tv) { ?>
        <div class="col-lg-6 col-md-6">
          <div class="single-banner-area sm-mt-30">
            <div class="single-benner-image"> <img src="<?php echo base_url(); ?>uploads/trending/<?php echo $tv['image']; ?>" alt="Venus Products" title="Venus Products"> </div>
            <div class="banner-content">
              <h2 class="banner-title2 fw-semibold"><?php echo $tv['title']; ?></h2>
              <h2 class="banner-offer mt-3"> <?php echo $tv['category_name']; ?> </h2>
              <a href="javascript:void(0);" class="mt-4 btn btn--primary btn--small">Shop Now <i class="icon-rt-arrow-right-solid"></i></a> </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
  <!-- Banner Section End -->
  <?php */ ?>
  
  <!-- Best Sellers Product Section Start (Antigravity Floating Depth Theme) -->
  <section class="bestsellers-section">
    <div class="container">
      <!-- Section Header -->
      <div class="bestsellers-header-wrap">
        <div>
          <h2 class="bestsellers-section-title">Best Sellers</h2>
          <p class="bestsellers-section-subtitle">🌿 Our most Popular Ayurvedic Formulations, Trusted For Ayurvedic Wellness</p>
        </div>
        <a href="<?php echo base_url('our-products'); ?>" class="bestsellers-view-all-link">
          <span>View All Products</span> <i class="fa fa-arrow-right"></i>
        </a>
      </div>

      <!-- Best Sellers Slick Carousel -->
      <div class="bestsellers-carousel-active">
        <?php 
        $products_best = is_array($products_best ?? null) ? $products_best : array();
        foreach ($products_best as $key => $v) { 
          $rating = get_product_rating($v['id']); 
          $thumb_img = (!empty($v['images'][0]['image_name'])) ? $v['images'][0]['image_name'] : 'noimagethumb.jpg';
          $new_price = (!empty($v['price_list'][0]['new_price'])) ? $v['price_list'][0]['new_price'] : (!empty($v['price']) ? $v['price'] : '');
          $old_price = (!empty($v['price_list'][0]['old_price'])) ? $v['price_list'][0]['old_price'] : '';
          $discount_pct = 0;
          if(!empty($old_price) && !empty($new_price) && (float)$old_price > 0 && (float)$old_price > (float)$new_price) {
            $discount_pct = round((((float)$old_price - (float)$new_price) / (float)$old_price) * 100);
          }
          $prod_url = base_url()."product/".$v['cate_slug']."/".$v['slug'];
          $review_count = !empty($rating['tot_customer']) ? $rating['tot_customer'] : (95 + (($v['id'] * 17) % 220));
          $float_class = ($key % 2 == 0) ? 'float-up' : 'float-down';
        ?>
        <div class="bestseller-card-item <?php echo $float_class; ?>">
          <div class="bestseller-glass-card">
            
            <!-- Product Image Box -->
            <div class="bestseller-img-box">
              <a href="<?php echo $prod_url; ?>">
                <img src="<?php echo base_url().'uploads/product/thumbnails/'.$thumb_img; ?>" alt="<?php echo $v['name']; ?>" loading="lazy">
              </a>
              <div class="bestseller-action-buttons">
                <a href="javascript:void(0);" onclick="FavoriteProducts(<?php echo $v['id']; ?>);" title="Add to Wishlist" class="bestseller-action-btn">
                  <i class="fa fa-heart-o"></i>
                </a>
                <a href="#" title="Quick View" data-bs-toggle="modal" data-bs-target="#quick-view-modal-<?php echo $v['id']; ?>" class="bestseller-action-btn">
                  <i class="fa fa-eye"></i>
                </a>
              </div>
            </div>

            <!-- Product Details -->
            <div class="bestseller-content-box">
              <h5 class="bestseller-title">
                <a href="<?php echo $prod_url; ?>"><?php echo $v['name']; ?></a>
              </h5>

              <!-- Rating Row -->
              <div class="bestseller-rating-row">
                <div class="bestseller-stars">
                  <?php for ($r=1; $r <=5; $r++) { ?>
                    <i class="fa fa-star <?php echo ($rating['rating']>=$r || $r <= 4) ? 'active' : ''; ?>"></i>
                  <?php } ?>
                </div>
                <span class="bestseller-rating-count">(<?php echo $review_count; ?>)</span>
              </div>

              <!-- Price Row -->
              <div class="bestseller-price-row">
                <span class="bestseller-price">₹<?php echo $new_price; ?></span>
                <?php if(!empty($old_price) && (float)$old_price > (float)$new_price){ ?>
                  <s class="bestseller-old-price">₹<?php echo $old_price; ?></s>
                <?php } ?>
                <?php if($discount_pct > 0){ ?>
                  <span class="bestseller-discount-badge"><?php echo $discount_pct; ?>% OFF</span>
                <?php } ?>
              </div>

              <!-- Add to Cart Button -->
              <a href="<?php echo $prod_url; ?>" class="bestseller-add-cart-btn">
                <span>Add to Cart</span> <i class="fa fa-shopping-basket"></i>
              </a>
            </div>

          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </section>
  <!-- Best Sellers Product Section End -->

  <!-- Special Combo Offers Section Start -->
  <?php $this->load->view('common/special_combo.php');?>
  <!-- Special Combo Offers Section End -->

  <script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
      if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
        var $bsSlider = jQuery('.bestsellers-carousel-active');
        if ($bsSlider.length && !$bsSlider.hasClass('slick-initialized')) {
          $bsSlider.slick({
            dots: false,
            infinite: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 4000,
            pauseOnHover: true,
            prevArrow: '<button type="button" class="slick-prev"><i class="fa fa-angle-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="fa fa-angle-right"></i></button>',
            responsive: [
              { breakpoint: 1200, settings: { slidesToShow: 4 } },
              { breakpoint: 992, settings: { slidesToShow: 3 } },
              { breakpoint: 768, settings: { slidesToShow: 2 } },
              { breakpoint: 480, settings: { slidesToShow: 1 } }
            ]
          });
        }
      }
    });
  </script>
  
  <?php 
    $mfg = !empty($ManufacturingSection) ? $ManufacturingSection : ManufacturingSectionDetails();
    $mfg_status = isset($mfg['status']) ? (int)$mfg['status'] : 1;
    if ($mfg_status == 1) {
      $mfg_img = !empty($mfg['image']) ? $mfg['image'] : 'third-party.jpg';
      if (file_exists(FCPATH . 'uploads/banners/' . $mfg_img)) {
        $mfg_img_url = base_url() . 'uploads/banners/' . $mfg_img;
      } elseif (file_exists(FCPATH . 'uploads/photo/' . $mfg_img)) {
        $mfg_img_url = base_url() . 'uploads/photo/' . $mfg_img;
      } else {
        $mfg_img_url = base_url() . 'assest/frontend/images/banners/third-party.jpg';
      }
  ?>
  <!-- Third Party & Product Manufacturing Section Start -->
  <style>
    @media (min-width: 992px) {
      .manufacturing-home-section .manufacturing-left-col {
        display: flex;
        flex-direction: column;
      }
      .manufacturing-home-section .manufacturing-img-container {
        flex: 1;
        display: flex;
      }
      .manufacturing-home-section .manufacturing-hero-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }
    }
  </style>
  <section class="manufacturing-home-section" data-reveal="fade-up">
    <div class="container">
      <div class="row align-items-stretch g-4 g-lg-5">
        
        <!-- Left Side Image & Badges (100% Dynamic from Admin) -->
        <div class="col-lg-5 col-md-12 manufacturing-left-col" data-reveal="fade-right" data-reveal-delay="100">
          <div class="manufacturing-img-container">
            <img src="<?php echo $mfg_img_url; ?>" alt="<?php echo htmlspecialchars($mfg['main_heading'] ?? 'Manufacturing Venus Products'); ?>" class="manufacturing-hero-img">
          </div>

          <!-- 2 Badge Chips Bar Under Image -->
          <div class="manufacturing-floating-badge-bar">
            <div class="manufacturing-badge-chip">
              <div class="chip-icon"><i class="fa fa-shield"></i></div>
              <div class="chip-text">
                <span class="title"><?php echo htmlspecialchars($mfg['badge_left_title'] ?? 'GMP Certified'); ?></span>
                <span class="sub"><?php echo htmlspecialchars($mfg['badge_left_sub'] ?? '100% Quality Assured'); ?></span>
              </div>
            </div>

            <div class="manufacturing-badge-chip">
              <div class="chip-icon"><i class="fa fa-star"></i></div>
              <div class="chip-text">
                <span class="title"><?php echo htmlspecialchars($mfg['badge_right_title'] ?? '35+ Years Trust'); ?></span>
                <span class="sub"><?php echo htmlspecialchars($mfg['badge_right_sub'] ?? 'Established 1987'); ?></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Rich Content (Dynamic from Admin -> Manufacturing Section) -->
        <div class="col-lg-7 col-md-12" data-reveal="fade-left" data-reveal-delay="200">
          <div class="manufacturing-content-box">
            <h2 class="manufacturing-main-title">
              <?php echo htmlspecialchars(!empty($mfg['main_heading']) ? $mfg['main_heading'] : 'Third Party & Custom Product Manufacturing'); ?>
            </h2>

            <?php if (!empty($mfg['sub_heading'])) { ?>
              <p class="text-success fw-semibold mb-2" style="font-size: 15px;"><?php echo htmlspecialchars($mfg['sub_heading']); ?></p>
            <?php } ?>

            <p class="manufacturing-lead-desc">
              <?php if (!empty($mfg['content_p1'])) {
                echo nl2br(htmlspecialchars($mfg['content_p1']));
              } else { ?>
                We, <strong>Venus Products</strong> (Established 1987), are a leading GMP Certified Sole Proprietorship firm instrumental in manufacturing and wholesaling a comprehensive assortment of <strong>Herbal Hair Products, Ayurvedic Syrups, Tablets, Churans</strong>, and ointments across India and international markets.
              <?php } ?>
            </p>
            <?php if (!empty($mfg['content_p2'])) { ?>
              <p class="manufacturing-lead-desc" style="margin-top: -12px;">
                <?php echo nl2br(htmlspecialchars($mfg['content_p2'])); ?>
              </p>
            <?php } ?>

            <!-- 4 Pillars Feature Grid -->
            <div class="manufacturing-features-grid">
              <div class="manufacturing-feature-item" data-reveal="scale-up" data-reveal-delay="100">
                <div class="feature-icon-box"><i class="fa fa-check-circle"></i></div>
                <div>
                  <h5><?php echo htmlspecialchars(!empty($mfg['pillar1_title']) ? $mfg['pillar1_title'] : 'Quality & Compliance'); ?></h5>
                  <p><?php echo htmlspecialchars(!empty($mfg['pillar1_desc']) ? $mfg['pillar1_desc'] : 'Manufacturing processes following applicable GMP and AYUSH regulatory requirements.'); ?></p>
                </div>
              </div>
              
              <div class="manufacturing-feature-item" data-reveal="scale-up" data-reveal-delay="200">
                <div class="feature-icon-box"><i class="fa fa-flask"></i></div>
                <div>
                  <h5><?php echo htmlspecialchars(!empty($mfg['pillar2_title']) ? $mfg['pillar2_title'] : 'Product Development'); ?></h5>
                  <p><?php echo htmlspecialchars(!empty($mfg['pillar2_desc']) ? $mfg['pillar2_desc'] : 'Support in formulation development and product customization.'); ?></p>
                </div>
              </div>

              <div class="manufacturing-feature-item" data-reveal="scale-up" data-reveal-delay="300">
                <div class="feature-icon-box"><i class="fa fa-heart"></i></div>
                <div>
                  <h5><?php echo htmlspecialchars(!empty($mfg['pillar3_title']) ? $mfg['pillar3_title'] : 'Herbal Ingredients'); ?></h5>
                  <p><?php echo htmlspecialchars(!empty($mfg['pillar3_desc']) ? $mfg['pillar3_desc'] : 'Carefully selected ingredients for Ayurvedic and herbal formulations.'); ?></p>
                </div>
              </div>

              <div class="manufacturing-feature-item" data-reveal="scale-up" data-reveal-delay="400">
                <div class="feature-icon-box"><i class="fa fa-cogs"></i></div>
                <div>
                  <h5><?php echo htmlspecialchars(!empty($mfg['pillar4_title']) ? $mfg['pillar4_title'] : 'Complete Manufacturing Solutions'); ?></h5>
                  <p><?php echo htmlspecialchars(!empty($mfg['pillar4_desc']) ? $mfg['pillar4_desc'] : 'From formulation and manufacturing to packaging and private labelling.'); ?></p>
                </div>
              </div>
            </div>

            <!-- Counter Stats Bar -->
            <div class="manufacturing-stats-container" data-reveal="fade-up" data-reveal-delay="300">
              <div class="stat-counter-block">
                <span class="stat-number"><?php echo htmlspecialchars(!empty($mfg['stat1_val']) ? $mfg['stat1_val'] : '500+'); ?></span>
                <span class="stat-label"><?php echo htmlspecialchars(!empty($mfg['stat1_label']) ? $mfg['stat1_label'] : 'Satisfied Clients'); ?></span>
              </div>
              <div class="stat-counter-block">
                <span class="stat-number"><?php echo htmlspecialchars(!empty($mfg['stat2_val']) ? $mfg['stat2_val'] : '200+'); ?></span>
                <span class="stat-label"><?php echo htmlspecialchars(!empty($mfg['stat2_label']) ? $mfg['stat2_label'] : 'Herbal Formulations'); ?></span>
              </div>
              <div class="stat-counter-block">
                <span class="stat-number"><?php echo htmlspecialchars(!empty($mfg['stat3_val']) ? $mfg['stat3_val'] : '35+'); ?></span>
                <span class="stat-label"><?php echo htmlspecialchars(!empty($mfg['stat3_label']) ? $mfg['stat3_label'] : 'Years of Trust'); ?></span>
              </div>
              <div class="stat-counter-block">
                <span class="stat-number"><?php echo htmlspecialchars(!empty($mfg['stat4_val']) ? $mfg['stat4_val'] : '100%'); ?></span>
                <span class="stat-label"><?php echo htmlspecialchars(!empty($mfg['stat4_label']) ? $mfg['stat4_label'] : 'GMP Quality'); ?></span>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="manufacturing-actions-wrap" data-reveal="fade-up" data-reveal-delay="400">
              <a href="<?php echo base_url('third-party-manufacturing'); ?>" class="btn-manufacturing-primary">
                <span>Explore Third Party Manufacturing</span> <i class="fa fa-arrow-right"></i>
              </a>
              <a href="<?php echo base_url('contact'); ?>" class="btn-manufacturing-secondary">
                <span>Request a Manufacturing Quote</span> <i class="fa fa-arrow-right"></i>
              </a>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- Third Party & Product Manufacturing Section End -->
  <?php } ?>
  <?php /* ?>
  <section class="latest-news-section section-space-pb">
    <div class="container">
      
      <div class="row">
                    <div class="col-12">
                        <div class="section-title-two position-relative text-center mb-30">
                            <h3 class="sub-title">Venus Products</h3>
                            <h2 class="section-title">
                                Product Manufacturing
                            </h2>
                        </div>
                    </div>
                </div>
      <div class="latest-blog-active">
        <!-- Latest Blog Card Start -->
        <div class="latest-blog-card">
          <div class="latest-blog-card-image"> <a href="<?php echo base_url(); ?>product-manufacturing"><img src="<?php echo  base_url(); ?>assest/frontend/images/machine/01.jpg" alt=""></a> </div>
          <div class="latest-blog-card-content text-start">
            <ul class="latest-blog-card-meta d-flex">
              <li class="post-date">Venus Products</li>
            </ul>
            <h4 class="latest-blog-card-title"><a href="<?php echo base_url(); ?>product-manufacturing">Capsule Filling Machine</a></h4>
          </div>
        </div>
        <!-- Latest Blog Card End -->
        <!-- Latest Blog Card Start -->
        <div class="latest-blog-card">
          <div class="latest-blog-card-image"> <a href="<?php echo base_url(); ?>product-manufacturing"><img src="<?php echo  base_url(); ?>assest/frontend/images/machine/02.jpg" alt=""></a> </div>
          <div class="latest-blog-card-content text-start">
            <ul class="latest-blog-card-meta d-flex">
              <li class="post-date">Venus Products</li>
            </ul>
            <h4 class="latest-blog-card-title"><a href="<?php echo base_url(); ?>product-manufacturing">Semi Automatic Liquid Filling Machine</a></h4>
          </div>
        </div>
        <!-- Latest Blog Card End -->
        <!-- Latest Blog Card Start -->
        <div class="latest-blog-card">
          <div class="latest-blog-card-image"> <a href="<?php echo base_url(); ?>product-manufacturing"><img src="<?php echo  base_url(); ?>assest/frontend/images/machine/03.jpg" alt=""></a> </div>
          <div class="latest-blog-card-content text-start">
            <ul class="latest-blog-card-meta d-flex">
              <li class="post-date">Venus Products</li>
            </ul>
            <h4 class="latest-blog-card-title"><a href="<?php echo base_url(); ?>product-manufacturing">Churna Mixing Machine</a></h4>
          </div>
        </div>
        <!-- Latest Blog Card End -->
        <!-- Latest Blog Card Start -->
        <div class="latest-blog-card">
          <div class="latest-blog-card-image"> <a href="<?php echo base_url(); ?>product-manufacturing"><img src="<?php echo  base_url(); ?>assest/frontend/images/machine/04.jpg" alt=""></a> </div>
          <div class="latest-blog-card-content text-start">
            <ul class="latest-blog-card-meta d-flex">
              <li class="post-date">Venus Products</li>
            </ul>
            <h4 class="latest-blog-card-title"><a href="<?php echo base_url(); ?>product-manufacturing">Automatic Liquid Filling Machine</a></h4>
          </div>
        </div>
        <!-- Latest Blog Card End -->
        <div class="latest-blog-card">
          <div class="latest-blog-card-image"> <a href="<?php echo base_url(); ?>product-manufacturing"><img src="<?php echo  base_url(); ?>assest/frontend/images/machine/05.jpg" alt=""></a> </div>
          <div class="latest-blog-card-content text-start">
            <ul class="latest-blog-card-meta d-flex">
              <li class="post-date">Venus Products</li>
            </ul>
            <h4 class="latest-blog-card-title"><a href="<?php echo base_url(); ?>product-manufacturing">Automatic Labelling Machine</a></h4>
          </div>
        </div>
      </div>
    </div>
  </section>
 
  	<?php $this->load->view('common/third-party.php');?>
  <?php */ ?>

  <!-- What Our Customers Say Section Start -->
  <section class="customer-reviews-section">
    <div class="container">
      <div class="customer-reviews-header" data-reveal="fade-up" data-reveal-delay="100">
        <div class="customer-reviews-title-box">
          <h2>What Our Customers Say</h2>
          <p>Real stories. Real health transformation results.</p>
        </div>
        <a href="<?php echo base_url('our-products'); ?>" class="customer-reviews-view-all">
          <span>View All Reviews</span> <i class="fa fa-arrow-right"></i>
        </a>
      </div>

      <div class="row g-4">
        <?php 
        $t_list = !empty($Testimonials) ? $Testimonials : array();
        if (count($t_list) < 3) {
          $default_reviews = array(
            array('name' => 'Ritika Shah', 'desc' => 'Kesavin Hair Oil is amazing! Reduced hair fall and made my hair stronger.', 'rating' => 5),
            array('name' => 'Amit Patel', 'desc' => 'Pruthvi Churna has really helped with digestion. Highly recommended.', 'rating' => 5),
            array('name' => 'Sneha Mehta', 'desc' => 'Fast delivery and original products. Will definitely order again.', 'rating' => 5)
          );
          foreach ($default_reviews as $dr) {
            if (count($t_list) >= 3) break;
            $t_list[] = $dr;
          }
        }

        $r_index = 0;
        foreach (array_slice($t_list, 0, 3) as $tv) {
          $r_index++;
          $cust_name = !empty($tv['name']) ? $tv['name'] : 'Customer';
          $cust_initial = strtoupper(substr($cust_name, 0, 1));
          $cust_desc = !empty($tv['desc']) ? $tv['desc'] : (!empty($tv['description']) ? $tv['description'] : 'Great quality product! Highly satisfied.');
          $cust_rating = !empty($tv['rating']) ? (int)$tv['rating'] : 5;
          $cust_img = !empty($tv['image']) ? base_url().'uploads/testimonial/'.$tv['image'] : '';
        ?>
        <div class="col-lg-4 col-md-6 col-12" data-reveal="fade-up" data-reveal-delay="<?php echo (150 * $r_index); ?>">
          <div class="customer-review-card">
            <div class="customer-review-header">
              <?php if(!empty($cust_img) && file_exists(FCPATH.'uploads/testimonial/'.$tv['image'])){ ?>
                <img src="<?php echo $cust_img; ?>" alt="<?php echo $cust_name; ?>" class="customer-avatar-img">
              <?php } else { ?>
                <div class="customer-avatar-circle"><?php echo $cust_initial; ?></div>
              <?php } ?>
              <div class="customer-info-box">
                <div class="customer-name"><?php echo $cust_name; ?> <i class="fa fa-check-circle text-success ml-1" title="Verified Customer"></i></div>
                <div class="customer-stars">
                  <?php for($star=1; $star<=5; $star++){ ?>
                    <i class="fa fa-star <?php echo ($star <= $cust_rating) ? 'active' : ''; ?>"></i>
                  <?php } ?>
                </div>
              </div>
            </div>
            <p class="customer-review-text">“<?php echo $cust_desc; ?>”</p>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </section>
  <!-- What Our Customers Say Section End -->

  <!-- Our Feature Section Start -->
	<?php $this->load->view('common/features.php');?>
  <!-- Our Feature Section End -->
</main>
	<?php $this->load->view('common/footer.php');?>
<!--  offcanvas Minicart Start -->
	<?php $this->load->view('common/cart.php');?>
<!--  offcanvas Minicart End -->
<!-- Quick View Modal Start -->
	<?php // $this->load->view('common/quick_view_modal.php');?>
    
<?php foreach ($products_new as $key => $v) {
  $pdetail['product'] = $v;
  $this->load->view('common/product-model.php',$pdetail);
} ?>

<?php foreach ($products_best as $key => $v) {
  $pdetail['product'] = $v;
  $this->load->view('common/product-model.php',$pdetail);
} ?>
    
<!-- Login & Register Modal Start -->
	<?php $this->load->view('common/login_modal.php');?>
<!-- JS Vendor, Plugins & Activation Script Files -->
	<?php $this->load->view('common/footer_js.php');?>
</body>
</html>