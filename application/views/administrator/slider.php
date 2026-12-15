<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('administrator/common/header-js');?>
  <!-- Google Fonts for Live Banner Preview matching Storefront -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400&family=Dosis:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700&family=Roboto:wght@400;500;700&family=Montserrat:wght@400;600;700&family=Poppins:wght@400;600;700&family=Lora:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    .slider-preview-card {
      background: #ffffff;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
      margin-bottom: 24px;
      overflow: hidden;
      height: 100%;
    }
    .slider-preview-header {
      background: #f8fafc;
      padding: 14px 20px;
      border-bottom: 1px solid #e2e8f0;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .slider-preview-title {
      font-size: 15px;
      font-weight: 700;
      color: #0f4a29;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .slider-preview-stage {
      position: relative;
      min-height: 310px;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      display: flex;
      align-items: center;
      transition: background-image 0.3s ease;
    }
    .slider-preview-overlay {
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: linear-gradient(90deg, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.78) 45%, rgba(255,255,255,0.15) 100%);
      pointer-events: none;
    }
    .slider-preview-content {
      position: relative;
      z-index: 2;
      padding: 24px 30px;
      max-width: 540px;
    }
    .preview-title-text {
      font-family: 'Playfair Display', 'Georgia', serif !important;
      font-size: 32px;
      line-height: 1.25 !important;
      color: #0f4a29 !important;
      font-weight: 700 !important;
      margin-bottom: 10px !important;
      letter-spacing: -0.5px;
      word-break: break-word;
      transition: all 0.2s ease;
    }
    .preview-subtitle-text {
      font-family: 'Inter', sans-serif !important;
      font-size: 17px;
      color: #0f4a29 !important;
      font-weight: 700 !important;
      margin-bottom: 6px !important;
      letter-spacing: 0 !important;
      word-break: break-word;
      transition: all 0.2s ease;
    }
    .preview-desc-text {
      font-family: 'Inter', sans-serif !important;
      font-size: 13.5px;
      color: #334155 !important;
      line-height: 1.5 !important;
      margin-bottom: 16px !important;
      font-weight: 400 !important;
      max-width: 460px;
      word-break: break-word;
      transition: all 0.2s ease;
    }
    .preview-btn-item {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 9px 22px;
      background-color: #0f4a29;
      color: #ffffff !important;
      font-family: 'Inter', sans-serif !important;
      font-size: 12px;
      font-weight: 700;
      border-radius: 6px;
      text-decoration: none !important;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      box-shadow: 0 4px 10px rgba(15, 74, 41, 0.25);
    }
    .preview-badge-group {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-top: 18px;
      padding-top: 12px;
      border-top: 1px dashed rgba(15, 74, 41, 0.2);
    }
    .preview-badge-item {
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .preview-badge-icon {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      border: 1.5px solid #0f4a29;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #0f4a29;
      font-size: 11px;
      flex-shrink: 0;
    }
    .preview-badge-label {
      font-family: 'Inter', sans-serif !important;
      font-size: 10.5px;
      font-weight: 600;
      color: #1e293b;
      line-height: 1.2;
    }
    .font-specs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 10px;
      background: #f8fafc;
      padding: 14px;
      border-top: 1px solid #e2e8f0;
    }
    .font-spec-card {
      background: #ffffff;
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
    }
    .font-spec-label {
      font-size: 10px;
      font-weight: 700;
      color: #64748b;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 2px;
    }
    .font-spec-value {
      font-size: 12.5px;
      font-weight: 700;
      color: #0f4a29;
    }
  </style>
</head>
<body>
<div class="loading style-2" style="display: none;">
  <div class="loading-wheel"></div>
