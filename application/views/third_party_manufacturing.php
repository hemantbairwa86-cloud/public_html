<!doctype html>
<html class="no-js" lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title><?php if(!empty($SeoDetails['seotitle'])){ echo $SeoDetails['seotitle']." | ".FIRM_NAME; }else { echo "Third Party Manufacturing | ".FIRM_NAME; } ?></title>
<meta name="description" content="<?php echo $SeoDetails['seodescription'] ?? 'Third Party & Private Label Ayurvedic Product Manufacturing by Venus Products';?>">
<meta name="keywords" content="<?php echo $SeoDetails['seokeywords'] ?? 'third party manufacturing, ayurvedic private label, gmp certified, herbal contract manufacturing';?>">
<meta name="author" content="<?php echo FIRM_NAME; ?>">
<meta property="og:title" content="<?php echo ($SeoDetails['seotitle'] ?? 'Third Party Manufacturing')." | ".FIRM_NAME;?>" />
<meta property="og:description" content="<?php echo $SeoDetails['seodescription'] ?? 'GMP Certified Ayurvedic Contract Manufacturing';?>" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link href="<?php echo base_url(); ?>assest/frontend/css/font-awesome.min.css" rel="stylesheet">
<?php $this->load->view('common/common_css.php');?>
</head>
<body>
<header class="header">
  <?php $this->load->view('common/header.php');?>
