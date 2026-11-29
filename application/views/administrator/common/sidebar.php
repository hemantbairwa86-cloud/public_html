<?php 
  $ad = get_admin($this->session->userdata('VenusProductSession')->id);	
  $curr_p = (isset($par_menu) && !empty($par_menu)) ? $par_menu : $this->uri->segment(2);
  $curr_s = (isset($sub_menu) && !empty($sub_menu)) ? $sub_menu : $this->uri->segment(3);
  $status_param = isset($_GET['status']) ? $_GET['status'] : '';
?>
<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item nav-profile">
      <div class="nav-link d-flex">
        <div class="profile-image">
          <?php if(isset($ad['image']) && $ad['image']!=""){ ?>
          <img src="<?php echo base_url()."uploads/administrator/".$ad['image']; ?>" alt="image"/>
          <?php }else{ ?>
          <img src="<?php echo base_url(); ?>assest/administrator/images/faces/default_male.jpg" alt="image"/>
          <?php } ?>
        </div>
        <div class="profile-name">
          <p class="name"> <?php echo isset($ad['name']) ? $ad['name'] : ''; ?> </p>
          <p class="designation"> Administrator </p>
        </div>
      </div>
    </li>

    <!-- 1. Dashboard -->
    <li class="nav-item <?php if($curr_p == 'dashboard' || $curr_p == ''){ echo 'active'; } ?>"> 
      <a class="nav-link" href="<?php echo base_url(); ?>administrator/dashboard"> <i class="icon-layout menu-icon"></i> <span class="menu-title">Dashboard</span> </a> 
    </li>

    <!-- 2. Products (All Products, Add Product, Categories) -->
    <li class="nav-item <?php if($curr_p == 'product' || ($curr_p == 'master' && $curr_s == 'category')){ echo 'active'; } ?>"> 
      <a class="nav-link" data-toggle="collapse" href="#products-layouts" aria-expanded="<?php echo ($curr_p == 'product' || ($curr_p == 'master' && $curr_s == 'category')) ? 'true' : 'false'; ?>" aria-controls="products-layouts"> <i class="fa fa-th menu-icon"></i> <span class="menu-title">Products</span> <i class="menu-arrow"></i> </a>
      <div class="collapse <?php if($curr_p == 'product' || ($curr_p == 'master' && $curr_s == 'category')){ echo 'show'; } ?>" id="products-layouts">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'product' && ($curr_s == '' || $curr_s == 'index')){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/product">All Products</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'product' && ($curr_s == 'add' || $curr_s == 'add_product')){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/product/add">Add Product</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'master' && $curr_s == 'category'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/master/category">Categories</a></li>
        </ul>
      </div>
    </li>

    <!-- 3. Orders (Direct Link) -->
    <li class="nav-item <?php if($curr_p == 'order'){ echo 'active'; } ?>"> 
      <a class="nav-link" href="<?php echo base_url(); ?>administrator/order"> <i class="fa fa-shopping-cart menu-icon"></i> <span class="menu-title">Orders</span> </a> 
    </li>

    <!-- 4. Customers -->
    <li class="nav-item <?php if($curr_p == 'customer'){ echo 'active'; } ?>"> 
      <a class="nav-link" href="<?php echo base_url(); ?>administrator/customer"> <i class="fa fa-users menu-icon"></i> <span class="menu-title">Customers</span> </a> 
    </li>

    <!-- 5. Reviews & Ratings -->
    <li class="nav-item <?php if($curr_p == 'rating'){ echo 'active'; } ?>"> 
      <a class="nav-link" href="<?php echo base_url(); ?>administrator/rating"> <i class="fa fa-star menu-icon"></i> <span class="menu-title">Reviews & Ratings</span> </a> 
    </li>

    <!-- 6. Pricing (Shipping Price, Discount / Offer) -->
    <li class="nav-item <?php if($curr_p == 'manage'){ echo 'active'; } ?>"> 
      <a class="nav-link" data-toggle="collapse" href="#price-layouts" aria-expanded="<?php echo ($curr_p == 'manage') ? 'true' : 'false'; ?>" aria-controls="price-layouts"> <i class="fa fa-rupee menu-icon"></i> <span class="menu-title">Pricing</span> <i class="menu-arrow"></i> </a>
      <div class="collapse <?php if($curr_p == 'manage'){ echo 'show'; } ?>" id="price-layouts">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'manage' && $curr_s == 'shipping'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/manage/shipping">Shipping Price</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'manage' && $curr_s == 'offer'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/manage/offer">Discount / Offer</a></li>
        </ul>
      </div>
    </li>

    <!-- 7. Website / Slider (Slider, Manufacturing, Combo Offers, About Company, Subscription, Counter) -->
    <li class="nav-item <?php if($curr_p == 'slider' || $curr_p == 'manufacturing' || $curr_p == 'combo' || $curr_p == 'about_company' || $curr_p == 'subscription' || $curr_p == 'counter'){ echo 'active'; } ?>"> 
      <a class="nav-link" data-toggle="collapse" href="#website-layouts" aria-expanded="<?php echo ($curr_p == 'slider' || $curr_p == 'manufacturing' || $curr_p == 'combo' || $curr_p == 'about_company' || $curr_p == 'subscription' || $curr_p == 'counter') ? 'true' : 'false'; ?>" aria-controls="website-layouts"> <i class="fa fa-globe menu-icon"></i> <span class="menu-title">Website / Slider</span> <i class="menu-arrow"></i> </a>
      <div class="collapse <?php if($curr_p == 'slider' || $curr_p == 'manufacturing' || $curr_p == 'combo' || $curr_p == 'about_company' || $curr_p == 'subscription' || $curr_p == 'counter'){ echo 'show'; } ?>" id="website-layouts">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'slider'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/slider">Slider</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'manufacturing'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/manufacturing">Manufacturing Section</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'combo'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/combo">Combo Offers</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'about_company'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/about_company">About Company</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'subscription'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/subscription">Subscription</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'counter'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/counter">Counter</a></li>
        </ul>
      </div>
    </li>

    <!-- 8. Reports (Sales Report, Product Report) -->
    <li class="nav-item <?php if($curr_p == 'report'){ echo 'active'; } ?>"> 
      <a class="nav-link" data-toggle="collapse" href="#reports-layouts" aria-expanded="<?php echo ($curr_p == 'report') ? 'true' : 'false'; ?>" aria-controls="reports-layouts"> <i class="fa fa-bar-chart menu-icon"></i> <span class="menu-title">Reports</span> <i class="menu-arrow"></i> </a>
      <div class="collapse <?php if($curr_p == 'report'){ echo 'show'; } ?>" id="reports-layouts">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'report' && (!isset($_GET['type']) || $_GET['type'] != 'product')){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/report">Sales Report</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'report' && (isset($_GET['type']) && $_GET['type'] == 'product')){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/report?type=product#form_two">Product Report</a></li>
        </ul>
      </div>
    </li>

    <!-- 9. Settings (SEO Settings, Weight Master, Trending Product) -->
    <li class="nav-item <?php if($curr_p == 'seo' || ($curr_p == 'master' && ($curr_s == 'weight' || $curr_s == 'trending'))){ echo 'active'; } ?>"> 
      <a class="nav-link" data-toggle="collapse" href="#settings-layouts" aria-expanded="<?php echo ($curr_p == 'seo' || ($curr_p == 'master' && ($curr_s == 'weight' || $curr_s == 'trending'))) ? 'true' : 'false'; ?>" aria-controls="settings-layouts"> <i class="fa fa-cog menu-icon"></i> <span class="menu-title">Settings</span> <i class="menu-arrow"></i> </a>
      <div class="collapse <?php if($curr_p == 'seo' || ($curr_p == 'master' && ($curr_s == 'weight' || $curr_s == 'trending'))){ echo 'show'; } ?>" id="settings-layouts">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'seo'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/seo">SEO Settings</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'master' && $curr_s == 'weight'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/master/weight">Weight Master</a></li>
          <li class="nav-item"> <a class="nav-link <?php if($curr_p == 'master' && $curr_s == 'trending'){ echo 'active'; } ?>" href="<?php echo base_url(); ?>administrator/master/trending">Trending Product</a></li>
        </ul>
      </div>
    </li>

    <li class="" style="text-align:center">
      <a class="nav-link sidebar-logout-btn" href="javascript:void(0)" onclick="check_confirm();"><i class="mdi mdi-logout menu-icon mr-2 text-white"></i><span class="menu-title" style="font-weight:700;font-size:15px;">Logout</span> </a> 
    </li>
  </ul>
</nav>