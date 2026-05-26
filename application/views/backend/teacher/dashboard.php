<div class="row" style="margin-bottom: 25px;">
    <div class="col-md-12">
        <div class="white-box welcome-hero-card" style="background: linear-gradient(135deg, #011b42 0%, #032b63 100%); padding: 30px; border-radius: 12px; position: relative; overflow: hidden; box-shadow: 0 4px 20px rgba(1, 27, 66, 0.15);">
            <div style="position: relative; z-index: 2;">
                <h2 style="color: #ffffff; font-weight: 700; margin-top: 0; margin-bottom: 8px; font-size: 26px; letter-spacing: -0.5px;">
                    Welcome back, <?php echo $this->session->userdata('name'); ?>! 👋
                </h2>
                <p style="color: #cbd5e1; font-size: 14px; margin-bottom: 0; font-weight: 400; max-width: 600px; line-height: 1.6;">
                    Today is <strong style="color: #ffffff; font-weight: 600;"><?php echo date('l, d F Y'); ?></strong>. 
                    Review daily school rosters, track metric changes, manage lesson attendance rolls, and monitor classroom operations.
                </p>
            </div>
            <div style="position: absolute; right: -30px; top: -30px; width: 180px; height: 180px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
            <div style="position: absolute; right: 80px; bottom: -50px; width: 130px; height: 130px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
        </div>
    </div>
</div>

<div class="row" style="margin-bottom: 10px;">
    
    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box metric-stat-card" style="border-radius: 12px; padding: 22px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); transition: all 0.3s ease;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="display: block; text-transform: uppercase; font-size: 11px; font-weight: 700; color: #64748b; letter-spacing: 1px; margin-bottom: 6px;">Total Students</span>
                    <h3 style="margin: 0; font-size: 28px; font-weight: 700; color: #011b42; font-family: 'Inter', sans-serif;">
                        <?php echo $this->db->count_all_results('student'); ?>
                    </h3>
                </div>
                <div style="width: 48px; height: 48px; background: #eff6ff; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="ti-user" style="color: #2563eb; font-size: 20px; font-weight: 600;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box metric-stat-card" style="border-radius: 12px; padding: 22px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); transition: all 0.3s ease;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="display: block; text-transform: uppercase; font-size: 11px; font-weight: 700; color: #64748b; letter-spacing: 1px; margin-bottom: 6px;">Registered Parents</span>
                    <h3 style="margin: 0; font-size: 28px; font-weight: 700; color: #011b42; font-family: 'Inter', sans-serif;">
                        <?php echo $this->db->count_all_results('parent'); ?>
                    </h3>
                </div>
                <div style="width: 48px; height: 48px; background: #faf5ff; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="ti-heart" style="color: #9333ea; font-size: 19px; font-weight: 600;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box metric-stat-card" style="border-radius: 12px; padding: 22px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); transition: all 0.3s ease;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="display: block; text-transform: uppercase; font-size: 11px; font-weight: 700; color: #64748b; letter-spacing: 1px; margin-bottom: 6px;">All Faculty Staff</span>
                    <h3 style="margin: 0; font-size: 28px; font-weight: 700; color: #011b42; font-family: 'Inter', sans-serif;">
                        <?php echo $this->db->count_all_results('teacher'); ?>
                    </h3>
                </div>
                <div style="width: 48px; height: 48px; background: #ecfdf5; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="ti-id-badge" style="color: #059669; font-size: 19px; font-weight: 600;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box metric-stat-card" style="border-radius: 12px; padding: 22px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); transition: all 0.3s ease;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="display: block; text-transform: uppercase; font-size: 11px; font-weight: 700; color: #64748b; letter-spacing: 1px; margin-bottom: 6px;">Present Logs Today</span>
                    <h3 style="margin: 0; font-size: 28px; font-weight: 700; color: #011b42; font-family: 'Inter', sans-serif;">
                        <?php 
                        $check_daily_attendance = array('date' => date('Y-m-d'), 'status' => '1');
                        $get_attendance_information = $this->db->get_where('attendance', $check_daily_attendance);
                        echo $get_attendance_information->num_rows();
                        ?>
                    </h3>
                </div>
                <div style="width: 48px; height: 48px; background: #fff7ed; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="ti-check-box" style="color: #ea580c; font-size: 19px; font-weight: 600;"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- 
<div class="row" style="margin-bottom: 25px;">
    <div class="col-md-12">
        <div class="white-box" style="border-radius: 12px; padding: 25px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01);">
            <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9;">
                <h3 style="margin: 0 0 4px 0; font-weight: 700; color: #011b42; font-size: 18px;">📊 Analytical Distribution Metrics</h3>
                <small class="text-muted" style="font-size: 12px;">Visual representations mapping active system log tracking arrays.</small>
            </div>
            
            <div id="chartdiv1" style="width: 100%; height: 380px;"></div>
        </div>
    </div>
</div> -->

