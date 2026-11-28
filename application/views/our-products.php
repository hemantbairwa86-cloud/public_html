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
<meta name="author" content="KD Bhindi Jewellers">
<meta property="og:title" content="<?php echo $SeoDetails['seotitle'];?> |  KD Bhindi Jewellers" />
<meta property="og:description" content="<?php echo $SeoDetails['seodescription'];?>" />
<?php $this->load->view('common/common_css');?>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<?php $this->load->view('common/common_css.php');?>
<style type="text/css">
.mybg {
	margin: 0;
	padding: 0;
	font-family: "arial", heletica, sans-serif;
	font-size: 12px;
	background: #134d47  url("<?php echo base_url(); ?>assest/frontend/images/banners/bg.webp")  repeat 0 0;
	-webkit-animation: 10s linear 0s normal none infinite animate;
	-moz-animation: 10s linear 0s normal none infinite animate;
	-ms-animation: 10s linear 0s normal none infinite animate;
	-o-animation: 10s linear 0s normal none infinite animate;
	animation: 10s linear 0s normal none infinite animate;
	min-height:300px;
}
 @-webkit-keyframes animate {
 from {
 background-position: 0 0;
}
to {
	background-position: 500px 0;
}
}
 @-moz-keyframes animate {
 from {
 background-position: 0 0;
}
to {
	background-position: 500px 0;
}
}
 @-ms-keyframes animate {
 from {
 background-position: 0 0;
}
to {
	background-position: 500px 0;
}
}
 @-o-keyframes animate {
 from {
 background-position: 0 0;
}
to {
	background-position: 500px 0;
}
}
 @keyframes animate {
 from {
 background-position: 0 0;
}
to {
	background-position: 500px 0;
}
}
.btn {
	border: 2px solid black;
	background-color: white;
	color: black;
	padding: 8px 25px;
	font-size: 16px;
	cursor: pointer;
}
/* Green */
.success {
	border-color: #04AA6D;
	color: green;
}
.success:hover {
	background-color: #04AA6D;
	color: white;
}
</style>
</head>
<body>
<header class="header">
  <?php $this->load->view('common/header.php');?>
