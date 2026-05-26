<?php 
$class_data = $this->db->get_where('class', array('class_id' => $param2))->result_array();
foreach ($class_data as $key => $class_row):
?>
<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-edit"></i>&nbsp;&nbsp;<?php echo get_phrase('edit_class');?></div>
            <div class="panel-body table-responsive">
            
                <?php echo form_open(base_url() . 'admin/classes/update/' . $param2 , array('class' => 'form-horizontal form-groups-bordered validate','target'=>'_top'));?>
                    
                    <div class="form-group">
                        <label class="col-md-12" for="example-text"><?php echo get_phrase('name');?></label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" name="name" value="<?php echo $class_row['name'];?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-12" for="example-text"><?php echo get_phrase('name_numeric');?></label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" name="name_numeric" value="<?php echo $class_row['name_numeric'];?>" required>
                        </div>
                    </div>

                    <div class="form-group" style="background: #f8fafc; padding: 15px 5px; border-radius: 6px; border: 1px dashed #cbd5e1; margin-bottom: 15px;">
                        <label class="col-md-12 font-bold" style="color: #1e3a8a; margin-bottom: 10px;">
                            <i class="fa fa-money"></i>&nbsp;&nbsp;Modify Fees Per Student Category
                        </label>
                        
                        <?php 
                        // Fetch all global master student categories
                        $categories = $this->db->get('student_category')->result_array();
                        foreach($categories as $cat):
                            // Check if an existing fee structure row is already set up for this class + category pair
                            $saved_fee = $this->db->get_where('fee_structures', array(
                                'class_id' => $param2,
                                'student_category_id' => $cat['student_category_id']
                            ))->row();
                            
                            // Extract amount if it exists; default to empty/zero if new structural configuration
                            $current_amount = $saved_fee ? $saved_fee->amount : '';
                        ?>
                            <div class="col-sm-12" style="margin-bottom: 10px;">
                                <label style="font-size: 12px; color: #475569;"><?php echo $cat['name']; ?> Fees (UGX)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       name="category_fees[<?php echo $cat['student_category_id']; ?>]" 
                                       value="<?php echo $current_amount; ?>" 
                                       placeholder="Enter updated fee amount" required>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-group">
                        <label class="col-md-12" for="example-text"><?php echo get_phrase('teacher');?></label>
                        <div class="col-sm-12">
                            <select name="teacher_id" class="form-control select2" required>
                                <option value=""><?php echo get_phrase('select_teacher');?></option>
                                <?php 
                                $teachers = $this->db->get('teacher')->result_array();
                                foreach($teachers as $t):
                                ?>
                                    <option value="<?php echo $t['teacher_id'];?>" <?php if($class_row['teacher_id'] == $t['teacher_id']) echo 'selected';?>>
                                        <?php echo $t['name'];?>
                                    </option>
                                <?php endforeach;?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-info btn-block btn-rounded btn-sm"><i class="fa fa-edit"></i>&nbsp;<?php echo get_phrase('edit_class');?></button>
                    </div>
                        
                </form>                 
            </div> 
        </div>
    </div>
</div>
<?php endforeach;?>