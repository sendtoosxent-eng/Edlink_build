<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

<div class="row bg-title no-print">
    <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
        <h4 class="page-title"> Student Financial Ledger</h4>
    </div>
    <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12 text-right">
        <button onclick="window.print();" class="btn btn-default btn-outline"><i class="ti-printer"></i> Print Report</button>
    </div>
</div>

<div class="row">
    <?php
    // Calculate global aggregated values directly from student profile sets
    $this->db->select_sum('arrears');
    $this->db->where('enrollment_status', 'active');
    $total_global_arrears = $this->db->get('student')->row()->arrears;

    // Get total collections from pool account to balance summary metrics
    $this->db->select_sum('amount');
    $this->db->where('type', 'income');
    $total_global_received = $this->db->get('pool_account')->row()->amount;

    $currency_symbol = $this->db->get_where('settings', array('type' => 'currency'))->row()->description;
    if(empty($currency_symbol)) { $currency_symbol = "UGX"; }
    ?>
    <div class="col-md-6 col-sm-12">
        <div class="white-box" style="border-left: 4px solid #00a651;">
            <span class="text-muted text-uppercase" style="font-size: 11px; font-weight:600; letter-spacing: 0.5px;">Total Revenue Collected</span>
            <h2 style="margin: 5px 0 0 0; color: #00a651; font-weight: 700;"><?php echo $currency_symbol; ?> <?php echo number_format($total_global_received); ?></h2>
        </div>
    </div>
    <div class="col-md-6 col-sm-12">
        <div class="white-box" style="border-left: 4px solid #d9534f;">
            <span class="text-muted text-uppercase" style="font-size: 11px; font-weight:600; letter-spacing: 0.5px;">Outstanding Total Arrears</span>
            <h2 style="margin: 5px 0 0 0; color: #d9534f; font-weight: 700;"><?php echo $currency_symbol; ?> <?php echo number_format($total_global_arrears); ?></h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="white-box">
            <h3 class="box-title" style="margin-bottom: 20px;">Comprehensive Student Statement</h3>
            
            <div class="table-responsive">
                <table id="studentPaymentReportTable" class="table table-striped table-bordered layman-table">
                    <thead>
                        <tr style="background: #011b42; color: #ffffff;">
                            <th style="color: #fff;">Student Name</th>
                            <th style="color: #fff;">Class</th>
                            <th style="color: #fff;" class="text-right">Total Paid (<?php echo $currency_symbol; ?>)</th>
                            <th style="color: #fff;" class="text-right">Arrears Balance (<?php echo $currency_symbol; ?>)</th>
                            <th style="color: #fff;" class="text-center no-print">Status</th>
                            <th style="color: #fff;" class="text-center no-print">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Safely query all active student rows
                        $students = $this->db->get('student')->result_array();
                        
                        foreach($students as $row):
                            // Resolve the structural class matching name
                            $class_data = $this->db->get_where('class', array('class_id' => $row['class_id']))->row();
                            $class_name = isset($class_data->name) ? $class_data->name : 'N/A';

                            // Dynamically sum the total payments made by this specific student from invoice/payment tables
                            $this->db->select_sum('amount');
                            $this->db->where('student_id', $row['student_id']);
                            $payment_query = $this->db->get('payment'); 
                            $total_paid = floatval($payment_query->row()->amount);
                            
                            $arrears = floatval($row['arrears']);
                        ?>
                        <tr>
                            <td style="font-weight: 600; text-transform: uppercase;">
                                <?php echo $row['sname'] . ' ' . $row['lname']; ?>
                            </td>
                            <td>
                                <span class="label label-info"><?php echo $class_name; ?></span>
                            </td>
                            <td class="text-right" style="font-weight: 600; color: #2b7a4b;">
                                <?php echo number_format($total_paid); ?>
                            </td>
                            <td class="text-right" style="font-weight: 600; color: <?php echo ($arrears > 0) ? '#d9534f' : '#2b7a4b'; ?>;">
                                <?php echo number_format($arrears); ?>
                            </td>
                            <td class="text-center no-print">
                                <?php if($arrears <= 0): ?>
                                    <span class="label label-success">Cleared</span>
                                <?php else: ?>
                                    <span class="label label-danger">Owing</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center no-print">
                                <a href="<?php echo base_url(); ?>index.php/payment/index/<?php echo $row['student_id']; ?>" class="btn btn-xs btn-default btn-outline">
                                    <i class="ti-wallet"></i> View Profile
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs4@1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-buttons-bs4@2.4.1/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-buttons/js/buttons.html5.min.js"></script>

<script>
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#studentPaymentReportTable')) {
        $('#studentPaymentReportTable').DataTable().destroy();
    }

    var reportTable = $('#studentPaymentReportTable').DataTable({
        "paging": true,
        "ordering": true,
        "info": true,
        "searching": true,
        "pageLength": 25,
        // DOM configuration changes layout to align Search Box (f) and Buttons (B) in the same row
        "dom": "<'row no-print'<'col-sm-4'l><'col-sm-8 text-right'fB>>" +
               "<'row'<'col-sm-12'tr>>" +
               "<'row no-print'<'col-sm-5'i><'col-sm-7'p>>",
        "buttons": [
            {
                extend: 'excelHtml5',
                text: ' Export to Excel',
                className: 'btn btn-success btn-sm search-excel-btn-align',
                title: 'Student_Financial_Ledger_Report_' + new Date().toISOString().slice(0,10),
                exportOptions: {
                    columns: [0, 1, 2, 3] 
                }
            }
        ],
        "language": {
            "search": " Search Filter: "
        }
    });
});
</script>

<style>
/* Style adjustments to format layout positions */
.white-box {
    background: #ffffff;
    padding: 25px;
    margin-bottom: 25px;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.layman-table th {
    padding: 12px 10px !important;
    font-size: 13px;
    letter-spacing: 0.3px;
}
.layman-table td {
    vertical-align: middle !important;
    padding: 10px !important;
}

/* Align Excel button directly to the right side of the filter input block */
.dataTables_filter {
    display: inline-block !important;
    margin-right: 10px;
}
.dt-buttons {
    display: inline-block !important;
    vertical-align: top;
}
.buttons-excel {
    background-color: #22c55e !important;
    border-color: #16a34a !important;
    color: #16a34a !important;
    font-weight: 600 !important;
    padding: 5px 12px !important;
    border-radius: 4px !important;
    height: 34px; /* Matches bootstrap default control height inputs perfectly */
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    transition: all 0.2s;
}
.buttons-excel:hover {
    background-color: #16a34a !important;
    border-color: #15803d !important;
}

/* Print styling handling logic context boundaries cleanly */
@media print {
    body {
        background: #fff !important;
        color: #000 !important;
    }
    .no-print, .dataTables_filter, .dataTables_length, .dataTables_pagination, .pagination, .dataTables_info, .dt-buttons {
        display: none !important;
    }
    .white-box {
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    table {
        border-collapse: collapse !important;
        width: 100% !important;
    }
    th, td {
        border: 1px solid #ccc !important;
    }
}
</style>