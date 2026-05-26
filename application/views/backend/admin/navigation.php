<!-- Left navbar-header -->
<div class="navbar-default sidebar" role="navigation">
    <div class="sidebar-nav navbar-collapse slimscrollsidebar">
        <ul class="nav" id="side-menu">
            
            <!-- SEARCH BAR (Mobile View Only) -->
            <li class="sidebar-search hidden-sm hidden-md hidden-lg">
                <div class="input-group custom-search-form">
                    <input type="text" class="form-control" placeholder="Search..."> 
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="button"> <i class="fa fa-search"></i> </button>
                    </span> 
                </div>
            </li>

            <!-- USER PROFILE DROPDOWN -->
            <li class="user-pro">
                <?php
                    $key = $this->session->userdata('login_type') . '_id';
                    $face_file = 'uploads/' . $this->session->userdata('login_type') . '_image/' . $this->session->userdata($key) . '.jpg';
                    if (!file_exists($face_file)) {
                        $face_file = 'uploads/default.jpg';                                 
                    }
                ?>
                <a href="#" class="waves-effect">
                    <img src="<?php echo base_url() . $face_file;?>" alt="user-img" class="img-circle"> 
                    <span class="hide-menu">
                        <?php 
                            $account_type   =   $this->session->userdata('login_type');
                            $account_id     =   $account_type.'_id';
                            $name           =   $this->crud_model->get_type_name_by_id($account_type , $this->session->userdata($account_id), 'name');
                            echo $name;
                        ?>
                        <span class="fa arrow"></span>
                    </span>
                </a>
                <ul class="nav nav-second-level">
                    <li><a href="javascript:void(0)"><i class="ti-user"></i> My Profile</a></li>
                    <li><a href="javascript:void(0)"><i class="ti-email"></i> Inbox</a></li>
                    <li><a href="javascript:void(0)"><i class="ti-settings"></i> Account Setting</a></li>
                    <li><a href="<?php echo base_url();?>login/logout"><i class="fa fa-power-off"></i> Logout</a></li>
                </ul>
            </li>

            <!-- CORE SYSTEM NAVIGATION -->
            
            <!-- Dashboard -->
            <li> 
                <a href="<?php echo base_url();?>admin/dashboard" class="waves-effect"><i class="ti-dashboard p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('Dashboard') ;?></span></a> 
            </li>

            <!-- Academic Terms Management -->
            <li class="<?php if ($page_name == 'manage_terms') echo 'active'; ?>">
                <a href="<?php echo base_url(); ?>term/manage_terms" class="waves-effect">
                    <i class="fa fa-calendar-check-o p-r-10"></i>
                    <span class="hide-menu"><?php echo 'Manage Terms'; ?></span>
                    <?php 
                    $active_term = $this->db->get_where('academic_terms', array('status' => 'open'))->row();
                    if($active_term): ?>
                        <span class="label label-info pull-right"><?php echo $active_term->term_name; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- MODULE 1: ACADEMICS ARRANGEMENT -->
            <li> 
                <a href="javascript:void(0);" class="waves-effect"><i class="fa fa-mortar-board p-r-10"></i> <span class="hide-menu"> <?php echo get_phrase('Academic Setup');?> <span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level <?php if (in_array($page_name, ['class', 'section', 'subject', 'academic_syllabus', 'timetable_create', 'timetable_view'])) echo 'opened active'; ?>">
                    <li class="<?php if ($page_name == 'class') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/classes"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('manage_classes'); ?></a></li>
                    <li class="<?php if ($page_name == 'section') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/section"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('manage_streams'); ?></a></li>
                    <li class="<?php if ($page_name == 'subject') echo 'active'; ?>"><a href="<?php echo base_url(); ?>subject/subject/"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('manage_subjects'); ?></a></li>
                    <li class="<?php if ($page_name == 'academic_syllabus') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/academic_syllabus"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('syllabus'); ?></a></li>
                    <li class="<?php if ($page_name == 'timetable_view') echo 'active'; ?>"><a href="<?php echo base_url(); ?>timetable/timetable_view"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('view_timetable'); ?></a></li>
                </ul>
            </li>

            <!-- MODULE 2: STUDENT MANAGEMENT -->
            <li class="student"> 
                <a href="#" class="waves-effect"><i class="fa fa-users p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('manage_students');?><span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level <?php if (in_array($page_name, ['new_student', 'student_information', 'view_student', 'studentCategory', 'studentHouse', 'clubActivity', 'socialCategory', 'promotion', 'student_report'])) echo 'opened active has-sub'; ?>">
                    <li class="<?php if ($page_name == 'new_student') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/new_student"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('admission_form'); ?></a></li>
                    <li class="<?php if ($page_name == 'student_information' || $page_name == 'view_student') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/student_information"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('list_students'); ?></a></li>
                    <li class="<?php if ($page_name == 'promotion') echo 'active'; ?>"><a href="<?php echo base_url(); ?>promotion"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('Student Promotion'); ?></a></li>
                    <li class="<?php if ($page_name == 'studentCategory') echo 'active'; ?>"><a href="<?php echo base_url(); ?>studentcategory/studentCategory"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('Student Categories'); ?></a></li>
                    <li class="<?php if ($page_name == 'studentHouse') echo 'active'; ?>"><a href="<?php echo base_url(); ?>studenthouse/studentHouse"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('Student House'); ?></a></li>
                    <li class="<?php if ($page_name == 'clubActivity') echo 'active'; ?>"><a href="<?php echo base_url(); ?>activity/clubActivity"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('Student Activity'); ?></a></li>
                    <li class="<?php if ($page_name == 'socialCategory') echo 'active'; ?>"><a href="<?php echo base_url(); ?>socialcategory/socialCategory"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('Social Category'); ?></a></li>
                    <li class="<?php if ($page_name == 'student_report') echo 'active'; ?>"><a href="<?php echo base_url(); ?>index.php/report/student_report"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('student_filter_report'); ?></a></li>
                </ul>
            </li>
            
            <!-- MODULE 2b: PARENT MANAGEMENT -->
            <li class="<?php if($page_name == 'parent') echo 'active';?>">
                <a href="<?php echo base_url();?>admin/parent" class="waves-effect"><i class="fa fa-user-plus p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('manage_parents');?></span></a>    
            </li>

            <!-- MODULE 3: STAFF & HR RELATION -->
            <li class="<?php if (in_array($page_name, ['department', 'teacher', 'teacher_attendance', 'teacher_salary'])) echo 'opened active'; ?>">
                <a href="#" class="waves-effect"><i class="fa fa-vcard-o p-r-10"></i> <span class="hide-menu">Staff & HR Module <span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level">
                    <li class="<?php if ($page_name == 'department') echo 'active'; ?>"><a href="<?php echo base_url(); ?>department/department"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('department'); ?></a></li>
                    <li class="<?php if ($page_name == 'teacher') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/teacher"><i class="fa fa-angle-double-right p-r-10"></i>Staff Directory</a></li>
                    <li class="<?php if ($page_name == 'teacher_attendance') echo 'active'; ?>"><a href="<?php echo base_url(); ?>index.php/admin/teacher_attendance"><i class="fa fa-angle-double-right p-r-10"></i>Daily Attendance</a></li>
                    <li class="<?php if ($page_name == 'teacher_salary') echo 'active'; ?>"><a href="<?php echo base_url(); ?>index.php/admin/teacher_salary"><i class="fa fa-angle-double-right p-r-10"></i>Payroll & Salary</a></li>
                </ul>
            </li>

            <!-- MODULE 4: STUDENT ATTENDANCE TRACER -->
            <li class="attendance"> 
                <a href="#" class="waves-effect"><i class="fa fa-check-square-o p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('Student Attendance');?><span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level <?php if ($page_name == 'manage_attendance' || $page_name == 'attendance_report') echo 'opened active'; ?>">
                    <li class="<?php if ($page_name == 'manage_attendance') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/manage_attendance/<?php echo date("d/m/Y"); ?>"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('mark_attendance'); ?></a></li>
                    <li class="<?php if ($page_name == 'attendance_report') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/attendance_report"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('view_attendance'); ?></a></li>
                </ul>
            </li>

            <!-- MODULE 5: EXAMINATIONS & GRADES -->
            <li> 
                <a href="#" class="waves-effect"><i class="fa fa-pencil-square-o p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('manage_exams');?><span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level <?php if (in_array($page_name, ['examQuestion', 'createExamination', 'enter_marks', 'marks', 'student_marksheet_subject', 'manage_marks'])) echo 'opened active'; ?>">
                    <li class="<?php if ($page_name == 'createExamination') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/createExamination"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('Add Examination'); ?></a></li>
                    <li class="<?php if ($page_name == 'examQuestion') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/examQuestion"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('question_paper'); ?></a></li>
                    <li class="<?php if ($page_name == 'enter_marks') echo 'active'; ?>"><a href="<?php echo base_url(); ?>assessment/index"><i class="fa fa-angle-double-right p-r-10"></i>Term Assessment</a></li>
                    <li class="<?php if ($page_name == 'marks') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/marks"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('class_teacher'); ?> (Scores)</a></li>
                    <li class="<?php if ($page_name == 'student_marksheet_subject') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/student_marksheet_subject"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('subject_teacher'); ?> (Scores)</a></li>
                    <li class="<?php if ($page_name == 'manage_marks') echo 'active'; ?>"><a href="<?php echo base_url(); ?>index.php/admin/manage_marks"><i class="fa fa-angle-double-right p-r-10"></i>Marks Dashboard</a></li>
                </ul>
            </li>

            <!-- MODULE 5b: GENERATE REPORTS & REPORT CARDS -->
            <li> 
                <a href="#" class="waves-effect"><i class="fa fa-file-pdf-o p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('Generate Reports');?><span class="fa arrow"></span></span></a>
                        
                        <ul class=" nav nav-second-level">  
   
                <li class="<?php if ($page_name == 'studentPaymentReport') echo 'active'; ?>">
                        <a href="<?php echo base_url(); ?>report/studentPaymentReport">
                        <i class="fa fa-angle-double-right p-r-10"></i>
                           <span class="hide-menu"><?php echo get_phrase('Student Payments'); ?></span>
                        </a>
                </li><li class="<?php if ($page_name == 'class_defaulters_report') echo 'active'; ?>">
            <a href="<?php echo base_url(); ?>index.php/admin/class_defaulters_report">
                <i class="ti-alert p-r-10" style="color: #d9534f;"></i> Class Defaulters List
            </a>
        </li>

                
                <li class="<?php if ($page_name == 'classAttendanceReport') echo 'active'; ?> ">
                        <a href="<?php echo base_url(); ?>report/classAttendanceReport">
                        <i class="fa fa-angle-double-right p-r-10"></i>
                             <span class="hide-menu"><?php echo get_phrase('Attendance Report'); ?></span>
                        </a>
                </li>
                
                <li class="<?php if ($page_name == 'examMarkReport') echo 'active'; ?> ">
                        <a href="<?php echo base_url(); ?>report/examMarkReport">
                        <i class="fa fa-angle-double-right p-r-10"></i>
                             <span class="hide-menu"><?php echo get_phrase('Exam Mark Report'); ?></span>
                        </a>
                </li>
                <li class="<?php if($page_name == 'daily_collection' || $page_name == 'subject_performance') echo 'active';?>">
    <a href="#">
        <i class="fa fa-angle-double-right p-r-10"></i>
        <span><?php echo get_phrase('school_reports');?></span>
    </a>
    <ul>
        <li class="<?php if($page_name == 'daily_collection') echo 'active';?>">
            <a href="<?php echo base_url();?>index.php/report/daily_collection">
                <span><i class="fa fa-angle-double-right p-r-10"></i> <?php echo get_phrase('daily_collection');?></span>
            </a>
        </li>
        <li class="<?php if($page_name == 'subject_performance') echo 'active';?>">
            <a href="<?php echo base_url();?>index.php/report/subject_performance">
                <span><i class="fa fa-angle-double-right p-r-10"></i> <?php echo get_phrase('subject_performance');?></span>
            </a>
        </li>
    </ul>
    
