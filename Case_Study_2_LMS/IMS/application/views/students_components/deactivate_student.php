<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Deactivate Student | COMAND</title>
    <!-- Tell the browser to be responsive to screen width -->
    <?php $this->load->view('components/header_includes');?>
    <style>
	.content{
		width:100%;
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
	.heading {
	}
	.heading h3{
	}
	.nopadding{
		padding-left:0;
	}
	.form-control[disabled], .form-control[readonly], fieldset[disabled] .form-control {
    background-color: #f8f8ff;
    opacity: 1;
    font-size: 24px;
}
	</style>
  </head>
  <body class="skin-blue sidebar-mini">
     <?php $this->load->view('components/top-bar');?>
       <!-- Left side column. contains the logo and sidebar -->
       <?php $this->load->view('components/left-panel');?>
       <div class="content-wrapper">
        
        <section class="content-header">
         <div class="row">
        	<div class="col-md-12">
            	<div class="heading">
            		<h3>Student Deactivate</h3>
                </div>
            </div>
        </div>
        </section>

        <!-- Main content -->
        <section class="content">
        <div class="row">
        <div class="col-md-12">
          <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Student Information</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form   action="<?php echo basic_url('student/getOptionValues' )?>"  method="post" name="deactivate_form">
                  <div class="box-body">
                    
                    <div class="col-md-6">
                  
                  	<div class="form-group">
                      <label for="exampleInputEmail1">Student Id:</label>
                      <span><?php echo $student_detail[0]->id; ?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Student Roll No #:</label>
                      <span><?php echo $student_detail[0]->college_roll_number; ?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Student Name:</label>
                      <span><?php echo $student_detail[0]->student_full_name; ?></span>
                    </div>
                    
                    </div><!--col-md-6-->
                    
                    <div class="col-md-6">
                    
                    
                    
                    <div class="form-group">
                      <label>Program:</label>
                      <span><?php echo $student_detail[0]->program_name; ?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Session:</label>
                      <span><?php echo $student_detail[0]->session_name; ?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Affiliate Body:</label>
                      <span><?php echo $student_detail[0]->university_name; ?></span>
                    </div>
                    
                    </div><!--col-md-6-->
                    
                    
                  
                  
                  </div><!-- /.box-body -->

                  
              
              </div>
              
              </div><!--col-md-12-->
              </div><!--row-->
              
               
              
			<div class="row">
                	<div class="col-md-12">              
              
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Reasons</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
               
                
                
                  
                  <div class="box-body">
                    
                  <div class="form-group">
                      <div class="radio">
                        <label>
                        
                        <?php 
							$count = 1;
							foreach($optionValue as $singleOption){?>
                          <input type="radio" name="gen" id="optionsRadios_<?php echo $count;?>" value=" <?php echo $singleOption['tag_value'];?>" >
                         <?php echo $singleOption['tag_value'];?>
                         <br>
                          <?php
						  		$count++; 
						  	}?>
                            
                        </label>
                      </div>
                     
                        <label>
                          <input type="radio" value="other" name="gen" id="optionsRadios_<?php echo $count;?>" >
                          <input type="hidden" value="<?php echo $count + 1; ?>" name="radio_count" id="radio_count">
                          Others
                        </label>
                      </div>
                      
                      <div class="form-group" style="width:30%; float:left;">
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="" name="other">
                    </div>
                    <div style="float:left; width:50%;">
		<button type="button" onClick="checkAndSubmit();" class="btn btn-primary" style="float:right; background:#3c763d;margin-right:15px;">Deactivate</button>
        			</div>
                      
                    </div>
                    
                  
                  
                   
                  
                    
                  
                  
                  </div><!-- /.box-body -->
                
                  

                  
                <!--</form>-->
              </div>
              
              <!--text area-->
              
              <!--end of text area-->
              
              </div><!--col-md-12-->
              </div><!--row-->              
              
               <input type="hidden" name="student_id" id="student_id" value="<?php echo $student_detail[0]->id; ?>">

           </form>
         
        </section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
      <?php $this->load->view('components/footer');?>

      
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    
    
    
     
     <?php $this->load->view('components/footer_includes');?>
    

  	<script type="application/javascript">
		function checkAndSubmit(){			
			var radio_count = parseInt(document.getElementById('radio_count').value);
			//alert(document.getElementById('optionsRadios_1').checked);
			var flag = false;
			for(var i = 1; i < radio_count; i++){
				if(document.getElementById('optionsRadios_' + i).checked){
					flag = true;
				}
			}
			if(!flag){
				alert("Do select some reason!!!");
				return false;
			}
			document.forms["deactivate_form"].submit();
		}
	</script>
  </body>
</html>
