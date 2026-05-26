<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>
<link rel="stylesheet" href="https://unpkg.com/tippy.js@6/themes/light-border.css"/>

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


<?php 
// Global single database pull to assign currency context efficiently
$currency_symbol = $this->db->get_where('settings', array('type' => 'currency'))->row()->description;
?>

<div class="row">
    
    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box admin-stat-card">
            <div class="card-flex-wrapper">
                <div>
                    <span class="card-meta-label"><?php echo get_phrase('Students');?></span>
                    <h3 class="card-numeric-display counter"><?php echo $this->db->count_all_results('student');?></h3>
                </div>
                <div class="card-icon-container" style="background: #eff6ff;">
                    <i class="ti-user" style="color: #2563eb;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box admin-stat-card">
            <div class="card-flex-wrapper">
                <div>
                    <span class="card-meta-label"><?php echo get_phrase('Teachers');?></span>
                    <h3 class="card-numeric-display counter"><?php echo $this->db->count_all_results('teacher');?></h3>
                </div>
                <div class="card-icon-container" style="background: #ecfdf5;">
                    <i class="ti-id-badge" style="color: #059669;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box admin-stat-card">
            <div class="card-flex-wrapper">
                <div>
                    <span class="card-meta-label"><?php echo get_phrase('parents');?></span>
                    <h3 class="card-numeric-display counter"><?php echo $this->db->count_all_results('parent');?></h3>
                </div>
                <div class="card-icon-container" style="background: #faf5ff;">
                    <i class="ti-heart" style="color: #9333ea;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box admin-stat-card">
            <div class="card-flex-wrapper">
                <div>
                    <span class="card-meta-label"><?php echo get_phrase('assignment');?></span>
                    <h3 class="card-numeric-display counter"><?php echo $this->db->count_all_results('assignment');?></h3>
                </div>
                <div class="card-icon-container" style="background: #f0fdfa;">
                    <i class="ti-book" style="color: #0d9488;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box admin-stat-card">
            <div class="card-flex-wrapper">
                <div>
                    <span class="card-meta-label"><?php echo get_phrase('Expense');?></span>
                    <h3 class="card-numeric-display text-danger">
                        <?php 
                        $this->db->select_sum('amount');
                        $this->db->from('pool_account');
                        $this->db->where('type', 'expense');
                        $query = $this->db->get();
                        $expense_amount = $query->row()->amount;
                        echo $currency_symbol . ' ' . number_format($expense_amount);
                        ?>
                    </h3>
                </div>
                <div class="card-icon-container" style="background: #fef2f2;">
                    <i class="ti-money" style="color: #dc2626;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box admin-stat-card">
            <div class="card-flex-wrapper">
                <div>
                    <span class="card-meta-label"><?php echo get_phrase('Income');?></span>
                    <h3 class="card-numeric-display text-success">
                        <?php 
                        $this->db->select_sum('amount');
                        $this->db->from('pool_account');
                        $this->db->where('type', 'income');
                        $query = $this->db->get();
                        $income_amount = $query->row()->amount; 
                        echo $currency_symbol . ' ' . number_format($income_amount);
                        ?>
                    </h3>
                </div>
                <div class="card-icon-container" style="background: #f0fdf4;">
                    <i class="ti-wallet" style="color: #16a34a;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box admin-stat-card">
            <div class="card-flex-wrapper">
                <div>
                    <span class="card-meta-label"><?php echo get_phrase('Admin');?></span>
                    <h3 class="card-numeric-display counter"><?php echo $this->db->count_all_results('admin');?></h3>
                </div>
                <div class="card-icon-container" style="background: #f8fafc;">
                    <i class="ti-shield" style="color: #475569;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6" style="margin-bottom: 20px;">
        <div class="white-box admin-stat-card">
            <div class="card-flex-wrapper">
                <div>
                    <span class="card-meta-label"><?php echo get_phrase('Attendance');?></span>
                    <h3 class="card-numeric-display counter">
                        <?php 
                        $check_daily_attendance = array('date' => date('Y-m-d'), 'status' => '1');
                        $get_attendance_information = $this->db->get_where('attendance', $check_daily_attendance);
                        echo $get_attendance_information->num_rows();
                        ?>
                    </h3>
                </div>
                <div class="card-icon-container" style="background: #fff7ed;">
                    <i class="ti-check-box" style="color: #ea580c;"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
