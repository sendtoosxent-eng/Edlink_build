<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Promotion_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_classes() {
        return $this->db->get('class')->result_array();
    }

    public function get_sections() {
        return $this->db->get('section')->result_array();
    }

    // Fetch students in a class with their average marks calculated from mark table
    public function get_students_with_average($class_id) {
        $this->db->select('s.student_id, s.sname, s.lname, s.class_id, s.section_id,
            AVG((m.class_score1 + m.class_score2 + m.class_score3 + m.exam_score)/4) AS average_mark');
        $this->db->from('student s');
        $this->db->join('mark m', 'm.student_id = s.student_id AND m.class_id = s.class_id', 'left');
        $this->db->where('s.class_id', $class_id);
        $this->db->group_by('s.student_id');
        return $this->db->get()->result_array();
    }

    // Promote students based on calculated average
    public function promote_by_average($class_id, $new_class_id, $new_section_id, $threshold) {
        $students = $this->get_students_with_average($class_id);

        $count_promoted = 0;
        $count_repeated = 0;

        foreach ($students as $s) {
            $avg = isset($s['average_mark']) ? (float)$s['average_mark'] : 0;

            if ($avg >= $threshold) {
                // Update student record
                $this->db->where('student_id', $s['student_id']);
                $this->db->update('student', [
                    'class_id'         => $new_class_id,
                    'section_id'       => $new_section_id,
                    'promotion_status' => 'Promoted'
                ]);

                // Insert into promotion_history
                $this->db->insert('promotion_history', [
                    'student_id'      => $s['student_id'],
                    'from_class_id'   => $s['class_id'],
                    'to_class_id'     => $new_class_id,
                    'from_section_id' => $s['section_id'],
                    'to_section_id'   => $new_section_id,
                    'status'          => 'Promoted',
                    'promoted_on'     => date('Y-m-d')
                ]);

                $count_promoted++;
            } else {
                // Mark as repeated
                $this->db->where('student_id', $s['student_id']);
                $this->db->update('student', ['promotion_status' => 'Repeated']);

                // Insert into promotion_history
                $this->db->insert('promotion_history', [
                    'student_id'      => $s['student_id'],
                    'from_class_id'   => $s['class_id'],
                    'to_class_id'     => $s['class_id'], // stays in same class
                    'from_section_id' => $s['section_id'],
                    'to_section_id'   => $s['section_id'],
                    'status'          => 'Repeated',
                    'promoted_on'     => date('Y-m-d')
                ]);

                $count_repeated++;
            }
        }

        return [
            'promoted' => $count_promoted,
            'repeated' => $count_repeated
        ];
    }
}