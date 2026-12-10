<!DOCTYPE html>
<html>
  <head>
    <title>Dashboard | COMAND</title>
   		<?php $this->load->view('components/header_includes')?>
    <style>
		.heading h2 {
  		padding-left: 10px;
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
          </section>
		<!-- Main content -->
        <div class="row">
        	<div class="col-md-12">
            	<div class="heading">
            		<h2>Dashboard</h2>
                </div>
            </div>
        </div>
      </div><!-- /.content-wrapper -->
        <?php $this->load->view('components/footer')?>
      
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    <?php $this->load->view('components/footer_includes')?>
    </body>
	</html>
