<!DOCTYPE html>
<html>
  <head>
  	<title>Add Contact | COMAND</title>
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
                  <h3 class="box-title">Add Contact</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
               
                <form role="form" enctype="multipart/form-data" name="add_data" id="add_data" action="<?php echo basic_url('contact/create' )?>"  method="post">
                  	<div class="box-body">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Full Name<span style="color:red">*</span></label>
                      <input type="text" class="form-control" id="uni_name" placeholder="" name="name" value="<?php echo set_value('name', '', FALSE); ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Company Name</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="company_name" value="<?php echo set_value('company_name'); ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Email<span style="color:red">*</span></label>
                      <input type="email" class="form-control" id="mail" placeholder="" name="email" value="<?php echo set_value('email'); ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Phone<span style="color:red">*</span></label>
                      <input type="text" class="form-control" id="phone" placeholder="" name="phone" value="<?php echo set_value('phone'); ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Address</label>
                      <textarea rows="3" class="form-control" id="exampleInputEmail1" placeholder="" name="address" value="<?php echo set_value('address'); ?>"></textarea>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">City</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="city" value="<?php echo set_value('city'); ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">State/Region</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="state" value="<?php echo set_value('state'); ?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Zip/Postal Code</label>
                      <input type="text" class="form-control"  placeholder="" name="zip_code" value="<?php echo set_value('zip_code'); ?>">
                    </div>
                    <div class="form-group">
                      <label>Country<span style="color:red">*</span></label>
                      <select class="form-control" name="country" id="country" value="<?php echo set_value('country'); ?>">
                      <option>Select Country</option>
						<option>Pakistan</option>
				</select>
                    </div>
                    
                    <label for="">Choose Image:</label>
                    <input type="file" name="image" id="image" value="<?php echo set_value('image'); ?>"><br>
                    <div class="box-footer">
                    	<input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Submit "  />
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
				alert(" Name is required!");
				document.getElementById('uni_name').focus();
				return false;
		}
		var mail = document.getElementById('mail').value;
			if(mail == ""){
				alert(" Email is required!");
				document.getElementById('mail').focus();
				return false;
		}
		var phone = document.getElementById('phone').value;
			if(phone == ""){
				alert(" Phone number is required!");
				document.getElementById('phone').focus();
				return false;
		}
		
			var country = document.getElementById("country");
				 //var selectedValue = university.options[university.selectedIndex].value;
		if (country.selectedIndex == 0)
		{
			 alert("Please select country!!!");
			 country.focus();
			 return false;
		}
			document.forms["add_data"].submit();
		}
	 </script>
  </body>
</html>