<div class="row">
    <div class="col-md-12">
        <div class="att-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);">
            
            <div class="att-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 18px; margin-bottom: 22px;">
                <div>
                    <h3 style="margin: 0 0 6px 0; font-weight: 700; color: #011b42; font-size: 18px; display: flex; align-items: center; gap: 8px;">
                        Lesson Attendance Roll Call
                    </h3>
                    <p style="margin: 0; color: #64748b; font-size: 13px; font-weight: 400;">
                        Subject: <strong style="color: #011b42; font-weight: 600;">Mathematics</strong> &nbsp;|&nbsp; Class: <strong style="color: #011b42; font-weight: 600;">Senior 3 (Alpha)</strong>
                    </p>
                </div>
                <div>
                    <span style="background: #eff6ff; color: #1e40af; padding: 6px 14px; font-size: 12px; font-weight: 600; border-radius: 20px; border: 1px solid #bfdbfe;">
                        📅 Date: <?php echo date('d M, Y'); ?>
                    </span>
                </div>
            </div>

            <?php echo form_open(base_url() . 'index.php/teacher/manage_subject_attendance/save'); ?>
                
                <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
                <input type="hidden" name="date" value="<?php echo date('Y-m-d'); ?>">

                <div class="table-responsive">
                    <table class="table" style="vertical-align: middle; margin-bottom: 0;">
                        <thead>
                            <tr style="background: #f8fafc; color: #475569; text-transform: uppercase; font-size: 11px; letter-spacing: 0.8px; border-bottom: 2px solid #e2e8f0;">
                                <th style="width: 100px; padding: 14px; font-weight: 700;">Roll ID</th>
                                <th style="padding: 14px; font-weight: 700;">Full Student Name</th>
                                <th class="text-center" style="width: 340px; padding: 14px; font-weight: 700;">Interactive Status Toggle Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $students = $this->db->get_where('student', array('class_id' => $class_id))->result_array();
                            foreach($students as $row): 
                            ?>
                            <tr class="student-row" style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">
                                <td style="padding: 14px; font-weight: 600; color: #64748b; vertical-align: middle;">
                                    #<?php echo $row['roll_id'] ?? $row['student_id']; ?>
                                </td>
                                <td style="padding: 14px; font-weight: 600; color: #011b42; text-transform: uppercase; font-size: 13px; vertical-align: middle;">
                                    <?php echo $row['name']; ?>
                                </td>
                                <td class="text-center" style="padding: 10px; vertical-align: middle;">
                                    
                                    <div class="status-toggle">
                                        <input type="radio" id="p-<?php echo $row['student_id']; ?>" name="status_<?php echo $row['student_id']; ?>" value="1" checked>
                                        <label for="p-<?php echo $row['student_id']; ?>" class="lbl-present">Present</label>

                                        <input type="radio" id="a-<?php echo $row['student_id']; ?>" name="status_<?php echo $row['student_id']; ?>" value="2">
                                        <label for="a-<?php echo $row['student_id']; ?>" class="lbl-absent">Absent</label>

                                        <input type="radio" id="l-<?php echo $row['student_id']; ?>" name="status_<?php echo $row['student_id']; ?>" value="3">
                                        <label for="l-<?php echo $row['student_id']; ?>" class="lbl-late">Late</label>
                                    </div>

                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 25px; border-top: 1px solid #f1f5f9; padding-top: 20px; text-align: right;">
                    <button type="submit" class="btn" style="background: #011b42; color: #ffffff; padding: 12px 30px; font-weight: 700; border-radius: 8px; border: none; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; box-shadow: 0 4px 10px rgba(1, 27, 66, 0.15); transition: background 0.2s;">
                        💾 Save Lesson Attendance Roll
                    </button>
                </div>

            <?php echo form_close(); ?>

        </div>
    </div>
</div>

<style>
/* Dashboard Micro-interaction Animations */
.metric-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05), 0 4px 6px -2px rgba(0,0,0,0.02) !important;
}
.student-row:hover {
    background-color: #f8fafc !important;
}
.amcharts-chart-div a {
    display: none !important;
} 

/* High-End Radio Segment Component Toggles */
.status-toggle {
    display: inline-flex;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 8px;
    gap: 2px;
    border: 1px solid #e2e8f0;
}
.status-toggle input[type="radio"] {
    display: none !important;
}
.status-toggle label {
    margin: 0 !important;
    padding: 8px 18px !important;
    border-radius: 6px !important;
    cursor: pointer !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    transition: all 0.2s ease-in-out !important;
    color: #64748b !important;
}
/* Active structural dynamic state variations */
.status-toggle input[type="radio"]:checked + .lbl-present {
    background: #dcfce7 !important;
    color: #15803d !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.status-toggle input[type="radio"]:checked + .lbl-absent {
    background: #fee2e2 !important;
    color: #b91c1c !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.status-toggle input[type="radio"]:checked + .lbl-late {
    background: #ffedd5 !important;
    color: #c2410c !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
</style>

<script>
am4core.ready(function() {
    am4core.useTheme(am4themes_animated);
    var chart = am4core.create("chartdiv1", am4charts.PieChart);

    chart.data = [
        <?php 
        $selects = $this->db->get('attendance')->result_array();
        foreach ($selects as $key => $select):
        ?>
        {
            "country": "<?php echo $this->crud_model->get_type_name_by_id('student', $select['student_id']);?>",
            "litres": <?= $this->db->get_where('student', array('student_id' => $select['student_id']))->num_rows();?>
        }, 
        <?php endforeach;?>
    ];

    var pieSeries = chart.series.push(new am4charts.PieSeries());
    pieSeries.dataFields.value = "litres";
    pieSeries.dataFields.category = "country";
    pieSeries.innerRadius = am4core.percent(55);
    pieSeries.ticks.template.disabled = true;
    pieSeries.labels.template.disabled = true;

    // Premium Color System Swatches Mapping
    pieSeries.colors.step = 2;

    var rgm = new am4core.RadialGradientModifier();
    rgm.brightnesses.push(-0.2, -0.2, 0.1, 0);
    pieSeries.slices.template.fillModifier = rgm;
    pieSeries.slices.template.strokeOpacity = 1;
    pieSeries.slices.template.strokeWidth = 2;
    pieSeries.slices.template.stroke = am4core.color("#ffffff");

    chart.legend = new am4charts.Legend();
    chart.legend.position = "right";
    chart.legend.scrollable = true;
    chart.legend.valign = "middle";
});
</script>