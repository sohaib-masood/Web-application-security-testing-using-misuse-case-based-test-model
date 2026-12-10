<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Programs | COMAND</title>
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
		cursor:pointer;
	}
	.c{
		font-size:20px;
		color:#C00;
		padding:10px;
		cursor:pointer;
	}
	.d{
		font-size:20px;
		padding:10px;
		color:#CC0;
	}
	.g{
		color:#000;
		font-size:20px;
		padding:10px;
	}
	.bg-aqua, .callout.callout-info, .alert-info, .label-info, .modal-info .modal-body {
    	background-color: #ecf0f5 !important;
		border:1px solid #bcc0c4;
	}
	.alert-dismissable .close, .alert-dismissible .close {
    	position: relative;
    	top: 4px;
    	right: -21px;
	}
	#show{
		display:none;
	}
	.one{
		background-color: #ecf0f5 !important;
    	border: 1px solid #bcc0c4;
    	border-radius: 3px;
		padding-right: 35px;
    	padding: 15px;
    	margin-bottom: 20px;
	}
	button.close {
		margin-top:-13px;
	}
    .form-inline .form-group {
		margin-bottom:6px;
	}
	@media screen and (min-width: 320px) and (max-width: 1020px) {
		table{
			overflow-x:auto;
			display:block;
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
         <div class="row">
        	<div class="col-md-12">
            	<div class="heading">
            		<h3>Offered Programs</h3>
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
			?>
            <?php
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
			<div class="row">
                	<div class="col-md-12">              
              
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Filter</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form role="form" name="filter_programs" id="filter_programs" action="<?php echo basic_url('program_detail/filter' )?>"  method="post">
                  <div class="box-body">
                    
                  <div class="col-md-5 nopadding">
                  	<label for="Income Head">Select University</label>
                    <select class="form-control"  onChange="getLevelByUniversity();" id="university" name="university">
                        <option>Select University</option>
                        <?php
							foreach($uni_name as $single_university){ 
						?>
                        		<option value="<?php echo $single_university['id']; ?>"><?php echo $single_university['uni_name']; ?></option>
                        <?php							
							}
						?>
                    </select>
                    
                  </div>
                  
                  <div class="col-md-5 nopadding">
                  	<label for="Payment Period">Select Level</label>
                  		<select class="form-control" id="levels" name="levels">
                            <option>Select Level</option>
                        </select>
                  </div>
                   
                  
                   
                  <div class="box-footer">
<button type="button" onClick="submitFilter();" class="btn btn-primary" style="float:right; background:#3c763d; margin-top:23px; margin-right:15px;">Filter Programs</button>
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
                  <h3 class="box-title">Available Programs</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                      	<th><input type="checkbox" name="vehicle" value="Car"></th>
                        <th>Program name</th>
                        <th>Affiliate Body</th>
                        <th>Level</th>
                        <th>Program Type</th>
                        <th>Offered in sessions</th>
                        <th>Operations</th>
                      </tr>
                    </thead>
                    <tbody>                    
                    <?php
						$counter = 1;
						foreach($program_details as $single_program){ 						
					?>
                    		<tr>
                            	<input type="hidden" id="id_<?php echo $counter;?>" name="id_<?php echo $counter; ?>" value="<?php echo $single_program->program_id; ?>" >
                                <td>
                                    <input type="checkbox" name="vehicle" value="Car">
                                </td>
                                <td>
                                    <?php echo $single_program->program_name; ?>
                                </td>
                                <td><?php echo $single_program->university_name; ?></td>
                                <td><?php echo $single_program->program_level; ?></td>
                                <td><?php echo $single_program->program_type; ?></td>                                
                                <td>
                                	<?php
										if(isset($program_sessions) && isset($program_sessions[$single_program->program_id])){
											$single_program_sessions = $program_sessions[$single_program->program_id];
											foreach($single_program_sessions as $key => $value){ 
										?>
												<div class="one"><?php echo $value; ?>
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
												</div> 
										<?php
											}
										}
									?>
                                                                       
                                </td>
                                <td>
                                	<input type="hidden" id="active_status_<?php echo $counter; ?>" name="active_status_<?php echo $counter; ?>" value="<?php echo $single_program->program_status; ?>" />                                    
                                    <?php
										$selected_class = "";
										if($single_program->program_status == "1"){
											$selected_class = "fa fa-star b";
										}
										else
											$selected_class = "fa fa-star c";
									?>
                                   
                                    <a href="<?php echo basic_url('program_detail/defineProgramFeeStructure/'.$single_program->program_id);?>" title="Define Program Fee Structure"><i class="fa fa-usd g"></i></a>
                                    <i title="Acitvate/De-activate" onClick="changeStatus(this);" id="status_<?php echo $counter; ?>" class="<?php echo $selected_class; ?>"></i>
                                    <a href="<?php echo basic_url('program_detail/updateProgram/'. $single_program->program_id); ?>" title="Update"><i class="fa fa-book a"></i></a> 
                                    <a href="<?php echo basic_url('program_detail/programSessions/'.$single_program->program_id);?>" title="Define/Update Program Sessions"><i class="fa fa-graduation-cap g"></i></a>
                                    
                                    <a id="delete_<?php echo $counter;?>" onClick="deleteProgram(this);"title="Delete"><i class="fa fa-times c"></i></a>
                                </td>
                            </tr>	
                    <?php
							$counter++;
						}
					?>
                      
                    </tbody>
                    
                  </table>
                  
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
    
    <?php $this->load->view('components/footer_includes');?>
	<script type="text/javascript">				
		$(document).ready(function(){
			$("#hide").click(function(){
				$('#show').toggle();
			});
		});
		$(function () {
			$('#example2').DataTable({
			  "paging": true,
			  "lengthChange": false,
			  "searching": true,
			  "ordering": true,
			  "info": true,
			  "autoWidth": false
			});
		  });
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
				resetSelectBox('levels');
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
		function resetSelectBox(id){
			if(id == 'levels'){
				document.getElementById('levels').innerHTML = "<option>Select Level</option>";
			}
		}
		function changeStatus(elem){
			var elem_id = elem.id;			
			row_number = elem_id.split("_");			
			row_number = row_number[1];
			var current_status = document.getElementById('active_status_' + row_number).value;			
			var id = document.getElementById('id_' + row_number).value;			
			var next_status; 		
			if(current_status == "1")
				next_status = "0";
			else if(current_status == "0")
				next_status = "1";	
			var form_data = {
				status_to:next_status,
				id:id
			}
			$.ajax({
				url: "<?php echo basic_url('program_detail/changeStatus'); ?>",
				type:'POST',
				data:form_data,
				async: false,
				success: function(msg){
					toggleStatusClass(row_number);
				}
			});
		}
		function toggleStatusClass(){
			var current_status = document.getElementById('active_status_' + row_number).value;
			if(current_status == "1"){
				document.getElementById('active_status_' + row_number).value = "0";
				document.getElementById('status_' + row_number).className = 'fa fa-star c';
				alert("Item de-activated!");
			}
		
			else if(current_status == "0"){
				document.getElementById('active_status_' + row_number).value = "1";
				document.getElementById('status_' + row_number).className = 'fa fa-star b'
				alert("Item activated!");
			}
		}
		function submitFilter(){
			var university = document.getElementById('university');
			if(university.selectedIndex != 0){
				document.filter_programs.submit();
			}
			else{
				alert("Select something to filter!!!");
				university.focus();
				return false;
			}
		}
		function deleteProgram(elem){
			if(!confirm("Are you sure to delete program!!! It can't be undone!!!")){
				return false;
			}
			var elem_id = elem.id;			
			row_number = elem_id.split("_");			
			row_number = row_number[1];
			var program_id = document.getElementById('id_' + row_number).value;			
			var form_data = {
				program_id : program_id
			}
			$.ajax({
				url: "<?php echo basic_url('program_detail/deleteProgram'); ?>",
				type:'POST',
				data:form_data,
				async: false,
				success: function(msg){
					if(msg == "SUCCESS"){
						window.location.href = "<?php echo basic_url('program_detail');?>";
					}
					//toggleStatusClass(row_number);
				}
			});
		}
	</script>
  </body>
</html>
