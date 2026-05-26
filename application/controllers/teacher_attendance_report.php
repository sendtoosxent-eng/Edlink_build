<!DOCTYPE html>
<html>
<head>
    <title>Staff Attendance Print - <?php echo $timestamp; ?></title>
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/bootstrap.css">
    <style>
        body { padding: 40px; background: #fff !important; }
        .print-header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
    </style>
</head>
<body onload="window.print()">

    <div class="print-header">
        <h2>EDLINK SCHOOL MANAGEMENT SYSTEM</h2>
        <h4>OFFICIAL STAFF ATTENDANCE REPORT</h4>
        <p>DATE: <strong><?php echo date('l, d F Y', strtotime($timestamp)); ?></strong></p>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Staff ID</th>
                <th>Staff Name</th>
                <th>Status</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $count = 1;
            $teachers = $this->db->get('teacher')->result_array();
            foreach($teachers as $row):
                $attn = $this->db->get_where('teacher_attendance', array('teacher_id' => $row['teacher_id'], 'timestamp' => $timestamp))->row();
            ?>
            <tr>
                <td><?php echo $count++; ?></td>
                <td><?php echo $row['teacher_number']; ?></td>
                <td><?php echo strtoupper($row['name']); ?></td>
                <td>
                    <?php 
                        if(!$attn) echo 'Not Marked';
                        else if($attn->status == 1) echo 'PRESENT';
                        else if($attn->status == 2) echo 'ABSENT';
                        else if($attn->status == 3) echo 'LATE';
                    ?>
                </td>
                <td><?php echo ($attn) ? $attn->remarks : ''; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="row" style="margin-top: 50px;">
        <div class="col-xs-6">
            <p>__________________________<br>Headteacher's Signature</p>
        </div>
        <div class="col-xs-6 text-right">
            <p>Printed on: <?php echo date('d/m/Y H:i'); ?></p>
        </div>
    </div>

</body>
</html>