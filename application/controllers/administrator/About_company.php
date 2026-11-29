<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About_company extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->is_admin_logged_in();
        $this->load->model('administrator/Crud_Model');
    }

    public function index() {
        $about = AboutCompanyDetails();

        if (count($this->input->post()) > 0) {
            $this->form_validation->set_rules('hero_title', 'Hero Title', 'trim|required');
            $this->form_validation->set_rules('story_heading', 'Story Heading', 'trim|required');
            $this->form_validation->set_rules('story_p1', 'Story Paragraph 1', 'trim|required');

            if ($this->form_validation->run() == TRUE) {
                $update_data = array(
                    'hero_badge'           => trim($this->input->post('hero_badge')),
                    'hero_title'           => trim($this->input->post('hero_title')),
                    'story_badge'          => trim($this->input->post('story_badge')),
                    'story_heading'        => trim($this->input->post('story_heading')),
                    'story_p1'             => trim($this->input->post('story_p1')),
                    'story_p2'             => trim($this->input->post('story_p2')),
                    'story_p3'             => trim($this->input->post('story_p3')),
                    'image_badge_text'     => trim($this->input->post('image_badge_text')),
                    'highlight_1'          => trim($this->input->post('highlight_1')),
                    'highlight_2'          => trim($this->input->post('highlight_2')),
                    'highlight_3'          => trim($this->input->post('highlight_3')),
                    'vision_title'         => trim($this->input->post('vision_title')),
                    'vision_p1'            => trim($this->input->post('vision_p1')),
                    'vision_p2'            => trim($this->input->post('vision_p2')),
                    'mission_title'        => trim($this->input->post('mission_title')),
                    'mission_p1'           => trim($this->input->post('mission_p1')),
                    'mission_pillar_intro' => trim($this->input->post('mission_pillar_intro')),
                    'mission_pillar_1'     => trim($this->input->post('mission_pillar_1')),
                    'mission_pillar_2'     => trim($this->input->post('mission_pillar_2')),
                    'mission_footer'       => trim($this->input->post('mission_footer')),
                    'updated_at'           => date('Y-m-d H:i:s')
                );

                // Image Upload
                if (!empty($_FILES['story_image']['name'])) {
                    $config['upload_path'] = './uploads/banners/';
                    if (!is_dir($config['upload_path'])) {
                        @mkdir($config['upload_path'], 0777, true);
                    }
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['file_name']     = 'about_company_' . time();
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('story_image')) {
                        $up_data = $this->upload->data();
                        $update_data['story_image'] = $up_data['file_name'];
                    }
                }

                $this->db->where('id', 1);
                $this->db->update('about_company', $update_data);

                $this->session->set_flashdata('success', 'About Company content updated successfully!');
                redirect('administrator/about_company', 'refresh');
                exit;
            }
        }

        $data = array();
        $data['par_menu']   = 'about_company';
        $data['sub_menu']   = '';
        $data['page_title'] = 'About Company Settings';
        $data['about']      = $about;

        $this->load->view('administrator/about_company', $data);
    }
}

