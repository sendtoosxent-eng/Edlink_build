<?php
$teacher = $this->db
    ->get_where('teacher', array('teacher_id' => $param2))
    ->row();
?>

<div class="panel panel-primary">

    <div class="panel-heading">
        <div class="panel-title">
            Disburse Salary
        </div>
    </div>

    <div class="panel-body">

        <?php echo form_open(
            base_url() . 'index.php/admin/teacher_salary/pay',
            array(
                'class' => 'form-horizontal form-groups-bordered validate'
            )
        ); ?>

        <!-- TEACHER ID -->
        <input type="hidden"
               name="teacher_id"
               value="<?php echo $teacher->teacher_id; ?>">

        <!-- MONTH -->
        <input type="hidden"
               name="month"
               value="<?php echo date('F'); ?>">

        <!-- YEAR -->
        <input type="hidden"
               name="year"
               value="<?php echo date('Y'); ?>">

        <!-- TEACHER NAME -->
        <div class="form-group">
            <label class="col-sm-12">
                Teacher Name
            </label>

            <div class="col-sm-12">
                <input type="text"
                       class="form-control"
                       value="<?php echo $teacher->name; ?>"
                       readonly>
            </div>
        </div>

        <!-- SALARY -->
        <div class="form-group">
            <label class="col-sm-12">
                Salary Amount (UGX)
            </label>

            <div class="col-sm-12">
                <input type="number"
                       name="amount"
                       class="form-control"
                       value="<?php echo $teacher->joining_salary; ?>"
                       required>
            </div>
        </div>

        <!-- PAYMENT SUMMARY -->
        <div class="alert alert-info">

            <strong>Payment Summary</strong>

            <hr style="margin:10px 0;">

            Teacher:
            <strong><?php echo $teacher->name; ?></strong>

            <br>

            Month:
            <strong><?php echo date('F Y'); ?></strong>

            <br>

            Amount:
            <strong>
                UGX <?php echo number_format($teacher->joining_salary); ?>
            </strong>

        </div>

        <!-- SUBMIT -->
        <div class="form-group">

            <div class="col-sm-12">

                <button type="submit"
                        class="btn btn-success btn-block">

                    <i class="fa fa-money"></i>
                    Complete Salary Payment

                </button>

            </div>

        </div>

        <?php echo form_close(); ?>

    </div>
</div>