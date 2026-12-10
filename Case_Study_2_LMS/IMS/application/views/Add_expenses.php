<!DOCTYPE html>
<html>
  <head>
    
    <title>Add Expense | COMAND</title>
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
            		<h3>Add Expense</h3>
                </div>
            </div>
        </div>
        </section>

        <!-- Main content -->
        <section class="content">
        <!--row-->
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
         
			<div class="row">
                	<div class="col-md-12">              
              
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Expense Details</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
              
                <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('expenses/create' )?>"  method="post">
                  
                 <div class="box-body">
                  
                  <table id="tbrow" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                      	<th>Date:</th>
                        <th>Expense Head</th>
                        <th>Comment</th>
                        <th>Amount</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                      	<td>
                         <input type="date" class="form-control" name="expense_date" id="date">
                        </td>
                        <td>
                        	<select class="form-control" name="expense_head_id" id="expense_head_id">
                         <option value="selectVal" >Select Expense Head Id</option>
                            <?php 
                        foreach($result_data as $each){ 
						$selected_val = "";
							if($each['id'] == $selected_id){
							$selected_val = 'selected';
						}
				        ?><option <?php echo $selected_val;?> value="<?php echo $each['name']; ?>">
				         <?php echo $each['name']; ?></option>
                         <?php }?>
                    </select>
                        </td>
                        <td>
                        	 <input type="text" class="form-control" id="comment" placeholder="" size="10" name="comment">
                        </td>
                        <td>
                          <input type="email" class="form-control" id="amount" placeholder="" size="10" name="amount">
                        </td>
                        
                      </tr>
                    </tbody>
                    </table>
                    <div class="box-footer">
<button type="button" class="btn btn-primary"  style="float:right; background:#3c763d; margin-top:20px; margin-right:15px;"  onClick="test();">Add New Expense</button>
                  </div>
                    
                  
                  
                  </div>

      <input type="hidden" id="count" value=""  name="count"/>            
                </form>
                 
              </div>
              
              </div><!--col-md-12-->
              </div><!--row-->              
        <input type="button" class="btn btn-primary" onClick="ValidateForm();" value="Add Entry "  />
         
        </section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
      <?php $this->load->view('components/footer')?>

      
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    
   <?php $this->load->view('components/footer_includes')?> 
   <script>
   function test(){
	   //alert("here");
	  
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
		 
		var first_cell ="<input type='date' class='form-control' name='expense_date" + count + "'  id='date" + count + "'>";
		cell.innerHTML = first_cell;
		var second_cell = "<select class='form-control' id='expense_head_id" + count + "' name='expense_head_id" + count + "' ><option value=pay>Select Expense Head Id</option><?php foreach($result_data as $each){ ?><option value=" + "<?php echo $each['id']; ?>" + "><?php echo $each['name']; ?></option>;<?php } ?></select>";
		cell1.innerHTML = second_cell;
		cell2.innerHTML = "<input type='text' class='form-control' name='comment" + count + "' placeholder='' size='10' id='comment" + count + "'>";
		cell3.innerHTML = "<input type='text' class='form-control' name='amount" + count + "' placeholder='' size='10' id='amount" + count + "'>";
		
	}
   
   </script>
   <script>
  
   function ValidateForm(){
	   var count = document.getElementById('count').value;
			//alert(count);
			for(var j = 0; j <= count; j++){
				var identifier;
				if(j == 0){
					identifier = "";
				}
				else{
					identifier = j;
				}
			}
	   var date = document.getElementById('date'+ identifier);
				if(date.value == "" ){
					alert("Enter valid date!");
					date.focus();
					return false;
				}	
		var expense_head_id = document.getElementById("expense_head_id"+ identifier);
				 //var selectedValue = university.options[university.selectedIndex].value;
		if (expense_head_id.selectedIndex == 0)
		{
			 alert("Please select income head id!!!");
			 expense_head_id.focus();
			 return false;
		}
			var comment = document.getElementById('comment'+ identifier);
				if(comment.value == "" ){
					alert("Enter valid comments!");
					comment.focus();
					return false;
				}	
			var amount= document.getElementById('amount'+ identifier);
				if(amount.value == "" || isNaN(amount.value)){
					alert("Numaric amount/period is required!");
					document.getElementById("amount").value="";
					amount.focus();
					return false;
				}	
					
				document.forms["add_data"].submit();
		}
        </script>
             
   </body>
</html>
