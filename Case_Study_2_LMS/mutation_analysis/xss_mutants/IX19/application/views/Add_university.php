<!DOCTYPE html>
<html>
  <head>
  	<title>Add Affiliation | COMAND</title>
   <?php $this->load->view('components/header_includes')?>
    <style>
		.dis{
			float:left;
			width:50%;
	}
	.hello{
  min-width: 1px !important;
  padding: 10px !important;
  margin: 3px !important;
  border: 1px solid silver !important;
  min-height:463px;
}
.hello2{
	width:auto;
	border-bottom:none;
	margin-bottom:0;
}
</style>
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
    <?php $this->load->view('components/left-panel')?>
      <!-- Left side column. contains the logo and sidebar -->
     <?php $this->load->view('components/top-bar')?>
     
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
         
          <section class="content">
          
          <div class="row">
          
            <div class="col-md-12">
            
              <div class="box box-primary">
              
                <div class="box-header with-border">
                
                  <h3 class="box-title">Add Affiliation</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
               
                <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('university/create' )?>"  method="post">
                  	<div class="box-body">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Affiliative Body Name<span style="color:red">*</span></label>
                      <input type="text" class="form-control" id="uni_name" placeholder="Affiliative Body Name" name="uni_name" value="<?php echo set_value('uni_name'); ?>">
                    </div>
                    <div class="form-group dis">
                    	<fieldset class="hello">
                    		<legend class="hello2">Contact Person</legend>
                    		<div class="form-group">
                      			<label for="exampleInputEmail1">Name</label>
                      			<input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="contact_name" value="<?php echo set_value('contact_name'); ?>">
                    		</div>
                    		<div class="form-group">
                      			<label for="exampleInputEmail1">Telephone #</label>
                      			<input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="contact_telephone" value="<?php echo set_value('contact_telephone'); ?>">
                    		</div>
                    		<div class="form-group">
                      			<label for="exampleInputEmail1">Email</label>
                      			<input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="contact_email" value="<?php echo set_value('contact_email'); ?>">
                    		</div>
                      </fieldset>
                    </div>
            		<div class="form-group dis">
                    <fieldset class="hello">
                    	<legend class="hello2">General Contact</legend>
                        <div class="form-group">
                      			<label for="exampleInputEmail1">Name</label>
                      			<input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="general_contact_name" value="<?php echo set_value('general_contact_name'); ?>">
                    		</div>
                    		<div class="form-group">
                      			<label for="exampleInputEmail1">Telephone #1</label>
                      			<input type="email" class="form-control" id="exampleInputEmail1" placeholder="" 
                                name="general_contact_telephone1" value="<?php echo set_value('general_contact_telephone1'); ?>">
                    		</div>
                            <div class="form-group">
                      			<label for="exampleInputEmail1">Telephone #2</label>
                      			<input type="email" class="form-control" id="exampleInputEmail1" placeholder="" 
                                name="general_contact_telephone2" value="<?php echo set_value('general_contact_telephone2'); ?>">
                    		</div>
                    		<div class="form-group">
                      			<label for="exampleInputEmail1">Email</label>
                      			<input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="general_email" value="<?php echo set_value('general_email'); ?>">
                    		</div>
                            <div class="form-group">
                    <label for="uni_address">Address</label>
                      <textarea rows="3" cols="50" name="uni_address" id="uni_address" class="form-control"><?php echo set_value('general_email', '', FALSE); ?></textarea>
                                     </div>
                            </fieldset>
                    </div>
                    <div class="clr"></div>
                    <div class="box-footer  nopadding">
                   <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Add University "  />
                  </div>
                 </div><!-- /.box -->
              </form>
              
       			</div>
             	 </div>
           		 </div>
                 </section><!-- /.content -->
       		</div><!-- /.content-wrapper -->
     <?php $this->load->view('components/footer') ?>
     <script>
	 	function ValidateForm(){
			//alert("here");
			var name = document.getElementById('uni_name').value;
			if(name == ""){
				alert("Add University Name!");
				document.getElementById('uni_name').focus();
				return false;
			}
			document.forms["add_data"].submit();
		}
	 </script>
<!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
     <?php $this->load->view('components/footer_includes')?>
     </body>
	</html>
