<div class="row">
    <div class="col-sm-12">
        <div class="panel" style="border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border-radius: 10px; background: #ffffff;">
            <div class="panel-body" style="padding: 30px;">
                
                <div class="printableArea">
                    <div style="text-align: center; margin-bottom: 30px;">
                        <img src="<?php echo base_url();?>uploads/logo.png" style="width: 70px; height: 70px; object-fit: cover; border-radius: 50%; border: 2px solid #e2e8f0; margin-bottom: 10px;">
                        <h2 style="margin: 0 0 4px 0; font-weight: 700; font-size: 24px; color: #011b42;"><?php echo $system_name;?></h2>
                        <p style="margin: 0; color: #64748b; font-size: 14px; font-weight: 500;"><i class="fa fa-map-marker"></i> <?php echo $system_address;?></p>
                        <div style="width: 50px; height: 3px; background: #2563eb; margin: 15px auto 0 auto; border-radius: 2px;"></div>
                    </div>
                                
                    <div class="table-responsive" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                        <table class="table print-matrix-table" style="margin-bottom: 0; font-size: 12px; border-collapse: collapse; width: 100%;">
                            <thead>
                                <tr style="background-color: #011b42; color: #ffffff;">
                                    <th style="padding: 12px 15px; font-weight: 600; text-align: left; border-bottom: none; min-width: 200px;">
                                        Student Roster Name <span style="opacity: 0.7; font-weight: 400;">| Date</span>
                                    </th>
                                    <?php
                                    $days = date("t", mktime(0, 0, 0, $month, 1, $year)); 
                                    for ($i = 0; $i < $days; $i++) { ?>
                                        <th style="padding: 12px 4px; font-weight: 600; text-align: center; border-bottom: none; width: 30px; background: #011b42; color: #fff;">
                                            <?php echo ($i + 1);?>
                                        </th>   
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // FETCHING WITH DISTINCT FIRSTNAME AND LASTNAME STRUCTURING
                                $students = $this->db->get_where('student', array('class_id' => $class_id))->result_array();
                                foreach($students as $key => $student) { ?>
                                    <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.15s;">
                                        <td style="padding: 10px 15px; font-weight: 600; color: #334155; text-align: left; background: #fafafa; border-right: 1px solid #e2e8f0;">
                                            <?php echo $student['sname'] . ' ' . $student['lname'];?>
                                        </td>
                                        <?php 
                                        for ($i = 1; $i <= $days; $i++) {
                                            $full_date = $year . "-" . $month . "/" . $i;
                                            $verify_data = array('student_id' => $student['student_id'], 'date' => $full_date);
                                            $attendance = $this->db->get_where('attendance', $verify_data)->row();
                                            $status = isset($attendance) ? $attendance->status : 0;
                                        ?>
                                            <td style="padding: 10px 4px; text-align: center; vertical-align: middle; border-right: 1px solid #f1f5f9; font-weight: 700;">
                                                <?php if ($status == "1"): ?>
                                                    <span style="color: #16a34a;">P</span>
                                                <?php elseif ($status == "2"): ?>
                                                    <span style="color: #dc2626;">A</span>
                                                <?php elseif ($status == "3"): ?>
                                                    <span style="color: #ea580c;">L</span>
                                                <?php elseif ($status == "4"): ?>
                                                    <span style="color: #2563eb;">H</span>
                                                <?php else: ?>
                                                    <span style="color: #94a3b8;">U</span>
                                                <?php endif; ?>
                                            </td>    
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top: 25px; padding: 15px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; text-align: center; font-size: 12px; font-weight: 600; color: #475569;">
                        <span style="text-transform: uppercase; letter-spacing: 0.5px; margin-right: 15px; color: #011b42; font-weight: 700;">Roster Keys:</span>
                        <span style="margin-right: 15px;"><strong style="color: #16a34a;">P</strong> = Present</span>
                        <span style="margin-right: 15px;"><strong style="color: #dc2626;">A</strong> = Absent</span>
                        <span style="margin-right: 15px;"><strong style="color: #ea580c;">L</strong> = Late</span>
                        <span style="margin-right: 15px;"><strong style="color: #2563eb;">H</strong> = Half Day</span>
                        <span><strong style="color: #94a3b8;">U</strong> = Undefined</span>
                    </div>
                </div>

                <br>
                <button id="print" class="btn text-white print-action-trigger" style="background-color: #2563eb; border: none; font-size: 15px; font-weight: 600; padding: 12px 24px; border-radius: 6px; width: 100%; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.15); transition: all 0.2s; cursor: pointer;">
                    <i class="fa fa-print"></i> &nbsp; Print Roster Sheet
                </button>

            </div>
        </div>
    </div>
</div>

<style>
    .print-action-trigger:hover {
        background-color: #1d4ed8 !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.25) !important;
    }
    .print-matrix-table tbody tr:hover td {
        background-color: #f1f5f9 !important;
    }
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* Core Document Print Execution Target Styles Overrides */
    @media print {
        body * {
            visibility: hidden;
        }
        .printableArea, .printableArea * {
            visibility: visible;
        }
        .printableArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        /* Ensure background colors generate properly on systemic PDF engines */
        tr style, th, td {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        th {
            background-color: #011b42 !important;
            color: #fff !important;
        }
        td {
            background-color: transparent !important;
        }
    }
</style>