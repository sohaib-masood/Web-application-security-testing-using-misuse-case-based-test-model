<!DOCTYPE html>
<html>
  <head>
   <title>Update Account | COMAND</title>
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
                  <h3 class="box-title">Update Account</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
               
                <form role="form" name="update_data" id="update_data"  action="<?php echo basic_url('New_account/update')?>"
                 method="post">
                  <div class="box-body">
                    <div class="form-group">
                      <label>Account <span style="color:red">*</span></label>
                       <?php 
					   		foreach($result_data as $each){
									$selected_id = $each['title'];
								?>
                                <input type="text" class="form-control" id="title" placeholder="" name="title" value="<?php echo $each['title']; ?>">
                     		</div>
                    			<?php } ?>
                   <div class="form-group">
                      <label>Description</label>
                     
                       <?php 
							foreach($result_data as $each){
									$selected_id = $each['description'];
							?>
                      <input type="text" class="form-control" id="desc" placeholder="" name="description" 
                      value="<?php echo $each['description']; ?>">
                    </div>
                    <?php }?>
                    <div class="box-footer">
                    <input type="hidden" value="<?php echo $menu_id; ?>" name="menu_id" id="menu_id" />
                    	 <input type="button" onClick="ValidateForm();" value="Update Account "  class="btn btn-primary" />
                  	</div>
                    </div><!-- /.box-body -->
                    </form>
                    <div class="success" align="center">
		</div>
              </div>
               </section><!-- /.content -->
               </div><!-- /.content-wrapper -->
      	<script>
	  	function ValidateForm(){
			//alert("here");
			var title = document.getElementById('title').value;
			if(title == ""){
				alert("Add  a tile !");
				document.getElementById('title').focus();
				return false;
		}
			document.forms["update_data"].submit();
		
		}
	  </script>
      <?php $this->load->view('components/footer')?>
      <div class="control-sidebar-bg"></div>
     </div><!-- ./wrapper -->
	<?php $this->load->view('components/footer_includes')?>
</body>
</html>
