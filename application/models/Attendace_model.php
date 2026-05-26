<?php
class Attendance_model extends CI_Model {

    public function get_weekly_attendance($class_id = null)
    {
        $start_date = date('Y-m-d', strtotime('-6 days'));
        $end_date   = date('Y-m-d');

        // Get attendance grouped by date + status
        $this->db->select('attendance.date, attendance.status, COUNT(*) as total')
                 ->from('attendance')
                 ->join('students', 'attendance.student_id = students.student_id')
                 ->where('attendance.date >=', $start_date)
                 ->where('attendance.date <=', $end_date);

        if (!empty($class_id)) {
            $this->db->where('students.class_id', $class_id);
        }

        $this->db->group_by(['attendance.date', 'attendance.status'])
                 ->order_by('attendance.date', 'ASC');

        $results = $this->db->get()->result();

        // Prepare structured output
        $data = [];

        foreach ($results as $row) {

            $day_name = date('l', strtotime($row->date)); // Monday, Tuesday...

            if (!isset($data[$day_name])) {
                $data[$day_name] = [
                    'day' => $day_name,
                    'present' => 0,
                    'absent' => 0
                ];
            }

            if ($row->status == 1) {
                $data[$day_name]['present'] = (int)$row->total;
            } else {
                $data[$day_name]['absent'] = (int)$row->total;
            }
        }

        return array_values($data);
    }

}