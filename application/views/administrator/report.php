<!DOCTYPE html>
<html lang="en">
  <head>
    <?php $this->load->view('administrator/common/header-js');?>
    <style>
      .kpi-card {
        border-radius: 14px;
        border: 1px solid #e2ece6;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        transition: all 0.25s ease;
        background: #ffffff;
      }
      .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.09) !important;
      }
      @media (min-width: 992px) {
        .col-lg-2-4 {
          flex: 0 0 20%;
          max-width: 20%;
        }
      }
      .preset-btn {
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.82rem;
        padding: 6px 14px;
        transition: all 0.2s ease;
      }
      .preset-btn.active {
        background: #184d47 !important;
        color: #ffffff !important;
        border-color: #184d47 !important;
        box-shadow: 0 4px 10px rgba(24, 77, 71, 0.25);
      }
      .filter-card {
        border-radius: 14px;
        border: 1px solid #e2ece6;
        background: #ffffff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
      }
      .table-report th {
        background: #f4fbf7;
        color: #184d47;
        font-weight: 700;
      }
      
      /* Form Label & Input System Polish */
      .filter-card label,
      .card label {
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        color: #1e293b !important;
        margin-bottom: 6px !important;
      }

      .filter-card .form-control,
      .filter-card select,
      .card .form-control,
      .card select {
        height: 44px !important;
        min-height: 44px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background-color: #ffffff !important;
        color: #1e293b !important;
        font-size: 0.92rem !important;
        font-weight: 500 !important;
        padding: 8px 14px !important;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
        transition: all 0.2s ease !important;
      }

      .filter-card select,
      .card select {
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23179957' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 14px center !important;
        background-size: 14px 10px !important;
        padding-right: 38px !important;
      }

      .filter-card .form-control:focus,
      .filter-card select:focus,
      .card .form-control:focus,
      .card select:focus {
        border-color: #179957 !important;
        box-shadow: 0 0 0 3px rgba(23, 153, 87, 0.18) !important;
        outline: none !important;
      }

      .input-group .form-control {
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
      }

      .input-group-append .input-group-text {
        height: 44px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-left: none !important;
        border-top-right-radius: 8px !important;
        border-bottom-right-radius: 8px !important;
        background-color: #f8fafc !important;
        color: #179957 !important;
        padding: 0 14px !important;
      }

      /* Select2 Container Overrides */
      .select2-container {
        width: 100% !important;
        display: block !important;
      }

      .select2-container--default .select2-selection--single {
        height: 44px !important;
        min-height: 44px !important;
        background-color: #ffffff !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 6px 14px !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
        transition: all 0.2s ease !important;
      }

      .select2-container--default .select2-selection--single:hover {
        border-color: #94a3b8 !important;
      }

      .select2-container--default.select2-container--open .select2-selection--single,
      .select2-container--default .select2-selection--single:focus {
        border-color: #179957 !important;
        box-shadow: 0 0 0 3px rgba(23, 153, 87, 0.18) !important;
        outline: none !important;
      }

      .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-size: 0.92rem !important;
        font-weight: 500 !important;
        line-height: 30px !important;
        padding-left: 0 !important;
        padding-right: 24px !important;
      }

      .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px !important;
        position: absolute !important;
        top: 0 !important;
        right: 12px !important;
        width: 20px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
      }

      .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #179957 transparent transparent transparent !important;
        border-width: 6px 5px 0 5px !important;
        margin-left: 0 !important;
        margin-top: 0 !important;
      }

      .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #179957 transparent !important;
        border-width: 0 5px 6px 5px !important;
      }

      .select2-dropdown {
        background-color: #ffffff !important;
        border: 1.5px solid #179957 !important;
        border-radius: 10px !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12) !important;
        margin-top: 4px !important;
        z-index: 99999 !important;
        overflow: hidden !important;
      }

      .select2-results__option {
        padding: 10px 16px !important;
        font-size: 0.9rem !important;
        font-weight: 500 !important;
        color: #334155 !important;
      }

      .select2-container--default .select2-results__option--highlighted[aria-selected],
      .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #e8f8f0 !important;
        color: #184d47 !important;
        font-weight: 600 !important;
      }
    </style>
  </head>
  <div class="loading style-2" style="display: none;">
    <div class="loading-wheel"></div>
  </div>
  <body>
    <div class="container-scroller">
      <?php $this->load->view('administrator/common/header');?>
      <div class="container-fluid page-body-wrapper">
        <?php $this->load->view('administrator/common/right_sidebar');?>
        <?php $this->load->view('administrator/common/sidebar');?>
        
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="row">
              <div class="col-md-12">
                <div id="errormsg"></div>
                <?php $this->load->view('administrator/common/errors');?>
              </div>
            </div>

            <!-- Page Title Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
              <div>
                <h3 class="font-weight-bold mb-1" style="color: #184d47;"><i class="fa fa-bar-chart mr-2"></i> Reports & Analytics</h3>
                <p class="text-muted small mb-0">Overview of key business metrics, sales revenue, product performance & customer statistics.</p>
              </div>
              <div>
                <a href="<?php echo base_url(); ?>administrator/dashboard" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;"><i class="fa fa-arrow-left mr-1"></i> Back to Dashboard</a>
              </div>
            </div>

            <!-- 5 Executive KPI Metric Summary Cards -->
            <div class="row mb-4">
              <!-- 1. Total Orders Card -->
              <div class="col-lg-2-4 col-md-4 col-sm-6 mb-3">
                <a href="<?php echo base_url(); ?>administrator/order" class="text-decoration-none">
                  <div class="kpi-card p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="stat-icon-wrap d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #179957 0%, #184d47 100%); color: #ffffff; box-shadow: 0 4px 12px rgba(23, 153, 87, 0.25);">
                        <i class="fa fa-shopping-cart" style="font-size: 1.15rem;"></i>
                      </div>
                      <span class="badge font-weight-bold" style="color: #179957; background: #e8f8f0; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">Orders</span>
                    </div>
                    <h3 class="counter-count font-weight-bold mb-0" style="color: #184d47; font-size: 1.7rem; font-family: 'Inter', sans-serif; line-height: 1; margin: 8px 0 2px 0;"><?php echo isset($total_orders) ? $total_orders : 0; ?></h3>
                    <p class="font-weight-bold mb-1" style="font-size: 0.92rem; color: #2d3748 !important;">Total Orders</p>
                    <small class="text-muted d-block font-weight-semibold" style="font-size: 0.76rem;">₹<?php echo number_format(isset($total_sales_amount) ? $total_sales_amount : 0, 2); ?> Total Revenue</small>
                  </div>
                </a>
              </div>

              <!-- 2. Today's Sales Card -->
              <div class="col-lg-2-4 col-md-4 col-sm-6 mb-3">
                <a href="<?php echo base_url(); ?>administrator/report?preset=today" class="text-decoration-none">
                  <div class="kpi-card p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="stat-icon-wrap d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #00b894 0%, #006266 100%); color: #ffffff; box-shadow: 0 4px 12px rgba(0, 184, 148, 0.25);">
                        <i class="fa fa-line-chart" style="font-size: 1.15rem;"></i>
                      </div>
                      <span class="badge font-weight-bold" style="color: #00b894; background: #e6f9f5; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">Today</span>
                    </div>
                    <h3 class="font-weight-bold mb-0" style="color: #006266; font-size: 1.35rem; font-family: 'Inter', sans-serif; line-height: 1.2; margin: 8px 0 2px 0;">₹<?php echo number_format(isset($todays_sales_amount) ? $todays_sales_amount : 0, 2); ?></h3>
                    <p class="font-weight-bold mb-1" style="font-size: 0.92rem; color: #2d3748 !important;">Today's Sales</p>
                    <small class="text-muted d-block font-weight-semibold" style="font-size: 0.76rem;"><?php echo isset($todays_orders_count) ? $todays_orders_count : 0; ?> Orders Today</small>
                  </div>
                </a>
              </div>

              <!-- 3. Total Products Card -->
              <div class="col-lg-2-4 col-md-4 col-sm-6 mb-3">
                <a href="<?php echo base_url(); ?>administrator/product" class="text-decoration-none">
                  <div class="kpi-card p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="stat-icon-wrap d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0984e3 0%, #184d47 100%); color: #ffffff; box-shadow: 0 4px 12px rgba(9, 132, 227, 0.25);">
                        <i class="fa fa-cubes" style="font-size: 1.15rem;"></i>
                      </div>
                      <span class="badge font-weight-bold" style="color: #0984e3; background: #ebf5ff; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">Catalog</span>
                    </div>
                    <h3 class="counter-count font-weight-bold mb-0" style="color: #184d47; font-size: 1.7rem; font-family: 'Inter', sans-serif; line-height: 1; margin: 8px 0 2px 0;"><?php echo isset($total_products) ? $total_products : 0; ?></h3>
                    <p class="font-weight-bold mb-1" style="font-size: 0.92rem; color: #2d3748 !important;">Total Products</p>
                    <small class="text-muted d-block font-weight-semibold" style="font-size: 0.76rem;">Active Store Items</small>
                  </div>
                </a>
              </div>

              <!-- 4. Pending Reviews Card -->
              <div class="col-lg-2-4 col-md-4 col-sm-6 mb-3">
                <a href="<?php echo base_url(); ?>administrator/rating" class="text-decoration-none">
                  <div class="kpi-card p-3" style="border-color: #f6e0b5;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="stat-icon-wrap d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #f39c12 0%, #d35400 100%); color: #ffffff; box-shadow: 0 4px 12px rgba(243, 156, 18, 0.25);">
                        <i class="fa fa-star" style="font-size: 1.15rem;"></i>
                      </div>
                      <span class="badge font-weight-bold" style="color: #d35400; background: #fff8eb; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">Pending</span>
                    </div>
                    <h3 class="counter-count font-weight-bold mb-0" style="color: #d35400; font-size: 1.7rem; font-family: 'Inter', sans-serif; line-height: 1; margin: 8px 0 2px 0;"><?php echo isset($total_pending_product_rating) ? $total_pending_product_rating : 0; ?></h3>
                    <p class="font-weight-bold mb-1" style="font-size: 0.92rem; color: #2d3748 !important;">Pending Reviews</p>
                    <small class="text-muted d-block font-weight-semibold" style="font-size: 0.76rem;">Awaiting Admin Approval</small>
                  </div>
                </a>
              </div>

              <!-- 5. Total Customers Card -->
              <div class="col-lg-2-4 col-md-4 col-sm-6 mb-3">
                <a href="<?php echo base_url(); ?>administrator/customer" class="text-decoration-none">
                  <div class="kpi-card p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="stat-icon-wrap d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #6c5ce7 0%, #341f97 100%); color: #ffffff; box-shadow: 0 4px 12px rgba(108, 92, 231, 0.25);">
                        <i class="fa fa-users" style="font-size: 1.15rem;"></i>
                      </div>
                      <span class="badge font-weight-bold" style="color: #6c5ce7; background: #f3f0ff; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">Users</span>
                    </div>
                    <h3 class="counter-count font-weight-bold mb-0" style="color: #341f97; font-size: 1.7rem; font-family: 'Inter', sans-serif; line-height: 1; margin: 8px 0 2px 0;"><?php echo isset($total_customers) ? $total_customers : 0; ?></h3>
                    <p class="font-weight-bold mb-1" style="font-size: 0.92rem; color: #2d3748 !important;">Total Customers</p>
                    <small class="text-muted d-block font-weight-semibold" style="font-size: 0.76rem;">Registered Accounts</small>
                  </div>
                </a>
              </div>
            </div>

            <!-- Dynamic Filter & Search Control Panel -->
            <div class="row mb-4">
              <div class="col-md-12">
                <div class="filter-card card">
                  <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3 border-bottom pb-3">
                      <div>
                        <h4 class="card-title mb-1" style="color: #184d47; font-size: 1.15rem;"><i class="fa fa-filter mr-2"></i> Report Filter Options</h4>
                        <p class="text-muted small mb-0">Select date range, customer, or payment status to filter sales reports.</p>
                      </div>
                      <!-- Quick Date Presets -->
                      <div class="btn-group mt-2 mt-md-0" role="group" aria-label="Quick Presets">
                        <a href="<?php echo base_url(); ?>administrator/report?preset=today" class="btn btn-outline-success preset-btn <?php echo (isset($preset) && $preset=='today') ? 'active' : ''; ?>">Today</a>
                        <a href="<?php echo base_url(); ?>administrator/report?preset=yesterday" class="btn btn-outline-success preset-btn <?php echo (isset($preset) && $preset=='yesterday') ? 'active' : ''; ?>">Yesterday</a>
                        <a href="<?php echo base_url(); ?>administrator/report?preset=7days" class="btn btn-outline-success preset-btn <?php echo (isset($preset) && $preset=='7days') ? 'active' : ''; ?>">Last 7 Days</a>
                        <a href="<?php echo base_url(); ?>administrator/report?preset=this_month" class="btn btn-outline-success preset-btn <?php echo (isset($preset) && $preset=='this_month') ? 'active' : ''; ?>">This Month</a>
                        <a href="<?php echo base_url(); ?>administrator/report?preset=all" class="btn btn-outline-success preset-btn <?php echo (isset($preset) && $preset=='all') ? 'active' : ''; ?>">All Time</a>
                      </div>
                    </div>

                    <form method="GET" action="<?php echo base_url(); ?>administrator/report" id="filter_report_form">
                      <div class="row">
                        <div class="col-md-3 form-group">
                          <label class="font-weight-semibold text-dark">From Date</label>
                          <div class="input-group">
                            <input type="text" name="from_date" class="form-control" id="from_date_filter" value="<?php echo isset($from_date) ? $from_date : date('d/m/Y'); ?>" placeholder="DD/MM/YYYY" required>
                            <div class="input-group-append">
                              <span class="input-group-text bg-white"><i class="mdi mdi-calendar text-success"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-3 form-group">
                          <label class="font-weight-semibold text-dark">To Date</label>
                          <div class="input-group">
                            <input type="text" name="to_date" class="form-control" id="to_date_filter" value="<?php echo isset($to_date) ? $to_date : date('d/m/Y'); ?>" placeholder="DD/MM/YYYY" required>
                            <div class="input-group-append">
                              <span class="input-group-text bg-white"><i class="mdi mdi-calendar text-success"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-3 form-group">
                          <label class="font-weight-semibold text-dark">Select Customer</label>
                          <select name="user_id" id="user_id_filter" class="form-control js-example-basic-single" style="width:100%">
                            <option value="all" <?php echo (!isset($user_id) || $user_id=='all') ? 'selected' : ''; ?>>- All Customers -</option>
                            <?php if(!empty($users)) { foreach ($users as $key => $value) { ?>
                            <option value="<?php echo $value['id']; ?>" <?php echo (isset($user_id) && $user_id==$value['id']) ? 'selected' : ''; ?>><?php echo $value['name']." ".$value['surname']; ?> (<?php echo $value['email']; ?>)</option>
                            <?php } } ?>
                          </select>
                        </div>
                        <div class="col-md-3 form-group">
                          <label class="font-weight-semibold text-dark">Payment Status</label>
                          <select name="paid_status" id="paid_status_filter" class="form-control">
                            <option value="all" <?php echo (!isset($paid_status) || $paid_status=='all') ? 'selected' : ''; ?>>- All Payment Statuses -</option>
                            <option value="1" <?php echo (isset($paid_status) && $paid_status==='1') ? 'selected' : ''; ?>>Paid (Success)</option>
                            <option value="0" <?php echo (isset($paid_status) && $paid_status==='0') ? 'selected' : ''; ?>>Pending / Failed</option>
                          </select>
                        </div>
                      </div>

                      <div class="d-flex align-items-center justify-content-end" style="gap: 10px;">
                        <a href="<?php echo base_url(); ?>administrator/report" class="btn btn-light btn-sm font-weight-bold" style="border-radius: 8px;">Reset Filter</a>
                        <button type="submit" class="btn btn-success btn-sm font-weight-bold" style="border-radius: 8px; background: linear-gradient(135deg, #179957 0%, #184d47 100%); border: none; padding: 8px 22px;"><i class="fa fa-search mr-1"></i> Apply Filter</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <!-- Filtered Results Table & Metric Breakdown -->
            <?php 
              $calc_total_sales = 0;
              $calc_order_count = !empty($filtered_orders) ? count($filtered_orders) : 0;
              $paid_count = 0;
              if(!empty($filtered_orders)) {
                foreach($filtered_orders as $ord) {
                  $calc_total_sales += (float)$ord['final_total'];
                  if($ord['paid_status'] == 1) { $paid_count++; }
                }
              }
              $avg_order_value = ($calc_order_count > 0) ? ($calc_total_sales / $calc_order_count) : 0;
            ?>

            <div class="row mb-4">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-body p-4">
                    <!-- Filtered Summary Banner -->
                    <div class="row align-items-center mb-4 p-3" style="background: #f4fbf7; border-radius: 12px; border: 1px solid #d3eee0;">
                      <div class="col-md-3 text-center text-md-left mb-2 mb-md-0 border-right">
                        <span class="text-muted small text-uppercase font-weight-bold d-block">Filtered Sales Revenue</span>
                        <h3 class="font-weight-bold mb-0 text-success">₹<?php echo number_format($calc_total_sales, 2); ?></h3>
                      </div>
                      <div class="col-md-3 text-center text-md-left mb-2 mb-md-0 border-right">
                        <span class="text-muted small text-uppercase font-weight-bold d-block">Orders Count</span>
                        <h3 class="font-weight-bold mb-0" style="color: #184d47;"><?php echo $calc_order_count; ?> Orders</h3>
                      </div>
                      <div class="col-md-3 text-center text-md-left mb-2 mb-md-0 border-right">
                        <span class="text-muted small text-uppercase font-weight-bold d-block">Avg Order Value</span>
                        <h3 class="font-weight-bold mb-0 text-info">₹<?php echo number_format($avg_order_value, 2); ?></h3>
                      </div>
                      <div class="col-md-3 text-center text-md-right">
                        <form method="POST" action="<?php echo base_url(); ?>administrator/report/orders" target="_blank" class="d-inline-block">
                          <input type="hidden" name="from_date" value="<?php echo isset($from_date) ? $from_date : date('d/m/Y'); ?>">
                          <input type="hidden" name="to_date" value="<?php echo isset($to_date) ? $to_date : date('d/m/Y'); ?>">
                          <input type="hidden" name="user_id" value="<?php echo isset($user_id) ? $user_id : 'all'; ?>">
                          <input type="hidden" name="payment_mode" value="<?php echo (isset($paid_status) && $paid_status==='1') ? 'Success' : ((isset($paid_status) && $paid_status==='0') ? 'Cancel' : '-All-'); ?>">
                          <button type="submit" class="btn btn-outline-primary btn-sm font-weight-bold" style="border-radius: 8px;"><i class="fa fa-print mr-1"></i> Print / PDF Report</button>
                        </form>
                      </div>
                    </div>

                    <div class="table-responsive">
                      <table id="report-order-listing" class="table table-report table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Customer Name</th>
                            <th>City</th>
                            <th>Total Amount</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php if(!empty($filtered_orders)) { 
                            foreach ($filtered_orders as $key => $val) { ?>
                          <tr>
                            <td class="font-weight-bold"><?php echo ($key+1); ?></td>
                            <td>
                              <span class="badge badge-light text-dark font-weight-bold" style="border: 1px solid #e0e0e0;">
                                <?php echo !empty($val['order_id']) ? $val['order_id'] : 'ORD-'.$val['id']; ?>
                              </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($val['oreder_date'])); ?></td>
                            <td class="font-weight-bold" style="color: #184d47;"><?php echo ucwords($val['name']." ".$val['surname']); ?></td>
                            <td><?php echo ucwords($val['billing_city']); ?></td>
                            <td class="font-weight-bold text-success">₹<?php echo number_format($val['final_total'], 2); ?></td>
                            <td>
                              <?php if($val['paid_status'] == 1) { ?>
                                <span class="badge badge-success px-2 py-1"><i class="fa fa-check-circle mr-1"></i> Paid</span>
                              <?php } else { ?>
                                <span class="badge badge-danger px-2 py-1"><i class="fa fa-times-circle mr-1"></i> Failed / Pending</span>
                              <?php } ?>
                            </td>
                            <td>
                              <div class="action-btn-group">
                                <a href="<?php echo base_url()."administrator/order/view/".md5($val['order_id']); ?>" target="_blank" class="btn btn-sm btn-outline-primary btn-action-icon" title="Print Invoice" data-toggle="tooltip"><i class="fa fa-print"></i></a>
                                <a href="<?php echo base_url()."administrator/order/detail/".md5($val['order_id']); ?>" class="btn btn-sm btn-outline-info btn-action-icon" title="View Order Details" data-toggle="tooltip"><i class="fa fa-eye"></i></a>
                              </div>
                            </td>
                          </tr>
                          <?php } } else { ?>
                          <tr>
                            <td colspan="8" class="text-center p-4 text-muted">
                              <i class="fa fa-inbox mb-2 d-block" style="font-size: 2rem; opacity: 0.4;"></i>
                              No order records found for the selected date range and filter criteria.
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Product Category Report Generator Form -->
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-body p-4">
                    <h4 class="card-title" style="color: #184d47;"><i class="fa fa-cubes mr-2"></i> Category & Product Performance Report</h4>
                    <hr>
                    <form method="POST" action="<?php echo base_url()."administrator/report/product"; ?>" target="_blank" id="form_two">
                      <div class="row mb-3">
                        <div class="col-md-3 form-group">
                          <label for="from_date_third" class="font-weight-semibold">From Date<span class="text-danger">*</span></label>
                          <div class="input-group">
                            <input type="text" name="from_date" class="form-control" id="from_date_third" placeholder="From Date" value="<?php echo date('d/m/Y'); ?>" required>
                            <div class="input-group-append">
                              <span class="input-group-text bg-white"><i class="mdi mdi-calendar text-success"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-3 form-group">
                          <label for="to_date_fourth" class="font-weight-semibold">To Date <span class="text-danger">*</span></label>
                          <div class="input-group">
                            <input type="text" name="to_date" class="form-control" id="to_date_fourth" placeholder="To Date" value="<?php echo date('d/m/Y'); ?>" required>
                            <div class="input-group-append">
                              <span class="input-group-text bg-white"><i class="mdi mdi-calendar text-success"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-3 form-group">
                          <label for="category" class="font-weight-semibold">Select Category <span class="text-danger">*</span></label>
                          <select name="category" id="category" class="form-control js-example-basic-single" style="width:100%" onChange="get_ajax_sub(this.value);">
                            <option value="All">- All Categories -</option>
                            <?php if(!empty($product_category)) { foreach($product_category as $key=>$val) { ?>
                            <option value="<?php echo $val['id']; ?>"><?php echo $val['name']; ?></option>
                            <?php } } ?>
                          </select>
                        </div>
                        <div class="col-md-3 form-group">
                          <label for="product_id" class="font-weight-semibold">Select Product</label>
                          <select name="product_id" id="product_id" class="form-control js-example-basic-single" style="width:100%">
                            <option value="All">- All Products -</option>
                          </select>
                        </div>
                      </div>
                      <div class="d-flex justify-content-end">
                        <button type="submit" name="print_data" value="print_data" id="btn_submit_print" class="btn btn-primary btn-sm font-weight-bold" style="border-radius: 8px; padding: 8px 22px;"><i class="fa fa-print mr-1"></i> Generate Product Report</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <?php $this->load->view('administrator/common/footer');?>
        </div>
      </div>
    </div>
    <?php $this->load->view('administrator/common/footer-js');?>
    <script src="<?php echo base_url(); ?>assest/administrator/js/select2.js"></script>
    <script>
      $(function() {
        if($("#from_date_filter").length) {
          $("#from_date_filter").datepicker({format: 'dd/mm/yyyy', autoHide: true});
        }
        if($("#to_date_filter").length) {
          $("#to_date_filter").datepicker({format: 'dd/mm/yyyy', autoHide: true});
        }
        if($("#from_date_third").length) {
          $("#from_date_third").datepicker({format: 'dd/mm/yyyy', autoHide: true});
        }
        if($("#to_date_fourth").length) {
          $("#to_date_fourth").datepicker({format: 'dd/mm/yyyy', autoHide: true});
        }
      });

      function get_ajax_sub(cat_id) {
        if(cat_id != "" && cat_id > 0 && cat_id != 'All') {
          $.ajax({
            type: 'POST',
            dataType: 'JSON',
            url: '<?php echo base_url(); ?>administrator/report/getProducts',
            data: {cat_id: cat_id},
            error: function() {
              console.log("Error fetching products");
            },
            success: function(data) {
              $('#product_id').html(data.html);
            }
          });
        } else {
          $('#product_id').html('<option value="All">- All Products -</option>');
        }
      }
    </script>
  </body>
</html>