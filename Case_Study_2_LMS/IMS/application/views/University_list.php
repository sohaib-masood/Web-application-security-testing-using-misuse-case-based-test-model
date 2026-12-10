<!DOCTYPE html>
<html>
  <head>
   <title>List University | COMAND</title>
   <?php $this->load->view('components/header_includes')?>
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
                  <h3 class="box-title">List University</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table class="table table-bordered">
                    <tr class="odd">
                     <th style="display:none;">Id</th>
                      <th style="width: 400px">University Name</th>
                      <th>Contact Name</th>
                      <th style="width: 300px">Action</th>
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
                      	<td><?php echo $single_data['uni_name'] ?></td>
                      	<td><?php echo $single_data['contact_name']?></td>
                      <td>
                       		<a href="#"> <i class="fa fa-eye blue"></i></a>
                         	<a href="<?php echo basic_url()."university/selected/".$id; ?>" >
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
                   <!--pagoination-->
                  <div class="pagination pagination-centered">
						  <?php echo $this->pagination->create_links(); ?>
						</div> 
                <!--end of pagination-->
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
			var url = "<?php echo site_url('university/delete');?>/" + id;
			//alert(url);
			window.location.href = url;
		}
	}
		 </script>
      <?php $this->load->view('components/footer')?>
 <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    <?php $this->load->view('components/footer_includes')?>
    </body>
</html>
