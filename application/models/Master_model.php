<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Master_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get all schools for the dashboard
    public function get_all_schools() {
        return $this->db->get('schools')->result_array();
    }

    // The update function that was missing
    public function update_school_info($id) {
        $data['name']        = $this->input->post('name');
        $data['expiry_date'] = $this->input->post('expiry_date');
        $data['status']      = $this->input->post('status');
        $data['school_number'] = $this->input->post('school_number'); // In case you want to change it

        $this->db->where('id', $id);
        $this->db->update('schools', $data);
        
        return ($this->db->affected_rows() > 0);
    }
}