/* Admin Modern Framework Cards */
.admin-stat-card {
    border-radius: 12px !important; 
    padding: 24px !important; 
    border: 1px solid #e2e8f0 !important; 
    background: #ffffff !important; 
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01), 0 2px 4px -1px rgba(0,0,0,0.01) !important;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

/* Hover Interface Transformations */
.admin-stat-card:hover {
    transform: translateY(-3px) !important;
    box-shadow: 0 10px 15px -3px rgba(1, 27, 66, 0.05), 0 4px 6px -2px rgba(1, 27, 66, 0.02) !important;
    border-color: #cbd5e1 !important;
}

/* Functional Flex Layout Layout Alignment Engine */
.card-flex-wrapper {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
}

/* Typography Label Management Elements */
.card-meta-label {
    display: block !important; 
    text-transform: uppercase !important; 
    font-size: 11px !important; 
    font-weight: 700 !important; 
    color: #64748b !important; 
    letter-spacing: 0.8px !important; 
    margin-bottom: 6px !important;
}

/* Core Values Statistical Presentation Number */
.card-numeric-display {
    margin: 0 !important; 
    font-size: 24px !important; 
    font-weight: 700 !important; 
    color: #011b42 !important; 
    font-family: 'Inter', -apple-system, sans-serif !important;
    letter-spacing: -0.5px !important;
}

/* Clean Dynamic Contextual App Icon Containers */
.card-icon-container {
    width: 46px !important; 
    height: 46px !important; 
    border-radius: 10px !important; 
    display: flex !important; 
    align-items: center !important; 
    justify-content: center !important;
}

.card-icon-container i {
    font-size: 18px !important;
    font-weight: 600 !important;
}
</style>
<?php 
    // Fetch active term configurations cleanly first
    $active_term = $this->db->get_where('academic_terms', array('status' => 'open'))->row();
    $active_term_id = $active_term ? $active_term->id : 0;

    // 1. Fetch 3 random students who actually owe money based on category pricing matrices
    // Sub-query compilation to match student payments against expected class_id + student_category_id costs
    $debtors_query = "
        SELECT s.*, 
               (COALESCE(fs.amount, 0) + s.arrears) - COALESCE(pa.total_paid, 0) AS calculated_balance
        FROM student s
        JOIN fee_structures fs ON s.class_id = fs.class_id AND s.student_category_id = fs.student_category_id
        LEFT JOIN (
            SELECT student_id, SUM(amount) AS total_paid 
            FROM pool_account 
            WHERE type = 'income' AND term_id = ?
            GROUP BY student_id
        ) pa ON s.student_id = pa.student_id
         WHERE s.enrollment_status = 'active'
        HAVING calculated_balance > 0
        ORDER BY RAND()
        LIMIT 3
    ";
    $random_debtors = $this->db->query($debtors_query, array($active_term_id))->result_array();

    if(!empty($random_debtors)):
