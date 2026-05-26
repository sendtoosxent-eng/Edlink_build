<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-info">

            <div class="panel-heading">
                <i class="fa fa-plus-circle"></i> NEW EXPENSE

                <div class="pull-right">
                    <a href="#" data-perform="panel-collapse">
                        <i class="fa fa-plus"></i>
                        &nbsp;&nbsp;ADD NEW EXPENSE HERE
                    </a>
                </div>
            </div>

            <div class="panel-wrapper collapse out">
                <div class="panel-body">

                    <?php echo form_open(
                        base_url() . 'expense/expense/insert/',
                        array(
                            'class' => 'form-horizontal form-groups-bordered validate',
                            'enctype' => 'multipart/form-data'
                        )
                    ); ?>

                    <!-- TITLE -->
                    <div class="form-group">
                        <label class="col-md-12">
                            <?php echo get_phrase('title'); ?>
                        </label>

                        <div class="col-sm-12">
                            <input
                                type="text"
                                class="form-control"
                                name="title"
                                required
                                autofocus
                                placeholder="Enter expense title">
                        </div>
                    </div>

                    <!-- CATEGORY -->
                    <div class="form-group">
                        <label class="col-md-12">
                            <?php echo get_phrase('category'); ?>
                        </label>

                        <div class="col-sm-12">

                            <select
                                name="expense_category_id"
                                class="form-control select2"
                                required>

                                <option value="">
                                    <?php echo get_phrase('select_expense_category'); ?>
                                </option>

                                <?php
                                $categories = $this->db
                                    ->order_by('name', 'ASC')
                                    ->get('expense_category')
                                    ->result_array();

                                foreach ($categories as $row):
                                ?>

                                    <option value="<?php echo $row['expense_category_id']; ?>">
                                        <?php echo $row['name']; ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="form-group">
                        <label class="col-md-12">
                            <?php echo get_phrase('description'); ?>
                        </label>

                        <div class="col-sm-12">
                            <textarea
                                class="form-control textarea_editor"
                                rows="5"
                                name="description"
                                placeholder="Expense description"></textarea>
                        </div>
                    </div>

                    <!-- AMOUNT -->
                    <div class="form-group">
                        <label class="col-md-12">
                            <?php echo get_phrase('amount'); ?>
                        </label>

                        <div class="col-sm-12">
                            <input
                                type="number"
                                class="form-control"
                                name="amount"
                                required
                                placeholder="Enter amount">
                        </div>
                    </div>

                    <!-- METHOD -->
                    <div class="form-group">
                        <label class="col-md-12">
                            <?php echo get_phrase('method'); ?>
                        </label>

                        <div class="col-sm-12">

                            <select
                                name="method"
                                class="form-control select2">

                                <option value="1">
                                    <?php echo get_phrase('cash'); ?>
                                </option>

                                <option value="2">
                                    <?php echo get_phrase('cheque'); ?>
                                </option>

                                <option value="3">
                                    <?php echo get_phrase('card'); ?>
                                </option>

                            </select>

                        </div>
                    </div>

                    <!-- DATE -->
                    <div class="form-group">
                        <label class="col-md-12">
                            <?php echo get_phrase('date'); ?>
                        </label>

                        <div class="col-sm-12">
                            <input
                                class="form-control"
                                name="timestamp"
                                type="date"
                                value="<?php echo date('Y-m-d'); ?>"
                                required>
                        </div>
                    </div>

                    <!-- SUBMIT -->
                    <div class="form-group">
                        <div class="col-sm-12">

                            <button
                                type="submit"
                                class="btn btn-info btn-rounded btn-block">

                                <i class="fa fa-save"></i>
                                <?php echo get_phrase('save_expense'); ?>

                            </button>

                        </div>
                    </div>

                    <?php echo form_close(); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<hr>

<!-- EXPENSE LIST -->
<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-info">

            <div class="panel-heading">
                <i class="fa fa-list"></i>
                <?php echo get_phrase('recent_expenses'); ?>
            </div>

            <div class="panel-body table-responsive">

                <table
                    id="example23"
                    class="table table-bordered table-striped datatable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Pool Impact</th>
                            <th>Options</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $count = 1;

                    foreach ($select_expense as $expense):
                    ?>

                        <tr>

                            <!-- COUNT -->
                            <td>
                                <?php echo $count++; ?>
                            </td>

                            <!-- TITLE -->
                            <td>
                                <?php echo $expense['title']; ?>
                            </td>

                            <!-- CATEGORY -->
                            <td>

                                <?php
                                $category = $this->db->get_where(
                                    'expense_category',
                                    array(
                                        'expense_category_id' =>
                                        $expense['expense_category_id']
                                    )
                                )->row();

                                echo $category ? $category->name : '-';
                                ?>

                            </td>

                            <!-- METHOD -->
                            <td>

                                <?php
                                if ($expense['method'] == 1) {
                                    echo '<span class="label label-success">Cash</span>';
                                }

                                elseif ($expense['method'] == 2) {
                                    echo '<span class="label label-warning">Cheque</span>';
                                }

                                elseif ($expense['method'] == 3) {
                                    echo '<span class="label label-primary">Card</span>';
                                }
                                ?>

                            </td>

                            <!-- AMOUNT -->
                            <td>
                                <strong>
                                    UGX <?php echo number_format($expense['amount']); ?>
                                </strong>
                            </td>

                            <!-- DATE -->
                            <td>

                                <?php
                                echo date(
                                    'd-M-Y',
                                    $expense['timestamp']
                                );
                                ?>

                            </td>

                            <!-- POOL IMPACT -->
                            <td>

                                <span class="label label-danger">
                                    - UGX <?php echo number_format($expense['amount']); ?>
                                </span>

                            </td>

                            <!-- OPTIONS -->
                            <td>

                                <!-- EDIT -->
                                <a
                                    onclick="showAjaxModal('<?php echo base_url(); ?>modal/popup/edit_expense/<?php echo $expense['payment_id']; ?>')"
                                    class="btn btn-info btn-circle btn-xs">

                                    <i class="fa fa-edit"></i>

                                </a>

                                <!-- DELETE -->
                                <a
                                    onclick="confirm_modal('<?php echo base_url(); ?>expense/expense/delete/<?php echo $expense['payment_id']; ?>')"
                                    class="btn btn-danger btn-circle btn-xs"
                                    style="color:white">

                                    <i class="fa fa-trash"></i>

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