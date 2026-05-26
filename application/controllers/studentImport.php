<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class StudentImport extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session','upload']);
        $this->load->model('StudentImport_model');
    }

    // Show the upload form
    public function index() {
        if ($this->session->userdata('admin_login') != 1) {
            redirect(base_url(), 'refresh');
        }
        $page_data['page_name']  = 'import_students';
        $page_data['page_title'] = get_phrase('Import Students');
        $this->load->view('backend/index', $page_data);
    }

    // Handle CSV upload and import
    public function upload() {
        if ($this->session->userdata('admin_login') != 1) {
            redirect(base_url(), 'refresh');
        }

        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'csv';   //  only CSV
        $config['max_size']      = 2048;    // 2 MB

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('students_csv')) {
            $this->session->set_flashdata('error_message', $this->upload->display_errors());
            redirect(base_url().'studentimport', 'refresh');
        } else {
            $file_data = $this->upload->data();
            $file_path = $file_data['full_path'];

            $rows = [];
            if (($handle = fopen($file_path, "r")) !== FALSE) {
                fgetcsv($handle); // skip header row
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    $rows[] = [
                        'sname'       => $data[0],
                        'mname'       => $data[1],
                        'lname'       => $data[2],
                        'birthday'    => $data[3],
                        'age'         => $data[4],
                        'place_birth' => $data[5],
                        'sex'         => $data[6],
                        'class_id'    => $data[7],
                        'section_id'  => $data[8],
                        'parent_id'   => $data[9],
                        'roll'        => $data[10],
                        'email'       => $data[11],
                        'phone'       => $data[12],
                        'password'    => $data[13],
                        'session'     => $data[14],
                        'student_category_id' => $data[15]
                    ];
                }
                fclose($handle);
            }

            $count = $this->StudentImport_model->importStudents($rows);
            $this->session->set_flashdata('flash_message', $count." students imported successfully.");
            redirect(base_url().'studentimport', 'refresh');
        }
    }
}