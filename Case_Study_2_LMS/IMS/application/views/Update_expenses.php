<!DOCTYPE html>
<html>
  <head>
    
    <title>Update Expense | COMAND</title>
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
            		<h3>Update Expense</h3>
                </div>
            </div>
        </div>
        </section>

        <!-- Main content -->
        <section class="content">
        <!--row-->
         
              
              
			<div class="row">
                	<div class="col-md-12">              
              
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Expense Details</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('expenses/update' )?>"  method="post">
                  <div class="box-body">
                    
                  
                  	<div class="col-md-3 nopadding">
                  	<div class="form-group">
                    <label>Date:</label>
                   <?php 
				 		$selected_id = "";
                        foreach($result_data as $each){
							$selected_id = $each['expense_date'];
				?>
						
                    
                      <input style="width:100%;"  type="date"  value="<?php echo date("Y-m-d", strtotime( $each['expense_date'])); ?>" name="release_date" id="date" />
                   
                    <?php 
						}?>
                  </div>
                   
                  </div>
                 
                  <div class="col-md-3 nopadding">
                  	<label for="Payment Period">Expense Head</label>
                  		 <select class="form-control" name="expense_head_id">
                         
                            <?php 
                        foreach($result_data as $each){ 
						$selected_val = "";
							if($each['id'] == $selected_id){
							$selected_val = 'selected';
						}
				        ?><option <?php echo $selected_val;?> value="<?php echo $each['expense_head_id']; ?>">
				         <?php echo $each['expense_head_id']; ?></option>
                         <?php }?>
                    </select>
                  </div>
                   
                  <div class="col-md-3 nopadding">
                  	<label for="Comment">Comment</label>
                    <?php 
					  	foreach($result_data as $each){
						$selected_id = $each['comment'];
						?>
                    <input type="text" class="form-control" id="comment" placeholder="" size="10" name="comment" value="<?php echo $each['comment'];?>">
                  </div> 
                   <?php } ?>
                  <div class="col-md-3 nopadding">
                  	<label for="Amount/Period">Amount</label>
                    <?php 
					  	foreach($result_data as $each){
						$selected_id = $each['amount'];
						?>
                    <input type="text" class="form-control" id="amount" placeholder="" size="10" name="amount" value="<?php echo $each['amount'];?>">
                  </div> 
                  <?php }?>  
                  
                  </div><!-- /.box-body -->
 					<input type="hidden" value="<?php echo $menu_id; ?>" name="menu_id" id="menu_id" /> 
                  
                </form>
              </div>
              
              </div><!--col-md-12-->
              </div><!--row-->              
              
                 
              <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Update Entry "  />
         
        </section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
      <?php $this->load->view('components/footer')?>

      
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    
   <?php $this->load->view('components/footer_includes')?> 
   <script>
   function ValidateForm(){
	   var date = document.getElementById("date").value;
	   if(date ==""){
		   alert("Please enter date");
		   document.getElementById("date").focus();
		   return false;
	   }
			var comment = document.getElementById('comment').value;
			if(comment == ""){
				alert(" Comment is Required!");
				document.getElementById('comment').focus();
				return false;
			}	
			var amount = document.getElementById('amount');
			if(amount.value == "" || isNaN(amount.value)){
				alert(" Numaric amount is Required!");
				document.getElementById("amount").value="";
				document.getElementById('amount').focus();
				return false;
			}	
					
				document.forms["add_data"].submit();
		}
        </script>
             
   </body>
</html>
