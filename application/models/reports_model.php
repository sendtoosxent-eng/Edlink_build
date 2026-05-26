<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Report_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Average per class
    public function get_class_averages() {
        $sql = "SELECT c.name AS class_name,
                       AVG((m.class_score1 + m.class_score2 + m.class_score3 + m.exam_score)/4) AS avg_score
                FROM mark m
                JOIN class c ON m.class_id = c.class_id
                GROUP BY c.class_id";
        return $this->db->query($sql)->result_array();
    }

    // Top 10 students
    public function get_top_students() {
        $sql = "SELECT s.student_id, s.sname, s.lname,
                       AVG((m.class_score1 + m.class_score2 + m.class_score3 + m.exam_score)/4) AS avg_score
                FROM student s
                JOIN mark m ON m.student_id = s.student_id
                GROUP BY s.student_id
                ORDER BY avg_score DESC
                LIMIT 10";
        return $this->db->query($sql)->result_array();
    }

    // Bottom 10 students
    public function get_bottom_students() {
        $sql = "SELECT s.student_id, s.sname, s.lname,
                       AVG((m.class_score1 + m.class_score2 + m.class_score3 + m.exam_score)/4) AS avg_score
                FROM student s
                JOIN mark m ON m.student_id = s.student_id
                GROUP BY s.student_id
                ORDER BY avg_score ASC
                LIMIT 10";
        return $this->db->query($sql)->result_array();
    }

    // Promotion summary
    public function get_promotion_summary() {
        $sql = "SELECT class_id,
                       SUM(CASE WHEN promotion_status = 'Promoted' THEN 1 ELSE 0 END) AS promoted_count,
                       SUM(CASE WHEN promotion_status = 'Repeated' THEN 1 ELSE 0 END) AS repeated_count
                FROM student
                GROUP BY class_id";
        return $this->db->query($sql)->result_array();
    }

    // Subject difficulty
    public function get_subject_difficulty() {
        $sql = "SELECT sub.name AS subject_name,
                       AVG((m.class_score1 + m.class_score2 + m.class_score3 + m.exam_score)/4) AS avg_score
                FROM mark m
                JOIN subject sub ON m.subject_id = sub.subject_id
                GROUP BY sub.subject_id
                ORDER BY avg_score ASC";
        return $this->db->query($sql)->result_array();
    }
}