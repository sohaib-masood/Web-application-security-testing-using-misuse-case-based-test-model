<!DOCTYPE html>
<html>
  <head>
   
    <title>Receive Fee | COMAND</title>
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
    <div class="wrapper">
       <?php $this->load->view('components/top-bar');?>
      
      
      
      
      
     <!-- Left side column. contains the logo and sidebar -->
       <?php $this->load->view('components/left-panel');?>
      
      
      
      
      
      
      <div class="content-wrapper">
        
        <section class="content-header">
         <div class="row">
        	<div class="col-md-12">
            	<div class="heading">
            		<h3>Receive Fee</h3>
                </div>
            </div>
        </div>
        </section>

        <!-- Main content -->
        <section class="content">
        <?php
			$error_msg = $this->session->flashdata('error_msg'); 
			$success_msg = $this->session->flashdata('success_msg');
			$info_msg =  $this->session->flashdata('info_msg');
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
			if(!empty($error_msg)){
			?>
             <div class="row">
            	<div class="col-md-12">
                    <div class="alert alert-danger alert-dismissable">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4>	<i class="icon fa fa-info"></i> Problem!</h4>
                        <?php echo $error_msg; ?>
                    </div>
                </div>
            </div>
            <?php
			}
			?>
             <?php
			if(!empty($info_msg)){
			?>
			<div class="row">
				<div class="col-md-12">
					<div class="alert alert-warning alert-dismissable">
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
						<h4>	<i class="icon fa fa-info"></i> Info!</h4>
						<?php echo $info_msg; ?>
					</div>
				</div>
			</div>
			<?php
			}
			?>
        <div class="row">
        <div class="col-md-12">
          <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Student Information</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                  <div class="box-body">
                    
                    <div class="col-md-6">
                  
                  	<div class="form-group">
                      <label for="exampleInputEmail1">Student Id:</label>
                      <span><?php echo $student_detail[0]->id?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Student Roll No #:</label>
                      <span><?php echo $student_detail[0]->college_roll_number?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Student Name:</label>
                      <span><?php echo $student_detail[0]->student_full_name?></span>
                    </div>
                    
                    </div><!--col-md-6-->
                    
                    <div class="col-md-6">
                    
                    
                    
                    <div class="form-group">
                      <label>Program:</label>
                      <span><?php echo $student_detail[0]->program_name?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Session:</label>
                      <span><?php echo $student_detail[0]->session_name?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Affiliate Body:</label>
                      <span><?php echo $student_detail[0]->university_name?></span>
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
                  <h3 class="box-title">Fee Details</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
               
                                
                                  
                  <form role="form" name="add_data" id="add_data"  method="post" action="<?php echo basic_url('student/voucherInfo' )?>">


					<div class="form-group" style="width:32.333%; padding-left:10px;">
                        <label>Date: </label>
                        <div class="input-group">
                          <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div>
                          <input readonly type="date" name="date" class="form-control" value="<?php echo date('Y-m-d');?>">
                        </div><!-- /.input group -->
					</div>

                  <div class="box-body">
                  
                  <table class="table table-bordered" id="tbrow">
                    <tr>
                    	<th>Income Head <span style="color:red">*</span></th>
                        <th>Pending Amount</th>
                        <th>Amount Received<span style="color:red">*</span></th>
                    </tr>
                    <?php 
					$counter=1;
                                foreach($fee_record as $each){ 
									
									
                                ?>
                    <tr>
                      <td width="33%">
                      		
                    		<select class="form-control" id='income_head_name_<?php echo $counter; ?>' name="income_head_name_<?php echo $counter; ?>">
                            
                                <option  value="<?php echo $each['income_head_id']; ?>">
                                       <?php echo $each['income_head_name']; ?></option>
                                    
                                      
                    		</select>
                       </td>
                       <td width="33%">
                      		
                    		<input type="text" class="form-control" id='amount_pending_<?php echo $counter; ?>' name="amount_pending_<?php echo $counter; ?>" value="<?php echo $each['total_amount_pending'];?>" size="10" readonly>
                    	</td>
                   
                    
                    	<td width="33%">
                        	
                    		<input type="text" class="form-control" name="amount_received_<?php echo $counter;?>" placeholder=""  id="amount_received_<?php echo $counter;?>" size="10" value="<?php echo 0?>" >
                        </td>
                    </tr>
                    
                     <?php
					 $counter++;
					}
								
			?>
                  </table>   
                   <input type="hidden" id="counter" value="<?php echo $counter;?>"  name="counter"/>
                  
                   <input type="hidden" name="counter_original" id="counter_original" value="<?php echo $counter - 1; ?>"/>
                    
     
                  <div class="box-footer">
                  	<div style="float:left; width:32.33%;margin-top:10px;">
                  		<label for="Amount/Period">Discount</label>
                    	<input type="text" class="form-control" id="discount" name="discount" value="0" placeholder="" size="10">
                    </div>
