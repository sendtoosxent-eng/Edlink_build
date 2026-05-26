<div class="row no-print">
    <div class="col-sm-12">
        <div class="panel panel-info">
            <div class="panel-heading"> 
                <i class="fa fa-search"></i>&nbsp;&nbsp;<?php echo get_phrase('View Student Score');?>
            </div>
            <div class="panel-body">
                <?php echo form_open(base_url() . 'report/examMarkReport' , array('class' => 'form-vertical validate','target'=>'_top', 'enctype' => 'multipart/form-data'));?>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="control-label"><?php echo get_phrase('Exam');?></label>
                            <select name="exam_id" class="form-control select2" required>
                                <option value=""><?php echo get_phrase('select_exam');?></option>
                                <?php 
                                $exams = $this->db->get('exam')->result_array();
                                foreach($exams as $exam): 
                                ?>
                                    <option value="<?php echo $exam['exam_id'];?>" <?php if(isset($exam_id) && $exam_id == $exam['exam_id']) echo 'selected';?>>
                                        <?php echo $exam['name'];?>
                                    </option>
                                <?php endforeach;?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="control-label"><?php echo get_phrase('class');?></label>
                            <select name="class_id" class="form-control select2" onchange="show_students(this.value)" required>
                                <option value=""><?php echo get_phrase('select_class');?></option>
                                <?php 
                                $classes = $this->db->get('class')->result_array();
                                foreach($classes as $class): 
                                ?>
                                    <option value="<?php echo $class['class_id'];?>" <?php if(isset($class_id) && $class_id == $class['class_id']) echo 'selected';?>>
                                        Class: <?php echo $class['name'];?>
                                    </option>
                                <?php endforeach;?>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="control-label"><?php echo get_phrase('Student');?></label>
                            <?php 
                            $all_classes = $this->crud_model->get_classes();
                            foreach ($all_classes as $row): 
                                $is_selected_class = (isset($class_id) && $class_id == $row['class_id']);
                            ?>
                                <select name="<?php echo $is_selected_class ? 'student_id' : 'temp';?>" 
                                        id="student_id_<?php echo $row['class_id'];?>" 
                                        style="display: <?php echo $is_selected_class ? 'block' : 'none';?>;" 
                                        class="form-control student-select-group">
                                    <option value="">Students of Class: <?php echo $row['name'] ;?></option>
                                    <?php 
                                    $students = $this->crud_model->get_students($row['class_id']);
                                    foreach ($students as $student): 
                                    ?>
                                        <option value="<?php echo $student['student_id'];?>" <?php if(isset($student_id) && $student_id == $student['student_id']) echo 'selected';?>>
                                            <?php echo $student['sname'] . ' ' . $student['mname'] . ' ' . $student['lname'];?>
                                        </option>
                                    <?php endforeach;?>
                                </select>
                            <?php endforeach;?>

                            <select id="student_id_0" style="display: <?php echo (isset($student_id) && $student_id > 0) ? 'none' : 'block';?>;" class="form-control">
                                <option value=""><?php echo get_phrase('Select Class First');?></option>
                            </select>
                        </div>
                    </div>
                    
                    <input type="hidden" value="selection" name="operation">
                    <div class="row mt-3">
                        <div class="col-md-12 text-right">
                            <button type="submit" class="btn btn-info px-4"><i class="fa fa-search"></i>&nbsp;<?php echo get_phrase('Get Details');?></button>
                        </div>
                    </div>
                </form>                
            </div>                
        </div>
    </div>
</div>

