<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Student Data</title>


<!--<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />-->

<style>

.container{
	width:800px;
	margin:auto;
}

</style>

</head>

<body>
<form>


<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title"></h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                 
                   <table width="100%" border="0" class="table table-bordered">
                    <tbody>
                    
                    
                    <tr class="odd">
                  	  <td style="width:33%;">
                      	Sr#:<?php echo $student_detail[0]->id; ?>
                      </td>
                      <td style="width:33%;">
                      		<a href="#"><img src="<?php echo asset_url();?>images/final1.png" alt="" class="img-responsive" /></a>
                           
                			<h2 style="text-align:center;">Main Campus</h2>
                      </td>
                		<td style="width:33%; text-align:right;">
                        	Date:<?php echo date("d-M-Y");?>
                        </td>
                    </tr>
                    <tr>
                    	<th align="left">Adm. Date:<?php echo date('d-M-Y', strtotime($student_detail[0]->admission_date));?> </th>
                        <th rowspan="2"><h3>Student Biodata</h3></th>
                        <th align="right">Session:<?php echo $student_detail[0]->session_name; ?></th>
                    </tr>
                    
                    
                    
                  </tbody></table>

                 
                    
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
                  
                   <table width="100%" border="0" class="table table-bordered">
                    <tbody>
                    
                    <tr style="line-height:30px;">
                    	<td style="width:50%;"><b>Course:</b><?php echo $student_detail[0]->program_name; ?><br><b>Affiliate Body:</b><?php echo $student_detail[0]->university_name; ?></td>
                        <!--<td style="width:33%;"><b>Affiliate Body:</b><?php echo $student_detail[0]->university_name; ?></td>-->
                        <td align="right" style="width:50%;"><?php if($student_detail[0]->student_image!=""){?>
                    		<img style="width:44%;" src="<?php echo STUDENT_IMAGE_UPLOAD_PATH.$student_detail[0]->student_image?>"/>
                            <?php }
							else {?>
								
                                <img src="<?php echo STUDENT_IMAGE_UPLOAD_PATH?>./dumy.jpg" style="width:44%;"/>
							<?php }?> </td>
                        
                    </tr>
                    
                    
                  </tbody></table>

                 
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
        

</div>



<div class="container">

        	<div class="box">
                <div class="box-header with-border">
                  <!--<h3 class="box-title">Fee Details</h3>-->
                </div><!-- /.box-header -->
                <div class="box-body">
             
                   <table width="100%" border="0"  >
                    <tbody>
                    
                    <tr>
                      <td colspan="2"><b>Full Name:</b><?php echo $student_detail[0]->student_full_name; ?></td>
                      <td colspan="3"><b>Father's/Guardian Name:</b><?php echo $student_detail[0]->student_father_name; ?></td>
                      
                    </tr>
                    
                    <tr class="odd">
                  	  <td colspan="2"><b>CNIC#:</b><?php echo $student_detail[0]->student_cnic; ?></td>
                      <td colspan="3"><b>CNIC#:</b><?php echo $student_detail[0]->student_father_cnic; ?></td>
                    </tr>
                     
                    <tr>
                      <td><b>Date of Birth:</b><?php echo date('d-M-Y', strtotime($student_detail[0]->date_of_birth)); ?></td>
                      <td><b>Caste:</b><?php echo $student_detail[0]->caste; ?></td>
                      <td><b>Father's Occupation:</b> <?php echo $student_detail[0]->father_occupation; ?></td>
                      <td><b>Gender:</b><?php echo $student_detail[0]->gender; ?></td>
                      <td><b>Religion:</b><?php echo $student_detail[0]->religion; ?></td>
                    </tr>
                    
                    <tr class="odd">
                      <td colspan="5"><b>Mailing Address:</b><?php echo $student_detail[0]->mail_address; ?></td>
                    </tr>
                    
                    <tr>
                      <td colspan="2"><b>Telephone #:</b><?php echo $student_detail[0]->telephone; ?></td>
                      <td colspan="3"><b>Mobile #:</b><?php echo $student_detail[0]->mobile; ?></td>
                    </tr>
                    
                    
                  </tbody></table>

                
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
        

