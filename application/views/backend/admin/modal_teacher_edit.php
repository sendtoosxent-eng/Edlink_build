<?php 
// Fetch existing teacher metrics safely via structural reference mapping
$edit_data = $this->db->get_where('teacher', array('teacher_id' => $param2))->result_array();
foreach ($edit_data as $row):
?>

<div class="row">
    <div class="col-md-12">
        <!-- Main Form Panel Layout Container -->
        <div class="panel panel-default" style="border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-radius: 8px;">
            
            <!-- Panel Structural Header -->
            <div class="panel-heading" style="background-color: #cbd5e1; color: #1e293b; border-top-left-radius: 8px; border-top-right-radius: 8px; padding: 15px 20px;">
                <div class="panel-title" style="font-weight: 700; font-size: 16px;">
                    <i class="fa fa-pencil-square-o"></i> &nbsp;<?php echo get_phrase('Modify Teacher Profile Details'); ?>
                </div>
            </div>

            <!-- Form Workspace Body -->
            <div class="panel-body" style="padding: 25px; background-color: #ffffff; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                
                <!-- Fixed Form Routing to target admin controller's do_update method -->
                <?php echo form_open(base_url() . 'index.php/admin/teacher/do_update/' . $row['teacher_id'], array(
                    'class' => 'form-horizontal form-groups-bordered validate', 
                    'target' => '_top', 
                    'enctype' => 'multipart/form-data'
                )); ?>

                    <!-- Form Field Block: Name -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="col-sm-3 control-style" style="text-align: left; font-weight: 600; color: #475569; padding-top: 7px;">
                            <?php echo get_phrase('Full Name'); ?> <span style="color: #991b1b;">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control field-input" name="name" value="<?php echo $row['name']; ?>" required data-validate="required" style="border-radius: 6px; padding: 10px 14px; border: 1px solid #cbd5e1; font-size: 14px; color: #1e293b;">
                        </div>
                    </div>

                    <!-- Form Field Block: Gender -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="col-sm-3 control-style" style="text-align: left; font-weight: 600; color: #475569; padding-top: 7px;">
                            <?php echo get_phrase('Gender'); ?>
                        </label>
                        <div class="col-sm-9">
                            <select name="sex" class="form-control" style="border-radius: 6px; padding: 8px 12px; border: 1px solid #cbd5e1; font-size: 14px; color: #1e293b; height: 42px; width: 100%;">
                                <option value="male" <?php if($row['sex'] == 'male') echo 'selected'; ?>><?php echo get_phrase('Male'); ?></option>
                                <option value="female" <?php if($row['sex'] == 'female') echo 'selected'; ?>><?php echo get_phrase('Female'); ?></option>
                            </select>
                        </div>
                    </div>

                    <!-- Form Field Block: Email -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="col-sm-3 control-style" style="text-align: left; font-weight: 600; color: #475569; padding-top: 7px;">
                            <?php echo get_phrase('Email Address'); ?> <span style="color: #991b1b;">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control field-input" name="email" value="<?php echo $row['email']; ?>" required data-validate="required,valid_email" style="border-radius: 6px; padding: 10px 14px; border: 1px solid #cbd5e1; font-size: 14px; color: #1e293b;">
                        </div>
                    </div>

                    <!-- Form Field Block: Password -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="col-sm-3 control-style" style="text-align: left; font-weight: 600; color: #475569; padding-top: 7px;">
                            <?php echo get_phrase('New Password'); ?>
                        </label>
                        <div class="col-sm-9">
                            <input type="password" class="form-control field-input" name="password" value="" placeholder="Leave blank to keep current password" style="border-radius: 6px; padding: 10px 14px; border: 1px solid #cbd5e1; font-size: 14px; color: #1e293b;">
                        </div>
                    </div>

                    <!-- Form Field Block: Phone -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="col-sm-3 control-style" style="text-align: left; font-weight: 600; color: #475569; padding-top: 7px;">
                            <?php echo get_phrase('Phone Number'); ?>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control field-input" name="phone" value="<?php echo $row['phone']; ?>" style="border-radius: 6px; padding: 10px 14px; border: 1px solid #cbd5e1; font-size: 14px; color: #1e293b;">
                        </div>
                    </div>

                    <!-- Form Field Block: Address -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="col-sm-3 control-style" style="text-align: left; font-weight: 600; color: #475569; padding-top: 7px;">
                            <?php echo get_phrase('Address'); ?>
                        </label>
                        <div class="col-sm-9">
                            <textarea class="form-control field-input" name="address" rows="2" style="border-radius: 6px; padding: 10px 14px; border: 1px solid #cbd5e1; font-size: 14px; color: #1e293b; resize: vertical;"><?php echo $row['address']; ?></textarea>
                        </div>
                    </div>

                    <!-- Form Field Block: Status Mapping -->
                    <div class="form-group" style="margin-bottom: 25px;">
                        <label class="col-sm-3 control-style" style="text-align: left; font-weight: 600; color: #475569; padding-top: 7px;">
                            <?php echo get_phrase('Account Status'); ?>
                        </label>
                        <div class="col-sm-9">
                            <select name="status" class="form-control" style="border-radius: 6px; padding: 8px 12px; border: 1px solid #cbd5e1; font-size: 14px; color: #1e293b; height: 42px; width: 100%;">
                                <option value="1" <?php if(isset($row['status']) && $row['status'] == '1') echo 'selected'; ?>><?php echo get_phrase('Active'); ?></option>
                                <option value="0" <?php if(isset($row['status']) && $row['status'] == '0') echo 'selected'; ?>><?php echo get_phrase('Inactive'); ?></option>
                            </select>
                        </div>
                    </div>

                    <!-- Form Actions Wrap -->
                    <div class="form-group" style="margin-bottom: 0; padding-top: 15px; border-top: 1px solid #e2e8f0;">
                        <div class="col-sm-offset-3 col-sm-9" style="text-align: right;">
                            <button type="submit" class="btn text-white save-record-btn" style="background-color: #991b1b; font-size: 14px; font-weight: 600; padding: 10px 24px; border-radius: 6px; border: none; box-shadow: 0 4px 10px rgba(153,27,27,0.2); transition: all 0.2s;">
                                <i class="fa fa-check"></i> &nbsp;<?php echo get_phrase('Commit Changes'); ?>
                            </button>
                        </div>
                    </div>

                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

<?php endforeach; ?>

<style>
    .field-input:focus {
        border-color: #991b1b !important;
        box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.1) !important;
        outline: 0 none;
    }
    .save-record-btn:hover {
        background-color: #7f1d1d !important;
        color: #ffffff !important;
        transform: translateY(-1px);
    }
    .save-record-btn:active {
        transform: translateY(0);
    }
</style>