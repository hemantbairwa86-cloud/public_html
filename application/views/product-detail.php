<!doctype html>
<html class="no-js" lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>
<?php if($SeoDetails['seotitle']!=""){ echo $SeoDetails['seotitle']." | ".FIRM_NAME; }else { echo FIRM_NAME; } ?>
</title>
<meta name="description" content="<?php echo $SeoDetails['seodescription'];?>">
<meta name="keywords" content="<?php echo $SeoDetails['seokeywords'];?>">
<meta name="author" content=" <?php echo FIRM_NAME ; ?>">
<meta property="og:title" content="<?php echo $SeoDetails['seotitle'];?> |   <?php echo FIRM_NAME ; ?>" />
<meta property="og:description" content="<?php echo $SeoDetails['seodescription'];?>" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<?php $this->load->view('common/common_css.php');?>
<style type="text/css">
/* ==========================================================================
   PRODUCT DETAIL PAGE — HOMEPAGE AYURVEDIC EMERALD & GOLD UI
   ========================================================================== */
.vp-pd-section {
  background: #fafbfd;
  padding: 20px 0 60px 0;
}

/* Gallery Card */
.vp-pd-gallery-card {
  background: #ffffff;
  border: 1.5px solid #e2e8f0;
  border-radius: 20px;
  padding: 20px;
  box-shadow: 0 8px 30px rgba(15, 74, 41, 0.06);
  position: relative;
}
.vp-pd-badge-float {
  position: absolute;
  top: 16px;
  left: 16px;
  z-index: 5;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(15, 74, 41, 0.92);
  color: #ffffff;
  font-family: 'Inter', sans-serif;
  font-size: 11.5px;
  font-weight: 700;
  padding: 5px 12px;
  border-radius: 30px;
  box-shadow: 0 4px 12px rgba(15, 74, 41, 0.22);
}
.vp-pd-badge-float i {
  color: #f59e0b;
}
.vp-pd-gallery-card .product-details-images {
  border-radius: 14px;
  overflow: hidden;
  background: #ffffff;
  border: 1px solid #f1f5f9;
}
.vp-pd-gallery-card .lg-image img {
  width: 100%;
  max-height: 430px;
  object-fit: contain;
  margin: 0 auto;
}
.vp-pd-gallery-card .product-details-thumbs {
  margin-top: 14px;
}
.vp-pd-gallery-card .product-details-thumbs .sm-image {
  padding: 4px;
  cursor: pointer;
}
.vp-pd-gallery-card .product-details-thumbs .sm-image img {
  border-radius: 10px;
  border: 1.5px solid #e2e8f0;
  padding: 4px;
  background: #ffffff;
  transition: all 0.25s ease;
}
.vp-pd-gallery-card .product-details-thumbs .slick-current .sm-image img,
.vp-pd-gallery-card .product-details-thumbs .sm-image:hover img {
  border-color: #0f4a29;
  box-shadow: 0 4px 12px rgba(15, 74, 41, 0.15);
}

