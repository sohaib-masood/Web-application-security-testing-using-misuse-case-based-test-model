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
                  <h3 class="box-title">New Income Head</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                 
                <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('payment_heads/createIncomeHead' )?>"  method="post">
                  	<div class="box-body">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Name<span style="color:red">*</span></label>
                      <input type="email" class="form-control"  placeholder="" name="name" id="uni_name" value="<?php echo set_value('name', '', FALSE); ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Description</label>
                      <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="description" value="<?php echo set_value('description'); ?>">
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