?>
<div class="row no-print">
    <div class="col-md-12">
        <div class="alert alert-danger" style="background-color: #f2dede; border-color: #ebccd1; color: #a94442;">
            <h4 style="margin-top:0;"><i class="entypo-attention"></i> <strong>Follow-up Needed:</strong> Random Debtor Spotlight</h4>
            <ul style="list-style: none; padding-left: 0;">
                <?php foreach($random_debtors as $debtor): 
                    $d_class = $this->db->get_where('class', array('class_id' => $debtor['class_id']))->row();
                ?>
                    <li style="margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between; max-width: 600px;">
                        <div>
                            <i class="entypo-dot"></i> 
                            <strong><?php echo strtoupper($debtor['sname'].' '.$debtor['lname']); ?></strong> 
                            (<?php echo $d_class ? $d_class->name : 'Unassigned'; ?>) 
                            is in arrears of <strong>UGX <?php echo number_format($debtor['calculated_balance']); ?></strong>.
                        </div>
                        <div>
                            <a href="<?php echo base_url(); ?>index.php/payment/index/<?php echo $debtor['student_id']; ?>" class="btn btn-xs btn-default">Go to Account</a>
                            <a href="<?php echo base_url(); ?>index.php/payment/test_parent_email/<?php echo $debtor['student_id']; ?>" class="btn btn-xs btn-primary" style="margin-left:5px;" onclick="return confirm('Send automated statement email to this parent?');"><i class="entypo-mail"></i> Email</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">

    <div class="col-md-6">
        <div class="white-box" style="padding-bottom: 15px;">
            <h4><b>Weekly Students Attendance</b></h4>

            <label><strong>Filter by Class:</strong></label>
            <select id="attendanceClassFilter" class="form-control" style="width:250px; margin-bottom:15px;">
                <option value="">All Classes</option>
                <?php foreach($classes as $class): ?>
                    <option value="<?php echo $class->class_id; ?>">
                        <?php echo $class->name; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <canvas id="attendanceChart"></canvas>
            
            <div style="margin-top: 15px; border-top: 1px solid #f1f2f7; padding-top: 12px; display: flex; justify-content: space-around; background: #fafafa; border-radius: 4px; padding: 10px;">
                <div class="text-center">
                    <span class="text-muted" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Today's Present Students</span>
                    <h4 style="margin: 5px 0 0 0; color: #011b42; font-weight: 700;" id="sum-total-present">0</h4>
                </div>
                <div style="border-left: 1px solid #e4e7ea;"></div>
                <div class="text-center">
                    <span class="text-muted" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Today's Absent Students</span>
                    <h4 style="margin: 5px 0 0 0; color: #ff0000; font-weight: 700;" id="sum-total-absent">0</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="white-box" style="padding-bottom: 15px;">
            <h4><b>Financial Cash Flow (Income vs Expense)</b></h4>
            <div style="margin-bottom:15px;">
                <label><strong>Filter Overview:</strong></label>
                <select id="financialTimelineFilter" class="form-control" style="width:250px;">
                    <option value="">6-Month Consolidated Ledger</option>
                </select>
            </div>
            <canvas id="combinedFinancialChart"></canvas>
            
            <div style="margin-top: 15px; border-top: 1px solid #f1f2f7; padding-top: 12px; background: #f0fdf4; border-radius: 4px; padding: 10px; display: flex; justify-content: space-around;">
                <div class="text-center">
                    <span class="text-muted" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Total Income (Graph)</span>
                    <h4 style="margin: 5px 0 0 0; color: #00a651; font-weight: 700;" id="sum-total-payments"><?php echo $currency_symbol;?> 0</h4>
                </div>
                <div style="border-left: 1px solid #e4e7ea;"></div>
                <div class="text-center">
                    <span class="text-muted" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Total Expenses (Graph)</span>
                    <h4 style="margin: 5px 0 0 0; color: #d9534f; font-weight: 700;" id="sum-total-expenses"><?php echo $currency_symbol;?> 0</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="white-box">
            <div id="dashboardCalendar" style="width:100%;"></div>
            <div id="eventListContainer" style="margin-top:10px;">
                <p style="font-weight:600;">📅 Public Holidays & Events</p>
                <div id="eventList" style="display:flex; gap:10px; overflow-x:auto; padding:10px 0;"></div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="white-box" style="padding-bottom: 15px;">
            <h4><b>School Expense Breakdown</b></h4>
            <label><strong>Filter by Date:</strong></label>
            <select id="expenseFilter" class="form-control" style="width:250px; margin-bottom:15px;">
                <option value="">As Per Today</option>
                <?php foreach($classes as $class): ?>
                    <option value="<?php echo $class->class_id; ?>">
                        <?php echo $class->name; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <canvas id="expenseChart"></canvas>
            
            <div style="margin-top: 15px; border-top: 1px solid #f1f2f7; padding-top: 12px; background: #fff5f5; border-radius: 4px; padding: 10px; text-align: center;">
                <span class="text-muted" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Unique Expense Items Categories Logged</span>
                <h3 style="margin: 5px 0 0 0; color: #d9534f; font-weight: 700;" id="total-expense-categories">0</h3>
            </div>
        </div>
    </div>