/* Info Card */
.vp-pd-info-card {
  background: #ffffff;
  border: 1.5px solid #e2e8f0;
  border-radius: 20px;
  padding: 32px 30px;
  box-shadow: 0 8px 30px rgba(15, 74, 41, 0.06);
  height: 100%;
}
.vp-pd-cat-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(15, 74, 41, 0.08);
  color: #0f4a29;
  border: 1px solid rgba(15, 74, 41, 0.18);
  font-family: 'Inter', sans-serif;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  padding: 4px 14px;
  border-radius: 30px;
  margin-bottom: 12px;
  text-decoration: none !important;
}
.vp-pd-title {
  font-family: 'Playfair Display', 'Georgia', serif;
  font-size: 32px;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.25;
  margin-bottom: 10px;
}
.vp-pd-rating-row {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 18px;
  padding-bottom: 16px;
  border-bottom: 1px solid #f1f5f9;
}
.vp-pd-rating-row ul {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  gap: 3px;
}
.vp-pd-rating-row ul li i {
  font-size: 15px;
  color: #cbd5e1;
}
.vp-pd-rating-row ul li i.select-star {
  color: #f59e0b;
}
.vp-pd-rating-row .reting-count {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 600;
  color: #64748b;
  text-decoration: none !important;
}
.vp-pd-desc {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  line-height: 1.65;
  color: #475569;
  margin-bottom: 22px;
}
.vp-pd-price-wrap {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  background: linear-gradient(135deg, #f6faf7 0%, #fdfbf7 100%);
  border: 1px solid rgba(15, 74, 41, 0.15);
  border-radius: 14px;
  padding: 14px 18px;
  margin-bottom: 22px;
}
.vp-pd-price-main {
  font-family: 'Inter', sans-serif;
  font-size: 30px;
  font-weight: 800;
  color: #0f4a29;
  line-height: 1;
}
.vp-pd-stock-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  background: #dcfce7;
  color: #166534;
  font-size: 12px;
  font-weight: 700;
  padding: 4px 10px;
  border-radius: 20px;
  margin-left: auto;
}
.vp-pd-var-label {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 700;
  color: #1e293b;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 10px;
  display: block;
}
.vp-pd-var-group {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 24px;
}
.vp-pd-var-pill {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 8px 18px;
  border-radius: 30px;
  border: 1.5px solid #cbd5e1;
  background: #ffffff;
  color: #1e293b !important;
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  font-weight: 600;
  text-decoration: none !important;
  transition: all 0.25s ease;
}
.vp-pd-var-pill:hover {
  border-color: #0f4a29;
  color: #0f4a29 !important;
}
.vp-pd-var-pill.active {
  background: linear-gradient(135deg, #0f4a29 0%, #186e3c 100%) !important;
  color: #ffffff !important;
  border-color: #0f4a29 !important;
  box-shadow: 0 4px 12px rgba(15, 74, 41, 0.25);
}

/* Quantity & Add to Cart */
.vp-pd-cart-row {
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
  margin-bottom: 22px;
}
.vp-pd-cart-row .cart-plus-minus {
  border: 1.5px solid #cbd5e1;
  border-radius: 30px;
  overflow: hidden;
  background: #f8fafc;
  height: 48px;
  display: inline-flex;
  align-items: center;
}
.vp-pd-add-btn {
  flex: 1;
  min-width: 190px;
  height: 48px;
  border-radius: 30px !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

/* Trust Mini-Strip */
.vp-pd-trust-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
  margin-bottom: 22px;
  padding-top: 18px;
  border-top: 1px solid #f1f5f9;
}
.vp-pd-trust-item {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 10px 8px;
  text-align: center;
}
.vp-pd-trust-item i {
  color: #0f4a29;
  font-size: 16px;
  margin-bottom: 4px;
  display: block;
}
.vp-pd-trust-item span {
  font-family: 'Inter', sans-serif;
  font-size: 11.5px;
  font-weight: 600;
  color: #334155;
  display: block;
  line-height: 1.25;
}

/* Wishlist & Share Row */
.vp-pd-meta-actions {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
  padding-top: 14px;
  border-top: 1px solid #f1f5f9;
}
.vp-pd-wishlist-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 14px;
  border-radius: 20px;
  border: 1px solid #e2e8f0;
  background: #ffffff;
  color: #334155 !important;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none !important;
  transition: all 0.2s ease;
}
.vp-pd-wishlist-btn:hover {
  border-color: #0f4a29;
  color: #0f4a29 !important;
  background: #f0f9f4;
}

/* Tabs Card */
.vp-pd-tabs-card {
  background: #ffffff;
  border: 1.5px solid #e2e8f0;
  border-radius: 20px;
  padding: 32px;
  margin-top: 36px;
  box-shadow: 0 8px 30px rgba(15, 74, 41, 0.05);
}
.vp-pd-tabs-card .product-details-tab .nav {
  border-bottom: 2px solid #e2e8f0;
  gap: 10px;
  justify-content: center;
  padding-bottom: 14px;
}
.vp-pd-tabs-card .product-details-tab .nav li a {
  padding: 10px 24px;
  border-radius: 30px;
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.4px;
  color: #475569;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  text-decoration: none !important;
  transition: all 0.25s ease;
}
.vp-pd-tabs-card .product-details-tab .nav li a.active,
.vp-pd-tabs-card .product-details-tab .nav li a:hover {
  background: #0f4a29;
  color: #ffffff;
  border-color: #0f4a29;
  box-shadow: 0 4px 12px rgba(15, 74, 41, 0.2);
}

.product_tab_content ul {
  margin-top: 8px;
  margin-bottom: 15px;
  list-style: disc;
  padding-left: 20px;
}
.product_description_wrap ul li {
  line-height: 28px !important;
  font-size: 15px !important;
  color: #334155;
}
.product_description_wrap p {
  font-size: 15px !important;
  color: #334155;
  line-height: 1.7;
}
.product-attributes_table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 12px;
  overflow: hidden;
  border: 1px solid #e2e8f0;
}
.product-attributes_table tr:nth-child(even) {
  background: #f8fafc;
}
.product-attributes_table th,
.product-attributes_table td {
  padding: 12px 16px;
  border-bottom: 1px solid #e2e8f0;
  font-size: 14px;
}
.product-attributes_table th {
  color: #0f4a29;
  font-weight: 700;
}

