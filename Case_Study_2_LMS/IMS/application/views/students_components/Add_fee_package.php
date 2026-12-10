<!DOCTYPE html>
<html>
  <head>
    <title>Fee Package | COMAND</title>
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
	.correct_box{
		width:100%;
		height:33px;
	}
	.delete-column{
		text-align:center;
	}
	.c{
		font-size:20px;
		color:#C00;
		padding:10px;
		cursor:pointer;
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
		$info_msg = $this->session->flashdata('info_msg');  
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
                </section>
      
        <!-- Main content -->
        <section class="content">
        	 <form role="form" name="add_data" id="add_data"   method="post" action="<?php echo basic_url('student/addFeePackage');?>">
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
                      <span id="student_name"><?php echo $student_details[0]->student_full_name;?></span>
                    </div>
                    <div class="form-group">
                      <label>College Roll No:</label>				 		
                      <span ><?php echo $student_details[0]->college_roll_number;?></span>
                    </div>
                    <div class="form-group">
                      <label>Program:</label>                      
                      <span><?php echo $student_details[0]->program_name;?></span>
                    </div>
                    </div><!--col-md-6-->
                    
                    <div class="col-md-6">
                    
                    
                    
                    <div class="form-group">
                      <label>Session:</label>
                      <span><?php echo $student_details[0]->session_name;?></span>
                    </div>
                    <div class="form-group">
                      <label>Affiliative Body:</label>                      
                      <span><?php echo $student_details[0]->university_name;?></span>
                    </div>
                    <div class="form-group" style="width:48%; float:left;">
               
          			<label>Student Id:</label>                
                      <span><?php echo $student_details[0]->id;?></span>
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
                  <h3 class="box-title">Income Details</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                	<?php 
						$disabled = "";
						if($is_student_updatable > 0) $disabled = "disabled"; ?>
                     <table class="table table-bordered" id="tbrow">
                    <tbody><tr class="odd">
                     <th>Program Type Component<span style="color:red">*</span></th>
                      <th>Income Head<span style="color:red">*</span></th>
                      <th>Payment Period<span style="color:red">*</span></th>
                      <th>Amount/Period<span style="color:red">*</span></th>
                      <th>Fee Due After Month(s)<span style="color:red">*</span></th>
                      <th>Delete Row</th>
                    </tr>
                    <?php 
						$counter = 0;
						foreach($fee_structure as $single_fee_row){
							$counter++;
					?>
                    	<tr id="row_<?php echo $counter;?>">
                        	<td>
                       <select <?php echo $disabled; ?> class="form-control" id='program_type_components_id_<?php echo $counter;?>' name="program_type_components_id_<?php echo $counter;?>" >
            		<option>Select Program Type Component</option>
              <?php 
              foreach($program_type_components as $single_program){
				  $selected = "";
				  if($single_fee_row->program_type_components_id == $single_program->program_type_component_id)
				  $selected = "selected";
			  ?>
			  <option <?php echo $selected; ?> value="<?php echo $single_program->program_type_component_id; ?>"> <?php echo $single_program->program_type_part_name; ?></option>
					  
					   <?php
			   }
					   ?>
			  </select>
              </td>
              <td>
                                <select <?php echo $disabled; ?> class="form-control" id='income_head_<?php echo $counter;?>' name="income_head_id_<?php echo $counter;?>" >
                                	<option>Select Income Head</option>
									<?php
										foreach($income_head as $single_income_head){
											$selected = "";
											if($single_fee_row->income_head_id == $single_income_head['id'])
												$selected = "selected";
									?>
                                    		<option <?php echo $selected; ?> value="<?php echo $single_income_head['id']; ?>"><?php echo $single_income_head['name']; ?></option>
                                    <?php
										}
									?>                                            
                                </select>
							</td>
                            <td>
                         		<select <?php echo $disabled; ?> class="form-control" id='payment_<?php echo $counter;?>' name="payment_period_in_month_<?php echo $counter;?>" >
                                	<option>Select Payment Period</option>
                                    <?php
										foreach($payment as $single_period){
											$selected = "";
											if($single_fee_row->payment_period_id == $single_period['id'])
												$selected = "selected";
									?>
                                    		<option <?php echo $selected; ?> value="<?php echo $single_period['id']; ?>"><?php echo $single_period['title']; ?></option>
                                    <?php
										}
									?>
                                </select>
							</td>
                            <td>
                            	<input <?php echo $disabled; ?> type="text" class="correct_box form-control" value="<?php echo $single_fee_row->amount_period; ?>" name="amount_period_<?php echo $counter;?>" id="amount_<?php echo $counter;?>"/>
                            </td>
                            <td>
                           		<select <?php echo $disabled; ?> class="form-control" name="fee_due_after_months_<?php echo $counter;?>" id="fee_due_<?php echo $counter;?>">
                                	<option>Select Duration</option>
                                    <?php
										foreach($fee_due_after as $single_due){
											$selected = "";
											if($single_fee_row->fee_due_after_id == $single_due['id'])
												$selected = "selected";
									?>
                                    		<option <?php echo $selected; ?> value="<?php echo $single_due['id']; ?>"><?php echo $single_due['fee_due_after']; ?></option>
                                    <?php
										}
									?>
                                </select>
                            </td>
                            <?php if ($is_student_updatable == 0){ ?>
                            <td class="delete-column">
								<?php if($counter > 1){ ?>                            	
                                    <i onClick="deleteRow(this);" class="fa fa-times c" id="deleterow_<?php echo $counter; ?>"></i>
                                <?php } ?>
                        	</td>
                            <?php } ?>
                        </tr>
                    <?php
						}
					?>
                  </tbody></table><br>
                  <input type="hidden" id="count" value="<?php echo $counter; ?>"  name="count"/>
                  <input type="hidden" id="total_count" value="<?php echo $counter; ?>"  name="total_count"/>
                  <input type="hidden" id="student_id" name="student_id" value="<?php echo $student_id; ?>" >
                   <div class="box-footer">
                    <button type="button" class="btn btn-primary" style="float:right; background:#3c763d;" onClick="addNewRow();">Add New Income Head</button>
                  	</div>
               </div><!-- /.box-body -->
               </form>
              <?php
			  	$button_value = "Add Fee Structure";
				if(isset($is_update) && $is_update){
					$button_value = "Update Fee Structure";
				}
			  ?>
              <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="<?php echo $button_value;?>"  />
            
       		</section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
     <?php $this->load->view('components/footer')?>
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
   <?php $this->load->view('components/footer_includes')?>
    <script>
	function addNewRow(){
		var table = document.getElementById("tbrow");
		var count = document.getElementById('count').value;
		count ++;
		document.getElementById('count').value = count;
		document.getElementById('total_count').value = parseInt(document.getElementById('total_count').value) + 1;
		var total_count = document.getElementById('total_count').value;
		var row = table.insertRow (count);
		row.setAttribute("id", "row_" + total_count);
		var cell = row.insertCell (0);
		var cell1 = row.insertCell (1);
		var cell2 = row.insertCell (2);
		var cell3 = row.insertCell (3);
		var cell4 = row.insertCell (4)
		var cell5 = row.insertCell (5);
		var first_cell = "<select class='form-control' id='program_type_components_id_" + total_count + "' name='program_type_components_id_" + total_count +"' ><option value=SelectVal>Select Program Type Component</option><?php foreach($program_type_components as $single_program){ ?><option value=" + "<?php echo $single_program->program_type_component_id; ?>" + "><?php echo $single_program->program_type_part_name; ?></option><?php } ?></select>";
		cell.innerHTML = first_cell;
		var second_cell = "<select class='form-control' id='income_head_" + total_count + "' name='income_head_id_" + total_count +"' ><option value=SelectVal>Select Income Head</option><?php foreach($income_head as $each){ ?><option value=" + "<?php echo $each['id']; ?>" + "><?php echo $each['name']; ?></option><?php } ?></select>";
		cell1.innerHTML = second_cell;
		var third_cell = "<select class='form-control' id='payment_" + total_count + "' name='payment_period_in_month_" + total_count + "' ><option value=pay>Select Payment Period</option><?php foreach($payment as $each){ ?><option value=" + "<?php echo $each['id']; ?>" + "><?php echo $each['title']; ?></option>;<?php } ?></select>";
		cell2.innerHTML = third_cell;
		 cell3.innerHTML = "<input type='text' class='form-control' name='amount_period_" + total_count + "' placeholder='' size='10' id='amount_" + total_count + "'>";
		
		 cell4.innerHTML = "<select class='form-control' id='fee_due_" + total_count + "'  name='fee_due_after_months_" + total_count +"' ><option>Select Duration</option><?php foreach($fee_due_after as $single_due){ ?><option value=" + "<?php echo $single_due['id']; ?>" + "><?php echo $single_due['fee_due_after']; ?></option><?php } ?></select>";
		
		cell5.innerHTML = '<i onClick="deleteRow(this);" class="fa fa-times c" id="deleterow_' + total_count + '"></i>';
		cell5.className  = 'delete-column';
	}
	 	function ValidateForm(){
			var count = document.getElementById('total_count').value;
			//alert(count);
			for(var i = 1; i <= count; i++){				
				if(document.getElementById('row_' + i) == null){
					continue;
				}
				if($('#program_type_components_id_' + i).prop('disabled')){
					$("#program_type_components_id_" + i).removeAttr('disabled');
					$("#income_head_" + i).removeAttr('disabled');
					$("#payment_" + i).removeAttr('disabled');
					$('#amount_'+ i).removeAttr('disabled');
					$("#fee_due_" + i).removeAttr('disabled');
					continue;
				}
				var program_type_components_id_ = document.getElementById("program_type_components_id_" + i);
				if (program_type_components_id_.selectedIndex == 0){
					alert("Please select program type part ");
					program_type_components_id_.focus();
					return false;
				}
				var income_head_ = document.getElementById("income_head_" + i);
				if (income_head_.selectedIndex == 0){
					alert("Please select Income Head ");
					income_head_.focus();
					return false;
				}
				var payment_ = document.getElementById("payment_" + i);
				if (payment_.selectedIndex == 0){
					alert("Please select Payment Period");
					payment_.focus();
					return false;
				}		
				var amount_ = document.getElementById('amount_'+ i).value;
				if(amount_ == "" || isNaN(amount_)){
					alert(" Amount Per Period Should Be Filled With Numaric Value(s)!");
					document.getElementById('amount_'+ i).focus();
					return false;
				}		
				var fee_due_ = document.getElementById("fee_due_" + i);
				if (fee_due_.selectedIndex == 0){
					alert("Please spacify fee pay duraion");
					fee_due_.focus();
					return false;
				}
			}
			document.forms["add_data"].submit();
		}
		function deleteRow(elem){
			var elem_id = elem.id;			
			row_number = elem_id.split("_");			
			row_number = row_number[1];				
			document.getElementById("row_"+row_number).remove();
			document.getElementById('count').value -= 1;
		}
		</script>
        
  </body>
</html>
