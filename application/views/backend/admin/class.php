<div class="row">
    <div class="col-sm-5">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-plus"></i>&nbsp;&nbsp;<?php echo get_phrase('add_class');?></div>
            <div class="panel-wrapper collapse in" aria-expanded="true">
                <div class="panel-body table-responsive">
            
                    <?php echo form_open(base_url() . 'admin/classes/create' , array('class' => 'form-horizontal form-groups-bordered validate','target'=>'_top'));?>
                        
                        <div class="form-group">
                            <label class="col-md-12" for="example-text"><?php echo get_phrase('name');?></label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-12" for="example-text"><?php echo get_phrase('name_numeric');?></label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" name="name_numeric" required>
                            </div>
                        </div>

                        <div class="form-group" style="background: #f8fafc; padding: 15px 5px; border-radius: 6px; border: 1px dashed #cbd5e1; margin-bottom: 15px;">
                            <label class="col-md-12 font-bold" style="color: #1e3a8a; margin-bottom: 10px;">
                                <i class="fa fa-money"></i>&nbsp;&nbsp;Configure Fees Per Student Category
                            </label>
                            
                            <?php 
                            // Fetch categories from database dynamically
                            $categories = $this->db->get('student_category')->result_array();
                            foreach($categories as $cat):
                            ?>
                                <div class="col-sm-12" style="margin-bottom: 10px;">
                                    <label style="font-size: 12px; color: #475569;"><?php echo $cat['name']; ?> Fees</label>
                                    <input type="number" step="0.01" class="form-control" 
                                           name="category_fees[<?php echo $cat['student_category_id']; ?>]" 
                                           placeholder="Enter fee amount for <?php echo $cat['name']; ?>" required>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="form-group">
                            <label class="col-md-12" for="example-text"><?php echo get_phrase('teacher');?></label>
                            <div class="col-sm-12">
                                <select name="teacher_id" class="form-control select2" required>
                                    <option value=""><?php echo get_phrase('select_teacher');?></option>
                                    <?php 
                                    $teacher = $this->db->get('teacher')->result_array();
                                    foreach($teacher as $key => $teacher):
                                    ?>
                                        <option value="<?php echo $teacher['teacher_id'];?>"><?php echo $teacher['name'];?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-info btn-block btn-rounded btn-sm"><i class="fa fa-book"></i>&nbsp;<?php echo get_phrase('add_class');?></button>
                        </div>
                            
                    </form>                 
                </div>                
            </div>
        </div>
    </div>
    <div class="col-sm-7">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-plus"></i>&nbsp;&nbsp;<?php echo get_phrase('list_class');?></div>
            <div class="panel-wrapper collapse in" aria-expanded="true">
                <div class="panel-body table-responsive">
                
                    <table id="example23" class="display nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo get_phrase('class_name');?></div></th>
                                <th><div><?php echo get_phrase('numeric_name');?></div></th>
                                <th><div><?php echo get_phrase('teacher');?></div></th>
                                <th><div><?php echo get_phrase('fees_breakdown');?></div></th>
                                <th><div><?php echo get_phrase('options');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
        
                        <?php 
                        $counter = 1; 
                        $classes = $this->db->get('class')->result_array();
                        foreach($classes as $key => $row):
                        ?>         
                            <tr>
                                <td><?php echo $counter++;?></td>
                                <td class="font-bold"><?php echo $row['name'];?></td>
                                <td><?php echo $row['name_numeric'];?></td>
                                <td><?php echo $this->crud_model->get_type_name_by_id('teacher', $row['teacher_id']);?></td>
                                
                                <td>
                                    <div style="font-size: 11px; line-height: 1.4;">
                                        <?php 
                                        // Inline check to pull records directly from our new fee_structures bridge table
                                        foreach($categories as $cat):
                                            $fee_record = $this->db->get_where('fee_structures', array(
                                                'class_id' => $row['class_id'],
                                                'student_category_id' => $cat['student_category_id']
                                            ))->row();
                                            
                                            $amt = $fee_record ? number_format($fee_record->amount, 0) : '0';
                                        ?>
                                            <strong><?php echo $cat['name']; ?>:</strong> UGX <?php echo $amt; ?><br>
                                        <?php endforeach; ?>
                                    </div>
                                </td>

                                <td>
                                    <a href="#" onclick="showAjaxModal('<?php echo base_url();?>modal/popup/edit_class/<?php echo $row['class_id'];?>');">
                                        <button type="button" class="btn btn-info btn-circle btn-xs"><i class="fa fa-pencil"></i></button>
                                    </a>
                                    <a href="#" onclick="confirm_modal('<?php echo base_url();?>admin/classes/delete/<?php echo $row['class_id'];?>');">
                                        <button type="button" class="btn btn-danger btn-circle btn-xs"><i class="fa fa-times"></i></button>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>