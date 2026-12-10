<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Student Fee Record |COMAND</title>


<!--<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />-->

<style>

.container{
	width:800px;
	margin:auto;
}
</style>

</head>

<body>





<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title"></h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <form>
                   <table width="100%" border="0" class="table table-bordered" >
                    <tbody>
                    
                    
                    <tr class="odd">
                  	  <td style="width:33%;">
                      Date:<?php echo date("d-M-Y");?>
                      </td>
                      <td style="width:33%;">
                      		<a href="#"><img src="<?php echo asset_url();?>images/final1.png" alt="" class="img-responsive" /></a>
                			<h1 align="center">Group Of Colleges</h1>
                            <h2 align="center">Date: <?php echo date("d-M-Y");?></h2>
                            <h3 align="center">PH #: 040-4040404 </h3>
                            <h3 align="center">Web: www.comand.edu.pk</h3>
                            <!--<p style="text-align:center;">Main Campus</p>-->
                      </td>
                		<td style="width:33%;">
                        </td>
                    </tr>
                   
                  </tbody>
                  </table>

                  </form>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
      

</div>


<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title"></h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <form>
                   <table width="100%" border="0" class="table table-bordered" style="border-collapse:collapse;">
                    <tbody>
                    
                    <tr>
                    	<td><b>Student ID:</b><?php echo $student_detail[0]->id; ?></td>
                        <td align="right"><b>Student CNIC#:</b></b><?php echo $student_detail[0]->student_cnic; ?></td>
                    </tr>
                    <tr>
                        <td><b>Student Name:</b><?php echo $student_detail[0]->student_full_name; ?></td>
                        <td align="right"><b>Father Name:</b><?php echo $student_detail[0]->student_father_name; ?></td>
                    </tr>
                    <tr>
                        <td><b>Program Name:</b><?php echo $student_detail[0]->program_name; ?></td>
                        <td align="right"><b>Affiliate Body:</b><?php echo $student_detail[0]->university_name; ?></td>
                    </tr>
                    
                    
                    
                  </tbody></table>

                  </form>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
        

</div>


<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <h3 align="center" class="box-title">Student Fee Package:</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <form>
                   <table width="100%" border="1" style="border-collapse:collapse;" >
                    <tbody>
                    <tr align="left" class="odd">
                      <th>Sr #</th>
                      <th>Description</th>
                      <th>Due Date</th>
                      <th>Due Amount</th>
                    </tr>
                    
                    <?php $counter = 1;?>
                      <?php foreach($studentFeePackage as $single_record){ ?>
				 <tr>
                      <td><?php echo $counter?></td>
                       <td><?php echo $single_record['income_head_description'];?> </td>
                      <td><?php echo date ("d-M-Y", strtotime(  $single_record['due_date']));?></td>
                     
                      <td><?php echo $single_record['amount_pending'];?></td>
                      
                      
                    </tr>
                    <?php
							$counter++; 
						}
					$counter = 1;
					
					?>
                    <td style="border:5px solid #ccc;">Total </td>
                    <td style="border:5px solid #ccc;" colspan="3"><?php echo $totalFeePackage; ?></td> 
                    </tbody></table>
                  </form>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
        

</div>

<?php if (sizeof($feeDetail)) { ?>
<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <h3 align="center" class="box-title">Fee Received:</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <form >
                   <table width="100%" border="1" style="border-collapse:collapse;" >
                    <tbody><tr align="left" class="odd">
                      <th width="50%;">Description</th>
                      <th>Amount</th>
                    </tr>
                    
                    <tr> <?php 
				
				   	 foreach($feeDetail as $single_data){
				   ?>
                   	<td><?php echo $single_data['name'];?></td>	
                    <td><?php echo $single_data['amount'];?></td>	
                  <?php
							echo "</tr>";							
					?>
                     <?php
						$counter++;	
						}
					?> 
                    
                    <?php
						$totalAmount2 = $totalAmount;
						if(sizeof($voucher) > 0 && $voucher[0]['voucher_discount'] > 0){
							$totalAmount2 = $totalAmount - $voucher[0]['voucher_discount'];
					?>
                    	<tr>
                        <td>Discount:</td>
                        <td>-<?php echo $voucher[0]['voucher_discount']; ?></td>
                        </tr>
                    <?php
						}
					?>
                    
                    
                    <tr>
                   	 <td>Total</td>
                     <td><?php echo $totalAmount2;?></td>
                     </tr>
                  </tbody></table>

                  </form>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                <p><b>Note:</b>This is Auto Generated receipt and does not require any signature. Dues once deposited are neither refundable nor transferable.</p>
                
              </div>
        

</div>
<?php } ?>

