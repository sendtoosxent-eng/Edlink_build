<div class="row">
<div class="col-sm-12">
<div class="panel panel-info">
                          
                            <div class="panel-wrapper collapse in" aria-expanded="true">
                                <div class="panel-body table-responsive">
								
								
				  	<div class="row panel-body">
                    <div class="col-sm-6">
						
					<div class="alert alert-success"><?php echo get_phrase('parent_bio_data'); ?>&nbsp;-&nbsp;PART A</div>

<?php echo form_open(base_url().'admin/parent/insert', array('class' => 'form-horizontal form-groups-bordered validate', 'enctype'=>'multipart/form-data'));?>	
					
					
						<table>
							<tr>
								<td>
								<div class="form-group">
                 	<label class="col-md-12" for="example-text"><?php echo get_phrase('surname');?></label>
                    <div class="col-sm-12">
							<input type="text" class="form-control" name="sname" required autofocus>
						</div>
					</div></td>
					<td> 
								<div class="form-group">
                 	<label class="col-md-12" for="example-text"><?php echo get_phrase('middle_name');?></label>
                    <div class="col-sm-12">
							<input type="text" class="form-control" name="mname" required autofocus>
						</div>
					</div>
				</td>
				<td> 
								<div class="form-group">
                 	<label class="col-md-12" for="example-text"><?php echo get_phrase('last_name');?></label>
                    <div class="col-sm-12">
							<input type="text" class="form-control" name="lname" required autofocus>
						</div>
					</div>
				</td>
							</tr>
							
                     
						</table>

		<div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('phone');?></label>
                    <div class="col-sm-12">
							<input type="text" class="form-control" name="phone" value="" >
						</div> 
					</div>
					
					
					
					<div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('address');?></label>
                    <div class="col-sm-12">
					<textarea name="address" cols="" class="form-control" rows=""></textarea>
						</div> 
					</div>
					

					<div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('birthday');?></label>
                    <div class="col-sm-12">
							<input type="text"  class="form-control" name="birthday" required>
						</div> 
					</div>
					
					
					<div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('age');?></label>
                    <div class="col-sm-12">
							<input type="text" class="form-control" name="age" id="age" value="" readonly="true">
						</div> 
					</div>
                    <div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('nationality');?></label>
                    <div class="col-sm-12">
							<input type="text"  class="form-control" name="nationality" required>
						</div> 
					</div>

                    <div class="form-group">
    <label class="col-md-9">Religion</label>
    <div class="col-sm-12">
        <select name="religion" class="form-control" required>
            <option value="">Select Religion</option>
            <option value="Christian">Christian</option>
            <option value="Muslim">Muslim</option>
            <option value="Hindu">Hindu</option>
            <option value="Traditional">Traditional</option>
            <option value="Other">Other</option>
        </select>
    </div>
</div>
					
				<!--------------->
					
					</div>
					
					
					<div class="col-sm-6">
					
					<div class="alert alert-success"><?php echo get_phrase('parent_bio_data'); ?>&nbsp;-&nbsp;PART B</div>
					
				
					<div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('region');?></label>
                    <div class="col-sm-12">
							<input type="text"  class="form-control" name="state" required>
						</div> 
					</div>
	
					<div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('National_id_number/_passport_number');?></label>
                    <div class="col-sm-12">
							<input type="text" class="form-control" name="nin" value="" >
						</div> 
					</div>
					
					<div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('gender');?></label>
                    <div class="col-sm-12">
							<input type="text"  class="form-control" name="gender" required>
						</div> 
					</div>
					
					<div class="form-group">
    <label class="col-md-9"><?php echo get_phrase('language_spoken');?></label>
    <div class="col-sm-12">
        <select name="m_tongue" class="form-control" required>
            <option value="">Select Language</option>
            <option value="English">English</option>
            <option value="Luganda">Luganda</option>
            <option value="Swahili">Swahili</option>
            <option value="French">French</option>
            <option value="Other">Other</option>
        </select>
    </div>
</div>
					
					<div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('occupation_status');?></label>
                    <div class="col-sm-12">
							<input type="text"  class="form-control" name="occupation" required>
						</div> 
					</div>
					
					
					<div class="form-group">
                 	<label class="col-md-9" for="example-text"><?php echo get_phrase('email');?></label>
                    <div class="col-sm-12">
							<input type="text" class="form-control" name="email" value="" required>
						</div>
					</div>
					
                    <div class="form-group">
                 	<label class="col-md-12" for="example-text"><?php echo get_phrase ('Password');?></label>
                    <input type="password" name="password" class="form-control"
       onkeyup="CheckPasswordStrength(this.value)">
<span id="password_strength"></span>
                    </div>
		

      			</div>
					</div>
					
					


 <div class="form-group">
						
			<button type="submit" class="btn btn-success btn-sm btn-rounded btn-block"> <i class="fa fa-plus"></i>&nbsp;<?php echo get_phrase('save_parent');?></button>
			<img id="install_progress" src="<?php echo base_url() ?>assets/images/loader-2.gif" style="margin-left: 20px; display: none"/>
						
					</div>
					
					
                <?php echo form_close();?>
	
				</div>
			</div>		
		</div>	
    </div> 
</div>

