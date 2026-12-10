<!DOCTYPE html>
<html>
  <head>
    
    <title>List Expense | COMAND</title>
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
	td img{
		width:90px;
	}
	.a{
		font-size:20px;
		color:blue;
		padding:10px;
	}
	.b{
		font-size:20px;
		color:#060;
		padding:10px;
	}
	.c{
		font-size:20px;
		color:#C00;
		padding:10px;
	}
	.d{
		font-size:20px;
		padding:10px;
		color:#CC0;
	}
	.bg-aqua, .callout.callout-info, .alert-info, .label-info, .modal-info .modal-body {
    	background-color: #ecf0f5 !important;
		border:1px solid #bcc0c4;
	}
	.alert-dismissable .close, .alert-dismissible .close {
    	position: relative;
    	top: -12px;
    	right: -21px;
	}
	#show{
		display:none;
	}
	.one{
		background-color: #ecf0f5 !important;
    	border: 1px solid #bcc0c4;
    	border-radius: 3px;
		padding-right: 35px;
    	padding: 15px;
    	margin-bottom: 20px;
	}
	button.close {
		margin-top:-13px;
	}
    .form-inline .form-group {
		margin-bottom:6px;
	}
	.box-footer {
		border-top:0 !important;
	}
	.dash{
		padding-top:30px;
		width:3% !important;
	}
	@media screen and (min-width: 320px) and (max-width: 1020px) {
		table{
			overflow-x:auto;
			display:block;
		}
	}
	.pagination-centered {
    text-align: center;
}
.pagination {
    margin: 20px 0;
	float:right;
}
.pagination ul {
    display: inline-block;
    margin-bottom: 0;
    margin-left: 0;
    -webkit-border-radius: 4px;
    -moz-border-radius: 4px;
    border-radius: 4px;
    -webkit-box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    -moz-box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}
