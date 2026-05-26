<?php
// ==========================================
// 1. ACADEMIC PERIOD IDENTIFICATION
// ==========================================
$active_term = $this->db
    ->get_where('academic_terms', array('status' => 'open'))
    ->row();

$active_term_id = $active_term ? $active_term->id : 0;

// ==========================================
// 2. DYNAMIC EXPECTED FEES COMPUTATION 
// ==========================================
// We query the database to calculate the sum of tailored prices based on each student's mapped class and category combo
// DYNAMIC EXPECTED FEES COMPUTATION (Updated to filter out inactive students)
$expected_query = "
    SELECT SUM(fs.amount) AS total_expected 
    FROM student s
    JOIN fee_structures fs ON s.class_id = fs.class_id 
                          AND s.student_category_id = fs.student_category_id
    WHERE s.enrollment_status = 'active'
";
$expected_result = $this->db->query($expected_query)->row();
$expected = (!empty($expected_result) && $expected_result->total_expected > 0) ? $expected_result->total_expected : 0;

// ==========================================
// 3. REAL-TIME POOL LEDGER AGGREGATIONS
// ==========================================
// Sum total income entering the pool for the active open term
$this->db->select_sum('amount');
$this->db->where(array('type' => 'income', 'term_id' => $active_term_id));
$collected_row = $this->db->get('pool_account')->row();
$collected = $collected_row->amount ? $collected_row->amount : 0;

// Sum total operational spending escaping the pool for the active open term
$this->db->select_sum('amount');
$this->db->where(array('type' => 'expense', 'term_id' => $active_term_id));
$expenses_row = $this->db->get('pool_account')->row();
$expenses = $expenses_row->amount ? $expenses_row->amount : 0;

// ==========================================
// 4. FINANCIAL METRIC BALANCES
// ==========================================
$balance         = $collected - $expenses;
$arrears         = ($expected > $collected) ? ($expected - $collected) : 0;

$collection_rate = ($expected > 0) ? ($collected / $expected) * 100 : 0;
$total_students  = $this->db->count_all('student');

// ==========================================
// 5. TRANSACTION VOLUME COUNTERS
// ==========================================
$recent_income   = $this->db->where('type', 'income')->where('term_id', $active_term_id)->count_all_results('pool_account');
$recent_expenses = $this->db->where('type', 'expense')->where('term_id', $active_term_id)->count_all_results('pool_account');
?>

<style>
/* Modern Dashboard Styling */
.dash-card {
    background: #ffffff;
    border: 1px solid #eef2f5;
    border-radius: 0px;
    padding: 24px;
    margin-bottom: 24px;
    position: relative;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.dash-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.dash-card .card-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #8a99ad;
    margin-bottom: 6px;
}

.dash-card h2 {
    margin: 0 0 6px 0;
    font-size: 26px;
    font-weight: 700;
    color: #1e293b;
}

.dash-card p {
    margin: 0;
    font-size: 13px;
    color: #64748b;
}

.dash-card .dash-icon {
    position: absolute;
    right: 24px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 36px;
    padding: 12px;
    border-radius: 0%;
}

