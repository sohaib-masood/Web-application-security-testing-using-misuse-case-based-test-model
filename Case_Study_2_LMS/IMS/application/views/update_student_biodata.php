<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>COMAND | Students Data</title>
    <?php $this->load->view('components/header_includes'); ?>
        
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
      <?php $this->load->view('components/top-bar'); ?>      
      
      <?php $this->load->view('components/left-panel'); ?>
      
      <div class="content-wrapper">
        
        <section class="content-header">
         
        </section>

        <!-- Main content -->
        <section class="content">        	
          <div class="row">
            <!-- left column -->
            <div class="col-md-6">
              <!-- general form elements -->
              
              <?php
			  
			  		if( ($this->session->userdata('user_role') == USER_IS_ADMIN) || ($this->session->userdata('user_role') == USER_IS_MAIN_SUB_ADMIN) ){
						$this->load->view('components/student_biodata/edit_data');
					}
			  
			  ?>                            
              <!-- form start -->
         	 <form role="form" enctype="multipart/form-data" name="update_student_biodata_form" id="update_student_biodata_form" action="<?php echo basic_url('student_biodata/update'); ?>" method="post">
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">General Info</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                 <div class="form-group">
                    <label>Admission Date <span class="red">*</span></label>
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="date" class="form-control"  data-mask="" name="admission_date" id="admission_date" value="<?php echo date('Y-m-d', strtotime($student_biodata[0]->admission_date)); ?>">
                    </div><!-- /.input group -->
                  </div>
                  <div class="form-group">
                      <label for="college_roll_number">College Roll # <span class="red">*</span></label>
                      <input type="text" class="form-control" id="college_roll_number" name="college_roll_number" placeholder=""  value="<?php echo $student_biodata[0]->college_roll_number; ?>">
                    </div>
                    <div class="form-group">
                      <label for="serial_number">Form Serial # <span class="red">*</span></label>
                      <input type="text" class="form-control" id="serial_number" name="serial_number" placeholder="" value="<?php echo $student_biodata[0]->form_serial_number; ?>" >
                    </div>
                    <div class="form-group">
                      <label>Session <span class="red">*</span></label>
                      <?php
							$selected_2014_2016 = "";
							$selected_2015_2017 = "";
							if($student_biodata[0]->session == "2014-2016")
								$selected_2014_2016 = "selected";
							if($student_biodata[0]->session == "2015-2017")
								$selected_2015_2017 = "selected";
						?> 
                      <select class="form-control" id="session" name="session">
                      	<option <?php echo $selected_2014_2016; ?> value="2014-2016">Session 2014-2016</option>
                        <option <?php echo $selected_2015_2017; ?> value="2015-2017">Session 2015-2017</option>
                      </select>
                    </div>
                    
                    <div class="form-group">
                      <label>Campus <span class="red">*</span></label>
                      <select class="form-control" id="campus" name="campus">
                        <option value="COMAND Sahiwal">COMAND Sahiwal</option>
                      </select>
                    </div>
                  
                  
                  </div><!-- /.box-body -->
                               
              </div><!-- /.box -->


              <!-- Form Element sizes -->
              <div class="box box-success">
                <div class="box-header with-border">
                  <h3 class="box-title">Student Detail</h3>
                </div>
                <div class="box-body">
                  <!--<label>Student Image:</label>
                  <input type="file" id="student_image" name="student_image"><br>-->
                  <div class="form-group">
                      <label for="full_name">Full Name <span class="red">*</span></label>
                      <input type="text" class="form-control" id="full_name" name="full_name" placeholder="" value="<?php echo $student_biodata[0]->full_name; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label for="guardian_name">Father/Guardian Name <span class="red">*</span></label>
                      <input type="text" class="form-control" id="guardian_name" name="guardian_name" placeholder="" value="<?php echo $student_biodata[0]->guardian_name; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label for="student_cnic">Student CNIC # <span class="red">*</span> &nbsp; <span class="small-font green">(Format: xxxxxxxxxxxxx)</span></label>
                      <input type="text" maxlength="13" class="form-control" id="student_cnic" name="student_cnic" placeholder="" value="<?php echo $student_biodata[0]->student_cnic; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label for="guardian_cnic">Father/Guardian CNIC # <span class="red">*</span> &nbsp; <span class="small-font green">(Format: xxxxxxxxxxxxx)</span></label>
                      <input type="text" maxlength="13" class="form-control" id="guardian_cnic" name="guardian_cnic" placeholder="" value="<?php echo $student_biodata[0]->guardian_cnic; ?>">
                  </div>
                  
                  <div class="form-group">
                    <label>Date of Birth <span class="red">*</span></label>
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="date" class="form-control"  data-mask="" id="dob" name="dob"  value="<?php echo date('Y-m-d', strtotime($student_biodata[0]->dob)); ?>">
                    </div><!-- /.input group -->
                  </div>
                  
                  <div class="form-group">
                      <label for="caste">Caste</label>
                      <input type="text" class="form-control" id="caste" name="caste" placeholder="" value="<?php echo $student_biodata[0]->caste; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label for="father_occupation">Father's Occupation</label>
                      <input type="text" class="form-control" id="father_occupation" name="father_occupation" placeholder="" value="<?php echo $student_biodata[0]->father_occupation; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label>Gender <span class="red">*</span></label>
                      <select class="form-control" id="gender" name="gender" >  
                      	<?php
							$male_selected = "";
							$female_selected = "";
							if($student_biodata[0]->gender == "Male")
								$male_selected = "selected";
							if($student_biodata[0]->gender == "Female")
								$female_selected = "selected";
						?>                      
                        <option <?php echo $male_selected; ?> value="Male">Male</option>
                        <option <?php echo $female_selected; ?> value="Female">Female</option>
                      </select>
                    </div>
                  
                  <div class="form-group">
                      <label for="relegion">Relegion</label>
                      <input type="text" class="form-control" id="relegion" name="relegion" placeholder="" value="<?php echo $student_biodata[0]->relegion; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label>Mailing Address</label>
                      <textarea class="form-control" rows="3" placeholder="Enter ..." id="mailing_address" name="mailing_address"><?php echo $student_biodata[0]->mailing_address; ?></textarea>
                    </div>
                  
                  <div class="form-group">
                      <label for="telephone_number">Telephone #</label>
                      <input type="text" class="form-control" id="telephone_number" name="telephone_number" placeholder="" value="<?php echo $student_biodata[0]->telephone_number; ?>">
                  </div>
                  
                  <div class="form-group">
                      <label for="mobile_number">Mobile #</label>
                      <input type="text" class="form-control" id="mobile_number" name="mobile_number" placeholder="" value="<?php echo $student_biodata[0]->mobile_number; ?>">
                  </div>
                  
                </div><!-- /.box-body -->
              </div><!-- /.box -->
              
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title">Compulsry Subjects to be Studied</h3>
                </div>
                <div class="box-body">
                	<div class="form-group">
                      <textarea class="form-control" rows="3" placeholder="Enter ..." name="compulsory_subjects" id="compulsory_subjects" ><?php echo $student_biodata[0]->compulsory_subjects; ?></textarea>
                    </div>
                  
                </div><!-- /.box-body -->
              </div><!-- /.box -->
              
              <!-- Input addon -->
              <div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">Optional Subjects to be Studied</h3>
                </div>
                <div class="box-body">
                  <div class="form-group">
                      <textarea class="form-control" rows="3" placeholder="Enter ..." name="optional_subjects" id="optional_subjects" ><?php echo $student_biodata[0]->optional_subjects; ?></textarea>
                    </div>

                  
                </div><!-- /.box-body -->
              </div><!-- /.box -->
              
              
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Relative Studying in COMAND College</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <div class="form-grouppp">
                      <label>Name</label>
                      <input type="text" class="form-control" id="relative_name1" name="relative_name1" placeholder="" value="<?php echo $student_biodata[0]->relative_name1; ?>">
                      <input type="text" class="form-control" id="relative_name2" name="relative_name2" placeholder="" value="<?php echo $student_biodata[0]->relative_name2; ?>">
                      <input type="text" class="form-control" id="relative_name3" name="relative_name3" placeholder="" value="<?php echo $student_biodata[0]->relative_name3; ?>">
                    </div>
                    <div class="form-grouppp">
                      <label>Relation</label>
                      <input type="text" class="form-control" id="relative_relation1" name="relative_relation1" placeholder="" value="<?php echo $student_biodata[0]->relative_relation1; ?>">
                      <input type="text" class="form-control" id="relative_relation2" name="relative_relation2" placeholder="" value="<?php echo $student_biodata[0]->relative_relation2; ?>">
                      <input type="text" class="form-control" id="relative_relation3" name="relative_relation3" placeholder="" value="<?php echo $student_biodata[0]->relative_relation3; ?>">
                    </div>
                    <div class="form-grouppp">
                      <label>Class</label>
                      <input type="text" class="form-control" id="relative_class1" name="relative_class1" placeholder="" value="<?php echo $student_biodata[0]->relative_class1; ?>">
                      <input type="text" class="form-control" id="relative_class2" name="relative_class2" placeholder="" value="<?php echo $student_biodata[0]->relative_class1; ?>">
                      <input type="text" class="form-control" id="relative_class3" name="relative_class3" placeholder="" value="<?php echo $student_biodata[0]->relative_class1; ?>">
                    </div><div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
              
              
              
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Committee's Recommendation</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                	<div class="form-group">
                      <textarea class="form-control" rows="3" placeholder="Enter ..." id="committee_recommendation" name="committee_recommendation" ><?php echo $student_biodata[0]->committee_recommendation; ?></textarea>
                    </div>
                </div><!-- /.box-body -->
                
              </div>
              
              
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Admitted/Not Admitted</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                	<div class="form-group">
                    <?php
						$admitted_selected = "";
						$not_admitted_selected = "";
						if($student_biodata[0]->admission_status == "Admitted")
							$admitted_selected = "selected";
						if($student_biodata[0]->admission_status == "Not Admitted")
							$not_admitted_selected = "selected";
					?> 
                      <label>Admitted/Not Admitted <span class="red">*</span></label>
                      <select class="form-control" name="admission_status" id="admission_status">
                        <option <?php echo $admitted_selected; ?> value="Admitted">Admitted</option>
                        <option <?php echo $not_admitted_selected; ?> value="Not Admitted">Not Admitted</option>
                      </select>
                    </div>
                </div><!-- /.box-body -->
                
                <div class="box box-info">
                    <div class="box-header with-border">
                      <h3 class="box-title">Fee Structure</h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="form-group">
                          <textarea class="form-control" rows="3" placeholder="Enter ..." id="fee_structure" name="fee_structure" ><?php echo $student_biodata[0]->fee_structure; ?></textarea>
                        </div>
                    </div><!-- /.box-body -->
                    
                  </div>
                
              </div>                                         

            </div><!--/.col (left) -->
            <!-- right column -->
            <div class="col-md-6">
              <!-- Horizontal Form -->
              <div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">Program Detail</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                  <div class="box-body">
                    <div class="form-group">
                      <label>University/Board <span class="red">*</span></label>
                      <select onChange="getDegreeByUniversity();" class="form-control" id="university" name="university">
                      	<option value="">Select University</option>
                        <?php
							$aiou_selected = "";
							$bise_selected = "";
							$bzu_selected = "";
							$gcu_selected = "";
							$pbte_selected = "";
							$uos_selected = "";
							if($student_biodata[0]->university == "AIOU"){
								$aiou_selected = "selected";
							}
							else if($student_biodata[0]->university == "BISE Sahiwal"){
								$bise_selected = "selected";
							}
							else if($student_biodata[0]->university == "BZU"){
								$bzu_selected = "selected";
							}
							else if($student_biodata[0]->university == "GCU"){
								$gcu_selected = "selected";
							}							
							else if($student_biodata[0]->university == "PBTE"){
								$pbte_selected = "selected";
							}
							else if($student_biodata[0]->university == "UOS"){
								$uos_selected = "selected";
							}
						?>
                        <option <?php echo $aiou_selected; ?> value="AIOU">AIOU</option>
                        <option <?php echo $bise_selected; ?> value="BISE Sahiwal">BISE Sahiwal</option>
                        <option <?php echo $bzu_selected; ?> value="BZU">BZU</option>
                        <option <?php echo $gcu_selected; ?> value="GCU">GCU</option>
                        <option <?php echo $pbte_selected; ?> value="PBTE">PBTE</option>
                        <option <?php echo $uos_selected; ?> value="UOS">UOS</option>
                      </select>
                    </div>
                    
                    <div class="form-group">
                      <label>Level <span class="red">*</span></label>
                      <select onChange='getProgramByUniversityAndDegree();' class="form-control" id="degree" name="degree">
                        <option>Select Level</option>
                        <?php
							foreach($degree_list as $single_degree){
								$selected = "";
								if($single_degree->degree == $student_biodata[0]->degree)
									$selected = "selected";
								echo "<option " . $selected . " value='" . $single_degree->degree . "' >" . $single_degree->degree . "</option>";
							}
						?>
                      </select>
                    </div>
                    
                    <div class="form-group">
                      <label>Program <span class="red">*</span></label>
                      <select class="form-control" id="program" name="program">
                        <option>Select Program</option>
                        <?php
							foreach($program_list as $single_program){
								$selected = "";
								if(trim($single_program->program) == $student_biodata[0]->program)
									$selected = "selected";
								echo "<option " . $selected . " value='" . $single_program->program . "' >" . $single_program->program . "</option>";
							}
						?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label>Program Type <span class="red">*</span></label>
                      <select class="form-control" id="program_type" name="program_type">
                      <?php
					  	$annual_selected = "";
						$semester_selected = "";
						if($student_biodata[0]->program_type == "Annual System")
							$annual_selected = "selected";
						if($student_biodata[0]->program_type == "Semester System")
							$semester_selected = "selected";
					  ?>
                        <option <?php echo $annual_selected; ?> value="Annual System">Annual System</option>
                        <option <?php echo $semester_selected; ?> value="Semester System">Semester System</option>
                      </select>
                    </div>
                  </div><!-- /.box-body -->                                   
              </div><!-- /.box -->
              
             
              
              <!-- general form elements disabled -->
              <div class="box box-warning">
                <div class="box-header with-border">
                  <h3 class="box-title">Educational Record</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                    <!-- text input -->
                    <div class="form-group">
                    	<h1>Matric</h1>
                      <label for="metric_roll_number">Roll No.</label>
                      <input type="text" class="form-control" id="metric_roll_number" name="metric_roll_number" placeholder="" value="<?php echo $student_biodata[0]->metric_roll_number; ?>">
                      <label for="metric_board">Univ/Board</label>
                      <input type="text" class="form-control" id="metric_board" name="metric_board" placeholder="" value="<?php echo $student_biodata[0]->metric_board; ?>">
                      <label for="metric_year">Year</label>
                      <input type="text" class="form-control" id="metric_year" name="metric_year" placeholder="" value="<?php echo $student_biodata[0]->metric_year; ?>">
                      <label for="metric_subjects">Subject</label>
                      <input type="text" class="form-control" id="metric_subjects" name="metric_subjects" placeholder="" value="<?php echo $student_biodata[0]->metric_subjects; ?>">
                      <label for="metric_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="metric_total_marks" name="metric_total_marks" placeholder="" value="<?php echo $student_biodata[0]->metric_total_marks; ?>">
                      <label for="metric_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="metric_obtained_marks" name="metric_obtained_marks" placeholder="" value="<?php echo $student_biodata[0]->metric_obtained_marks; ?>">
                      <label for="metric_division">Division</label>
                      <input type="text" class="form-control" id="metric_division" name="metric_division" placeholder="" value="<?php echo $student_biodata[0]->metric_division; ?>">
                    </div>
                    <div class="form-group">
                    	<h1>F.A/F.Sc/ICS</h1>
                      <label for="fsc_roll_number">Roll No.</label>
                      <input type="text" class="form-control" id="fsc_roll_number" name="fsc_roll_number" placeholder="" value="<?php echo $student_biodata[0]->fsc_roll_number; ?>">
                      <label for="fsc_board">Univ/Board</label>
                      <input type="text" class="form-control" id="fsc_board" name="fsc_board" placeholder="" value="<?php echo $student_biodata[0]->fsc_board; ?>">
                      <label for="fsc_year">Year</label>
                      <input type="text" class="form-control" id="fsc_year" name="fsc_year" placeholder="" value="<?php echo $student_biodata[0]->fsc_year; ?>">
                      <label for="fsc_subjects">Subject</label>
                      <input type="text" class="form-control" id="fsc_subjects" name="fsc_subjects" placeholder="" value="<?php echo $student_biodata[0]->fsc_subjects; ?>">
                      <label for="fsc_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="fsc_total_marks" name="fsc_total_marks" placeholder="" value="<?php echo $student_biodata[0]->fsc_total_marks; ?>">
                      <label for="fsc_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="fsc_obtained_marks" name="fsc_obtained_marks" placeholder="" value="<?php echo $student_biodata[0]->fsc_obtained_marks; ?>">
                      <label for="fsc_division">Division</label>
                      <input type="text" class="form-control" id="fsc_division" name="fsc_division" placeholder="" value="<?php echo $student_biodata[0]->fsc_division; ?>">
                    </div>
                    <div class="form-group">
                    	<h1>B.A/B.Sc/BS</h1>
                      <label for="bachelors_roll_number">Roll No.</label>
                      <input type="text" class="form-control" id="bachelors_roll_number" name="bachelors_roll_number" placeholder="" value="<?php echo $student_biodata[0]->bachelors_roll_number; ?>">
                      <label for="bachelors_board">Univ/Board</label>
                      <input type="text" class="form-control" id="bachelors_board" name="bachelors_board" placeholder="" value="<?php echo $student_biodata[0]->bachelors_board; ?>">
                      <label for="bachelors_year">Year</label>
                      <input type="text" class="form-control" id="bachelors_year" name="bachelors_year" placeholder="" value="<?php echo $student_biodata[0]->bachelors_year; ?>">
                      <label for="bachelors_subjects">Subject</label>
                      <input type="text" class="form-control" id="bachelors_subjects" name="bachelors_subjects" placeholder="" value="<?php echo $student_biodata[0]->bachelors_subjects; ?>">
                      <label for="bachelors_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="bachelors_total_marks" name="bachelors_total_marks" placeholder="" value="<?php echo $student_biodata[0]->bachelors_total_marks; ?>">
                      <label for="bachelors_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="bachelors_obtained_marks" name="bachelors_obtained_marks" placeholder="" value="<?php echo $student_biodata[0]->bachelors_obtained_marks; ?>">
                      <label for="bachelors_division">Division</label>
                      <input type="text" class="form-control" id="bachelors_division" name="bachelors_division" placeholder="" value="<?php echo $student_biodata[0]->bachelors_division; ?>">
                    </div>
                    <div class="form-group">
                    	<h1>MA/M.Sc</h1>
                      <label for="master_roll_number">Roll No.</label>
                      <input type="text" class="form-control" id="master_roll_number" name="master_roll_number" placeholder="" value="<?php echo $student_biodata[0]->master_roll_number; ?>">
                      <label for="master_board">Univ/Board</label>
                      <input type="text" class="form-control" id="master_board" name="master_board" placeholder="" value="<?php echo $student_biodata[0]->master_board; ?>">
                      <label for="master_year">Year</label>
                      <input type="text" class="form-control" id="master_year" name="master_year" placeholder="" value="<?php echo $student_biodata[0]->master_year; ?>">
                      <label for="master_subjects">Subject</label>
                      <input type="text" class="form-control" id="master_subjects" name="master_subjects" placeholder="" value="<?php echo $student_biodata[0]->master_subjects; ?>">
                      <label for="master_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="master_total_marks" name="master_total_marks" placeholder="" value="<?php echo $student_biodata[0]->master_total_marks; ?>">
                      <label for="master_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="master_obtained_marks" name="master_obtained_marks" placeholder="" value="<?php echo $student_biodata[0]->master_obtained_marks; ?>">
                      <label for="master_division">Division</label>
                      <input type="text" class="form-control" id="master_division" name="master_division" placeholder="" value="<?php echo $student_biodata[0]->master_division; ?>">
                    </div>
                    <div class="form-group">
                    	<h1>Other</h1>
                      <label for="other_roll_number">Roll No.</label>
                      <input type="text" class="form-control" id="other_roll_number" name="other_roll_number" placeholder="" value="<?php echo $student_biodata[0]->other_roll_number; ?>">
                      <label for="other_board">Univ/Board</label>
                      <input type="text" class="form-control" id="other_board" name="other_board" placeholder="" value="<?php echo $student_biodata[0]->other_board; ?>">
                      <label for="other_year">Year</label>
                      <input type="text" class="form-control" id="other_year" name="other_year" placeholder="" value="<?php echo $student_biodata[0]->other_year; ?>">
                      <label for="other_subjects">Subject</label>
                      <input type="text" class="form-control" id="other_subjects" name="other_subjects" placeholder="" value="<?php echo $student_biodata[0]->other_subjects; ?>">
                      <label for="other_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="other_total_marks" name="other_total_marks" placeholder="" value="<?php echo $student_biodata[0]->other_total_marks; ?>">
                      <label for="other_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="other_obtained_marks" name="other_obtained_marks" placeholder="" value="<?php echo $student_biodata[0]->other_obtained_marks; ?>">
                      <label for="other_division">Division</label>
                      <input type="text" class="form-control" id="other_division" name="other_division" placeholder="" value="<?php echo $student_biodata[0]->other_division; ?>">
                      
                      <input type="hidden" name="form_submitted" id="form_submitted" value="1" >
                      <input type="hidden" name="roll_number_to_be_edited" id="roll_number_to_be_edited" value="<?php echo $student_biodata[0]->college_roll_number; ?>" >
                    </div>
                  
                </div><!-- /.box-body -->
              </div><!-- /.box -->  
              <button type="button" onClick="validateForm();" class="btn btn-primary pull-right">Update Record</button>                          
            </div><!--/.col (right) -->
          </div>   <!-- /.row -->
          </form>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      
      <?php $this->load->view('components/footer'); ?>
      
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    
    <?php $this->load->view('components/footer_includes'); ?>
    
    <script type="text/javascript">
		function validateForm(){
			var admission_date = document.getElementById('admission_date');
			var college_roll_number = document.getElementById('college_roll_number');
			var form_serial_number = document.getElementById('serial_number');
			var session = document.getElementById('session');
			var campus = document.getElementById('campus');
			var full_name = document.getElementById('full_name');
			var guardian_name = document.getElementById('guardian_name');
			var student_cnic_number = document.getElementById('student_cnic');
			var guardian_cnic_number = document.getElementById('guardian_cnic');
			var date_of_birth = document.getElementById('dob');
			var admission_status = document.getElementById('admission_status');
			var university = document.getElementById('university');
			var degree = document.getElementById('degree');
			var program = document.getElementById('program');					
			var metric_total_marks = document.getElementById('metric_total_marks');
			var metric_obtained_marks = document.getElementById('metric_obtained_marks');
			var fsc_total_marks = document.getElementById('fsc_total_marks');
			var fsc_obtained_marks = document.getElementById('fsc_obtained_marks');
			var bachelors_total_marks = document.getElementById('bachelors_total_marks');
			var bachelors_obtained_marks =document.getElementById('bachelors_obtained_marks');
			var master_total_marks = document.getElementById('master_total_marks');
			var master_obtained_marks = document.getElementById('master_obtained_marks');
			var other_total_marks = document.getElementById('other_total_marks');
			var other_obtained_marks = document.getElementById('other_obtained_marks');
			
			if(admission_date.value == ""){
				alert("Enter some valid admission date!");
				admission_date.focus();
				return false;
			}
			if(college_roll_number.value == ""){
				alert("Enter some valid Roll #!");
				college_roll_number.focus();
				return false;
			}
			if(form_serial_number.value == ""){
				alert("Enter some valid Form Number!");
				form_serial_number.focus();
				return false;
			}
			if(full_name.value == ""){
				alert("Enter some valid Student Name!");
				full_name.focus();
				return false;
			}
			if(guardian_name.value == ""){
				alert("Enter some valid Guardian/Parent Name!");
				guardian_name.focus();
				return false;
			}
			if(student_cnic_number.value == "" || student_cnic_number.value.length != 13 || isNaN(student_cnic_number.value)){
				alert("Enter some valid Student CNIC Number!");
				student_cnic_number.focus();
				return false;
			}
			if(guardian_cnic_number.value == "" || guardian_cnic_number.value.length != 13 || isNaN(guardian_cnic_number.value)){
				alert("Enter some valid Guardian/Parent CNIC number!");
				guardian_cnic_number.focus();
				return false;
			}
			if(date_of_birth.value == ""){
				alert("Enter some valid Date of birth!");
				date_of_birth.focus();
				return false;
			}
			
			if(metric_total_marks.value != "" && isNaN(metric_total_marks.value)){
				alert("Enter some valid marks!");
				metric_total_marks.focus();
				return false;
			}
			if(metric_obtained_marks.value != "" && isNaN(metric_obtained_marks.value)){
				alert("Enter some valid marks!");
				metric_obtained_marks.focus();
				return false;
			}
			if(fsc_total_marks.value != "" && isNaN(fsc_total_marks.value)){
				alert("Enter some valid marks!");
				fsc_total_marks.focus();
				return false;
			}
			if(fsc_obtained_marks.value != "" && isNaN(fsc_obtained_marks.value)){
				alert("Enter some valid marks!");
				fsc_obtained_marks.focus();
				return false;
			}
			if(bachelors_total_marks.value != "" && isNaN(bachelors_total_marks.value)){
				alert("Enter some valid marks!");
				bachelors_total_marks.focus();
				return false;
			}
			if(bachelors_obtained_marks.value != "" && isNaN(bachelors_obtained_marks.value)){
				alert("Enter some valid marks!");
				bachelors_obtained_marks.focus();
				return false;
			}
			if(master_total_marks.value != "" && isNaN(master_total_marks.value)){
				alert("Enter some valid marks!");
				master_total_marks.focus();
				return false;
			}
			if(master_obtained_marks.value != "" && isNaN(master_obtained_marks.value)){
				alert("Enter some valid marks!");
				master_obtained_marks.focus();
				return false;
			}
			if(other_total_marks.value != "" && isNaN(other_total_marks.value)){
				alert("Enter some valid marks!");
				other_total_marks.focus();
				return false;
			}
			if(other_obtained_marks.value != "" && isNaN(other_obtained_marks.value)){
				alert("Enter some valid marks!");
				other_obtained_marks.focus();
				return false;
			}
			if(university.selectedIndex == 0){
				alert("Select a university to enroll in !");
				university.focus();
				return false;
			}
			if(degree.selectedIndex == 0){
				alert("Select a degree to enroll in !");
				degree.focus();
				return false;
			}
			if(program.selectedIndex == 0){
				alert("Select a program to enroll in !");
				program.focus();
				return false;
			}
			document.forms["update_student_biodata_form"].submit();
		}
		function getDegreeByUniversity(){
			var university = document.getElementById('university');
			if(university.selectedIndex == 0)
				return false;
			var form_data = {
				university : university.options[university.selectedIndex].value
			}
			$('#pre-loader').show();
			$.ajax({
				url: "<?php echo basic_url('program/getDegreeListByUniversity'); ?>",
				type:'POST',
				data:form_data,
				success: function(msg){
					document.getElementById('degree').innerHTML = msg;
				},
				complete: function(){
					$('#pre-loader').hide();
				}
			});
		}
		function getProgramByUniversityAndDegree(){
			var university = document.getElementById('university');
			var degree = document.getElementById('degree');
			if(university.selectedIndex == 0 || degree.selectedIndex == 0)
				return false;
			var form_data = {
				university : university.options[university.selectedIndex].value,
				degree : degree.options[degree.selectedIndex].value
			}
			$('#pre-loader').show();
			$.ajax({
				url: "<?php echo basic_url('program/getProgramByUniversityAndDegree'); ?>",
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
	</script>

  
  </body>
</html>
