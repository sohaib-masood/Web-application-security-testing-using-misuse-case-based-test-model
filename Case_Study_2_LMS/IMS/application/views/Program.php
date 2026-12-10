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
             <h3>Add Program</h3
             </div>
              </div>
                </div>
                </section>
        
                <!-- Main content -->
                <section class="content">
                  <div class="box box-primary">
                        <div class="box-header with-border">
                          <h3 class="box-title">Program Details</h3>
                        </div><!-- /.box-header -->
                        <!-- form start -->
      <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('program_detail/create' )?>"  method="post">
        <div class="box-body">
         <div class="form-group" style="width:48%; float:left;">
            <label for="exampleInputEmail1">Program Name<span style="color:red">*</span></label>
            <input type="text" class="form-control" id="name" placeholder="" name="program_name">
          </div>
          <div class="form-group" style="width:48%; float:left; margin-left:20px;">
            <label>Level <span style="color:red">*</span></label>
             <select class="form-control" id='program_level_name' name="program_level" >
              <option value="level">Select Level</option>
              <?php 
              foreach($result_data as $each)
      { 
      ?>
      <option value="<?php echo $each['id']; ?>">
               <?php echo $each['program_level_name']; ?></option>
               <?php
       }
               ?>
               
      </select>
          </div>
          <div class="form-group" style="width:48%; float:left;">
            <label>Affiliation Body<span style="color:red">*</span></label>
            <select class="form-control" id='uni_name' name="affiliative_body" >
             <option value="affiliation">Select University</option>
              <?php 
              foreach($uni_name as $each)
      { 
      ?>
      <option value="<?php echo $each['id']; ?>">
               <?php echo $each['uni_name']; ?></option>
               <?php
       }
               ?>
      </select>
          </div>
          <div class="form-group" style="width:48%; float:left; margin-left:20px;">
            <label>Program Type<span style="color:red">*</span></label>
            <select class="form-control" id='program_type' name="program_type" >
             <option value="program">Select Program Type</option>
              <?php 
              foreach($program_type as $each)
      { 
      ?>
      <option value="<?php echo $each['id']; ?>">
               <?php echo $each['program_name']; ?></option>
               <?php
       }
               ?>
      </select>
          </div>
         </div>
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
              <select class="form-control" id='income_head_' name="income_head_id_" >
             <option value="SelectVal"> Select Program Head</option>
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
               <select class="form-control" id='payment_' name="payment_period_in_month_" >
             <option value="pay">Select Payment Period</option>
              <?php 
              foreach($payment as $each)
      { 
      ?>
      <option value="<?php echo $each['id']; ?>">
               <?php echo $each['payment_period_in_month']." ".'Month'; ?></option>';
               <?php
       }
               ?>
      </select>
            </td>
            <td>
              <input type="text" class="form-control" name="amount_per_period_" placeholder="" size="10" id="amount_">
            </td>
            <td>
              <select class="form-control" name="fee_due_after_months_" id="fee_due_">
                  <option value="fee"> Select Duration</option>
                  <option>1  </option>
                  <option>2  </option>
                  <option>3  </option>
                  <option>4  </option>  
                  <option>5  </option>
                  <option>6  </option>
                  <option>7 </option>
                  <option>8  </option>
                  <option>9  </option>
                  <option>10  </option>
                  <option>11  </option>
                  <option>12  </option>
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
		cell2.innerHTML = "<input type='text' class='form-control' name='amount_per_period_" + count + "' placeholder='' size='10' id='amount_" + count + "'>";
		cell3.innerHTML = "<select class='form-control' id='fee_due_" + count + "'  name= 'fee_due_after_months_" + count + "'><option value=fee>Select Duration</option><option>1 </option><option>2 </option><option>3 </option><option>4 </option><option>5 </option><option>6 </option><option>7 </option><option>8 </option><option>9 </option><option>10</option><option>11</option><option>12</option></select>";
		}
	 	function ValidateForm(){
			var name = document.getElementById('name').value;
			if(name == ""){
				alert(" Name Is Required!");
				document.getElementById('name').focus();
				return false;
			}
			var program_level_name = document.getElementById("program_level_name");
			var selectedValue = program_level_name.options[program_level_name.selectedIndex].value;
    			if (selectedValue == "level")
   					{
   					 alert("Please Sselect Program Level");
					 program_level_name.focus();
					 return false;
   						}
			var uni_name = document.getElementById("uni_name");
			var selectedValue = uni_name.options[uni_name.selectedIndex].value;
    			if (selectedValue == "affiliation")
   					{
   					 alert("Please Sselect Affiliative Body");
					 uni_name.focus();
					 return false;
   						}
			var program_type = document.getElementById("program_type");
			var selectedValue = program_type.options[program_type.selectedIndex].value;
    			if (selectedValue == "program")
   					{
   					 alert("Please Sselect Program Type");
					 program_type.focus();
					 return false;
   						}
			var count = document.getElementById('count').value;
			//alert(count);
			
			var income_head_ = document.getElementById("income_head_" + count);
			var selectedValue = income_head_.options[income_head_.selectedIndex].value;
    			if (selectedValue == "SelectVal")
   					{
   					 alert("Please Select Income Head");
					 income_head_.focus();
					 return false;
   						}
				 var payment_ = document.getElementById("payment_" + count);
				 var selectedValue = payment_.options[payment_.selectedIndex].value;
    			if (selectedValue == "pay")
   					{
   					 alert("Please Select Payment Period");
					 payment_.focus();
					 return false;
   						}		
				var amount_ = document.getElementById('amount_'+ count).value;
				if(amount_ == "" || isNaN(amount_)){
					alert(" Amount Per Period Should Be Filled With Numaric Value(s)!");
					document.getElementById('amount_' + count).focus();
				return false;
			}		
				var fee_due_ = document.getElementById("fee_due_" + count);
				 var selectedValue = fee_due_.options[fee_due_.selectedIndex].value;
    			if (selectedValue == "fee")
   					{
   					 alert("Please Spacify Fee Pay Duraion");
					 fee_due_.focus();
					 return false;
   						}	
					
				document.forms["add_data"].submit();
		}
		</script>
        </script>
</body>
</html>
