<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Feeitem_model extends CI_Model {

    // Create a new fee item
    public function create($data) {
        $this->db->insert('fee_items', $data);
        return $this->db->insert_id();
    }

    // Update an existing fee item
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('fee_items', $data);
    }

    // Delete a fee item
    public function delete($id) {
        return $this->db->delete('fee_items', ['id' => $id]);
    }

    // Get a single fee item by ID
    public function get($id) {
        return $this->db->get_where('fee_items', ['id' => $id])->row_array();
    }

    // Get all fee items
    public function get_all() {
        return $this->db->order_by('title','ASC')->get('fee_items')->result_array();
    }

    // Get all fee items mapped to a specific class
    public function get_fees_for_class($class_id) {
        return $this->db->get_where('fee_items', [
            'applies_to'   => 'class',
            'applies_to_id'=> $class_id
        ])->result_array();
    }

    // Get all fee items mapped to a specific student (optional)
    public function get_fees_for_student($student_id) {
        return $this->db->get_where('fee_items', [
            'applies_to'   => 'student',
            'applies_to_id'=> $student_id
        ])->result_array();
    }
}
