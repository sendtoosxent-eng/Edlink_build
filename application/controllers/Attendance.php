<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Attendance extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Attendance_model');
        $this->load->model('Class_model');
        $this->load->library('session');
    }

    // =============================
    // LOAD WEEKLY GRAPH PAGE
    // =============================
    public function weekly_graph() {
    if ($this->session->userdata('admin_login') != 1) {
        redirect(base_url(), 'refresh');
    }

    $class_id = $this->input->get('class_id'); // optional filter

    $data['classes'] = $this->Class_model->get_all_classes();
    $data['attendance_week'] = $this->Attendance_model->get_weekly_attendance($class_id);

    $data['page_name']  = 'attendance_chart';
    $data['page_title'] = get_phrase('Weekly Attendance Chart');

    $this->load->view('backend/index', $data);
}
    // =============================
    // AJAX METHOD FOR CHART FILTER
    // =============================
  public function get_attendance_chart() {
    $class_id = $this->input->get('class_id');

    if ($class_id) {
        $attendance = $this->Attendance_model->get_by_class($class_id);
    } else {
        $attendance = $this->Attendance_model->get_all();
    }

    echo json_encode($attendance);
}

}