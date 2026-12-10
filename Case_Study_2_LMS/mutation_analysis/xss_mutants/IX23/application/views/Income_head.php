<!DOCTYPE html>
<html>
  <head>
    <title>New IncomeHead | COMAND</title>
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
      </div>
      <div class="err_msg" align="center">
		
         </section>
		<!-- Main content -->
        <section class="content">
          <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">New Income Head</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                 
                <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('income_head/create_income_head' )?>"  method="post">
                  	<div class="box-body">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Name<span style="color:red">*</span></label>
                      <input type="email" class="form-control"  placeholder="" name="name" id="uni_name" value="<?php echo set_value('name'); ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Description</label>
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="description" value="<?php echo set_value('description', '', FALSE); ?>">
                    </div>
                   	<div class="box-footer">
                      <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Submit "  />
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
				alert("Name Required!");
				document.getElementById('uni_name').focus();
				return false;
		}
			document.forms["add_data"].submit();
		}
        </script>
  
  </body>
</html>
