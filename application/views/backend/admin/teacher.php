<div class="row">
    <div class="col-md-12">
        
        <div class="well well-sm" style="background: #fff;">
            <div class="row">
                <div class="col-md-6">
                    <h3 style="margin-top: 5px;"><i class="entypo-users"></i> Staff Directory</h3>
                </div>
                <div class="col-md-6 text-right">
                    <button onclick="jQuery('#add_teacher_form').toggle('slow');" class="btn btn-primary">
                        <i class="entypo-plus-circled"></i> Add New Staff
                    </button>
                </div>
            </div>
        </div>

        <!-- NEW REGISTER FORM WITH ALL EXPANDED FIELDS -->
        <div id="add_teacher_form" style="display:none; margin-bottom: 20px;">
             <div class="panel panel-primary">
                <div class="panel-heading"><div class="panel-title">New Staff Registration</div></div>
                <div class="panel-body">
                    <?php echo form_open_multipart(base_url() . 'index.php/admin/teacher/create', array('class' => 'form-horizontal form-groups-bordered'));?>
                        
                        <!-- COLUMN 1: PERSONAL INFORMATION -->
                        <div class="col-md-6" style="border-right: 1px solid #eee;">
                            <h4 style="margin-bottom:15px; color:#373e4a;"><i class="entypo-user"></i> Personal Information</h4>
                            
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Full Name *</label>
                                <div class="col-sm-8">
                                    <input type="text" name="name" class="form-control" placeholder="Mubiru Gilbert" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Teacher Number</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" value="<?php echo substr(md5(uniqid(rand(), true)), 0, 7); ?>" name="teacher_number" readonly="true">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Birthday</label>
                                <div class="col-sm-8">
                                    <input type="date" name="birthday" class="form-control">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Gender</label>
                                <div class="col-sm-8">
                                    <select name="sex" class="form-control">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Religion</label>
                                <div class="col-sm-8">
                                    <select name="religion" class="form-control">
                                        <option value="">Select Religion</option>
                                        <option value="Christianity">Christianity</option>
                                        <option value="Islam">Islam</option>
                                        <option value="Hinduism">Hinduism</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Blood Group</label>
                                <div class="col-sm-8">
                                    <select name="blood_group" class="form-control">
                                        <option value="">Unknown / Not Tested</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Residential Address</label>
                                <div class="col-sm-8">
                                    <textarea name="address" class="form-control" rows="2" placeholder="Kitende Entebbe, along road"></textarea>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Phone Number</label>
                                <div class="col-sm-8">
                                    <input type="text" name="phone" class="form-control" placeholder="07xxxxxxxx">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Profile Photo</label>
                                <div class="col-sm-8">
                                    <input type="file" name="file_name" id="photo_input" class="form-control" accept="image/*">
                                    <div style="margin-top: 10px;">
                                        <img id="photo_preview" src="#" alt="Preview" style="display: none; max-width: 120px; max-height: 120px; border: 1px solid #ddd; padding: 4px; border-radius: 4px; background: #fafafa;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- COLUMN 2: PROFESSIONAL & ADMINISTRATIVE INFO -->
                        <div class="col-md-6">
                            <h4 style="margin-bottom:15px; color:#373e4a;"><i class="entypo-briefcase"></i> Professional & System Details</h4>
                            
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Email Address *</label>
                                <div class="col-sm-8">
                                    <input type="email" name="email" class="form-control" placeholder="teacher@school.com" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Login Password *</label>
                                <div class="col-sm-8">
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Qualification</label>
                                <div class="col-sm-8">
                                    <input type="text" name="qualification" class="form-control" placeholder="Degree / Diploma / PhD">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Marital Status</label>
                                <div class="col-sm-8">
                                    <select name="marital_status" class="form-control">
                                        <option value="">Select Status</option>
                                        <option value="Single">Single</option>
                                        <option value="Married">Married</option>
                                        <option value="Divorced">Divorced</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Department ID</label>
                                <div class="col-sm-8">
                                    <input type="number" name="department_id" class="form-control" placeholder="2">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Date of Joining</label>
                                <div class="col-sm-8">
                                    <input type="date" name="date_of_joining" class="form-control">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Joining Salary</label>
                                <div class="col-sm-8">
                                    <input type="text" name="joining_salary" class="form-control" placeholder="500000">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Bank ID Mapping</label>
                                <div class="col-sm-8">
                                    <input type="number" name="bank_id" class="form-control" placeholder="1">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">School Number ID</label>
                                <div class="col-sm-8">
                                    <input type="text" name="school_number" class="form-control" placeholder="001">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 text-center" style="margin-top:20px; border-top: 1px solid #eee; padding-top:15px;">
                                 <button type="submit" class="btn btn-success btn-lg">Save Teacher Profile</button>
                            </div>
                        </div>
                    <?php echo form_close();?>
                </div>
             </div>
        </div>

        <!-- DIRECTORY VISUALIZATION TABLE -->
        <div class="panel panel-default">
            <div class="panel-body">
                <table class="table table-bordered datatable" id="teacher_table">
                    <thead>
                        <tr>
                            <th>ID / Code</th>
                            <th>Teacher Name</th>
                            <th>Contact Info</th>
                            <th>Qualification</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($teachers as $row): ?>
                        <tr>
                            <td><?php echo !empty($row['teacher_number']) ? $row['teacher_number'] : 'N/A'; ?></td>
                            <td>
                                <strong><?php echo strtoupper($row['name']); ?></strong><br>
                                <small class="text-muted">Gender: <?php echo ucfirst($row['sex']); ?></small>
                            </td>
                            <td>
                                <i class="entypo-phone"></i> <?php echo $row['phone']; ?><br>
                                <i class="entypo-mail"></i> <?php echo $row['email']; ?>
                            </td>
                            <td><?php echo !empty($row['qualification']) ? $row['qualification'] : 'Not Listed'; ?></td>
                            <td>
                                <?php echo !empty($row['joining_salary']) ? $row['joining_salary'] : '0'; ?>
                            </td>
                            <td>
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
                                        Options <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-default pull-right" role="menu">
                                        <li>
                                            <a href="#" onclick="showAjaxModal('<?php echo base_url();?>index.php/modal/popup/modal_teacher_edit/<?php echo $row['teacher_id'];?>');">
                                                <i class="entypo-pencil"></i> Edit Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" onclick="showAjaxModal('<?php echo base_url();?>index.php/modal/popup/modal_teacher_assignment/<?php echo $row['teacher_id'];?>');">
                                                <i class="entypo-book"></i> Assignments
                                            </a>
                                        </li>
                                        <li class="divider"></li>
                                        <li>
                                            <a href="#" onclick="confirm_modal('<?php echo base_url();?>index.php/admin/teacher_delete/<?php echo $row['teacher_id'];?>');">
                                                <i class="entypo-trash"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    jQuery(document).ready(function($) {
        // Datatable setup
        var datatable = $("#teacher_table").dataTable({
            "sPaginationType": "bootstrap",
            "sDom": "<'row'<'col-xs-3 col-left'l><'col-xs-9 col-right'<'export-data'T>f>r>t<'row'<'col-xs-3 col-left'i><'col-xs-9 col-right'p>>",
            "oTableTools": {
                "aButtons": ["csv", "xls", "pdf", "print"]
            }
        });

        // Instant Photo File Preview Logic
        $("#photo_input").change(function() {
            var input = this;
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#photo_preview').attr('src', e.target.result).show();
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                $('#photo_preview').hide();
            }
        });
    });
</script>