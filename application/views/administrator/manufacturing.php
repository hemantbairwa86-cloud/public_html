<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('administrator/common/header-js');?>
<style>
.mfg-admin-card {
  border-radius: 12px;
  box-shadow: 0 4px 18px rgba(0,0,0,0.08);
  border: 1px solid #e2e8f0;
}
.mfg-preview-box {
  background: linear-gradient(135deg, #0d3820 0%, #155e37 100%);
  color: #ffffff;
  padding: 30px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}
.mfg-preview-badge {
  background: rgba(234, 179, 8, 0.2);
  color: #facc15;
  border: 1px solid rgba(234, 179, 8, 0.4);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
  padding: 4px 14px;
  border-radius: 20px;
  display: inline-block;
  text-transform: uppercase;
}
.mfg-stat-chip {
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.15);
  padding: 12px;
  border-radius: 10px;
  text-align: center;
}
</style>
</head>
<body>
<div class="loading style-2" style="display: none;">
  <div class="loading-wheel"></div>
</div>
<div class="container-scroller">
  <?php $this->load->view('administrator/common/header');?>
  <div class="container-fluid page-body-wrapper">
    <?php $this->load->view('administrator/common/right_sidebar');?>
    <?php $this->load->view('administrator/common/sidebar');?>
    <div class="main-panel">
      <div class="content-wrapper">
        <?php $this->load->view('administrator/common/errors');?>
        
        <div class="row">
          <!-- Form Card -->
          <div class="col-lg-7 mb-4">
            <div class="card mfg-admin-card">
              <div class="card-body">
                <h4 class="card-title text-success"><i class="fa fa-industry mr-2"></i> Edit Home Manufacturing Section</h4>
                <p class="card-description">Control the dynamic Manufacturing & Company Overview section displayed below Best Sellers on the homepage.</p>
                <hr>
                
                <?php $action = base_url().'administrator/manufacturing'; ?>
                <?php echo form_open_multipart($action, array('id' => 'mfgForm')); ?>
                
                <div class="form-group">
                  <label class="font-weight-bold">Section Status</label>
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="status" name="status" value="1" <?php echo (!isset($mfg['status']) || $mfg['status'] == 1) ? 'checked' : ''; ?>>
                    <label class="custom-control-label font-weight-bold text-success" for="status">Display Section on Homepage</label>
                  </div>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold">Badge Title / Tag <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="badge_title" id="inp_badge" value="<?php echo htmlspecialchars($mfg['badge_title'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold">Main Heading <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="main_heading" id="inp_main" value="<?php echo htmlspecialchars($mfg['main_heading'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold">Sub Heading / Tagline <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="sub_heading" id="inp_sub" value="<?php echo htmlspecialchars($mfg['sub_heading'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold">Paragraph 1 (Main Manufacturing Info) <span class="text-danger">*</span></label>
                  <textarea class="form-control" name="content_p1" id="inp_p1" rows="4" required><?php echo htmlspecialchars($mfg['content_p1'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold">Paragraph 2 (Vision & R&D Commitment)</label>
                  <textarea class="form-control" name="content_p2" id="inp_p2" rows="4"><?php echo htmlspecialchars($mfg['content_p2'] ?? ''); ?></textarea>
                </div>

                <div class="row">
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Stat 1 Value</label>
                    <input type="text" class="form-control" name="stat1_val" id="inp_s1_val" value="<?php echo htmlspecialchars($mfg['stat1_val'] ?? '500+'); ?>">
                  </div>
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Stat 1 Label</label>
                    <input type="text" class="form-control" name="stat1_label" id="inp_s1_lbl" value="<?php echo htmlspecialchars($mfg['stat1_label'] ?? 'Satisfied Clients'); ?>">
                  </div>
                </div>

                <div class="row">
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Stat 2 Value</label>
                    <input type="text" class="form-control" name="stat2_val" id="inp_s2_val" value="<?php echo htmlspecialchars($mfg['stat2_val'] ?? '200+'); ?>">
                  </div>
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Stat 2 Label</label>
                    <input type="text" class="form-control" name="stat2_label" id="inp_s2_lbl" value="<?php echo htmlspecialchars($mfg['stat2_label'] ?? 'Total Products'); ?>">
                  </div>
                </div>

                <div class="row">
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Stat 3 Value</label>
                    <input type="text" class="form-control" name="stat3_val" value="<?php echo htmlspecialchars($mfg['stat3_val'] ?? '1987'); ?>">
                  </div>
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Stat 3 Label</label>
                    <input type="text" class="form-control" name="stat3_label" value="<?php echo htmlspecialchars($mfg['stat3_label'] ?? 'Established Year'); ?>">
                  </div>
                </div>

                <div class="row">
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Stat 4 Value</label>
                    <input type="text" class="form-control" name="stat4_val" value="<?php echo htmlspecialchars($mfg['stat4_val'] ?? '100%'); ?>">
                  </div>
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Stat 4 Label</label>
                    <input type="text" class="form-control" name="stat4_label" value="<?php echo htmlspecialchars($mfg['stat4_label'] ?? 'Pure & Natural'); ?>">
                  </div>
                </div>

                <div class="row">
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Pillar 1 Title</label>
                    <input type="text" class="form-control" name="pillar1_title" value="<?php echo htmlspecialchars($mfg['pillar1_title'] ?? 'Swadeshi'); ?>">
                  </div>
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Pillar 1 Description</label>
                    <input type="text" class="form-control" name="pillar1_desc" value="<?php echo htmlspecialchars($mfg['pillar1_desc'] ?? 'Authentic Indian heritage & Atmanirbhar Bharat vision'); ?>">
                  </div>
                </div>

                <div class="row">
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Pillar 2 Title</label>
                    <input type="text" class="form-control" name="pillar2_title" value="<?php echo htmlspecialchars($mfg['pillar2_title'] ?? 'Natural'); ?>">
                  </div>
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Pillar 2 Description</label>
                    <input type="text" class="form-control" name="pillar2_desc" value="<?php echo htmlspecialchars($mfg['pillar2_desc'] ?? 'Pure FDA approved herbal ingredients'); ?>">
                  </div>
                </div>

                <div class="row">
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Pillar 3 Title</label>
                    <input type="text" class="form-control" name="pillar3_title" value="<?php echo htmlspecialchars($mfg['pillar3_title'] ?? 'Herbal Ingredients'); ?>">
                  </div>
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Pillar 3 Description</label>
                    <input type="text" class="form-control" name="pillar3_desc" value="<?php echo htmlspecialchars($mfg['pillar3_desc'] ?? 'Carefully selected ingredients for Ayurvedic and herbal formulations.'); ?>">
                  </div>
                </div>

                <div class="row">
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Pillar 4 Title</label>
                    <input type="text" class="form-control" name="pillar4_title" value="<?php echo htmlspecialchars($mfg['pillar4_title'] ?? 'Complete Manufacturing Solutions'); ?>">
                  </div>
                  <div class="col-6 form-group">
                    <label class="font-weight-bold">Pillar 4 Description</label>
                    <input type="text" class="form-control" name="pillar4_desc" value="<?php echo htmlspecialchars($mfg['pillar4_desc'] ?? 'From formulation and manufacturing to packaging and private labelling.'); ?>">
                  </div>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold">Banner Image</label>
                  <input type="file" name="image" id="mfg_image_input" accept="image/*" class="form-control-file mb-2">
                  <small class="d-block text-muted mb-1">Banner Preview:</small>
                  <?php if (!empty($mfg['image'])) { ?>
                    <img id="mfg_image_preview" src="<?php echo base_url(); ?><?php echo (strpos($mfg['image'], '/') !== false || file_exists('./uploads/banners/'.$mfg['image'])) ? 'uploads/banners/'.$mfg['image'] : 'assest/frontend/images/banners/about.jpg'; ?>" style="max-height: 120px; border-radius: 8px; border: 1px solid #ccc;">
                  <?php } else { ?>
                    <img id="mfg_image_preview" src="" style="display:none; max-height: 120px; border-radius: 8px; border: 1px solid #ccc;">
                  <?php } ?>
                </div>
                <script>
                  document.getElementById('mfg_image_input').addEventListener('change', function(e) {
                    var file = e.target.files && e.target.files[0];
                    if (!file) return;
                    var reader = new FileReader();
                    reader.onload = function(ev) {
                      var img = document.getElementById('mfg_image_preview');
                      img.src = ev.target.result;
                      img.style.display = 'inline-block';
                    };
                    reader.readAsDataURL(file);
                  });
                </script>

                <hr>
                <button type="submit" class="btn btn-success btn-lg float-right"><i class="fa fa-save mr-1"></i> Save Changes</button>
                <?php echo form_close(); ?>
              </div>
            </div>
          </div>

          <!-- Live Preview Card -->
          <div class="col-lg-5 mb-4">
            <div class="card mfg-admin-card sticky-top" style="top: 80px;">
              <div class="card-body">
                <h5 class="card-title text-primary"><i class="fa fa-eye mr-2"></i> Live Storefront Preview</h5>
                <p class="text-muted small">Real-time representation of how the Manufacturing section renders on the home page.</p>
                <hr>
                
                <div class="mfg-preview-box">
                  <span class="mfg-preview-badge mb-2" id="prev_badge"><?php echo htmlspecialchars($mfg['badge_title'] ?? ''); ?></span>
                  <h4 class="font-weight-bold mt-2 text-white" id="prev_main"><?php echo htmlspecialchars($mfg['main_heading'] ?? ''); ?></h4>
                  <h6 style="color: #facc15;" id="prev_sub"><?php echo htmlspecialchars($mfg['sub_heading'] ?? ''); ?></h6>
                  <p class="small text-light mt-3" style="opacity: 0.9; line-height: 1.5;" id="prev_p1"><?php echo htmlspecialchars($mfg['content_p1'] ?? ''); ?></p>
                  
                  <div class="row mt-3">
                    <div class="col-6 mb-2">
                      <div class="mfg-stat-chip">
                        <div class="h5 font-weight-bold mb-0 text-warning" id="prev_s1_v"><?php echo htmlspecialchars($mfg['stat1_val'] ?? '500+'); ?></div>
                        <div class="small text-light" id="prev_s1_l"><?php echo htmlspecialchars($mfg['stat1_label'] ?? 'Clients'); ?></div>
                      </div>
                    </div>
                    <div class="col-6 mb-2">
                      <div class="mfg-stat-chip">
                        <div class="h5 font-weight-bold mb-0 text-warning" id="prev_s2_v"><?php echo htmlspecialchars($mfg['stat2_val'] ?? '200+'); ?></div>
                        <div class="small text-light" id="prev_s2_l"><?php echo htmlspecialchars($mfg['stat2_label'] ?? 'Products'); ?></div>
                      </div>
                    </div>
                  </div>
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

<script>
$(document).ready(function(){
  $('#inp_badge').on('input', function(){ $('#prev_badge').text($(this).val()); });
  $('#inp_main').on('input', function(){ $('#prev_main').text($(this).val()); });
  $('#inp_sub').on('input', function(){ $('#prev_sub').text($(this).val()); });
  $('#inp_p1').on('input', function(){ $('#prev_p1').text($(this).val()); });
  $('#inp_s1_val').on('input', function(){ $('#prev_s1_v').text($(this).val()); });
  $('#inp_s1_lbl').on('input', function(){ $('#prev_s1_l').text($(this).val()); });
  $('#inp_s2_val').on('input', function(){ $('#prev_s2_v').text($(this).val()); });
  $('#inp_s2_lbl').on('input', function(){ $('#prev_s2_l').text($(this).val()); });
});
</script>
</body>
</html>
