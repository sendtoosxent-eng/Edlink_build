<div class="row">
  <div class="col-md-12">
    <div class="panel panel-primary">
      <div class="panel-heading">
        <h3 class="panel-title"><?php echo get_phrase('automated_promotion_criteria'); ?></h3>
      </div>
      <div class="panel-body">
        <?php echo form_open(base_url() . 'index.php/promotion/preview'); ?>
        <div class="row">
            <div class="col-md-3">
                <label>Current Class</label>
                <select name="class_id" class="form-control" required>
                    <option value="">Select Class</option>
                    <?php foreach ($classes as $c): ?>
                      <option value="<?php echo $c['class_id']; ?>" <?php if($this->input->post('class_id') == $c['class_id']) echo 'selected';?>>
                        <?php echo $c['name']; ?>
                      </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Promote to Class</label>
                <select name="new_class_id" class="form-control" required>
                    <option value="">Select Class</option>
                    <?php foreach ($classes as $c): ?>
                      <option value="<?php echo $c['class_id']; ?>">
                        <?php echo $c['name']; ?>
                      </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>New Section</label>
                <select name="new_section_id" class="form-control" required>
                    <option value="">Select Section</option>
                    <?php foreach ($sections as $sec): ?>
                      <option value="<?php echo $sec['section_id']; ?>">
                        <?php echo $sec['name']; ?>
                      </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Pass Mark (Average)</label>
                <input type="number" name="threshold" class="form-control" value="50" required>
            </div><br>
            <div class="col-md-4">
                <label>Financial Condition</label><br>
                <input type="checkbox" name="enforce_fees" value="yes" <?php if($this->input->post('enforce_fees') == 'yes') echo 'checked';?>> 
                <strong>Enforce Fee Clearance</strong> (Block debtors)
            </div>
        </div>
        <br>
        <button type="submit" class="btn btn-info btn-block">Preview Students</button>
        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
</div>

<?php if (isset($preview_students)): ?>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-info">
      <div class="panel-heading">
        <h3 class="panel-title"><?php echo get_phrase('promotion_preview_list'); ?></h3>
      </div>
      <div class="panel-body">
        <?php echo form_open(base_url() . 'index.php/promotion/auto_promote'); ?>
        <input type="hidden" name="class_id" value="<?php echo $this->input->post('class_id'); ?>">
        <input type="hidden" name="new_class_id" value="<?php echo $this->input->post('new_class_id'); ?>">
        <input type="hidden" name="new_section_id" value="<?php echo $this->input->post('new_section_id'); ?>">
        <input type="hidden" name="threshold" value="<?php echo $selected_threshold; ?>">

        <table class="table table-bordered datatable">
          <thead>
            <tr>
              <th>Name</th>
              <th>Average Mark</th>
              <th>Academic Status</th>
              <th>Financial Status</th>
              <th>Final Decision</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($preview_students as $stu): 
                $s_fin = $this->db->get_where('student', array('student_id' => $stu['student_id']))->row();
                $is_pass = ($stu['average_mark'] >= $selected_threshold);
                $is_cleared = ($s_fin->arrears <= 0);
            ?>
              <tr style="<?php echo (!$is_cleared && $is_pass) ? 'background-color: #fff4f4;' : ''; ?>">
                <td><?php echo $stu['sname'].' '.$stu['lname']; ?></td>
                <td><?php echo number_format($stu['average_mark'], 2); ?></td>
                <td>
                    <span class="label label-<?php echo $is_pass ? 'success' : 'danger'; ?>">
                        <?php echo $is_pass ? 'PASSED' : 'FAILED'; ?>
                    </span>
                </td>
                <td>
                    <?php if($is_cleared): ?>
                        <span class="text-success"><i class="fa fa-check"></i> Cleared</span>
                    <?php else: ?>
                        <span class="text-danger"><strong>Owes UGX <?php echo number_format($s_fin->arrears); ?></strong></span>
                    <?php endif; ?>
                </td>
                <td>
                  <?php if ($is_pass && $is_cleared): ?>
                    <span class="text-success"><b>PROMOTE</b></span>
                  <?php elseif ($is_pass && !$is_cleared): ?>
                    <span class="text-danger"><b>BLOCK (DEBT)</b></span>
                  <?php else: ?>
                    <span class="text-muted">REPEAT</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <button type="submit" class="btn btn-success btn-lg btn-block" onclick="return confirm('Promote cleared students now?')">
            Confirm and Run Promotion
        </button>
        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>