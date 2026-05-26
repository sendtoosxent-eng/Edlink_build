<div class="print-only-header" style="display:none; text-align:center; margin-bottom: 20px;">
    <img src="<?php echo base_url(); ?>uploads/logo.png" style="max-height : 60px;">
    <h2><?php echo $this->db->get_where('settings', array('type' => 'system_name'))->row()->description; ?></h2>
    <p><?php echo $this->db->get_where('settings', array('type' => 'address'))->row()->description; ?> | Tel: <?php echo $this->db->get_where('settings', array('type' => 'phone'))->row()->description; ?></p>
    <hr style="border: 1px solid #000;">
    <h3>STUDENT REPORT LIST</h3>
    <p>Generated on: <?php echo date('d M, Y H:i A'); ?></p>
</div>
<div class="row no-print">
    <div class="col-md-12">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="panel-title"><strong>Advanced Student Filter</strong></div>
            </div>
            <?php 
$total_students = 0;
$total_balance = 0;
?>
            <div class="panel-body">
                <?php echo form_open(base_url() . 'index.php/report/student_report'); ?>
                <div class="row">
                    <div class="col-md-2">
                        <label>Class</label>
                        <select name="class_id" class="form-control">
                            <option value="">All Classes</option>
                            <?php $classes = $this->db->get('class')->result_array();
                            foreach($classes as $c): ?>
                                <option value="<?php echo $c['class_id'];?>" <?php if($this->input->post('class_id') == $c['class_id']) echo 'selected';?>>
                                    <?php echo $c['name'];?>
                                </option>
                            <?php endforeach;?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Stream (Section)</label>
                        <select name="section_id" class="form-control">
                            <option value="">All Streams</option>
                            <?php $sections = $this->db->get('section')->result_array();
                            foreach($sections as $s): ?>
                                <option value="<?php echo $s['section_id'];?>" <?php if($this->input->post('section_id') == $s['section_id']) echo 'selected';?>>
                                    <?php echo $s['name'];?>
                                </option>
                            <?php endforeach;?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Gender</label>
                        <select name="gender" class="form-control">
                            <option value="">All</option>
                            <option value="male" <?php if($this->input->post('gender') == 'male') echo 'selected';?>>Male</option>
                            <option value="female" <?php if($this->input->post('gender') == 'female') echo 'selected';?>>Female</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Residence</label>
                        <select name="residence" class="form-control">
                            <option value="">All</option>
                            <option value="boarding" <?php if($this->input->post('residence') == 'boarding') echo 'selected';?>>Boarding</option>
                            <option value="day" <?php if($this->input->post('residence') == 'day') echo 'selected';?>>Day Scholar</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">All</option>
                            <option value="debtors" <?php if($this->input->post('status') == 'debtors') echo 'selected';?>>Debtors</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <br>
                        <button type="submit" class="btn btn-info btn-block">Search</button>
                    </div>
                </div>
                
                <div class="row" style="margin-top: 15px;">
                    <div class="col-md-12 text-right">
                        <button type="submit" formaction="<?php echo base_url();?>index.php/report/export_excel" class="btn btn-success btn-sm">
                            <i class="entypo-download"></i> Export Excel
                        </button>
                        <button type="button" onclick="window.print();" class="btn btn-primary btn-sm">
                            <i class="entypo-print"></i> Print Report
                        </button>
                        <a href="<?php echo base_url();?>index.php/report/student_report" class="btn btn-default btn-sm">Reset</a>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

<div class="row printable-area">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <?php $total_students = 0;
                $total_balance = 0;
                ?>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Class (Stream)</th>
                            <th>Residence</th>
                            <th>Phone</th>
                            <th class="text-right">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = $this->uri->segment(3) + 1; 
                        if(!empty($students)):
                            foreach($students as $row): 
                            $total_students++;
                            $total_balance +=$row['arrears']
                            
                            ?>
                            
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo strtoupper($row['sname'].' '.$row['lname']); ?></td>
                                <td><?php echo ucfirst($row['sex']); ?></td>
                                <td><?php echo $row['class_name']; ?> (<?php echo $row['section_name'] ?: 'No Stream'; ?>)</td>
                                <td>
                                    <?php echo ($row['dormitory_id'] > 0) ? 'Boarding' : 'Day Scholar'; ?>
                                </td>
                                <td><?php echo $row['phone']; ?></td>
                                <td class="text-right"><strong><?php echo number_format($row['arrears']); ?></strong></td>
                            </tr>
                            <?php endforeach; 
                        else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No students found for this selection.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div style="margin-top: 15px;">
    <h4><strong>Total Students: </strong> <?php echo $total_students; ?></h4>
    <h4><strong>Total Balance: </strong> <?php echo number_format($total_balance); ?></h4>
</div>
                
                <div class="no-print">
                    <?php echo $this->pagination->create_links(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<tfoot>
    <tr style="font-weight:bold; background:#f5f5f5;">
        <td colspan="6" class="text-right">TOTAL (ALL FILTERED)</td>
        <td class="text-right"><?php echo number_format($total_balance); ?></td>
    </tr>
</tfoot>
<style>
@media print {
    /* Hide non-report elements */
    .no-print, .main-menu, .header-alt, .panel-heading, .btn, .pagination, .footer, .sidebar-menu { 
        display: none !important; 
    }
    
    /* Show the print header */
    .print-only-header { 
        display: block !important; 
    }

    /* Expand the report area */
    .main-content { 
        margin-left: 0 !important; 
        width: 100% !important; 
        padding: 0 !important; 
    }
    
    /* Ensure table looks good on paper */
    .table-bordered th, .table-bordered td { 
        border: 1px solid #000 !important; 
        color: #000 !important;
        font-size: 11px;
    }
    
    .label {
        border: none !important;
        color: #000 !important;
        padding: 0 !important;
    }

    body {
        background-color: #fff !important;
    }
}.custom-pagination {
    display: flex;
    gap: 5px;
    list-style: none;
    padding-left: 0;
}

.custom-pagination li a,
.custom-pagination li span {
    display: block;
    padding: 6px 12px;
    border: 1px solid #007bff;
    color: #007bff;
    text-decoration: none;
    border-radius: 4px;
}

.custom-pagination li a:hover {
    background-color: #007bff;
    color: #fff;
}

.custom-pagination li.active span {
    background-color: #007bff;
    color: #fff;
    border-color: #007bff;
}
</style>