</li></ul>
            </li>

            <!-- MODULE 6: FINANCIAL ACCOUNTS (FEE COLLECTION & EXPENSES) -->
            <li class="collect_fee"> 
                <a href="#" class="waves-effect"><i class="fa fa-money p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('Financial Accounts');?><span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level <?php if (in_array($page_name, ['fees_payment', 'financial_report', 'student_invoice', 'expense', 'expense_category'])) echo 'opened active'; ?>">
                    <li class="<?php if ($page_name == 'fees_payment') echo 'active'; ?>"><a href="<?php echo base_url(); ?>index.php/payment"><i class="fa fa-angle-right p-r-10"></i><?php echo get_phrase('fees_payment'); ?></a></li>
                    <li class="<?php if ($page_name == 'student_invoice') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/student_invoice"><i class="fa fa-angle-right p-r-10"></i><?php echo get_phrase('manage_invoice'); ?></a></li>
                    <li class="<?php if ($page_name == 'financial_report') echo 'active'; ?>"><a href="<?php echo base_url(); ?>index.php/payment/financial_report"><i class="fa fa-angle-right p-r-10"></i><?php echo get_phrase('financial_report'); ?></a></li>
                    <li class="<?php if ($page_name == 'expense') echo 'active'; ?>"><a href="<?php echo base_url(); ?>expense/expense"><i class="fa fa-minus-circle p-r-10"></i><?php echo get_phrase('expense'); ?></a></li>
                    <li class="<?php if ($page_name == 'expense_category') echo 'active'; ?>"><a href="<?php echo base_url(); ?>expense/expense_category"><i class="fa fa-minus-circle p-r-10"></i><?php echo get_phrase('expense_category'); ?></a></li>
                </ul>
            </li>

            <!-- MODULE 7: SCHOOL RESOURCE CENTER (DOWNLOADS) -->
            <li> 
                <a href="#" class="waves-effect"><i class="fa fa-download p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('download_page');?><span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level <?php if ($page_name == 'assignment' || $page_name == 'study_material') echo 'opened active'; ?>">
                    <li class="<?php if ($page_name == 'assignment') echo 'active'; ?>"><a href="<?php echo base_url(); ?>assignment/assignment"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('assignments'); ?></a></li>
                    <li class="<?php if ($page_name == 'study_material') echo 'active'; ?>"><a href="<?php echo base_url(); ?>studymaterial/study_material"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('study_materials'); ?></a></li>
                </ul>
            </li>

            <!-- MODULE 8: HOSTEL UTILITIES -->
            <li> 
                <a href="#" class="waves-effect"><i class="fa fa-university p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('hostel_information');?><span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level <?php if (in_array($page_name, ['dormitory', 'hostel_category', 'hostel_room'])) echo 'opened active'; ?>">
                    <li class="<?php if ($page_name == 'dormitory') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/dormitory"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('manage_hostel'); ?></a></li>
                    <li class="<?php if ($page_name == 'hostel_category') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/hostel_category"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('hostel_category'); ?></a></li>
                    <li class="<?php if ($page_name == 'hostel_room') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/hostel_room"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('hostel_room'); ?></a></li>
                </ul>
            </li>
            
            <!-- MODULE 9: TRANSPORT SYSTEM -->
            <li> 
                <a href="#" class="waves-effect"><i class="fa fa-car p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('transportation');?><span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level <?php if (in_array($page_name, ['transport', 'transport_route', 'vehicle'])) echo 'opened active'; ?>">
                    <li class="<?php if ($page_name == 'transport') echo 'active'; ?>"><a href="<?php echo base_url(); ?>transportation/transport"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('transports'); ?></a></li>
                    <li class="<?php if ($page_name == 'transport_route') echo 'active'; ?>"><a href="<?php echo base_url(); ?>transportation/transport_route"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('transport_route'); ?></a></li>
                    <li class="<?php if ($page_name == 'vehicle') echo 'active'; ?>"><a href="<?php echo base_url(); ?>transportation/vehicle"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('manage_vehicle'); ?></a></li>
                </ul>
            </li>

            <!-- MODULE 10: COMMUNICATOR (NOTICES, ENQUIRIES, EVENTS & CLUBS) -->
            <li> 
                <a href="#" class="waves-effect"><i class="fa fa-bullhorn p-r-10"></i> <span class="hide-menu">Communications <span class="fa arrow"></span></span></a>
                <ul class="nav nav-second-level <?php if (in_array($page_name, ['enquiry_category', 'list_enquiry', 'club', 'circular', 'noticeboard'])) echo 'opened active'; ?>">
                    <li class="<?php if ($page_name == 'noticeboard') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/noticeboard"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('manage_notice'); ?></a></li>
                    <li class="<?php if ($page_name == 'circular') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/circular"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('manage_events'); ?></a></li>
                    <li class="<?php if ($page_name == 'club') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/club"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('school_clubs'); ?></a></li>
                    <li class="<?php if ($page_name == 'enquiry_category') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/enquiry_category"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('Equiry Category'); ?></a></li>
                    <li class="<?php if ($page_name == 'list_enquiry') echo 'active'; ?>"><a href="<?php echo base_url(); ?>admin/list_enquiry"><i class="fa fa-angle-double-right p-r-10"></i><?php echo get_phrase('list_enquiries'); ?></a></li>
                </ul>
            </li>

            <li> <a href="#" class="waves-effect"><i data-icon="&#xe006;" class="fa fa-gears p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('manage_importations');?><span class="fa arrow"></span></span></a>
        
                        <ul class=" nav nav-second-level">  
   
                <li class="<?php if ($page_name == 'import_students') echo 'active'; ?> ">
    <a href="<?php echo base_url(); ?>studentimport">
        <i class="fa fa-upload p-r-10"></i>
        <span class="hide-menu"><?php echo get_phrase('import_students'); ?></span>
    </a>
