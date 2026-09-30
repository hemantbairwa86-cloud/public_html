<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Report extends MY_Controller  {
	function __construct()
	{
		parent::__construct();
		$this->load->model('administrator/Crud_Model');
		$this->is_admin_logged_in();
	}
	public function index()
	{
		$data = array();
		$data['par_menu'] = "report";
		$data['sub_menu'] = "";
		$data['page_title'] = 'Reports & Analytics';

		// 1. Total Orders & Lifetime Sales
		$this->db->select('COUNT(*) as total_orders, SUM(final_total) as total_sales_amount');
		$this->db->from('customer_bill');
		$total_ord_query = $this->db->get()->row_array();
		$data['total_orders'] = isset($total_ord_query['total_orders']) ? (int)$total_ord_query['total_orders'] : 0;
		$data['total_sales_amount'] = isset($total_ord_query['total_sales_amount']) ? (float)$total_ord_query['total_sales_amount'] : 0.00;

		// 2. Today's Sales & Today's Orders Count
		$today_date = date("Y-m-d");
		$this->db->select('COUNT(*) as todays_orders, SUM(final_total) as todays_sales');
		$this->db->from('customer_bill');
		$this->db->where('oreder_date', $today_date);
		$today_ord_query = $this->db->get()->row_array();
		$data['todays_orders_count'] = isset($today_ord_query['todays_orders']) ? (int)$today_ord_query['todays_orders'] : 0;
		$data['todays_sales_amount'] = isset($today_ord_query['todays_sales']) ? (float)$today_ord_query['todays_sales'] : 0.00;

		// 3. Total Products
		$data['total_products'] = $this->Crud_Model->getCount('product', array('isdelete' => 0, 'status' => 1));

		// 4. Pending Reviews
		$data['total_pending_product_rating'] = $this->Crud_Model->getCount('product_reviews', array('status' => 0));

		// 5. Total Customers
		$data['total_customers'] = $this->Crud_Model->getCount('users', array('status' => 1));

		$data['product_category'] = $this->Crud_Model->getDatafromtablewhere('category', array('status' => 1), 'ASC');
		$data['users'] = $this->Crud_Model->getDatafromtablewhereorderby('users', array('status' => 1), 'ASC', 'name');

		// Handle Date Presets & Custom Filters
		$preset = $this->input->get_post('preset');
		$raw_from = $this->input->get_post('from_date');
		$raw_to = $this->input->get_post('to_date');
		$user_id = $this->input->get_post('user_id');
		$paid_status = $this->input->get_post('paid_status');

		if ($preset == 'today') {
			$from_date = date("Y-m-d");
			$to_date = date("Y-m-d");
		} else if ($preset == 'yesterday') {
			$from_date = date("Y-m-d", strtotime("-1 day"));
			$to_date = date("Y-m-d", strtotime("-1 day"));
		} else if ($preset == '7days') {
			$from_date = date("Y-m-d", strtotime("-6 days"));
			$to_date = date("Y-m-d");
		} else if ($preset == 'this_month') {
			$from_date = date("Y-m-01");
			$to_date = date("Y-m-d");
		} else if ($preset == 'all') {
			$from_date = "2020-01-01";
			$to_date = date("Y-m-d");
		} else {
			if (!empty($raw_from)) {
				$from_date = date("Y-m-d", strtotime(str_replace("/", "-", $raw_from)));
			} else {
				$from_date = date("Y-m-01"); // Default to start of month
			}

			if (!empty($raw_to)) {
				$to_date = date("Y-m-d", strtotime(str_replace("/", "-", $raw_to)));
			} else {
				$to_date = date("Y-m-d");
			}
		}

		$this->db->select("customer_bill.*, users.name, users.surname, users.email, users.mo_number");
		$this->db->from('customer_bill');
		$this->db->join('users', 'customer_bill.customer_id = users.id', 'LEFT');
		$this->db->where('customer_bill.oreder_date >=', $from_date);
		$this->db->where('customer_bill.oreder_date <=', $to_date);

		if (!empty($user_id) && $user_id != 'all') {
			$this->db->where('customer_bill.customer_id', $user_id);
		}

		if (isset($paid_status) && $paid_status !== '' && $paid_status != 'all') {
			$this->db->where('customer_bill.paid_status', $paid_status);
		}

		$this->db->order_by('customer_bill.order_id', 'DESC');
		$filtered_orders = $this->db->get()->result_array();

		$data['filtered_orders'] = $filtered_orders;
		$data['from_date'] = date("d/m/Y", strtotime($from_date));
		$data['to_date'] = date("d/m/Y", strtotime($to_date));
		$data['preset'] = $preset;
		$data['user_id'] = $user_id ? $user_id : 'all';
		$data['paid_status'] = ($paid_status !== null) ? $paid_status : 'all';

		$this->load->view('administrator/report', $data);
	}

	public function orders()
	{
		$data = array();
		$data['par_menu'] = "report";
		$data['sub_menu'] = "";
		$data['page_title']='Sales Report';
		$from_date = date("Y-m-d",strtotime(str_replace("/","-",$this->input->post('from_date'))));
		$to_date = date("Y-m-d",strtotime(str_replace("/","-",$this->input->post('to_date'))));
		$user_id = $this->input->post('user_id');
		$payment_mode = $this->input->post('payment_mode');

		$this->db->select('b.*, b.order_id as order_no_disp, b.oreder_date as OrderDate, CONCAT(IFNULL(u.name,""), " ", IFNULL(u.surname,"")) as ShippingName, b.billing_city as ShippingCity, b.final_total as TotalValue, IF(b.paid_status=1, "Paid", "Failed/Pending") as OrderStatus');
		$this->db->from('customer_bill b');
		$this->db->join('users u', 'b.customer_id = u.id', 'LEFT');
		if($user_id != "all" && !empty($user_id))
		{
			$this->db->where('b.customer_id', $user_id);
		}
		if($payment_mode == "Success") {
			$this->db->where('b.paid_status', 1);
		} else if($payment_mode == "Cancel") {
			$this->db->where('b.paid_status', 0);
		}
		$this->db->where('b.oreder_date BETWEEN "'.$from_date.'" and "'.$to_date.'"');
		$this->db->order_by('b.order_id', 'DESC');
		$data['orders'] = $this->db->get()->result_array();
		$data['from_date'] = $from_date;
		$data['to_date'] = $to_date;  		
		$this->load->view('administrator/report-sales-detail', $data); 
	}


	
	public function getProducts()
	{ 
		$cat_id= $this->input->post('cat_id');
	    $html ='';
	    $this->db->select('*');
    	$this->db->where("collectiontype",$cat_id);
		$this->db->where("status",1);
    	$res_data = $this->db->from('product')->get()->result_array();
	    $html .='<option value="All">- All Products -</option>';
	    foreach ($res_data as $key => $res) 
	    {
			 $html .='<option value='.$res['id'].'>'.$res['name'].'</option>'; 
	    }
	    echo json_encode(array('html'=>$html));
	    exit;
	}
	
	public function product()
	{	
		//	echo "<pre>"; print_r($_POST)	;
		$data = array();
		$data['par_menu'] = "report";
		$data['sub_menu'] = "";
		$data['page_title']='Product Report';
		
		$from_date = date("Y-m-d",strtotime(str_replace("/","-",$this->input->post('from_date'))));
		$to_date = date("Y-m-d",strtotime(str_replace("/","-",$this->input->post('to_date'))));
		$category = $this->input->post('category');
		$product_id = $this->input->post('product_id');
		
		if($category=='All' && $product_id=='All')
		{
				$this->db->select('ord.*');
				$this->db->from('orders ord');
				$this->db->join('order_products op','ord.OrderID=op.order_id','LEFT');				
				$this->db->where('ord.OrderDate BETWEEN "'. $from_date. '" and "'. $to_date.'"');
				$this->db->order_by('ord.OrderID','ASC');        
				$this->db->group_by('op.order_id');        				
				$data['orders'] =  $this->db->get()->result_array();
			//	echo $this->db->last_query(); 
			//	echo "<pre>"; print_r($data['orders'])	; exit;
			
		}
		else
		{
		
				$this->db->select('op.*,ord.OrderID,ord.order_no_disp,ord.OrderDate,ord.ShippingName,ord.ShippingCity,ord.TotalValue,ord.OrderStatus');
				$this->db->from('order_products op');
				$this->db->join('orders ord','ord.OrderID=op.order_id','LEFT');
				$this->db->join('product p','op.products_id=p.id','LEFT');
				$this->db->join('category c','c.id=p.collectiontype','LEFT');
				$this->db->where('ord.OrderDate BETWEEN "'. $from_date. '" and "'. $to_date.'"');
				if(isset($category) and $category!='All'){
					$this->db->where('c.id',$category);    
				}
				if(isset($product_id) and $product_id!='All'){					
					$this->db->where('op.products_id',$product_id);
				}	
				$this->db->order_by('op.order_products_id','ASC');        
				if($category=='All')
				{
					$this->db->group_by('op.order_products_id');        
				}	
				//echo $this->db->last_query(); 
				$data['orders'] =  $this->db->get()->result_array();
			//	echo "<pre>"; print_r($data['orders'])	; exit;
			
		}	
			
			
		$data['from_date'] = $from_date;
		$data['to_date'] = $to_date;  		
		
		if($category=='All')
		{
			
			$data['print_category'] =  'All';		
			$data['print_product'] =  'All';			
		}
		else
		{
			if($product_id=='All')
			{
				$product = $this->db->select('p.name,s.name as category')->where("p.isdelete",0)->where('p.collectiontype',$category)->from('product p')->join('category s', 'p.collectiontype = s.id','left')->get()->result_array();				
				$data['print_category'] =  $product[0]['category'];
				$data['print_product'] =  'All';	
			}
			else
			{
				
				$product = $this->db->select('p.name,s.name as category')->where("p.isdelete",0)->where('p.id',$product_id)->where('p.collectiontype',$category)->from('product p')->join('category s', 'p.collectiontype = s.id','left')->get()->result_array();
				//echo "<pre>"; print_r($product); exit;
				$data['print_category'] =  $product[0]['category'];
				$data['print_product'] =   $product[0]['name'];	
			}			
		}	

		
		$this->load->view('administrator/report-product-detail',$data); 
		
	}	
	
	
}
?>