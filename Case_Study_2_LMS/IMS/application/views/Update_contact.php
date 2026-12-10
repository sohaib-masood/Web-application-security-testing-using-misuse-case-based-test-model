<!DOCTYPE html>
<html>
  <head>
   <title>Update Contact | COMAND</title>
    <?php $this->load->view('components/header_includes')?>
    <style>
	.clr{
		clear:both;
	}
	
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
	.update_image img{
		width:100px;
	}
	.main-header .logo {
		padding:0;
	}
	</style>
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
     <?php $this->load->view('components/top-bar')?>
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
           <h3 class="box-title">Update Contact</h3>
            </div><!-- /.box-header -->
             <!-- form start -->
               
                            <form role="form" enctype="multipart/form-data" name="add_data" id="add_data" action="<?php echo basic_url('contact/update' )?>"  method="post">
                            <div class="box-body">
                            <div class="form-group">
							<?php 
								foreach($result_data as $each){
									$selected_id = $each['name'];
								?>
                                <label>Full Name<span style="color:red">*</span></label>
                                <input type="text" class="form-control" id="uni_name" placeholder="" name="name" 
                                value="<?php echo $each['name'];?>">
                                </div>
								<?php 
									}?>
                                    <div class="form-group">
                                    <label for="exampleInputEmail1">Company Name</label>
									<?php 
									foreach($result_data as $each){
									$selected_id = $each['company_name'];
								?>
                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="company_name" value="<?php echo $each['company_name'];?>">
                                </div>
								<?php }?>
                                <div class="form-group">
                                <label for="exampleInputEmail1">Email</label>
								<?php 
									foreach($result_data as $each){
									$selected_id = $each['email'];
								?>
                                <input type="email" class="form-control" id="exampleInputEmail1" placeholder="" name="email" value="<?php echo $each['email'];?>">
                                </div>
								<?php }?>
                                <div class="form-group">
                                <label for="exampleInputEmail1">Phone</label>
								<?php 
									foreach($result_data as $each){
									$selected_id = $each['phone'];
								?>
                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="phone" value="<?php echo $each['phone'];?>">
                                </div>
								<?php }?>
                                <div class="form-group">
                                <label for="exampleInputEmail1">Address</label>
								<?php 
									foreach($result_data as $each){
									$selected_id = $each['address'];
								?>
                                <textarea rows="3" class="form-control" id="exampleInputEmail1" placeholder="" name="address" value="<?php echo $each['address'];?>"><?php echo $each['address'];?></textarea>
                                </div>
								<?php }?>
                                <div class="form-group">
                                <label for="exampleInputEmail1">City</label>
								<?php 
									foreach($result_data as $each){
									$selected_id = $each['city'];
								?>
                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="city" value="<?php echo $each['city'];?>">
                                </div>
								<?php }?>
                                <div class="form-group">
                                <label for="exampleInputEmail1">State/Region</label>
								<?php 
									foreach($result_data as $each){
									$selected_id = $each['state'];
									?>
                                    <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="state" value="<?php echo $each['state'];?>">
                                    </div>
									<?php }?>
                       <div class="form-group">
                      		<label for="exampleInputEmail1">Zip/Postal Code</label>
                      <?php 
							foreach($result_data as $each){
							$selected_id = $each['zip_code'];
							?>
                      <input type="text" class="form-control"  placeholder="" name="zip_code" value="zip_code">
                    </div>
                    <?php }?>
                    <div class="form-group">
                      <label>Country</label>
                      <select class="form-control" name="country">
                     <?php 
                        foreach($result_data as $each)
                { 
						$selected_val = "";
						if($each['id'] == $selected_id){
							$selected_val = 'selected';
						}
				        ?><option <?php echo $selected_val;?> value="<?php echo $each['id']; ?>">
				         <?php echo $each['country']; ?></option>
                         <?php
				}
                         ?>
					</select>
                    </div>
                   
                    
                  
                    <label for="">Choose Image:</label>
                    <?php 
                            $selected_id = "";
                            foreach($result_data as $each){
                                $selected_id = $each['image'];
                    ?>
                            <input type="file" name="image" id="image" />
                            
                        <?php
                            echo "<span style='font-size:10px;color:green;'><br>If no image selected, previous image will remain un-change<br></span>"; 
                            }?>
                             <label>Previous Image:</label>
                        <div class="update_image">
                       
                        <?php 
                            $selected_id = "";
                            foreach($result_data as $each){
                                $selected_id = $each['image'];
                    ?> <img src="<?php echo CONTACT_IMAGE_UPLOAD_PATH.$each['image']?>"/></div> <?php 
                            }?>
                    
                    <div class="box-footer">
                     	<input type="hidden" value="<?php echo $menu_id; ?>" name="menu_id" id="menu_id" />
                    	<input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Update Contact "  />
                  	</div>
                    </div><!-- /.box-body -->
                    </form>
                    </div>
         </section><!-- /.content -->
         </div><!-- /.content-wrapper -->
       <?php $this->load->view('components/footer')?>
      <div class="control-sidebar-bg"></div>
   	 </div>
    <?php $this->load->view('components/footer_includes')?>
    <script>
	 	function ValidateForm(){
			//alert("here");
			var name = document.getElementById('uni_name').value;
			if(name == ""){
			alert(" Name is required!");
			document.getElementById('uni_name').focus();
			return false;
		}
			document.forms["add_data"].submit();
		}
	 </script>
  </body>
</html>
