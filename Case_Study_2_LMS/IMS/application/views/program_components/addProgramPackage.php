<!DOCTYPE html>
<html>
  <head>
   <title>Program | COMAND</title>
   <?php $this->load->view('components/header_includes')?>
    <style>
	.content{
		width:100%;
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
  <div class="success" align="center">
  <?php 
      echo "<p>". $this->session->flashdata('success_msg') . "</p>";
  ?>
     </div>
     <div class="row">
        <div class="col-md-12">
          <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Program Information</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form role="form">
                  <div class="box-body">
                    
                    <div class="col-md-6">
                  
                  	<div class="form-group">
                      <label for="exampleInputEmail1">Program Name:</label>
                      <span><?php echo $program_details[0]->program_name; ?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Affiliation Body:</label>
                      <span><?php echo $program_details[0]->university_name; ?></span>
                    </div>
                    
                    </div><!--col-md-6-->
                    
                    <div class="col-md-6">
                    
                    
                    
                    <div class="form-group">
                      <label>Level:</label>
                      <span><?php echo $program_details[0]->program_level; ?></span>
                    </div>
                    
                    <div class="form-group">
                      <label>Program Type:</label>
                      <span><?php echo $program_details[0]->program_type; ?></span>
                    </div>
                    
                    </div><!--col-md-6-->
                    
                    
                  
                  
                  </div><!-- /.box-body -->

                  
                </form>
              </div>
              
              </div><!--col-md-12-->
              </div><!--row-->
        <div class="row">
        <div class="col-md-12">
        <div class="heading">
            
             </div>
              </div>
                </div>
                </section>
        
                <!-- Main content -->
                <section class="content">
                  <div class="box box-primary">
                        <!-- /.box-header -->
                        <!-- form start -->
      <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('program_detail/createProgramFeeStructure')?>"  method="post">
        
         <div class="box-header with-border">
        <h3 class="box-title">Income Details</h3>
      </div><!-- /.box-header -->
      <!-- form start -->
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
		  		$row_counter = 0;	
				$flag = false;	  	
		  		foreach($program_prev_fee_structure as $single_prev_fee){
					$flag = true;
					$row_counter++;
		  ?>
          			<tr id="row_<?php echo $row_counter; ?>">
                    	<td>
                         	<select class="form-control" id='program_type_components_id_<?php echo $row_counter; ?>' name="program_type_components_id_<?php echo $row_counter; ?>" >
                        	<option value="SelectVal">Select Program Type Component</option>
							<?php 
								$selected_value = $single_prev_fee->program_type_components_id;
								foreach($program_type_components as $single_program)
	                            { 
									$selected = "";
									if($single_program->program_type_component_id == $selected_value){
										$selected = "selected";
									}
                            ?>
    		                        <option <?php echo $selected; ?>  value="<?php echo $single_program->program_type_component_id; ?>">
                                   		<?php echo $single_program->program_type_part_name; ?>
                                   	</option>
                                   <?php
                            	}
                            ?>
                          </select>
                        </td>
                        
                         <td>
                         	<select class="form-control" id='income_head_<?php echo $row_counter; ?>' name="income_head_id_<?php echo $row_counter; ?>" >
                         		<option value="SelectVal"> Select Income Head</option>
								<?php 
								$selected_value = $single_prev_fee->income_head_id;
								foreach($income_head as $each){ 
									$selected = "";
									if($each['id'] == $selected_value){
										$selected = "selected";
									}
								?>
									<option <?php echo $selected; ?> value="<?php echo $each['id']; ?>">
										<?php echo $each['name']; ?>
                                    </option>
									   <?php
								}
									   ?>
							</select>
                        </td>
                        <td>
							<select class="form-control" id='payment_<?php echo $row_counter; ?>' name="payment_period_in_month_<?php echo $row_counter; ?>" >
							<option value="pay">Select Payment Period</option>
							<?php 
							$selected_value = $single_prev_fee->payment_period_id;
                            foreach($payment as $each){ 
								$selected = "";
								if($each['id'] == $selected_value){
										$selected = "selected";
								}
                            ?>
								<option <?php echo $selected; ?> value="<?php echo $each['id']; ?>">
									<?php echo $each['title']; ?>
                                </option>
                               <?php
                               }
                               ?>
							</select>
						</td>
                        <td>
							<input type="text" class="form-control" name="amount_per_period_<?php echo $row_counter; ?>" value="<?php echo $single_prev_fee->amount_period; ?>" placeholder="" size="10" id="amount_<?php echo $row_counter; ?>">
                        </td>
                        <td>
						<select class="form-control" name="fee_due_after_months_<?php echo $row_counter; ?>" id="fee_due_<?php echo $row_counter; ?>">
							<option>Select Duration</option>
							<?php
								$selected_value = $single_prev_fee->fee_due_after_id;
                                foreach($fee_due_after as $single){									
									$selected = "";
									if($single['id'] == $selected_value){
											$selected = "selected";
									}		
                            ?>
                                    <option <?php echo $selected; ?> value="<?php echo $single['id']; ?>"><?php echo $single['fee_due_after']; ?></option>
                            <?php
                                }
                            ?>
						</select>
                        </td>
                        <td class="delete-column">
								<?php if($row_counter > 1){ ?>                            	
                                    <i onClick="deleteRow(this);" class="fa fa-times c" id="deleterow_<?php echo $row_counter; ?>"></i>
                                <?php } ?>
                        </td>
                    </tr>                    
          <?php		  			
				}
				if($row_counter == 0){
			?>
            		<input type="hidden" name="is_update" id="is_update" value="false" />
            <?php
				}
				else{
			?>
            		<input type="hidden" name="is_update" id="is_update" value="true" />
            <?php
				}
				if($row_counter == 0){
			?>
            		
            <?php
					$row_counter++;
			?>
            		<tr id="row_<?php echo $row_counter; ?>">
                      <td>
                          <select class="form-control" id='program_type_components_id_<?php echo $row_counter; ?>' name="program_type_components_id_<?php echo $row_counter; ?>" >
                         <option value="SelectVal">Select Program Type Component</option>
                          <?php 
                          foreach($program_type_components as $single_program)
                          { 
                          ?>
                          <option value="<?php echo $single_program->program_type_component_id; ?>">
                                   <?php echo $single_program->program_type_part_name; ?></option>
                                   <?php
                           }
                                   ?>
                          </select>
                        </td>
                        <td>
                          <select class="form-control" id='income_head_<?php echo $row_counter; ?>' name="income_head_id_<?php echo $row_counter; ?>" >
                         <option value="SelectVal"> Select Income Head</option>
                          <?php 
                          foreach($income_head as $each)
                          { 
                          ?>
                          <option value="<?php echo $each['id']; ?>">
                                   <?php echo $each['name']; ?></option>
                                   <?php
                           }
                                   ?>
                          </select>
                        </td>
                        <td>
                           <select class="form-control" id='payment_<?php echo $row_counter; ?>' name="payment_period_in_month_<?php echo $row_counter; ?>" >
                         <option value="pay">Select Payment Period</option>
                          <?php 
                          foreach($payment as $each)
                          { 
                          ?>
                          <option value="<?php echo $each['id']; ?>">
                                   <?php echo $each['title']; ?></option>
                                   <?php
                           }
                           ?>
                  </select>
                        </td>
                        <td>
                          <input type="text" class="form-control" name="amount_per_period_<?php echo $row_counter; ?>" placeholder="" size="10" id="amount_<?php echo $row_counter; ?>">
                        </td>
                        <td>
                          <select class="form-control" name="fee_due_after_months_<?php echo $row_counter; ?>" id="fee_due_<?php echo $row_counter; ?>">
                              <option>Select Duration</option>
                              <?php
                                    foreach($fee_due_after as $single){
                                ?>
                                        <option value="<?php echo $single['id']; ?>"><?php echo $single['fee_due_after']; ?></option>
                                <?php
                                    }
                              ?>
                          </select>
                        </td>
                        <td class="delete-column">                          	
                        	&nbsp;                              
                        </td>
                        </tr>

            <?php
				}
		  ?>         
          </tbody></table><br>
        <input type="hidden" id="count" value="<?php echo $row_counter; ?>"  name="count"/>
        <input type="hidden" id="total_count" value="<?php echo $row_counter; ?>"  name="total_count"/>
         <input type="hidden" id="programId" name="programId" value="<?php echo $programId; ?>" >
         <div class="box-footer">
         <button type="button" class="btn btn-primary" style="float:right; background:#3c763d;" onClick="addNewRow();">Add New Income Head</button>
          </div>
     </div><!-- /.box-body -->
    </form>
    		<?php 
				$button_text = "Add Program Fee Structure";
				if($flag){
					$button_text = "Update Program Fee Structure";
				}
			?>
             <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="<?php echo $button_text; ?>"  />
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
				var cell4 = row.insertCell (4);	
				var cell5 = row.insertCell (5);		
				cell5.setAttribute("class", "delete-column");	
				var first_cell = "<select class='form-control' id='program_type_components_id_" + total_count + "' name='program_type_components_id_" + total_count +"' ><option value=SelectVal>Select Program Type Component</option><?php foreach($program_type_components as $single_program){ ?><option value=" + "<?php echo $single_program->program_type_component_id; ?>" + "><?php echo $single_program->program_type_part_name; ?></option><?php } ?></select>";
				cell.innerHTML = first_cell;
				var second_cell = "<select class='form-control' id='income_head_" + total_count + "' name='income_head_id_" + total_count +"' ><option value=SelectVal>Select Income Head</option><?php foreach($income_head as $each){ ?><option value=" + "<?php echo $each['id']; ?>" + "><?php echo $each['name']; ?></option><?php } ?></select>";
				cell1.innerHTML = second_cell;
				var third_cell = "<select class='form-control' id='payment_" + total_count + "' name='payment_period_in_month_" + total_count + "' ><option value=pay>Select Payment Period</option><?php foreach($payment as $each){ ?><option value=" + "<?php echo $each['id']; ?>" + "><?php echo $each['title']; ?></option>;<?php } ?></select>";
				cell2.innerHTML = third_cell;
				cell3.innerHTML = "<input type='text' class='form-control' name='amount_per_period_" + total_count + "' placeholder='' size='10' id='amount_" + total_count + "'>";
				cell4.innerHTML = "<select class='form-control' id='fee_due_" + total_count + "'  name='fee_due_after_months_" + total_count +"' ><option>Select Duration</option><?php foreach($fee_due_after as $single){ ?><option value=" + "<?php echo $single['id']; ?>" + "><?php echo $single['fee_due_after']; ?></option><?php } ?></select>";
				cell5.innerHTML = "<i onClick='deleteRow(this);' class='fa fa-times c' id='deleterow_" + total_count + "'></i>";
			}
			function ValidateForm(){
				var count = document.getElementById('total_count').value;
			//alert(count);
			for(var j = 1; j <= count; j++){
				var identifier;
				identifier = j;
				if(document.getElementById('row_' + j) == null){
					//alert(document.getElementById('row_' + j));
					continue;
				}
				var program_type_components_id_ = document.getElementById("program_type_components_id_" + identifier);
				//var selectedValue = income_head_.options[income_head_.selectedIndex].value;
				if (program_type_components_id_.selectedIndex == 0){
					 alert("Please select program type part!!!");
					 program_type_components_id_.focus();
					 return false;
				}
				var income_head_ = document.getElementById("income_head_" + identifier);
				//var selectedValue = income_head_.options[income_head_.selectedIndex].value;
				if (income_head_.selectedIndex == 0){
					 alert("Please select an Income Head!!!");
					 income_head_.focus();
					 return false;
				}
				var payment_ = document.getElementById("payment_" + identifier);				
				if (payment_.selectedIndex == 0){
					 alert("Please select Payment Period!!!");
					 payment_.focus();
					 return false;
				}		
				var amount_ = document.getElementById('amount_'+ identifier);
				if(amount_.value == "" || isNaN(amount_.value)){
					alert("Enter valid amount/period!");
					amount_.focus();
					return false;
				}		
				var fee_due_ = document.getElementById("fee_due_" + identifier);
				if (fee_due_.selectedIndex == 0){
					alert("Please specify due months!!!");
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
