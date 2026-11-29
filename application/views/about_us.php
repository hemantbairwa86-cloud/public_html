<!doctype html>
<html class="no-js" lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title><?php if($SeoDetails['seotitle']!=""){ echo $SeoDetails['seotitle']." | ".FIRM_NAME; }else { echo FIRM_NAME; } ?></title>
<meta name="description" content="<?php echo $SeoDetails['seodescription'];?>">
<meta name="keywords" content="<?php echo $SeoDetails['seokeywords'];?>">
<meta name="author" content="<?php echo FIRM_NAME; ?>">
<meta property="og:title" content="<?php echo $SeoDetails['seotitle'];?> | <?php echo FIRM_NAME; ?>" />
<meta property="og:description" content="<?php echo $SeoDetails['seodescription'];?>" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<?php $this->load->view('common/common_css.php');?>
<style type="text/css">
/* ==========================================================================
   ABOUT COMPANY PAGE — HOMEPAGE AYURVEDIC EMERALD & GOLD UI
   ========================================================================== */
.vp-about-section {
  background: #fafbfd;
  padding: 50px 0 60px 0;
}

.vp-about-story-card {
  background: #ffffff;
  border: 1.5px solid #e2e8f0;
  border-radius: 22px;
  padding: 36px;
  box-shadow: 0 10px 35px rgba(15, 74, 41, 0.06);
  margin-bottom: 36px;
}

.vp-about-img-wrap {
  position: relative;
  border-radius: 18px;
  overflow: hidden;
  border: 1px solid #e2e8f0;
  box-shadow: 0 14px 32px rgba(15, 74, 41, 0.12);
}
.vp-about-img-wrap img {
  width: 100%;
  height: 100%;
  min-height: 340px;
  object-fit: cover;
  display: block;
}
.vp-about-est-badge {
  position: absolute;
  bottom: 16px;
  left: 16px;
  background: rgba(15, 74, 41, 0.94);
  color: #ffffff;
  padding: 10px 18px;
  border-radius: 14px;
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
}
.vp-about-est-badge i {
  color: #f59e0b;
  font-size: 16px;
}

.vp-about-heading {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 32px;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.25;
  margin-bottom: 16px;
}
.vp-about-heading span {
  color: #0f4a29;
}
.vp-about-lead {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  line-height: 1.75;
  color: #475569;
  margin-bottom: 14px;
}

.vp-about-highlights {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 20px;
}
.vp-about-chip {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: rgba(15, 74, 41, 0.07);
  border: 1px solid rgba(15, 74, 41, 0.16);
  color: #0f4a29;
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 700;
  padding: 8px 16px;
  border-radius: 30px;
}
.vp-about-chip i {
  color: #f59e0b;
}

/* Vision & Mission Cards */
.vp-about-vm-card {
  background: #ffffff;
  border: 1.5px solid #e2e8f0;
  border-radius: 20px;
  padding: 32px 28px;
  height: 100%;
  box-shadow: 0 6px 24px rgba(0, 0, 0, 0.04);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
  overflow: hidden;
}
.vp-about-vm-card:hover {
  transform: translateY(-5px);
  border-color: rgba(15, 74, 41, 0.35);
  box-shadow: 0 16px 36px rgba(15, 74, 41, 0.1);
}
.vp-about-vm-icon {
  width: 54px;
  height: 54px;
  border-radius: 14px;
  background: linear-gradient(135deg, #0f4a29 0%, #186e3c 100%);
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  margin-bottom: 18px;
  box-shadow: 0 6px 16px rgba(15, 74, 41, 0.22);
}
.vp-about-vm-card h3 {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 24px;
  font-weight: 700;
  color: #0f4a29;
  margin-bottom: 12px;
}
.vp-about-vm-card p {
  font-family: 'Inter', sans-serif;
  font-size: 14.5px;
  line-height: 1.7;
  color: #475569;
  margin-bottom: 12px;
}
.vp-pillar-badges {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin: 14px 0;
}
.vp-pillar-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: #fef3c7;
  color: #92400e;
  border: 1px solid #fde68a;
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 700;
  padding: 6px 14px;
  border-radius: 25px;
}

/* Emerald Stats Banner */
.vp-about-stats-band {
  background: linear-gradient(135deg, #062b16 0%, #0f4a29 55%, #176839 100%);
  border-radius: 22px;
  padding: 42px 28px;
  margin-top: 40px;
  color: #ffffff;
  box-shadow: 0 16px 40px rgba(15, 74, 41, 0.22);
}
.vp-about-stat-item {
  text-align: center;
  padding: 14px 10px;
  border-right: 1px dashed rgba(255, 255, 255, 0.22);
}
.vp-about-stat-item:last-child {
  border-right: none;
}
.vp-about-stat-icon {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.14);
  color: #f59e0b;
  font-size: 20px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 12px;
}
.vp-about-stat-num {
  font-family: 'Playfair Display', serif;
  font-size: 36px;
  font-weight: 800;
  color: #ffffff;
  line-height: 1.1;
  margin-bottom: 6px;
}
.vp-about-stat-label {
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  font-weight: 600;
  color: #a7f3d0;
  margin: 0;
}

