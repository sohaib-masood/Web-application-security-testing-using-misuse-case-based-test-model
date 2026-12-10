<!DOCTYPE html>
<html>
  <head>
  	<title>Update University| COMAND</title>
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
                  <h3 class="box-title">Update University</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                
       <form role="form" name="update_data" id="update_data" action="<?php echo basic_url('University/update' )?>"  method="post">
                  <div class="box-body">
                    <div class="form-group">
                      <label>University Name<span style="color:red">*</span></label>
                      <?php 
					  	foreach($result_data as $each){
						$selected_id = $each['uni_name'];
						?>
                      <input type="text" class="form-control" id="uni_name" placeholder="University Name" name="uni_name" value="<?php echo $each['uni_name'];?>">
                       </div>
                    	<?php } ?>
                    <div class="form-group dis">
                    	<fieldset class="hello">
                    		<legend class="hello2">Contact Person</legend>
                    		<div class="form-group">
                      			<label for="exampleInputEmail1">Name</label>
                                <?php 
									foreach($result_data as $each){
									$selected_id = $each['contact_name'];
									?>
                      			<input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="contact_name" value="<?php echo $each['contact_name']; ?>">
                    		</div>
                            <?php }
							?>
                    		<div class="form-group">
                      			<label>Telephone #</label>
                                <?php 
									foreach($result_data as $each){
							$selected_id = $each['contact_telephone'];
								?>
                      			<input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="contact_telephone" value="<?php echo $each['contact_telephone'];?>">
                    		</div>
                            <?php } ?>
                    		<div class="form-group">
                      			<label>Email</label>
                                <?php 
									foreach($result_data as $each){
									$selected_id = $each['contact_email'];
								?>
                      			<input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="contact_email" value="<?php echo $each['contact_email'];?>">
                    		</div>
                            <?php } ?>
                      </fieldset>
                    </div>
            		<div class="form-group dis">
                    <fieldset class="hello">
                    	<legend class="hello2">General Contact</legend>
                        <div class="form-group">
                      			<label>Name</label>
                                <?php 
									foreach($result_data as $each){
									$selected_id = $each['general_contact_name'];
								?>
                      			<input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="general_contact_name" value="<?php echo $each['general_contact_name'];?>">
                    		</div>
                            <?php } ?>
                    		<div class="form-group">
                      			<label>Telephone #1</label>
                                <?php 
									foreach($result_data as $each){
										$selected_id = $each['general_contact_telephone1'];
								?>
                      			<input type="text" class="form-control" id="exampleInputEmail1" placeholder="" 
                                name="general_contact_telephone1" value="<?php echo $each['general_contact_telephone1'];?>">
                    		</div>
                            <?php } ?>
                            <div class="form-group">
                      			<label>Telephone #2</label>
                                <?php 
									foreach($result_data as $each){
							$selected_id = $each['general_contact_telephone2'];
								?>
                      			<input type="text" class="form-control" id="exampleInputEmail1" placeholder="" 
                                name="general_contact_telephone2" value="<?php echo $each['general_contact_telephone2'];?>">
                    		</div>
                            <?php } ?>
                    		<div class="form-group">
                      			<label>Email</label>
                                <?php 
									foreach($result_data as $each){
									$selected_id = $each['general_email'];
								?>
                      			<input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="general_email" value="<?php echo $each['general_email'];?>">
                    		</div>
                            <?php } ?>
                            <div class="form-group">
                      <label for="uni_address">Address</label>
                      <?php 
									foreach($result_data as $each){
									$selected_id = $each['uni_address'];
								?>
                      <textarea cols="50" class="form-control" rows="3" placeholder="Enter ..." name="uni_address" value="<?php echo trim( $each['uni_address']);?>" > <?php echo trim($each['uni_address']);?></textarea>
                    </div>
                     <?php } ?>
                            </fieldset>
                    </div>
                   
                    <div class="clr"></div>
                    <div class="box-footer  nopadding">
                    <input type="hidden" value="<?php echo $menu_id; ?>" name="menu_id" id="menu_id" />
                   <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Update University "  />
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
			document.forms["update_data"].submit();
		}
	 </script>
     <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
     <?php $this->load->view('components/footer_includes')?>
     </body>
	</html>
