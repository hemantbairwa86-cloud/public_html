<!-- Shop by Category Section (Carousel Slider matching Reference Design) -->
<section class="shop-by-category-section py-5">
  <div class="container">
    <!-- Header: Title on Left, View All Link on Right -->
    <div class="category-header-wrap" data-reveal="fade-up" data-reveal-delay="100">
      <div>
        <h2 class="category-section-title">Explore Our Product Range</h2>
        <p class="text-muted mb-0 small">Discover our range of quality Ayurvedic and herbal products</p>
      </div>
      <a href="<?php echo base_url('our-products'); ?>" class="category-view-all-link">
        <span>View All Categories</span> <i class="fa fa-arrow-right"></i>
      </a>
    </div>

    <!-- Category Items Slick Slider Carousel -->
    <div class="category-carousel-slider-active" data-reveal="fade-up" data-reveal-delay="200">
      <?php if(!empty($CollectionDetails)){ ?>
        <?php foreach ($CollectionDetails as $ckey => $cvalue) { ?>
          <?php 
            $cat_img = !empty($cvalue['image']) ? base_url().'uploads/collections/'.$cvalue['image'] : base_url().'assest/frontend/images/category/default.png';
            $cat_url = base_url().'products/'.$cvalue['slug'];
          ?>
          <div class="category-slide-item px-2 py-3">
            <div class="category-item-card">
              <a href="<?php echo $cat_url; ?>" class="category-circle-link">
                <div class="category-circle-thumb">
                  <img src="<?php echo $cat_img; ?>" alt="<?php echo ucwords($cvalue['name']); ?>" loading="lazy">
                </div>
                <div class="category-title-text">
                  <?php echo ucwords($cvalue['name']); ?>
                </div>
              </a>
            </div>
          </div>
        <?php } ?>
      <?php } ?>
    </div>
  </div>
</section>

<script type="text/javascript">
  document.addEventListener("DOMContentLoaded", function() {
    if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
      var $catSlider = jQuery('.category-carousel-slider-active');
      if ($catSlider.length && !$catSlider.hasClass('slick-initialized')) {
        $catSlider.slick({
          dots: false,
          infinite: true,
          slidesToShow: 5,
          slidesToScroll: 1,
          autoplay: true,
          autoplaySpeed: 3500,
          pauseOnHover: true,
          prevArrow: '<button type="button" class="slick-prev"><i class="fa fa-angle-left"></i></button>',
          nextArrow: '<button type="button" class="slick-next"><i class="fa fa-angle-right"></i></button>',
          responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 4 } },
            { breakpoint: 992, settings: { slidesToShow: 3 } },
            { breakpoint: 768, settings: { slidesToShow: 2 } },
            { breakpoint: 576, settings: { slidesToShow: 2 } }
          ]
        });
      }
    }
  });
</script>