</div>

<?php
/* =============================
    WEEKLY ATTENDANCE LOGIC
============================= */
$labels = [];
$presentData = [];
$absentData = [];

$total_students = $this->db->count_all('student');

for ($i=6; $i>=0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('D', strtotime($date));

    // Count present
    $this->db->where(['date'=>$date,'status'=>1]);
    $present = $this->db->count_all_results('attendance');

    $presentData[] = $present;
    $absentData[] = max(0, $total_students - $present);
}

/* =============================
    EXPENSE PIE CHART DATA
============================= */
$expense_labels = [];
$expense_data = [];
$expenses = $this->db->get_where('pool_account', ['type' => 'expense'])->result_array();
foreach($expenses as $e){
    $expense_labels[] = !empty($e['title']) ? $e['title'] : (!empty($e['description']) ? $e['description'] : 'General Expense');
    $expense_data[]   = floatval($e['amount']);
}

/* =============================
    COMBINED GRAPH (SMART STRUCTURAL STRING FIX)
============================= */
$fin_labels = [];
$fin_income = [];
$fin_expense = [];

$all_financials = $this->db->get('pool_account')->result_array();

for ($i = 5; $i >= 0; $i--) {
    $target_month_key = date('Y-m', strtotime("-$i months")); // e.g. "2026-05"
    $fin_labels[]     = date('M Y', strtotime("-$i months"));
    
    $month_income_sum = 0;
    $month_expense_sum = 0;
    
    foreach($all_financials as $row) {
        $row_date_key = '';
        $raw_time = trim($row['timestamp']);
        
        if (empty($raw_time)) {
            continue;
        }

        if (is_numeric($raw_time)) {
            // standard UNIX int timestamp
            $row_date_key = date('Y-m', $raw_time);
        } else {
            // string date (e.g., '15-05-2026' or '2026-05-15')
            // handle slash swaps just in case to avoid strtotime parsing glitches
            $clean_time = str_replace('/', '-', $raw_time);
            $parsed_stamp = strtotime($clean_time);
            if ($parsed_stamp !== false) {
                $row_date_key = date('Y-m', $parsed_stamp);
            }
        }
        
        if ($row_date_key === $target_month_key) {
            if ($row['type'] === 'income') {
                $month_income_sum += floatval($row['amount']);
            } elseif ($row['type'] === 'expense') {
                $month_expense_sum += floatval($row['amount']);
            }
        }
    }
    
    $fin_income[]  = $month_income_sum;
    $fin_expense[] = $month_expense_sum;
}
?>

<script>
var currencySymbol = "<?php echo $currency_symbol; ?>";

function formatNumber(num) {
    return num.toLocaleString();
}

/* =============================
   ATTENDANCE BAR CHART
============================= */
var ctx = document.getElementById('attendanceChart');
var attendanceChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [
            {
                label: 'Present',
                data: <?php echo json_encode($presentData); ?>,
                backgroundColor: '#011b42'
            },
            {
                label: 'Absent',
                data: <?php echo json_encode($absentData); ?>,
                backgroundColor: 'red'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: { display: true, text: 'Number of Students' }
            },
            x: {
                title: { display: true, text: 'Day of Week' }
            }
        }
    }
});

