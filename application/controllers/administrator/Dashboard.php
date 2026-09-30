<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Dashboard extends MY_Controller  {
	function __construct()
	{
		parent::__construct();
		$this->load->model('administrator/Crud_Model');
		$this->is_admin_logged_in();
	}
	public function index($oid="")
	{ 					
		$data = array();		
		$data['par_menu'] = "dashboard";
		$data['sub_menu'] = "";

		// 1. Total Orders & Total Revenue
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

		$category=$this->Crud_Model->getDatafromtablewhere('category',array('status'=>1));
		$main_category = array();
		foreach ($category as $k => $v)
		{
			$arr['id'] = $v['id'];
			$arr['category'] = $v['name'];			
			$sc = array();
			$sv['product'] = $this->Crud_Model->getCount('product',array('collectiontype'=>$v['id'],'status'=>1,'isdelete'=>0));
			$this->db->select('p.id'); 
			$this->db->from('product p');
			$this->db->where('p.collectiontype',$v['id']);
			$this->db->group_start();
			$this->db->where('p.highlight','NEW ARRIVAL');
			$this->db->or_where('p.highlight','NEW ARRIVAL,BEST SELLING');
			$this->db->group_end();
			$this->db->where('p.status',1);
			$this->db->where('p.isdelete',0);
			$this->db->order_by('p.id','desc');				
			$query = $this->db->get();
			//echo $this->db->last_query(); exit;
			$new = $query->result_array();
			$sv['new_arrival'] =  count($new);
			$this->db->select('p.id'); 
			$this->db->from('product p');
			$this->db->where('p.collectiontype',$v['id']);
			$this->db->group_start();
			$this->db->where('p.highlight','BEST SELLING');
			$this->db->or_where('p.highlight','NEW ARRIVAL,BEST SELLING');
			$this->db->group_end();
			$this->db->where('p.status',1);
			$this->db->where('p.isdelete',0);
			$this->db->order_by('p.id','desc');				
			$query = $this->db->get();
			$best = $query->result_array();
			$sv['best_selling'] =  count($best);
			$sc[] = $sv;
			$arr['products'] = $sc;

			$this->db->select('COUNT(OrderID) as orders');
			$this->db->from('orders');
			$this->db->join('order_products', 'order_products.order_id = orders.OrderID', 'left');
			$this->db->where('orders.OrderDate',date("Y-m-d"));
			$this->db->where('order_products.categoryid',$v['id']);
			$query_ord = $this->db->get()->row_array(); 
			$arr['orders'] = isset($query_ord['orders']) ? $query_ord['orders'] : 0;
			$main_category[] = $arr;
		}
		$data['main_category'] = $main_category;
		$orderfe=array('oreder_date'=>date('Y-m-d'));
		$OrderData=$this->Crud_Model->GetOrderDetails_new($orderfe);
		$data['OrderData'] = $OrderData;	
		
		$this->load->view('administrator/dashboard',$data);
	}
}
?>