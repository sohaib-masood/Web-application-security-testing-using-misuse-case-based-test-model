<!DOCTYPE html>
<html>
  <head>
  
    <title>Update Student | COMAND</title>
   <?php $this->load->view('components/header_includes');?>
   <style>
	.form-horizontal .form-group {
   		margin-right:0; 
   		margin-left:0; 
	}
	.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
  		padding: 7px;
  		line-height: 1.42857143;
  		vertical-align: top;
	}
	.form-grouppp{
		float:left;
		width:33%;
	}
	.main-header .logo {
  		padding: 0 0;
	}
	.sidebar-menu .treeview-menu {
  		display: none;
  		list-style: none;
  		padding: 0;
  		margin: 0;
  		padding-left: 45px;
	}
	.box.box-primary {
    	border-top-color: #3c8dbc;
    	min-height: 359px;
	}
	.box{
		min-height:190px;
	}
	.container{
		margin:auto;
		width:100%;
	}
	.bg-yellow, .callout.callout-warning, .alert-warning, .label-warning, .modal-warning .modal-body {
    	background-color: #eeeeee !important;
	}
	.steric{
		color:red;
	}
	@media screen and (min-width: 320px) and (max-width: 564px) {
		table{
			overflow-x: auto;
			display: block;
		}
	}
	</style>
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
        <?php $this->load->view('components/top-bar');?>
    <!-- Left side column. contains the logo and sidebar -->
        <?php $this->load->view('components/left-panel');?>
      <div class="content-wrapper">
        <section class="content-header">
        

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <!-- left column -->
            <div class="col-md-6">
              <!-- general form elements -->
              
              <!-- /.box -->
          <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">General Info</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('student/update' )?>"  method="post" enctype="multipart/form-data">
                  <div class="box-body">
                   <div class="form-group">
                    <label>Admission Date: <span class="steric">*</span></label>
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="date" class="form-control"  data-mask="" value="<?php echo date('Y-m-d', strtotime($student_detail[0]->admission_date));?>" name="date" id="date">
                    </div><!-- /.input group -->
                  </div>
                  
                  <div class="form-group">
                      <label for="exampleInputEmail1">Form Serial # <span class="steric">*</span></label>
                      <input type="text" class="form-control" id="form_serial_no" placeholder="" name="form_serial_no" value="<?php echo $student_detail[0]->form_serial_no; ?>">
                    </div>
                                        
                    
                    <div class="form-group">
                      <label>Campus <span class="steric">*</span></label>
                       <select class="form-control" name="campus" id="campus">
                       <?php
					   	foreach($campus as $single_campus){		
							$selected = "";
							if($student_detail[0]->campus == $single_campus->id){
								$selected = "selected";
							}
					   ?>
                       <option <?php echo $selected; ?> value="<?php echo $single_campus->id; ?>"><?php echo $single_campus->campus_name; ?></option>
						<?php
						}
						?>
				</select>
                    </div>
                  <div class="form-group">
                      <label for="college_roll_number">College Roll # <span class="red">*</span></label>
                      <input type="text" class="form-control" id="college_roll_number" name="college_roll_number" placeholder=""  value="<?php echo $student_detail[0]->college_roll_number; ?>">
                    </div>
                  
                  </div><!-- /.box-body -->

                  
              
              </div><!-- /.box -->
              
           </div><!--col-md-6-->
           <div class="col-md-6">
           <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Program Detail</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
              
                  <div class="box-body">
                    <div class="form-group">
                      <label>University <span class="steric">*</span></label>
                     	<select onChange="getLevelByUniversity();" class="form-control" id="university" name="university">
                      	
                        <?php if ($is_student_updatable == 0){?><option value="std_university">Select University</option><?php } ?>
						 <?php 						 
                        foreach($university as $each)
						{ 
							$selected = "";
							if($student_detail[0]->university == $each['id']){
								$selected = "selected";
							}
							if($is_student_updatable == 0){							
						?>
						<option <?php echo $selected; ?> value="<?php echo $each['id']; ?>"><?php echo trim($each['uni_name']); ?></option>
								 <?php
							}
							else if($selected == "selected"){
						?>
                        		<option <?php echo $selected; ?> value="<?php echo $each['id']; ?>"><?php echo trim($each['uni_name']); ?></option>
                        <?php
							}
						 }
								 ?>
						</select>
                    </div>
                    
                    <div class="form-group">
                      <label>Level <span class="steric">*</span></label>
                      <select onChange='getProgramByUniversityAndLevel();' class="form-control" id="levels" name="degree">
                        <?php if ($is_student_updatable == 0){?><option>Select Level</option><?php } ?>
                        <?php
							if(isset($levels)){
								foreach($levels as $single_level){
									$selected = "";
									if($student_detail[0]->level == $single_level->id){
										$selected = "selected";
									}
									if($is_student_updatable == 0){	
							?>
                            		<option <?php echo $selected;?> value="<?php echo $single_level->id;?>"><?php echo $single_level->program_level_name;?></option>
                            <?php
									}
									elseif($selected == "selected"){
							?>
                            			<option <?php echo $selected;?> value="<?php echo $single_level->id;?>"><?php echo $single_level->program_level_name;?></option>
                            <?php
									}
								}
							}
						?>
                      </select>
                    </div>
                    
                    <div class="form-group">
                      <label>Program <span class="steric">*</span></label>
                      <select onChange='getOfferedInSessions();' class="form-control" id="program" name="course">
                        <?php if ($is_student_updatable == 0){?><option value="std_course">Select Program</option><?php } ?>
                        <?php
							if(isset($programs)){
								foreach($programs as $single_program){
									$selected = "";
									if($student_detail[0]->program == $single_program->id){
										$selected = "selected";
									}
									if($is_student_updatable == 0){	
							?>
                            		<option <?php echo $selected;?> value="<?php echo $single_program->id;?>"><?php echo $single_program->program_name;?></option>
                            <?php
									}
									elseif($selected == "selected"){
							?>
                            		<option <?php echo $selected;?> value="<?php echo $single_program->id;?>"><?php echo $single_program->program_name;?></option>
                            <?php
									}
								}
							}
						?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label>Session <span class="steric">*</span></label>
                       <select class="form-control" name="session" id="session">
                        <?php if ($is_student_updatable == 0){?><option value="std_session">Select Session</option>	<?php } ?>	
                        <?php
							if(isset($sessions)){
								foreach($sessions as $single_session){
									$selected = "";
									if($student_detail[0]->session == $single_session->id){
										$selected = "selected";
									}
									if($is_student_updatable == 0){	
							?>
                            		<option <?php echo $selected;?> value="<?php echo $single_session->id;?>"><?php echo $single_session->name;?></option>
                            <?php
									}
									elseif($selected == "selected"){
							?>
                            		<option <?php echo $selected;?> value="<?php echo $single_session->id;?>"><?php echo $single_session->name;?></option>
                            <?php
									}
								}
							}
						?>				
					   </select>
                    </div>
                  </div><!-- /.box-body -->
                  
                  
                
              </div>
           </div>
        </div><!--row-->      

			<div class="row">
            <div class="col-md-12">
              <!-- Form Element sizes -->
              <div class="box box-success">
                <div class="box-header with-border">
                  <h3 class="box-title">Student Detail</h3>
                </div>
                <div class="box-body">
                <div class="col-md-6">
                    
                  <div class="form-group">
                      <label for="exampleInputEmail1">Full Name <span class="steric">*</span></label>
                      <input type="text" class="form-control" id="full_name" placeholder="" name="student_full_name" value="<?php echo $student_detail[0]->student_full_name; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label for="exampleInputEmail1">Father/Guardian Name <span class="steric">*</span></label>
                      <input type="text" class="form-control" id="father_name" placeholder="" name="student_father_name" value="<?php echo $student_detail[0]->student_father_name; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label>CNIC # <span class="steric">*</span>&nbsp; <span class="small-font green">(Format: xxxxxxxxxxxxx)</span></label>
                      <input type="text"  maxlength="13" class="form-control" id="std_cnic" placeholder="" name="student_cnic" value="<?php echo $student_detail[0]->student_cnic; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label for="exampleInputEmail1">Father/Gradient CNIC # <span class="steric">*</span>&nbsp; <span class="small-font green">(Format: xxxxxxxxxxxxx)</span></label>
                      <input type="text" maxlength="13" class="form-control" id="father_cnic" placeholder="" name="student_father_cnic" value="<?php echo $student_detail[0]->student_father_cnic; ?>">
                  </div>
                  
                  <div class="form-group">
                    <label>Date of Birth: <span class="steric">*</span></label>
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="date" class="form-control"  data-mask="" name="date_of_birth" id="dob" value="<?php echo date('Y-m-d', strtotime($student_detail[0]->date_of_birth));?>">
                    </div><!-- /.input group -->
                  </div>
                  
                  <div class="form-group">
                      <label for="exampleInputEmail1">Caste</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="caste" value="<?php echo $student_detail[0]->caste; ?>">
                  </div>
                  
                  <div class="form-group">
                  	<label for="">Student Image:</label>
                  	<input type="file" name="student_image">
                  </div>
                  
                  </div><!--col-md-6-->
                  
                  <div class="col-md-6">
                  
                  <div class="form-group">
                      <label for="exampleInputEmail1">Father's Occupation</label>
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="father_occupation" value="<?php echo $student_detail[0]->father_occupation; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label>Gender <span class="steric">*</span></label>
                      <select class="form-control" name="gender" id="gender">
                       <option value="std_gender">Select Gender</option>
                       <?php
					   		$male_selected = "";
							$female_selected = "";
							if($student_detail[0]->gender == "Male")
								$male_selected = "selected";
							if($student_detail[0]->gender == "Female")
								$female_selected = "selected";
					   ?>
                        <option <?php echo $male_selected; ?>>Male</option>
                        <option <?php echo $female_selected; ?>>Female</option>
                       
                      </select>
                    </div>
                  
                  <div class="form-group">
                      <label for="exampleInputEmail1">Religion</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="religion"  value="<?php echo $student_detail[0]->religion; ?>">
                  </div>
                  <div class="form-group">
                      <label for="exampleInputEmail1">Telephone #</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="telephone"  value="<?php echo $student_detail[0]->telephone; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label for="exampleInputEmail1">Mobile #</label>
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="mobile"  value="<?php echo $student_detail[0]->mobile; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label>Mailing Address</label>
                      <textarea class="form-control" rows="4" placeholder="Enter ..." name="mail_address"><?php echo $student_detail[0]->mail_address; ?></textarea>
                  </div>
                  
                </div><!-- /.box-body -->
              </div><!-- /.box -->
              </div><!--col-md-6-->
              
           </div><!--col-md-12-->
        </div><!--row-->
        
        <div class="row">
        	<div class="col-md-12">
            	<div class="box box-warning">
                <div class="box-header with-border">
                  <h3 class="box-title">Educational Record</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                
                   <table class="table table-bordered">
                    <tbody><tr class="odd">
                      <th>Class</th>
                      <th>Roll No.</th>
                      <th>Univ/Board</th>
                      <th>Year</th>
                      <th>Subject</th>
                      <th>Total Marks</th>
                      <th>Marks Obtained</th>
                      <th>Division</th>
                    </tr>
                    
                    <tr>
                      <td>Matric</td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="matric_roll_no" value="<?php echo $student_detail[0]->matric_roll_no; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="matric_board" value="<?php echo $student_detail[0]->matric_board; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="matric_year" value="<?php echo $student_detail[0]->matric_year; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="matric_subject" value="<?php echo $student_detail[0]->matric_subject; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="matric_total_marks" value="<?php echo $student_detail[0]->matric_total_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="matric_obtain_marks" value="<?php echo $student_detail[0]->matric_obtain_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="matric_devision" value="<?php echo $student_detail[0]->matric_devision; ?>"></td>
                    </tr>
                    
                    <tr class="odd">
                      <td>F.A / F.Sc/ BS</td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="inter_roll_no" value="<?php echo $student_detail[0]->inter_roll_no; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="inter_board" value="<?php echo $student_detail[0]->inter_board; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="inter_year" value="<?php echo $student_detail[0]->inter_year; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="inter_subject" value="<?php echo $student_detail[0]->inter_subject; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="inter_total_marks" value="<?php echo $student_detail[0]->inter_total_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="inter_obtain_marks" value="<?php echo $student_detail[0]->inter_obtain_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="inter_devision" value="<?php echo $student_detail[0]->inter_devision; ?>"></td>
                    </tr>
                    
                    <tr>
                      <td>B.A/B.Sc/BS</td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="bs_roll_no" value="<?php echo $student_detail[0]->bs_roll_no; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="bs_board" value="<?php echo $student_detail[0]->bs_board; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="bs_year" value="<?php echo $student_detail[0]->bs_year; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="bs_subject" value="<?php echo $student_detail[0]->bs_subject; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="bs_total_marks" value="<?php echo $student_detail[0]->bs_total_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="bs_obtain_marks" value="<?php echo $student_detail[0]->bs_obtain_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="bs_devision" value="<?php echo $student_detail[0]->bs_devision; ?>"></td>
                    </tr>
                    
                    <tr class="odd">
                      <td>MA/MSc</td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="master_roll_no" value="<?php echo $student_detail[0]->master_roll_no; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="master_board" value="<?php echo $student_detail[0]->master_board; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="master_year" value="<?php echo $student_detail[0]->master_year; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="master_subject" value="<?php echo $student_detail[0]->master_subject; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="master_total_marks" value="<?php echo $student_detail[0]->master_total_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="master_obtain_marks" value="<?php echo $student_detail[0]->master_obtain_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="master_devision" value="<?php echo $student_detail[0]->master_devision; ?>"></td>
                    </tr>
                    <tr>
                      <td>Other</td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="other_roll_no" value="<?php echo $student_detail[0]->other_roll_no; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="other_board" value="<?php echo $student_detail[0]->other_board; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="other_year" value="<?php echo $student_detail[0]->other_year; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="other_subject" value="<?php echo $student_detail[0]->other_subject; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="other_total_marks" value="<?php echo $student_detail[0]->other_total_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="other_obtain_marks" value="<?php echo $student_detail[0]->other_obtain_marks; ?>"></td>
                      <td><input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="other_devision" value="<?php echo $student_detail[0]->other_devision; ?>"></td>
                    </tr>
                  </tbody></table>

                  
                </div><!-- /.box-body -->
              </div>
            </div>
        </div>
        
        <div class="row">
        	<div class="col-md-6">
            	<div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title">Compulsry Subjects to be Studied</h3>
                </div>
                <div class="box-body">
                	<div class="form-group">
                      <label></label>
                      <textarea class="form-control" rows="3" placeholder="Enter ..." name="complusry_subject"><?php echo $student_detail[0]->complusry_subject; ?></textarea>
                    </div>
                  
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div>
            <div class="col-md-6">
            	<!-- Input addon -->
              <div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">Optional Subjects to be Studied</h3>
                </div>
                <div class="box-body">
                  <div class="form-group">
                      <label></label>
                      <textarea class="form-control" rows="3" placeholder="Enter ..." name="optional_subject"><?php echo $student_detail[0]->optional_subject; ?></textarea>
                    </div>
                     </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div>
        </div>      
              <div class="row">
              	<div class="col-md-6">
                	<div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Relative Studying in COMAND College</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <div class="form-grouppp">
                      <label for="exampleInputEmail1">Name</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_name1" value="<?php echo $student_detail[0]->relative_name1; ?>">
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_name2" value="<?php echo $student_detail[0]->relative_name2; ?>">
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_name3" value="<?php echo $student_detail[0]->relative_name3; ?>">
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_name4" value="<?php echo $student_detail[0]->relative_name4; ?>">
                      <input type="test" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_name5" value="<?php echo $student_detail[0]->relative_name5; ?>">
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_name6" value="<?php echo $student_detail[0]->relative_name6; ?>">
                    </div>
                    <div class="form-grouppp">
                      <label for="exampleInputEmail1">Relation</label>
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relation1" value="<?php echo $student_detail[0]->relation1; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relation2" value="<?php echo $student_detail[0]->relation2; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relation3" value="<?php echo $student_detail[0]->relation3; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relation4" value="<?php echo $student_detail[0]->relation4; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relation5" value="<?php echo $student_detail[0]->relation5; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relation6" value="<?php echo $student_detail[0]->relation6; ?>">
                    </div>
                    <div class="form-grouppp">
                      <label for="exampleInputEmail1">Class</label>
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_class1" value="<?php echo $student_detail[0]->relative_class1; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_class2" value="<?php echo $student_detail[0]->relative_class2; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_class3" value="<?php echo $student_detail[0]->relative_class3; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_class4" value="<?php echo $student_detail[0]->relative_class4; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_class5" value="<?php echo $student_detail[0]->relative_class5; ?>">
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="relative_class6" value="<?php echo $student_detail[0]->relative_class6; ?>">
                    </div>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
                </div>
                <div class="col-md-6">
                	<div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Admitted/Not Admitted</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                	<div class="form-group">
                      <label>Admitted/Not Admitted <span class="steric">*</span></label>
                      <select class="form-control" name="admission_status" id="status">
                        <option>Select Admission Status</option>
                        <?php
							foreach($admission_status as $single_status){
								$selected = "";
								if($student_detail[0]->admission_status == $single_status->id)
									$selected = "selected";
						?>
                        		<option <?php echo $selected; ?> value="<?php echo $single_status->id; ?>"><?php echo $single_status->status_text; ?></option>
                        <?php
							}
						?>
                        
                      </select>
                    </div>
                    <h3 class="box-title">Committee's Recommendation</h3>
                    <div class="form-group">
                      <label></label>
                      <textarea class="form-control" rows="3" placeholder="Enter ..." name="committee_views" ><?php echo $student_detail[0]->committee_views; ?></textarea>
                    </div>
                </div><!-- /.box-body -->
                </div>
                <input type="hidden" name="student_id" id="student_id" value="<?php echo $student_id; ?>">
              	<input type="button"  onClick="ValidateFormData();" value="Update Student " class="btn btn-primary pull-right" />
              
                </div>
              </div>
              </form>
               </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      <?php $this->load->view('components/footer'); ?>

      
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
  <script>
  function ValidateFormData(){
	 // alert("here");
	  var date = document.getElementById('date').value;
				if(date == ""){
				alert("Admission date is required!!!");
				document.getElementById('date').focus();
				return false;
		}
		var form_serial_no = document.getElementById('form_serial_no').value;
				if(form_serial_no == ""){
				alert(" Form Serial # is required!!!");
				document.getElementById('form_serial_no').focus();
				return false;
		}		var college_roll_number = document.getElementById('college_roll_number').value;
		if(college_roll_number== ""){
			alert("Please enter Roll Number!!!");
			document.getElementById('college_roll_number').focus();
			return false;
			}		
			
		var university = document.getElementById("university");
				 //var selectedValue = university.options[university.selectedIndex].value;
		if (university.selectedIndex == 'std_university')
		{
			 alert("Please select University!!!");
			 university.focus();
			 return false;
		}
		var level = document.getElementById("levels");
		if (level.selectedIndex == 'Select Level')
		{
			 alert("Please select Level of Education!!!");
			 level.focus();
			 return false;
		}
		var program = document.getElementById("program");	
		if (program.selectedIndex == 'Select Program')
		{
			 alert("Please select Program!!!");
			 program.focus();
			 return false;
		}
		var session = document.getElementById("session");
				if (session.selectedIndex == 'Select Session')
				{
				 alert("Please specify Session!!!");
				 session.focus();
				 return false;	
		}
		var full_name = document.getElementById('full_name').value;
			if(full_name == ""){
				alert("Student Name is required!!!");
				document.getElementById('full_name').focus();
				return false;
		}
		var father_name = document.getElementById('father_name').value;
			if(father_name == ""){
				alert(" Father/guardian name is required!!!");
				document.getElementById('father_name').focus();
				return false;
		}
		var std_cnic = document.getElementById('std_cnic');
			if(std_cnic.value == "" || std_cnic.value.length != 13 || isNaN(std_cnic.value)){
				alert(" Please enter valid CNIC of student!!!");
				document.getElementById('std_cnic').focus();
				return false;
		}
		var father_cnic = document.getElementById('father_cnic');
			if(father_cnic.value == "" || father_cnic.value.length != 13 || isNaN(father_cnic.value)){
				alert(" Please enter valid CNIC of student's father/guardian!!!");
				document.getElementById('father_cnic').focus();
				return false;
		}
		var dob = document.getElementById('dob').value;
		if(dob == ""){
			alert(" Valid Date Of Birth is required!!!");
			document.getElementById('dob').focus();
			return false;
		}
		var gender = document.getElementById("gender");
		if (gender.selectedIndex == 0)
		{
			 alert("Please specify Gender!!!");
			 gender.focus();
			 return false;	
		}	
		var status = document.getElementById('status');
			if(status.selectedIndex == 0){
				alert("Define Admission Status!!!");
				document.getElementById('status').focus();
				return false;
		}
		document.forms["add_data"].submit();
   }
   </script>
   <script>
		function getProgramByUniversityAndLevel(){
			var university = document.getElementById('university');
			var level = document.getElementById('levels');
			
			if(university.selectedIndex == 0){
				return false;
			}
			if(level.selectedIndex == 0){
				return false;
			}
				
			var form_data = {
				university : university.options[university.selectedIndex].value,
				level : level.options[level.selectedIndex].value
			}
			$('#pre-loader').show();
			$.ajax({
				url: "<?php echo basic_url('program_detail/getProgramByUniversityAndLevel'); ?>",
				type:'POST',
				data:form_data,
				success: function(msg){
					document.getElementById('program').innerHTML = msg;
				},
				complete: function(){
					$('#pre-loader').hide();
				}
			});
		}
		function getLevelByUniversity(){
			var university = document.getElementById('university');
			if(university.selectedIndex == 0){
				return false;
			}
			var form_data = {
				university : university.options[university.selectedIndex].value
			}
			$('#pre-loader').show();
			$.ajax({
				url: "<?php echo basic_url('program_detail/getLevelsByUniversity'); ?>",
				type:'POST',
				data:form_data,
				success: function(msg){
					document.getElementById('levels').innerHTML = msg;
				},
				complete: function(){
					$('#pre-loader').hide();
				}
			});
		}
		function getOfferedInSessions(){
			var program = document.getElementById('program');
			if(program.selectedIndex == 0){				
				return false;
			}
			var form_data = {
				program : program.options[program.selectedIndex].value
			}
			$('#pre-loader').show();
			$.ajax({
				url: "<?php echo basic_url('program_detail/getOfferedInSessions'); ?>",
				type:'POST',
				data:form_data,
				success: function(msg){
					document.getElementById('session').innerHTML = msg;
				},
				complete: function(){
					$('#pre-loader').hide();
				}
			});
		}
	  function comfirmation(id){
		job=confirm("Are you sure to delete permanently?");
		if(job==true)
		{
			var url = "<?php echo site_url('student/delete');?>/" + id;
			window.location.href = url;
		}
	  }
  </script>
  <?php $this->load->view('components/footer_includes');?>
  </body>
</html>
