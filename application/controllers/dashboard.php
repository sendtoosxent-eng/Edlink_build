 <?php class Dashboard extends CI_Controller {

public function index() {
    $class_id = $this->input->get('class_id'); // filter from dropdown
    $this->load->model('Attendance_model');
    $this->load->model('Class_model');

    $data['attendance_week'] = $this->Attendance_model->get_weekly_attendance($class_id);
    $data['classes'] = $this->Class_model->get_all_classes();
    $data['class_id'] = $class_id;

    $this->load->view('dashboard/index', $data);
}

}

?> 