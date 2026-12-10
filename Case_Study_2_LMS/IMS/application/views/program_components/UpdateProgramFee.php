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
      <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('program_detail/updateProgramFeeStructure')?>"  method="post">
        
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
          </tr>
          <tr>
          <td>
              <select class="form-control" id='program_type_components_id_' name="program_type_components_id_" >
              <option value="<?php echo $program_type_components[0]->program_type_component_id;; ?>">
					<?php echo $program_type_components[0]->program_type_part_name; ?>   </option>
					  
			  </select>
            </td>
            <td>
              <select class="form-control" id='income_head_' name="income_head_id_" >
            
			  <option value="<?php echo $income_head[0]['id']; ?>">
					   <?php echo $income_head[0]['name']; ?></option>
					   
			  </select>
            </td>
            <td>
               <select class="form-control" id='payment_' name="payment_period_in_month_" >
             
             
			  <option value="<?php echo $payment[0]['id']; ?>">
					   <?php echo $payment[0]['title']; ?></option>
					  
			  
      </select>
            </td>
            <td>
              <input type="text" class="form-control" name="amount_per_period_" placeholder="" size="10" id="amount_" value=" <?php echo $amount[0]->amount_period;?>">
            </td>
            <td>
              <select class="form-control" name="fee_due_after_months_" id="fee_due_">
                
                  <
                    		<option value="<?php echo $fee_due_after[0]['id']; ?>"><?php echo $fee_due_after[0]['fee_due_after']; ?></option>
                  
              </select>
            </td>
            </tr>
          </tbody></table><br>
        <input type="hidden" id="count" value=""  name="count"/>
         <input type="hidden" id="programId" name="programId" value="<?php foreach($programId as $Single_data){echo $Single_data->id;} ?>" >
         <div class="box-footer">
         <button type="button" class="btn btn-primary" style="float:right; background:#3c763d;" onClick="test();">Add New Income Head</button>
          </div>
     </div><!-- /.box-body -->
    </form>
             <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Update Program Fee Structure "  />
            </section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
     <?php $this->load->view('components/footer')?>
      
      
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
   <?php $this->load->view('components/footer_includes')?>

        <script>
			function test(){
				//alert('here');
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
				var cell4 = row.insertCell (4);
				var first_cell = "<select class='form-control' id='program_type_components_id_" + count + "' name='program_type_components_id_" + count +"' ><option value=SelectVal>Select Program Type Component</option><?php foreach($program_type_components as $single_program){ ?><option value=" + "<?php echo $single_program->program_type_component_id; ?>" + "><?php echo $single_program->program_type_part_name; ?></option><?php } ?></select>";
				cell.innerHTML = first_cell;
				var second_cell = "<select class='form-control' id='income_head_" + count + "' name='income_head_id_" + count +"' ><option value=SelectVal>Select Income Head</option><?php foreach($income_head as $each){ ?><option value=" + "<?php echo $each['id']; ?>" + "><?php echo $each['name']; ?></option><?php } ?></select>";
				cell1.innerHTML = second_cell;
				var third_cell = "<select class='form-control' id='payment_" + count + "' name='payment_period_in_month_" + count + "' ><option value=pay>Select Payment Period</option><?php foreach($payment as $each){ ?><option value=" + "<?php echo $each['id']; ?>" + "><?php echo $each['title']; ?></option>;<?php } ?></select>";
				cell2.innerHTML = third_cell;
				cell3.innerHTML = "<input type='text' class='form-control' name='amount_per_period_" + count + "' placeholder='' size='10' id='amount_" + count + "'>";
				cell4.innerHTML = "<select class='form-control' id='fee_due_" + count + "'  name='fee_due_after_months_" + count +"' ><option>Select Duration</option><?php foreach($fee_due_after as $single){ ?><option value=" + "<?php echo $single['id']; ?>" + "><?php echo $single['fee_due_after']; ?></option><?php } ?></select>";
				
			}
			function ValidateForm(){
				/*var count = document.getElementById('count').value;
			//alert(count);
			for(var j = 0; j <= count; j++){
				var identifier;
				if(j == 0){
					identifier = "";
				}
				else{
					identifier = j;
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
						*/
			document.forms["add_data"].submit();
		}
		</script>
        
</body>
</html>
