<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>COMAND | Students Data</title>
    <?php $this->load->view('components/header_includes'); ?>
    <style>
		.err-msg{
			  background: #C00;
			  line-height: 55px;
			  color: #FFF;
		}
	</style>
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
            <div class="col-md-12 student_biodata">
                <div class="err_msg">
                    <?php 
                        echo "<p>". $this->session->flashdata('error_msg') . "</p>";
                    ?>
               </div>
           </div>
            <div class="col-md-6">
              <!-- general form elements -->
              
              <?php
			  
			  		if( ($this->session->userdata('user_role') == USER_IS_ADMIN) || ($this->session->userdata('user_role') == USER_IS_MAIN_SUB_ADMIN) ){
						$this->load->view('components/student_biodata/edit_data');
					}
			  
			  ?>                            
              <!-- form start -->
         	 <form role="form" enctype="multipart/form-data" name="student_biodata_form" id="student_biodata_form" action="<?php echo basic_url('student_biodata/add'); ?>" method="post">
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
                      <input type="date" class="form-control"  data-mask="" name="admission_date" id="admission_date">
                    </div><!-- /.input group -->
                  </div>
                  
                  
                  <div class="form-group">
                      <label for="college_roll_number">College Roll # <span class="red">*</span></label>
                      <input type="text" class="form-control" id="college_roll_number" name="college_roll_number" placeholder="">
                    </div>
                    
                  <div class="form-group">
                      <label for="serial_number">Form Serial # <span class="red">*</span></label>
                      <input type="text" class="form-control" id="serial_number" name="serial_number" placeholder="">
                    </div>
                    
                    <div class="form-group">
                      <label>Session <span class="red">*</span></label>
                      <select class="form-control" id="session" name="session">
                        <option value="2014-2016">Session 2014-2016</option>
                        <option value="2015-2017">Session 2015-2017</option>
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
                      <input type="text" class="form-control" id="full_name" name="full_name" placeholder="">
                  </div>
                  
                  <div class="form-group">
                      <label for="guardian_name">Father/Guardian Name <span class="red">*</span></label>
                      <input type="text" class="form-control" id="guardian_name" name="guardian_name" placeholder="">
                  </div>
                  
                  <div class="form-group">
                      <label for="student_cnic">Student CNIC # <span class="red">*</span> &nbsp; <span class="small-font green">(Format: xxxxxxxxxxxxx)</span></label>
                      <input type="text" maxlength="13" class="form-control" id="student_cnic" name="student_cnic" placeholder="">
                  </div>
                  
                  <div class="form-group">
                      <label for="guardian_cnic">Father/Guardian CNIC # <span class="red">*</span> &nbsp; <span class="small-font green">(Format: xxxxxxxxxxxxx)</span></label>
                      <input type="text" maxlength="13" class="form-control" id="guardian_cnic" name="guardian_cnic" placeholder="">
                  </div>
                  
                  <div class="form-group">
                    <label>Date of Birth <span class="red">*</span></label>
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="date" class="form-control"  data-mask="" id="dob" name="dob" >
                    </div><!-- /.input group -->
                  </div>
                  
                  <div class="form-group">
                      <label for="caste">Caste</label>
                      <input type="text" class="form-control" id="caste" name="caste" placeholder="">
                  </div>
                  
                  <div class="form-group">
                      <label for="father_occupation">Father's Occupation</label>
                      <input type="text" class="form-control" id="father_occupation" name="father_occupation" placeholder="">
                  </div>
                  
                  <div class="form-group">
                      <label>Gender <span class="red">*</span></label>
                      <select class="form-control" id="gender" name="gender" >                        
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                      </select>
                    </div>
                  
                  <div class="form-group">
                      <label for="relegion">Relegion</label>
                      <input type="text" class="form-control" id="relegion" name="relegion" placeholder="">
                  </div>
                  
                  <div class="form-group">
                      <label>Mailing Address</label>
                      <textarea class="form-control" rows="3" placeholder="Enter ..." id="mailing_address" name="mailing_address"></textarea>
                    </div>
                  
                  <div class="form-group">
                      <label for="telephone_number">Telephone #</label>
                      <input type="text" class="form-control" id="telephone_number" name="telephone_number" placeholder="">
                  </div>
                  
                  <div class="form-group">
                      <label for="mobile_number">Mobile #</label>
                      <input type="text" class="form-control" id="mobile_number" name="mobile_number" placeholder="">
                  </div>
                  
                </div><!-- /.box-body -->
              </div><!-- /.box -->
              
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title">Compulsry Subjects to be Studied</h3>
                </div>
                <div class="box-body">
                	<div class="form-group">
                      <textarea class="form-control" rows="3" placeholder="Enter ..." name="compulsory_subjects" id="compulsory_subjects" ></textarea>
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
                      <textarea class="form-control" rows="3" placeholder="Enter ..." name="optional_subjects" id="optional_subjects" ></textarea>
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
                      <input type="text" class="form-control" id="relative_name1" name="relative_name1" placeholder="">
                      <input type="text" class="form-control" id="relative_name2" name="relative_name2" placeholder="">
                      <input type="text" class="form-control" id="relative_name3" name="relative_name3" placeholder="">
                    </div>
                    <div class="form-grouppp">
                      <label>Relation</label>
                      <input type="text" class="form-control" id="relative_relation1" name="relative_relation1" placeholder="">
                      <input type="text" class="form-control" id="relative_relation2" name="relative_relation2" placeholder="">
                      <input type="text" class="form-control" id="relative_relation3" name="relative_relation3" placeholder="">
                    </div>
                    <div class="form-grouppp">
                      <label>Class</label>
                      <input type="text" class="form-control" id="relative_class1" name="relative_class1" placeholder="">
                      <input type="text" class="form-control" id="relative_class2" name="relative_class2" placeholder="">
                      <input type="text" class="form-control" id="relative_class3" name="relative_class3" placeholder="">
                    </div><div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
              
              
              
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Committee's Recommendation</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                	<div class="form-group">
                      <textarea class="form-control" rows="3" placeholder="Enter ..." id="committee_recommendation" name="committee_recommendation" ></textarea>
                    </div>
                </div><!-- /.box-body -->
                
              </div>
              
              
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Admitted/Not Admitted</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                	<div class="form-group">
                      <label>Admitted/Not Admitted <span class="red">*</span></label>
                      <select class="form-control" name="admission_status" id="admission_status">
                        <option value="Admitted">Admitted</option>
                        <option value="Not Admitted">Not Admitted</option>
                      </select>
                    </div>
                </div><!-- /.box-body -->
                
              </div>
              
              <div class="box box-info">
                <div class="box-header with-border">
                  <h3 class="box-title">Fee Structure</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                	<div class="form-group">
                      <textarea class="form-control" rows="3" placeholder="Enter ..." id="fee_structure" name="fee_structure" ></textarea>
                    </div>
                </div><!-- /.box-body -->
                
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
                      <label>University/Board<span class="red">*</span></label>
                      <select onChange="getDegreeByUniversity();" class="form-control" id="university" name="university">
                      	<option value="">Select University</option>
                        <option value="AIOU">AIOU</option>
                        <option value="BISE Sahiwal">BISE Sahiwal</option>
                        <option value="BZU">BZU</option>
                        <option value="GCU">GCU</option>
                        <option value="PBTE">PBTE</option>
                        <option value="UOS">UOS</option>
                      </select>
                    </div>
                    
                    <div class="form-group">
                      <label>Level <span class="red">*</span></label>
                      <select onChange='getProgramByUniversityAndDegree();' class="form-control" id="degree" name="degree">
                        <option>Select Level</option>
                      </select>
                    </div>
                    
                    <div class="form-group">
                      <label>Program <span class="red">*</span></label>
                      <select class="form-control" id="program" name="program">
                        <option>Select Program</option>
                      </select>
                    </div>
                    
                    <div class="form-group">
                      <label>Program Type <span class="red">*</span></label>
                      <select class="form-control" id="program_type" name="program_type">
                        <option value="Annual System">Annual System</option>
                        <option value="Semester System">Semester System</option>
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
                      <input type="text" class="form-control" id="metric_roll_number" name="metric_roll_number" placeholder="">
                      <label for="metric_board">Univ/Board</label>
                      <input type="text" class="form-control" id="metric_board" name="metric_board" placeholder="">
                      <label for="metric_year">Year</label>
                      <input type="text" class="form-control" id="metric_year" name="metric_year" placeholder="">
                      <label for="metric_subjects">Subject</label>
                      <input type="text" class="form-control" id="metric_subjects" name="metric_subjects" placeholder="">
                      <label for="metric_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="metric_total_marks" name="metric_total_marks" placeholder="">
                      <label for="metric_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="metric_obtained_marks" name="metric_obtained_marks" placeholder="">
                      <label for="metric_division">Division</label>
                      <input type="text" class="form-control" id="metric_division" name="metric_division" placeholder="">
                    </div>
                    <div class="form-group">
                    	<h1>F.A/F.Sc/ICS</h1>
                      <label for="fsc_roll_number">Roll No.</label>
                      <input type="text" class="form-control" id="fsc_roll_number" name="fsc_roll_number" placeholder="">
                      <label for="fsc_board">Univ/Board</label>
                      <input type="text" class="form-control" id="fsc_board" name="fsc_board" placeholder="">
                      <label for="fsc_year">Year</label>
                      <input type="text" class="form-control" id="fsc_year" name="fsc_year" placeholder="">
                      <label for="fsc_subjects">Subject</label>
                      <input type="text" class="form-control" id="fsc_subjects" name="fsc_subjects" placeholder="">
                      <label for="fsc_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="fsc_total_marks" name="fsc_total_marks" placeholder="">
                      <label for="fsc_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="fsc_obtained_marks" name="fsc_obtained_marks" placeholder="">
                      <label for="fsc_division">Division</label>
                      <input type="text" class="form-control" id="fsc_division" name="fsc_division" placeholder="">
                    </div>
                    <div class="form-group">
                    	<h1>B.A/B.Sc/BS</h1>
                      <label for="bachelors_roll_number">Roll No.</label>
                      <input type="text" class="form-control" id="bachelors_roll_number" name="bachelors_roll_number" placeholder="">
                      <label for="bachelors_board">Univ/Board</label>
                      <input type="text" class="form-control" id="bachelors_board" name="bachelors_board" placeholder="">
                      <label for="bachelors_year">Year</label>
                      <input type="text" class="form-control" id="bachelors_year" name="bachelors_year" placeholder="">
                      <label for="bachelors_subjects">Subject</label>
                      <input type="text" class="form-control" id="bachelors_subjects" name="bachelors_subjects" placeholder="">
                      <label for="bachelors_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="bachelors_total_marks" name="bachelors_total_marks" placeholder="">
                      <label for="bachelors_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="bachelors_obtained_marks" name="bachelors_obtained_marks" placeholder="">
                      <label for="bachelors_division">Division</label>
                      <input type="text" class="form-control" id="bachelors_division" name="bachelors_division" placeholder="">
                    </div>
                    <div class="form-group">
                    	<h1>MA/M.Sc</h1>
                      <label for="master_roll_number">Roll No.</label>
                      <input type="text" class="form-control" id="master_roll_number" name="master_roll_number" placeholder="">
                      <label for="master_board">Univ/Board</label>
                      <input type="text" class="form-control" id="master_board" name="master_board" placeholder="">
                      <label for="master_year">Year</label>
                      <input type="text" class="form-control" id="master_year" name="master_year" placeholder="">
                      <label for="master_subjects">Subject</label>
                      <input type="text" class="form-control" id="master_subjects" name="master_subjects" placeholder="">
                      <label for="master_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="master_total_marks" name="master_total_marks" placeholder="">
                      <label for="master_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="master_obtained_marks" name="master_obtained_marks" placeholder="">
                      <label for="master_division">Division</label>
                      <input type="text" class="form-control" id="master_division" name="master_division" placeholder="">
                    </div>
                    <div class="form-group">
                    	<h1>Other</h1>
                      <label for="other_roll_number">Roll No.</label>
                      <input type="text" class="form-control" id="other_roll_number" name="other_roll_number" placeholder="">
                      <label for="other_board">Univ/Board</label>
                      <input type="text" class="form-control" id="other_board" name="other_board" placeholder="">
                      <label for="other_year">Year</label>
                      <input type="text" class="form-control" id="other_year" name="other_year" placeholder="">
                      <label for="other_subjects">Subject</label>
                      <input type="text" class="form-control" id="other_subjects" name="other_subjects" placeholder="">
                      <label for="other_total_marks">Total Marks</label>
                      <input type="text" class="form-control" id="other_total_marks" name="other_total_marks" placeholder="">
                      <label for="other_obtained_marks">Marks Obtained</label>
                      <input type="text" class="form-control" id="other_obtained_marks" name="other_obtained_marks" placeholder="">
                      <label for="other_division">Division</label>
                      <input type="text" class="form-control" id="other_division" name="other_division" placeholder="">
                      
                      <input type="hidden" name="form_submitted" id="form_submitted" value="1" >
                    </div>
                  
                </div><!-- /.box-body -->
              </div><!-- /.box -->  
              <button type="button" onClick="validateForm();" class="btn btn-primary pull-right">Add Record</button>                          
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
			document.forms["student_biodata_form"].submit();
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
