<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Student_model extends CI_Model { 
	
	function __construct()
    {
        parent::__construct();
    }



    // The function below insert into student house //
    function createStudentHouse(){

        $page_data = array(
            'name'          => html_escape($this->input->post('name')),
            'description'      => html_escape($this->input->post('description'))
	    );

        $this->db->insert('house', $page_data);
    }

// The function below update student house //
    function updateStudentHouse($param2){
        $page_data = array(
            'name'         => html_escape($this->input->post('name')),
            'description'  => html_escape($this->input->post('description'))
	    );

        $this->db->where('house_id', $param2);
        $this->db->update('house', $page_data);
    }

    // The function below delete from student house table //
    function deleteStudentHouse($param2){
        $this->db->where('house_id', $param2);
        $this->db->delete('house');
    }



    // The function below insert into student category //
    function createstudentCategory(){

        $page_data = array(
            'name'        => html_escape($this->input->post('name')),
            'description' => html_escape($this->input->post('description'))
	    );
        $this->db->insert('student_category', $page_data);
    }

// The function below update student category //
    function updatestudentCategory($param2){
        $page_data = array(
            'name'        => html_escape($this->input->post('name')),
            'description' => html_escape($this->input->post('description'))
	    );

        $this->db->where('student_category_id', $param2);
        $this->db->update('student_category', $page_data);
    }

    // The function below delete from student category table //
    function deletestudentCategory($param2){
        $this->db->where('student_category_id', $param2);
        $this->db->delete('student_category');
    }




    //  the function below insert into student table
    function createNewStudent(){

        $page_data = array(
            'sname'          => html_escape($this->input->post('sname')),
            'mname'          => html_escape($this->input->post('mname')),
            'lname'          => html_escape($this->input->post('lname')),
            'birthday'      => html_escape($this->input->post('birthday')),
            'age'           => html_escape($this->input->post('age')),
            'place_birth'   => html_escape($this->input->post('place_birth')),
            'sex'           => html_escape($this->input->post('sex')),
            'm_tongue'      => html_escape($this->input->post('m_tongue')),
            'religion'      => html_escape($this->input->post('religion')),
            'blood_group'   => html_escape($this->input->post('blood_group')),
            'address'       => html_escape($this->input->post('address')),
            'city'          => html_escape($this->input->post('city')),
            'state'         => html_escape($this->input->post('state')),
            'nationality'   => html_escape($this->input->post('nationality')),
            'phone'         => html_escape($this->input->post('phone')),
            'email'         => html_escape($this->input->post('email')),
            'ps_attended'   => html_escape($this->input->post('ps_attended')),
            'ps_address'    => html_escape($this->input->post('ps_address')),
            'ps_purpose'    => html_escape($this->input->post('ps_purpose')),
            'class_study'   => html_escape($this->input->post('class_study')),
            'date_of_leaving' => html_escape($this->input->post('date_of_leaving')),
            'am_date'         => html_escape($this->input->post('am_date')),
            'tran_cert'       => html_escape($this->input->post('tran_cert')),
            'dob_cert'        => html_escape($this->input->post('dob_cert')),
            'mark_join'        => html_escape($this->input->post('mark_join')),
            'physical_h'      => html_escape($this->input->post('physical_h')),
            'password'        => sha1($this->input->post('password')),
            'class_id'        => html_escape($this->input->post('class_id')),
            'section_id'      => html_escape($this->input->post('section_id')),
            'parent_id'       => html_escape($this->input->post('parent_id')),
            'roll'            => html_escape($this->input->post('roll')),
            'transport_id'    => html_escape($this->input->post('transport_id')),
            'dormitory_id'    => html_escape($this->input->post('dormitory_id')),
            'house_id'        => html_escape($this->input->post('house_id')),
            'student_category_id' => html_escape($this->input->post('student_category_id')),
            'club_id'             => html_escape($this->input->post('club_id')),
            'session'             => html_escape($this->input->post('session'))
        );
        
  
    $this->db->insert('student', $page_data);
    $student_id = $this->db->insert_id();
    move_uploaded_file($_FILES['userfile']['tmp_name'], 'uploads/student_image/' . $student_id . '.jpg');			// image with user ID

    }


    //the function below update student
    function updateNewStudent($param2){
        $page_data = array(
            'sname'          => html_escape($this->input->post('sname')),
            'mname'          => html_escape($this->input->post('mname')),
            'lname'          => html_escape($this->input->post('lname')),
            'birthday'      => html_escape($this->input->post('birthday')),
            'age'           => html_escape($this->input->post('age')),
            'place_birth'   => html_escape($this->input->post('place_birth')),
            'sex'           => html_escape($this->input->post('sex')),
            'm_tongue'      => html_escape($this->input->post('m_tongue')),
            'religion'      => html_escape($this->input->post('religion')),
            'blood_group'   => html_escape($this->input->post('blood_group')),
            'address'       => html_escape($this->input->post('address')),
            'city'          => html_escape($this->input->post('city')),
            'state'         => html_escape($this->input->post('state')),
            'nationality'   => html_escape($this->input->post('nationality')),
            'phone'         => html_escape($this->input->post('phone')),
            'email'         => html_escape($this->input->post('email')),
            'ps_attended'   => html_escape($this->input->post('ps_attended')),
            'ps_address'    => html_escape($this->input->post('ps_address')),
            'ps_purpose'    => html_escape($this->input->post('ps_purpose')),
            'class_study'   => html_escape($this->input->post('class_study')),
            'date_of_leaving' => html_escape($this->input->post('date_of_leaving')),
            'am_date'         => html_escape($this->input->post('am_date')),
            'tran_cert'       => html_escape($this->input->post('tran_cert')),
            'dob_cert'        => html_escape($this->input->post('dob_cert')),
            'mark_join'        => html_escape($this->input->post('mark_join')),
            'physical_h'      => html_escape($this->input->post('physical_h')),
            'class_id'        => html_escape($this->input->post('class_id')),
            'section_id'      => html_escape($this->input->post('section_id')),
            'parent_id'       => html_escape($this->input->post('parent_id')),
            'transport_id'    => html_escape($this->input->post('transport_id')),
            'dormitory_id'    => html_escape($this->input->post('dormitory_id')),
            'house_id'        => html_escape($this->input->post('house_id')),
            'student_category_id' => html_escape($this->input->post('student_category_id')),
            'club_id'             => html_escape($this->input->post('club_id')),
            'enrollment_status'   => html_escape($this->input->post('enrollment_status'))
	    );
        $this->db->where('student_id', $param2);
        $this->db->update('student', $page_data);
        move_uploaded_file($_FILES['userfile']['tmp_name'], 'uploads/student_image/' . $param2 . '.jpg');

    }

    // the function below deletes from student table
    function deleteNewStudent($param2){
        $this->db->where('student_id', $param2);
        $this->db->delete('student');
    }

	// Import students from an array (e.g., parsed CSV rows)
function importStudents($studentsData = array()) {
    if (empty($studentsData)) {
        return false; // nothing to import
    }

    $inserted = 0;
    foreach ($studentsData as $row) {
        // Basic validation: skip if mandatory fields missing
        if (empty($row['sname']) || empty($row['lname']) || empty($row['class_id'])) {
            continue;
        }

        $page_data = array(
            'sname'          => html_escape($row['sname']),
            'mname'          => html_escape($row['mname']),
            'lname'          => html_escape($row['lname']),
            'birthday'       => html_escape($row['birthday']),
            'age'            => html_escape($row['age']),
            'place_birth'    => html_escape($row['place_birth']),
            'sex'            => html_escape($row['sex']),
            'm_tongue'       => html_escape($row['m_tongue']),
            'religion'       => html_escape($row['religion']),
            'blood_group'    => html_escape($row['blood_group']),
            'address'        => html_escape($row['address']),
            'city'           => html_escape($row['city']),
            'state'          => html_escape($row['state']),
            'nationality'    => html_escape($row['nationality']),
            'phone'          => html_escape($row['phone']),
            'email'          => html_escape($row['email']),
            'ps_attended'    => html_escape($row['ps_attended']),
            'ps_address'     => html_escape($row['ps_address']),
            'ps_purpose'     => html_escape($row['ps_purpose']),
            'class_study'    => html_escape($row['class_study']),
            'date_of_leaving'=> html_escape($row['date_of_leaving']),
            'am_date'        => html_escape($row['am_date']),
            'tran_cert'      => html_escape($row['tran_cert']),
            'dob_cert'       => html_escape($row['dob_cert']),
            'mark_join'      => html_escape($row['mark_join']),
            'physical_h'     => html_escape($row['physical_h']),
            'password'       => sha1($row['password']), // hash password
            'class_id'       => html_escape($row['class_id']),
            'section_id'     => html_escape($row['section_id']),
            'parent_id'      => html_escape($row['parent_id']),
            'roll'           => html_escape($row['roll']),
            'transport_id'   => html_escape($row['transport_id']),
            'dormitory_id'   => html_escape($row['dormitory_id']),
            'house_id'       => html_escape($row['house_id']),
            'student_category_id' => html_escape($row['student_category_id']),
            'club_id'        => html_escape($row['club_id']),
            'session'        => html_escape($row['session'])
        );

        $this->db->insert('student', $page_data);
        if ($this->db->affected_rows() > 0) {
            $inserted++;
        }
    }

    return $inserted; // number of successfully imported students
}


	
	
}

