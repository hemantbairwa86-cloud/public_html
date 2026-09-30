<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class order extends MY_Controller {
	
	function __construct()
	{
		parent::__construct();
		$this->is_admin_logged_in();
		$this->load->model('administrator/Crud_Model');
	}
	
	public function index()
	{
		$data['page_title']='order';
		$data['active_menu'] = 'order';
		$data['sub_active_menu'] = '';
		$this->load->view('administrator/view_order',$data);
	}

	public function view_order_ajax_data()
	{
		$requestData = $_REQUEST;
		$status_filter = isset($requestData['status_filter']) ? $requestData['status_filter'] : '';
		$paid_status = isset($requestData['paid_status']) ? $requestData['paid_status'] : '';
		$from_date = isset($requestData['from_date']) && !empty($requestData['from_date']) ? date("Y-m-d", strtotime(str_replace("/", "-", $requestData['from_date']))) : '';
		$to_date = isset($requestData['to_date']) && !empty($requestData['to_date']) ? date("Y-m-d", strtotime(str_replace("/", "-", $requestData['to_date']))) : '';

		// 1. Total unfiltered records
		$tot_rec = $this->db->select("id")->from('customer_bill')->get()->result_array();
		$totalData = count($tot_rec);

		// 2. Count filtered records
		$this->db->select("customer_bill.id");
		$this->db->from('customer_bill');
		$this->db->join('users', 'customer_bill.customer_id = users.id', 'LEFT');

		if ($status_filter !== '' && $status_filter !== 'all') {
			if ($status_filter === 'pending' || $status_filter === '0') {
				$this->db->where('customer_bill.delivery_status', 0);
			} else if ($status_filter === 'dispatch' || $status_filter === '1') {
				$this->db->where('customer_bill.delivery_status', 1);
			} else if ($status_filter === 'delivered' || $status_filter === '2') {
				$this->db->where('customer_bill.delivery_status', 2);
			} else if ($status_filter === 'cancelled' || $status_filter === '3') {
				$this->db->where('customer_bill.delivery_status', 3);
			}
		}

		if ($paid_status !== '' && $paid_status !== 'all') {
			$this->db->where('customer_bill.paid_status', $paid_status);
		}

		if (!empty($from_date)) {
			$this->db->where('customer_bill.oreder_date >=', $from_date);
		}
		if (!empty($to_date)) {
			$this->db->where('customer_bill.oreder_date <=', $to_date);
		}

		if (!empty($requestData['search']['value'])) {
			$this->db->group_start();
			$this->db->or_like('customer_bill.series', $requestData['search']['value']);
			$this->db->or_like('customer_bill.order_id', $requestData['search']['value']);
			$this->db->or_like('customer_bill.billing_city', $requestData['search']['value']);
			$this->db->or_like('users.name', $requestData['search']['value']);
			$this->db->or_like('users.surname', $requestData['search']['value']);
			$this->db->group_end();
		}

		$query_filtered = $this->db->get();
		$totalFiltered = $query_filtered->num_rows();

		// 3. Actual Data Query
		$this->db->select("customer_bill.*, users.name, users.surname");
		$this->db->from('customer_bill');
		$this->db->join('users', 'customer_bill.customer_id = users.id', 'LEFT');

		if ($status_filter !== '' && $status_filter !== 'all') {
			if ($status_filter === 'pending' || $status_filter === '0') {
				$this->db->where('customer_bill.delivery_status', 0);
			} else if ($status_filter === 'dispatch' || $status_filter === '1') {
				$this->db->where('customer_bill.delivery_status', 1);
			} else if ($status_filter === 'delivered' || $status_filter === '2') {
				$this->db->where('customer_bill.delivery_status', 2);
			} else if ($status_filter === 'cancelled' || $status_filter === '3') {
				$this->db->where('customer_bill.delivery_status', 3);
			}
		}

		if ($paid_status !== '' && $paid_status !== 'all') {
			$this->db->where('customer_bill.paid_status', $paid_status);
		}

		if (!empty($from_date)) {
			$this->db->where('customer_bill.oreder_date >=', $from_date);
		}
		if (!empty($to_date)) {
			$this->db->where('customer_bill.oreder_date <=', $to_date);
		}

		if (!empty($requestData['search']['value'])) {
			$this->db->group_start();
			$this->db->or_like('customer_bill.series', $requestData['search']['value']);
			$this->db->or_like('customer_bill.order_id', $requestData['search']['value']);
			$this->db->or_like('customer_bill.billing_city', $requestData['search']['value']);
			$this->db->or_like('users.name', $requestData['search']['value']);
			$this->db->or_like('users.surname', $requestData['search']['value']);
			$this->db->group_end();
		}

		$this->db->order_by('customer_bill.order_id', 'DESC');
		if (isset($requestData['length']) && $requestData['length'] > 0) {
			$this->db->limit($requestData['length'], $requestData['start']);
		}
		$query1 = $this->db->get();
		$row = $query1->result_array();

		$k = $requestData['start'] + 1;
		$data = array();
		foreach ($row as $key => $val) {
			$mylink = base_url() . "administrator/order/view/" . md5($val['order_id']);
			$detail = base_url() . "administrator/order/detail/" . md5($val['order_id']);
			$nestedData = array();
			$nestedData[] = $k;
			$nestedData[] = $val['order_id'] . "<br><small class='text-muted'>" . $val['razorpay_payment_id'] . "</small>";
			$nestedData[] = date('d/m/Y', strtotime($val['oreder_date']));
			$nestedData[] = ucwords($val['name'] . " " . $val['surname']);
			$nestedData[] = ucwords($val['billing_city']);
			$nestedData[] = '₹' . number_format($val['final_total'], 2);

			if($val['paid_status']==1)
			{
				$nestedData[] = '<label class="badge badge-success">Paid</label>';
			}else{
				$nestedData[] = '<label class="badge badge-danger">Failed</label>';
			}
			$nestedData[] = '<div class="action-btn-group"><a href="' . $mylink . '" target="_blank" class="btn btn-sm btn-outline-primary btn-action-icon" title="Print Invoice" data-toggle="tooltip"><i class="fa fa-print"></i></a><a href="' . $detail . '" class="btn btn-sm btn-outline-info btn-action-icon" title="View Order Details" data-toggle="tooltip"><i class="fa fa-eye"></i></a></div>';
			$data[] = $nestedData;
			$k++;
		}

		$json_data = array(
			"draw"            => intval($requestData['draw']),
			"recordsTotal"    => intval($totalData),
			"recordsFiltered" => intval($totalFiltered),
			"data"            => $data
		);
		echo json_encode($json_data);
	} 
	public function view($OrderID)
	{
		$orderfe=array('order_id'=>$OrderID);
		$OrderData=$this->Crud_Model->GetOrderSingleDetails_new($orderfe);				
		if(!empty($OrderData))
		{
			$dataf=array('order_id'=>$OrderData['id']);
			$GetOrderProductDetails=$this->Crud_Model->GetOrderProductDetails_new($dataf);			
			//echo "<pre>"; print_r($GetOrderProductDetails); exit;
			$data["OrderData"] = $OrderData;
			$data["OrderProductDetails"] = $GetOrderProductDetails;
			$data['page_title']='Order View';
			$data['active_menu'] = 'order';
			$data['sub_active_menu'] = '';

			$this->db->select("u.*,c.name as country_name,s.name as state_name");
			  $this->db->from('users u');
			  $this->db->join('own_countries c', 'u.country = c.id');
			  $this->db->join('own_states s', 'u.state = s.id');
			  $this->db->where("u.id",$OrderData['customer_id']);
			  $query = $this->db->get();
			  $res = $query->row_array();
			 $data['cust'] = $res;
			$this->load->view('administrator/view_order_details',$data);
		}
		else
		{
			redirect('administrator/dashboard','refresh');
			exit;
			
		}
	}

	public function add()
	{	
		if(count($this->input->post()) > 0 )
		{
			$this->form_validation->set_rules('name', 'Name', 'required');
			$this->form_validation->set_rules('city', 'City', 'required');
			
			if ($this->form_validation->run() == FALSE) {
				$data["id"] = "";
				$data["name"] =$this->input->post('name');
				$data["city"] =$this->input->post('city');
				$data["weblink"] =$this->input->post('weblink');
				$data['image']='';
				$data['category']= array();
				$data["button_value"]="Add";
				$this->load->view('administrator/add_advertisement',$data);
				
			}else{		
				$data["name"] =$this->input->post('name');
				$data["city"] =$this->input->post('city');
				$data["weblink"] =$this->input->post('weblink');
				$cat_arr =$this->input->post('add_category');
				$data["category"] = implode(",",$cat_arr);
				if(!empty($_FILES['file']['name'])){
					// Get Image Dimension
				    $fileinfo = @getimagesize($_FILES["file"]["tmp_name"]);
				    $width = $fileinfo[0];
				    $height = $fileinfo[1];
				    // Get image file extension
    				$file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
    				if (! in_array($file_extension, $this->config->item('allowed_image_extension'))) {
    					$this->session->set_flashdata('errors', 'Upload valiid images. Only PNG and JPEG are allowed.'); 
				    }// Validate image file dimension
				    else if ($width != "800" || $height != "800") {
    					$this->session->set_flashdata('errors', 'Image dimension should be within 800 X 800'); 
				    }
				    else
				    {
						$upload_dir = 'uploads/advertisement/';
						//$upload_dir_thumb = 'uploads/advertisement/thumb/';
						$file_name=$_FILES["file"]["name"];
						$file_tmp=$_FILES["file"]["tmp_name"];
						$ext=pathinfo($file_name,PATHINFO_EXTENSION);
						$file_name =pathinfo($file_name,PATHINFO_FILENAME);
						$file_name = slugify($file_name);
						$new_name = rand(11111,99999).".".$ext;
						$isupload = compress($file_tmp=$_FILES["file"]["tmp_name"],$upload_dir.$new_name, 30);
						//square_crop($file_tmp=$_FILES["file"]["tmp_name"],$upload_dir_thumb.$new_name, 400);
						if($isupload)
						{
							$data['image'] = $new_name;
						}
					}
				}
				$this->Crud_Model->InsertData('advertisement',$data);
				$this->session->set_flashdata('success', 'Advertisement Inserted Successfully.');
				redirect('administrator/advertisement');
				exit;
			}
		}else{ 
			$data["id"] = "";
			$data['name']='';
			$data['city']='';
			$data["weblink"] ='';
			$data['image']='';
			$data['category']= array();
			$data['ads_category'] = $this->Crud_Model->getDatafromtablewhere('ads_category',array('status'=>1));
			$data["button_value"]="Add";
			$data['page_title']='Advertisement';
			$this->load->view('administrator/add_advertisement',$data);
		}	
	}
	public function editview($id)
	{
		$editdata=$this->Crud_Model->getById($id,'id','advertisement');
		$data["id"] = $id;
		$data["button_value"]="Update";
		$data['name']=$editdata['name'];
		$data['city']=$editdata['city'];
		$data["weblink"] =$editdata['weblink'];
		$data['image']=$editdata['image'];
		$data['category']=explode(",",$editdata['category']);
		$data['ads_category'] = $this->Crud_Model->getDatafromtablewhere('ads_category',array('status'=>1));
		$data['page_title']='Advertisement';
		$data['active_menu'] = 'advertisement';
		$data['sub_active_menu'] = '';
		$this->load->view('administrator/add_advertisement',$data);
	}
	public function edit(){
	
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('city', 'City', 'required');
		if ($this->form_validation->run() == FALSE) {
			$data["id"] = $this->input->post('id');
			$data["name"] =$this->input->post('name');
			$data["city"] =$this->input->post('city');
			$data["weblink"] =$this->input->post('weblink');
			$data['category']= array();
			$data['ads_category'] = $this->Crud_Model->getDatafromtablewhere('ads_category',array('status'=>1));
			$data['image']='';
			$data["button_value"]="Update";
			$this->load->view('administrator/add_advertisement',$data);
			
		}else{		
			$data["name"] =$this->input->post('name');
			$data["city"] =$this->input->post('city');
			$data["weblink"] =$this->input->post('weblink');
			$cat_arr =$this->input->post('add_category');
			$data["category"] = implode(",",$cat_arr);
			if(!empty($_FILES['file']['name'])){
				$editdata=$this->Crud_Model->getById($this->input->post('id'),'id','advertisement');
				$name = $editdata['image'];
			    $fileinfo = @getimagesize($_FILES["file"]["tmp_name"]);
			    $width = $fileinfo[0];
			    $height = $fileinfo[1];
				$file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
				if (!in_array($file_extension, $this->config->item('allowed_image_extension'))) {
					$this->session->set_flashdata('errors', 'Upload valiid images. Only PNG and JPEG are allowed.'); 
			    }// Validate image file dimension
			    else if ($width != "800" || $height != "800") {
					$this->session->set_flashdata('errors', 'Image dimension should be within 800 X 800'); 
			    }
			    else
			    {
			    	if($name != '')
					{
						@unlink("uploads/advertisement/".$name);
					}
					$upload_dir = 'uploads/advertisement/';
					//$upload_dir_thumb = 'uploads/advertisement/thumb/';
					$file_name=$_FILES["file"]["name"];
					$file_tmp=$_FILES["file"]["tmp_name"];
					$ext=pathinfo($file_name,PATHINFO_EXTENSION);
					$file_name =pathinfo($file_name,PATHINFO_FILENAME);
					$file_name = slugify($file_name);
					$new_name = rand(11111,99999)."_".$file_name.".".$ext;
					$isupload = compress($file_tmp=$_FILES["file"]["tmp_name"],$upload_dir.$new_name, 30);
					//square_crop($file_tmp=$_FILES["file"]["tmp_name"],$upload_dir_thumb.$new_name, 400);
					if($isupload)
					{
						$data['image'] = $new_name;
					}
				}
			}
			
			$id=$this->input->post('id');
			$this->Crud_Model->Updatedata($id,'id','advertisement',$data);
			$this->session->set_flashdata('success', 'Advertisement Update Successfully.');
			redirect('administrator/advertisement');
			exit;
		}
	}
	public function delete($id)
	{
		if($id !='')
		{
			$editdata=$this->Crud_Model->getById($id,'id','billing_customer');
			$this->Crud_Model->DeletData($id,'id','billing_customer');
			redirect('administrator/customer'); exit;
		}
	}
	
	public function detail($id)
	{
		$orderfe=array('order_id'=>$id);
		$OrderData=$this->Crud_Model->GetOrderSingleDetails_new($orderfe);				
		//echo "<pre>"; print_r($OrderData); exit; 
		if(!empty($OrderData))
		{
			$dataf=array('order_id'=>$OrderData['id']);
			$GetOrderProductDetails=$this->Crud_Model->GetOrderProductDetails_new($dataf);			
			//	echo "<pre>"; print_r($OrderData); 
			//	echo "<pre>"; print_r($GetOrderProductDetails); exit;

			//echo "<pre>"; print_r($customerdata); exit;
			$data["OrderData"] = $OrderData;
			$data["OrderProductDetails"] = $GetOrderProductDetails;

			$data['page_title']='Order View';
			$data['active_menu'] = 'order';
			$data['sub_active_menu'] = '';
			$this->db->select("u.*,c.name as country_name,s.name as state_name");
			  $this->db->from('users u');
			  $this->db->join('own_countries c', 'u.country = c.id');
			  $this->db->join('own_states s', 'u.state = s.id');
			  $this->db->where("u.id",$OrderData['customer_id']);
			  $query = $this->db->get();
			  $res = $query->row_array();
			 $data['cust'] = $res;
			//echo "<pre>"; print_r($data); exit;
			$this->load->view('administrator/order-detail',$data);
		}
		else
		{
			redirect('administrator/dashboard','refresh');
			exit;
			
		}
	}
	
	
}
?>