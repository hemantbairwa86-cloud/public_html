<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Manufacturing extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->is_admin_logged_in();
        $this->load->model('administrator/Crud_Model');
    }

    public function index() {
        if (count($this->input->post()) > 0) {
            $this->form_validation->set_rules('badge_title', 'Badge Title', 'trim|required');
            $this->form_validation->set_rules('main_heading', 'Main Heading', 'trim|required');
            $this->form_validation->set_rules('sub_heading', 'Sub Heading', 'trim|required');
            $this->form_validation->set_rules('content_p1', 'Paragraph 1', 'trim|required');
            
            if ($this->form_validation->run() == TRUE) {
                $update_data = array(
                    'badge_title'   => $this->input->post('badge_title'),
                    'main_heading'  => $this->input->post('main_heading'),
                    'sub_heading'   => $this->input->post('sub_heading'),
                    'content_p1'    => $this->input->post('content_p1'),
                    'content_p2'    => $this->input->post('content_p2'),
                    'stat1_val'     => $this->input->post('stat1_val'),
                    'stat1_label'   => $this->input->post('stat1_label'),
                    'stat2_val'     => $this->input->post('stat2_val'),
                    'stat2_label'   => $this->input->post('stat2_label'),
                    'stat3_val'     => $this->input->post('stat3_val'),
                    'stat3_label'   => $this->input->post('stat3_label'),
                    'stat4_val'     => $this->input->post('stat4_val'),
                    'stat4_label'   => $this->input->post('stat4_label'),
                    'pillar1_title' => $this->input->post('pillar1_title'),
                    'pillar1_desc'  => $this->input->post('pillar1_desc'),
                    'pillar2_title' => $this->input->post('pillar2_title'),
                    'pillar2_desc'  => $this->input->post('pillar2_desc'),
                    'pillar3_title' => $this->input->post('pillar3_title'),
                    'pillar3_desc'  => $this->input->post('pillar3_desc'),
                    'pillar4_title' => $this->input->post('pillar4_title'),
                    'pillar4_desc'  => $this->input->post('pillar4_desc'),
                    'status'        => ($this->input->post('status') == '1' || $this->input->post('status') == 'on') ? 1 : 0,
                    'updated_at'    => date('Y-m-d H:i:s')
                );

                // Image Upload
                if (!empty($_FILES['image']['name'])) {
                    $config['upload_path']   = './uploads/banners/';
                    if (!is_dir($config['upload_path'])) {
                        @mkdir($config['upload_path'], 0777, true);
                    }
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['file_name']     = 'mfg_banner_' . time();
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('image')) {
                        $up_data = $this->upload->data();
                        $update_data['image'] = $up_data['file_name'];
                    }
                }

                foreach ($update_data as $col => $val) {
                    if (!$this->db->field_exists($col, 'manufacturing_section')) {
                        $type = (strpos($col, 'content_') === 0 || strpos($col, '_desc') !== false) ? 'TEXT NULL' : ($col === 'status' ? 'TINYINT(1) DEFAULT 1' : ($col === 'updated_at' ? 'DATETIME NULL' : 'VARCHAR(255) NULL'));
                        $this->db->query("ALTER TABLE `manufacturing_section` ADD COLUMN `{$col}` {$type}");
                    }
                }

                $this->db->where('id', 1);
                $this->db->update('manufacturing_section', $update_data);

                $this->session->set_flashdata('success', 'Manufacturing Section updated successfully!');
                redirect('administrator/manufacturing', 'refresh');
                exit;
            }
        }

        $data = array();
        $data['par_menu']   = 'master';
        $data['sub_menu']   = 'manufacturing';
        $data['page_title'] = 'Manufacturing Section Settings';
        $data['mfg']        = ManufacturingSectionDetails();

        $this->load->view('administrator/manufacturing', $data);
    }
}