.pagination ul>li {
    display: inline;
}
.pagination ul > li:first-child > a, .pagination ul > li:first-child > span {
    -webkit-border-bottom-left-radius: 0px;
    border-bottom-left-radius: 0px;
    -webkit-border-top-left-radius: 0px;
    border-top-left-radius: 0px;
    -moz-border-radius-bottomleft: 0px;
    -moz-border-radius-topleft: 0px;
}
.pagination ul>li>a, .pagination ul>li>span {
    float: left;
    padding: 4px 12px;
    line-height: 20px;
    text-decoration: none;
    background-color: #fff;
    border: 1px solid #ddd;
}
.pagination ul>.active>a, .pagination ul>.active>span {
    color: #999;
    cursor: default;
}
.pagination ul>li>a:hover, .pagination ul>li>a:focus, .pagination ul>.active>a, .pagination ul>.active>span {
    background-color: #f5f5f5;
}
.pagination ul>li>a, .pagination ul>li>span {
    float: left;
    padding: 4px 12px;
    line-height: 20px;
    text-decoration: none;
    background-color: #fff;
    border: 1px solid #ddd;
  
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
            		<h3>Expense Information</h3>
                </div>
            </div>
        </div>
        </section>

        <!-- Main content -->
        <section class="content">
        <!--row-->
             <?php
			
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
                  <h3 class="box-title">Filter</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form role="form" name="add_data" id="add_data" action="<?php echo basic_url('expenses/filter' )?>"  method="post" >
                  <div class="box-body">
                    
                  <div class="col-md-3 nopadding">
                  	<label for="Income Head">Select Expense Head</label>
                    <select class="form-control" name="expense_head_id" id="expense_head">
                    <option>Select Expense Head</option>
                            <?php 
                        foreach($result as $each){ 
						$selected_val = "";
							if($each['id'] == $selected_id){
							$selected_val = 'selected';
						}
				        ?><option <?php echo $selected_val;?> value="<?php echo $each['name']; ?>">
				         <?php echo $each['name']; ?></option>
                         <?php }?>
                    </select>
                  </div>
                  
                  <div class="col-md-3 nopadding">
                  	<div class="form-group">
                    <label>Date From:</label>
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="date" class="form-control" name="start_date" id="start_date">
                    </div><!-- /.input group -->
                  </div>
                  </div>
                  
                  <div class="col-md-1 nopadding dash">
                  	----
                  </div>
                  
                  <div class="col-md-3 nopadding">
                  	<div class="form-group">
                    <label>Date To:</label>
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="date" class="form-control" data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="" name="end_date" id="end_date">
                    </div><!-- /.input group -->
                  </div>
                  </div>
                   <div class="box-footer">
<button type="button" class="btn btn-primary" style="float:right; background:#3c763d; margin-top:23px; margin-right:15px;" onClick="testField();">Filter</button>
                  </div>
                  </div><!-- /.box-body -->
                   </form>
              </div>
              </div><!--col-md-12-->
              </div><!--row-->
               <!--start-->
              <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Programs</h3>
               <!-- /.box-header -->
                <div class="box-footer">
<button type="submit" class="btn btn-primary" style="float:right; background:#3c763d; margin-top:23px; margin-right:15px;" onClick="count_selected(this)" id="selected_">Delete</button>
                </div>
                 </div>
                <div class="box-body">
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                      	<th style="width:20px;"><input type="checkbox" name="vehicle" value="Car" id="checkboxes_all"
                                            onClick="CheckAll(this)"></th>
                        <th>Comment</th>
                        <th>Expense Head</th>
                        <th>Amount</th>
                        <th>Operations</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php
						$counter = 1;
						foreach($expenses as $single_expense){ 						
					?>
                      <tr>
                      	<td>
                        	<input type="checkbox" name="vehicle" value="option1" id="checkboxes_<?php echo $counter;?>">
                        </td>
                         <?php  $id = $single_expense['id']; ?>
                     	<td style="display:none;" id="id_<?php echo $counter?>"><?php  echo $single_expense['id'];?></td>
                        <td>
                        	<?php echo $single_expense['comment']; ?>
                        </td>
                        <td><?php echo $single_expense['expense_head_id']; ?></td>
                        <td><?php echo $single_expense['amount']; ?></td>
                        <td>
                        <a href="<?php echo basic_url()."expenses/selected/".$id; ?>" title="Update"><i class="fa fa-book a"></i></a> 
                         <a style="cursor:pointer" onClick="comfirmation(<?php echo $id;?>)"  title="Delete"><i class="fa fa-times c"></i></a>
                        </td>
                        
                      </tr>
                       <?php
							$counter++;
						}
					?>
                    </tbody>
                    
                  </table>
                    <!--pagoination-->
                  <div class="pagination pagination-centered">
						  <?php echo $this->pagination->create_links(); ?>
						</div> 
                <!--end of pagination-->
                </div><!-- /.box-body -->
              </div><!-- /.box -->

             
            </div><!-- /.col -->
          </div><!-- /.row -->

              <!--stop-->
        <script>
			function CheckAll(element){
		    var i;
		   for(i=1; i<=<?php echo $counter?>;i++){
			 if(element.checked == true){
				
				document.getElementById('checkboxes_' + i ).checked = true;
			}
			else{
				document.getElementById('checkboxes_' + i ).checked = false;
			}
		}
			}
	function count_selected(element) {
		var mystring = "";
		var i;
		for(i=1; i<<?php echo $counter?>; i++){
			if(document.getElementById('checkboxes_' + i ).checked == true){
				mystring = mystring + (document.getElementById('id_'+i).innerHTML)  + "_" ;
			}	
		}
		if(mystring == ""){
			alert("Select some thing to delete first!");
			return false;
		}
		else
			var message = window.confirm("Are you sure to delete all these rows!");
		if(message){		
			/*alert(mystring);*/
			var form_data = {
				id_list:mystring
			}
			$.ajax({
				
				url: "<?php echo basic_url('expenses/multi_delete'); ?>",
				type:'POST',
				data:form_data,
				async: false,
				success: function(msg){
					//alert("Successfully deleted.");
					window.location = "<?php echo basic_url('expenses');?>"; 
				}
			});
		
		}
}
	  function comfirmation(id){
		job=confirm("Are you sure to delete permanently?");
		if(job==true)
		{
			var url = "<?php echo site_url('expenses/delete');?>/" + id;
			window.location.href = url;
		}
	  }
	 </script>  
       <script>
	   function testField(){
		   var expense_head = document.getElementById("expense_head");
		if (expense_head.selectedIndex == 0)
		{
			 alert("Please select expense_head !!!");
			 expense_head.focus();
			 return false;
		}
		  /* var start_date = document.getElementById("start_date").value;
				if(start_date == ""){
				alert("Date is required!!!");
				document.getElementById("start_date").focus();
				return false;
		}
		var end_date = document.getElementById('end_date').value;
		if( end_date == ""){
			alert("Date is required");
			document.getElementById("end_date").focus();
			return false;
		}*/
		
	   document.forms["add_data"].submit();
		
	  }
	   </script>  
        </section><!-- /.content -->
        
      </div><!-- /.content-wrapper -->
      <?php $this->load->view('components/footer')?>
  	<!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    <?php $this->load->view('components/footer_includes')?> 
    
    <script type="text/javascript">
      $(function () {
        $("#example1").DataTable();
        $('#example2').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": false,
          "ordering": true,
          "info": true,
          "autoWidth": false
        });
      });
    </script>
    
    <script>
	
	$(document).ready(function(){
	
		$("#hide").click(function(){
    $('#show').toggle();
});

});
</script>
    </body>
</html>
