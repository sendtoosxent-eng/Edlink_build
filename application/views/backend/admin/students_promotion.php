<div class="panel panel-info">
    <div class="panel-heading">
        <h3 class="panel-title">Student Promotion</h3>
    </div>
    <div class="panel-body">

        <form action="<?php echo base_url('admin/promote_students'); ?>" method="post">
            <div class="form-group">
                <label>Select Class</label>
                <select name="class_id" class="form-control" required>
                    <option value="">-- Select Class --</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['class_id']; ?>">
                            <?php echo $class['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                Promote Students
            </button>
        </form>

    </div>
</div>