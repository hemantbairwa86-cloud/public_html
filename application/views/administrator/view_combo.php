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

              <div class="d-flex justify-content-between align-items-center">
                <h4 class="card-title"><i class="fa fa-gift mr-2 text-success"></i>Special Combo Offers</h4>
                <a href="<?php echo base_url(); ?>administrator/combo/add" class="btn btn-success mr-2">
                  <i class="fa fa-plus mr-1"></i> Add Combo Offer
                </a>
              </div>
              <hr />

              <div class="row">
                <div class="col-12">
                  <div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Products</th>
                          <th>Combo Title</th>
                          <th>Combo Price</th>
                          <th>Original Price</th>
                          <th>Order</th>
                          <th>Status</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php $i = 1; foreach ($viewdata as $val) { ?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td>
                            <div class="d-flex align-items-center" style="gap: 6px;">
                              <img src="<?php echo $val['img1']; ?>" alt="" style="width:36px;height:36px;object-fit:contain;border-radius:6px;border:1px solid #e2e8f0;">
                              <span>+</span>
                              <img src="<?php echo $val['img2']; ?>" alt="" style="width:36px;height:36px;object-fit:contain;border-radius:6px;border:1px solid #e2e8f0;">
                            </div>
                          </td>
                          <td>
                            <strong><?php echo htmlspecialchars($val['title']); ?></strong><br>
                            <small class="text-muted">
                              <?php echo !empty($val['subtitle']) ? htmlspecialchars($val['subtitle']) : htmlspecialchars($val['product1_name'] . ' + ' . $val['product2_name']); ?>
                            </small>
                          </td>
                          <td><strong class="text-success">₹<?php echo number_format((float)$val['combo_price'], 0); ?></strong></td>
                          <td><?php echo ((float)$val['old_price'] > 0) ? '<s class="text-muted">₹' . number_format((float)$val['old_price'], 0) . '</s>' : '<span class="text-muted">Auto</span>'; ?></td>
                          <td><?php echo (int)$val['sort_order']; ?></td>
                          <td>
                            <?php if ($val['status'] == 1) { ?>
                              <button type="button" class="btn btn-sm btn-toggle changestatus active" data-table="combo_offers" data-field="status" data-id-name="id" data-id="<?php echo $val['id']; ?>" data-toggle="button" aria-pressed="1" autocomplete="off">
                                <div class="handle"></div>
                              </button>
                            <?php } else { ?>
                              <button type="button" class="btn btn-sm btn-toggle changestatus" data-table="combo_offers" data-field="status" data-id-name="id" data-id="<?php echo $val['id']; ?>" data-toggle="button" aria-pressed="0" autocomplete="off">
                                <div class="handle"></div>
                              </button>
                            <?php } ?>
                          </td>
                          <td>
                            <div class="action-btn-group">
                              <a href="<?php echo base_url(); ?>administrator/combo/editview/<?php echo $val['id']; ?>" class="btn btn-sm btn-outline-primary btn-action-icon" title="Edit Combo" data-toggle="tooltip"><i class="fa fa-pencil"></i></a>
                              <a href="javascript:void(0);" onClick="check_confirm_delete('<?php echo $val['id']; ?>');" class="btn btn-sm btn-outline-danger btn-action-icon" title="Delete Combo" data-toggle="tooltip"><i class="fa fa-trash"></i></a>
                            </div>
                          </td>
                        </tr>
                        <?php $i++; } ?>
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
    function check_confirm_delete(row_id) {
      swal({
        title: "Delete",
        text: "Are you sure you want to delete this Combo Offer?",
        icon: "error",
        buttons: true,
        dangerMode: true,
      }).then((willDelete) => {
        if (willDelete) {
          window.location.href = "<?php echo base_url(); ?>administrator/combo/delete/" + row_id;
        }
      });
    }
  </script>
</body>
</html>

