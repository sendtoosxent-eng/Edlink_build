<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Assessment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Load necessary resources
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        
        // Load the models
        $this->load->model('Term_model');
        $this->load->model('Assessment_model'); // Make sure this model exists
        
        // Authentication Check (Optional: ensure user is logged in)
        if ($this->session->userdata('admin_login') != 1) {
            redirect(base_url(), 'refresh');
        }
    }

    /**
     * Main index function to display the marksheet
     */
public function index($exam_id = null, $class_id = null, $subject_id = null, $offset = 0) {
    $active_term = $this->Term_model->get_active_term();
    $page_data['active_term'] = $active_term;
    $page_data['term_status'] = ($active_term) ? $active_term->status : 'closed';

    // Pagination Config
    $this->load->library('pagination');
    $per_page = 10;
    
    // Count rows in MARK table specifically for this Term/Class/Subject
    $count_query = $this->db->get_where('mark', array(
        'exam_id' => $exam_id, 
        'class_id' => $class_id, 
        'subject_id' => $subject_id, 
        'term_id' => $active_term->id
    ));
    $total_rows = $count_query->num_rows();

    $config['base_url']    = base_url() . "assessment/index/$exam_id/$class_id/$subject_id/";
    $config['total_rows']  = $total_rows;
    $config['per_page']    = $per_page;
    $config['uri_segment'] = 6;
    $config['full_tag_open'] = '<ul class="pagination pull-right">';
    $config['full_tag_close'] = '</ul>';
    $config['num_tag_open'] = '<li>';
    $config['num_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="active"><a href="#">';
    $config['cur_tag_close'] = '</a></li>';
    
    $this->pagination->initialize($config);

    // --- SAVE LOGIC ---
    if ($this->input->post('operation') == 'update') {
        // Get the specific marks shown on this page
        $marks_on_page = $this->db->get_where('mark', array(
            'exam_id' => $exam_id, 
            'class_id' => $class_id, 
            'subject_id' => $subject_id, 
            'term_id' => $active_term->id
        ), $per_page, $offset)->result_array();

        foreach ($marks_on_page as $row) {
            $m_id = $row['mark_id']; // Using mark_id directly
            $update_data = array(
                'class_score1' => $this->input->post('class_score1_' . $m_id),
                'class_score2' => $this->input->post('class_score2_' . $m_id),
                'class_score3' => $this->input->post('class_score3_' . $m_id),
                'exam_score'   => $this->input->post('exam_score_' . $m_id),
                'comment'      => $this->input->post('comment_' . $m_id)
            );
            $this->db->where('mark_id', $m_id);
            $this->db->update('mark', $update_data);
        }
        $this->session->set_flashdata('flash_message', 'Marks Synced to Database');
        redirect(current_url(), 'refresh');
    }

    // Fetch the marks (joining student table to get names)
    $this->db->select('mark.*, student.sname, student.mname, student.lname');
    $this->db->from('mark');
    $this->db->join('student', 'student.student_id = mark.student_id');
    $this->db->where([
        'mark.exam_id' => $exam_id,
        'mark.class_id' => $class_id,
        'mark.subject_id' => $subject_id,
        'mark.term_id' => $active_term->id
    ]);
    $this->db->limit($per_page, $offset);
    $page_data['marks'] = $this->db->get()->result_array();

    $page_data['exam_id'] = $exam_id;
    $page_data['class_id'] = $class_id;
    $page_data['subject_id'] = $subject_id;
    $page_data['page_name'] = 'enter_marks';
    $page_data['page_title'] = 'Term Assessment';
    $this->load->view('backend/index', $page_data);
}
    /**
     * Handles the filter form submission
     */
    public function filter() {
        $exam_id    = $this->input->post('exam_id');
        $class_id   = $this->input->post('class_id');
        $subject_id = $this->input->post('subject_id');
        
        if ($exam_id != "" && $class_id != "" && $subject_id != "") {
            redirect(base_url() . 'assessment/index/' . $exam_id . '/' . $class_id . '/' . $subject_id, 'refresh');
        } else {
            $this->session->set_flashdata('error_message', get_phrase('please_select_all_fields'));
            redirect(base_url() . 'assessment/index', 'refresh');
        }
    }
}