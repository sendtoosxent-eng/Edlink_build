<?php
class Term_model extends CI_Model {

    public function get_all() {
        return $this->db->get('academic_terms')->result_array();
    }

    public function create($data) {
        $this->db->insert('academic_terms', $data);
    }

    public function activate($id) {
        // Close all terms first
        $this->db->update('academic_terms', array('status' => 'closed'));
        // Open the selected one
        $this->db->where('id', $id);
        $this->db->update('academic_terms', array('status' => 'open'));
    }

    public function get_active_term() {
        $query = $this->db->get_where('academic_terms', array('status' => 'open'));
        return ($query->num_rows() > 0) ? $query->row() : false;
    }
}