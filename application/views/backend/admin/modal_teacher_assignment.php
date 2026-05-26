<?php 
$teacher_id = $param2;
$teacher    = $this->db->get_where('teacher', array('teacher_id' => $teacher_id))->row();
?>

<div class="row">
    <div class="col-md-12">
        <div class="modal-header" style="background: #f8f9fa; border-bottom: 1px solid #eee;">
            <h4 class="modal-title" style="color: #2d3436;">
                <i class="entypo-book-open"></i> Academic Load: <strong><?php echo strtoupper($teacher->name); ?></strong>
            </h4>
        </div>
        
        <div class="modal-body">
            <div class="row">
                <div class="col-md-5" style="border-right: 1px solid #eee;">
                    <h5><i class="entypo-plus-circled"></i> Assign New Subject</h5>
                    <hr>
                    <?php echo form_open(base_url() . 'index.php/admin/teacher_assignment/create'); ?>
                        <input type="hidden" name="teacher_id" value="<?php echo $teacher_id; ?>">
                        
                        <div class="form-group">
                            <label>Target Class</label>
                            <select name="class_id" class="form-control select2" required>
                                <option value="">Select Class</option>
                                <?php $classes = $this->db->get('class')->result_array(); foreach($classes as $c): ?>
                                    <option value="<?php echo $c['class_id']; ?>"><?php echo $c['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Subject</label>
                            <select name="subject_id" class="form-control select2" required>
                                <option value="">Select Subject</option>
                                <?php $subs = $this->db->get('subject')->result_array(); foreach($subs as $s): ?>
                                    <option value="<?php echo $s['subject_id']; ?>"><?php echo $s['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success btn-block" style="margin-top: 10px;">
                            <i class="entypo-check"></i> Save Assignment
                        </button>
                    <?php echo form_close(); ?>
                </div>

                <div class="col-md-7">
                    <h5><i class="entypo-list"></i> Current Teaching Assignments</h5>
                    <hr>
                    <div style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-hover">
                            <thead>
                                <tr style="background: #fafafa;">
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th width="50"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $maps = $this->db->get_where('teacher_map', array('teacher_id' => $teacher_id))->result_array();
                                if(empty($maps)): echo '<tr><td colspan="3" class="text-center text-muted">No assignments yet.</td></tr>';
                                endif;
                                foreach($maps as $m): ?>
                                <tr>
                                    <td><span class="badge badge-default"><?php echo $this->db->get_where('class', array('class_id'=>$m['class_id']))->row()->name; ?></span></td>
                                    <td><strong><?php echo $this->db->get_where('subject', array('subject_id'=>$m['subject_id']))->row()->name; ?></strong></td>
                                    <td>
                                        <a href="<?php echo base_url(); ?>index.php/admin/teacher_assignment/delete/<?php echo $m['map_id']; ?>" 
                                           class="text-danger" onclick="return confirm('Remove this subject?')">
                                           <i class="entypo-cancel-circled"></i>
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
    </div>
</div>