<!DOCTYPE html>
<html>
  <head>
   <title>Student | COMAND</title>
    <?php $this->load->view('components/header_includes');?>
    <style>
	.content{
		width:100%;
	}
	.box-footer {
		padding:0;
	}
	.sidebar-menu .treeview-menu {
  		display: none;
  		list-style: none;
  		padding: 0;
  		margin: 0;
  		padding-left: 45px;
	}
	.main-header .logo {
		padding:0;
	}
	.heading {
	}
	.heading h3{
	}
	.nopadding{
		padding-left:0;
	}
	td img{
		width:90px;
	}
	.a{
		font-size:20px;
		color:blue;
		padding:10px;
	}
	.b{
		font-size:20px;
		color:#060;
		padding:10px;
	}
	.c{
		font-size:20px;
		color:#C00;
		padding:10px;
	}
	.e{
		font-size:20px;
		padding:10px;
	}
	.pagination-centered {
    text-align: center;
}
.pagination {
    margin: 20px 0;
	float:right;
}
.pagination ul {
    display: inline-block;
    margin-bottom: 0;
    margin-left: 0;
    -webkit-border-radius: 4px;
    -moz-border-radius: 4px;
    border-radius: 4px;
    -webkit-box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    -moz-box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}
.pagination ul>li {
    display: inline;
}
.pagination ul > li:first-child > a, .pagination ul > li:first-child > span {
    -webkit-border-bottom-left-radius: 0px;
    border-bottom-left-radius: 0px;
    -webkit-border-top-left-radius: 0px;
    border-top-left-radius: 0px;
    -moz-border-radius-bottomleft: 0px;
    -moz-border-radius-topleft: 0px;
}
.pagination ul>li>a, .pagination ul>li>span {
    float: left;
    padding: 4px 12px;
    line-height: 20px;
    text-decoration: none;
    background-color: #fff;
    border: 1px solid #ddd;
}
.pagination ul>.active>a, .pagination ul>.active>span {
    color: #999;
    cursor: default;
}
.pagination ul>li>a:hover, .pagination ul>li>a:focus, .pagination ul>.active>a, .pagination ul>.active>span {
    background-color: #f5f5f5;
}
.pagination ul>li>a, .pagination ul>li>span {
    float: left;
    padding: 4px 12px;
    line-height: 20px;
    text-decoration: none;
    background-color: #fff;
    border: 1px solid #ddd;
  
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
         <div class="row">
        	<div class="col-md-12">
            	<div class="heading">
            		<h3>Students</h3>
                </div>
            </div>
        </div>
        </section>

        <!-- Main content -->
        <section class="content">
        <!--row-->
            <?php
			$error_msg = $this->session->flashdata('error_msg'); 
			$success_msg = $this->session->flashdata('success_msg');
			$info_msg =  $this->session->flashdata('info_msg');
        	if(!empty($success_msg)){
			?>
            <div class="row">
            	<div class="col-md-12">
                    <div class="alert alert-success alert-dismissable">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4>	<i class="icon fa fa-check"></i> Success!</h4>
                        <?php echo $success_msg; ?>
                    </div>
                </div>
            </div>
            <?php
			}
			if(!empty($error_msg)){
			?>
             <div class="row">
            	<div class="col-md-12">
                    <div class="alert alert-danger alert-dismissable">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4>	<i class="icon fa fa-info"></i> Problem!</h4>
                        <?php echo $error_msg; ?>
                    </div>
                </div>
            </div>
            <?php
			}
			?>
             <?php
			if(!empty($info_msg)){
			?>
			<div class="row">
				<div class="col-md-12">
					<div class="alert alert-warning alert-dismissable">
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
						<h4>	<i class="icon fa fa-info"></i> Info!</h4>
						<?php echo $info_msg; ?>
					</div>
				</div>
			</div>
			<?php
			}
			?>
            <!--s-->
             <div class="row">
                	<div class="col-md-12">              
              
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Search</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
               <form name="search_student" id="search_student" action="<?php echo basic_url('student/searchStudent') ;?> " method="post"/>
                  <div class="box-body">
                    
                  <div class="col-md-2 nopadding">
                  	<div class="form-group">
                      <div class="radio">
                        <label>
                          <input type="radio" name="search_value" id="optionsRadios1" value="id" checked  >
                          By Student ID
                        </label>
                      </div>
                      
                      
                    </div>
                  </div>
                  
                  <div class="col-md-2 nopadding">
                  	<div class="radio">
                        <label>
                          <input type="radio" name="search_value" id="optionsRadios2" value="student_full_name">
                          By Student Name
                        </label>
                      </div>
                  </div>
                   
                  <div class="col-md-2 nopadding">
                  	<div class="radio">
                        <label>
                          <input type="radio" name="search_value" id="inter_roll_no" value="inter_roll_no">
                          By Student Roll #
                        </label>
                      </div>
                  </div> 
                    
                  <div class="col-md-3 nopadding">
                  	<div class="radio">
                        <label>
                          <input type="radio" name="search_value" id="optionsRadios2" value="student_father_name">
                          By Student Guardian Name
                        </label>
                      </div>
                  </div>
                  
                  <div class="col-md-2 nopadding">
                  	<div class="form-group" style="margin-top:5px;">
                      <!--<label for="exampleInputEmail1">Email address</label>-->
                      <input type="text" class="form-control"  placeholder="Search term here.." name="keyword" id="keyword">
                    </div>
                  </div>
                  
                 
                   
                  <div class="box-footer">
<button type="button" onClick="checkValue();" class="btn btn-primary" style="float:right; background:#3c763d; margin-top:5px; margin-right:15px;">Search</button>
                  </div>
                  
                 
                    
                  
                  
                  </div><!-- /.box-body -->

                  </form>
                
              </div>
              
              </div><!--col-md-12-->
              </div>
             <!--end s-->
			<div class="row">
                	<div class="col-md-12">              
              
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Filter</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form  name="student_filter" id="student_filter" action="<?php echo basic_url('student/filter' )?>"  method="post">
                  <div class="box-body">
                    
                  <div class="col-md-2 nopadding">
                  	<label for="Income Head">Select University</label>
                    <select onChange="getLevelByUniversity();" class="form-control" id="university" name="university">
                           <option value="std_university">Select University</option>
						 <?php 
                        foreach($university_name as $each)
						{ 
						?>
						<option value="<?php echo $each['id']; ?>">
								 <?php echo $each['uni_name']; ?></option>
								 <?php
						 }
								 ?>
                    </select>
                  </div>
                  <div class="col-md-2 nopadding">
                  	<label for="Payment Period">Select Level</label>
                  		<select onChange="getProgramByUniversityAndLevel();" class="form-control" id="levels" name="levels">
                            <option value="0">Select Level</option>
                        </select>
                  </div>
                   <div class="col-md-2 nopadding">
                  	<label for="Fee Due After">Select Program</label>
                    <select onChange="getSessionsByProgram();" class="form-control" id="program" name="program">
                            <option>Select Program</option>                           
                        </select>
                  </div> 
                    <div class="col-md-2 nopadding">
                  	<label for="Fee Due After">Select Session</label>
                    <select class="form-control" id="session" name="session">
                        <option>Select Session</option>
                    </select>
                  </div>
                  <div class="col-md-2 nopadding">
                  	<label for="Fee Due After">Select Semester/Year</label>
                    <select class="form-control" id="semester" name="semester">
                            <option>Select Year/Semester</option>
                        </select>
                  </div>
                  <div class="box-footer">
<button type="button" onClick="submitFilter();" class="btn btn-primary" style="float:right; background:#3c763d; margin-top:23px; margin-right:15px;">Filter Student</button>
                  </div>
                  </div><!-- /.box-body -->
                  </form>
              </div>
              </div><!--col-md-12-->
              </div><!--row-->
              <!--start-->
              <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Students Record</h3>
                </div><!-- /.box-header -->
                <div class="box-footer">
                <?php
                if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){ ?>
<button type="submit" class="btn btn-primary" style="float:right; background:#3c763d; margin-top:23px; margin-right:15px;" onClick="count_selected(this)" id="selected_">Delete</button>
              <?php } ?>
			    </div>
                <div class="box-body">
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                      	<th><input type="checkbox" value="option1" id="checkboxes_all"
                                            onClick="CheckAll(this)"></th>
                         <th style="display:none;">Id</th>
                        <th>Picture</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Date Of Admission</th>
                        <th>Course/Class</th>
                        <th>Operations</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php 
				 $counter = 1;
				 foreach($result_data as $single_data){
					 $odd_class = "";
					 if($counter % 2== 1){
					 	$odd_class = " class='odd'";
					 }
					 echo "<tr" . $odd_class . ">";
					 ?>
                      	<td>
                        	<input type="checkbox" id="checkboxes_<?php echo $counter;?>">
                        </td>
                       
                         <?php $id = $single_data['id']; ?>
                     <td style="display:none;" id="id_<?php echo $counter?>"><?php  echo $single_data['id'];?></td>
                     <td>
                     	<?php
							if($single_data['student_image'] != ""){
						?>
                     		<img src="<?php echo STUDENT_IMAGE_UPLOAD_PATH.$single_data['student_image']; ?>"/>
                        <?php
							}
						?>
					 </td>
                        <td><?php echo $single_data['id'];?></td>
                        <td><?php echo $single_data['student_full_name'];?></td>
                        <td><?php echo date('d-M-Y', strtotime( $single_data['admission_date']));?></td>
                        <td><?php echo $single_data['program_name']; ?></td>
                        
                        <td>
                        	 <a href="<?php echo basic_url('student/viewStudent/'.$id)?>" title="View Student"><i class="fa fa-eye e"></i></a>	
                        	
                            
                        </td>
                     <?php
							echo "</tr>";							
					?>
                     <?php
						$counter++;	
						}
					?> 
                    </tbody>
                    </table>
                     <!--pagoination-->
                  <div class="pagination pagination-centered">
						  <?php echo $this->pagination->create_links(); ?>
						</div> 
                <!--end of pagination-->
                </div><!-- /.box-body -->
              </div><!-- /.box -->
              </div><!-- /.col -->
          	</div><!-- /.row -->
            <!--stop-->
            </section><!-- /.content -->
        </div><!-- /.content-wrapper -->
       <?php $this->load->view('components/footer'); ?>
      
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    <?php $this->load->view('components/footer_includes'); ?>
   
    <script>
		function getProgramByUniversityAndLevel(){
			var university = document.getElementById('university');
			var level = document.getElementById('levels');
			
			if(university.selectedIndex == 0){
				resetSelectBox('levels');
				resetSelectBox('program');
				resetSelectBox('session');
				resetSelectBox('semester');
				return false;
			}
			if(level.selectedIndex == 0){
				resetSelectBox('program');
				resetSelectBox('session');
				resetSelectBox('semester');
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
				resetSelectBox('levels');
				resetSelectBox('program');
				resetSelectBox('session');
				resetSelectBox('semester');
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
					resetSelectBox('program');
					resetSelectBox('session');
					resetSelectBox('semester');
				},
				complete: function(){
					$('#pre-loader').hide();
				}
			});
		}
		function resetSelectBox(id){
			if(id == 'levels'){
				document.getElementById('levels').innerHTML = "<option>Select Level</option>";
			}
			if(id == 'program'){
				document.getElementById('program').innerHTML = "<option>Select Program</option>";
			}
			if(id == 'session'){
				document.getElementById('session').innerHTML = "<option>Select Session</option>";
			}
			if(id == 'semester'){
				document.getElementById('semester').innerHTML = "<option>Select Year/Semester</option>";
			}
		}
		function CheckAll(element){
		var i;
		for(i=1; i<=<?php echo $counter?>;i++){
			if(element.checked == true){
				
				document.getElementById('checkboxes_' + i ).checked = true;
			}
			else{
				document.getElementById('checkboxes_' + i ).checked = false;
			}
		}
	}
