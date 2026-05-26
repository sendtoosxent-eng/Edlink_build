<?php
class Assessment_model extends CI_Model {

    public function get_marks($exam_id, $class_id, $subject_id, $term_id) {
        $this->db->where(array(
            'exam_id'    => $exam_id,
            'class_id'   => $class_id,
            'subject_id' => $subject_id,
            'term_id'    => $term_id
        ));
        return $this->db->get('mark')->result_array();
    }

    public function update_mark($mark_id, $data) {
        $this->db->where('mark_id', $mark_id);
        return $this->db->update('mark', $data);
    }
}