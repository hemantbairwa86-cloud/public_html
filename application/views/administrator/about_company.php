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
          <?php $this->load->view('administrator/common/errors');?>

          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                  <h4 class="card-title text-success mb-1"><i class="fa fa-building-o mr-2"></i>About Company Page Settings</h4>
                  <p class="card-description mb-0">Manage all content, image, highlights, Vision &amp; Mission displayed on <code>/about/company</code>. (Counter numbers can be edited under <strong>Website / Slider → Counter</strong>.)</p>
                </div>
                <a href="<?php echo base_url('about/company'); ?>" target="_blank" class="btn btn-outline-success btn-sm mt-2 mt-md-0">
                  <i class="fa fa-external-link mr-1"></i> Preview Page
                </a>
              </div>
              <hr>

              <?php echo form_open_multipart(base_url('administrator/about_company'), array('id' => 'aboutForm')); ?>

              <!-- 1. Hero Banner -->
              <h5 class="text-success font-weight-bold mb-3"><i class="fa fa-flag mr-1"></i> 1. Hero Banner</h5>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label class="font-weight-bold">Hero Eyebrow Badge</label>
                  <input type="text" class="form-control" name="hero_badge" value="<?php echo htmlspecialchars($about['hero_badge'] ?? ''); ?>">
                </div>
                <div class="col-md-6 form-group">
                  <label class="font-weight-bold">Hero Main Title <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="hero_title" value="<?php echo htmlspecialchars($about['hero_title'] ?? ''); ?>" required>
                </div>
              </div>

              <hr class="my-4">

              <!-- 2. Company Story & Image -->
              <h5 class="text-success font-weight-bold mb-3"><i class="fa fa-image mr-1"></i> 2. Company Story &amp; Image</h5>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label class="font-weight-bold">Story Image</label>
                  <input type="file" class="form-control" name="story_image" accept="image/jpeg,image/png,image/webp">
                  <small class="text-muted">Leave blank to keep current image. Recommended: 800×600px.</small>
                </div>
                <div class="col-md-3 form-group">
                  <label class="font-weight-bold">Current Image</label><br>
                  <?php
                    $cur_img = !empty($about['story_image']) && file_exists(FCPATH . 'uploads/banners/' . $about['story_image'])
                      ? base_url('uploads/banners/' . $about['story_image'])
                      : base_url('assest/frontend/images/banners/third-party.jpg');
                  ?>
                  <img src="<?php echo $cur_img; ?>" alt="Story Image" style="max-height:80px;border-radius:8px;border:1px solid #e2e8f0;">
                </div>
                <div class="col-md-3 form-group">
                  <label class="font-weight-bold">Image Floating Badge</label>
                  <input type="text" class="form-control" name="image_badge_text" value="<?php echo htmlspecialchars($about['image_badge_text'] ?? ''); ?>">
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 form-group">
                  <label class="font-weight-bold">Story Eyebrow Pill</label>
                  <input type="text" class="form-control" name="story_badge" value="<?php echo htmlspecialchars($about['story_badge'] ?? ''); ?>">
                </div>
                <div class="col-md-8 form-group">
                  <label class="font-weight-bold">Story Heading <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="story_heading" value="<?php echo htmlspecialchars($about['story_heading'] ?? ''); ?>" required>
                </div>
              </div>

              <div class="form-group">
                <label class="font-weight-bold">Paragraph 1 <span class="text-danger">*</span></label>
                <textarea class="form-control" name="story_p1" rows="3" required><?php echo htmlspecialchars($about['story_p1'] ?? ''); ?></textarea>
              </div>
              <div class="form-group">
                <label class="font-weight-bold">Paragraph 2</label>
                <textarea class="form-control" name="story_p2" rows="3"><?php echo htmlspecialchars($about['story_p2'] ?? ''); ?></textarea>
              </div>
              <div class="form-group">
                <label class="font-weight-bold">Paragraph 3</label>
                <textarea class="form-control" name="story_p3" rows="3"><?php echo htmlspecialchars($about['story_p3'] ?? ''); ?></textarea>
              </div>

              <div class="row">
                <div class="col-md-4 form-group">
                  <label class="font-weight-bold">Highlight Chip 1</label>
                  <input type="text" class="form-control" name="highlight_1" value="<?php echo htmlspecialchars($about['highlight_1'] ?? ''); ?>">
                </div>
                <div class="col-md-4 form-group">
                  <label class="font-weight-bold">Highlight Chip 2</label>
                  <input type="text" class="form-control" name="highlight_2" value="<?php echo htmlspecialchars($about['highlight_2'] ?? ''); ?>">
                </div>
                <div class="col-md-4 form-group">
                  <label class="font-weight-bold">Highlight Chip 3</label>
                  <input type="text" class="form-control" name="highlight_3" value="<?php echo htmlspecialchars($about['highlight_3'] ?? ''); ?>">
                </div>
              </div>

              <hr class="my-4">

              <!-- 3. Vision & Mission -->
              <h5 class="text-success font-weight-bold mb-3"><i class="fa fa-eye mr-1"></i> 3. Vision &amp; Mission</h5>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="font-weight-bold">Vision Title</label>
                    <input type="text" class="form-control" name="vision_title" value="<?php echo htmlspecialchars($about['vision_title'] ?? ''); ?>">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold">Vision Paragraph 1</label>
                    <textarea class="form-control" name="vision_p1" rows="3"><?php echo htmlspecialchars($about['vision_p1'] ?? ''); ?></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold">Vision Paragraph 2</label>
                    <textarea class="form-control" name="vision_p2" rows="3"><?php echo htmlspecialchars($about['vision_p2'] ?? ''); ?></textarea>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label class="font-weight-bold">Mission Title</label>
                    <input type="text" class="form-control" name="mission_title" value="<?php echo htmlspecialchars($about['mission_title'] ?? ''); ?>">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold">Mission Paragraph</label>
                    <textarea class="form-control" name="mission_p1" rows="3"><?php echo htmlspecialchars($about['mission_p1'] ?? ''); ?></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold">Pillar Intro Text</label>
                    <input type="text" class="form-control" name="mission_pillar_intro" value="<?php echo htmlspecialchars($about['mission_pillar_intro'] ?? ''); ?>">
                  </div>
                  <div class="row">
                    <div class="col-6 form-group">
                      <label class="font-weight-bold">Pillar 1</label>
                      <input type="text" class="form-control" name="mission_pillar_1" value="<?php echo htmlspecialchars($about['mission_pillar_1'] ?? ''); ?>">
                    </div>
                    <div class="col-6 form-group">
                      <label class="font-weight-bold">Pillar 2</label>
                      <input type="text" class="form-control" name="mission_pillar_2" value="<?php echo htmlspecialchars($about['mission_pillar_2'] ?? ''); ?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold">Mission Footer Note</label>
                    <input type="text" class="form-control" name="mission_footer" value="<?php echo htmlspecialchars($about['mission_footer'] ?? ''); ?>">
                  </div>
                </div>
              </div>

              <hr>
              <button type="submit" class="btn btn-success btn-lg px-4">
                <i class="fa fa-save mr-1"></i> Save About Company Settings
              </button>
              <?php echo form_close(); ?>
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

