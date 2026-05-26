<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Term extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->model('Term_model');
        $this->load->helper('url');
        $this->load->helper('form');
    }

    public function manage_terms($param1 = '', $param2 = '') {
        if ($param1 == 'create') {
            $data['term_name']     = $this->input->post('term_name');
            $data['academic_year'] = $this->input->post('academic_year');
            $data['status']        = 'closed';
            $this->Term_model->create($data);
            redirect(base_url() . 'term/manage_terms', 'refresh');
        }

        if ($param1 == 'activate') {
            $this->Term_model->activate($param2);
            redirect(base_url() . 'term/manage_terms', 'refresh');
        }

        $page_data['terms']      = $this->Term_model->get_all();
        $page_data['page_name']  = 'manage_terms';
        $page_data['page_title'] = 'Manage Academic Terms';
        
        // Use your system's main template. Common names: 'backend/index' or 'index'
        $this->load->view('backend/index', $page_data);
    }
}