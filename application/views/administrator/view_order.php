<!DOCTYPE html>
<html lang="en">
   <head>
      <?php $this->load->view('administrator/common/header-js');?>
   </head>
   <body>
      <div class="container-scroller">
         <?php $this->load->view('administrator/common/header');?>
         <div class="container-fluid page-body-wrapper">
            <?php $this->load->view('administrator/common/right_sidebar');?>
            <?php $this->load->view('administrator/common/sidebar');?>
            
            <div class="main-panel">
               <div class="content-wrapper">
                  <div class="card">
                     <div class="card-body">
                        <div id="errormsg"></div>
                        <?php $this->load->view('administrator/common/errors');?> 
                        
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3 border-bottom pb-3">
                           <div>
                              <h4 class="card-title mb-1" style="color: #184d47;"><i class="fa fa-shopping-cart mr-2"></i> Orders Management</h4>
                              <p class="text-muted small mb-0">View, search, and filter customer order details, delivery status & invoices.</p>
                           </div>
                           <div class="btn-group mt-2 mt-md-0" role="group" aria-label="Order Status Filters">
                              <a href="<?php echo base_url(); ?>administrator/order" class="btn btn-outline-success btn-sm <?php echo (!isset($_GET['status']) || $_GET['status']=='all' || $_GET['status']=='') ? 'active' : ''; ?>">All Orders</a>
                              <a href="<?php echo base_url(); ?>administrator/order?status=pending" class="btn btn-outline-success btn-sm <?php echo (isset($_GET['status']) && $_GET['status']=='pending') ? 'active' : ''; ?>">Pending</a>
                              <a href="<?php echo base_url(); ?>administrator/order?status=delivered" class="btn btn-outline-success btn-sm <?php echo (isset($_GET['status']) && $_GET['status']=='delivered') ? 'active' : ''; ?>">Delivered</a>
                              <a href="<?php echo base_url(); ?>administrator/order?status=cancelled" class="btn btn-outline-success btn-sm <?php echo (isset($_GET['status']) && $_GET['status']=='cancelled') ? 'active' : ''; ?>">Cancelled</a>
                           </div>
                        </div>

                        <!-- Orders Dynamic Filter Row -->
                        <div class="row mb-3 p-3" style="background: #f8fafc; border-radius: 10px; border: 1px solid #e2ece6;">
                           <div class="col-md-3 form-group mb-2 mb-md-0">
                              <label class="font-weight-semibold text-dark mb-1" style="font-size: 0.85rem;">Delivery Status</label>
                              <select id="filter_delivery_status" class="form-control">
                                 <option value="all" <?php echo (!isset($_GET['status']) || $_GET['status']=='all' || $_GET['status']=='') ? 'selected' : ''; ?>>- All Delivery Statuses -</option>
                                 <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status']=='pending') ? 'selected' : ''; ?>>Pending</option>
                                 <option value="dispatch" <?php echo (isset($_GET['status']) && $_GET['status']=='dispatch') ? 'selected' : ''; ?>>Dispatched</option>
                                 <option value="delivered" <?php echo (isset($_GET['status']) && $_GET['status']=='delivered') ? 'selected' : ''; ?>>Delivered</option>
                                 <option value="cancelled" <?php echo (isset($_GET['status']) && $_GET['status']=='cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                              </select>
                           </div>
                           <div class="col-md-3 form-group mb-2 mb-md-0">
                              <label class="font-weight-semibold text-dark mb-1" style="font-size: 0.85rem;">Payment Status</label>
                              <select id="filter_paid_status" class="form-control">
                                 <option value="all">- All Payment Statuses -</option>
                                 <option value="1">Paid (Success)</option>
                                 <option value="0">Failed / Pending</option>
                              </select>
                           </div>
                           <div class="col-md-2 form-group mb-2 mb-md-0">
                              <label class="font-weight-semibold text-dark mb-1" style="font-size: 0.85rem;">From Date</label>
                              <input type="text" id="filter_from_date" class="form-control" placeholder="DD/MM/YYYY">
                           </div>
                           <div class="col-md-2 form-group mb-2 mb-md-0">
                              <label class="font-weight-semibold text-dark mb-1" style="font-size: 0.85rem;">To Date</label>
                              <input type="text" id="filter_to_date" class="form-control" placeholder="DD/MM/YYYY">
                           </div>
                           <div class="col-md-2 d-flex align-items-end mb-2 mb-md-0">
                              <button type="button" id="btn_apply_order_filter" class="btn btn-success btn-block font-weight-bold" style="height: 44px;"><i class="fa fa-filter mr-1"></i> Filter</button>
                           </div>
                        </div>

                        <div class="row">
                           <div class="col-12">
                              <div class="table-responsive">
                                 <table id="order_listing" class="table table-hover">
                                    <thead>
                                       <tr>
                                          <th>Sr No.</th>
                                          <th>Order No.</th>
                                          <th>Date</th>
                                          <th>Customer Name</th>
                                          <th>City</th>
                                          <th>Bill Amount</th>                                          
                                          <th>Status</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                    <tbody>                                      
                                    </tbody>
                                 </table>
                              </div>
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
      <script type="text/javascript">
            $(document).ready(function() {
               if($("#filter_from_date").length) {
                  $("#filter_from_date").datepicker({format: 'dd/mm/yyyy', autoHide: true});
               }
               if($("#filter_to_date").length) {
                  $("#filter_to_date").datepicker({format: 'dd/mm/yyyy', autoHide: true});
               }

               var dataTable = $('#order_listing').DataTable( {
                 "processing": true,
                 "serverSide": true,
                 "ajax":{
                    url :"<?php echo base_url(); ?>administrator/order/view_order_ajax_data",
                    type: "post",
                    data: function(d) {
                       d.status_filter = $('#filter_delivery_status').val();
                       d.paid_status = $('#filter_paid_status').val();
                       d.from_date = $('#filter_from_date').val();
                       d.to_date = $('#filter_to_date').val();
                    },
                    error: function(){  
                    }
                 }
               } );

               $('#filter_delivery_status, #filter_paid_status').on('change', function() {
                  dataTable.draw();
               });

               $('#btn_apply_order_filter').on('click', function() {
                  dataTable.draw();
               });
            });
      </script>
   </body>
</html>