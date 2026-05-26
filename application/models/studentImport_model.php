<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class StudentImport_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function importStudents($studentsData = []) {
        if (empty($studentsData)) return 0;

        $inserted = 0;
        foreach ($studentsData as $row) {
            if (empty($row['sname']) || empty($row['lname']) || empty($row['class_id'])) {
                continue; // skip invalid rows
            }

            $page_data = [
                'sname'       => html_escape($row['sname']),
                'mname'       => html_escape($row['mname']),
                'lname'       => html_escape($row['lname']),
                'birthday'    => html_escape($row['birthday']),
                'age'         => html_escape($row['age']),
                'place_birth' => html_escape($row['place_birth']),
                'sex'         => html_escape($row['sex']),
                'class_id'    => html_escape($row['class_id']),
                'section_id'  => html_escape($row['section_id']),
                'parent_id'   => html_escape($row['parent_id']),
                'roll'        => html_escape($row['roll']),
                'email'       => html_escape($row['email']),
                'phone'       => html_escape($row['phone']),
                'password'    => sha1($row['password']),
                'session'     => html_escape($row['session']),
                'student_category_id' => html_escape($row['student_category_id'])
            ];

            $this->db->insert('student', $page_data);
            if ($this->db->affected_rows() > 0) {
                $inserted++;
            }
        }
        return $inserted;
    }
}