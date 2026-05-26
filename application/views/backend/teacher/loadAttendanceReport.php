<?php if($section_id != null && $month != null && $year != null && $class_id != null): ?>

<?php 
    $class_name   = $this->db->get_where('class', array('class_id' => $class_id))->row()->name;
    $section_name = $this->db->get_where('section', array('section_id' => $section_id))->row()->name;
    
    // Create accurate localized explicit date representations
    $date_context = date_create(($year . "-" . $month . "-01"));
    $formatted_month_year = date_format($date_context, "F, Y");
?>

<div class="row" style="margin-bottom: 25px;">
    <div class="col-sm-12">
        <div style="background: linear-gradient(135deg, #011b42 0%, #0b2b5c 100%); color: #fff; border-radius: 10px; padding: 22px; box-shadow: 0 4px 12px rgba(1,27,66,0.15);">
            <div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
                <div class="col-md-8" style="text-align: left;">
                    <h3 style="margin: 0 0 6px 0; font-weight: 700; font-size: 22px; color: #f8fafc;"><?php echo get_phrase('Attendance Sheet Roster Report'); ?></h3>
                    <p style="margin: 0; color: #94a3b8; font-size: 14px;">
                        Class: <strong style="color: #38bdf8;"><?php echo $class_name; ?></strong> &nbsp;|&nbsp; 
                        Stream Section: <strong style="color: #38bdf8;"><?php echo $section_name; ?></strong>
                    </p>
                </div>
                <div class="col-md-4" style="text-align: right;">
                    <span style="background: rgba(255,255,255,0.1); color: #f1f5f9; padding: 8px 18px; border-radius: 30px; display: inline-block; font-weight: 600; font-size: 14px; border: 1px solid rgba(255,255,255,0.15);">
                        <i class="fa fa-calendar"></i> &nbsp; <?php echo $formatted_month_year; ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-default" style="border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border-radius: 10px; background: #ffffff;">
            
            <div class="panel-heading" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 15px 20px; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                <div style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 15px; font-size: 12px; font-weight: 600;">
                    <span style="color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-right: 5px;"><?php echo get_phrase('Status Legend:'); ?></span>
                    <span style="background: #ecfdf5; color: #16a34a; padding: 4px 10px; border-radius: 20px; border: 1px solid #bbf7d0;"><i class="fa fa-circle"></i> Present</span>
                    <span style="background: #fef2f2; color: #dc2626; padding: 4px 10px; border-radius: 20px; border: 1px solid #fecaca;"><i class="fa fa-circle"></i> Absent</span>
                    <span style="background: #fff7ed; color: #ea580c; padding: 4px 10px; border-radius: 20px; border: 1px solid #ffedd5;"><i class="fa fa-circle"></i> Late</span>
                    <span style="background: #eff6ff; color: #2563eb; padding: 4px 10px; border-radius: 20px; border: 1px solid #bfdbfe;"><i class="fa fa-circle"></i> Half Day</span>
                    <span style="background: #f1f5f9; color: #64748b; padding: 4px 10px; border-radius: 20px; border: 1px solid #cbd5e1;"><i class="fa fa-circle"></i> Undefined</span>
                </div>
            </div>

            <div class="panel-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" style="margin-bottom: 0; font-size: 13px; border-collapse: collapse; border-style: hidden;">
                        <thead>
                            <tr style="background-color: #f8fafc; color: #334155;">
                                <th style="padding: 15px; font-weight: 700; border-bottom: 2px solid #e2e8f0; border-right: 2px solid #e2e8f0; min-width: 220px; text-align: left; color: #011b42;">
                                    <i class="fa fa-users" style="color: #2563eb;"></i> &nbsp;<?php echo get_phrase('Student Roster Name');?>
                                </th>
                                <?php
                                $days = date("t", mktime(0, 0, 0, $month, 1, $year)); 
                                for ($i = 1; $i <= $days; $i++): ?>
                                    <th style="padding: 10px 4px; font-weight: 700; text-align: center; border-bottom: 2px solid #e2e8f0; min-width: 32px; background: #fff; color: #011b42;">
                                        <?php echo $i; ?>
                                    </th> 
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $students = $this->db->get_where('student', array('class_id' => $class_id))->result_array();
                            foreach($students as $student): 
                            ?>
                            <tr style="transition: background 0.15s;">
                                <td style="padding: 12px 15px; font-weight: 600; color: #011b42; border-right: 2px solid #e2e8f0; text-align: left; background: #fafafa;">
                                    <?php echo $student['sname'] . ' ' . $student['lname']; ?>
                                </td>
                                
                                <?php 
                                for ($i = 1; $i <= $days; $i++):
                                    $full_date = $year . "-" . $month . "-" . $i;
                                    $verify_data = array('student_id' => $student['student_id'], 'date' => $full_date);
                                    $attendance_row = $this->db->get_where('attendance', $verify_data)->row();
                                    $status = isset($attendance_row) ? $attendance_row->status : 0;
                                ?>
                                    <td style="padding: 12px 4px; text-align: center; vertical-align: middle;">
                                        <?php if ($status == 1): ?>
                                            <i class="fa fa-circle" style="color: #16a34a; font-size: 14px;" title="Present"></i>
                                        <?php elseif ($status == 2): ?>
                                            <i class="fa fa-circle" style="color: #dc2626; font-size: 14px;" title="Absent"></i>
                                        <?php elseif ($status == 3): ?>
                                            <i class="fa fa-circle" style="color: #ea580c; font-size: 14px;" title="Late"></i>
                                        <?php elseif ($status == 4): ?>
                                            <i class="fa fa-circle" style="color: #2563eb; font-size: 14px;" title="Half Day"></i>
                                        <?php else: ?>
                                            <i class="fa fa-circle" style="color: #94a3b8; font-size: 14px;" title="Undefined"></i>
                                        <?php endif; ?>
                                    </td>    
                                <?php endfor; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="padding: 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom-left-radius: 10px; border-bottom-right-radius: 10px; text-align: left;">
                    <a href="<?php echo base_url();?>teacher/printAttendanceReport/<?php echo $class_id ;?>/<?php echo $section_id ;?>/<?php echo $month ;?>/<?php echo $year ;?>" 
                       class="btn text-white brand-print-btn" 
                       target="_blank"
                       style="font-size: 14px; font-weight: 600; padding: 10px 24px; border-radius: 6px; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2); border: none; display: inline-block; text-decoration: none; transition: background 0.2s;">
                        <i class="fa fa-print"></i> &nbsp; <?php echo get_phrase('Print Attendance Sheet Report');?>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* Swapped out crimson layout button setups for brand premium blue handles */
    .brand-print-btn {
        background-color: #2563eb !important;
    }
    .brand-print-btn:hover {
        background-color: #1d4ed8 !important;
        color: #ffffff !important;
    }
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    /* Ensure clean row highlighting borders matching brand blueprint definitions */
    table.table tbody tr:hover td {
        background-color: #f1f5f9 !important;
    }
</style>

<?php endif; ?>