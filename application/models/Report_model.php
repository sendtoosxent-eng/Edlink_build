<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Report_model extends CI_Model {

    public function get_filtered_students($filters, $limit = 20, $offset = 0) {
        $this->apply_filters($filters);
        $this->db->select('student.*, class.name as class_name, section.name as section_name');
        $this->db->join('class', 'class.class_id = student.class_id', 'left');
        $this->db->join('section', 'section.section_id = student.section_id', 'left');
        $this->db->limit($limit, $offset);
        return $this->db->get('student')->result_array();
    }

    public function get_student_count($filters) {
        $this->apply_filters($filters);
        return $this->db->count_all_results('student');
    }

    private function apply_filters($filters) {
        if (!empty($filters['class_id']))   $this->db->where('student.class_id', $filters['class_id']);
        if (!empty($filters['section_id'])) $this->db->where('student.section_id', $filters['section_id']);
        if (!empty($filters['gender']))     $this->db->where('student.sex', $filters['gender']);
        if (!empty($filters['house_id']))    $this->db->where('student.house_id', $filters['house_id']);
        
        if ($filters['residence'] == 'boarding') {
            $this->db->where('student.dormitory_id >', 0);
        } elseif ($filters['residence'] == 'day') {
            $this->db->where('student.dormitory_id', 0);
        }

        if ($filters['status'] == 'debtors') {
            $this->db->where('student.arrears >', 0);
        }
    }

    // --- DAILY FEES COLLECTION LOGIC ---
    public function get_daily_collections($date, $limit = 20, $offset = 0) {
    // Convert selected date (e.g., 2026-04-28) to UNIX start and end of day
    $start_of_day = strtotime($date . ' 00:00:00');
    $end_of_day   = strtotime($date . ' 23:59:59');

    $this->db->select('payment.*, student.sname, student.lname, class.name as class_name');
    $this->db->from('payment');
    $this->db->join('student', 'student.student_id = payment.student_id');
    $this->db->join('class', 'class.class_id = student.class_id');
    
    // Filter by the integer range
    $this->db->where('payment.timestamp >=', $start_of_day);
    $this->db->where('payment.timestamp <=', $end_of_day);
    
    $this->db->limit($limit, $offset);
    return $this->db->get()->result_array();
   }

   public function count_daily_collections($date) {
    $start_of_day = strtotime($date . ' 00:00:00');
    $end_of_day   = strtotime($date . ' 23:59:59');

    $this->db->where('timestamp >=', $start_of_day);
    $this->db->where('timestamp <=', $end_of_day);
    return $this->db->count_all_results('payment');
   }

    // --- SUBJECT PERFORMANCE LOGIC ---
    public function get_subject_performance($subject_id, $limit = 20, $offset = 0) {
    // Calculate total score from your specific columns
    $this->db->select('(mark.class_score1 + mark.class_score2 + mark.class_score3 + mark.exam_score) as mark_obtained, 
                       student.sname, student.lname, class.name as class_name');
    $this->db->from('mark');
    $this->db->join('student', 'student.student_id = mark.student_id');
    $this->db->join('class', 'class.class_id = mark.class_id');
    $this->db->where('mark.subject_id', $subject_id);
    
    // Sort by the calculated total
    $this->db->order_by('mark_obtained', 'DESC');
    $this->db->limit($limit, $offset);
    return $this->db->get()->result_array();
   }
   public function get_students_totals($filters) {

    $this->db->from('student');

    // Apply filters
    if (!empty($filters['class_id'])) {
        $this->db->where('class_id', $filters['class_id']);
    }

    if (!empty($filters['section_id'])) {
        $this->db->where('section_id', $filters['section_id']);
    }

    if (!empty($filters['gender'])) {
        $this->db->where('sex', $filters['gender']);
    }

    if (!empty($filters['residence'])) {
        if ($filters['residence'] == 'boarding') {
            $this->db->where('dormitory_id >', 0);
        } else {
            $this->db->where('dormitory_id', 0);
        }
    }

    if (!empty($filters['status']) && $filters['status'] == 'debtors') {
        $this->db->where('arrears >', 0);
    }

    // Clone query for count
    $count_query = clone $this->db;
    $total_students = $count_query->count_all_results();

    //  Sum arrears
    $this->db->select_sum('arrears');
    $result = $this->db->get()->row();

    return array(
        'total_students' => $total_students,
        'total_balance'  => $result->arrears ?? 0
    );
}
}