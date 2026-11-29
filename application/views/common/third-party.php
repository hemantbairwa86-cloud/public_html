<?php
  $mfg_tp = ManufacturingSectionDetails();
  $tp_img = (!empty($mfg_tp['image']) && file_exists(FCPATH . 'uploads/banners/' . $mfg_tp['image']))
    ? base_url() . 'uploads/banners/' . $mfg_tp['image']
    : base_url() . 'assest/frontend/images/banners/third-party.jpg';
?>
<section class="banner-section py-4">
  <div class="container">
    <div class="vp-tp-compact-card">
      <div class="vp-tp-glow-orb"></div>
      <div class="row align-items-center g-4 position-relative" style="z-index:2;">
        <div class="col-lg-8 col-md-7 col-12">
          <div class="vp-tp-compact-body">
            <span class="vp-tp-compact-pill"><i class="fa fa-industry"></i> Private Label &amp; Contract Mfg</span>
            <h3 class="vp-tp-compact-title">Make Your Own Brand — <span>Third Party Manufacturing</span></h3>
            <p class="vp-tp-compact-desc">Partner with a GMP-certified Ayurvedic manufacturer trusted since 1987 for herbal syrups, oils, capsules &amp; churnas.</p>
            <div class="vp-tp-actions-row">
              <a href="<?php echo base_url('third-party-manufacturing'); ?>" class="vp-tp-compact-btn">
                <span>Explore Manufacturing</span> <i class="fa fa-arrow-right"></i>
              </a>
              <a href="<?php echo base_url('contact'); ?>" class="vp-tp-outline-btn">
                <i class="fa fa-envelope-o"></i> <span>Enquire Now</span>
              </a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-5 col-12 text-center text-md-end">
          <div class="vp-tp-compact-img-wrap">
            <img src="<?php echo $tp_img; ?>" alt="Third Party Manufacturing">
            <span class="vp-tp-img-tag"><i class="fa fa-shield"></i> GMP Certified</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style type="text/css">
.vp-tp-compact-card {
  position: relative;
  overflow: hidden;
  background: linear-gradient(135deg, #052212 0%, #0f4a29 55%, #166534 100%);
  border-radius: 22px;
  padding: 30px 34px;
  box-shadow: 0 16px 40px rgba(15, 74, 41, 0.22);
  border: 1px solid rgba(255, 255, 255, 0.12);
  color: #ffffff;
}
.vp-tp-glow-orb {
  position: absolute;
  top: -60px;
  right: -40px;
  width: 260px;
  height: 260px;
  background: radial-gradient(circle, rgba(245, 158, 11, 0.22) 0%, rgba(245, 158, 11, 0) 70%);
  border-radius: 50%;
  pointer-events: none;
  z-index: 1;
}
.vp-tp-compact-pill {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: rgba(245, 158, 11, 0.16);
  border: 1px solid rgba(245, 158, 11, 0.35);
  color: #fde68a;
  font-family: 'Inter', sans-serif;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.4px;
  padding: 5px 14px;
  border-radius: 30px;
  margin-bottom: 12px;
}
.vp-tp-compact-title {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 27px;
  font-weight: 800;
  color: #ffffff;
  margin-bottom: 8px;
  line-height: 1.25;
}
.vp-tp-compact-title span {
  color: #fbbf24;
}
.vp-tp-compact-desc {
  font-family: 'Inter', sans-serif;
  font-size: 14.5px;
  line-height: 1.6;
  color: #d1fae5;
  max-width: 580px;
  margin-bottom: 20px;
}
.vp-tp-actions-row {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 12px;
}
.banner-section .vp-tp-compact-btn {
  display: inline-flex !important;
  width: auto !important;
  align-items: center;
  gap: 8px;
  background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
  color: #0f172a !important;
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  font-weight: 700;
  padding: 11px 24px;
  border-radius: 30px;
  text-decoration: none !important;
  box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
  transition: all 0.25s ease;
}
.banner-section .vp-tp-compact-btn:hover {
  background: #ffffff;
  color: #0f4a29 !important;
  transform: translateY(-2px);
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
}
.banner-section .vp-tp-compact-btn i {
  transition: transform 0.25s ease;
}
.banner-section .vp-tp-compact-btn:hover i {
  transform: translateX(4px);
}
.banner-section .vp-tp-outline-btn {
  display: inline-flex !important;
  width: auto !important;
  align-items: center;
  gap: 8px;
  background: rgba(255, 255, 255, 0.1);
  border: 1.5px solid rgba(255, 255, 255, 0.35);
  color: #ffffff !important;
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  font-weight: 600;
  padding: 10px 22px;
  border-radius: 30px;
  text-decoration: none !important;
  transition: all 0.25s ease;
}
.banner-section .vp-tp-outline-btn:hover {
  background: rgba(255, 255, 255, 0.2);
  border-color: #ffffff;
  transform: translateY(-2px);
}
.vp-tp-compact-img-wrap {
  position: relative;
  display: inline-block;
  border-radius: 16px;
  padding: 5px;
  background: rgba(255, 255, 255, 0.12);
  border: 1px solid rgba(255, 255, 255, 0.22);
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
}
.vp-tp-compact-img-wrap img {
  width: 100%;
  max-width: 290px;
  height: 170px;
  object-fit: cover;
  border-radius: 12px;
  display: block;
}
.vp-tp-img-tag {
  position: absolute;
  bottom: 12px;
  left: 12px;
  background: rgba(15, 74, 41, 0.92);
  color: #fde68a;
  font-family: 'Inter', sans-serif;
  font-size: 11px;
  font-weight: 700;
  padding: 4px 10px;
  border-radius: 20px;
  border: 1px solid rgba(245, 158, 11, 0.35);
}
@media (max-width: 767px) {
  .vp-tp-compact-card { padding: 22px 18px; border-radius: 16px; }
  .vp-tp-compact-title { font-size: 21px !important; }
  .vp-tp-compact-img-wrap { width: 100%; }
  .vp-tp-compact-img-wrap img { max-width: 100%; height: 155px; }
}
</style>