<?php if(isset($class_id) && $class_id > 0 && isset($student_id) && $student_id > 0 && isset($exam_id) && $exam_id > 0):?>   

    <?php 
    // Ensure all target mark records exist safely
    $select_subject_with_class_id = $this->crud_model->get_subjects_by_class($class_id);
    foreach ($select_subject_with_class_id as $class_subject_exam_student): 
        $verify_data = array('exam_id' => $exam_id, 'class_id' => $class_id, 'student_id' => $student_id, 'subject_id' => $class_subject_exam_student['subject_id']);
        $query = $this->db->get_where('mark', $verify_data);
        if($query->num_rows() < 1) {
            $this->db->insert('mark', $verify_data);
        }
    endforeach;

    // Fetch Base Metadata records safely
    $student = $this->db->get_where('student', ['student_id' => $student_id])->row_array();
    $exam = $this->db->get_where('exam', ['exam_id' => $exam_id])->row_array();
    $class = $this->db->get_where('class', ['class_id' => $class_id])->row_array();
    $section = $this->db->get_where('section', ['section_id' => $student['section_id']])->row_array();
    $class_teacher = $this->db->get_where('teacher', ['teacher_id' => $class['teacher_id']])->row_array();

    // Fetch Global Institutional Variables
    $system_name  = $this->db->get_where('settings', ['type' => 'system_name'])->row()->description;
    $system_email = $this->db->get_where('settings', ['type' => 'system_email'])->row()->description;
    $system_phone = $this->db->get_where('settings', ['type' => 'phone'])->row()->description;
    $address      = $this->db->get_where('settings', ['type' => 'address'])->row()->description;
    $footer       = $this->db->get_where('settings', ['type' => 'footer'])->row()->description;

    // Process Ranking Calculations Framework
    $totals = $this->db->query("
        SELECT student_id, SUM(COALESCE(class_score1,0)+COALESCE(class_score2,0)+COALESCE(class_score3,0)+COALESCE(exam_score,0)) AS total
        FROM mark WHERE exam_id = ? AND class_id = ? GROUP BY student_id ORDER BY total DESC
    ", [$exam_id, $class_id])->result_array();

    $total_students = $this->db->query("
        SELECT COUNT(DISTINCT student_id) AS total FROM mark WHERE exam_id = ? AND class_id = ?
    ", [$exam_id, $class_id])->row()->total;

    $rank = 1;
    foreach ($totals as $row) {
        if ($row['student_id'] == $student_id) break;
        $rank++;
    }

    $grand_total = 0;
    $subject_count = 0;
    $total_aggregate = 0;
    ?>

    <style>
        .report-card {
            background: #fff;
            padding: 30px;
            border: 1px solid #e4e7ed;
            border-radius: 4px;
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            margin-bottom: 25px;
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        }
        .report-header {
            display: flex;
            align-items: center;
            border-bottom: 3px double #337ab7;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header-logo {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #337ab7;
            margin-right: 20px;
        }
        .header-text {
            flex-grow: 1;
            text-align: center;
            margin-right: 90px;
        }
        .header-text h2 {
            margin: 0 0 5px 0;
            color: #2c3e50;
            font-weight: 700;
            font-size: 24px;
            text-transform: uppercase;
        }
        .header-text p {
            margin: 2px 0;
            color: #5a738e;
            font-size: 13px;
        }
        .report-title-badge {
            margin-top: 10px;
            display: inline-block;
            background: #337ab7;
            color: #fff;
            padding: 5px 20px;
            font-weight: bold;
            font-size: 14px;
            border-radius: 2px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .student-profile-box {
            margin-bottom: 25px;
        }
        .student-avatar {
            width: 90px !important;
            height: 110px !important;
            max-width: 90px !important;
            max-height: 110px !important;
            object-fit: contain !important;
            border-radius: 4px;
            border: 1px solid #e4e7ed;
            display: block;
            margin: 0 auto;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 0;
        }
        .meta-table th {
            background-color: #f9fafc;
            color: #5a738e;
            width: 18%;
            font-weight: 600;
        }
        .meta-table td, .meta-table th {
            padding: 8px 12px;
            border: 1px solid #e4e7ed !important;
            font-size: 13px;
            vertical-align: middle !important;
        }
        .scores-table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }
        .scores-table th {
            background-color: #337ab7;
            color: #ffffff;
            text-align: center;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .scores-table td {
            text-align: center;
            font-size: 13px;
        }
        .scores-table td:first-child {
            text-align: left;
            font-weight: 600;
        }
        .scores-table th, .scores-table td {
            padding: 10px 12px;
            border: 1px solid #dcdcdc;
        }
        .scores-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .summary-grid {
            display: flex;
            flex-wrap: wrap;
            margin-top: 20px;
            border: 1px solid #dcdcdc;
            background: #fdfefe;
        }
        .summary-item {
            flex: 1;
            min-width: 150px;
            padding: 12px;
            text-align: center;
            border-right: 1px solid #dcdcdc;
        }
        .summary-item:last-child {
            border-right: none;
        }
        .summary-item .s-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #7f8c8d;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .summary-item .s-value {
            font-size: 16px;
            font-weight: 700;
            color: #2c3e50;
        }
        .remarks-section {
            margin-top: 25px;
            background: #fcfcfc;
            border: 1px solid #e4e7ed;
            padding: 15px;
            border-radius: 4px;
        }
        .remarks-section p {
            margin: 6px 0;
            font-size: 13px;
            line-height: 1.5;
        }
        .signatures-container {
            margin-top: 60px;
            margin-bottom: 20px;
        }
        .report-footer-text {
            margin-top: 30px;
            border-top: 1px solid #e4e7ed;
            padding-top: 10px;
            font-size: 11px;
            color: #95a5a6;
            text-align: center;
        }
        
        .watermark-container {
            display: none;
        }

        /* ----------------------------------------------------
           CRITICAL ONE-PAGE PRINT SCALING STRATEGY
        ---------------------------------------------------- */
        @media print {
            @page {
                size: auto;
                margin: 6mm 8mm 6mm 8mm; /* Maximizes vertical print range */
            }

            body, html, .page-wrapper, #page-wrapper, .content-page, .main-content, #main-content, .wrapper {
                position: static !important;
                left: 0 !important;
                top: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                height: auto !important;
                background: #fff !important;
                box-shadow: none !important;
                font-size: 12px !important; /* Slightly scales layout fonts */
            }

            .no-print, .sidebar, #sidebar, .left-sidebar, .navbar, .topbar, .header, .navigation, button, .btn {
                display: none !important;
                visibility: hidden !important;
                width: 0 !important;
                height: 0 !important;
            }

            /* Absolute containment element to enforce single sheet output */
            #print-area.report-card {
                border: none !important;
                box-shadow: none !important;
                padding: 0px !important;
                margin: 0px !important;
                width: 100% !important;
                page-break-inside: avoid !important; /* Prevents split execution */
            }

            /* Tightening components to squeeze out excessive vertical spacing */
            .report-header {
                margin-bottom: 10px !important;
                padding-bottom: 8px !important;
            }
            .header-logo {
                width: 75px !important;
                height: 75px !important;
            }
            .header-text h2 {
                font-size: 20px !important;
            }
            .student-profile-box {
                margin-bottom: 12px !important;
            }
            .meta-table th, .meta-table td {
                padding: 5px 8px !important;
                font-size: 11px !important;
            }
            .student-avatar {
                width: 75px !important;
                height: 95px !important;
                max-width: 75px !important;
                max-height: 95px !important;
                object-fit: contain !important;
            }
            .scores-table {
                margin-top: 8px !important;
            }
            .scores-table th, .scores-table td {
                padding: 6px 8px !important;
                font-size: 11px !important;
            }
            .summary-grid {
                margin-top: 10px !important;
            }
            .summary-item {
                padding: 6px !important;
            }
            .summary-item .s-value {
                font-size: 14px !important;
            }
            .remarks-section {
                margin-top: 12px !important;
                padding: 10px !important;
            }
            .remarks-section p {
                margin: 3px 0 !important;
                font-size: 11px !important;
            }
            .signatures-container {
                margin-top: 35px !important; /* Tightens signature block up higher */
                margin-bottom: 5px !important;
            }

            .report-footer-text {
                margin-top: 15px !important;
                padding-top: 5px !important;
                font-size: 10px !important;
            }

            /* Keeps watermark centered cleanly across standard sheet depths */
            .watermark-container {
                display: block !important;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                opacity: 0.05;
                z-index: 0;
                pointer-events: none;
            }
            .watermark-container img {
                width: 380px !important;
                height: auto;
            }
            .scores-table th {
                background-color: #337ab7 !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .meta-table th {
                background-color: #f9fafc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
    <div id="print-area" class="report-card">
        
        <div class="watermark-container">
            <img src="<?php echo base_url('uploads/logo.png'); ?>" alt="Watermark Seal">
        </div>

        <div class="report-header">
            <img src="<?php echo base_url('uploads/logo.png');?>" alt="School Crest" class="header-logo">
            <div class="header-text">
                <h2><?php echo $system_name; ?></h2>
                <p><i class="fa fa-envelope"></i> <?php echo $system_email; ?> &nbsp;|&nbsp; <i class="fa fa-phone"></i> <?php echo $system_phone; ?></p>
                <p><i class="fa fa-map-marker"></i> <?php echo $address; ?></p>
                <span class="report-title-badge">Terminal Evaluation Report</span>
            </div>
        </div>

        <div class="student-profile-box">
            <table class="table meta-table">
                <tr>
                    <td rowspan="4" style="width: 110px; max-width: 110px; text-align: center; vertical-align: middle !important;">
                        <img src="<?php echo base_url('uploads/student_image/'.$student_id.'.jpg');?>" 
                             onerror="this.src='<?php echo base_url('uploads/user.png');?>';" 
                             class="student-avatar" alt="Student Photo">
                    </td>
                    <th>Student Name</th>
                    <td><strong><?php echo $student['sname'] . ' ' . $student['mname'] . ' ' . $student['lname']; ?></strong></td>
                    <th>Term Assessment</th>
                    <td><?php echo $exam['name']; ?></td>
                </tr>
                <tr>
                    <th>Roll Number</th>
                    <td><?php echo !empty($student['roll']) ? $student['roll'] : 'N/A'; ?></td>
                    <th>Class Assignment</th>
                    <td><?php echo $class['name']; ?></td>
                </tr>
                <tr>
                    <th>Class Teacher</th>
                    <td><?php echo !empty($class_teacher['name']) ? $class_teacher['name'] : 'Unassigned'; ?></td>
                    <th>Academic Year</th>
                    <td><?php echo date('Y')?></td>
                </tr>
                <tr>
                    <th>Date Issued</th>
                    <td><?php echo date('d M Y'); ?></td>
                    <th>Stream / Section</th>
                    <td><?php echo !empty($section['name']) ? $section['name'] : 'General'; ?></td>
                </tr>
            </table>
        </div>

        <table class="scores-table">
            <thead>
                <tr>
                    <th>Subject Title</th>
                    <th width="10%">BOT</th>
                    <th width="10%">MID</th>
                    <th width="12%">Assessment</th>
                    <th width="10%">EOT</th>
                    <th width="12%">Total</th>
                    <th width="10%">Agg</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $subjects = $this->crud_model->get_subjects_by_class($class_id);
                foreach ($subjects as $subject):
                    $mark = $this->db->get_where('mark', [
                        'exam_id' => $exam_id,
                        'class_id' => $class_id,
                        'student_id' => $student_id,
                        'subject_id' => $subject['subject_id']
                    ])->row_array();

                    $bot  = (float)$mark['class_score1'];
                    $mid  = (float)$mark['class_score2'];
                    $ass  = (float)$mark['class_score3'];
                    $eot  = (float)$mark['exam_score'];
                    
                    $total = $bot + $mid + $ass + $eot;

                    if ($total >= 80) $agg = 1;
                    elseif ($total >= 70) $agg = 2;
                    elseif ($total >= 60) $agg = 3;
                    elseif ($total >= 50) $agg = 4;
                    else $agg = 9;

                    $grand_total += $total;
                    $total_aggregate += $agg;
                    $subject_count++;
                ?>
                <tr>
                    <td><?php echo $subject['name']; ?></td>
                    <td><?php echo $mark['class_score1']; ?></td>
                    <td><?php echo $mark['class_score2']; ?></td>
                    <td><?php echo $mark['class_score3']; ?></td>
                    <td><?php echo $mark['exam_score']; ?></td>
                    <td><strong><?php echo $total; ?></strong></td>
                    <td><span class="badge badge-default"><?php echo $agg; ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php
        $average = ($subject_count > 0) ? round($grand_total / $subject_count, 2) : 0;

        if ($total_aggregate <= 12) $division = '1';
        else if ($total_aggregate <= 23) $division = '2';
        else if ($total_aggregate <= 34) $division = '3';
        else if ($total_aggregate == 35) $division = '4';
        else $division = 'U';

        if ($average >= 80)      $benchmark = 'Excellent';
        elseif ($average >= 70)  $benchmark = 'Very Good';
        elseif ($average >= 60)  $benchmark = 'Good';
        elseif ($average >= 50)  $benchmark = 'Fair';
        else                     $benchmark = 'Poor';

        $remark = match($benchmark) {
            'Excellent' => 'Outstanding performance. Keep it up!',
            'Very Good' => 'Very good work. Aim higher.',
            'Good'      => 'Good effort. More improvement needed.',
            'Fair'      => 'Fair performance. Work harder.',
            default     => 'Needs serious improvement.'
        };

        $promotion = match($benchmark){
            'Excellent' => 'PROMOTED',
            'Very Good' => 'PROMOTED',
            'Good'      => 'PROMOTED',
            'Fair'      => 'PROMOTED ON PROBATION',
            'Poor'      => 'ADVISED TO REPEAT',
            default     => 'NOT GRADED'
        };
        ?>

        <div class="summary-grid">
            <div class="summary-item">
                <div class="s-label">Grand Total</div>
                <div class="s-value"><?php echo $grand_total; ?></div>
            </div>
            <div class="summary-item">
                <div class="s-label">Average Score</div>
                <div class="s-value"><?php echo $average; ?>%</div>
            </div>
            <div class="summary-item">
                <div class="s-label">Total Aggregate</div>
                <div class="s-value"><?php echo $total_aggregate; ?></div>
            </div>
            <div class="summary-item">
                <div class="s-label">Division</div>
                <div class="s-value" style="color: #337ab7;"><?php echo $division; ?></div>
            </div>
            <div class="summary-item">
                <div class="s-label">Class Position</div>
                <div class="s-value"><?php echo $rank . ' <span style="font-size:11px; font-weight:normal; color:#7f8c8d;">of</span> ' . $total_students; ?></div>
            </div>
        </div>

        <div class="remarks-section">
            <p><strong>Class Teacher’s Remarks:</strong> <em><?php echo $remark; ?></em></p>
            <p><strong>Head Teacher’s Verdict:</strong> <strong style="color:#c0392b;"><?php echo $promotion; ?></strong></p>
            <p style="margin-top: 15px; color: #7f8c8d;"><i class="fa fa-calendar"></i> &nbsp;<strong>Next Academic Term Resumes On:</strong> ____________________________</p>
        </div>

        <div class="signatures-container">
            <table width="100%">
                <tr>
                    <td width="40%" style="text-align: center; border: none;">
                        <br>____________________________________<br>
                        <span style="font-size: 12px; color:#5a738e; font-weight:600;">Class Teacher Signature</span>
                    </td>
                    <td width="20%" style="border: none;"></td>
                    <td width="40%" style="text-align: center; border: none;">
                        <br>____________________________________<br>
                        <span style="font-size: 12px; color:#5a738e; font-weight:600;">Head Teacher Endorsement</span>
                    </td>
                </tr>
            </table>
        </div>

        <div class="report-footer-text">
            <p><?php echo $footer; ?></p>
        </div>
    </div>

    <div class="text-right no-print" style="margin-top: 15px; margin-bottom: 30px;">
        <button onclick="printReport()" class="btn btn-primary btn-lg">
            <i class="fa fa-print"></i> Print Terminal Report
        </button>
    </div>

<?php endif; ?>


<script type="text/javascript">
function printReport() {
    var printContents = document.getElementById('print-area').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.focus();
    
    // Trigger print dialogue
    window.print();

    // Restore page and dynamic DOM elements
    document.body.innerHTML = originalContents;
    window.location.reload(); 
}

function show_students(class_id) {
    var dropdowns = document.getElementsByClassName('student-select-group');
    for (var i = 0; i < dropdowns.length; i++) {
        dropdowns[i].style.display = 'none';
        dropdowns[i].setAttribute("name", "temp");
    }
    
    var fallback = document.getElementById('student_id_0');

    if (class_id === "" || class_id === "0") {
        if(fallback) fallback.style.display = 'block';
    } else {
        if(fallback) fallback.style.display = 'none';
        var activeSelect = document.getElementById('student_id_' + class_id);
        if (activeSelect) {
            activeSelect.style.display = 'block';
            activeSelect.setAttribute("name", "student_id");
        }
    }
}
</script>