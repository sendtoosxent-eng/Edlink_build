<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Promotion extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Promotion_model');
        $this->load->library('session');
        $this->load->database();
    }

    public function index() {
        if ($this->session->userdata('admin_login') != 1) redirect(base_url(), 'refresh');

        $data['classes']    = $this->Promotion_model->get_classes();
        $data['sections']   = $this->Promotion_model->get_sections();
        $data['page_name']  = 'promotion';
        $data['page_title'] = get_phrase('student_promotion');
        $this->load->view('backend/index', $data);
    }

    public function preview() {
        if ($this->session->userdata('admin_login') != 1) redirect(base_url(), 'refresh');

        $class_id  = $this->input->post('class_id');
        $threshold = $this->input->post('threshold');

        $data['classes']            = $this->Promotion_model->get_classes();
        $data['sections']           = $this->Promotion_model->get_sections();
        $data['preview_students']   = $this->Promotion_model->get_students_with_average($class_id);
        $data['selected_threshold'] = $threshold;

        $data['page_name']  = 'promotion';
        $data['page_title'] = get_phrase('promotion_preview');
        $this->load->view('backend/index', $data);
    }

    public function auto_promote() {
    if ($this->session->userdata('admin_login') != 1) redirect(base_url(), 'refresh');

    $class_id       = $this->input->post('class_id');
    $new_class_id   = $this->input->post('new_class_id');
    $new_section_id = $this->input->post('new_section_id');
    $threshold      = $this->input->post('threshold');

    // Fetch students qualified by marks
    $students = $this->Promotion_model->get_students_with_average($class_id);
    
    $promoted = 0;
    $repeated = 0;
    $debt_blocked = 0;
    $left_skipped = 0; // Tracks students who left the school

    foreach ($students as $stu) {
        // Fetch student's actual database row safely
        $s_data = $this->db->get_where('student', array('student_id' => $stu['student_id']))->row();
        
        // 1. SAFETY CRITERIA: Skip checking completely if the student has left the school
        if (!empty($s_data) && $s_data->enrollment_status === 'left') {
            $left_skipped++;
            continue; // Move straight to the next student in the loop
        }
        
        // 2. ELIGIBILITY CRITERIA: Marks >= Threshold AND Arrears <= 0
        if ($stu['average_mark'] >= $threshold && $s_data->arrears <= 0) {
            $this->db->where('student_id', $stu['student_id']);
            $this->db->update('student', array(
                'class_id'   => $new_class_id,
                'section_id' => $new_section_id
            ));
            $promoted++;
        } else {
            if ($stu['average_mark'] >= $threshold && $s_data->arrears > 0) {
                $debt_blocked++;
            }
            $repeated++;
        }
    }

    // Build responsive notification message
    $msg = $promoted . " students promoted successfully. " . $repeated . " repeated.";
    
    if ($debt_blocked > 0) {
        $msg .= " Note: " . $debt_blocked . " academic-eligible students were blocked due to outstanding balance.";
    }
    if ($left_skipped > 0) {
        $msg .= " Omitted " . $left_skipped . " inactive/departed student records from calculations.";
    }

    $this->session->set_flashdata('flash_message', $msg);
    redirect(base_url() . 'index.php/promotion', 'refresh');
}
}