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
          <div class="row">
            <div class="col-md-8 grid-margin stretch-card offset-md-2">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title"><i class="fa fa-gift mr-2 text-success"></i><?php echo $button_value; ?> Combo Offer</h4>
                  <hr>
                  <?php
                    $action = (isset($id) && $id != "")
                      ? base_url().'administrator/combo/edit'
                      : base_url().'administrator/combo/add';
                  ?>
                  <form action="<?php echo $action; ?>" method="post" autocomplete="off">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                    <div class="form-group">
                      <label class="font-weight-bold">Combo Title <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($title); ?>" placeholder="e.g. KesaCare & Vitality Combo" required>
                      <div class="text-danger"><?php echo form_error('title'); ?></div>
                    </div>

                    <div class="form-group">
                      <label class="font-weight-bold">Subtitle (Optional)</label>
                      <input type="text" class="form-control" name="subtitle" value="<?php echo htmlspecialchars($subtitle); ?>" placeholder="Leave blank to auto-display Product 1 + Product 2">
                    </div>

                    <div class="row">
                      <div class="col-md-6 form-group">
                        <label class="font-weight-bold">Select Product 1 <span class="text-danger">*</span></label>
                        <select class="form-control" name="product1_id" required>
                          <option value="">-- Choose First Product --</option>
                          <?php foreach ($products as $p) { ?>
                            <option value="<?php echo $p['id']; ?>" <?php echo ($product1_id == $p['id']) ? 'selected' : ''; ?>>
                              <?php echo htmlspecialchars($p['name']); ?><?php echo !empty($p['cat_name']) ? ' (' . htmlspecialchars($p['cat_name']) . ')' : ''; ?>
                            </option>
                          <?php } ?>
                        </select>
                        <div class="text-danger"><?php echo form_error('product1_id'); ?></div>
                      </div>

                      <div class="col-md-6 form-group">
                        <label class="font-weight-bold">Select Product 2 <span class="text-danger">*</span></label>
                        <select class="form-control" name="product2_id" required>
                          <option value="">-- Choose Second Product --</option>
                          <?php foreach ($products as $p) { ?>
                            <option value="<?php echo $p['id']; ?>" <?php echo ($product2_id == $p['id']) ? 'selected' : ''; ?>>
                              <?php echo htmlspecialchars($p['name']); ?><?php echo !empty($p['cat_name']) ? ' (' . htmlspecialchars($p['cat_name']) . ')' : ''; ?>
                            </option>
                          <?php } ?>
                        </select>
                        <div class="text-danger"><?php echo form_error('product2_id'); ?></div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Combo Price (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="1" class="form-control" name="combo_price" value="<?php echo htmlspecialchars($combo_price); ?>" placeholder="e.g. 340" required>
                        <div class="text-danger"><?php echo form_error('combo_price'); ?></div>
                      </div>

                      <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Original Price (₹) (Optional)</label>
                        <input type="number" step="0.01" min="0" class="form-control" name="old_price" value="<?php echo htmlspecialchars($old_price); ?>" placeholder="Auto if blank">
                      </div>

                      <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Display Order</label>
                        <input type="number" min="0" class="form-control" name="sort_order" value="<?php echo (int)$sort_order; ?>">
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="comboStatus" name="status" value="1" <?php echo ($status == 1) ? 'checked' : ''; ?>>
                        <label class="custom-control-label font-weight-bold text-success" for="comboStatus">Active (Display on Website)</label>
                      </div>
                    </div>

                    <hr>
                    <a href="<?php echo base_url('administrator/combo'); ?>" class="btn btn-outline-danger">Cancel</a>
                    <button type="submit" class="btn btn-success pull-right"><?php echo $button_value; ?> Combo Offer</button>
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
</body>
</html>

