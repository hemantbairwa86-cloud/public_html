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
<?php $this->load->view('common/common_css');?>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<?php $this->load->view('common/common_css.php');?>
</head>
<body>
<header class="header">
  <?php $this->load->view('common/header.php');?>
</header>
<main>
  <!-- Breadcrumb Hero Start -->
  <section class="vp-shop-hero-banner" data-reveal="fade-down">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7 col-md-8 col-12">
          <div class="vp-eyebrow-pill mb-2">
            <i class="fa fa-leaf"></i> 100% Authentic Swadeshi Ayurveda
          </div>
          <h1 class="vp-shop-hero-title">
            <?php echo !empty($CollectionSingleDetails['name']) ? ucwords($CollectionSingleDetails['name']) : 'Venus Products'; ?>
          </h1>
          <ul class="vp-shop-breadcrumb-list">
            <li><a href="<?php echo base_url(); ?>">Home</a></li>
            <li class="sep">/</li>
            <li><a href="<?php echo base_url('our-products'); ?>">Our Products</a></li>
            <?php if(!empty($CollectionSingleDetails['name'])){ ?>
              <li class="sep">/</li>
              <li class="active"><?php echo ucwords($CollectionSingleDetails['name']); ?></li>
            <?php } ?>
          </ul>
        </div>
        <div class="col-lg-5 col-md-4 d-none d-md-block text-end">
          <img src="<?php echo base_url(); ?>assest/frontend/images/banners/mortar-herbs.png" alt="Ayurvedic Herbs" class="img-fluid hero-herb-img" style="max-height: 180px; filter: drop-shadow(0 10px 20px rgba(15,74,41,0.15));" onerror="this.style.display='none';">
        </div>
      </div>
    </div>
  </section>
  <!-- Breadcrumb Hero End -->

  <!-- Page Section Content Start -->
  <section class="page-secton-wrapper section-space-pb">
    <div class="container">
      <div class="row g-4">
        
        <!-- Left Sidebar Widgets -->
        <div class="col-lg-3 col-12 sidebar widget-area-side left-sidebar order-2 order-lg-1">
          <!-- Mobile Filter Toggle Button (hidden on desktop) -->
          <button class="vp-mobile-filter-toggle d-lg-none" type="button">
            <i class="fa fa-sliders"></i> Show Filters
          </button>
          <!-- Collapsible wrapper on mobile -->
          <div class="vp-sidebar-collapsible">
          <!-- Categories Widget -->
          <div class="vp-sidebar-card" data-reveal="fade-right" data-reveal-delay="100">
            <h5 class="vp-sidebar-title">
              <span><i class="fa fa-th-large mr-2"></i> Categories</span>
            </h5>
            <ul class="vp-sidebar-cat-list">
              <?php foreach ($CollectionDetails as $ckey => $cvalue) { 
                $is_act = (isset($CollectionSingleDetails['slug']) && $CollectionSingleDetails['slug'] == $cvalue['slug']) ? 'active' : '';
              ?>
                <li class="vp-sidebar-cat-item <?php echo $is_act; ?>">
                  <a href="<?php echo base_url(); ?>products/<?php echo $cvalue['slug'];?>">
                    <span><?php echo ucwords($cvalue['name']);?></span>
                    <i class="fa fa-angle-right"></i>
                  </a>
                </li>
              <?php } ?>
            </ul>
          </div>
          
          <!-- Trending Products Widget -->
          <div class="vp-sidebar-card" data-reveal="fade-right" data-reveal-delay="200">
            <h5 class="vp-sidebar-title">
              <span><i class="fa fa-fire mr-2"></i> Trending</span>
            </h5>            
            <div class="latest-trnding-active">
              <?php foreach (GenderDetails() as $tkey => $tv) { ?>
                <div class="latest-blog-card">
                  <div class="latest-blog-card-image">
                    <a href="javascript:void(0);"><img src="<?php echo base_url(); ?>uploads/trending/<?php echo $tv['image']; ?>" alt="Venus Products" title="Venus Products"></a>
                  </div>
                  <div class="text-start text-center mt-2">
                    <ul class="latest-blog-card-meta text-center mb-1">
                      <li class="post-date text-success fw-bold"><?php echo $tv['category_name']; ?></li>
                    </ul>
                    <h6 class="fw-bold"><a href="javascript:void(0);" class="text-dark"><?php echo $tv['title']; ?></a></h6>
                  </div>
                </div>
              <?php } ?>
            </div>            
          </div>
          </div><!-- /.vp-sidebar-collapsible -->
        </div>

        <!-- Right Product Grid Area -->
        <div class="col-lg-9 col-12 order-1 order-lg-2">
          <?php if(!empty($products)){ ?>
            <div class="row g-4 archive-products">
              <?php foreach ($products as $pk => $pv) { 
                $thumb_img = (!empty($pv['images'][0]['image_name'])) ? $pv['images'][0]['image_name'] : 'noimagethumb.jpg';
                $new_price = (!empty($pv['price_list'][0]['new_price'])) ? $pv['price_list'][0]['new_price'] : (!empty($pv['price']) ? $pv['price'] : '');
                $old_price = (!empty($pv['price_list'][0]['old_price'])) ? $pv['price_list'][0]['old_price'] : '';
                $discount_pct = 0;
                if(!empty($old_price) && !empty($new_price) && (float)$old_price > 0 && (float)$old_price > (float)$new_price) {
                  $discount_pct = round((((float)$old_price - (float)$new_price) / (float)$old_price) * 100);
                }
                $prod_url = base_url()."product/".$pv['cate_slug']."/".$pv['slug'];
                $rev_count = (85 + (($pv['id'] * 11) % 180));
              ?>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6" data-reveal="fade-up" data-reveal-delay="<?php echo (100 * ($pk % 3)); ?>">
                  <div class="bestseller-glass-card h-100 d-flex flex-column">
                    
                    <!-- Image Box -->
                    <div class="bestseller-img-box">
                      <a href="<?php echo $prod_url; ?>">
                        <img src="<?php echo base_url().'uploads/product/thumbnails/'.$thumb_img; ?>" alt="<?php echo $pv['name']; ?>" loading="lazy">
                      </a>
                      <div class="bestseller-action-buttons">
                        <a href="javascript:void(0);" onclick="FavoriteProducts(<?php echo $pv['id']; ?>);" title="Add to Wishlist" class="bestseller-action-btn">
                          <i class="fa fa-heart-o"></i>
                        </a>
                        <a href="#" title="Quick View" data-bs-toggle="modal" data-bs-target="#quick-view-modal-<?php echo $pv['id']; ?>" class="bestseller-action-btn">
                          <i class="fa fa-eye"></i>
                        </a>
                      </div>
                    </div>

                    <!-- Details Box -->
                    <div class="bestseller-content-box d-flex flex-column flex-grow-1 p-3">
                      <span class="vp-product-cat-tag"><?php echo !empty($pv['category']) ? $pv['category'] : 'Ayurvedic'; ?></span>
                      <h5 class="bestseller-title mb-2">
                        <a href="<?php echo $prod_url; ?>"><?php echo $pv['name']; ?></a>
                      </h5>

                      <div class="bestseller-rating-row mb-2">
                        <div class="bestseller-stars">
                          <i class="fa fa-star active"></i>
                          <i class="fa fa-star active"></i>
                          <i class="fa fa-star active"></i>
                          <i class="fa fa-star active"></i>
                          <i class="fa fa-star active"></i>
                        </div>
                        <span class="bestseller-rating-count">(<?php echo $rev_count; ?>)</span>
                      </div>

                      <div class="bestseller-price-row mt-auto pt-2">
                        <span class="bestseller-price">₹<?php echo $new_price; ?></span>
                        <?php if(!empty($old_price) && (float)$old_price > (float)$new_price){ ?>
                          <s class="bestseller-old-price">₹<?php echo $old_price; ?></s>
                        <?php } ?>
                        <?php if($discount_pct > 0){ ?>
                          <span class="bestseller-discount-badge"><?php echo $discount_pct; ?>% OFF</span>
                        <?php } ?>
                      </div>

                      <a href="<?php echo $prod_url; ?>" class="bestseller-add-cart-btn mt-3">
                        <span>View Product</span> <i class="fa fa-arrow-right"></i>
                      </a>
                    </div>

                  </div>
                </div>
              <?php } ?>
            </div>

            <!-- Pagination -->
            <div class="mt-4 text-center">
              <?php echo $links; ?>
            </div>
          <?php } else { ?>
            <div class="row d-flex justify-content-center mb-5">
              <div class="col-8">
                <div class="image mt-5 text-center">
                  <img src="<?php echo base_url(); ?>assest/frontend/images/no.png" alt="No Products Found">
                  <h4 class="mt-3 text-muted">No products found in this category.</h4>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>

      </div>
    </div>
  </section>
  <!-- Page Section Content End -->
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

<?php foreach ($products as $pk => $pv)
{ 
    $pdetail['product'] = $pv;
    $this->load->view('common/product-model.php',$pdetail); 
} ?>


<!-- Login & Register Modal Start -->
<?php $this->load->view('common/login_modal.php');?>
<!-- JS Vendor, Plugins & Activation Script Files -->
<?php $this->load->view('common/footer_js.php');?>
</body>
</html>
<script type="text/javascript">


 /* $("#price-calc" ).slider({
      range: true,
      min: <?php echo $min_max['min_price']; ?>,
      max: <?php echo $min_max['max_price']; ?>,
      values: [ <?php echo $min_max['min_price']; ?>, <?php echo $min_max['max_price']; ?> ],
      slide: function( event, ui ) {
          $( "#min-price" ).val('' + ui.values[ 0 ] );
          $( "#max-price" ).val('' + ui.values[ 1 ] );
      }
  });
  $( "#min-price" ).val('' + $( "#price-calc" ).slider( "values", 0 ));   
  $( "#max-price" ).val('' + $( "#price-calc" ).slider( "values", 1 )); */
  
  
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