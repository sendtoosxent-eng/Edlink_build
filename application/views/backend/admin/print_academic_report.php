<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Academic Report Card Batch Processing Engine</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
            font-size: 13px;
        }
        
        /* CSS Page Break logic rules for handling mass printing natively */
        .report-card-page {
            page-break-after: always;
            position: relative;
            max-width: 800px;
            margin: 30px auto;
            padding: 40px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
        }

        @media print {
            body { margin: 0; padding: 0; background: #fff; }
            .report-card-page {
                border: none;
                padding: 0;
                margin: 0;
                box-shadow: none;
                page-break-after: always;
            }
            .no-print-toolbar { display: none !important; }
        }

        /* Layout Framework Styling */
        .school-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px double #1e3a8a;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .school-title h1 { margin: 0; font-size: 24px; color: #1e3a8a; font-weight: 800; letter-spacing: 0.5px; }
        .school-title p { margin: 4px 0 0 0; color: #64748b; font-size: 11px; text-transform: uppercase; }
        
        .report-badge {
            background-color: #1e3a8a;
            color: #ffffff;
            padding: 8px 16px;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
        .report-badge.mid-term { background-color: #0d9488; }

        .metadata-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
            background: #f8fafc;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }
        .meta-item span { color: #64748b; font-size: 11px; text-transform: uppercase; display: block; }
        .meta-item strong { font-size: 14px; color: #0f172a; }

        /* Report Sheet Matrix Structure */
        .marks-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .marks-table th {
            background-color: #0f172a;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 10px;
            text-align: left;
        }
        .marks-table td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        .marks-table tr:nth-child(even) td { background-color: #f8fafc; }
        .text-center { text-align: center !important; }
        .font-bold { font-weight: bold; color: #0f172a; }

        /* Signatures Layout */
        .signature-footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .sig-box {
            text-align: center;
            width: 200px;
        }
        .sig-line {
            border-top: 1px dashed #94a3b8;
            margin-bottom: 8px;
            margin-top: 40px;
        }
        
        /* Floating Admin Bar rules */
        .no-print-toolbar {
            background: #1e293b;
            padding: 12px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="no-print-toolbar">
        <div>
            <strong>Report Generation Hub</strong> — Batch mode active for class [<?php echo $class_details->name; ?>]
        </div>
        <button onclick="window.print();" style="background: #2563eb; color: #fff; border: none; padding: 8px 18px; font-weight: bold; border-radius: 4px; cursor: pointer;">
            🖨️ Execute Bulk Print Command
        </button>
    </div>

    <?php foreach($payload as $package): 
        $student = $package['student_profile'];
        $scores  = $package['academic_scores'];
    ?>
    <div class="report-card-page">
        
        <div class="school-header">
            <div class="school-title">
                <h1>SPOTNET ACADEMY</h1>
                <p>Excellence in Technology & Academic Development</p>
            </div>
            <div class="report-badge <?php echo ($report_type == 'mid') ? 'mid-term' : ''; ?>">
                <?php echo ($report_type == 'mid') ? 'Mid-Term Report' : 'End of Term Report'; ?>
            </div>
        </div>

        <div class="metadata-grid">
            <div class="meta-item">
                <span>Student Name</span>
                <strong><?php echo strtoupper($student['sname'] . ' ' . $student['lname']); ?></strong>
            </div>
            <div class="meta-item">
                <span>Class / Stream</span>
                <strong><?php echo $class_details->name; ?></strong>
            </div>
            <div class="meta-item">
                <span>Academic Session / Period</span>
                <strong>
                    <?php 
                        if ($active_term) {
                            echo $active_term->term_name . ' (' . $active_term->academic_year . ')'; 
                        } else {
                            echo 'Active Session';
                        }
                    ?>
                </strong>
            </div>
            <div class="meta-item">
                <span>Student ID Reference</span>
                <strong>#ST-<?php echo str_pad($student['student_id'], 4, '0', STR_PAD_LEFT); ?></strong>
            </div>
        </div>

        <table class="marks-table">
            <thead>
                <tr>
                    <th>Subject Name / Code</th>
                    <th class="text-center">Assess 1</th>
                    <th class="text-center">Assess 2</th>
                    <th class="text-center">Assess 3</th>
                    <?php if($report_type == 'end'): ?>
                        <th class="text-center">Exam Score</th>
                    <?php endif; ?>
                    <th class="text-center">Total Score</th>
                    <th class="text-center">Grade</th>
                    <th>Teacher Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $grand_total = 0;
                $subject_count = count($scores);
                foreach($scores as $s): 
                    $grand_total += $s['total'];
                ?>
                <tr>
                    <td class="font-bold"><?php echo $s['subject_name']; ?> <span style="font-size:10px; color:#64748b;">[<?php echo $s['subject_code']; ?>]</span></td>
                    <td class="text-center"><?php echo $s['c1']; ?></td>
                    <td class="text-center"><?php echo $s['c2']; ?></td>
                    <td class="text-center"><?php echo $s['c3']; ?></td>
                    <?php if($report_type == 'end'): ?>
                        <td class="text-center"><?php echo $s['exam']; ?></td>
                    <?php endif; ?>
                    <td class="text-center font-bold" style="background-color: #f1f5f9;"><?php echo $s['total']; ?></td>
                    <td class="text-center font-bold" style="color:#1e3a8a;"><?php echo $s['grade']; ?></td>
                    <td style="font-size: 11px; italic;"><?php echo !empty($s['comment']) ? $s['comment'] : $s['remark']; ?></td>
                </tr>
                <?php endforeach; ?>
                
                <tr style="background-color:#f1f5f9; font-size:14px;">
                    <td colspan="<?php echo ($report_type == 'end') ? '4' : '3'; ?>" class="font-bold text-right" style="padding:12px;">Summary Performance Metrics:</td>
                    <td colspan="2" class="font-bold text-center" style="background:#e2e8f0;">
                        Avg: <?php echo ($subject_count > 0) ? round($grand_total / $subject_count, 1) : 0; ?>%
                    </td>
                    <td colspan="2" class="font-bold text-center" style="background:#cbd5e1; color:#1e3a8a;">
                        Total Weight: <?php echo $grand_total; ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="signature-footer">
            <div class="sig-box">
                <div class="sig-line"></div>
                <strong>Class Teacher Signature</strong>
            </div>
            <div class="sig-box">
                <div class="sig-line"></div>
                <strong>Head Teacher Endorsement</strong>
            </div>
            <div class="sig-box">
                <div class="sig-line"></div>
                <strong>Official School Stamp</strong>
            </div>
        </div>

    </div>
    <?php endforeach; ?>

</body>
</html>