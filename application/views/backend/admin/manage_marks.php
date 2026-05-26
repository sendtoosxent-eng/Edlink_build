<div class="row bg-title no-print">
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <h4 class="page-title">📝 Academic Marks Management Portal</h4>
    </div>
</div>

<div class="row no-print">
    <div class="col-md-12">
        <div class="white-box" style="border-top: 3px solid #011b42; padding: 20px;">
            <?php echo form_open(base_url() . 'index.php/admin/marks_selector'); ?>
            <div class="row">
                <div class="col-md-3">
                    <label style="font-weight: 600; color: #011b42;"> Select Exam</label>
                    <select name="exam_id" class="form-control" required>
                        <option value="">Select Exam</option>
                        <?php 
                        $exams = $this->db->get('exam')->result_array();
                        foreach($exams as $ex):
                        ?>
                        <option value="<?php echo $ex['exam_id']; ?>" <?php if($exam_id == $ex['exam_id']) echo 'selected'; ?>>
                            <?php echo $ex['name']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label style="font-weight: 600; color: #011b42;"> Select Class</label>
                    <select name="class_id" class="form-control" required>
                        <option value="">Select Class</option>
                        <?php 
                        $classes = $this->db->get('class')->result_array();
                        foreach($classes as $cl):
                        ?>
                        <option value="<?php echo $cl['class_id']; ?>" <?php if($class_id == $cl['class_id']) echo 'selected'; ?>>
                            <?php echo $cl['name']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label style="font-weight: 600; color: #011b42;">Select Subject</label>
                    <select name="subject_id" class="form-control" required>
                        <option value="">Select Subject</option>
                        <?php 
                        if(!empty($class_id)) {
                            $subjects = $this->db->get_where('subject', array('class_id' => $class_id))->result_array();
                        } else {
                            $subjects = $this->db->get('subject')->result_array();
                        }
                        foreach($subjects as $sb):
                        ?>
                        <option value="<?php echo $sb['subject_id']; ?>" <?php if($subject_id == $sb['subject_id']) echo 'selected'; ?>>
                            <?php echo $sb['name']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-info" style="background-color: #011b42; border-color: #011b42; margin-top: 24px; width: 100%; font-weight: 600;">
                        Load Sheet
                    </button>
                </div>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<?php if(!empty($exam_id) && !empty($class_id) && !empty($subject_id)): ?>
<div class="row">
    <div class="col-md-12">
        <div class="white-box">
            <div class="row" style="margin-bottom: 15px;">
                <div class="col-md-6">
                    <h3 class="box-title" style="color: #011b42; font-weight: 700;">Mass Grading Sheet</h3>
                </div>
                <div class="col-md-6 text-right">
                    <span class="label label-info" style="background-color: #011b42 !important; font-size: 12px; padding: 6px 10px;">
                        Active Target Context: Grading Session Matrix
                    </span>
                </div>
            </div>

            <?php echo form_open(base_url() . 'index.php/admin/save_marks/' . $exam_id . '/' . $class_id . '/' . $subject_id); ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered dynamic-grading-ledger">
                    <thead>
                        <tr style="background: #011b42; color: #ffffff;">
                            <th style="color: #fff; width: 25%;">Student Name</th>
                            <th style="color: #fff; width: 12%;" class="text-center">Class Score 1</th>
                            <th style="color: #fff; width: 12%;" class="text-center">Class Score 2</th>
                            <th style="color: #fff; width: 12%;" class="text-center">Class Score 3</th>
                            <th style="color: #fff; width: 12%;" class="text-center">Exam Score</th>
                            <th style="color: #fff;">Teacher's Comments / Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Query students assigned to this specific class context
                        $students = $this->db->get_where('student', array('class_id' => $class_id))->result_array();
                        
                        foreach($students as $st):
                            // Check if a row entry match already exists inside your 'mark' framework table
                            $verify_query = $this->db->get_where('mark', array(
                                'exam_id' => $exam_id,
                                'class_id' => $class_id,
                                'subject_id' => $subject_id,
                                'student_id' => $st['student_id']
                            ));
                            
                            if($verify_query->num_rows() > 0) {
                                $mark_row = $verify_query->row_array();
                                $c1 = $mark_row['class_score1'];
                                $c2 = $mark_row['class_score2'];
                                $c3 = $mark_row['class_score3'];
                                $ex_score = $mark_row['exam_score'];
                                $comment = $mark_row['comment'];
                            } else {
                                $c1 = ''; $c2 = ''; $c3 = ''; $ex_score = ''; $comment = '';
                            }
                        ?>
                        <tr>
                            <td style="font-weight: 600; text-transform: uppercase; vertical-align: middle;">
                                <?php echo $st['sname'] . ' ' . $st['lname']; ?>
                                <input type="hidden" name="student_id[]" value="<?php echo $st['student_id']; ?>">
                            </td>
                            <td>
                                <input type="number" name="class_score1_<?php echo $st['student_id']; ?>" class="form-control text-center score-input" value="<?php echo $c1; ?>" min="0" max="100">
                            </td>
                            <td>
                                <input type="number" name="class_score2_<?php echo $st['student_id']; ?>" class="form-control text-center score-input" value="<?php echo $c2; ?>" min="0" max="100">
                            </td>
                            <td>
                                <input type="number" name="class_score3_<?php echo $st['student_id']; ?>" class="form-control text-center score-input" value="<?php echo $c3; ?>" min="0" max="100">
                            </td>
                            <td>
                                <input type="number" name="exam_score_<?php echo $st['student_id']; ?>" class="form-control text-center score-input final-exam-weight" value="<?php echo $ex_score; ?>" min="0" max="100" style="font-weight: 700; color: #011b42;">
                            </td>
                            <td>
                                <input type="text" name="comment_<?php echo $st['student_id']; ?>" class="form-control" value="<?php echo $comment; ?>" placeholder="e.g. Excellent progress, keep it up">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row" style="margin-top: 20px;">
                <div class="col-md-12 text-right">
                    <button type="submit" class="btn btn-success btn-lg" style="background-color: #22c55e; border-color: #16a34a; font-weight: 700; padding: 10px 30px;">
                         Save Marks Dataset
                    </button>
                </div>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.white-box {
    background: #ffffff;
    padding: 25px;
    margin-bottom: 25px;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.dynamic-grading-ledger th {
    padding: 12px 10px !important;
    font-size: 13px;
    letter-spacing: 0.3px;
}
.dynamic-grading-ledger td {
    padding: 6px 8px !important;
}
.score-input {
    height: 34px;
    border-radius: 4px;
    font-weight: 600;
}
/* Highlight focus field cells smoothly */
.score-input:focus {
    border-color: #011b42 !important;
    background-color: #f8fafc;
}
</style>