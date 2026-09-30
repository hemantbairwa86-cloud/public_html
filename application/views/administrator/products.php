<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('administrator/common/header-js');?>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assest/administrator/summernote/dist/summernote-bs4.css">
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
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                  <h4 class="card-title mb-1" style="color: #184d47;"><i class="fa fa-th mr-2"></i> All Products</h4>
                  <p class="text-muted small mb-0">Manage catalog products, pricing variants, categories & store visibility.</p>
                </div>
                <a href="<?php echo base_url(); ?>administrator/product/add" class="btn btn-success font-weight-bold"><i class="fa fa-plus-circle mr-1"></i> Add New Product</a>
              </div>
              
              <div class="row">
                <div class="col-md-12">
                  <div id="errormsg"></div>
                  <?php $this->load->view('administrator/common/errors');?>             
                </div>
              </div>

              <!-- Product Dynamic Filter Row -->
              <div class="row mb-3 p-3" style="background: #f8fafc; border-radius: 10px; border: 1px solid #e2ece6;">
                <div class="col-md-5 form-group mb-2 mb-md-0">
                  <label class="font-weight-semibold text-dark mb-1" style="font-size: 0.85rem;">Filter By Category</label>
                  <select id="filter_cat_id" class="form-control">
                    <option value="All">- All Categories -</option>
                    <?php if(!empty($product_category)) { foreach($product_category as $cat) { ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                    <?php } } ?>
                  </select>
                </div>
                <div class="col-md-5 form-group mb-2 mb-md-0">
                  <label class="font-weight-semibold text-dark mb-1" style="font-size: 0.85rem;">Filter By Status</label>
                  <select id="filter_status_id" class="form-control">
                    <option value="All">- All Statuses -</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                  </select>
                </div>
                <div class="col-md-2 d-flex align-items-end mb-2 mb-md-0">
                  <button type="button" id="btn_apply_product_filter" class="btn btn-success btn-block font-weight-bold" style="height: 44px;"><i class="fa fa-filter mr-1"></i> Filter</button>
                </div>
              </div>

              <div class="row">
                <div class="col-12">
                  <div class="table-responsive">
                    <table id="tbl_product" class="table table-hover">
                      <thead>
                        <tr>
                            <th>No</th>
                            <th>Image</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Product Code</th>
                            <th>Status</th>
                            <th>Actions</th>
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
  var dataTableProduct;
  $(document).ready(function() {
      generate_dt();

      $('#filter_cat_id, #filter_status_id').on('change', function() {
          dataTableProduct.draw();
      });

      $('#btn_apply_product_filter').on('click', function() {
          dataTableProduct.draw();
      });
  });

  function generate_dt() {
      dataTableProduct = $('#tbl_product').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          url: "<?php echo base_url(); ?>administrator/product/get_dt_product", 
          type: "post",
          data: function(d) {
             d.cat_id = $('#filter_cat_id').val();
             d.status_filter = $('#filter_status_id').val();
          },
          error: function() {  
             $("#tbl_product").append('<tbody class="employee-grid-error"><tr><th colspan="7">No Data found</th></tr></tbody>');
          }
        }
      });
  }

  function check_confirm_delete(row_id) {
    swal({
          title: "Delete",
          text: 'Are You Sure To Delete this Product ???',
          icon: "error",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
              window.location.href = "<?php echo base_url() ?>"+"administrator/product/delete_product/"+row_id;
          }
        });
  }
</script>
</body>
</html>