</li>

                
                <li class="<?php if ($page_name == 'import_students') echo 'active'; ?> ">
    <a href="<?php echo base_url(); ?>studentimport">
        <i class="fa fa-upload p-r-10"></i>
        <span class="hide-menu"><?php echo get_phrase('import_marks'); ?></span>
    </a>
</li>
                
                <li class="<?php if ($page_name == 'import_students') echo 'active'; ?> ">
    <a href="<?php echo base_url(); ?>studentimport">
        <i class="fa fa-upload p-r-10"></i>
        <span class="hide-menu"><?php echo get_phrase('import_parents'); ?></span>
    </a>
</li>
          <li class="<?php if ($page_name == 'import_students') echo 'active'; ?> ">
    <a href="<?php echo base_url(); ?>studentimport">
        <i class="fa fa-upload p-r-10"></i>
        <span class="hide-menu"><?php echo get_phrase('import_payments'); ?></span>
    </a>
</li>

     
                 </ul>
                </li>


            <!-- SYSTEM SETTINGS -->
            <li> <a href="#" class="waves-effect"><i data-icon="&#xe006;" class="fa fa-gears p-r-10"></i> <span class="hide-menu"><?php echo get_phrase('system_settings');?><span class="fa arrow"></span></span></a>
        
        <ul class=" nav nav-second-level<?php
                if ($page_name == 'system_settings' ||
                    $page_name == 'manage_language' ||
                    $page_name == 'paymentSetting' ||
                    $page_name == 'sms_settings')
                    echo 'opened active';
                ?>">  

 
                 <li class="<?php if ($page_name == 'system_settings') echo 'active'; ?> ">
                        <a href="<?php echo base_url(); ?>systemsetting/system_settings">
                        <i class="fa fa-angle-double-right p-r-10"></i>
                             <span class="hide-menu"><?php echo get_phrase('general_settings'); ?></span>
                        </a>
                    </li>

  

                    <li class="<?php if ($page_name == 'sms_settings') echo 'active'; ?> ">
                        <a href="<?php echo base_url(); ?>smssetting/sms_settings">
                        <i class="fa fa-angle-double-right p-r-10"></i>
                             <span class="hide-menu"><?php echo get_phrase('manage_sms_api'); ?></span>
                        </a>
                    </li>



                    <li class="<?php if ($page_name == 'manage_language') echo 'active'; ?> ">
                        <a href="<?php echo base_url(); ?>admin/manage_language">
                        <i class="fa fa-angle-double-right p-r-10"></i>
                             <span class="hide-menu"><?php echo get_phrase('manage_language'); ?></span>
                        </a>
                    </li>


                    <li class="<?php if ($page_name == 'paymentSetting') echo 'active'; ?> ">
                        <a href="<?php echo base_url(); ?>payment/paymentSetting">
                        <i class="fa fa-angle-double-right p-r-10"></i>
                             <span class="hide-menu"><?php echo get_phrase('Payment Settings'); ?></span>
                        </a>
                    </li>
     
                 </ul>
                </li>
        </ul>
    </div>
</div>