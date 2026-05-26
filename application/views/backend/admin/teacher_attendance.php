<div class="row">
    <div class="col-md-12">
        
        <!-- HEADER ELEMENT -->
        <div class="well well-sm" style="background: #fff; border-bottom: 2px solid #EEE;">
            <div class="row">
                <div class="col-md-6">
                    <h3 style="margin: 5px 0;">
                        <i class="entypo-check" style="color: #00a651;"></i> 
                        Staff Attendance Register
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <h4 class="text-muted" style="margin: 8px 0;"><i class="entypo-calendar"></i> <?php echo date('l, d F Y'); ?></h4>
                </div>
            </div>
        </div>

        <?php echo form_open(base_url() . 'index.php/admin/teacher_attendance/update'); ?>
        <input type="hidden" name="timestamp" value="<?php echo date('Y-m-d'); ?>">

        <div class="panel panel-default">
            <!-- PANEL HEADER ACTIONS -->
            <div class="panel-heading" style="background: #fafafa; padding: 12px 15px;">
                <div class="pull-left" style="font-weight: bold; color: #555; padding-top: 6px;">
                    <i class="entypo-list"></i> Active Staff Roster
                </div>
                <div class="pull-right">
                    <button type="button" id="mark_all_present" class="btn btn-default btn-sm" style="font-weight: 500;">
                        <i class="entypo-check" style="color: #00a651;"></i> Mark All Present
                    </button>
                </div>
                <div class="clearfix"></div>
            </div>

            <!-- TABLE MATRIX -->
            <div class="panel-body" style="padding: 0;">
                <table class="table table-bordered table-hover" id="attendance_table" style="margin-bottom: 0; border: none;">
                    <thead>
                        <tr style="background: #fcfcfc; border-bottom: 2px solid #eee;">
                            <th width="60" class="text-center">#</th>
                            <th>Staff Member</th>
                            <th class="text-center" width="320">Attendance Status</th>
                            <th>Remarks / Reason for Absence</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $count = 1;
                        $teachers = $this->db->get('teacher')->result_array();
                        
                        foreach($teachers as $row):
                            $teacher_id = $row['teacher_id'];
                            
                            // Get current day log record state
                            $attn = $this->db->get_where('teacher_attendance', array(
                                'teacher_id' => $teacher_id,
                                'timestamp'  => date('Y-m-d')
                            ))->row();
                            
                            $status  = ($attn) ? $attn->status : 1; 
                            $remarks = ($attn) ? $attn->remarks : '';
                        ?>
                        <tr class="attendance-row" style="transition: background 0.2s ease;">
                            <td class="text-center" style="vertical-align: middle; font-weight: bold; color: #999;">
                                <?php echo $count++; ?>
                            </td>
                            <td style="vertical-align: middle;">
                                <span style="font-size: 14px; font-weight: 600; color: #2b303c;"><?php echo strtoupper($row['name']); ?></span><br>
                                <small class="text-muted" style="letter-spacing: 0.5px;"><i class="entypo-vcard"></i> <?php echo !empty($row['teacher_number']) ? $row['teacher_number'] : 'N/A'; ?></small>
                            </td>
                            <td class="text-center" style="vertical-align: middle;">
                                
                                <div class="btn-group-toggle" data-toggle="buttons">
                                    
                                    <!-- PRESENT STATUS -->
                                    <label class="btn btn-default btn-sm status-btn present-btn <?php if($status == 1) echo 'active btn-success'; ?>" style="width: 90px; margin-right: 2px; font-weight: 500;">
                                        <input type="radio" name="status_<?php echo $teacher_id; ?>" value="1" <?php if($status == 1) echo 'checked'; ?> autocomplete="off"> 
                                        <span>Present</span>
                                    </label>
                                    
                                    <!-- LATE STATUS -->
                                    <label class="btn btn-default btn-sm status-btn late-btn <?php if($status == 3) echo 'active btn-warning'; ?>" style="width: 90px; margin-right: 2px; font-weight: 500;">
                                        <input type="radio" name="status_<?php echo $teacher_id; ?>" value="3" <?php if($status == 3) echo 'checked'; ?> autocomplete="off"> 
                                        <span>Late</span>
                                    </label>
                                    
                                    <!-- ABSENT STATUS -->
                                    <label class="btn btn-default btn-sm status-btn absent-btn <?php if($status == 2) echo 'active btn-danger'; ?>" style="width: 90px; font-weight: 500;">
                                        <input type="radio" name="status_<?php echo $teacher_id; ?>" value="2" <?php if($status == 2) echo 'checked'; ?> autocomplete="off"> 
                                        <span>Absent</span>
                                    </label>
                                    
                                </div>

                            </td>
                            <td style="vertical-align: middle;">
                                <!-- Wraps the entire input container so it can toggle gracefully -->
                                <div class="remarks-wrapper" style="<?php echo ($status == 1) ? 'display: none;' : ''; ?>">
                                    <div class="input-group">
                                        <span class="input-group-addon" style="background: transparent; border-right: none; color: #ccc;"><i class="entypo-pencil"></i></span>
                                        <input type="text" name="remarks_<?php echo $teacher_id; ?>" 
                                               class="form-control remarks-input" 
                                               value="<?php echo $remarks; ?>" 
                                               style="border-left: none; box-shadow: none;"
                                               placeholder="Provide context if absent or late...">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- BOTTOM FOOTER SUBMIT CONTAINER -->
            <div class="panel-footer text-center" style="background: #fff; padding: 25px; border-top: 1px solid #eee;">
                <button type="submit" class="btn btn-success btn-lg" style="min-width: 320px; font-weight: bold; box-shadow: 0 4px 12px rgba(0,166,81,0.25);">
                    <i class="entypo-floppy"></i> Save Attendance Changes
                </button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<!-- CLIENT JAVASCRIPT EVENT LOOKUPS -->
