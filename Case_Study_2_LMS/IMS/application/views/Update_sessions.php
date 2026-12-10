<!DOCTYPE html>
<html>
  <head>
    <title>Update Session | COMAND</title>
    <?php $this->load->view('components/header_includes')?>
    <style>
	.content{
		width:50%;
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
	</style>
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
      <?php $this->load->view('components/top-bar')?>
       <!-- Left side column. contains the logo and sidebar -->
     <?php $this->load->view('components/left-panel') ?>
       <div class="content-wrapper">
        
        <section class="content-header">
          <div class="success" align="center">
		<?php 
			echo "<p>". $this->session->flashdata('success_msg') . "</p>";
		?>
      </div>
      <div class="err_msg" align="center">
		<?php 
			echo "<p>". $this->session->flashdata('error_msg') . "</p>";
			
		?>
        <?php 
			echo "<p>". validation_errors() . "</p>";
		?>
      </div>
      <div class="err_msg" align="center">
		
         </section>
		<!-- Main content -->
        <section class="content">
          <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Session</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                 
                <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('sessions/update' )?>"  method="post">
                  	<div class="box-body">
                    <div class="form-group">
                    <?php 
					  	foreach($result_data as $each){
						$selected_id = $each['name'];
						?>
                      <label for="exampleInputEmail1">Session Name<span style="color:red">*</span></label>
                      <input type="email" class="form-control"  placeholder="" name="name" id="uni_name" value="<?php echo $each['name']; ?>">
                    </div>
                    <?php }?>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Session Start Date<span style="color:red">*</span></label>
                      <?php 
					  	foreach($result_data as $each){
						$selected_id = $each['start_date'];
						?>
                      <input type="date" class="form-control" id="start_date" placeholder="" name="start_date" value="<?php echo $each['start_date']; ?>">
                    </div>
                    <?php }?>
                    <div class="form-group">
                      <label>Session Status<span style="color:red">*</span></label>
                       <select class="form-control" name="status" id="session">
                         <?php
						 	$is_active = "";
							$is_not_active = ""; 
							if($result_data[0]['is_active'] == "1")
								$is_active = "selected";
							else
								$is_not_active = "selected";
						 ?>
                         <option value="1" <?php echo $is_active; ?>>Active</option>
                         <option value="0" <?php echo $is_not_active; ?>>Not Active</option>
                        </select>
                    </div>
                   	<div class="box-footer">
                     <input type="hidden" value="<?php echo $menu_id; ?>" name="menu_id" id="menu_id" />
                      <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Update Session "  />
                    	</div>
                  		</div><!-- /.box-body -->
                     </form>
                     </div>
         </section><!-- /.content -->
        </div><!-- /.content-wrapper -->
      <?php  $this->load->view('components/footer')?>
      	<div class="control-sidebar-bg"></div>
    	</div><!-- ./wrapper -->
    	<?php $this->load->view('components/footer_includes')?>
	<script>
	 	function ValidateForm(){
			//alert("here");
			var name = document.getElementById('uni_name').value;
			if(name == ""){
				alert("Session Required!");
				document.getElementById('uni_name').focus();
				return false;
		}
		var start_date = document.getElementById('start_date').value;
			document.forms["add_data"].submit();
			if(start_date == "" ){
				alert("Please enter date");
				document.getElementById('start_date').focus();
				return false;
				}
		}
        </script>
  
  </body>
</html>