</header>
<main>
  <!-- Hero Section Start -->
  <section class="vp-our-products-hero text-center" data-reveal="fade-down">
    <div class="container position-relative" style="z-index: 2;">
      <h1 class="page-title">Venus Products & Formulations</h1>
      <p class="hero-subtitle">Discover our comprehensive collection of pure Ayurvedic syrups, oils, powders, and wellness treatments crafted since 1987.</p>
      <ul class="breadcrumb-page-list">
        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
        <li class="breadcrumb-item active">Our Products</li>
      </ul>
    </div>
  </section>
  <!-- Hero Section End -->

  <?php $this->load->view('common/categories.php');?>

  <!-- Category Products Loops -->
  <?php foreach ($CollectionDetails as $ckey => $cvalue) { 
    $products = products_by_category($cvalue['id']);
    if (empty($products)) continue;
  ?>
  <section class="product-item-section py-5" data-reveal="fade-up">
    <div class="container">
      <div class="vp-category-section-header">
        <h2 class="sec-title"><?php echo ucwords($cvalue['name']);?></h2>
        <a href="<?php echo base_url(); ?>products/<?php echo $cvalue['slug'];?>" class="bestsellers-view-all-link">
          Explore All <?php echo ucwords($cvalue['name']);?> <i class="fa fa-arrow-right"></i>
        </a>
      </div>
      
      <div class="row g-4 align-items-stretch">
        <!-- Left Category Glass Banner -->
        <div class="col-xl-3 col-lg-3 col-md-4 d-none d-lg-block">
          <div class="vp-category-feature-card">
            <div class="vp-category-badge-icon">
              <i class="fa fa-leaf"></i>
            </div>
            <h3 class="cat-title"><?php echo ucwords($cvalue['name']);?></h3>
            <p class="cat-desc">100% Pure & Certified Formulations</p>
            <a href="<?php echo base_url(); ?>products/<?php echo $cvalue['slug'];?>" class="vp-cat-btn">
              View All <i class="fa fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- Right Product Slider -->
        <div class="col-xl-9 col-lg-9 col-md-12 col-12">
          <div class="product-slider-active-4">
            <?php foreach ($products as $key => $v) { ?>
            <div class="single-product-item">
              <div class="bestseller-glass-card">
                <div class="bestseller-card-top-bar">
                  <span class="bestseller-badge-pill"><i class="fa fa-star"></i> Authentic</span>
                </div>
                
                <div class="bestseller-img-box">
                  <a href="<?php echo base_url()."product/".$cvalue['slug']."/".$v['slug']; ?>">
                    <img src="<?php echo base_url().'uploads/product/thumbnails/'.$v['images'][0]['image_name']; ?>" alt="<?php echo $v['name']; ?>">
                  </a>
                  <div class="bestseller-action-buttons">
                    <a href="javascript:void(0);" onClick="FavoriteProducts(<?php echo $v['id']; ?>);" class="bestseller-action-btn" title="Add to Wishlist"><i class="fa fa-heart"></i></a>
                    <a href="#" title="Quick View" data-bs-toggle="modal" data-bs-target="#quick-view-modal-<?php echo $v['id']; ?>" class="bestseller-action-btn"><i class="fa fa-eye"></i></a>
                  </div>
                </div>

                <div class="bestseller-content-box">
                  <div class="bestseller-rating-row">
                    <div class="bestseller-stars">
                      <i class="fa fa-star active"></i>
                      <i class="fa fa-star active"></i>
                      <i class="fa fa-star active"></i>
                      <i class="fa fa-star active"></i>
                      <i class="fa fa-star active"></i>
                    </div>
                    <span class="bestseller-rating-count">(4.9)</span>
                  </div>

                  <h6 class="bestseller-title">
                    <a href="<?php echo base_url()."product/".$cvalue['slug']."/".$v['slug']; ?>"><?php echo $v['name']; ?></a>
                  </h6>

                  <?php 
                    $new_price = isset($v['price_list'][0]['new_price']) ? (float)$v['price_list'][0]['new_price'] : 0;
                    $old_price = isset($v['price_list'][0]['old_price']) ? (float)$v['price_list'][0]['old_price'] : 0;
                  ?>
                  <div class="bestseller-price-row">
                    <span class="bestseller-price">₹<?php echo number_format($new_price, 2); ?></span>
                    <?php if ($old_price > $new_price) { 
                      $discount = round((($old_price - $new_price) / $old_price) * 100);
                    ?>
                      <span class="bestseller-old-price">₹<?php echo number_format($old_price, 2); ?></span>
                      <span class="bestseller-discount-badge"><?php echo $discount; ?>% OFF</span>
                    <?php } ?>
                  </div>

                  <a href="<?php echo base_url()."product/".$cvalue['slug']."/".$v['slug']; ?>" class="bestseller-add-cart-btn">
                    <span>View Product</span> <i class="fa fa-shopping-bag"></i>
                  </a>
                </div>
              </div>
            </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  <?php } ?>
  <!-- Special Combo Offers Start -->
  <?php $this->load->view('common/special_combo.php');?>
  <!-- Special Combo Offers End -->
  <!-- Newsletter Start-->
  <?php $this->load->view('common/newsletter.php');?>
  <!-- Newsletter End -->
  <!-- Our Feature Section Start -->
  <?php $this->load->view('common/features.php');?>
  <!-- Our Feature Section End -->
</main>
<?php $this->load->view('common/footer.php');?>
<!--  offcanvas Minicart Start -->
<?php $this->load->view('common/cart.php');?>
<!--  offcanvas Minicart End -->
<!-- Quick View Modal Start -->
<?php //$this->load->view('common/quick_view_modal.php');?>
<?php 
foreach ($CollectionDetails as $ckey => $cvalue) 
{
  $products = products_by_category($cvalue['id']);
  foreach ($products as $pk => $pv)
  { 
    $pdetail['product'] = $pv;
    $this->load->view('common/product-model.php',$pdetail);
  } 
} ?>
<!-- Login & Register Modal Start -->
<?php $this->load->view('common/login_modal.php');?>
<!-- JS Vendor, Plugins & Activation Script Files -->
<?php $this->load->view('common/footer_js.php');?>
</body>
</html>
<script type="text/javascript">
  var latestBlog = $('.latest-trnding-active');
    latestBlog.slick({
        dots: false,
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        prevArrow: '<button type="button" class="slick-prev"> <i class="icon-rt-arrow-left-solid"> </i></button>',
        nextArrow: '<button type="button" class="slick-next"><i class="icon-rt-arrow-right-solid"> </i></button>',
        responsive: [
            {
                breakpoint: 1199,
                settings: {
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 479,
                settings: {
                    slidesToShow: 1,
                }
            }
        ]
    });
</script>