</div>


<div class="container">	  
              <div class="box box-warning">
                <div class="box-header with-border">
                  <h3 class="box-title">Educational Record:</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
               
                   <table width="100%" border="1" class="table table-bordered" style="border-collapse:collapse;">
                    <tbody>
                    <tr class="odd">
                      <th align="left">Class</th>
                      <th align="left">Roll No.</th>
                      <th align="left">Univ/Board</th>
                      <th align="left">Year</th>
                      <th align="left">Subject</th>
                      <th align="left">Total Marks</th>
                      <th align="left">Marks Obtained</th>
                      <th align="left">Division</th>
                    </tr>
                    
                    <tr>
                      <td>Matric</td>
                      <td><?php echo $student_detail[0]->matric_roll_no; ?></td>
                      <td><?php echo $student_detail[0]->matric_board; ?></td>
                      <td><?php echo $student_detail[0]->matric_year; ?></td>
                      <td><?php echo $student_detail[0]->matric_subject; ?></td>
                      <td><?php echo $student_detail[0]->matric_total_marks; ?></td>
                      <td><?php echo $student_detail[0]->matric_obtain_marks; ?></td>
                      <td><?php echo $student_detail[0]->matric_devision; ?></td>
                    </tr>
                    
                    <tr class="odd">
                      <td>F.A / F.Sc/ BS</td>
                      <td><?php echo $student_detail[0]->inter_roll_no; ?></td>
                      <td><?php echo $student_detail[0]->inter_board; ?></td>
                      <td><?php echo $student_detail[0]->inter_year; ?></td>
                      <td><?php echo $student_detail[0]->inter_subject; ?></td>
                      <td><?php echo $student_detail[0]->inter_total_marks; ?></td>
                      <td><?php echo $student_detail[0]->inter_obtain_marks; ?></td>
                      <td><?php echo $student_detail[0]->inter_devision; ?></td
                    ></tr>
                    
                    <tr>
                      <td>B.A/B.Sc/BS</td>
                      <td><?php echo $student_detail[0]->bs_roll_no; ?></td>
                      <td><?php echo $student_detail[0]->bs_board; ?></td>
                      <td><?php echo $student_detail[0]->bs_year; ?></td>
                      <td><?php echo $student_detail[0]->bs_subject; ?></td>
                      <td><?php echo $student_detail[0]->bs_total_marks; ?></td>
                      <td><?php echo $student_detail[0]->bs_obtain_marks; ?></td>
                      <td><?php echo $student_detail[0]->bs_devision; ?></td
                    ></tr>
                    
                    <tr class="odd">
                      <td>MA/MSc</td>
                      <td><?php echo $student_detail[0]->master_roll_no; ?></td>
                      <td><?php echo $student_detail[0]->master_board; ?></td>
                      <td><?php echo $student_detail[0]->master_year; ?></td>
                      <td><?php echo $student_detail[0]->master_subject; ?></td>
                      <td><?php echo $student_detail[0]->master_total_marks; ?></td>
                      <td><?php echo $student_detail[0]->master_obtain_marks; ?></td>
                      <td><?php echo $student_detail[0]->master_devision; ?></td
                    ></tr>
                    <tr>
                      <td>Other</td>
                      <td><?php echo $student_detail[0]->other_roll_no; ?></td>
                      <td><?php echo $student_detail[0]->other_board; ?></td>
                      <td><?php echo $student_detail[0]->other_year; ?></td>
                      <td><?php echo $student_detail[0]->other_subject; ?></td>
                      <td><?php echo $student_detail[0]->other_total_marks; ?></td>
                      <td><?php echo $student_detail[0]->other_obtain_marks; ?></td>
                      <td><?php echo $student_detail[0]->other_devision; ?></td
                    ></tr>
                  </tbody></table>

                </div><!-- /.box-body -->
              </div>
 </div>
 
 <div class="container">
 <div class="box">

  <?php if($student_detail[0]->relative_name1 !="" ||$student_detail[0]->relation1!=""||$student_detail[0]->relative_class1 ||$student_detail[0]->relative_name2 !="" ||$student_detail[0]->relation2!=""||$student_detail[0]->relative_class2!=""||$student_detail[0]->relative_name3 !="" ||$student_detail[0]->relation3!=""||$student_detail[0]->relative_class3!="" ||$student_detail[0]->relative_name4 !="" ||$student_detail[0]->relation4!=""||$student_detail[0]->relative_class4!=""||$student_detail[0]->relative_name5 !="" ||$student_detail[0]->relation5!=""||$student_detail[0]->relative_class5!=""||$student_detail[0]->relative_name6 !="" ||$student_detail[0]->relation6!=""||$student_detail[0]->relative_class6!="") {
	 ?>
                <div class="box-header with-border">
               
                  <h3 class="box-title">Relative Studying in COMAND College</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  
                   <table width="100%" border="1" class="table table-bordered" style="border-collapse:collapse;">
                    <tbody><tr class="odd">
                      <th align="left">Name</th>
                      <th align="left">Relation</th>
                      <th align="left">Class</th>
                    </tr>
                    
                   <?php if($student_detail[0]->relative_name1 !="" ||$student_detail[0]->relation1!=""||$student_detail[0]->relative_class1!=""){
                    echo"<tr>"?>
                      <td><?php echo $student_detail[0]->relative_name1; ?></td>
                      <td><?php echo $student_detail[0]->relation1; ?></td>
                      <td><?php echo $student_detail[0]->relative_class1?></td>
                    </tr>
                    <?php }?>
                   <?php if($student_detail[0]->relative_name2 !="" ||$student_detail[0]->relation2!=""||$student_detail[0]->relative_class2!=""){
                   	echo "<tr class='odd'>" ?>
                      <td><?php echo $student_detail[0]->relative_name2; ?></td>
                      <td><?php echo $student_detail[0]->relation2; ?></td>
                      <td><?php echo $student_detail[0]->relative_class2?></td>
                   	 </tr>
                     <?php }?>
                  <?php if($student_detail[0]->relative_name3 !="" ||$student_detail[0]->relation3!=""||$student_detail[0]->relative_class3!=""){
                    echo"<tr>"?>
                      <td><?php echo $student_detail[0]->relative_name3; ?></td>
                      <td><?php echo $student_detail[0]->relation3; ?></td>
                      <td><?php echo $student_detail[0]->relative_class3?></td>
                    </tr>
                    <?php }?>
                    <?php if($student_detail[0]->relative_name4 !="" ||$student_detail[0]->relation4!=""||$student_detail[0]->relative_class4!=""){
                   	echo "<tr class='odd'>" ?>
                      <td><?php echo $student_detail[0]->relative_name4; ?></td>
                      <td><?php echo $student_detail[0]->relation4; ?></td>
                      <td><?php echo $student_detail[0]->relative_class4?></td>
                     </tr>
                     <?php }?>
                   <?php if($student_detail[0]->relative_name5 !="" ||$student_detail[0]->relation5!=""||$student_detail[0]->relative_class5!=""){
                    echo"<tr>"?>
                      <td><?php echo $student_detail[0]->relative_name5; ?></td>
                      <td><?php echo $student_detail[0]->relation5; ?></td>
                      <td><?php echo $student_detail[0]->relative_class5?></td>
                    </tr>
                    <?php }?>
                    <?php if($student_detail[0]->relative_name6 !="" ||$student_detail[0]->relation6!=""||$student_detail[0]->relative_class6!=""){
                    echo"<tr>"?>
                      <td><?php echo $student_detail[0]->relative_name6; ?></td>
                      <td><?php echo $student_detail[0]->relation6; ?></td>
                      <td><?php echo $student_detail[0]->relative_class6?></td>
                    </tr>
                    <?php }?>
                  </tbody></table>
					<?php }?>
                <p align="center"><b>Note:</b> This is Auto Generated receipt and does not require any signature.</p>
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
 </div>
 
 
 
               
          
                            

                    



 <!-- jQuery 2.1.4 -->
    <script src="plugins/jQuery/jQuery-2.1.4.min.js" type="text/javascript"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

</body>
</html>
