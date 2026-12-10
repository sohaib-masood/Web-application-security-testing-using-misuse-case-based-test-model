<!DOCTYPE html>
<html>
  <head>
  	<title>Update Income | COMAND</title>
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
                  <h3 class="box-title">Update Income Head</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                 
                <form role="form" name="update_data" id="update_data" action="<?php echo basic_url('income_list_controller/update' )?>"  method="post">
                  <div class="box-body">
                   <div class="form-group">
                      <label>Name<span style="color:red">*</span></label>
                      <?php 
					  	foreach($result_data as $each){
						$selected_id = $each['name'];
						?>
                      <input type="text" class="form-control" id="uni_name" placeholder="" name="name" value="<?php echo $each['name']?>">
                    </div>
                    <?php } ?>
                    <div class="form-group">
                      <label>Description</label>
                      <?php 
					  	foreach($result_data as $each){
						$selected_id = $each['description'];
						?>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="description" value="<?php echo $each['description']?>">
                    </div>
                    <?php }?>
                    <div class="box-footer">
                    <input type="hidden" value="<?php echo $menu_id; ?>" name="menu_id" id="menu_id" />
                    <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Update Income Head "  />
                   	</div>
                    </div><!-- /.box-body -->
                </form>
              	</div>
         		</section><!-- /.content -->
        		</div><!-- /.content-wrapper -->
      <?php $this->load->view('components/footer')?>
     	 <div class="control-sidebar-bg"></div>
    	</div><!-- ./wrapper -->
    <?php $this->load->view('components/footer_includes')?>
    <script>
	 	function ValidateForm(){
			//alert("here");
			var name = document.getElementById('uni_name').value;
			if(name == ""){
				alert("Name Required!");
				document.getElementById('uni_name').focus();
				return false;
		}
			document.forms["update_data"].submit();
		}
	 </script>
  
  </body>
</html>
