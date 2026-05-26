<style>
/* Timetable Dashboard Elements */
.tt-wrapper {
    background: #ffffff;
    border: 1px solid #eef2f5;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
}

.tt-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f1f5f9;
}

/* Day Row Tracks */
.tt-day-strip {
    display: grid;
    grid-template-columns: 140px 1fr;
    border-bottom: 1px solid #f8fafc;
    align-items: stretch;
}

.tt-day-label {
    background: #f8fafc;
    color: #334155;
    font-weight: 700;
    font-size: 13px;
    display: flex;
    align-items: center;
    padding: 16px;
    border-right: 1px solid #edf2f7;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Grid Cards Track flow */
.tt-lessons-track {
    display: flex;
    gap: 12px;
    padding: 12px;
    overflow-x: auto;
    background: #ffffff;
}

.tt-lesson-card {
    min-width: 180px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #3b82f6; /* Accent color indicator */
    border-radius: 8px;
    padding: 12px;
    position: relative;
    transition: transform 0.15s, box-shadow 0.15s;
}

.tt-lesson-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
}

.tt-time {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.tt-subject {
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 2px;
}

.tt-teacher {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}
</style>

<div class="row">
    <div class="col-md-12">
        <div class="tt-wrapper">
            
            <div class="tt-header">
                <div>
                    <h3 style="margin:0 0 4px 0; font-weight:700; color:#1e293b;">
                        <i class="entypo-calendar" style="color:#3b82f6;"></i> Master Class Timetable
                    </h3>
                    <p style="margin:0; color:#64748b; font-size:13px;">
                        Allocated lesson tracks grouped by working days.
                    </p>
                </div>
                <div>
                    <button class="btn btn-default" style="border-radius:8px; font-weight:600; font-size:13px;">
                        <i class="entypo-print"></i> Print Schedule
                    </button>
                </div>
            </div>

            <!-- TIMETABLE WEEKLY GRID CONTAINER -->
            <div style="border: 1px solid #edf2f7; border-radius: 12px; overflow: hidden;">
                <?php 
                $days_of_week = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                foreach($days_of_week as $current_day): 
                ?>
                <div class="tt-day-strip">
                    
                    <!-- Left Strip Column: Day Label -->
                    <div class="tt-day-label">
                        <?php echo $current_day; ?>
                    </div>
                    
                    <!-- Right Strip Column: Horizontal Scroll of Registered Lessons -->
                    <div class="tt-lessons-track">
                        <?php
                        // CodeIgniter query payload mapping tables dynamically
                        $this->db->select('cr.*, s.name as subject_name, t.name as teacher_name');
                        $this->db->from('class_routine cr');
                        $this->db->join('teacher_map tm', 'tm.map_id = cr.map_id');
                        $this->db->join('subject s', 's.subject_id = tm.subject_id');
                        $this->db->join('teacher t', 't.teacher_id = tm.teacher_id');
                        $this->db->where('tm.class_id', $class_id);
                        $this->db->where('cr.day', $current_day);
                        $this->db->order_by('cr.time_start', 'ASC');
                        $lessons = $this->db->get()->result_array();

                        if(!empty($lessons)):
                            foreach($lessons as $lesson):
                                // Format time output to match clean human readability
                                $start = date("g:i A", strtotime($lesson['time_start']));
                                $end   = date("g:i A", strtotime($lesson['time_end']));
                        ?>
                            <div class="tt-lesson-card">
                                <div class="tt-time">
                                    <i class="entypo-clock"></i> <?php echo $start; ?> - <?php echo $end; ?>
                                </div>
                                <div class="tt-subject">
                                    <?php echo $lesson['subject_name']; ?>
                                </div>
                                <div class="tt-teacher">
                                    by <?php echo $lesson['teacher_name']; ?>
                                </div>
                            </div>
                        <?php 
                            endforeach; 
                        else:
                        ?>
                            <span class="text-muted" style="font-size:12px; margin:auto 12px; font-style:italic;">
                                No classes slotted for this day.
                            </span>
                        <?php endif; ?>
                    </div>

                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>