</div>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <?php $this->load->view('administrator/common/header');?>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
      <?php $this->load->view('administrator/common/right_sidebar');?>
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <?php $this->load->view('administrator/common/sidebar');?>
      <!-- partial -->
     
       
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12">
              <div id="errormsg"></div>
              <?php $this->load->view('administrator/common/errors');?>            	
            </div>
          </div>

          <?php 
            $s_sets = !empty($slider_settings) ? $slider_settings : SliderSettings();
            $t_font = !empty($s_sets['title_font_family']) ? $s_sets['title_font_family'] : 'Playfair Display';
            $t_size = !empty($s_sets['title_font_size']) ? $s_sets['title_font_size'] : '44px';
            $t_color = !empty($s_sets['title_font_color']) ? $s_sets['title_font_color'] : '#0f4a29';
            $sub_font = !empty($s_sets['subtitle_font_family']) ? $s_sets['subtitle_font_family'] : 'Inter';
            $sub_size = !empty($s_sets['subtitle_font_size']) ? $s_sets['subtitle_font_size'] : '22px';
            $sub_color = !empty($s_sets['subtitle_font_color']) ? $s_sets['subtitle_font_color'] : '#0f4a29';
            $d_size = !empty($s_sets['desc_font_size']) ? $s_sets['desc_font_size'] : '15px';
            $d_color = !empty($s_sets['desc_font_color']) ? $s_sets['desc_font_color'] : '#334155';
            $eyebrow_color = !empty($s_sets['eyebrow_color']) ? $s_sets['eyebrow_color'] : '#0f4a29';
            $trust_color = !empty($s_sets['trust_badge_color']) ? $s_sets['trust_badge_color'] : '#1e293b';
            $btn_bg_color = !empty($s_sets['btn_bg_color']) ? $s_sets['btn_bg_color'] : '#0f4a29';
          ?>

          <!-- Top Row: Live Storefront Banner Preview + Global Slider Typography Settings -->
          <div class="row mb-4">
            
            <!-- Live Storefront Banner Preview (7 Cols) -->
            <div class="col-md-7 grid-margin stretch-card">
              <div class="slider-preview-card w-100">
                <div class="slider-preview-header">
                  <h5 class="slider-preview-title">
                    <i class="fa fa-eye"></i> Live Storefront Banner Preview
                  </h5>
                  <span class="badge badge-success px-3 py-2" style="font-size: 11px;">
                    <i class="fa fa-check-circle"></i> Real-time Sync
                  </span>
                </div>

                <?php 
                  if(isset($id) && $id!="" && !empty($image)) {
                    $img = base_url().'uploads/slider/'.$image;
                  } else {
                    $img = base_url().'uploads/slider/3.jpg';
                  }
                ?>

                <!-- Live Preview Canvas -->
                <div id="live_preview_bg" class="slider-preview-stage" style="background-image: url('<?php echo $img; ?>');">
                  <div class="slider-preview-overlay"></div>
                  <div class="slider-preview-content">
                    <div id="live_preview_subtitle" class="preview-subtitle-text">
                      <?php echo !empty($subtitle) ? $subtitle : 'Pure. Safe. Effective.'; ?>
                    </div>
                    <h2 id="live_preview_heading" class="preview-title-text">
                      <?php echo !empty($name) ? $name : 'Natural Ayurvedic Care for Everyday Wellness'; ?>
                    </h2>
                    <p id="live_preview_desc" class="preview-desc-text">
                      <?php echo !empty($description) ? $description : 'Discover our range of Ayurvedic & Herbal products for a healthier and happier life.'; ?>
                    </p>
                    <div>
                      <span id="live_preview_btn" class="preview-btn-item">
                        <?php echo !empty($linktext) ? $linktext : 'SHOP NOW →'; ?>
                      </span>
                    </div>

                    <div class="preview-badge-group">
                      <div class="preview-badge-item">
                        <div class="preview-badge-icon"><i class="fa fa-leaf"></i></div>
                        <div class="preview-badge-label">Authentic<br>Formulations</div>
                      </div>
                      <div class="preview-badge-item">
                        <div class="preview-badge-icon"><i class="fa fa-building-o"></i></div>
                        <div class="preview-badge-label">Manufacturer<br>Direct</div>
                      </div>
                      <div class="preview-badge-item">
                        <div class="preview-badge-icon"><i class="fa fa-shield"></i></div>
                        <div class="preview-badge-label">Trusted<br>Since 1987</div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Font Family & Typography Specs Inspector -->
                <div class="font-specs-grid">
                  <div class="font-spec-card">
                    <div class="font-spec-label">MAIN HEADING</div>
                    <div id="spec_title_font" class="font-spec-value"><?php echo $t_font.' ('.$t_size.')'; ?></div>
                  </div>
                  <div class="font-spec-card">
                    <div class="font-spec-label">SUBTITLE</div>
                    <div id="spec_sub_font" class="font-spec-value"><?php echo $sub_font.' ('.$sub_size.')'; ?></div>
                  </div>
                  <div class="font-spec-card">
                    <div class="font-spec-label">DESCRIPTION</div>
                    <div id="spec_desc_font" class="font-spec-value"><?php echo 'Inter ('.$d_size.')'; ?></div>
                  </div>
                  <div class="font-spec-card">
                    <div class="font-spec-label">TARGET RESOLUTION</div>
                    <div class="font-spec-value text-success"><i class="fa fa-compress"></i> 1920 x 680 px</div>
                  </div>
                </div>

              </div>
            </div>

            <!-- Global Common Slider Typography Control Panel (5 Cols) -->
            <div class="col-md-5 grid-margin stretch-card">
              <div class="card w-100">
                <div class="card-body">
                  <h4 class="card-title text-success mb-1">
                    <i class="fa fa-font"></i> Common Slider Typography Settings
                  </h4>
                  <p class="text-muted small mb-3">Change font family & sizes here to apply across <strong>ALL sliders</strong> on the website.</p>
                  <hr>

                  <?php echo form_open('administrator/slider/save_typography', array('id' => 'typoForm')); ?>
                    
                    <div class="form-row">
                      <div class="form-group col-md-7 mb-3">
                        <label for="title_font_family" class="font-weight-bold">Heading Font Family</label>
                        <select name="title_font_family" id="title_font_family" class="form-control">
                          <option value="Playfair Display" <?php echo ($t_font == 'Playfair Display') ? 'selected' : ''; ?>>Playfair Display (Serif)</option>
                          <option value="Inter" <?php echo ($t_font == 'Inter') ? 'selected' : ''; ?>>Inter (Sans-Serif)</option>
                          <option value="Roboto" <?php echo ($t_font == 'Roboto') ? 'selected' : ''; ?>>Roboto</option>
                          <option value="Outfit" <?php echo ($t_font == 'Outfit') ? 'selected' : ''; ?>>Outfit</option>
                          <option value="Montserrat" <?php echo ($t_font == 'Montserrat') ? 'selected' : ''; ?>>Montserrat</option>
                          <option value="Poppins" <?php echo ($t_font == 'Poppins') ? 'selected' : ''; ?>>Poppins</option>
                          <option value="Lora" <?php echo ($t_font == 'Lora') ? 'selected' : ''; ?>>Lora (Serif)</option>
                        </select>
                      </div>
                      <div class="form-group col-md-5 mb-3">
                        <label for="title_font_size" class="font-weight-bold">Heading Size</label>
                        <select name="title_font_size" id="title_font_size" class="form-control">
                          <option value="36px" <?php echo ($t_size == '36px') ? 'selected' : ''; ?>>36px</option>
                          <option value="40px" <?php echo ($t_size == '40px') ? 'selected' : ''; ?>>40px</option>
                          <option value="44px" <?php echo ($t_size == '44px') ? 'selected' : ''; ?>>44px (Default)</option>
                          <option value="48px" <?php echo ($t_size == '48px') ? 'selected' : ''; ?>>48px</option>
                          <option value="52px" <?php echo ($t_size == '52px') ? 'selected' : ''; ?>>52px</option>
                          <option value="56px" <?php echo ($t_size == '56px') ? 'selected' : ''; ?>>56px</option>
                        </select>
                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-7 mb-3">
                        <label for="subtitle_font_family" class="font-weight-bold">Subtitle Font Family</label>
                        <select name="subtitle_font_family" id="subtitle_font_family" class="form-control">
                          <option value="Inter" <?php echo ($sub_font == 'Inter') ? 'selected' : ''; ?>>Inter (Sans-Serif)</option>
                          <option value="Roboto" <?php echo ($sub_font == 'Roboto') ? 'selected' : ''; ?>>Roboto</option>
                          <option value="Outfit" <?php echo ($sub_font == 'Outfit') ? 'selected' : ''; ?>>Outfit</option>
                          <option value="Montserrat" <?php echo ($sub_font == 'Montserrat') ? 'selected' : ''; ?>>Montserrat</option>
                          <option value="Poppins" <?php echo ($sub_font == 'Poppins') ? 'selected' : ''; ?>>Poppins</option>
                          <option value="Playfair Display" <?php echo ($sub_font == 'Playfair Display') ? 'selected' : ''; ?>>Playfair Display</option>
                        </select>
                      </div>
                      <div class="form-group col-md-5 mb-3">
                        <label for="subtitle_font_size" class="font-weight-bold">Subtitle Size</label>
                        <select name="subtitle_font_size" id="subtitle_font_size" class="form-control">
                          <option value="18px" <?php echo ($sub_size == '18px') ? 'selected' : ''; ?>>18px</option>
                          <option value="20px" <?php echo ($sub_size == '20px') ? 'selected' : ''; ?>>20px</option>
                          <option value="22px" <?php echo ($sub_size == '22px') ? 'selected' : ''; ?>>22px (Default)</option>
                          <option value="24px" <?php echo ($sub_size == '24px') ? 'selected' : ''; ?>>24px</option>
                          <option value="26px" <?php echo ($sub_size == '26px') ? 'selected' : ''; ?>>26px</option>
                        </select>
                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-8 mb-4">
                        <label for="desc_font_size" class="font-weight-bold">Short Description Font Size</label>
                        <select name="desc_font_size" id="desc_font_size" class="form-control">
                          <option value="13px" <?php echo ($d_size == '13px') ? 'selected' : ''; ?>>13px</option>
                          <option value="14px" <?php echo ($d_size == '14px') ? 'selected' : ''; ?>>14px</option>
                          <option value="15px" <?php echo ($d_size == '15px') ? 'selected' : ''; ?>>15px (Default)</option>
                          <option value="16px" <?php echo ($d_size == '16px') ? 'selected' : ''; ?>>16px</option>
                          <option value="17px" <?php echo ($d_size == '17px') ? 'selected' : ''; ?>>17px</option>
                        </select>
                      </div>
                      <div class="form-group col-md-4 mb-4">
                        <label for="desc_font_color" class="font-weight-bold">Desc Color</label>
                        <input type="color" name="desc_font_color" id="desc_font_color" class="form-control" style="height:38px;padding:3px;" value="<?php echo htmlspecialchars($d_color); ?>">
                      </div>
                    </div>

                    <div class="form-row mb-3">
                      <div class="form-group col-md-6">
                        <label for="title_font_color" class="font-weight-bold">Heading Color</label>
                        <input type="color" name="title_font_color" id="title_font_color" class="form-control" style="height:38px;padding:3px;" value="<?php echo htmlspecialchars($t_color); ?>">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="subtitle_font_color" class="font-weight-bold">Subtitle Color</label>
                        <input type="color" name="subtitle_font_color" id="subtitle_font_color" class="form-control" style="height:38px;padding:3px;" value="<?php echo htmlspecialchars($sub_color); ?>">
                      </div>
                    </div>

                    <div class="form-row mb-3">
                      <div class="form-group col-md-4">
                        <label for="eyebrow_color" class="font-weight-bold">Top Tag Color</label>
                        <input type="color" name="eyebrow_color" id="eyebrow_color" class="form-control" style="height:38px;padding:3px;" value="<?php echo htmlspecialchars($eyebrow_color); ?>">
                      </div>
                      <div class="form-group col-md-4">
                        <label for="btn_bg_color" class="font-weight-bold">Button Color</label>
                        <input type="color" name="btn_bg_color" id="btn_bg_color" class="form-control" style="height:38px;padding:3px;" value="<?php echo htmlspecialchars($btn_bg_color); ?>">
                      </div>
                      <div class="form-group col-md-4">
                        <label for="trust_badge_color" class="font-weight-bold">Bottom Badges Color</label>
                        <input type="color" name="trust_badge_color" id="trust_badge_color" class="form-control" style="height:38px;padding:3px;" value="<?php echo htmlspecialchars($trust_color); ?>">
                      </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-block py-2 font-weight-bold">
                      <i class="fa fa-save"></i> Save Common Typography (Applies to All Sliders)
                    </button>
                  <?php echo form_close(); ?>

                </div>
              </div>
            </div>

          </div>

          <!-- Bottom Row: Add/Edit Slider Form & View Slider Table -->
          <div class="row">
            
            <div class="col-md-4">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title"><?php echo isset($id) && $id!="" ? 'Update Slider' : 'Add Slider'; ?></h4>
				          <hr>
                  <?php if(isset($id) && $id!=""){
        				  	$action=base_url().'administrator/slider/edit';
        				  }else{
        				  	$action=base_url().'administrator/slider/add';
        				  }?>
                 <?php  echo form_open_multipart($action, array('id' => 'myForm','autocomplete' => 'off'));?>
                  <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
                    
                    <div class="form-group">
                      <label for="exampleInputName1">Slider Image <span class="text-danger">*</span></label>
                      <div class="row">
                          <div class="col-md-12">
                            <input type="file" accept="image/x-png,image/gif,image/jpeg,image/webp" name="image" class="file-upload-default" >
                            
                            <div class="input-group col-xs-12">
                              <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                              <span class="input-group-append">
                                <button class="file-upload-browse btn btn-info" type="button"><i class="fa fa-cloud-upload"></i> Upload Photo</button>
                              </span>
                            </div>
                            <?php echo '<div class="text-danger">'.form_error('image').'</div>' ?>
                          </div>
                          
                         <div class="col-md-12 text-center mt-3">
                           <div class="upload-preview-box">
                             <a id="previewbanner_link" href="<?php echo $img; ?>" target="_blank" title="Click to view full image">
                               <img id="previewbanner1" src="<?php echo $img; ?>" alt="Slider Image Preview">
                             </a>                            
                           </div>
                           <div class="upload-specs-info">
                             <span><i class="fa fa-arrows-alt"></i> Dimensions: <strong>1920 x 680 px (Auto-Resized)</strong></span>
                             <span><i class="fa fa-file-image-o"></i> Type: <strong>JPG / PNG / WEBP</strong></span>
                           </div>
                         </div> 
                      </div>
                      </div>
                    
                    <div class="form-group mb-3">
                      <label for="name">Main Title / Heading <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="name" name="name" value="<?php echo isset($name) ? $name : ''; ?>" placeholder="e.g. Natural Ayurvedic Care for Everyday Wellness">
                      <?php echo '<div class="text-danger">'.form_error('name').'</div>' ?>
                    </div>

                    <div class="form-group mb-3">
                      <label for="subtitle">Sub Heading / Tagline</label>
                      <input type="text" class="form-control" id="subtitle" name="subtitle" value="<?php echo isset($subtitle) ? $subtitle : ''; ?>" placeholder="e.g. Pure. Safe. Effective.">
                    </div>

                    <div class="form-group mb-3">
                      <label for="description">Short Description</label>
                      <textarea class="form-control" id="description" name="description" rows="6" style="height: 130px !important; min-height: 130px !important;" placeholder="e.g. Discover our range of Ayurvedic & Herbal products for a healthier and happier life."><?php echo isset($description) ? $description : ''; ?></textarea>
                    </div>

                    <div class="form-group mb-3">
                      <label for="linktext">Button Text</label>
                      <input type="text" class="form-control" id="linktext" name="linktext" value="<?php echo isset($linktext) ? $linktext : 'SHOP NOW →'; ?>" placeholder="e.g. SHOP NOW →">
                    </div>

                    <div class="form-group mb-4">
                      <label for="linkurl">Button Link URL</label>
                      <input type="text" class="form-control" id="linkurl" name="linkurl" value="<?php echo isset($linkurl) ? $linkurl : 'our-products'; ?>" placeholder="e.g. our-products">
                    </div>
                    
					          <hr>
                    <a href="<?php echo base_url('administrator/slider');?>" class="btn btn-outline-danger">Cancel</a>
                    <button type="submit" class="btn btn-success mr-2 pull-right"><?php echo $button_value;?></button>
                  <?php echo form_close(); ?> 
                </div>
              </div>
            </div>

            <div class="col-md-8 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">View Slider</h4>
                  <hr>
                  <div class="table-responsive">
                  <table id="order-listing" class="table">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Image</th>
                        <th>Title</th>                        
                        <th>Status</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $i=1;
                      if(!empty($viewdata)){
                      foreach($viewdata as $key=>$val)
                      {
					   $img_url=base_url().'uploads/slider/'.$val['image'];
                      ?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td style="line-height:28px;">
                            <a href="<?php echo $img_url; ?>" target="_blank">
                              <img src="<?php echo $img_url; ?>" style="border-radius:4px;width:110px;height:auto;object-fit:cover;">
                            </a>   
                          </td>
                          <td style="line-height:28px;">
                            <strong style="color: #0f4a29;"><?php echo !empty($val['title']) ? $val['title'] : 'N/A'; ?></strong>
                            <?php if(!empty($val['subtitle'])){ ?>
                              <br><small class="text-muted"><?php echo $val['subtitle']; ?></small>
                            <?php } ?>
                          </td>
                          <td><?php if($val['status'] == 1){ ?>
                            <button type="button" class="btn btn-sm btn-toggle changestatus active" data-table="slider" data-field="status" data-id-name="id" data-id="<?php echo $val['id'];?>" data-toggle="button" aria-pressed="1" autocomplete="off">
                            <div class="handle"></div>
                            </button>
                            <?php } else { ?>
                            <button type="button" class="btn btn-sm btn-toggle changestatus" data-table="slider" data-field="status" data-id-name="id" data-id="<?php echo $val['id'];?>" data-toggle="button" aria-pressed="0" autocomplete="off">
                            <div class="handle"></div>
                            </button>
                            <?php } ?>
                          </td>
                          <td>
                            <div class="action-btn-group">
                              <a href="<?php echo base_url(); ?>administrator/slider/editview/<?php echo $val['id']; ?>" class="btn btn-sm btn-outline-primary btn-action-icon" title="Edit Slider" data-toggle="tooltip"><i class="fa fa-pencil"></i></a>
                              <a href="javascript:void(0);" onClick="check_confirm_delete('<?php echo $val['id']; ?>');" class="btn btn-sm btn-outline-danger btn-action-icon" title="Delete Slider" data-toggle="tooltip"><i class="fa fa-trash"></i></a>
                            </div>
                          </td>
                        </tr>
                      <?php
                      $i++;
                      } } ?>
                    </tbody>
                  </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <?php $this->load->view('administrator/common/footer');?>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
