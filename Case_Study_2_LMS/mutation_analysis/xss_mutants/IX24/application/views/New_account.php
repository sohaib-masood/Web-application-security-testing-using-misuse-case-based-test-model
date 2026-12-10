<!DOCTYPE html>
<html>
  <head>
   <title>New Account | COMAND</title>
   <?php $this->load->view('components/header_includes')?>
    <style>
	
	.content{
		width:50%;
	}
	.box-footer {
		padding:0;
	}
	</style>
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
      <?php $this->load->view('components/top-bar')?>
      <!-- Left side column. contains the logo and sidebar -->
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
         </section>

        <!-- Main content -->
        <section class="content">
          <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Add New Account</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                
                <form role="form" name="add_data" id="add_data" method="post" action="<?php echo basic_url('new_account/create')?>">
                  <div class="box-body">
                    <div class="form-group">
                      <label>Account Title<span style="color:red">*</span></label>
                      <input type="text" class="form-control"  placeholder="" name="title" id="title_name"  value="<?php echo set_value('title', '', FALSE); ?>">
                    </div>
                    
                    <div class="form-group">
                      <label>Description</label>
                      <input type="text" class="form-control" id="desc" placeholder="" name="description"  value="<?php echo set_value('description'); ?>">
                    </div>
                    
                    <div class="form-group">
                      <label>Current Balance</label>
                      <input type="text" class="form-control" id="balance" placeholder="" name="current_balance"  value="<?php echo set_value('current_balance'); ?>">
                    </div>
                    
                    <div class="box-footer">
                    	 <input type="button" onClick="ValidateForm();" value="Submit "  class="btn btn-primary"/>
                  	</div>
                    </div><!-- /.box-body -->
                    </form>
                   </section>
        
      </div><!-- /.content-wrapper -->
      <script>
	  	function ValidateForm(){
			//alert("here");
			
			var title = document.getElementById('title_name').value;
			if(title == ""){
				alert("Add  a tile !");
				document.getElementById('title_name').focus();
				return false;
		}
			var balance = document.getElementById('balance').value;
  			if (isNaN(balance)) {
   			 alert("Must input numbers");
			// form.value
			 document.getElementById('balance').focus();
			
    		return false;
  }
			document.forms["add_data"].submit();
		
		}
	  </script>
      <?php $this->load->view('components/footer')?>
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
	<?php $this->load->view('components/footer_includes')?>
</body>
</html>
