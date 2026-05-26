<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Timetable_model extends CI_Model {

    public function get_classes() {
        return $this->db->get('class')->result_array();
    }

    public function get_teacher_mappings_by_class($class_id) {
        $this->db->select('tm.map_id, s.name as subject_name, t.name as teacher_name');
        $this->db->from('teacher_map tm');
        $this->db->join('subject s', 's.subject_id = tm.subject_id');
        $this->db->join('teacher t', 't.teacher_id = tm.teacher_id');
        $this->db->where('tm.class_id', $class_id);
        return $this->db->get()->result_array();
    }

    public function generate_timetable_preview($class_id, $map_ids, $start_time, $end_time, $break_dur, $lunch_dur) {
        $slots = [];
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $map_count = count($map_ids);
        
        if ($map_count == 0) return [];

        $map_index = 0;
        $period_length = 45 * 60; // 45 minutes in seconds

        foreach ($days as $day) {
            $current_time = strtotime($start_time);
            $closing_time = strtotime($end_time);
            $period_counter = 1;

            while ($current_time + $period_length <= $closing_time) {
                
                // Morning Break Time after Period 2
                if ($period_counter == 3 && $break_dur > 0) {
                    $slots[] = [
                        'map_id'     => null,
                        'day'        => $day,
                        'time_start' => date('H:i:s', $current_time),
                        'time_end'   => date('H:i:s', $current_time + ($break_dur * 60)),
                        'is_break'   => true,
                        'label'      => 'BREAK'
                    ];
                    $current_time += ($break_dur * 60);
                }

                // Afternoon Lunch Break after Period 4
                if ($period_counter == 5 && $lunch_dur > 0) {
                    $slots[] = [
                        'map_id'     => null,
                        'day'        => $day,
                        'time_start' => date('H:i:s', $current_time),
                        'time_end'   => date('H:i:s', $current_time + ($lunch_dur * 60)),
                        'is_break'   => true,
                        'label'      => 'LUNCH'
                    ];
                    $current_time += ($lunch_dur * 60);
                }

                if ($current_time + $period_length > $closing_time) {
                    break;
                }

                $assigned_map_id = $map_ids[$map_index % $map_count];

                $slots[] = [
                    'map_id'     => $assigned_map_id,
                    'day'        => $day,
                    'time_start' => date('H:i:s', $current_time),
                    'time_end'   => date('H:i:s', $current_time + $period_length),
                    'is_break'   => false,
                    'label'      => ''
                ];

                $current_time += $period_length;
                $period_counter++;
                $map_index++;
            }
        }

        return $slots;
    }

    public function save_timetable_routine($entries) {
        if (!empty($entries) && is_array($entries)) {
            $first_entry = reset($entries);
            if (isset($first_entry['map_id'])) {
                $sample_map = $this->db->get_where('teacher_map', ['map_id' => $first_entry['map_id']])->row();
                if ($sample_map) {
                    // Clear old schedules for this class before saving the new generation
                    $this->db->where_in('map_id', "SELECT map_id FROM teacher_map WHERE class_id = {$sample_map->class_id}", FALSE);
                    $this->db->delete('class_routine');
                }
            }

            foreach ($entries as $entry) {
                if (!empty($entry['is_break']) || empty($entry['map_id'])) {
                    continue; 
                }

                $data = [
                    'map_id'     => $entry['map_id'],
                    'day'        => $entry['day'],
                    'time_start' => $entry['time_start'],
                    'time_end'   => $entry['time_end']
                ];
                $this->db->insert('class_routine', $data);
            }
        }
    }

    public function get_master_timetable($class_id) {
        $this->db->select('cr.*, s.name as subject_name, t.name as teacher_name, c.name as class_name');
        $this->db->from('class_routine cr');
        $this->db->join('teacher_map tm', 'tm.map_id = cr.map_id');
        $this->db->join('subject s', 's.subject_id = tm.subject_id');
        $this->db->join('teacher t', 't.teacher_id = tm.teacher_id');
        $this->db->join('class c', 'c.class_id = tm.class_id');

        if (!empty($class_id)) {
            $this->db->where('tm.class_id', $class_id);
        }

        $this->db->order_by('cr.time_start', 'ASC');
        return $this->db->get()->result_array();
    }
}