<hr />


<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title"></h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <form>
                   <table width="100%" border="0" class="table table-bordered" >
                    <tbody>
                    
                    
                    <tr class="odd">
                  	  <td style="width:33%;">
                      Date:<?php echo date("d-M-Y");?>
                      </td>
                      <td style="width:33%;">
                      		<a href="#"><img src="<?php echo asset_url();?>images/final1.png" alt="" class="img-responsive" /></a>
                			<h1 align="center">Group Of Colleges</h1>
                            <h2 align="center">Date: <?php echo date("d-M-Y");?></h2>
                            <h3 align="center">PH #: 040-4040404 </h3>
                            <h3 align="center">Web: www.comand.edu.pk</h3>
                            <!--<p style="text-align:center;">Main Campus</p>-->
                      </td>
                		<td style="width:33%;">
                        </td>
                    </tr>
                   
                  </tbody>
                  </table>

                  </form>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
      

</div>


<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title"></h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <form>
                   <table width="100%" border="0" class="table table-bordered" style="border-collapse:collapse;">
                    <tbody>
                    
                    <tr>
                    	<td><b>Student ID:</b><?php echo $student_detail[0]->id; ?></td>
                        <td align="right"><b>Student CNIC#:</b></b><?php echo $student_detail[0]->student_cnic; ?></td>
                    </tr>
                    <tr>
                        <td><b>Student Name:</b><?php echo $student_detail[0]->student_full_name; ?></td>
                        <td align="right"><b>Father Name:</b><?php echo $student_detail[0]->student_father_name; ?></td>
                    </tr>
                    <tr>
                        <td><b>Program Name:</b><?php echo $student_detail[0]->program_name; ?></td>
                        <td align="right"><b>Affiliate Body:</b><?php echo $student_detail[0]->university_name; ?></td>
                    </tr>
                    
                    
                    
                  </tbody></table>

                  </form>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
        

</div>


<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <h3 align="center" class="box-title">Student Fee Package:</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <form>
                   <table width="100%" border="1" style="border-collapse:collapse;" >
                    <tbody>
                    <tr align="left" class="odd">
                      <th>Sr #</th>
                      <th>Description</th>
                      <th>Due Date</th>
                      <th>Due Amount</th>
                    </tr>
                    
                    <?php $counter = 1;?>
                      <?php foreach($studentFeePackage as $single_record){ ?>
				 <tr>
                      <td><?php echo $counter?></td>
                       <td><?php echo $single_record['income_head_description'];?> </td>
                      <td><?php echo date ("d-M-Y", strtotime(  $single_record['due_date']));?></td>
                     
                      <td><?php echo $single_record['amount_pending'];?></td>
                      
                      
                    </tr>
                    <?php
							$counter++; 
						}
					$counter = 1;
					
					?>
                    <td style="border:5px solid #ccc;">Total </td>
                    <td style="border:5px solid #ccc;" colspan="3"><?php echo $totalFeePackage; ?></td> 
                    </tbody></table>
                  </form>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
        

</div>

<?php if (sizeof($feeDetail)) { ?>
<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <h3 align="center" class="box-title">Fee Received:</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <form >
                   <table width="100%" border="1" style="border-collapse:collapse;" >
                    <tbody><tr align="left" class="odd">
                      <th width="50%;">Description</th>
                      <th>Amount</th>
                    </tr>
                    
                    <tr> <?php 
							
				   	 foreach($feeDetail as $single_data){
				   ?>
                   	<td><?php echo $single_data['name'];?></td>	
                    <td><?php echo $single_data['amount'];?></td>	
                  <?php
							echo "</tr>";							
					?>
                     <?php
						$counter++;	
						}
					?> 
                    
                    <?php
						$totalAmount2 = $totalAmount;
						if(sizeof($voucher) > 0 && $voucher[0]['voucher_discount'] > 0){
							$totalAmount2 = $totalAmount - $voucher[0]['voucher_discount'];
					?>
                    	<tr>
                        <td>Discount:</td>
                        <td>-<?php echo $voucher[0]['voucher_discount']; ?></td>
                        </tr>
                    <?php
						}
					?>
                    
                    
                    <tr>
                   	 <td>Total</td>
                     <td><?php echo $totalAmount2;?></td>
                     </tr>
                  </tbody></table>

                  </form>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                <p><b>Note:</b>This is Auto Generated receipt and does not require any signature. Dues once deposited are neither refundable nor transferable.</p>
                
              </div>
        

</div>
<?php } ?>



 <!-- jQuery 2.1.4 -->
    <script src="plugins/jQuery/jQuery-2.1.4.min.js" type="text/javascript"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

</body>
</html>