@media (max-width: 991px) {
  .vp-about-story-card { padding: 24px 20px; }
  .vp-about-heading { font-size: 26px; }
  .vp-about-stat-item { border-right: none; border-bottom: 1px dashed rgba(255, 255, 255, 0.18); }
  .vp-about-stat-item:last-child { border-bottom: none; }
}
@media (max-width: 767px) {
  .vp-about-section { padding: 28px 0 40px 0; }
  .vp-about-img-wrap img { min-height: 230px; }
  .vp-about-heading { font-size: 22px !important; }
  .vp-about-vm-card { padding: 22px 18px; }
  .vp-about-stats-band { padding: 28px 16px; border-radius: 16px; }
  .vp-about-stat-num { font-size: 28px; }
}
</style>
</head>
<body>
<header class="header">
  <?php $this->load->view('common/header.php');?>
</header>
<main>
  <?php $about = AboutCompanyDetails(); ?>
  <!-- Modern Hero Breadcrumb Banner -->
  <section class="vp-shop-hero-banner mb-0" data-reveal="fade-down">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-8 col-md-8 col-12">
          <div class="vp-eyebrow-pill mb-2">
            <i class="fa fa-leaf"></i> <?php echo htmlspecialchars(!empty($about['hero_badge']) ? $about['hero_badge'] : 'Authentic Swadeshi Ayurveda Since 1987'); ?>
          </div>
          <h1 class="vp-shop-hero-title"><?php echo htmlspecialchars(!empty($about['hero_title']) ? $about['hero_title'] : 'About ' . FIRM_NAME); ?></h1>
          <ul class="vp-shop-breadcrumb-list">
            <li><a href="<?php echo base_url(); ?>">Home</a></li>
            <li class="sep">/</li>
            <li><a href="javascript:void(0);">About</a></li>
            <li class="sep">/</li>
            <li class="active">About Company</li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4 d-none d-md-block text-end">
          <img src="<?php echo base_url(); ?>assest/frontend/images/banners/mortar-herbs.png" alt="Ayurvedic Herbs" class="img-fluid" style="max-height: 140px; filter: drop-shadow(0 10px 20px rgba(15,74,41,0.15));" onerror="this.style.display='none';">
        </div>
      </div>
    </div>
  </section>

  <!-- Main About Company Content -->
  <section class="vp-about-section">
    <div class="container">

      <!-- Story Split Card -->
      <?php
        $about_img = !empty($about['story_image']) && file_exists(FCPATH . 'uploads/banners/' . $about['story_image'])
          ? base_url() . 'uploads/banners/' . $about['story_image']
          : base_url() . 'assest/frontend/images/banners/third-party.jpg';
      ?>
      <div class="vp-about-story-card" data-reveal="fade-up">
        <div class="row g-4 align-items-center">
          <div class="col-lg-5 col-md-12">
            <div class="vp-about-img-wrap">
              <img src="<?php echo $about_img; ?>" alt="<?php echo htmlspecialchars($about['hero_title'] ?? FIRM_NAME); ?>">
              <?php if(!empty($about['image_badge_text'])) { ?>
              <div class="vp-about-est-badge">
                <i class="fa fa-shield"></i> <?php echo htmlspecialchars($about['image_badge_text']); ?>
              </div>
              <?php } ?>
            </div>
          </div>

          <div class="col-lg-7 col-md-12">
            <?php if(!empty($about['story_badge'])) { ?>
            <div class="vp-eyebrow-pill mb-2">
              <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($about['story_badge']); ?>
            </div>
            <?php } ?>
            <h2 class="vp-about-heading">
              <?php echo htmlspecialchars(!empty($about['story_heading']) ? $about['story_heading'] : FIRM_NAME . ' — GMP Certified Wellness Pioneer'); ?>
            </h2>

            <?php if(!empty($about['story_p1'])) { ?>
              <p class="vp-about-lead"><?php echo nl2br(htmlspecialchars($about['story_p1'])); ?></p>
            <?php } ?>
            <?php if(!empty($about['story_p2'])) { ?>
              <p class="vp-about-lead"><?php echo nl2br(htmlspecialchars($about['story_p2'])); ?></p>
            <?php } ?>
            <?php if(!empty($about['story_p3'])) { ?>
              <p class="vp-about-lead mb-0"><?php echo nl2br(htmlspecialchars($about['story_p3'])); ?></p>
            <?php } ?>

            <div class="vp-about-highlights">
              <?php if(!empty($about['highlight_1'])) { ?>
                <span class="vp-about-chip"><i class="fa fa-flask"></i> <?php echo htmlspecialchars($about['highlight_1']); ?></span>
              <?php } ?>
              <?php if(!empty($about['highlight_2'])) { ?>
                <span class="vp-about-chip"><i class="fa fa-certificate"></i> <?php echo htmlspecialchars($about['highlight_2']); ?></span>
              <?php } ?>
              <?php if(!empty($about['highlight_3'])) { ?>
                <span class="vp-about-chip"><i class="fa fa-globe"></i> <?php echo htmlspecialchars($about['highlight_3']); ?></span>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Vision & Mission Cards -->
      <div class="row g-4">
        <div class="col-lg-6 col-md-12" data-reveal="fade-up" data-reveal-delay="100">
          <div class="vp-about-vm-card">
            <div class="vp-about-vm-icon"><i class="fa fa-eye"></i></div>
            <h3><?php echo htmlspecialchars(!empty($about['vision_title']) ? $about['vision_title'] : 'Our Vision'); ?></h3>
            <?php if(!empty($about['vision_p1'])) { ?>
              <p><?php echo nl2br(htmlspecialchars($about['vision_p1'])); ?></p>
            <?php } ?>
            <?php if(!empty($about['vision_p2'])) { ?>
              <p class="mb-0"><?php echo nl2br(htmlspecialchars($about['vision_p2'])); ?></p>
            <?php } ?>
          </div>
        </div>

        <div class="col-lg-6 col-md-12" data-reveal="fade-up" data-reveal-delay="200">
          <div class="vp-about-vm-card">
            <div class="vp-about-vm-icon"><i class="fa fa-bullseye"></i></div>
            <h3><?php echo htmlspecialchars(!empty($about['mission_title']) ? $about['mission_title'] : 'Our Mission'); ?></h3>
            <?php if(!empty($about['mission_p1'])) { ?>
              <p><?php echo nl2br(htmlspecialchars($about['mission_p1'])); ?></p>
            <?php } ?>
            <?php if(!empty($about['mission_pillar_intro'])) { ?>
              <div class="small fw-bold text-dark"><?php echo htmlspecialchars($about['mission_pillar_intro']); ?></div>
            <?php } ?>
            <div class="vp-pillar-badges">
              <?php if(!empty($about['mission_pillar_1'])) { ?>
                <span class="vp-pillar-badge"><i class="fa fa-flag"></i> <?php echo htmlspecialchars($about['mission_pillar_1']); ?></span>
              <?php } ?>
              <?php if(!empty($about['mission_pillar_2'])) { ?>
                <span class="vp-pillar-badge"><i class="fa fa-leaf"></i> <?php echo htmlspecialchars($about['mission_pillar_2']); ?></span>
              <?php } ?>
            </div>
            <?php if(!empty($about['mission_footer'])) { ?>
              <p class="mb-0 fw-semibold text-success"><?php echo htmlspecialchars($about['mission_footer']); ?></p>
            <?php } ?>
          </div>
        </div>
      </div>

      <!-- Dynamic Counter Stats Band -->
      <div class="vp-about-stats-band" data-reveal="fade-up" data-reveal-delay="150">
        <div class="row g-3">
          <div class="col-lg-3 col-sm-6 col-6">
            <div class="vp-about-stat-item">
              <div class="vp-about-stat-icon"><i class="fa fa-heart"></i></div>
              <div class="vp-about-stat-num counter"><?php echo isset($counter[0]['value']) ? $counter[0]['value'] : '500+'; ?></div>
              <p class="vp-about-stat-label">Satisfied Clients</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6 col-6">
            <div class="vp-about-stat-item">
              <div class="vp-about-stat-icon"><i class="fa fa-flask"></i></div>
              <div class="vp-about-stat-num counter"><?php echo isset($counter[1]['value']) ? $counter[1]['value'] : '200+'; ?></div>
              <p class="vp-about-stat-label">Total Products</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6 col-6">
            <div class="vp-about-stat-item">
              <div class="vp-about-stat-icon"><i class="fa fa-industry"></i></div>
              <div class="vp-about-stat-num counter"><?php echo isset($counter[2]['value']) ? $counter[2]['value'] : '35+'; ?></div>
              <p class="vp-about-stat-label">Manufacturing</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6 col-6">
            <div class="vp-about-stat-item">
              <div class="vp-about-stat-icon"><i class="fa fa-globe"></i></div>
              <div class="vp-about-stat-num counter"><?php echo isset($counter[3]['value']) ? $counter[3]['value'] : '100+'; ?></div>
              <p class="vp-about-stat-label">Cities Covered</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <?php $this->load->view('common/third-party.php');?>
  <!-- Our Feature Section Start -->
  <?php $this->load->view('common/features.php');?>
  <!-- Our Feature Section End -->
</main>
<?php $this->load->view('common/footer.php');?>
<!--  offcanvas Minicart Start -->
<?php $this->load->view('common/cart.php');?>
<!--  offcanvas Minicart End -->
<!-- Quick View Modal Start -->
<?php $this->load->view('common/quick_view_modal.php');?>
<!-- Login & Register Modal Start -->
<?php $this->load->view('common/login_modal.php');?>
<!-- JS Vendor, Plugins & Activation Script Files -->
<?php $this->load->view('common/footer_js.php');?>
</body>
</html>
