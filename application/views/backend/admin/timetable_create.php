<div class="row">
  <div class="col-md-12">
    <div class="panel panel-primary">

      <div class="panel-heading">
        <h3 class="panel-title"><?php echo get_phrase('Generate Timetable'); ?></h3>
      </div>

      <div class="panel-body">

        <?php echo form_open('timetable/index', ['id' => 'generateForm']); ?>

        <div class="row">

          <!-- Class -->
          <div class="col-md-4 form-group">
            <label><?php echo get_phrase('Class'); ?></label>
            <select id="class_id" name="class_id" class="form-control" required>
              <option value=""><?php echo get_phrase('Select Class'); ?></option>
              <?php foreach ($classes as $c): ?>
                <option value="<?php echo $c['class_id']; ?>">
                  <?php echo $c['name']; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Lesson Duration -->
          <div class="col-md-4 form-group">
            <label><?php echo get_phrase('Lesson Duration (minutes)'); ?></label>
            <input type="number" name="lesson_duration" class="form-control" required>
          </div>

          <!-- Start -->
          <div class="col-md-4 form-group">
            <label><?php echo get_phrase('Start Time'); ?></label>
            <input type="time" name="start_time" class="form-control" required>
          </div>

        </div>

        <div class="row">

          <!-- End -->
          <div class="col-md-4 form-group">
            <label><?php echo get_phrase('End Time'); ?></label>
            <input type="time" name="end_time" class="form-control" required>
          </div>

          <!-- Break -->
          <div class="col-md-4 form-group">
            <label><?php echo get_phrase('Break Duration'); ?></label>
            <input type="number" name="break_duration" class="form-control">
          </div>

          <!-- Lunch -->
          <div class="col-md-4 form-group">
            <label><?php echo get_phrase('Lunch Duration'); ?></label>
            <input type="number" name="lunch_duration" class="form-control">
          </div>

        </div>

        <!-- DAYS -->
        <div class="form-group">
          <label><?php echo get_phrase('Select Days'); ?></label><br>

          <?php $days = ['Monday','Tuesday','Wednesday','Thursday','Friday']; ?>
          <?php foreach($days as $d): ?>
            <label style="margin-right:15px;">
              <input type="checkbox" name="days[]" value="<?= $d ?>"> <?= $d ?>
            </label>
          <?php endforeach; ?>
        </div>

        <!-- SUBJECTS (DYNAMICALLY LOADED) -->
        <div class="form-group">
          <label><?php echo get_phrase('Subjects'); ?></label>
          <div id="subjects_box" class="row">
            <!-- AJAX subjects load here -->
          </div>
        </div>

        <button type="submit" class="btn btn-success">
          <?php echo get_phrase('Generate Preview'); ?>
        </button>

        <?php echo form_close(); ?>

      </div>
    </div>
  </div>
</div>
<?php if (!empty($preview)): ?>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-info">

      <div class="panel-heading">
        <h3 class="panel-title"><?php echo get_phrase('Preview Timetable'); ?></h3>
      </div>

      <div class="panel-body">

        <form id="saveForm">

          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Day</th>
                <th>Subject</th>
                <th>Start</th>
                <th>End</th>
                <th>Type</th>
              </tr>
            </thead>

            <tbody>
              <?php foreach ($preview as $i => $row): ?>
                <tr>
                  <td><?= $row['day'] ?></td>
                  <td><?= $row['subject_id'] ?? 'BREAK' ?></td>
                  <td><?= $row['start_time'] ?></td>
                  <td><?= $row['end_time'] ?></td>
                  <td><?= $row['type'] ?></td>
                </tr>

                <input type="hidden" name="entries[<?= $i ?>][class_id]" value="<?= $row['class_id'] ?>">
                <input type="hidden" name="entries[<?= $i ?>][subject_id]" value="<?= $row['subject_id'] ?>">
                <input type="hidden" name="entries[<?= $i ?>][day]" value="<?= $row['day'] ?>">
                <input type="hidden" name="entries[<?= $i ?>][start_time]" value="<?= $row['start_time'] ?>">
                <input type="hidden" name="entries[<?= $i ?>][end_time]" value="<?= $row['end_time'] ?>">
                <input type="hidden" name="entries[<?= $i ?>][type]" value="<?= $row['type'] ?>">
              <?php endforeach; ?>
            </tbody>
          </table>

          <button class="btn btn-primary">Save Timetable</button>

        </form>

      </div>
    </div>
  </div>
</div>
<?php endif; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// LOAD SUBJECTS WHEN CLASS CHANGES
$('#class_id').change(function(){
    let class_id = $(this).val();

    if(class_id !== '') {
        $.get("<?= base_url('timetable/get_subjects/') ?>" + class_id, function(data){
            let subjects = JSON.parse(data);

            let html = '';
            subjects.forEach(s => {
                html += `
                    <div class="col-md-3">
                        <label>
                            <input type="checkbox" name="subjects[]" value="${s.subject_id}">
                            ${s.name}
                        </label>
                    </div>
                `;
            });

            $('#subjects_box').html(html);
        });
    }
});

// SAVE TIMETABLE (AJAX)
$('#saveForm').on('submit', function(e){
    e.preventDefault();

    $.post("<?= base_url('timetable/save') ?>", $(this).serialize(), function(){
        alert('Timetable Saved Successfully!');
        location.reload();
    });
});
</script>