function count_selected(element) {
		var mystring = "";
		var i;
		for(i=1; i<<?php echo $counter?>; i++){
			if(document.getElementById('checkboxes_' + i ).checked == true){
				mystring = mystring + (document.getElementById('id_'+i).innerHTML)  + "_" ;
			}	
		}
		if(mystring == ""){
			alert("Select some thing to delete first!");
			return false;
		}
		else
			var message = window.confirm("Are you sure to delete all these rows!");
		if(message){		
			/*alert(mystring);*/
			var form_data = {
				id_list:mystring
			}
			$.ajax({
				
				url: "<?php echo basic_url('student/multi_delete'); ?>",
				type:'POST',
				data:form_data,
				async: false,
				success: function(msg){
					//alert("Successfully deleted.");
					window.location = "<?php echo basic_url('student');?>"; 
				}
			});
		
		}
}
	
	  function comfirmation(id){
		job=confirm("Are you sure to delete permanently?");
		if(job==true)
		{
			var url = "<?php echo site_url('student/delete');?>/" + id;
			window.location.href = url;
		}
	  }
	function getSessionsByProgram(){
		var program = document.getElementById('program');
		if (program.selectedIndex == 0){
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
	function submitFilter(){
		var university = document.getElementById('university');
		if(university.selectedIndex != 0){
			document.student_filter.submit();
		}
		else{
			alert("Select something to filter!!!");
			university.focus();
			return false;
		}
	}
	  </script>
      <script>
	  	function checkValue(){
			//alert('here');
			var keyword = document.getElementById('keyword').value;
				if(keyword == ""){
				alert("It is required!!!");
				document.getElementById('keyword').focus();
				return false;
		}
		document.forms['search_student'].submit();
			
			}
	  </script>
</body>
</html>