/* Accent Color Variations */
.accent-blue .dash-icon   { background: #e0f2fe; color: #0369a1; }
.accent-green .dash-icon  { background: #dcfce7; color: #15803d; }
.accent-purple .dash-icon { background: #f3e8ff; color: #6b21a8; }
.accent-red .dash-icon    { background: #fee2e2; color: #b91c1c; }
.accent-orange .dash-icon { background: #ffedd5; color: #c2410c; }

/* Section Box containers */
.section-box {
    background: #ffffff;
    border: 1px solid #eef2f5;
    border-radius: 0px;
    padding: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    margin-bottom: 24px;
}

.section-title {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 20px;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 10px;
}

/* Custom Progress Bar Override */
.custom-progress {
    height: 12px;
    border-radius: 0px;
    background-color: #f1f5f9;
    overflow: hidden;
    margin-bottom: 20px;
}
.custom-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #10b981, #059669);
    border-radius: 0px;
    transition: width 0.6s ease;
}

/* Modern Clean Tables */
.table-clean {
    width: 100%;
    margin-bottom: 0;
}
.table-clean th {
    font-weight: 600;
    color: #64748b;
    background-color: #f8fafc;
    border-bottom: 1px solid #e2e8f0 !important;
}
.table-clean td {
    color: #334155;
    vertical-align: middle !important;
    border-bottom: 1px solid #f1f5f9 !important;
}
</style>

<div class="row">

    <div class="col-md-4">
        <div class="dash-card accent-blue">
            <div class="card-label">Expected Fees</div>
            <h2>UGX <?php echo number_format($expected); ?></h2>
            <p>Total anticipated category-wise term revenue</p>
            <i class="entypo-target dash-icon"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dash-card accent-green">
            <div class="card-label">Fees Collected</div>
            <h2>UGX <?php echo number_format($collected); ?></h2>
            <p>Total cleared pool income deposits</p>
            <i class="entypo-credit-card dash-icon"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dash-card <?php echo ($balance >= 0) ? 'accent-green' : 'accent-red'; ?>">
            <div class="card-label">Net Pool Balance</div>
            <h2>UGX <?php echo number_format($balance); ?></h2>
            <p>Available liquid school capital</p>
            <i class="entypo-wallet dash-icon"></i>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="dash-card accent-red">
            <div class="card-label">Outstanding Arrears</div>
            <h2>UGX <?php echo number_format($arrears); ?></h2>
            <i class="entypo-warning dash-icon"></i>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="dash-card accent-orange">
            <div class="card-label">Total Expenses</div>
            <h2>UGX <?php echo number_format($expenses); ?></h2>
            <i class="entypo-direction dash-icon"></i>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="dash-card accent-purple">
            <div class="card-label">Collection Rate</div>
            <h2><?php echo number_format($collection_rate, 1); ?>%</h2>
            <i class="entypo-chart-pie dash-icon"></i>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="dash-card accent-blue">
            <div class="card-label">Total Students</div>
            <h2><?php echo number_format($total_students); ?></h2>
            <i class="entypo-users dash-icon"></i>
        </div>
    </div>
</div>

<div class="row">

    <div class="col-md-7">
        <div class="section-box">
            <div class="section-title">Fee Collection Metrics</div>
            
            <div style="display:flex; justify-content:space-between; margin-bottom: 6px;">
                <span style="font-weight:600; color:#475569;">Collection Progress</span>
                <span style="font-weight:700; color:#10b981;"><?php echo number_format($collection_rate, 1); ?>%</span>
            </div>
            
            <div class="custom-progress">
                <div class="custom-progress-bar" style="width: <?php echo min($collection_rate, 100); ?>%;"></div>
            </div>

            <table class="table table-clean">
                <tbody>
                    <tr>
                        <td><strong>Expected Target</strong></td>
                        <td class="text-right">UGX <?php echo number_format($expected); ?></td>
                    
                    <tr>
                        <td><strong>Collected Amount</strong></td>
                        <td class="text-right text-success"><strong>UGX <?php echo number_format($collected); ?></strong></td>
                    </tr>
                    <tr>
                        <td><strong>Operational Spend</strong></td>
                        <td class="text-right text-danger">UGX <?php echo number_format($expenses); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Net Vault Cash</strong></td>
                        <td class="text-right">
                            <span class="label <?php echo ($balance >= 0) ? 'label-success' : 'label-danger'; ?>" style="font-size:12px; padding: 4px 8px;">
                                UGX <?php echo number_format($balance); ?>
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-5">
        <div class="section-box">
            <div class="section-title">Academic & Ledger Info</div>
            
            <table class="table table-clean">
                <tbody>
                    <tr>
                        <td>Active Term</td>
                        <td class="text-right">
                            <span class="badge badge-info" style="background:#e0f2fe; color:#0369a1; font-weight:600; border:none; padding:5px 10px;">
                                <?php echo $active_term ? $active_term->term_name : 'None Open'; ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Active Students</td>
                        <td class="text-right"><strong><?php echo number_format($total_students); ?></strong> Enrolled</td>
                    </tr>
                    <tr>
                        <td>Income Enforcements</td>
                        <td class="text-right text-success"><?php echo number_format($recent_income); ?> Slips</td>
                    </tr>
                    <tr>
                        <td>Expense Vouchers</td>
                        <td class="text-right text-danger"><?php echo number_format($recent_expenses); ?> Slips</td>
                    </tr>
                    <tr>
                        <td>Account Status</td>
                        <td class="text-right">
                            <?php if($balance >= 0): ?>
                                <span class="label label-success" style="border-radius:0px; padding:3px 10px;">Stable Pool</span>
                            <?php else: ?>
                                <span class="label label-danger" style="border-radius:0px; padding:3px 10px;">Deficit Defaulter</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>