<div class="row">
                    <div class="col-sm-12">
				  	<div class="panel panel-info">
                            <div class="panel-heading"><i class="fa fa-list"></i>&nbsp; <?php echo get_phrase('list_enquiry');?></div>
                            <div class="panel-wrapper collapse in" aria-expanded="true">
                                <div class="panel-body table-responsive">
			
 								<table id="example23" class="display nowrap" cellspacing="0" width="100%">

                                 <thead>
                        <tr>
                            <th>#</th>
                            <th><div><?php echo get_phrase('Fullname');?></div></th>
                            <th><div><?php echo get_phrase('email');?></div></th>
                            <th><div><?php echo get_phrase('phone');?></div></th>
                            <th><div><?php echo get_phrase('profession');?></div></th>
                            <th><div><?php echo get_phrase('options');?></div></th>
                        </tr>
                    </thead>

    <tbody>

    <?php
   $count = 1; foreach ($select_parent as $key => $parent):?>

        			
            <tr>
            <td><?php echo $count++;?></td>
            <td><?php echo $parent ['sname'];?></td>
            <td><?php echo $parent ['email'];?></td>
            <td><?php echo $parent ['phone'];?></td>
            <td><?php echo $parent ['profession'];?></td>
                <td>
                
                <a onclick="showAjaxModal('<?php echo base_url();?>modal/popup/edit_parent/<?php echo $parent['parent_id'];?>')" class="btn btn-info btn-circle btn-xs"><i class="fa fa-edit"></i></a>
                            <a href="<?php echo base_url();?>admin/parent/delete/<?php echo $parent['parent_id'];?>" onclick="return confirm('Are you sure want to delete?');" class="btn btn-danger btn-circle btn-xs" style="color:white"><i class="fa fa-times"></i></a>
                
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



<script type="text/javascript">

	function get_class_sections(class_id) {

    	$.ajax({
            url: '<?php echo base_url();?>admin/get_class_section/' + class_id ,
            success: function(response)
            {
                jQuery('#section_selector_holder').html(response);
            }
        });

    }

</script>


<script type="text/javascript">

	function CheckPasswordStrength(password) {
	var password_strength = document.getElementById("password_strength");

        //TextBox left blank.
        if (password.length == 0) {
            password_strength.innerHTML = "";
            return;
        }

        //Regular Expressions.
        var regex = new Array();
        regex.push("[A-Z]"); //Uppercase Alphabet.
        regex.push("[a-z]"); //Lowercase Alphabet.
        regex.push("[0-9]"); //Digit.
        regex.push("[$@$!%*#?&]"); //Special Character.

        var passed = 0;

        //Validate for each Regular Expression.
        for (var i = 0; i < regex.length; i++) {
            if (new RegExp(regex[i]).test(password)) {
                passed++;
            }
        }

        //Display status.
        var color = "";
        var strength = "";
        switch (passed) {
            case 0:
            case 1:
            case 2:
                strength = "Weak";
                color = "red";
                break;
            case 3:
                 strength = "Medium";
                color = "orange";
                break;
            case 4:
                 strength = "Strong";
                color = "green";
                break;
               
        }
        password_strength.innerHTML = strength;
        password_strength.style.color = color;

if(passed <= 2){
         document.getElementById('show').disabled = true;
        }else{
            document.getElementById('show').disabled = false;
        }

    }

</script>

<script type="text/javascript">
        $(function() {
            $('input[name="birthday"]').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            }, 
            function(start, end, label) {
                var years = moment().diff(start, 'years');
               // alert("You are " + years + " years old.");
                $("#age").val(years);
            });
        });
</script>
<!-- <div class="row">
                    <div class="col-sm-12">
				  	<div class="panel panel-info">
                            <div class="panel-heading"><i class="fa fa-list"></i>&nbsp; <?php echo get_phrase('list_enquiry');?></div>
                            <div class="panel-wrapper collapse in" aria-expanded="true">
                                <div class="panel-body table-responsive">
			
 								<table id="example23" class="display nowrap" cellspacing="0" width="100%">

                                 <thead>
                        <tr>
                            <th>#</th>
                            <th><div><?php echo get_phrase('name');?></div></th>
                            <th><div><?php echo get_phrase('email');?></div></th>
                            <th><div><?php echo get_phrase('phone');?></div></th>
                            <th><div><?php echo get_phrase('profession');?></div></th>
                            <th><div><?php echo get_phrase('options');?></div></th>
                        </tr>
                    </thead>

    <tbody>

    <?php
   $count = 1; foreach ($select_parent as $key => $parent):?>

        			
            <tr>
            <td><?php echo $count++;?></td>
            <td><?php echo $parent ['name'];?></td>
            <td><?php echo $parent ['email'];?></td>
            <td><?php echo $parent ['phone'];?></td>
            <td><?php echo $parent ['profession'];?></td>
                <td>
                
                <a onclick="showAjaxModal('<?php echo base_url();?>modal/popup/edit_parent/<?php echo $parent['parent_id'];?>')" class="btn btn-info btn-circle btn-xs"><i class="fa fa-edit"></i></a>
                            <a href="<?php echo base_url();?>admin/parent/delete/<?php echo $parent['parent_id'];?>" onclick="return confirm('Are you sure want to delete?');" class="btn btn-danger btn-circle btn-xs" style="color:white"><i class="fa fa-times"></i></a>
                
                </td>
            </tr>
        <?php endforeach;?>
    </tbody>
</table>
</div>
</div>
</div>
</div>
</div> -->





