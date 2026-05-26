<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

<div class="row bg-title no-print">
    <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12">
        <h4 class="page-title">📈 Daily Collection Ledger</h4>
    </div>
</div>

<div class="row no-print" style="margin-bottom: 10px;">
    <div class="col-md-12">
        <div class="white-box" style="padding: 15px 20px; border-top: 3px solid #011b42;">
            <?php echo form_open(base_url() . 'index.php/report/daily_collection'); ?>
            <div class="row display-flex-align">
                <div class="col-md-4 col-sm-6">
                    <label style="font-weight: 600; color: #011b42; margin-bottom: 5px;">Select Statement Date</label>
                    <input type="date" name="date" class="form-control" value="<?php echo $selected_date; ?>" style="height: 38px;">
                </div>
                <div class="col-md-2 col-sm-6">
                    <button type="submit" class="btn btn-info" style="background-color: #011b42; border-color: #011b42; font-weight: 600; height: 38px; width: 100%; margin-top: 22px;">
                         Filter Results
                    </button>
                </div>
                <div class="col-md-6 col-sm-12 text-right class-mobile-top-margin">
                    <a href="<?php echo base_url();?>index.php/report/export_daily_excel/<?php echo $selected_date; ?>" class="btn btn-success" style="background-color: #22c55e; border-color: #16a34a; font-weight: 600; height: 38px; padding: 8px 16px; margin-top: 22px;">
                         Export to Excel
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-default btn-outline" style="height: 38px; margin-top: 22px; margin-left: 5px;">
                        <i class="ti-printer"></i> Print Report
                    </button>
                </div>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<div class="row">
    <?php
    // Pre-calculate running aggregate variables explicitly from array dataset references
    $total_collection_sum = 0;
    foreach($collections as $sum_row) {
        $total_collection_sum += $sum_row['amount'];
    }
    ?>
    <div class="col-md-12 col-sm-12">
        <div class="white-box" style="border-left: 4px solid #011b42; background: #fafafa;">
            <span class="text-muted text-uppercase" style="font-size: 11px; font-weight:600; letter-spacing: 0.5px; color: #011b42;">Selected Date Revenue Tally</span>
            <h2 style="margin: 5px 0 0 0; color: #011b42; font-weight: 700;">
                UGX <?php echo number_format($total_collection_sum); ?>
            </h2>
            <small class="text-muted">Statement logs executed for date: <strong><?php echo date('d-M-Y', strtotime($selected_date)); ?></strong></small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="white-box">
            <h3 class="box-title" style="margin-bottom: 20px;">Comprehensive Chronological Receipts</h3>
            
            <div class="table-responsive">
                <table id="dailyCollectionReportTable" class="table table-striped table-bordered layman-table">
                    <thead>
                        <tr style="background: #011b42; color: #ffffff;">
                            <th style="color: #fff; width: 12%;">Receipt #</th>
                            <th style="color: #fff;">Student Name</th>
                            <th style="color: #fff;">Class</th>
                            <th style="color: #fff; width: 15%;">Method</th>
                            <th style="color: #fff;" class="text-right">Amount (UGX)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($collections as $row): ?>
                        <tr>
                            <td style="font-weight: 600; color: #011b42;">
                                #<?php echo $row['payment_id']; ?>
                            </td>
                            <td style="font-weight: 600; text-transform: uppercase;">
                                <?php echo strtoupper($row['sname'].' '.$row['lname']); ?>
                            </td>
                            <td>
                                <span class="label label-info" style="background-color: #011b42 !important;"><?php echo $row['class_name']; ?></span>
                            </td>
                            <td>
                                <span class="label label-default" style="text-transform: uppercase; font-weight: 600; letter-spacing: 0.3px;background-color: #011b42 ">
                                    <?php echo ucfirst($row['method']); ?>
                                </span>
                            </td>
                            <td class="text-right" style="font-weight: 700; color: #00a651;">
                                <?php echo number_format($row['amount']); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background: #fafafa; font-weight: bold; border-top: 2px solid #011b42;">
                            <td colspan="4" class="text-right" style="font-size: 13px; vertical-align: middle !important;">TOTAL RUNNING ARREARS BALANCE/COLLECTION:</td>
                            <td class="text-right" style="color: #00a651; font-size: 15px; font-weight: 800;">
                                UGX <?php echo number_format($total_collection_sum); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="no-print" style="margin-top: 15px;">
                <?php echo $this->pagination->create_links(); ?>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs4@1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#dailyCollectionReportTable')) {
        $('#dailyCollectionReportTable').DataTable().destroy();
    }

    // Clean inline client-side filtration layout execution
    $('#dailyCollectionReportTable').DataTable({
        "paging": true,
        "ordering": true,
        "info": true,
        "searching": true,
        "pageLength": 25,
        "dom": "<'row no-print'<'col-sm-6'l><'col-sm-6 text-right'f>>" +
               "<'row'<'col-sm-12'tr>>" +
               "<'row no-print'<'col-sm-5'i><'col-sm-7'p>>",
        "language": {
            "search": "Filter Current Dataset: "
        }
    });
});
</script>

<style>
/* CSS framework layout normalization blocks */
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
.display-flex-align {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
}

@media (max-width: 767px) {
    .class-mobile-top-margin {
        text-align: left !important;
        margin-top: 10px;
    }
}

/* Print rendering optimization layouts */
@media print {
    body {
        background: #fff !important;
        color: #000 !important;
    }
    .no-print, .dataTables_filter, .dataTables_length, .dataTables_pagination, .pagination, .dataTables_info {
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