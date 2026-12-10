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
        </section>

        <!-- Main content -->
        <section class="content">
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
              
          		<label>Student Id #</label>
          		<input type="text" name="edit_roll_number" class="form-control"placeholder="" size="20" id="edit_roll_number" value="">
        		<div class="form-group" style="width:48%; float:left; margin-left:20px; margin-top:22px;">
            		<input type="submit"  class="btn btn-primary"  value="Fetch Record" onClick="ValidateForm();">
                     
       			</div>
                </div>
               <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('fee_package/search/');?>"  method="post">
			</div><!-- /.box-body -->
            </div>
            </div>
            </div>  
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
                      <label for="exampleInputEmail1">Student Name:</label>
                      <?php 
				 		$selected_id = "";
                        foreach($result_data as $each){
							$selected_id = $each['student_full_name'];
				?>
                      <span id="student_name"><?php echo $each['student_full_name'];?></span>
                    </div>
                    <?php }?>
                    <div class="form-group">
                      <label>Roll No:</label>
                      <?php 
				 		$selected_id = "";
                        foreach($result_data as $each){
							$selected_id = $each['inter_roll_no'];
				?>
                      <span ><?php echo $each['inter_roll_no'];?></span>
                    </div>
                   <?php }?>
                    <div class="form-group">
                      <label>Program:</label>
                      <?php 
				 		$selected_id = "";
                        foreach($result_data as $each){
							$selected_id = $each['degree'];
				?>
                      <span><?php echo $each['degree'];?></span>
                    </div>
                 <?php }?>
                    </div><!--col-md-6-->
                    
                    <div class="col-md-6">
                    
                    
                    
                    <div class="form-group">
                      <label>Session:</label>
                       <?php 
				 		$selected_id = "";
                        foreach($result_data as $each){
							$selected_id = $each['session'];
				?>
                      <span><?php echo $each['session'];?></span>
                    </div>
                 <?php }?>
                    <div class="form-group">
                      <label>Affiliate Body:</label>
                       <?php 
				 		$selected_id = "";
                        foreach($result_data as $each){
							$selected_id = $each['university'];
				?>
                      <span><?php echo $each['university'];?></span>
                    </div>
                <?php }?>
                    </div><!--col-md-6-->
                    
                    
                  
                  
                  </div><!-- /.box-body -->

                  
                
              </div>
              
              </div><!--col-md-12-->
              </div><!--row-->
              
              
              
			<div class="row">
                	<div class="col-md-12">              
              
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Income Details</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                
                     <table class="table table-bordered" id="tbrow">
                    <tbody><tr class="odd">
                      <th>Income Head<span style="color:red">*</span></th>
                      <th>Payment Period<span style="color:red">*</span></th>
                      <th>Amount/Period<span style="color:red">*</span></th>
                      <th>Fee Due After Month(s)<span style="color:red">*</span></th>
                    </tr>
                 
                    <tr>
                      <td>
                        <select class="form-control" id='income_head_' name="income_head_id" >
                 
						<?php 
                        foreach($income_head as $each)
                { 
						$selected_val = "";
						if($each['id'] == $selected_id){
							$selected_val = 'selected';
						}
				        ?><option <?php echo $selected_val;?> value="<?php echo $each['id']; ?>">
				         <?php echo $each['name']; ?></option>
                         <?php
				}
                         ?>
				</select>
                      </td>
                      <td>
                         <select class="form-control" id='payment_' name="payment_period_in_month"  >
                       <?php 
                        foreach($payment as $each)
                { 
						$selected_val = "";
						if($each['id'] == $selected_id){
							$selected_val = 'selected';
						}
				        ?><option <?php echo $selected_val;?> value="<?php echo $each['id']; ?>">
				        <?php echo $each['payment_period_in_month']." ".'Month'; ?></option>
                         <?php
				}
                         ?>
				</select>
                      </td>
                      <td>
                      <?php 
				 		$selected_id = "";
                        foreach($amount as $each){
							$selected_id = $each['amount_period'];
						}
				?>
					<input type="text" value="<?php echo $each['amount_period']; ?>" name="amount_period"/>
					
					
                      </td>
                     
                      <td>
                        <select class="form-control" name="fee_due_after_months" id="fee_due_">
                        	<?php 
                        foreach($amount as $each)
                { 
						$selected_val = "";
						if($each['id'] == $selected_id){
							$selected_val = 'selected';
						}
				        ?><option <?php echo $selected_val;?> value="<?php echo $each['id']; ?>">
				        <?php echo $each['fee_due_after_months']." ".'Month'; ?></option>
                         <?php
				}
                         ?>
                        </select>
                      </td>
                      
                    </tr>
                    
                    
                  </tbody></table><br>
                  <input type="hidden" id="count" value=""  name="count"/>
                   <div class="box-footer">
                    <button type="button" class="btn btn-primary" style="float:right; background:#3c763d;" onClick="test();">Add New Income Head</button>
                  	</div>
               </div><!-- /.box-body -->
               </form>
              
              <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Add Program "  />
            
       		</section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
     <?php $this->load->view('components/footer')?>
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
   <?php $this->load->view('components/footer_includes')?>
    <script>
	function test(){
		var table = document.getElementById("tbrow");
		var count = document.getElementById('count').value;
		count ++;
		document.getElementById('count').value = count;
		//alert(count);
		var row = table.insertRow (count + 1);
		var cell = row.insertCell (0);
		var cell1 = row.insertCell (1);
		var cell2 = row.insertCell (2);
		var cell3 = row.insertCell (3);
		var first_cell = "<select class='form-control' id='income_head_" + count + "' name='income_head_id_" + count +"' ><option value=SelectVal>Select Income Head</option><?php foreach($income_head as $each){ ?><option value=" + "<?php echo $each['id']; ?>" + "><?php echo $each['name']; ?></option><?php } ?></select>";
		cell.innerHTML = first_cell;
		var second_cell = "<select class='form-control' id='payment_" + count + "' name='payment_period_in_month_" + count + "' ><option value=pay>Select Payment Period</option><?php foreach($payment as $each){ ?><option value=" + "<?php echo $each['id']." ".'Month'; ?>" + "><?php echo $each['payment_period_in_month']." ".'Month'; ?></option>;<?php } ?></select>";
		cell1.innerHTML = second_cell;
		cell2.innerHTML = "<input type='text' class='form-control' name='amount_period_" + count + "' placeholder='' size='10' id='amount_" + count + "'>";
		cell3.innerHTML = "<select class='form-control' id='fee_due_" + count + "'  name= 'fee_due_after_" + count + "'><option value=fee>Select Duration</option><option>1 </option><option>2 </option><option>3 </option><option>4 </option><option>5 </option><option>6 </option><option>7 </option><option>8 </option><option>9 </option><option>10</option><option>11 </option><option>12</option></select>";
		}
	 	function ValidateForm(){
			
			var count = document.getElementById('count').value;
			var income_head_ = document.getElementById("income_head_" + count);
			var selectedValue = income_head_.options[income_head_.selectedIndex].value;
    			if (selectedValue == "SelectVal"){
					alert("Please select Income Head");
					 income_head_.focus();
					 return false;
   						}
				 var payment_ = document.getElementById("payment_" + count);
				 var selectedValue = payment_.options[payment_.selectedIndex].value;
    				if (selectedValue == "pay"){
   					 alert("Please select Payment Period");
					 payment_.focus();
					 return false;
   						}		
				var amount_ = document.getElementById('amount_'+ count).value;
					if(amount_ == "" || isNaN(amount_)){
						alert(" Amount Per Period Should Be Filled With Numaric Value(s)!");
					 	document.getElementById('amount_'+ count).focus();
						return false;
			}		
				var fee_due_ = document.getElementById("fee_due_" + count);
				 var selectedValue = fee_due_.options[fee_due_.selectedIndex].value;
    				if (selectedValue == "fee"){
   					 alert("Please spacify fee pay duraion");
					 fee_due_.focus();
					 return false;
   						}	
						
					
				document.forms["add_data"].submit();
		}
		 </script>
  </body>
</html>
