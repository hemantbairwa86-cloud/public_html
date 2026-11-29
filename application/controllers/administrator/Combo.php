<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Combo extends MY_Controller {

    function __construct()
    {
        parent::__construct();
        $this->is_admin_logged_in();
        $this->load->model('administrator/Crud_Model');
        EnsureComboOffersTable();
    }

    public function index()
    {
        $data['page_title'] = 'Combo Offers';
        $data['par_menu'] = 'combo';
        $data['sub_menu'] = '';

        $combos = $this->db->from('combo_offers')
                           ->order_by('sort_order', 'ASC')
                           ->order_by('id', 'DESC')
                           ->get()
                           ->result_array();

        foreach ($combos as &$c) {
            $p1 = $this->db->select('name')->from('product')->where('id', $c['product1_id'])->get()->row_array();
            $p2 = $this->db->select('name')->from('product')->where('id', $c['product2_id'])->get()->row_array();
            $img1 = $this->Crud_Model->getDatafromtablewhere('product_image', array('product_id' => $c['product1_id']), 'ASC');
            $img2 = $this->Crud_Model->getDatafromtablewhere('product_image', array('product_id' => $c['product2_id']), 'ASC');

            $c['product1_name'] = !empty($p1['name']) ? $p1['name'] : 'Product #' . $c['product1_id'];
            $c['product2_name'] = !empty($p2['name']) ? $p2['name'] : 'Product #' . $c['product2_id'];
            $c['img1'] = !empty($img1[0]['image_name']) ? base_url().'uploads/product/thumbnails/'.$img1[0]['image_name'] : base_url().'uploads/book.png';
            $c['img2'] = !empty($img2[0]['image_name']) ? base_url().'uploads/product/thumbnails/'.$img2[0]['image_name'] : base_url().'uploads/book.png';
        }

        $data['viewdata'] = $combos;
        $this->load->view('administrator/view_combo', $data);
    }

    private function _get_active_products()
    {
        return $this->db->select('p.id, p.name, c.name as cat_name')
                        ->from('product p')
                        ->join('category c', 'c.id = p.collectiontype', 'LEFT')
                        ->where('p.isdelete', '0')
                        ->where('p.status', '1')
                        ->order_by('p.name', 'ASC')
                        ->get()
                        ->result_array();
    }

    public function add()
    {
        $data['products'] = $this->_get_active_products();
        $data['par_menu'] = 'combo';
        $data['sub_menu'] = '';
        $data['page_title'] = 'Add Combo Offer';

        if (count($this->input->post()) > 0) {
            $this->form_validation->set_rules('title', 'Combo Title', 'trim|required');
            $this->form_validation->set_rules('product1_id', 'Product 1', 'required|integer');
            $this->form_validation->set_rules('product2_id', 'Product 2', 'required|integer');
            $this->form_validation->set_rules('combo_price', 'Combo Price', 'required|numeric');

            if ($this->form_validation->run() == FALSE) {
                $data['id'] = '';
                $data['title'] = $this->input->post('title');
                $data['subtitle'] = $this->input->post('subtitle');
                $data['product1_id'] = $this->input->post('product1_id');
                $data['product2_id'] = $this->input->post('product2_id');
                $data['combo_price'] = $this->input->post('combo_price');
                $data['old_price'] = $this->input->post('old_price');
                $data['sort_order'] = $this->input->post('sort_order');
                $data['status'] = $this->input->post('status') ? 1 : 0;
                $data['button_value'] = 'Add';
                $this->load->view('administrator/add_combo', $data);
            } else {
                $ins = array(
                    'title'       => trim($this->input->post('title')),
                    'subtitle'    => trim($this->input->post('subtitle')),
                    'product1_id' => (int)$this->input->post('product1_id'),
                    'product2_id' => (int)$this->input->post('product2_id'),
                    'combo_price' => (float)$this->input->post('combo_price'),
                    'old_price'   => (float)$this->input->post('old_price'),
                    'sort_order'  => (int)$this->input->post('sort_order'),
                    'status'      => $this->input->post('status') ? 1 : 0,
                    'created_at'  => date('Y-m-d H:i:s')
                );
                $this->Crud_Model->InsertData('combo_offers', $ins);
                $this->session->set_flashdata('success', 'Combo Offer added successfully.');
                redirect('administrator/combo');
                exit;
            }
        } else {
            $data['id'] = '';
            $data['title'] = '';
            $data['subtitle'] = '';
            $data['product1_id'] = '';
            $data['product2_id'] = '';
            $data['combo_price'] = '';
            $data['old_price'] = '';
            $data['sort_order'] = 0;
            $data['status'] = 1;
            $data['button_value'] = 'Add';
            $this->load->view('administrator/add_combo', $data);
        }
    }

    public function editview($id)
    {
        $editdata = $this->Crud_Model->getById($id, 'id', 'combo_offers');
        if (empty($editdata)) {
            redirect('administrator/combo');
            exit;
        }
        $data['products'] = $this->_get_active_products();
        $data['id'] = $id;
        $data['title'] = $editdata['title'];
        $data['subtitle'] = $editdata['subtitle'];
        $data['product1_id'] = $editdata['product1_id'];
        $data['product2_id'] = $editdata['product2_id'];
        $data['combo_price'] = $editdata['combo_price'];
        $data['old_price'] = $editdata['old_price'];
        $data['sort_order'] = $editdata['sort_order'];
        $data['status'] = $editdata['status'];
        $data['button_value'] = 'Update';
        $data['page_title'] = 'Edit Combo Offer';
        $data['par_menu'] = 'combo';
        $data['sub_menu'] = '';
        $this->load->view('administrator/add_combo', $data);
    }

    public function edit()
    {
        $id = (int)$this->input->post('id');
        $this->form_validation->set_rules('title', 'Combo Title', 'trim|required');
        $this->form_validation->set_rules('product1_id', 'Product 1', 'required|integer');
        $this->form_validation->set_rules('product2_id', 'Product 2', 'required|integer');
        $this->form_validation->set_rules('combo_price', 'Combo Price', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['products'] = $this->_get_active_products();
            $data['id'] = $id;
            $data['title'] = $this->input->post('title');
            $data['subtitle'] = $this->input->post('subtitle');
            $data['product1_id'] = $this->input->post('product1_id');
            $data['product2_id'] = $this->input->post('product2_id');
            $data['combo_price'] = $this->input->post('combo_price');
            $data['old_price'] = $this->input->post('old_price');
            $data['sort_order'] = $this->input->post('sort_order');
            $data['status'] = $this->input->post('status') ? 1 : 0;
            $data['button_value'] = 'Update';
            $data['page_title'] = 'Edit Combo Offer';
            $data['par_menu'] = 'combo';
            $data['sub_menu'] = '';
            $this->load->view('administrator/add_combo', $data);
        } else {
            $upd = array(
                'title'       => trim($this->input->post('title')),
                'subtitle'    => trim($this->input->post('subtitle')),
                'product1_id' => (int)$this->input->post('product1_id'),
                'product2_id' => (int)$this->input->post('product2_id'),
                'combo_price' => (float)$this->input->post('combo_price'),
                'old_price'   => (float)$this->input->post('old_price'),
                'sort_order'  => (int)$this->input->post('sort_order'),
                'status'      => $this->input->post('status') ? 1 : 0,
                'updated_at'  => date('Y-m-d H:i:s')
            );
            $this->Crud_Model->Updatedata($id, 'id', 'combo_offers', $upd);
            $this->session->set_flashdata('success', 'Combo Offer updated successfully.');
            redirect('administrator/combo');
            exit;
        }
    }

    public function delete($id)
    {
        if ($id != '') {
            $this->Crud_Model->DeletData($id, 'id', 'combo_offers');
            $this->session->set_flashdata('success', 'Combo Offer deleted successfully.');
        }
        redirect('administrator/combo');
        exit;
    }
}