function calculateAttendanceTotals() {
    let presentDataset = attendanceChart.data.datasets[0].data;
    let absentDataset = attendanceChart.data.datasets[1].data;
    
    let todayPresent = presentDataset.length > 0 ? presentDataset[presentDataset.length - 1] : 0;
    let todayAbsent = absentDataset.length > 0 ? absentDataset[absentDataset.length - 1] : 0;
    
    document.getElementById('sum-total-present').innerText = formatNumber(todayPresent);
    document.getElementById('sum-total-absent').innerText = formatNumber(todayAbsent);
}

document.getElementById('attendanceClassFilter').addEventListener('change', function () {
    var classId = this.value;
    fetch("<?php echo base_url('admin/get_attendance_chart'); ?>?class_id=" + classId)
        .then(response => response.json())
        .then(data => {
            attendanceChart.data.labels = data.labels;
            attendanceChart.data.datasets[0].data = data.present;
            attendanceChart.data.datasets[1].data = data.absent;
            attendanceChart.update();
            calculateAttendanceTotals();
        })
        .catch(error => console.error('Error fetching attendance data:', error));
});

/* =============================
   EXPENSE PIE CHART
============================= */
var expenseChart = new Chart(document.getElementById('expenseChart'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($expense_labels); ?>,
        datasets: [{
            data: <?php echo json_encode($expense_data); ?>,
            backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF','#FF9F40']
        }]
    }
});

function calculateExpensePieCategories() {
    let totalCategories = expenseChart.data.labels.length;
    document.getElementById('total-expense-categories').innerText = totalCategories;
}

/* =============================
   COMBINED CASH FLOW CHART (GROUPED BAR)
============================= */
var combinedFinCtx = document.getElementById('combinedFinancialChart').getContext('2d');
var combinedFinancialChart = new Chart(combinedFinCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($fin_labels); ?>,
        datasets: [
            {
                label: 'Income Collections (' + currencySymbol + ')',
                data: <?php echo json_encode($fin_income); ?>,
                backgroundColor: 'rgba(40, 167, 69, 0.75)', 
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            },
            {
                label: 'Expenses Paid (' + currencySymbol + ')',
                data: <?php echo json_encode($fin_expense); ?>,
                backgroundColor: 'rgba(217, 83, 79, 0.75)', 
                borderColor: 'rgba(217, 83, 79, 1)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                mode: 'index',
                intersect: false,
                callbacks: {
                    label: function(context) {
                        return context.dataset.label.split(' (')[0] + ': ' + currencySymbol + ' ' + context.parsed.y.toLocaleString();
                    }
                }
            }
        }
    }
});

function calculateFinancialTotals() {
    let incomeDataset = combinedFinancialChart.data.datasets[0].data;
    let expenseDataset = combinedFinancialChart.data.datasets[1].data;
    
    let sumIncome = incomeDataset.reduce((a, b) => a + b, 0);
    let sumExpense = expenseDataset.reduce((a, b) => a + b, 0);
    
    document.getElementById('sum-total-payments').innerText = currencySymbol + ' ' + formatNumber(sumIncome);
    document.getElementById('sum-total-expenses').innerText = currencySymbol + ' ' + formatNumber(sumExpense);
}

