<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Program Sessions | COMAND</title>
     <?php $this->load->view('components/header_includes')?>
   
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
            		<h3>Program Sessions</h3>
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
                  <h3 class="box-title">Program Information</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                  <div class="box-body">
                    
                    <div class="col-md-6">
                  
                  	<div class="form-group">
                      <label for="exampleInputEmail1">Program Name:</label>
                      <span><?php echo $program_data[0]->program_name; ?></span>
                    </div>
                    <div class="form-group">
                      <label>Program Level:</label>
                      <span><?php echo $program_data[0]->program_level; ?></span>
                    </div>
                    </div><!--col-md-6-->
                    <div class="col-md-6">
                   <div class="form-group">
                      
                      <label>Affiliate Body:</label>
                      <span><?php echo $program_data[0]->university_name; ?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Program Type:</label>
                      <span><?php echo $program_data[0]->program_type; ?></span>
                    </div>
                    </div><!--col-md-6-->
                  </div><!-- /.box-body -->
                  </div>
              </div><!--col-md-12-->
              </div><!--row-->
          <form name="session_form" id="session_form" role="form" method="post" action="<?php echo basic_url('program_detail/defineProgramSessions'); ?>">  
			<div class="row">
                	<div class="col-md-12">              
              
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Offered in Sessions</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
         	<div class="box-body">
                  <?php
				  	$counter = 0;
				  	foreach($allSessions as $single_session){
					?>
                    	<div class="col-md-3 nopadding">
                            <div class="form-group">
                              <div class="checkbox">
                                <label for="session_<?php echo $single_session['id'];?>">
                                <?php
									$checked = "";
									$value = "1";
									if(sizeof($current_program_sessions) > 0 && array_search($single_session['id'], $current_program_sessions) !== FALSE){
										$checked = "checked"; 
									}
								?>
                                  <input value="<?php echo $value;?>" <?php echo $checked; ?> name="session_<?php echo $single_session['id'];?>" id="session_<?php echo$single_session['id'];?>" type="checkbox">
                                  <?php echo $single_session['name']; ?>
                                </label>
                              </div>
                            </div>
                          </div>
                  <?php
				  	$counter++;
					}
				  ?>

                  </div><!-- /.box-body -->
                   </div>
              
              </div><!--col-md-12-->
              </div><!--row-->              
              		<input type="hidden" name="program_id" id="program_id" value="<?php echo $program_id;?>">
                  <button style="float:right;" type="submit" class="btn btn-primary">Define Session</button>
               </form>
         
        </section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
      <?php $this->load->view('components/footer')?>
<!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    <?php $this->load->view('components/footer_includes')?>
 </body>
</html>
