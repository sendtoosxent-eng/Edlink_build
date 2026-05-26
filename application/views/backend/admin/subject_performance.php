<div class="row no-print">
    <div class="col-md-12">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="panel-title">
                    <i class="entypo-chart-line"></i> Filter Performance by Subject
                </div>
            </div>
            <div class="panel-body">
                <?php echo form_open(base_url() . 'index.php/report/subject_performance'); ?>
                <div class="row">
                    <div class="col-md-4">
                        <label>Select Subject</label>
                        <select name="subject_id" class="form-control select2" required>
                            <option value="">Select a Subject</option>
                            <?php foreach($subjects as $sub): ?>
                                <option value="<?php echo $sub['subject_id'];?>" <?php if($this->input->post('subject_id') == $sub['subject_id']) echo 'selected';?>>
                                    <?php echo $sub['name'];?> (<?php echo $this->db->get_where('class', array('class_id' => $sub['class_id']))->row()->name; ?>)
                                </option>
                            <?php endforeach;?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <br>
                        <button type="submit" class="btn btn-info btn-block">Generate Report</button>
                    </div>
                    <div class="col-md-6 text-right">
                        <br>
                        <?php if($this->input->post('subject_id')): ?>
                            <button type="button" onclick="window.print()" class="btn btn-primary">
                                <i class="entypo-print"></i> Print Results
                            </button>
                            
                        <?php endif; ?>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Rank</th>
            <th>Student Name</th>
            <th>Class</th>
            <th>Class Scores (1,2,3)</th>
            <th>Exam</th>
            <th>Total (%)</th>
            <th>Grade</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $rank = $this->uri->segment(3) + 1;
        foreach($performance as $row): 
            $mark = $row['mark_obtained'];
            // Grading logic (D1 to F9)
            if($mark >= 90) $grade = 'D1';
            elseif($mark >= 80) $grade = 'D2';
            elseif($mark >= 70) $grade = 'C3';
            elseif($mark >= 60) $grade = 'C4';
            elseif($mark >= 50) $grade = 'C5';
            elseif($mark >= 45) $grade = 'C6';
            elseif($mark >= 40) $grade = 'P7';
            elseif($mark >= 35) $grade = 'P8';
            else $grade = 'F9';
        ?>
        <tr>
            <td><?php echo $rank++; ?></td>
            <td><?php echo strtoupper($row['sname'].' '.$row['lname']); ?></td>
            <td><?php echo $row['class_name']; ?></td>
            <td>
                <small>Combined Class Assessment</small>
            </td>
            <td><strong><?php echo $mark; ?></strong></td>
            <td>
                <span class="label <?php echo ($grade == 'F9') ? 'label-danger' : 'label-success'; ?>">
                    <?php echo $grade; ?>
                </span>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
                
                <div class="no-print">
                    <?php echo $this->pagination->create_links(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print, .btn, .pagination, .panel-heading { display: none !important; }
    table { width: 100% !important; border: 1px solid #000 !important; }
    th, td { border: 1px solid #000 !important; padding: 8px !important; }
    .label { border: none !important; color: #000 !important; font-weight: bold; }
}
</style>