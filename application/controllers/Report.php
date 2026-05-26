<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Report extends CI_Controller {

    function __construct() {
        parent::__construct();
        		$this->load->database();
        		$this->load->library('session');
                 $this->load->model('Report_model');
                 $this->load->library('pagination');					//Load library for session
    }


    function studentPaymentReport ($param1 = null, $param2 = null, $param3 = null){

    $page_data['page_name']     = 'studentPaymentReport';
    $page_data['page_title']    = get_phrase('Payment Report');
    $this->load->view('backend/index', $page_data);

    }


    function classAttendanceReport($class_id = NULL, $section_id = NULL, $month = NULL, $year = NULL) {
        
        $active_sms_gateway = $this->db->get_where('sms_settings', array('type' => 'active_sms_gateway'))->row()->info;
        
        
        if ($_POST) {
            redirect(base_url() . 'admin/classAttendanceReport/' . $class_id . '/' . $section_id . '/' . $month . '/' . $year, 'refresh');
        }
        
        $classes = $this->db->get('class')->result_array();
        foreach ($classes as $key => $class) {
            if (isset($class_id) && $class_id == $class['class_id'])
                $class_name = $class['name'];
            }
                    
        $sections = $this->db->get('section')->result_array();
            foreach ($sections as $key => $section) {
                if (isset($section_id) && $section_id == $section['section_id'])
                    $section_name = $section['name'];
        }
        
        $page_data['month'] = $month;
        $page_data['year'] = $year;
        $page_data['class_id'] = $class_id;
        $page_data['section_id'] = $section_id;
        $page_data['page_name'] = 'attendance_report';
        $page_data['page_title'] = "Attendance Report:" . $class_name . " : Section " . $section_name;
        $this->load->view('backend/index', $page_data);
    }




    /***********  The function below manages school marks ***********************/
    function examMarkReport ($exam_id = null, $class_id = null, $student_id = null){

        if($this->input->post('operation') == 'selection'){

            $page_data['exam_id']       =  $this->input->post('exam_id'); 
            $page_data['class_id']      =  $this->input->post('class_id');
            $page_data['student_id']    =  $this->input->post('student_id');

            if($page_data['exam_id'] > 0 && $page_data['class_id'] > 0 && $page_data['student_id'] > 0){

                redirect(base_url(). 'report/examMarkReport/'. $page_data['exam_id'] .'/' . $page_data['class_id'] . '/' . $page_data['student_id'], 'refresh');
            }
            else{
                $this->session->set_flashdata('error_message', get_phrase('Pleasen select something'));
                redirect(base_url(). 'report/examMarkReport', 'refresh');
            }
        }
    $page_data['exam_id']       =   $exam_id;
    $page_data['class_id']      =   $class_id;
    $page_data['student_id']    =   $student_id;
    $page_data['subject_id']   =    $subject_id;
    $page_data['page_name']     =   'examMarkReport';
    $page_data['page_title']    = get_phrase('Student Marks');
    $this->load->view('backend/index', $page_data);
}
/***********  The function that manages school marks ends here ***********************/
/**********function to promote students here */
public function promote_students($class_id) {
    // Get all students in the class
    $students = $this->db->get_where('student', ['class_id' => $class_id])->result_array();

    foreach ($students as $student) {
        // Fetch marks for this student
        $marks = $this->db->get_where('marks', ['student_id' => $student['student_id']])->result_array();

        $grand_total = 0;
        $subject_count = count($marks);

        foreach ($marks as $mark) {
            $total = $mark['class_score1'] + $mark['class_score2'] + $mark['class_score3'] + $mark['exam_score'];
            $grand_total += $total;
        }

        $average = round($grand_total / $subject_count, 2);

        // Promotion rule: average >= 50 → promote
        if ($average >= 50) {
            $next_class_id = $student['class_id'] + 1; // simple increment, adjust if you have class mapping
            $this->db->where('student_id', $student['student_id']);
            $this->db->update('student', ['class_id' => $next_class_id]);

            echo "Promoted: " . $student['name'] . " to class " . $next_class_id . "<br>";
        } else {
            echo "Not Promoted: " . $student['name'] . " (Average: $average)<br>";
        }
    }
    
}

  public function student_report($offset = 0) {
    if ($this->session->userdata('admin_login') != 1) redirect(base_url(), 'refresh');

    //  Collect filters
    $filters = array(
        'class_id'   => $this->input->post('class_id'),
        'section_id' => $this->input->post('section_id'),
        'gender'     => $this->input->post('gender'),
        'residence'  => $this->input->post('residence'),
        'status'     => $this->input->post('status'),
        'house_id'   => $this->input->post('house_id')
    );

    // =========================
    //  PAGINATION
    // =========================
    $limit = 20;

    $total_rows = $this->Report_model->get_student_count($filters);

    $config['base_url']    = base_url() . 'index.php/report/student_report';
    $config['total_rows']  = $total_rows;
    $config['per_page']    = $limit;
    $config['uri_segment'] = 3;

    //  Pagination Styling (boxed)
    $config['full_tag_open'] = '<ul class="pagination custom-pagination">';
    $config['full_tag_close'] = '</ul>';

    $config['num_tag_open'] = '<li>';
    $config['num_tag_close'] = '</li>';

    $config['cur_tag_open'] = '<li class="active"><span>';
    $config['cur_tag_close'] = '</span></li>';

    $config['next_tag_open'] = '<li>';
    $config['next_tag_close'] = '</li>';

    $config['prev_tag_open'] = '<li>';
    $config['prev_tag_close'] = '</li>';

    $config['first_tag_open'] = '<li>';
    $config['first_tag_close'] = '</li>';

    $config['last_tag_open'] = '<li>';
    $config['last_tag_close'] = '</li>';

    $this->pagination->initialize($config);

    // =========================
    //  MAIN DATA (paginated)
    // =========================
    $data['students'] = $this->Report_model->get_filtered_students($filters, $limit, $offset);

    // =========================
    //  TOTALS (FULL FILTERED DATA — NO LIMIT)
    // =========================
    $totals = $this->Report_model->get_students_totals($filters);

    $data['total_students'] = $totals['total_students'];
    $data['total_balance']  = $totals['total_balance'];

    // =========================
    //  SYSTEM INFO
    // =========================
    $data['system_name']  = $this->db->get_where('settings', array('type' => 'system_name'))->row()->description;
    $data['system_phone'] = $this->db->get_where('settings', array('type' => 'phone'))->row()->description;
    $data['address']      = $this->db->get_where('settings', array('type' => 'address'))->row()->description;

    $data['page_name']  = 'student_report';
    $data['page_title'] = 'Advanced Student Report';

    $this->load->view('backend/index', $data);
}

    // 1. Daily Collection Report
    public function daily_collection($offset = 0) {
    if ($this->session->userdata('admin_login') != 1) redirect(base_url(), 'refresh');

    // Capture the date from POST, default to today
    $date = $this->input->post('date');
    if (!$date) {
        $date = date('Y-m-d');
    }

    $config['base_url']    = base_url() . 'index.php/report/daily_collection';
    $config['total_rows']  = $this->Report_model->count_daily_collections($date);
    $config['per_page']    = 20;
    $config['uri_segment'] = 3;
    $this->pagination->initialize($config);

    // Explicitly pass the date to the model
    $data['collections']   = $this->Report_model->get_daily_collections($date, 20, $offset);
    $data['selected_date'] = $date;
    
    $data['page_name']     = 'daily_collection';
    $data['page_title']    = 'Daily Fees Collection';
    $this->load->view('backend/index', $data);
}

    // 2. Subject Performance Report
    public function subject_performance($offset = 0) {
        $subject_id = $this->input->post('subject_id');
        
        $data['subjects'] = $this->db->get('subject')->result_array();
        $data['performance'] = $subject_id ? $this->Report_model->get_subject_performance($subject_id, 20, $offset) : [];
        
        $data['page_name'] = 'subject_performance';
        $data['page_title'] = 'Subject Performance Report';
        $this->load->view('backend/index', $data);
    }

    // 3. Export Daily Collection to Excel
    public function export_daily_excel($date) {
        $data = $this->Report_model->get_daily_collections($date, 1000, 0);
        header("Content-type: application/octet-stream");
        header("Content-Disposition: attachment; filename=Daily_Collection_".$date.".xls");
        echo "Receipt ID\tStudent Name\tClass\tMethod\tAmount\n";
        foreach($data as $row) {
            echo $row['payment_id']."\t".$row['sname']." ".$row['lname']."\t".$row['class_name']."\t".$row['method']."\t".$row['amount']."\n";
        }
    }
    /**
     * URL Path: base_url()index.php/report/bulk_print/{class_id}/{term_id}/{report_type}
     * Report Types: 'mid' or 'end'
     */
    public function bulk_print($class_id = '', $term_id = '', $report_type = 'end') {
        
        // 1. SAFE FALLBACK: If term_id is empty or missing, find the currently 'open' term automatically
        if (empty($term_id) || $term_id == 'undefined') {
            $open_term = $this->db->get_where('academic_terms', array('status' => 'open'))->row();
            $term_id = $open_term ? $open_term->id : 1; 
        }

        // 2. Fetch Class Details
        $data['class_details'] = $this->db->get_where('class', array('class_id' => $class_id))->row();
        
        // 3. MATCHED TO YOUR SCHEMA: Table 'academic_terms' and key 'id'
        $data['active_term']   = $this->db->get_where('academic_terms', array('id' => $term_id))->row();
        $data['report_type']   = $report_type;

        if (empty($data['class_details'])) {
            die("Invalid Class context provided.");
        }

        // 4. Query all students registered in this class target array
        $this->db->order_by('sname', 'ASC');
        $students = $this->db->get_where('student', array('class_id' => $class_id))->result_array();
        
        $report_batch = array();

        // 5. Loop through every single student to compile their subject performance matrix
        foreach ($students as $student) {
            
            // NOTE: Ensure that the 'term_id' column inside your 'mark' table stores the matching ID values
            $mark_query = "SELECT m.*, sub.name AS subject_name, sub.code AS subject_code 
                           FROM mark m
                           JOIN subject sub ON m.subject_id = sub.subject_id
                           WHERE m.student_id = ? AND m.class_id = ? AND m.term_id = ?";
            
            $marks_records = $this->db->query($mark_query, array($student['student_id'], $class_id, $term_id))->result_array();
            
            $compiled_subjects = array();
            
            foreach ($marks_records as $m) {
                // Determine layout calculation models dynamically based on type parameters
                if ($report_type == 'mid') {
                    $final_score = $m['class_score1'] + $m['class_score2'] + $m['class_score3'];
                } else {
                    $ca_avg = ($m['class_score1'] + $m['class_score2'] + $m['class_score3']);
                    $final_score = $ca_avg + $m['exam_score'];
                }

                $grade_data = $this->calculate_grade_scale($final_score);

                $compiled_subjects[] = array(
                    'subject_name' => $m['subject_name'],
                    'subject_code' => $m['subject_code'],
                    'c1'           => $m['class_score1'],
                    'c2'           => $m['class_score2'],
                    'c3'           => $m['class_score3'],
                    'exam'         => $m['exam_score'],
                    'total'        => $final_score,
                    'grade'        => $grade_data['letter'],
                    'remark'       => $grade_data['remark'],
                    'comment'      => $m['comment']
                );
            }

            $report_batch[] = array(
                'student_profile' => $student,
                'academic_scores' => $compiled_subjects
            );
        }

        $data['payload'] = $report_batch;

        // Load the print sheet layout natively
        $this->load->view('backend/admin/printable_report_card', $data);
    }
}

	

