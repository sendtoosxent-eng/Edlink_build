<?php 
$active_sms_gateway = $this->db->get_where('sms_settings', array('type' => 'active_sms_gateway'))->row()->info;
?>

<div class="row style-wrapper" style="margin-bottom: 20px;">
    <div class="col-md-12">
        <div class="panel panel-default" style="border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border-radius: 10px;">
            <div class="panel-heading" style="background: #011b42; color: #fff; border-bottom: none; padding: 18px 20px; font-weight: 600; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                <i class="fa fa-filter" style="color: #2563eb; margin-right: 8px;"></i> <?php echo get_phrase('Select Attendance Parameters');?>
            </div>
            <div class="panel-body" style="padding: 25px; background: #ffffff; border-bottom-left-radius: 10px; border-bottom-right-radius: 10px;">
                
                <?php echo form_open(base_url() . 'admin/attendance_selector', array('class' => 'validate', 'target' => '_top', 'enctype' => 'multipart/form-data')); ?>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label" style="font-weight: 600; margin-bottom: 8px; color: #334155;"><?php echo get_phrase('Class'); ?></label>
                                <select name="class_id" id="class_id" class="form-control select2" onchange="return get_class_sections(this.value)" required style="height: 42px; border-radius: 6px; border: 1px solid #cbd5e1;">
                                    <option value=""><?php echo get_phrase('Select Class'); ?></option>
                                    <?php 
                                    $classes = $this->db->get('class')->result_array();
                                    foreach($classes as $c): ?>
                                        <option value="<?php echo $c['class_id']; ?>" <?php if(isset($class_id) && $class_id == $c['class_id']) echo 'selected'; ?>><?php echo $c['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label" style="font-weight: 600; margin-bottom: 8px; color: #334155;"><?php echo get_phrase('Stream / Section'); ?></label>
                                <select name="section_id" class="form-control select2" id="section_selector_holder" required style="height: 42px; border-radius: 6px; border: 1px solid #cbd5e1;">
                                    <option value=""><?php echo get_phrase('Select Class First'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label" style="font-weight: 600; margin-bottom: 8px; color: #334155;"><?php echo get_phrase('Date'); ?></label>
                                <input type="date" class="form-control" name="timestamp" value="<?php echo isset($date) ? date('Y-m-d', strtotime($date."-".$month."-".$year)) : date('Y-m-d'); ?>" required style="height: 42px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 10px;">
                        <div class="col-md-12">
                            <button type="submit" class="btn text-white" style="padding: 10px 24px; font-weight: 600; border-radius: 6px; background-color: #2563eb; border: none; transition: background 0.2s;">
                                <i class="fa fa-search"></i> &nbsp; <?php echo get_phrase('Manage Attendance'); ?>
                            </button>
                        </div>
                    </div>
                <?php echo form_close(); ?>

            </div>
        </div>
    </div>
</div>

<?php if(!empty($date) && !empty($month) && !empty($year)): ?>

<div class="row" style="margin-bottom: 25px;">
    <div class="col-sm-12">
        <div style="background: linear-gradient(135deg, #011b42 0%, #0b2b5c 100%); color: #fff; border-radius: 10px; padding: 22px; box-shadow: 0 4px 12px rgba(1,27,66,0.15);">
            <div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
                <div class="col-md-8">
                    <h3 style="margin: 0 0 6px 0; font-weight: 700; font-size: 24px; color: #f8fafc;"><?php echo $class_name; ?></h3>
                    <p style="margin: 0; color: #94a3b8; font-size: 14px;"><i class="fa fa-sliders"></i> Stream Section: <strong style="color: #38bdf8;"><?php echo $section_name; ?></strong></p>
                </div>
                <div class="col-md-4 text-right" style="text-align: right;">
                    <span style="background: rgba(255,255,255,0.1); color: #f1f5f9; padding: 8px 18px; border-radius: 30px; display: inline-block; font-weight: 600; font-size: 14px; border: 1px solid rgba(255,255,255,0.15);">
                        <i class="fa fa-calendar"></i> &nbsp; <?php echo date('F d, Y', strtotime($year."-".$month."-".$date)); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-default" style="border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border-radius: 10px; background: #ffffff;">
            <div class="panel-body" style="padding: 0;">
                
                <form action="<?php echo base_url();?>admin/manage_attendance/<?php echo $date.'/'.$month.'/'.$year.'/'.$class_id.'/'.$section_id;?>" method="post">
                    
                    <div class="table-responsive">
                        <table class="table table-hover" style="margin-bottom: 0; vertical-align: middle;">
                            <thead>
                                <tr style="background-color: #f8fafc; color: #475569; border-bottom: 2px solid #e2e8f0;">
                                    <th style="padding: 18px 15px; width: 60px;" class="text-center">#</th>
                                    <th style="padding: 18px 15px; width: 80px;"><?php echo get_phrase('Photo');?></th>
                                    <th style="padding: 18px 15px;"><?php echo get_phrase('Student Name');?></th>
                                    <th style="padding: 18px 15px; width: 100px;"><?php echo get_phrase('Gender');?></th>
                                    <th style="padding: 18px 15px; width: 120px;"><?php echo get_phrase('Roll Number');?></th>
                                    <th style="padding: 18px 15px; width: 400px;" class="text-center"><?php echo get_phrase('Attendance Status');?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $students = $this->db->get_where('student', array('class_id' => $class_id))->result_array();
                                $full_date = $year ."-". $month."-". $date;
                                $i = 1;
                                foreach($students as $student): 
                                    $verify_data = array('student_id' => $student['student_id'], 'date' => $full_date);
                                    $query = $this->db->get_where('attendance', $verify_data);
                                    if($query->num_rows() < 1) {
                                        $this->db->insert('attendance', ['student_id' => $student['student_id'], 'date' => $full_date, 'status' => 0]);
                                        $status = 0;
                                    } else {
                                        $status = $query->row()->status;
                                    }
                                ?>
                                <tr style="border-bottom: 1px solid #f1f5f9; transition: all 0.2s;">
                                    <td class="text-center" style="padding: 14px 15px; vertical-align: middle; color: #64748b;"><?php echo $i++; ?></td>
                                    <td style="padding: 14px 15px; vertical-align: middle;">
                                        <img src="<?php echo $this->crud_model->get_image_url('student', $student['student_id']);?>" 
                                             class="img-circle" 
                                             style="width:40px; height:40px; object-fit: cover; border: 2px solid #e2e8f0;">
                                    </td>
                                    <td style="padding: 14px 15px; vertical-align: middle; font-weight: 600; color: #011b42;">
                                        <?php echo $student['sname'] . ' ' . $student['lname']; ?>
                                    </td>
                                    <td style="padding: 14px 15px; vertical-align: middle; color: #475569;">
                                        <?php echo ucfirst($student['sex']);?>
                                    </td>
                                    <td style="padding: 14px 15px; vertical-align: middle;">
                                        <span style="background-color: #f1f5f9; color: #475569; font-weight: 600; padding: 5px 10px; border-radius: 6px; font-size: 13px; border: 1px solid #e2e8f0;">
                                            <?php echo $student['roll'];?>
                                        </span>
                                    </td>
                                    <td style="padding: 14px 15px; vertical-align: middle;" class="text-center">
                                        
                                        <input type="hidden" id="status_input_<?php echo $student['student_id'];?>" name="status_<?php echo $student['student_id'];?>" value="<?php echo $status; ?>">
                                        
                                        <div class="btn-group" role="group" style="background: #f1f5f9; padding: 4px; border-radius: 8px; display: inline-flex;">
                                            <button type="button" onclick="setAttendanceStatus(<?php echo $student['student_id'];?>, 1)" id="btn_p_<?php echo $student['student_id'];?>" class="btn btn-sm att-btn <?php echo ($status == 1) ? 'btn-present-active' : 'btn-att-inactive'; ?>">
                                                Present
                                            </button>
                                            <button type="button" onclick="setAttendanceStatus(<?php echo $student['student_id'];?>, 2)" id="btn_a_<?php echo $student['student_id'];?>" class="btn btn-sm att-btn <?php echo ($status == 2) ? 'btn-absent-active' : 'btn-att-inactive'; ?>">
                                                Absent
                                            </button>
                                            <button type="button" onclick="setAttendanceStatus(<?php echo $student['student_id'];?>, 3)" id="btn_l_<?php echo $student['student_id'];?>" class="btn btn-sm att-btn <?php echo ($status == 3) ? 'btn-late-active' : 'btn-att-inactive'; ?>">
                                                Late
                                            </button>
                                            <button type="button" onclick="setAttendanceStatus(<?php echo $student['student_id'];?>, 4)" id="btn_h_<?php echo $student['student_id'];?>" class="btn btn-sm att-btn <?php echo ($status == 4) ? 'btn-half-active' : 'btn-att-inactive'; ?>">
                                                Half Day
                                            </button>
                                        </div>

                                    </td>
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>

                    <div style="padding: 24px; background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom-left-radius: 10px; border-bottom-right-radius: 10px;">
                        <button type="submit" class="btn text-white" style="background-color: #10b981; border: none; font-size: 16px; font-weight: 600; padding: 12px 30px; border-radius: 6px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2); transition: background 0.2s;">
                            <i class="fa fa-save"></i> &nbsp; <?php echo get_phrase('Commit and Save Roster Status');?>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<div class="row" style="margin-top: 25px;">
    <div class="col-md-12">
        <?php if (empty($active_sms_gateway)): ?>     
            <div class="alert alert-warning" style="border: none; border-left: 4px solid #f59e0b; background-color: #fffbeb; color: #b45309; font-weight: 500; border-radius: 6px; padding: 15px 20px;">
                <i class="fa fa-exclamation-triangle"></i> &nbsp; <?php echo get_phrase('SMS Alerting Disabled: No Active SMS Gateway Configured Engine Options.');?>
            </div> 
        <?php else: ?>
            <div class="alert alert-success" style="border: none; border-left: 4px solid #10b981; background-color: #ecfdf5; color: #047857; font-weight: 500; border-radius: 6px; padding: 15px 20px;">
                <i class="fa fa-check-circle"></i> &nbsp; <?php echo get_phrase('System Core Notification Active Gateway Target Loaded via: '); ?> <strong><?php echo strtoupper($active_sms_gateway); ?></strong>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php endif; ?>

<style>
    .att-btn {
        border-radius: 6px !important;
        font-weight: 600 !important;
        padding: 6px 14px !important;
        border: none !important;
        margin: 0 2px !important;
        transition: all 0.2s ease;
        background: transparent;
        color: #64748b;
    }
    .btn-att-inactive:hover {
        background: rgba(0, 0, 0, 0.05) !important;
        color: #011b42;
    }
    .btn-present-active {
        background-color: #10b981 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px rgba(16, 185, 129, 0.25);
    }
    .btn-absent-active {
        background-color: #ef4444 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px rgba(239, 68, 68, 0.25);
    }
    .btn-late-active {
        background-color: #f59e0b !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px rgba(245, 158, 11, 0.25);
    }
    /* Updated active selector button layout to royal blue (#2563eb) */
    .btn-half-active {
        background-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px rgba(37, 99, 235, 0.25);
    }
</style>

<script type="text/javascript">
function get_class_sections(class_id) {
    if(!class_id) return;
    $.ajax({
        url: '<?php echo base_url();?>admin/get_class_section/' + class_id,
        success: function(response){
            jQuery('#section_selector_holder').html(response);
        } 
    });
}

function setAttendanceStatus(studentId, statusCode) {
    // Write choice payload down to standard hidden tracker input
    document.getElementById('status_input_' + studentId).value = statusCode;

    // Reset layout button maps inside targeted rows
    var btnP = document.getElementById('btn_p_' + studentId);
    var btnA = document.getElementById('btn_a_' + studentId);
    var btnL = document.getElementById('btn_l_' + studentId);
    var btnH = document.getElementById('btn_h_' + studentId);

    // Wipe states clean
    [btnP, btnA, btnL, btnH].forEach(btn => {
        btn.className = "btn btn-sm att-btn btn-att-inactive";
    });

    // Reapply dynamic coloring maps down to targets contextually
    if (statusCode === 1) btnP.className = "btn btn-sm att-btn btn-present-active";
    if (statusCode === 2) btnA.className = "btn btn-sm att-btn btn-absent-active";
    if (statusCode === 3) btnL.className = "btn btn-sm att-btn btn-late-active";
    if (statusCode === 4) btnH.className = "btn btn-sm att-btn btn-half-active";
}
</script>