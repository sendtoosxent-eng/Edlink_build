<style>
/* Payroll Layout Containers */
.payroll-header-box {
    background: #ffffff;
    border: 1px solid #eef2f5;
    border-radius: 0px;
    padding: 20px 24px;
    margin-bottom: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.payroll-header-box h3 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 10px;
}

.payroll-header-box h3 i {
    color: #0284c7;
    background: #e0f2fe;
    padding: 8px;
    border-radius: 0px;
    font-size: 18px;
}

.payroll-container {
    background: #ffffff;
    border: 1px solid #eef2f5;
    border-radius: 0px;
    padding: 16px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    overflow: hidden;
}

/* Table Style Adjustments */
.table-payroll {
    width: 100%;
    margin-bottom: 0;
    border-collapse: separate;
}

.table-payroll thead th {
    font-weight: 600;
    color: #64748b;
    background-color: #f8fafc;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 0.5px;
    padding: 14px 16px !important;
    border-bottom: 2px solid #e2e8f0 !important;
    border-top: none !important;
}

.table-payroll tbody tr {
    transition: background-color 0.15s ease;
}

.table-payroll tbody tr:hover {
    background-color: #f8fafc;
}

.table-payroll tbody td {
    padding: 14px 16px !important;
    color: #334155;
    vertical-align: middle !important;
    border-bottom: 1px solid #f1f5f9 !important;
}

/* Pill Badge Variations */
.badge-pill-custom {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-weight: 600;
    font-size: 11px;
    padding: 5px 10px;
    border-radius: 0px;
}

.badge-paid {
    background-color: #dcfce7;
    color: #15803d;
}

.badge-unpaid {
    background-color: #fee2e2;
    color: #b91c1c;
}

/* Button UI Cleanups */
.btn-payroll-pay {
    background-color: #0284c7;
    color: #ffffff;
    font-weight: 600;
    font-size: 12px;
    border: none;
    padding: 6px 14px;
    border-radius: 0px;
    transition: background-color 0.2s;
}

.btn-payroll-pay:hover {
    background-color: #0369a1;
    color: #ffffff;
}

.btn-payroll-cleared {
    background-color: #f1f5f9;
    color: #94a3b8;
    font-weight: 600;
    font-size: 12px;
    border: 1px solid #e2e8f0;
    padding: 6px 14px;
    border-radius: 0px;
    cursor: not-allowed;
}
</style>

<div class="row">
    <div class="col-md-12">
        
        <!-- HEADER MODULE -->
        <div class="payroll-header-box">
            <h3>
                <i class="entypo-wallet"></i> 
                Monthly Payroll: <?php echo date('F, Y');?>
            </h3>
            <span class="text-muted" style="font-size: 13px; font-weight: 500;">
                Active Disbursement Period
            </span>
        </div>

        <!-- TABLE GRID WRAPPER -->
        <div class="payroll-container">
            <div class="table-responsive">
                <table class="table table-payroll">
                    <thead>
                        <tr>
                            <th>Teacher Name</th>
                            <th>Basic Salary</th>
                            <th>Month / Year</th>
                            <th>Payment Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $teachers = $this->db->get('teacher')->result_array();
                        foreach($teachers as $row):
                            // Check if paid for current month
                            $check = $this->db->get_where('teacher_payment', array(
                                'teacher_id' => $row['teacher_id'],
                                'month' => date('F'),
                                'year' => date('Y')
                            ))->row();
                        ?>
                        <tr>
                            <td>
                                <span style="font-weight: 600; color: #1e293b;"><?php echo $row['name'];?></span>
                            </td>
                            <td>
                                <span style="font-weight: 500; color: #475569;">UGX <?php echo number_format($row['joining_salary']);?></span>
                            </td>
                            <td>
                                <span class="text-muted"><?php echo date('F, Y');?></span>
                            </td>
                            <td>
                                <?php if($check): ?>
                                    <span class="badge-pill-custom badge-paid">
                                        <i class="entypo-check" style="font-size:10px;"></i> PAID
                                    </span>
                                <?php else: ?>
                                    <span class="badge-pill-custom badge-unpaid">
                                        UNPAID
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right">
                                <?php if(!$check): ?>
                                    <button type="button" class="btn btn-payroll-pay" onclick="showAjaxModal('<?php echo base_url();?>index.php/modal/popup/modal_pay_salary/<?php echo $row['teacher_id'];?>');">
                                        Process Payment
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-payroll-cleared" disabled>
                                        Cleared
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>