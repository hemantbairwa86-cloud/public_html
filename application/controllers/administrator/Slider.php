<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Slider extends MY_Controller  {
	function __construct()
	{
		parent::__construct();
		$this->load->model('administrator/Crud_Model');
		$this->is_admin_logged_in();
	}
	public function index()
	{ 		
		$data = array();
		$data['page_title']='slider';
		$data['viewdata']=$this->Crud_Model->getDatafromtable('slider');
		$data['slider_settings'] = SliderSettings();
		$data['button_value'] = 'Add Slider';
		$data['name']='';
		$data['subtitle']='Pure. Safe. Effective.';
		$data['description']='Discover our range of Ayurvedic & Herbal products for a healthier and happier life.';
		$data['linktext']='SHOP NOW →';
		$data['linkurl']='our-products';
		$data['id']='';
		$this->load->view('administrator/slider',$data);
	}
	public function save_typography()
	{
		if(count($this->input->post()) > 0)
		{
			$data = array(
				'title_font_family'    => trim($this->input->post('title_font_family')),
				'title_font_size'      => trim($this->input->post('title_font_size')),
				'title_font_color'     => trim($this->input->post('title_font_color')),
				'subtitle_font_family' => trim($this->input->post('subtitle_font_family')),
				'subtitle_font_size'   => trim($this->input->post('subtitle_font_size')),
				'subtitle_font_color'  => trim($this->input->post('subtitle_font_color')),
				'desc_font_size'       => trim($this->input->post('desc_font_size')),
				'desc_font_color'      => trim($this->input->post('desc_font_color')),
				'eyebrow_color'        => trim($this->input->post('eyebrow_color')),
				'trust_badge_color'    => trim($this->input->post('trust_badge_color')),
				'btn_bg_color'         => trim($this->input->post('btn_bg_color')),
				'updated_at'           => date('Y-m-d H:i:s')
			);

			foreach (array('title_font_color', 'subtitle_font_color', 'desc_font_color', 'eyebrow_color', 'trust_badge_color', 'btn_bg_color') as $col) {
				if (!$this->db->field_exists($col, 'slider_settings')) {
					$this->db->query("ALTER TABLE `slider_settings` ADD COLUMN `{$col}` VARCHAR(20) NULL");
				}
			}

			$existing = SliderSettings();
			if(!empty($existing) && isset($existing['id'])){
				$this->Crud_Model->Updatedata($existing['id'], 'id', 'slider_settings', $data);
			}else{
				$this->Crud_Model->InsertData('slider_settings', $data);
			}

			$this->session->set_flashdata('success', 'Global Slider Typography Settings Updated Successfully! All sliders now use the updated font settings.');
			redirect('administrator/slider');
			exit;
		}
	}
	public function add()
	{	
		$this->load->helper('file');
		if(count($this->input->post()) > 0 )
		{
			$this->form_validation->set_rules('name', 'Slider Title', 'required|trim');
			$this->form_validation->set_rules('image', '', 'callback_file_check');
			if ($this->form_validation->run() == FALSE) {
				$data["id"] = "";
				$data["name"] = trim($this->input->post('name'));
				$data["subtitle"] = trim($this->input->post('subtitle'));
				$data["description"] = trim($this->input->post('description'));
				$data["linktext"] = trim($this->input->post('linktext'));
				$data["linkurl"] = trim($this->input->post('linkurl'));
				$data["button_value"]="Add";
				$data['viewdata']=$this->Crud_Model->getDatafromtable('slider');
				$this->load->view('administrator/slider',$data);
			}else{		
				$data["title"] = trim($this->input->post('name'));
				$data["subtitle"] = trim($this->input->post('subtitle'));
				$data["description"] = trim($this->input->post('description'));
				$data["linktext"] = trim($this->input->post('linktext'));
				$data["linkurl"] = trim($this->input->post('linkurl'));
				$cnt = $this->Crud_Model->getDatafromtablewhere('slider',array('status'=>1),'DESC');
				$data["displayorder"] =count($cnt)+1;
				$data["isdelete"] =0;
				$data["createdip"] =0;
				$data["status"] =1;
				$data["created_datetime"] =date("Y-m-d H:i:s");

				$config['upload_path']   = 'uploads/slider/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
				$config['encrypt_name']  = TRUE;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				if($this->upload->do_upload('image')){
					$uploadData = $this->upload->data();
					$uploadedFile = $uploadData['file_name'];
					$full_image_path = FCPATH . 'uploads/slider/' . $uploadedFile;
					$this->_resize_and_crop_slider_image($full_image_path, 1920, 680);
					$data['image'] = $uploadedFile;
				}			
				$this->Crud_Model->InsertData('slider',$data);
				$this->session->set_flashdata('success', 'Slider Inserted Successfully.');
				redirect('administrator/slider');
				exit;
			}
		
		}
		else
		{ 
			$data["id"] = "";
			$data['name']='';
			$data['linkurl']='';
			$data["button_value"]="Add";
			$data['page_title']='Slider';
			$data['viewdata']=$this->Crud_Model->getDatafromtable('slider');
			$this->load->view('administrator/slider',$data);
		}	
	}

	public function file_check($str){
		$allowed_mime_type_arr = array('image/gif','image/jpeg','image/pjpeg','image/png','image/x-png','image/webp');
		if(isset($_FILES['image']['name']) && $_FILES['image']['name']!=""){
			$mime = get_mime_by_extension($_FILES['image']['name']);
			if(in_array($mime, $allowed_mime_type_arr) || preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $_FILES['image']['name']))
			{
				return true;
			}else{
				$this->form_validation->set_message('file_check', '<b>Error : </b>Please select only jpg/png/gif/webp file.');
				return false;
			}
		}else{
			$this->form_validation->set_message('file_check', '<b>Error : </b>Please choose an image file to upload.');
			return false;
		}
	}

	public function editview($id){
		$editdata=$this->Crud_Model->getById($id,'id','slider');
		$data["id"] = $id;
		$data["button_value"]="Update";
		$data['name']=!empty($editdata['title']) ? $editdata['title'] : '';
		$data['subtitle']=!empty($editdata['subtitle']) ? $editdata['subtitle'] : '';
		$data['description']=!empty($editdata['description']) ? $editdata['description'] : '';
		$data['linktext']=!empty($editdata['linktext']) ? $editdata['linktext'] : 'SHOP NOW →';
		$data['linkurl']=!empty($editdata['linkurl']) ? $editdata['linkurl'] : 'our-products';
		$data['image']=$editdata['image'];
		$data['page_title']='Slider';
		$data['viewdata']=$this->Crud_Model->getDatafromtable('slider');
		$this->load->view('administrator/slider',$data);
	}

	public function edit()
	{
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('image', 'Image', 'callback_file_check_edit');
		if ($this->form_validation->run() == FALSE) {
			$data["id"] = $this->input->post('id');
			$data["name"] = trim($this->input->post('name'));
			$data["subtitle"] = trim($this->input->post('subtitle'));
			$data["description"] = trim($this->input->post('description'));
			$data["linktext"] = trim($this->input->post('linktext'));
			$data["linkurl"] = trim($this->input->post('linkurl'));
			$id=$this->input->post('id');
			$editdata=$this->Crud_Model->getById($id,'id','slider');
			$data["image"] = $editdata['image'];
			$data["button_value"]="Update";
			$data['viewdata']=$this->Crud_Model->getDatafromtable('slider');
			$this->load->view('administrator/slider',$data);
			
		}else{		
			$id=$this->input->post('id');
			$data["title"] = trim($this->input->post('name'));
			$data["subtitle"] = trim($this->input->post('subtitle'));
			$data["description"] = trim($this->input->post('description'));
			$data["linktext"] = trim($this->input->post('linktext'));
			$data["linkurl"] = trim($this->input->post('linkurl'));

			if(isset($_FILES['image']['name']) && $_FILES['image']['name']!="")
			{
				$config['upload_path']   = 'uploads/slider/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
				$config['encrypt_name']  = TRUE;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				if($this->upload->do_upload('image')){
					$uploadData = $this->upload->data();
					$uploadedFile = $uploadData['file_name'];
					$full_image_path = FCPATH . 'uploads/slider/' . $uploadedFile;
					$this->_resize_and_crop_slider_image($full_image_path, 1920, 680);
					$data['image'] = $uploadedFile;

					$editdata=$this->Crud_Model->getById($id,'id','slider');
					if(!empty($editdata['image']) && file_exists(FCPATH . 'uploads/slider/' . $editdata['image'])){
						@unlink(FCPATH . 'uploads/slider/' . $editdata['image']);
					}
					if(!empty($editdata['image']) && file_exists(FCPATH . 'uploads/slider/thumbnails/' . $editdata['image'])){
						@unlink(FCPATH . 'uploads/slider/thumbnails/' . $editdata['image']);
					}
				}
			}		

			$fieldName='id';
			$table='slider';
			$this->Crud_Model->Updatedata($id,$fieldName,$table,$data);
			$this->session->set_flashdata('success', 'Slider Update Successfully.');
			redirect('administrator/slider');
			exit;
		}
	}

	public function file_check_edit($str){
		$allowed_mime_type_arr = array('image/gif','image/jpeg','image/pjpeg','image/png','image/x-png','image/webp');
		if(isset($_FILES['image']['name']) && $_FILES['image']['name']!=""){
			$mime = get_mime_by_extension($_FILES['image']['name']);
			if(in_array($mime, $allowed_mime_type_arr) || preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $_FILES['image']['name']))
			{
				return true;
			}else{
				$this->form_validation->set_message('file_check_edit', '<b>Error : </b>Please select only jpg/png/gif/webp file.');
				return false;
			}
		}else{
			return true;
		}
	}

	private function _resize_and_crop_slider_image($file_path, $target_width = 1920, $target_height = 680)
	{
		if (!file_exists($file_path)) return false;

		$info = @getimagesize($file_path);
		if (!$info || !isset($info[0]) || !isset($info[1])) return false;

		$orig_width = $info[0];
		$orig_height = $info[1];
		$mime = isset($info['mime']) ? $info['mime'] : '';

		$src_img = false;
		if ($mime == 'image/jpeg' || $mime == 'image/jpg' || $mime == 'image/pjpeg') {
			if (function_exists('imagecreatefromjpeg')) $src_img = @imagecreatefromjpeg($file_path);
		} elseif ($mime == 'image/png' || $mime == 'image/x-png') {
			if (function_exists('imagecreatefrompng')) $src_img = @imagecreatefrompng($file_path);
		} elseif ($mime == 'image/gif') {
			if (function_exists('imagecreatefromgif')) $src_img = @imagecreatefromgif($file_path);
		} elseif ($mime == 'image/webp') {
			if (function_exists('imagecreatefromwebp')) $src_img = @imagecreatefromwebp($file_path);
		}

		if (!$src_img) return false;

		$src_aspect = $orig_width / $orig_height;
		$target_aspect = $target_width / $target_height;

		if ($src_aspect > $target_aspect) {
			$crop_height = $orig_height;
			$crop_width = (int)round($orig_height * $target_aspect);
			$src_x = (int)round(($orig_width - $crop_width) / 2);
			$src_y = 0;
		} else {
			$crop_width = $orig_width;
			$crop_height = (int)round($orig_width / $target_aspect);
			$src_x = 0;
			$src_y = (int)round(($orig_height - $crop_height) / 2);
		}

		$dst_img = imagecreatetruecolor($target_width, $target_height);

		if ($mime == 'image/png' || $mime == 'image/webp' || $mime == 'image/gif') {
			imagealphablending($dst_img, false);
			imagesavealpha($dst_img, true);
			$transparent = imagecolorallocatealpha($dst_img, 255, 255, 255, 127);
			imagefilledrectangle($dst_img, 0, 0, $target_width, $target_height, $transparent);
		} else {
			$white = imagecolorallocate($dst_img, 255, 255, 255);
			imagefilledrectangle($dst_img, 0, 0, $target_width, $target_height, $white);
		}

		imagecopyresampled($dst_img, $src_img, 0, 0, $src_x, $src_y, $target_width, $target_height, $crop_width, $crop_height);

		switch ($mime) {
			case 'image/png':
			case 'image/x-png':
				if (function_exists('imagepng')) @imagepng($dst_img, $file_path, 9);
				break;
			case 'image/gif':
				if (function_exists('imagegif')) @imagegif($dst_img, $file_path);
				break;
			case 'image/webp':
				if (function_exists('imagewebp')) @imagewebp($dst_img, $file_path, 90);
				else if (function_exists('imagejpeg')) @imagejpeg($dst_img, $file_path, 90);
				break;
			case 'image/jpeg':
			case 'image/pjpeg':
			default:
				if (function_exists('imagejpeg')) @imagejpeg($dst_img, $file_path, 90);
				break;
		}

		imagedestroy($src_img);
		imagedestroy($dst_img);

		return true;
	}

	public function delete($id)
	{
		if($id !='')
		{
			$editdata=$this->Crud_Model->getById($id,'id','slider');
			if(!empty($editdata['image']) && file_exists(FCPATH . 'uploads/slider/' . $editdata['image'])){
				@unlink(FCPATH . 'uploads/slider/' . $editdata['image']);
			}
			if(!empty($editdata['image']) && file_exists(FCPATH . 'uploads/slider/thumbnails/' . $editdata['image'])){
				@unlink(FCPATH . 'uploads/slider/thumbnails/' . $editdata['image']);
			}
			$this->Crud_Model->DeletData($id,'id','slider');
			$this->session->set_flashdata('success', 'Slider Deleted Successfully.');
			redirect('administrator/slider'); exit;
		}
	}
}
?>