</header>
<main>
  <!-- Hero Section Start -->
  <section class="vp-mfg-hero text-center" data-reveal="fade-down">
    <div class="container position-relative" style="z-index: 2;">
      <div class="vp-hero-pill-tag">
        <i class="fa fa-cogs"></i> GMP Certified & Private Label Manufacturing
      </div>
      <h1>Third Party & Contract Manufacturing</h1>
      <p>Partner with Venus Products for export-quality Ayurvedic syrup, oil, tablet, and churna formulation under your brand name.</p>
      <ul class="breadcrumb-page-list justify-content-center">
        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
        <li class="breadcrumb-item active">Third Party Manufacturing</li>
      </ul>
    </div>
  </section>
  <!-- Hero Section End -->

  <!-- Key Strengths Grid Start -->
  <section class="py-5 bg-light" data-reveal="fade-up">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-3 col-md-6" data-reveal="fade-up" data-reveal-delay="100">
          <div class="vp-mfg-strength-card">
            <div class="vp-mfg-icon-box">
              <i class="fa fa-leaf"></i>
            </div>
            <h4>100% Herbal & Pure</h4>
            <p>Formulated using authentic Swadeshi herbs adhering to centuries-old Ayurvedic traditions.</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6" data-reveal="fade-up" data-reveal-delay="200">
          <div class="vp-mfg-strength-card">
            <div class="vp-mfg-icon-box">
              <i class="fa fa-shield"></i>
            </div>
            <h4>GMP Certified Facility</h4>
            <p>Produced in state-of-the-art facilities equipped with modern quality control protocols.</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6" data-reveal="fade-up" data-reveal-delay="300">
          <div class="vp-mfg-strength-card">
            <div class="vp-mfg-icon-box">
              <i class="fa fa-flask"></i>
            </div>
            <h4>Custom Formulations</h4>
            <p>Dedicated R&D team capable of creating customized dosage forms and tailored ingredients.</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6" data-reveal="fade-up" data-reveal-delay="400">
          <div class="vp-mfg-strength-card">
            <div class="vp-mfg-icon-box">
              <i class="fa fa-globe"></i>
            </div>
            <h4>Pan-India & Global Reach</h4>
            <p>Reliable logistics network supplying across India and exporting to overseas markets.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Key Strengths Grid End -->

  <!-- Detailed Manufacturing Content Start -->
  <section class="py-5" data-reveal="fade-up">
    <div class="container">
      <div class="row g-5 align-items-center mb-5">
        <!-- Left Column: Highlights Box -->
        <div class="col-lg-5" data-reveal="fade-right">
          <div class="p-4 rounded-4 text-white position-relative" style="background: linear-gradient(135deg, #0f4a29 0%, #186e3c 100%); box-shadow: 0 10px 30px rgba(15,74,41,0.2);">
            <div class="d-inline-block px-3 py-1 bg-white text-dark rounded-pill fw-bold mb-3 style='font-size:12px;'">
              <i class="fa fa-star text-warning"></i> ESTABLISHED 1987
            </div>
            <h3 class="text-white fw-bold mb-3" style="font-family:'Playfair Display', serif;">Your Trusted Herbal Manufacturing Partner</h3>
            <p style="color:#d1e5d9; font-size:14px; line-height:1.6;" class="mb-4">
              We "Venus Products" are a Sole Proprietorship Firm, instrumental in manufacturing and wholesaling a comprehensive assortment of Herbal Hair Products, Ayurvedic Syrups, Tablets, Churnas, and specialized wellness solutions.
            </p>

            <ul class="list-unstyled mb-4" style="font-size:14px; color:#ffffff;">
              <li class="mb-2"><i class="fa fa-check-circle text-warning me-2"></i> FDA Approved Formulations</li>
              <li class="mb-2"><i class="fa fa-check-circle text-warning me-2"></i> Complete Private Label Packaging</li>
              <li class="mb-2"><i class="fa fa-check-circle text-warning me-2"></i> Strict Toxicity & Stability Testing</li>
              <li class="mb-2"><i class="fa fa-check-circle text-warning me-2"></i> Competitive Cost Structure</li>
            </ul>

            <a href="<?php echo base_url('contact'); ?>" class="btn btn-warning fw-bold text-dark rounded-pill px-4 py-2" style="font-size:13.5px;">
              Request Inquiry <i class="fa fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>

        <!-- Right Column: Text Content -->
        <div class="col-lg-7" data-reveal="fade-left">
          <h2 class="fw-bold text-dark mb-3" style="font-family:'Playfair Display', serif;">
            Pioneering Excellence in <span style="color:#0f4a29;">Ayurvedic Healthcare</span>
          </h2>
          <p class="text-secondary" style="font-size:14.5px; line-height:1.7;">
            We, Venus Products, have forayed into the pharmaceutical industry with a noble vision of serving mankind with highly effective Herbal Ayurvedic Medicines. As an eminent Manufacturer, Exporter, and Supplier, we formulate high-potency products including Hair Growth Care, Joint & Arthritis Oils, Cough Syrups, Stone Syrups, Liver Tonics, and Digestives.
          </p>
          <p class="text-secondary" style="font-size:14.5px; line-height:1.7;">
            Our products conform to modern analytical standards of drug development — from stability studies to multi-phase safety evaluations. Each formulation undergoes extensive research to ensure maximum effectiveness, purity, and safety.
          </p>

          <div class="row g-3 mt-3">
            <div class="col-sm-6">
              <div class="p-3 bg-light rounded-3 border">
                <h5 class="fw-bold text-dark mb-1" style="font-size:15px;"><i class="fa fa-eye text-success me-2"></i> Our Vision</h5>
                <p class="text-muted mb-0" style="font-size:13px;">To provide FDA-approved quality Ayurvedic remedies nationwide under strict quality control.</p>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="p-3 bg-light rounded-3 border">
                <h5 class="fw-bold text-dark mb-1" style="font-size:15px;"><i class="fa fa-bullseye text-success me-2"></i> Our Mission</h5>
                <p class="text-muted mb-0" style="font-size:13px;">Empowering healthcare entrepreneurs under the vision of Atmanirbhar Swadeshi Ayurveda.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 4-Step Process Bar Start -->
      <div class="mt-5" data-reveal="fade-up">
        <div class="text-center mb-4">
          <h3 class="fw-bold text-dark" style="font-family:'Playfair Display', serif;">Our 4-Step Manufacturing Workflow</h3>
          <p class="text-muted" style="font-size:14px;">From initial inquiry to final private-labeled product delivery</p>
        </div>

        <div class="row g-4">
          <div class="col-lg-3 col-md-6">
            <div class="vp-process-step-card">
              <span class="vp-process-step-num">01</span>
              <h5>Consultation</h5>
              <p>Understanding your product requirements, target market, and formulation specs.</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="vp-process-step-card">
              <span class="vp-process-step-num">02</span>
              <h5>R&D & Sampling</h5>
              <p>Formulating lab batches, testing purity, and securing sample approvals.</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="vp-process-step-card">
              <span class="vp-process-step-num">03</span>
              <h5>GMP Production</h5>
              <p>High-volume automated manufacturing in cleanroom GMP environment.</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="vp-process-step-card">
              <span class="vp-process-step-num">04</span>
              <h5>Packaging & Delivery</h5>
              <p>Custom branding, leakproof packaging, and prompt nationwide dispatch.</p>
            </div>
          </div>
        </div>
      </div>
      <!-- 4-Step Process Bar End -->
    </div>
  </section>
  <!-- Detailed Manufacturing Content End -->

  <!-- Stat Counter Bar Start -->
  <?php if(!empty($counter)){ ?>
  <section class="py-5 bg-light border-top border-bottom" data-reveal="fade-up">
    <div class="container">
      <div class="row g-4 text-center">
        <div class="col-lg-3 col-sm-6">
          <div class="vp-mfg-stat-box">
            <div class="count"><?php echo $counter[0]['value'] ?? '500+'; ?></div>
            <div class="label">Satisfied Business Clients</div>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6">
          <div class="vp-mfg-stat-box">
            <div class="count"><?php echo $counter[1]['value'] ?? '100+'; ?></div>
            <div class="label">Ayurvedic Formulations</div>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6">
          <div class="vp-mfg-stat-box">
            <div class="count"><?php echo $counter[2]['value'] ?? '35+'; ?></div>
            <div class="label">Years Manufacturing Experience</div>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6">
          <div class="vp-mfg-stat-box">
            <div class="count"><?php echo $counter[3]['value'] ?? '50+'; ?></div>
            <div class="label">Cities & Export Outlets</div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php } ?>
  <!-- Stat Counter Bar End -->

  <!-- Newsletter & Features -->
  <?php $this->load->view('common/newsletter.php');?>
  <?php $this->load->view('common/features.php');?>
</main>
<?php $this->load->view('common/footer.php');?>
<?php $this->load->view('common/cart.php');?>
<?php $this->load->view('common/quick_view_modal.php');?>
<?php $this->load->view('common/login_modal.php');?>
<?php $this->load->view('common/footer_js.php');?>
</body>
</html>