<!DOCTYPE html>
<html>
  <head>
   <title>Program | COMAND</title>
   <?php $this->load->view('components/header_includes')?>
    <style>
	.content{
		width:100%;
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
	.c{
		font-size:20px;
		color:#C00;
		padding:10px;
		cursor:pointer;
	}
	.delete-column{
		text-align:center;
	}
	</style>
 </head>
 <body class="skin-blue sidebar-mini">
 <div class="wrapper">
  <?php $this->load->view('components/top-bar')?>
  <?php $this->load->view('components/left-panel')?>
  <div class="content-wrapper">
  <section class="content-header">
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
        <div class="row">
        <div class="col-md-12">
        <div class="heading">
             <h3>Update Program</h3
             ></div>
              </div>
                </div>
                </section>
        
                <!-- Main content -->
                <section class="content">
                  <div class="box box-primary">
                        <div class="box-header with-border">
                          <h3 class="box-title">Program Details</h3>
                        </div><!-- /.box-header -->
                        <!-- form start -->
                       
      <form role="form" name="update_data" id="update_data" action="<?php echo basic_url('program_detail/update' )?>"  method="post">
        <div class="box-body">
         <div class="form-group" style="width:48%; float:left;">
            <label for="exampleInputEmail1">Program Name<span style="color:red">*</span></label>
            <input value="<?php echo $program_data[0]->program_name; ?>" type="text" class="form-control" id="name" placeholder="" name="program_name">
          </div>
          <div class="form-group" style="width:48%; float:left; margin-left:20px;">
            <label>Level <span style="color:red">*</span></label>
             <select class="form-control" id='program_level_name' name="program_level" >
              <option value="level">Select Level</option>
              <?php 
              foreach($result_data as $each)
			  { 
			  	$selected = "";
				if($program_data[0]->program_level_id == $each['id'])
					$selected = "selected";
			  ?>
			  <option <?php echo $selected; ?> value="<?php echo $each['id']; ?>">
				<?php echo $each['program_level_name']; ?></option>
				<?php
			   }
               ?>
               
      </select>
          </div>
          <div class="form-group" style="width:48%; float:left;">
            <label>Affiliation Body<span style="color:red">*</span></label>
            <select class="form-control" id='uni_name' name="affiliative_body" >
             <option value="affiliation">Select University</option>
              <?php 
              foreach($uni_name as $each)
			  { 
			  	$selected = "";
				if($program_data[0]->university_id == $each['id'])
					$selected = "selected";
			  ?>
			  <option <?php echo $selected; ?> value="<?php echo $each['id']; ?>">
					   <?php echo $each['uni_name']; ?></option>
					   <?php
			   }
               ?>
      </select>
          </div>
          <div class="form-group" style="width:48%; float:left; margin-left:20px;">
            <label>Program Type<span style="color:red">*</span></label>
            <select class="form-control" id='program_type' name="program_type" >
             <option value="program">Select Program Type</option>
              <?php 
              foreach($program_type as $each)
			  { 
			  		$selected = "";
					if($program_data[0]->program_type_id == $each['id'])
						$selected = "selected";
			  ?>
			  <option <?php echo $selected; ?> value="<?php echo $each['id']; ?>">
					   <?php echo $each['program_type_name']; ?></option>
					   <?php
			   }
               ?>
      </select>
          </div>
         </div>
         <div class="box-header with-border">
      
      </div><!-- /.box-header -->
      <!-- form start -->
      <br>
        
        <input type="hidden" id="program_id" name="program_id" value="<?php echo $program_id; ?>" >
         
     </div><!-- /.box-body -->
    </form>
             <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Update Program "  />
            </section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
     <?php $this->load->view('components/footer')?>
      
      
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
   <?php $this->load->view('components/footer_includes')?>
    <script>

	 	function ValidateForm(){
			var name = document.getElementById('name').value;
			if(name == ""){
				alert("Program Name is required!!!");
				document.getElementById('name').focus();
				return false;
			}
			var program_level_name = document.getElementById("program_level_name");
			var selectedValue = program_level_name.options[program_level_name.selectedIndex].value;
    			if (selectedValue == "level")
   					{
   					 alert("Please select Program Level!!!");
					 program_level_name.focus();
					 return false;
   			}
			var uni_name = document.getElementById("uni_name");
			var selectedValue = uni_name.options[uni_name.selectedIndex].value;
    			if (selectedValue == "affiliation")
   					{
   					 alert("Please select Affiliative Body!!!");
					 uni_name.focus();
					 return false;
   						}
			var program_type = document.getElementById("program_type");
			var selectedValue = program_type.options[program_type.selectedIndex].value;
    			if (selectedValue == "program")
   					{
   					 alert("Please select Program Type!!!");
					 program_type.focus();
					 return false;
   						}
						
				
			document.forms["update_data"].submit();
		}
		
		</script>
        
</body>
</html>