<button type="button" class="btn btn-primary" style="float:right; background:#3c763d; margin-top:20px;" onClick="addNewRow();">Add New Income Head</button>
                  </div>
                   
                  
                  
                  </div><!-- /.box-body -->
                  
                  

                  
                
              </div>
                            
              
              <!--text area-->
              <div class="form-group">
              	<label>Comments</label>
                <textarea  class="form-control" rows="3" placeholder="Enter ..." name="comments"></textarea>
              </div>
              <!--end of text area-->
              
              </div><!--col-md-12-->
              </div><!--row--> 
              <input type="hidden" name="student_id" value="<?php echo $student_detail[0]->id?>">             
              <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Save & Generate Voucher "  />
              <button type="reset" class="btn btn-primary">Reset</button>
           </form>
         
        </section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
      <?php $this->load->view('components/footer'); ?>

      
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    <?php $this->load->view('components/footer_includes'); ?>
    <script type="text/javascript">
		function addNewRow(){
			
			//alert("here");
			//return false;
			var table = document.getElementById("tbrow");
			var counter = document.getElementById('counter').value;
			
			//return false;
			var row = table.insertRow (counter);
			var row=table.insertRow(counter);
			//alert(counter);
			var cell = row.insertCell (0);
			var cell1 = row.insertCell (1);
			var cell2 = row.insertCell (2);
			//alert(counter);
			
			var first_cell = "<select class='form-control' id='income_head_name_" + counter + "' name='income_head_name_" + counter +"' ><option value='SelectVal'>Select Income Head</option><?php foreach($incomeHeads as $each){ ?><option value=" + "<?php echo $each['id']; ?>" + "><?php echo $each['name']; ?></option><?php } ?></select>";
			cell.innerHTML = first_cell;
			var second_cell = "<input type='text' class='form-control' value='0' id='amount_pending_" + counter + "' name='amount_pending_" + counter + "' placeholder='0' readonly size='10' >";
			cell1.innerHTML = second_cell;
			cell2.innerHTML = "<input type='text' class='form-control' value='0' id='amount_received_" + counter + "' name='amount_received_" + counter + "'  size='10'>";
			counter++;
			document.getElementById('counter').value = counter;
		}
		function ValidateForm(){
						
			counter=document.getElementById('counter').value ;	
			counter_original=document.getElementById('counter_original').value ;	
					
			for(var j = 1; j < counter; j++){
				var identifier;
				identifier = j;
				var income_head_name_ = document.getElementById('income_head_name_'+ identifier);
				var selectedValue = income_head_name_.options[income_head_name_.selectedIndex].value;
				if(selectedValue == "SelectVal"){
					alert("Please select income head !!!");
					income_head_name_.focus();
					return false;
				}
				var amount_received_ = document.getElementById('amount_received_'+ identifier);
				var amount_pending = document.getElementById('amount_pending_' + identifier);
				
				amount_received_value = parseInt(amount_received_.value);
				amount_pending_value = parseInt(amount_pending.value);
								
				if(amount_received_value < 0 || isNaN(amount_received_value) || (amount_received_value > amount_pending_value && j <= counter_original)){
					alert("Please enter valid receive amount...");
					document.getElementById('amount_received_'+ identifier).value = '0';
					amount_received_.focus();
					return false;
				}
			}
			
			if(document.getElementById('discount').value == "" || isNaN(parseInt(document.getElementById('discount').value))){
				alert("Discount can only be a number. Enter valid amount!!");
				document.getElementById('discount').focus();
				document.getElementById('discount').value = '0';
				return false;
			}
			document.forms["add_data"].submit();
		}
	</script>

  
  </body>
</html>
