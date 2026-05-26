<div class="row">
    <div class="col-md-4">
        <div class="panel panel-info">
            <div class="panel-heading">Add New Term</div>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <?php echo form_open(base_url() . 'term/manage_terms/create'); ?>
                    <div class="form-group">
                        <label>Term Name</label>
                        <input type="text" class="form-control" name="term_name" required placeholder="e.g. Term 1">
                    </div>
                    <div class="form-group">
                        <label>Academic Year</label>
                        <input type="text" class="form-control" name="academic_year" value="<?php echo date('Y'); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-info btn-block">Add Term</button>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="panel panel-info">
            <div class="panel-heading">Term List</div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Term</th>
                            <th>Year</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($terms as $row): ?>
                        <tr>
                            <td><?php echo $row['term_name']; ?></td>
                            <td><?php echo $row['academic_year']; ?></td>
                            <td>
                                <span class="label label-<?php echo ($row['status'] == 'open') ? 'success' : 'default'; ?>">
                                    <?php echo strtoupper($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'closed'): ?>
                                    <a href="<?php echo base_url(); ?>term/manage_terms/activate/<?php echo $row['id']; ?>" 
                                       class="btn btn-xs btn-primary" onclick="return confirm('Open this term?')">
                                       <i class="fa fa-unlock"></i> Set Active
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo base_url(); ?>index.php/payment/close_term/<?php echo $row['id']; ?>" 
                                       class="btn btn-xs btn-danger" 
                                       onclick="return confirm('CRITICAL: This will calculate unpaid balances for ALL students and carry them forward as Arrears. Continue?')">
                                       <i class="fa fa-calculator"></i> Close & Roll Arrears
                                    </a>
                                    
                                    <button class="btn btn-xs btn-success" disabled>Currently Open</button>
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