/* Star Rating Input */
.rating {
  display: flex;
  flex-direction: row-reverse;
  justify-content: flex-end;
  gap: 6px;
}
.rating > input { display: none; }
.rating > label {
  position: relative;
  width: 1.1em;
  font-size: 32px;
  color: #f59e0b;
  cursor: pointer;
}
.rating > label::before {
  content: "\2605";
  position: absolute;
  opacity: 0;
}
.rating > label:hover:before,
.rating > label:hover ~ label:before,
.rating > input:checked ~ label:before {
  opacity: 1 !important;
}

@media (max-width: 767px) {
  .vp-pd-info-card { padding: 22px 18px; }
  .vp-pd-gallery-card { padding: 14px; }
  .vp-pd-title { font-size: 24px !important; }
  .vp-pd-price-main { font-size: 24px; }
  .vp-pd-tabs-card { padding: 20px 14px; }
  .vp-pd-tabs-card .product-details-tab .nav li a { padding: 8px 14px; font-size: 12px; }
  .vp-pd-trust-grid { grid-template-columns: 1fr; }
}
</style>
</head>
<body>
<header class="header">
  <?php $this->load->view('common/header.php');?>
</header>
<main>
  <!-- Modern Shop Hero Banner (Matches Product Listing & Homepage) -->
  <section class="vp-shop-hero-banner mb-0" data-reveal="fade-down">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-8 col-md-8 col-12">
          <div class="vp-eyebrow-pill mb-2">
            <i class="fa fa-leaf"></i> 100% Authentic Swadeshi Ayurveda
          </div>
          <h1 class="vp-shop-hero-title"><?php echo $product['name']; ?></h1>
          <ul class="vp-shop-breadcrumb-list">
            <li><a href="<?php echo base_url(); ?>">Home</a></li>
            <li class="sep">/</li>
            <li><a href="<?php echo base_url(); ?>our-products">Products</a></li>
            <li class="sep">/</li>
            <li><a href="<?php echo base_url(); ?>products/<?php echo $product['cateslug']; ?>"><?php echo $product['categoryname']; ?></a></li>
            <li class="sep">/</li>
            <li class="active"><?php echo $product['name']; ?></li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4 d-none d-md-block text-end">
          <img src="<?php echo base_url(); ?>assest/frontend/images/banners/mortar-herbs.png" alt="Ayurvedic Herbs" class="img-fluid" style="max-height: 140px; filter: drop-shadow(0 10px 20px rgba(15,74,41,0.15));" onerror="this.style.display='none';">
        </div>
      </div>
    </div>
  </section>

  <!-- Main Product Details Section -->
  <section class="vp-pd-section">
    <div class="container">
      <div class="row g-4 align-items-stretch">
        <!-- Left: Product Gallery -->
        <div class="col-lg-6 col-md-12" data-reveal="fade-right">
          <div class="vp-pd-gallery-card h-100">
            <div class="vp-pd-badge-float">
              <i class="fa fa-shield"></i> GMP Certified • Since 1987
            </div>
            <div class="product-details-left">
              <div class="product-details-images slider-lg-image-1">
                <?php foreach ($images as $pi => $piv){ ?>
                <div class="lg-image img-zoom">
                  <a href="<?php echo base_url().'uploads/product/'.$piv['image_name']; ?>" class="img-poppu">
                    <img src="<?php echo base_url().'uploads/product/'.$piv['image_name']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                  </a>
                </div>
                <?php } ?>
              </div>
              <div class="product-details-thumbs slider-thumbs-1">
                <?php foreach ($images as $pi => $piv){ ?>
                <div class="sm-image">
                  <img src="<?php echo base_url().'uploads/product/thumbnails/'.$piv['image_name']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Product Info & Purchase Actions -->
        <div class="col-lg-6 col-md-12" data-reveal="fade-left">
          <div class="vp-pd-info-card">
            <a href="<?php echo base_url(); ?>products/<?php echo $product['cateslug']; ?>" class="vp-pd-cat-pill">
              <i class="fa fa-leaf"></i> <?php echo $product['categoryname']; ?>
            </a>

            <h2 class="vp-pd-title"><?php echo $product['name']; ?></h2>

            <?php $rating = get_product_rating($product['id']); ?>
            <div class="vp-pd-rating-row">
              <ul>
                <?php for ($r=1; $r <=5; $r++) { 
                  if($rating['rating']>=$r) {
                    echo '<li><a href="#reviews-section"><i class="icon-rt-star-solid select-star"></i></a></li>';
                  } else {
                    echo '<li><a href="#reviews-section"><i class="icon-rt-star-solid"></i></a></li>';
                  }
                } ?>
              </ul>
              <a href="#reviews-section" class="reting-count">(<span class="count"><?php echo $rating['tot_customer']; ?></span> customer reviews)</a>
            </div>

            <p class="vp-pd-desc"><?php echo $product['description']; ?></p>

            <!-- Price Box -->
            <div class="vp-pd-price-wrap">
              <span class="vp-pd-price-main" id="new_price">₹<?php echo $pricelist[0]['new_price']; ?></span>
              <?php if(!empty($pricelist[0]['old_price']) && (float)$pricelist[0]['old_price'] > (float)$pricelist[0]['new_price']){ ?>
                <s class="text-muted" id="old_price">₹<?php echo $pricelist[0]['old_price']; ?></s>
              <?php } else { ?>
                <s class="text-muted" id="old_price" style="display:none;"></s>
              <?php } ?>
              <span class="vp-pd-stock-badge"><i class="fa fa-check-circle"></i> In Stock</span>
            </div>

            <!-- Pack Size / Variations -->
            <span class="vp-pd-var-label">Select Pack Size:</span>
            <div class="vp-pd-var-group">
              <?php $j=1; foreach ($pricelist as $key => $pv) { ?>
                <a href="javascript:;" id="variation_<?php echo $pv['id']; ?>" onClick="get_variation_price(<?php echo $pv['id']; ?>);" class="vp-pd-var-pill var_class <?php if($j==1){ echo "active"; } ?>">
                  <?php echo $pv['weight_name']; ?>
                </a>
              <?php $j++; } ?>
            </div>
            <input type="hidden" name="cur_variation_id" id="cur_variation_id" value="<?php echo $pricelist[0]['id']; ?>">

            <!-- Quantity & Add to Cart -->
            <form action="javascript:;" class="vp-pd-cart-row">
              <div class="quantity">
                <div class="cart-plus-minus">
                  <input class="cart-plus-minus-box minQty" value="1" type="number" min="1" id="qty_btn_<?php echo $product['id']; ?>">
                </div>
              </div>
              <button class="add-to-cart btn btn--primary vp-pd-add-btn" type="button" onClick="add_tocart_variation(<?php echo $product['id']; ?>);">
                <i class="fa fa-shopping-basket"></i> <span>Add To Cart</span>
              </button>
            </form>

            <?php if(!empty($combo_offers)){ ?>
            <!-- Combo Offer Products -->
            <div class="mb-4 p-3 rounded-3" style="background:linear-gradient(135deg,#f6faf7 0%,#fdfbf7 100%);border:1.5px solid rgba(15,74,41,0.2);">
              <?php foreach($combo_offers as $cb){ ?>
              <div class="mb-2">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                  <span class="fw-bold" style="color:#0f4a29;font-size:14px;">
                    <i class="fa fa-gift me-1"></i> <?php echo htmlspecialchars($cb['title']); ?>
                  </span>
                  <span class="badge" style="background:#0f4a29;color:#fff;font-size:11.5px;">
                    Combo: ₹<?php echo number_format($cb['combo_price'], 0); ?>
                    <?php if($cb['save_amount'] > 0){ ?> (Save ₹<?php echo number_format($cb['save_amount'], 0); ?>)<?php } ?>
                  </span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <a href="<?php echo $cb['product1']['url']; ?>" class="d-flex align-items-center gap-2 p-2 bg-white rounded border text-decoration-none flex-fill" style="min-width:140px;">
                    <img src="<?php echo $cb['product1']['image']; ?>" alt="<?php echo htmlspecialchars($cb['product1']['name']); ?>" style="width:42px;height:42px;object-fit:contain;border-radius:6px;">
                    <span class="small fw-semibold text-dark"><?php echo htmlspecialchars($cb['product1']['name']); ?></span>
                  </a>
                  <span class="fw-bold" style="color:#0f4a29;font-size:16px;">+</span>
                  <a href="<?php echo $cb['product2']['url']; ?>" class="d-flex align-items-center gap-2 p-2 bg-white rounded border text-decoration-none flex-fill" style="min-width:140px;">
                    <img src="<?php echo $cb['product2']['image']; ?>" alt="<?php echo htmlspecialchars($cb['product2']['name']); ?>" style="width:42px;height:42px;object-fit:contain;border-radius:6px;">
                    <span class="small fw-semibold text-dark"><?php echo htmlspecialchars($cb['product2']['name']); ?></span>
                  </a>
                </div>
              </div>
              <?php } ?>
            </div>
            <?php } ?>

            <!-- Trust Pillars -->
            <div class="vp-pd-trust-grid">
              <div class="vp-pd-trust-item">
                <i class="fa fa-leaf"></i>
                <span>100% Pure Herbal</span>
              </div>
              <div class="vp-pd-trust-item">
                <i class="fa fa-shield"></i>
                <span>GMP Certified</span>
              </div>
              <div class="vp-pd-trust-item">
                <i class="fa fa-truck"></i>
                <span>Shipping Across India</span>
              </div>
            </div>

            <!-- Wishlist & Share -->
            <div class="vp-pd-meta-actions">
              <div class="add-to-wishlist mb-0">
                <?php if(!is_login_user_front()){ ?>
                  <a href="javascript:;" class="vp-pd-wishlist-btn add_to_wishlist" onClick="FavoriteProducts(<?php echo $product['id']; ?>);">
                    <i class="icon-rt-heart2"></i> Add to Wishlist
                  </a>
                <?php } else {
                  if(check_in_wishlist($product['id'],$this->session->userdata('user_front_session')['id'])) { ?>
                    <a href="javascript:;" class="vp-pd-wishlist-btn in_wishlist">
                      <i class="icon-rt-heart-solid text-danger"></i> In Wishlist
                    </a>
                  <?php } else { ?>
                    <a href="javascript:;" class="vp-pd-wishlist-btn add_to_wishlist" onClick="FavoriteProducts(<?php echo $product['id']; ?>);">
                      <i class="icon-rt-heart2"></i> Add to Wishlist
                    </a>
                  <?php }
                } ?>
              </div>

              <div class="share-product-socail-area mb-0 d-flex align-items-center gap-2">
                <span class="small fw-bold text-muted">Share:</span>
                <ul class="single-product-share mb-0">
                  <li><a href="#"><i class="icon-rt-4-facebook-f"></i></a></li>
                  <li><a href="#"><i class="icon-rt-logo-pinterest"></i></a></li>
                  <li><a href="#"><i class="icon-rt-logo-twitter"></i></a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabs Card: Additional Info, Ingredient, Reviews -->
      <div class="vp-pd-tabs-card" id="reviews-section" data-reveal="fade-up">
        <div class="row">
          <div class="col-lg-12">
            <div class="product-details-tab">
              <ul role="tablist" class="nav">
                <li class="active" role="presentation"><a data-bs-toggle="tab" role="tab" href="#additional-information" class="active">Additional Information</a></li>
                <li role="presentation"><a data-bs-toggle="tab" role="tab" href="#description">Ingredient</a></li>
                <li role="presentation"><a data-bs-toggle="tab" role="tab" href="#reviews">Reviews (<?php echo $rating['tot_customer']; ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="product_details_tab_content tab-content">
              <!-- Additional Information -->
              <div class="product_tab_content tab-pane active" id="additional-information" role="tabpanel">
                <div class="product_description_wrap mt-4">
                  <div class="product_desc mb-2"><?php echo $product['additional_information']; ?></div>
                </div>
              </div>

              <!-- Ingredient -->
              <div class="product_tab_content tab-pane" id="description" role="tabpanel">
                <div class="product_additional-information mt-4">
                  <table class="product-attributes_table">
                    <tbody>
                      <?php foreach ($extra as $pex => $vex) { 
                        if($vex['evalue']!='') { ?>
                      <tr>
                        <th class="product-attributes-item__label" style="width:220px;"><?php echo $vex['ename']; ?></th>
                        <td class="product-attributes-item__value"><p class="mb-0"><?php echo $vex['evalue']; ?></p></td>
                      </tr>
                      <?php } else { ?>
                      <tr>
                        <th colspan="2" class="product-attributes-item__label"><?php echo $vex['ename']; ?></th>
                      </tr>
                      <?php } } ?>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Reviews -->
              <div class="product_tab_content tab-pane" id="reviews" role="tabpanel">
                <div class="row g-4 mt-2">
                  <div class="col-lg-6">
                    <div class="review_address_inner">
                      <input type="hidden" name="page_count" id="page_count" value="1">
                      <input type="hidden" name="product_id" id="product_id" value="<?php echo $product['id']; ?>">
                      <div id="review_div">
                        <?php if(!empty($review)) { 
                          foreach ($review as $key => $v) { ?>
                        <div class="customer-review-card mb-3">
                          <div class="customer-review-header">
                            <div class="customer-avatar-circle"><?php echo strtoupper(substr($v['full_name'], 0, 1)); ?></div>
                            <div class="customer-info-box">
                              <div class="customer-name"><?php echo $v['full_name']; ?> <span class="text-muted fw-normal small">- <?php echo date("M d, Y",strtotime($v['created_at'])); ?></span></div>
                              <div class="customer-stars">
                                <?php for ($i=1; $i <= $v['rating']; $i++) { echo '<i class="fa fa-star active"></i>'; }
                                      for ($j=5; $j>$v['rating']; $j--) { echo '<i class="fa fa-star"></i>'; } ?>
                              </div>
                            </div>
                          </div>
                          <p class="customer-review-text">“<?php echo $v['review']; ?>”</p>
                        </div>
                        <?php } } else { ?>
                        <div class="text-center py-4">
                          <h5 class="text-muted">No reviews yet. Be the first to review!</h5>
                          <img src="<?php echo base_url(); ?>assest/frontend/images/rate.webp" alt="Review" class="img-fluid mt-2" style="max-height:140px;">
                        </div>
                        <?php } ?>
                      </div>
                      <?php if(count($total_review)>4) { ?>
                      <div class="text-center mt-3">
                        <a href="javascript:;" id="btn_prev" style="display:none;" onClick="get_reviews('minus');" class="btn btn--secondary btn-sm">« Prev</a>
                        <a href="javascript:;" id="btn_next" onClick="get_reviews('plus');" class="btn btn--secondary btn-sm">Next »</a>
                      </div>
                      <?php } ?>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="vp-contact-form-card">
                      <div id="rating_div">
                        <form method="post" id="product_rating" name="product_rating" enctype="multipart/form-data" autocomplete="off">
                          <h4 class="mb-1" style="font-family:'Playfair Display',serif;color:#0f4a29;font-weight:700;">Add a Review</h4>
                          <p class="small text-muted mb-3">Share your experience with <?php echo htmlspecialchars($product['name']); ?></p>
                          <div class="mb-3">
                            <label class="small fw-bold text-dark d-block mb-1">Your Rating <span class="text-danger">*</span></label>
                            <div class="rating">
                              <input type="radio" name="rating" value="5" id="5"><label for="5">☆</label>
                              <input type="radio" name="rating" value="4" id="4"><label for="4">☆</label>
                              <input type="radio" name="rating" value="3" id="3"><label for="3">☆</label>
                              <input type="radio" name="rating" value="2" id="2"><label for="2">☆</label>
                              <input type="radio" name="rating" value="1" id="1"><label for="1">☆</label>
                            </div>
                          </div>
                          <div class="vp-form-group">
                            <label>Full Name <span class="required">*</span></label>
                            <input type="text" name="full_name" id="full_name" class="vp-form-input" required="required" placeholder="Enter your full name">
                          </div>
                          <div class="row">
                            <div class="col-md-6 vp-form-group">
                              <label>City <span class="required">*</span></label>
                              <input type="text" name="city" id="city" class="vp-form-input" required="required" placeholder="Your city">
                            </div>
                            <div class="col-md-6 vp-form-group">
                              <label>Contact No <span class="required">*</span></label>
                              <input type="text" name="contact" id="contact" class="vp-form-input" required="required" placeholder="Phone number">
                            </div>
                          </div>
                          <div class="vp-form-group">
                            <label>Product Review <span class="required">*</span></label>
                            <textarea class="vp-form-textarea" rows="3" name="review" id="review" required="required" placeholder="Write your review..."></textarea>
                          </div>
                          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                          <button type="submit" name="submit_review" id="submit_review" class="vp-form-submit-btn">
                            <i class="fa fa-paper-plane"></i> Submit Review
                          </button>
                        </form>
                      </div>
                      <div class="alert alert-danger mt-3 err_msg" role="alert" style="display:none"><b>ERROR : All fields are required.</b></div>
                      <div id="rating_div_msg" style="display: none;">
                        <div class="card border-0 shadow-sm">
                          <div class="card-header" style="background-color:#0f4a29;color:#FFFFFF">Product Review has been successfully submitted</div>
                          <div class="card-body">
                            <p class="mb-2">Thank you for your valuable feedback. Your review will be verified by admin approval.</p>
                            <footer class="blockquote-footer"><?php echo FIRM_NAME ; ?></footer>
                          </div>
                        </div>
                      </div>
                      <div id="rating_div_submited_msg" style="display: none;">
                        <div class="card border-0 shadow-sm">
                          <div class="card-header" style="background-color:#483d8b;color:#FFFFFF">Product Review already submitted</div>
                          <div class="card-body">
                            <p class="mb-2">Thank you for your valuable feedback, you have already submitted a review for this product.</p>
                            <footer class="blockquote-footer"><?php echo FIRM_NAME ; ?></footer>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Related Products Section (Matches Homepage Best Sellers Cards) -->
  <section class="bestsellers-section">
    <div class="container">
      <div class="bestsellers-header-wrap" data-reveal="fade-up" data-reveal-delay="100">
        <div>
          <h2 class="bestsellers-section-title">Related Products</h2>
          <p class="bestsellers-section-subtitle">Explore more authentic formulations from <?php echo $product['categoryname']; ?></p>
        </div>
        <a href="<?php echo base_url(); ?>products/<?php echo $product['cateslug']; ?>" class="bestsellers-view-all-link">
          <span>View Category</span> <i class="fa fa-arrow-right"></i>
        </a>
      </div>

      <div class="bestsellers-carousel-active product-slider-active">
        <?php $rea_pro = products_by_category($product['cate_id']); 
        foreach ($rea_pro as $key => $v) { if($product['id']!=$v['id']){ 
          $rel_img = !empty($v['images'][0]['image_name']) ? base_url().'uploads/product/thumbnails/'.$v['images'][0]['image_name'] : base_url().'uploads/product/thumbnails/noimagethumb.jpg';
          $rel_url = base_url()."product/".$product['cateslug']."/".$v['slug'];
          $rel_price = !empty($v['price_list'][0]['new_price']) ? $v['price_list'][0]['new_price'] : '';
        ?>
        <div class="bestseller-card-item">
          <div class="bestseller-glass-card">
            <div class="bestseller-card-top-bar">
              <span class="bestseller-badge-pill"><i class="fa fa-leaf"></i> Pure Herbal</span>
            </div>
            <div class="bestseller-img-box">
              <a href="<?php echo $rel_url; ?>">
                <img src="<?php echo $rel_img; ?>" alt="<?php echo htmlspecialchars($v['name']); ?>" loading="lazy">
              </a>
              <div class="bestseller-action-buttons">
                <a href="javascript:void(0);" onClick="FavoriteProducts(<?php echo $v['id']; ?>);" class="bestseller-action-btn" title="Add to Wishlist"><i class="fa fa-heart-o"></i></a>
                <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view-modal-<?php echo $v['id']; ?>" class="bestseller-action-btn" title="Quick View"><i class="fa fa-eye"></i></a>
              </div>
            </div>
            <div class="bestseller-content-box">
              <h6 class="bestseller-title"><a href="<?php echo $rel_url; ?>"><?php echo $v['name']; ?></a></h6>
              <div class="bestseller-rating-row">
                <div class="bestseller-stars">
                  <i class="fa fa-star active"></i><i class="fa fa-star active"></i><i class="fa fa-star active"></i><i class="fa fa-star active"></i><i class="fa fa-star active"></i>
                </div>
              </div>
              <div class="bestseller-price-row">
                <span class="bestseller-price">₹<?php echo $rel_price; ?></span>
              </div>
              <a href="<?php echo $rel_url; ?>" class="bestseller-add-cart-btn">
                <span>View Product</span> <i class="fa fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
        <?php } } ?>
      </div>
    </div>
  </section>

  <!-- Our Feature Section Start -->
  <?php $this->load->view('common/features.php');?>
  <!-- Our Feature Section End -->
</main>
<?php $this->load->view('common/footer.php');?>
<!--  offcanvas Minicart Start -->
<?php $this->load->view('common/cart.php');?>
<!--  offcanvas Minicart End -->
<!-- Quick View Modal Start -->
<?php foreach ($rea_pro as $key => $v) {
  $pdetail['product'] = $v;
  $this->load->view('common/product-model.php',$pdetail);
} ?>
<!-- Login & Register Modal Start -->
<?php $this->load->view('common/login_modal.php');?>
<!-- JS Vendor, Plugins & Activation Script Files -->
<?php $this->load->view('common/footer_js.php');?>
<script language="javascript">
  $("#product_rating").submit(function (event) {
      event.preventDefault();
      var form = $("#product_rating");
      $.ajax({
            type: "POST",
            url: '<?php echo base_url()."ajax/rating"; ?>',
            data: form.serialize(),
            dataType:'JSON',
            success: function(data) {           
              if(data.error==0)
              {
                  $(".err_msg").hide();
                  $("#product_rating")[0].reset();
                  $("#rating_div").hide();                            
                  $("#rating_div_msg").show();
                  $("#rating_div_submited_msg").hide();                             
                }
                else if(data.error==2)
                {
                  $(".err_msg").hide();
                  $("#product_rating")[0].reset();
                  $("#rating_div").hide();                            
                  $("#rating_div_msg").hide();
                  $("#rating_div_submited_msg").show();
                }
              else
              {
                $(".err_msg").show();
                
              }
            },
            error: function(data) {
              //  alert("some Error");
            }
      });  
  });
  
  function get_variation_price(ctr)
  {
      $(".var_class").removeClass("active");
      $("#variation_"+ctr).addClass("active");

      $.ajax({
          type: "POST",
          url: '<?php echo base_url()."ajax/get_price_by_variation"; ?>',
          data: {'ctr':ctr},
          dataType:'JSON',
          success: function(data) {           
            if(data.error==0)
            {
                $("#new_price").html('₹' + data.price.new_price);
                $("#old_price").html('₹' + data.price.old_price);
                $("#cur_variation_id").val(ctr);
            }
          }
      });  
  }

  function add_tocart_variation(pid)
  {
      var variation = $("#cur_variation_id").val();
      add_to_cart(pid,"",variation);
  }

  function get_reviews(plus_minus='plus')
  {
      var page_count = parseInt($("#page_count").val());
      var product_id = $("#product_id").val();
      
      if(plus_minus=="minus" && page_count>1)
      {
        var page_count = parseInt($("#page_count").val());
        page_count--;
        $("#page_count").val(page_count);
      }

      $.ajax({
          type: "POST",
          url: '<?php echo base_url()."ajax/get_rating"; ?>',
          data: {'page_count':page_count,'product_id':product_id,'plus_minus':plus_minus},
          dataType:'JSON',
          success: function(data) {           
            if(data.error==0)
            {
                if(data.records)
                {
                    $("#review_div").empty().append(data.review);
                    
                    if(plus_minus=="plus")
                    {
                      var page_count = parseInt($("#page_count").val());
                      page_count++;
                      $("#page_count").val(page_count);
                    }
                    if(data.count+1>1)
                    {
                      $("#btn_prev").show();
                    }else{
                      $("#btn_prev").hide();
                    }
                }
                if(data.tot_record==data.count)
                {
                  $("#btn_next").hide();
                }else{
                  $("#btn_next").show();
                }
            }
          }
      });  
  }

  /*-- Product Detail Main Image & Thumbnail Sliders --*/
  if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
      var $lgSlider = $('.slider-lg-image-1');
      var $thSlider = $('.slider-thumbs-1');
      if ($lgSlider.length && !$lgSlider.hasClass('slick-initialized')) {
          $lgSlider.slick({
              slidesToShow: 1,
              slidesToScroll: 1,
              arrows: true,
              fade: false,
              swipe: true,
              touchMove: true,
              prevArrow: '<button type="button" class="slick-prev" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);z-index:5;width:36px;height:36px;border-radius:50%;background:#ffffff;border:1px solid #cbd5e1;color:#0f4a29;box-shadow:0 4px 10px rgba(0,0,0,0.1);"><i class="fa fa-angle-left"></i></button>',
              nextArrow: '<button type="button" class="slick-next" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);z-index:5;width:36px;height:36px;border-radius:50%;background:#ffffff;border:1px solid #cbd5e1;color:#0f4a29;box-shadow:0 4px 10px rgba(0,0,0,0.1);"><i class="fa fa-angle-right"></i></button>',
              asNavFor: '.slider-thumbs-1'
          });
      }
      if ($thSlider.length && !$thSlider.hasClass('slick-initialized')) {
          $thSlider.slick({
              slidesToShow: 4,
              slidesToScroll: 1,
              asNavFor: '.slider-lg-image-1',
              dots: false,
              arrows: false,
              focusOnSelect: true
          });
      }
  }

  /*-- Related Products Slider --*/
  var productSlider = $('.product-slider-active');
  productSlider.slick({
      dots: false,
      infinite: true,
      slidesToShow: 4,
      slidesToScroll: 1,
      autoplay: true,
      prevArrow: '<button type="button" class="slick-prev"><i class="fa fa-angle-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next"><i class="fa fa-angle-right"></i></button>',
      responsive: [
          { breakpoint: 1199, settings: { slidesToShow: 4 } },
          { breakpoint: 991, settings: { slidesToShow: 3 } },
          { breakpoint: 767, settings: { slidesToShow: 2 } },
          { breakpoint: 480, settings: { slidesToShow: 1 } }
      ]
  });
</script>
</body>
</html>
