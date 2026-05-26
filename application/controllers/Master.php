<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Master extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        // This will load application/views/backend/master/login.php
        $this->load->view('backend/master/login');
    }

    public function login() {
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));
        
        $query = $this->db->get_where('super_admin', array('username' => $username, 'password' => $password));
        
        if ($query->num_rows() > 0) {
            $this->session->set_userdata('master_login', '1');
            redirect(base_url() . 'index.php/master/dashboard', 'refresh');
        } else {
            redirect(base_url() . 'index.php/master', 'refresh');
        }
    }

    public function dashboard() {
        if ($this->session->userdata('master_login') != 1) {
            redirect(base_url() . 'index.php/master', 'refresh');
        }
        
        $data['schools'] = $this->db->get('schools')->result_array();
        $data['page_title'] = 'Master Dashboard';
        // Note: Make sure this view file exists!
        $this->load->view('backend/master/dashboard', $data);
    }
    // Add this inside your Master controller class
public function update_school($id = '') {
    if ($this->session->userdata('master_login') != 1) redirect(base_url() . 'index.php/master', 'refresh');

    $this->load->model('Master_model');
    
    // Call the model to perform the update
    if ($this->Master_model->update_school_info($id)) {
        $this->session->set_flashdata('flash_message', 'School Updated Successfully');
    } else {
        $this->session->set_flashdata('error_message', 'No changes were made');
    }

    redirect(base_url() . 'index.php/master/dashboard', 'refresh');
}
}