<?php $this->load->view('administrator/common/footer-js');?> 
<script src="<?php echo  base_url(); ?>assest/administrator/js/file-upload.js"></script>
<script type="text/javascript">
  function check_confirm_delete(row_id)
  {
    swal({
          title: "Delete",
          text: 'Are You Sure To Delete this Slider ?',
          icon: "error",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
              window.location.href = "<?php echo base_url() ?>"+"administrator/slider/delete/"+row_id;
          }
        });
  }

  $(document).ready(function(){
    $(".loading").attr('style',"display: none;");
    
    $("#myForm, #typoForm").on('submit',function(){
      $(".loading").attr('style',"display: block;");
    });

    // Real-Time Live Sync for Storefront Banner Preview
    function updateLiveBannerPreview() {
      var heading = $('#name').val().trim() || 'Natural Ayurvedic Care for Everyday Wellness';
      var subtitle = $('#subtitle').val().trim() || 'Pure. Safe. Effective.';
      var desc = $('#description').val().trim() || 'Discover our range of Ayurvedic & Herbal products for a healthier and happier life.';
      var btnText = $('#linktext').val().trim() || 'SHOP NOW →';

      var titleFont = $('#title_font_family').val() || 'Playfair Display';
      var titleSize = $('#title_font_size').val() || '44px';
      var subFont = $('#subtitle_font_family').val() || 'Inter';
      var subSize = $('#subtitle_font_size').val() || '22px';
      var descSize = $('#desc_font_size').val() || '15px';

      // Update Preview Text
      $('#live_preview_heading').text(heading);
      $('#live_preview_subtitle').text(subtitle);
      $('#live_preview_desc').text(desc);
      $('#live_preview_btn').text(btnText);

      // Dynamically apply Font Family & Font Size to Preview elements
      var scaledHeadingSize = Math.max(22, Math.round(parseInt(titleSize) * 0.72));
      var scaledSubSize = Math.max(14, Math.round(parseInt(subSize) * 0.75));
      var scaledDescSize = Math.max(12, Math.round(parseInt(descSize) * 0.9));

      $('#live_preview_heading').css({
        'font-family': "'" + titleFont + "', serif",
        'font-size': scaledHeadingSize + 'px'
      });
      $('#live_preview_subtitle').css({
        'font-family': "'" + subFont + "', sans-serif",
        'font-size': scaledSubSize + 'px'
      });
      $('#live_preview_desc').css({
        'font-size': scaledDescSize + 'px'
      });

      // Update Specs Inspector Badges
      $('#spec_title_font').text(titleFont + ' (' + titleSize + ')');
      $('#spec_sub_font').text(subFont + ' (' + subSize + ')');
      $('#spec_desc_font').text('Inter (' + descSize + ')');
    }

    // Attach listeners to input & select fields
    $('#name, #subtitle, #description, #linktext, #title_font_family, #title_font_size, #subtitle_font_family, #subtitle_font_size, #desc_font_size').on('input keyup change', function(){
      updateLiveBannerPreview();
    });

    // Initial update on page load
    updateLiveBannerPreview();

    // Live preview for image uploads
    $('input[name="image"]').on('change', function(e) {
      if (this.files && this.files[0]) {
        var reader = new FileReader();
        reader.onload = function(evt) {
          $('#previewbanner1').attr('src', evt.target.result);
          $('#previewbanner_link').attr('href', evt.target.result);
          $('#live_preview_bg').css('background-image', 'url(' + evt.target.result + ')');
        };
        reader.readAsDataURL(this.files[0]);
      }
    });
  });

  setTimeout(function(){
    $('#myDiv').fadeOut(500);
  }, 5000);
</script>
</body>
</html>