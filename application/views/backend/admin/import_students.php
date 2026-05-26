<div class="row">
  <div class="col-md-12">
    <div class="panel panel-primary">
      <div class="panel-heading">
        <h3 class="panel-title"><?php echo get_phrase('Import Students'); ?></h3>
      </div>
      <div class="panel-body">
        <?php echo form_open_multipart('studentimport/upload', ['class' => 'form-horizontal']); ?>
          <div class="form-group">
            <label class="col-sm-3 control-label"><?php echo get_phrase('Upload CSV File'); ?></label>
            <div class="col-sm-5">
              <input type="file" name="students_csv" class="form-control" required>
              <small>CSV format: sname, mname, lname, birthday, age, place_birth, sex, class_id, section_id, parent_id, roll, email, phone, password, session</small>
            </div>
          </div>
          <div class="form-group">
            <div class="col-sm-offset-3 col-sm-5">
              <button type="submit" class="btn btn-success"><?php echo get_phrase('Import'); ?></button>
            </div>
          </div>
        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
</div>