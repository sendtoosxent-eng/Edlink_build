<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Timetable extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Ensure the user is logged in as an admin
        if ($this->session->userdata('admin_login') != 1) {
            redirect(base_url(), 'refresh');
        }
    }

    // Main entry point: index.php/timetable/timetable_view
    public function timetable_view($param1 = '', $param2 = '') {
        
        // --- HANDLE CREATE ACTION ---
        if ($param1 == 'create') {
            $data['class_id']   = $this->input->post('class_id');
            $data['subject_id'] = $this->input->post('subject_id');
            $data['day']        = $this->input->post('day');
            $data['time_start'] = $this->input->post('time_start');
            $data['time_end']   = $this->input->post('time_end');
            $data['room_id']    = $this->input->post('room_id');
            
            if ($this->session->userdata('school_id') != null) {
                $data['school_id'] = $this->session->userdata('school_id');
            }

            $this->db->insert('class_routine', $data);
            $this->session->set_flashdata('flash_message', 'Routine Slot Created Successfully');
            redirect(base_url() . 'index.php/timetable/timetable_view', 'refresh');
        }

        // --- HANDLE DELETE ACTION ---
        if ($param1 == 'delete') {
            $this->db->where('class_routine_id', $param2);
            $this->db->delete('class_routine');
            $this->session->set_flashdata('flash_message', 'Routine Slot Deleted');
            redirect(base_url() . 'index.php/timetable/timetable_view', 'refresh');
        }

        // Pass layout data to your master view wrapper
        $page_data['page_name']  = 'class_routine';
        $page_data['page_title'] = 'Manage Class Routines';
        
        // Force errors to display on screen if something crashes instantly
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $this->load->view('backend/index', $page_data);
    }
}