<script type="text/javascript">
    jQuery(document).ready(function($) {
        
        // Handle explicit dynamic switching behavior of color states inside data tables
        $('.status-btn input[type="radio"]').change(function() {
            var $rowBtnGroup = $(this).closest('.btn-group-toggle');
            var $currentRow = $(this).closest('.attendance-row');
            var $remarksWrapper = $currentRow.find('.remarks-wrapper');
            var $remarksInput = $currentRow.find('.remarks-input');
            
            // Revert all component styles down to basic default styles
            $rowBtnGroup.find('.present-btn').removeClass('btn-success active');
            $rowBtnGroup.find('.late-btn').removeClass('btn-warning active');
            $rowBtnGroup.find('.absent-btn').removeClass('btn-danger active');
            
            // Apply corresponding active visual class tags to context selections
            var selectedVal = $(this).val();
            var $parentLabel = $(this).parent();
            
            if(selectedVal == '1') {
                $parentLabel.addClass('btn-success active');
                // Hide remarks box and reset value if they changed back to present
                $remarksWrapper.slideUp('fast');
                $remarksInput.val('');
            } else if(selectedVal == '3') {
                $parentLabel.addClass('btn-warning active');
                // Show remarks field for late status
                $remarksWrapper.slideDown('fast');
            } else if(selectedVal == '2') {
                $parentLabel.addClass('btn-danger active');
                // Show remarks field for absent status
                $remarksWrapper.slideDown('fast');
            }
        });

        // Trigger Master Quick-Select Automation
        $('#mark_all_present').on('click', function(e) {
            e.preventDefault();
            
            $('.attendance-row').each(function() {
                var $row = $(this);
                var $presentRadio = $row.find('.present-btn input[type="radio"]');
                
                if(!$presentRadio.prop('checked')) {
                    $presentRadio.prop('checked', true);
                    $row.find('.present-btn').addClass('btn-success active');
                    $row.find('.late-btn').removeClass('btn-warning active');
                    $row.find('.absent-btn').removeClass('btn-danger active');
                    
                    // Collapse open remarks areas and wipe contextual field inputs
                    $row.find('.remarks-wrapper').slideUp('fast');
                    $row.find('.remarks-input').val('');
                }
            });
        });
    });
</script>