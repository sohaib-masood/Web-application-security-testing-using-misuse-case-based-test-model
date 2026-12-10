<!DOCTYPE html>
<html>
  <head>
    <title>Fetch Record | COMAND</title>
    <?php $this->load->view('components/header_includes')?>
    <style>
	.content{
		width:100%;
	}
	.box-footer {
		/*padding:0;*/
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
	</style>
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
		<?php $this->load->view('components/top-bar')?>
    	<?php $this->load->view('components/left-panel')?>
    	<div class="content-wrapper">
    		<section class="content-header">
    			<div class="row">
    				<div class="col-md-12">
    					<div class="heading">
    						<h3>Fee Package</h3>
    					</div>
    				</div>
        		</div>
        	<!--</section>-->

        <!-- Main content -->
        <!--<section class="content">-->
        	<div class="row">
            	<div class="col-md-12">
             		<div class="err_msg">
                    	<?php 
                        	echo "<p>". $this->session->flashdata('error_msg') . "</p>";
                    	?>
               		</div>
            		<div class="box box-danger">
						<div class="box-header with-border">
  							<h3 class="box-title">Fetch Data</h3>
						</div>
						<div class="box-body">
        					<div class="form-group" style="width:48%; float:left;">
              
                				<form role="form" name="add_data" id="add_data" action="<?php echo basic_url('student/search');?>"  method="post">
          						<label>Student Id #</label>
          						<input type="text" name="edit_roll_number" class="form-control"placeholder="" size="20" id="edit_roll_number">
        						<div class="form-group" style="width:48%; float:left; margin-left:20px; margin-top:22px;">
            						<input type="button"  class="btn btn-primary"  value="Fetch Record" onClick="ValidateForm();">
       							</div>
                			</div>
                            
                
               
              </form>
             
       		</section><!-- /.content --> 
        
      </div><!-- /.content-wrapper -->
      
     <?php $this->load->view('components/footer')?>
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    
   <?php $this->load->view('components/footer_includes')?>
   <script type="text/javascript">
   function ValidateForm(){
	   //alert("here");
	   var edit_roll_number = document.getElementById('edit_roll_number').value;
	   if(edit_roll_number == ""){
		   alert("Please enter student ID");
		   document.getElementById('edit_roll_number').focus();
		   return false;
		   
		   }
		   document.forms["add_data"].submit();
   }
   </script>
    
  </body>
</html>