window.addEventListener('load', function() {
    calculateAttendanceTotals();
    calculateExpensePieCategories();
    calculateFinancialTotals();
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll('.counter');

    counters.forEach(counter => {
        const target = parseInt(counter.innerText);
        let count = 0;
        const speed = 20;

        const updateCount = () => {
            const increment = Math.ceil(target / 50);

            if (count < target) {
                count += increment;
                if (count > target) count = target;
                counter.innerText = count;
                setTimeout(updateCount, speed);
            } else {
                counter.innerText = target;
            }
        };

        counter.innerText = 0;
        updateCount();
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('dashboardCalendar');
    var eventList = document.getElementById('eventList');

    if (calendarEl) {
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 420,
            headerToolbar: {
                left: 'prev,next',
                center: 'title',
                right: ''
            },
            fixedWeekCount: false,
            showNonCurrentDates: true,
            events: {
                url: '<?php echo base_url("admin/get_circular_events"); ?>',
                method: 'GET'
            },
            dayCellDidMount: function(info) {
                let events = calendar.getEvents();
                events.forEach(function(event) {
                    let eventDate = event.startStr;
                    if (eventDate === info.date.toISOString().split('T')[0]) {
                        info.el.classList.add('event-glow-day');
                    }
                });
            },
            eventDidMount: function(info) {
                if (info.event.extendedProps.description) {
                    tippy(info.el, {
                        content: `
                            <div style="padding:5px;">
                                <strong>${info.event.title}</strong>
                                <hr style="margin:5px 0;">
                                <div>${info.event.extendedProps.description}</div>
                            </div>
                        `,
                        allowHTML: true,
                        theme: 'light-border',
                        placement: 'top'
                    });
                }
            },
            datesSet: function(dateInfo) {
                loadMonthEvents(dateInfo.start);
            }
        });
        
        calendar.render();

        function loadMonthEvents(date) {
            var year  = date.getFullYear();
            var month = ("0" + (date.getMonth() + 1)).slice(-2);

            fetch(`<?php echo base_url("admin/get_month_circulars"); ?>?year=${year}&month=${month}`)
                .then(response => response.json())
                .then(data => {
                    eventList.innerHTML = '';
                    if (data.length === 0) {
                        eventList.innerHTML = '<li class="list-group-item text-muted">No events this month.</li>';
                        return;
                    }
                    data.forEach(event => {
                        eventList.innerHTML += `
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>📌 ${event.title}</strong><br>
                                    <small class="text-muted">${event.date}</small><br>
                                </div>
                            </li>
                        `;
                    });
                });
        }
    }
});
</script>

<style>
#dashboardCalendar {
    min-height: 420px;
}
.fc {
    width: 100% !important;
}
.white-box {
    overflow: hidden;
}
.fc-day-today {
    background-color: #011b42 !important;
    color: white !important;
}
.tippy-box {
    border-radius:0 px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
</style>
<!-- =====================================================
     FINANCIAL REPORT SECTION
     ADD THIS BELOW YOUR CHARTS SECTION
===================================================== -->

<?php

/* =====================================================
   EXPECTED FEES
===================================================== */

$total_expected_fees = 0;

$students = $this->db->get('student')->result_array();

foreach($students as $student){

    if(isset($student['fee']))
    {
        $total_expected_fees += floatval($student['fee']);
    }
}

/* =====================================================
   TOTAL ARREARS
===================================================== */

$this->db->select_sum('arrears');

$total_arrears =
floatval(
$this->db
->get('student')
->row()
->arrears ?? 0
);

/* =====================================================
   TOTAL COLLECTIONS
===================================================== */

$this->db->select_sum('amount');
$this->db->where('type','income');

$total_collections =
floatval(
$this->db
->get('pool_account')
->row()
->amount ?? 0
);

/* =====================================================
   TOTAL EXPENSES
===================================================== */

$this->db->select_sum('amount');
$this->db->where('type','expense');

$total_expenses =
floatval(
$this->db
->get('pool_account')
->row()
->amount ?? 0
);

/* =====================================================
   CASH BALANCE
===================================================== */

$cash_balance =
$total_collections - $total_expenses;

/* =====================================================
   PAYMENT PERFORMANCE
===================================================== */

$performance_rate = 0;

if($total_expected_fees > 0){

    $performance_rate =
    (($total_expected_fees - $total_arrears)
    / $total_expected_fees) * 100;
}

/* =====================================================
   FINANCIAL HEALTH STATUS
===================================================== */

$financial_status = "Excellent";
$status_color = "#00b894";

if($performance_rate < 80){
    $financial_status = "Average";
    $status_color = "#fdcb6e";
}

if($performance_rate < 60){
    $financial_status = "Critical";
    $status_color = "#d63031";
}

?>

