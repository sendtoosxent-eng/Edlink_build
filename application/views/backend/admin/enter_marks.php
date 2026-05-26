<div class="row">
    <div class="col-md-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-filter"></i> <?php echo get_phrase('select_assessment_criteria'); ?>
                <span class="pull-right">
                    <strong><?php echo get_phrase('active_term'); ?>: </strong>
                    <?php echo ($active_term) ? $active_term->term_name : 'None'; ?>
                </span>
            </div>
            <div class="panel-body">
                <?php echo form_open(base_url() . 'assessment/filter', array('class' => 'form-horizontal')); ?>
                <div class="row">
                    <div class="col-md-3">
                        <label><?php echo get_phrase('exam'); ?></label>
                        <select name="exam_id" class="form-control" required>
                            <option value=""><?php echo get_phrase('select_exam'); ?></option>
                            <?php $exams = $this->db->get('exam')->result_array(); 
                                  foreach($exams as $e): ?>
                                <option value="<?php echo $e['exam_id']; ?>" <?php if($exam_id == $e['exam_id']) echo 'selected'; ?>><?php echo $e['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label><?php echo get_phrase('class'); ?></label>
                        <select name="class_id" class="form-control" required>
                            <option value=""><?php echo get_phrase('select_class'); ?></option>
                            <?php $classes = $this->db->get('class')->result_array(); 
                                  foreach($classes as $c): ?>
                                <option value="<?php echo $c['class_id']; ?>" <?php if($class_id == $c['class_id']) echo 'selected'; ?>><?php echo $c['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label><?php echo get_phrase('subject'); ?></label>
                        <select name="subject_id" class="form-control" required>
                            <option value=""><?php echo get_phrase('select_subject'); ?></option>
                            <?php $subjects = $this->db->get('subject')->result_array(); 
                                  foreach($subjects as $s): ?>
                                <option value="<?php echo $s['subject_id']; ?>" <?php if($subject_id == $s['subject_id']) echo 'selected'; ?>><?php echo $s['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-info btn-block"><?php echo get_phrase('manage_marks'); ?></button>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

<hr />

<?php if($exam_id > 0 && $class_id > 0 && $subject_id > 0): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <i class="fa fa-pencil"></i> <?php echo get_phrase('marksheet_editor'); ?>
                </div>
                <div class="panel-body table-responsive">
                    
                    <?php echo form_open(base_url().'assessment/index/'.$exam_id.'/'.$class_id.'/'.$subject_id); ?>
                    <input type="hidden" name="operation" value="update">
                    
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr style="background: #f5f5f5;">
                                <th><?php echo get_phrase('student_name'); ?></th>
                                <th width="90">B.O.T (10)</th>
                                <th width="90">M.O.T (10)</th>
                                <th width="90">E.O.T (10)</th>
                                <th width="100">Exam (70)</th>
                                <th><?php echo get_phrase('teacher_comment'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
    <?php 
    if(empty($marks)): ?>
        <tr><td colspan="6" class="text-center">No mark records found for this term.</td></tr>
    <?php else:
        foreach($marks as $m): 
            $name = trim($m['sname'] . ' ' . $m['mname'] . ' ' . $m['lname']);
            $m_id = $m['mark_id'];
    ?>
    <tr>
        <td><strong><?php echo $name; ?></strong></td>
        <td>
            <input type="number" name="class_score1_<?php echo $m_id; ?>" 
                   value="<?php echo $m['class_score1']; ?>" class="form-control">
        </td>
        <td>
            <input type="number" name="class_score2_<?php echo $m_id; ?>" 
                   value="<?php echo $m['class_score2']; ?>" class="form-control">
        </td>
        <td>
            <input type="number" name="class_score3_<?php echo $m_id; ?>" 
                   value="<?php echo $m['class_score3']; ?>" class="form-control">
        </td>
        <td>
            <input type="number" name="exam_score_<?php echo $m_id; ?>" 
                   value="<?php echo $m['exam_score']; ?>" class="form-control">
        </td>
        <td>
            <textarea name="comment_<?php echo $m_id; ?>" class="form-control" rows="1"><?php echo $m['comment']; ?></textarea>
        </td>
        <input type="hidden" name="mark_id_<?php echo $m_id; ?>" value="<?php echo $m_id; ?>">
    </tr>
    <?php endforeach; endif; ?>
</tbody>
                    </table>

                    <div class="form-group" style="margin-top: 20px;">
                        <?php if($term_status == 'open'): ?>
                           
                        <?php else: ?>
                            <div class="alert alert-danger text-center">
                                <i class="fa fa-lock"></i> <?php echo get_phrase('this_term_is_closed_no_changes_allowed'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php echo form_close(); ?>
                    <div class="form-group" style="margin-top: 20px;">
                        <div class="row">
                            <div class="col-md-6">
                                <?php if($term_status == 'open'): ?>
                                    <button type="submit" class="btn btn-info btn-block btn-lg">
                                        <i class="fa fa-save"></i> <?php echo get_phrase('update_all_marks'); ?>
                                    </button>
                                <?php else: ?>
                                    <div class="alert alert-danger text-center">
                                        <i class="fa fa-lock"></i> <?php echo get_phrase('this_term_is_closed_no_changes_allowed'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <?php echo $this->pagination->create_links(); ?>
                            </div>
                            </div>
                    </div>
                    
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning text-center">
        <h4><?php echo get_phrase('select_parameters_above_to_load_students'); ?></h4>
    </div>
<?php endif; ?>