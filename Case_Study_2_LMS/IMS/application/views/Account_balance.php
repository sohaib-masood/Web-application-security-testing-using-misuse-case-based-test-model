<!DOCTYPE html>
<html>
  <head>
   <title>Account Balance | COMAND</title>
    <?php $this->load->view('components/header_includes')?>
    <style>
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
                  <h3 class="box-title">Account Balance</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table class="table table-bordered">
                   <th style="display:none;">Id</th>
                    <tr class="odd">
                      <th style="width:700px">Account</th>
                      <th style="text-align:right;">Account Balance</th>
                    </tr>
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
                      <td style="text-align:right;"><?php echo $single_data['current_balance'] ?></td>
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
      <?php $this->load->view('components/footer')?>
     	<div class="control-sidebar-bg"></div>
   	 	</div><!-- ./wrapper -->
    	<?php $this->load->view('components/footer_includes')?>
    </body>
</html>
