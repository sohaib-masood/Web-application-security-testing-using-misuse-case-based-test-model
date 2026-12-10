<!DOCTYPE html>
<html>
  <head>
   <title>List Account | COMAND</title>
   <?php  $this->load->view('components/header_includes')?>
    <style>
		.green{
			background:#00a65a;
			color:#FFF;
			padding: 5px;
			border-radius: 4px;
		}
		.red{
			background:#dd4b39;
			color:#FFF;
			padding: 5px;
			border-radius: 4px;
		}
	
		.blue{
			background:#00c0ef;
			color:#FFF;
			padding: 5px;
			border-radius:4px;
		}
		
		.odd{
			background:#f9f9f9;
		}
	</style>
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
     <?php $this->load->view('components/top-bar')?>
      <!-- Left side column. contains the logo and sidebar -->
       <?php $this->load->view('components/left-panel')?>
      	<div class="content-wrapper">
        <section class="content-header">
         </section>
         <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Accounts List</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                <div class="success" align="center">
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
       		 </div>
                  <table class="table table-bordered">
                    <tr class="odd">
                     <th style="display:none;">Id</th>
                      <th style="width: 400px">Account</th>
                      <th>Description</th>
                      <th style="width: 300px">Manage</th>
                    </tr>
                    <tr>
                      <?php 
                    $counter = 1;
				 		foreach($result_data as $single_data){
					 		$odd_class = "";
					 		if($counter % 2== 1){
								 $odd_class = " class='odd'";
					 }
					 	echo "<tr" . $odd_class . ">";
					 ?>
                     <?php  $id = $single_data['id']; ?>
                     	<td style="display:none;" id="id_<?php echo $counter?>"><?php  echo $single_data['id'];?></td>
                      	<td><?php echo $single_data['title'] ?></td>
                     	 <td><?php echo $single_data['description'] ?></td>
                    <td>
                       		<a href="#"> <i class="fa fa-eye blue"></i></a>
                         	<a href="<?php echo basic_url()."new_account/selected/".$id; ?>" >
                            <i class="fa fa-pencil-square-o green"></i></a>
                         	<a style="cursor:pointer" onClick="comfirmation(<?php echo $id;?>)" ><i class="fa fa-times red"></i></a>
                      </td>
                   <?php
							echo "</tr>";							
					?>
                     <?php
						$counter++;	
						}
					?> 
                    
                  </table>
                </div><!-- /.box-body -->
                </div><!-- /.box -->
                </div><!-- /.col -->
                </div><!-- /.row -->
         		</section><!-- /.content -->
       			</div><!-- /.content-wrapper -->
      <script>
			function comfirmation(id){
			job=confirm("Are you sure to delete permanently?");
			if(job==true){
				var url = "<?php echo site_url('new_account/delete');?>/" + id;
			//alert(url);
			window.location.href = url;
		}
	}
		</script>
       	<?php $this->load->view('components/footer')?>
      	<div class="control-sidebar-bg"></div>
   	 	</div><!-- ./wrapper -->
    	<?php $this->load->view('components/footer_includes')?>
 </body>
</html>
