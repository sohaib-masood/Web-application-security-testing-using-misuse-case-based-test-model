<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Student Biodata | COMAND</title>
   <?php $this->load->view('components/header_includes');?>
    <style>
	.form-horizontal .form-group {
   		margin-right:0; 
   		margin-left:0; 
	}
	.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
  		padding: 3px;
  		line-height: 1.42857143;
  		vertical-align: top;
	}
	.update_image img{
		width:100%;
	}
	.form-grouppp{
		float:left;
		width:33%;
	}
	.main-header .logo {
  		padding: 0 0;
	}
	.sidebar-menu .treeview-menu {
  		display: none;
  		list-style: none;
  		padding: 0;
  		margin: 0;
  		padding-left: 45px;
	}
	.box.box-primary {
    	border-top-color: #3c8dbc;
    	min-height: 359px;
	}
	.box{
		min-height:190px;
	}
	.container{
		margin:auto;
		width:100%;
	}
	.bg-yellow, .callout.callout-warning, .alert-warning, .label-warning, .modal-warning .modal-body {
    	background-color: #f39c12 !important;
	}
	.steric{
		color:red;
	}
	.clr{
		clear:both;
	}
	.margin{
	margin:9px;
	}
	.inner h1{
		text-align:center;
		
	}
	.f{
		font-size:35px;
	}
	
	@media screen and (min-width: 320px) and (max-width: 564px) {
		table{
			overflow-x: auto;
			display: block;
		}
	}
	</style>
    
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
   <?php $this->load->view('components/top-bar');?>
       <!-- Left side column. contains the logo and sidebar -->
       <?php $this->load->view('components/left-panel');?>   
  
      <div class="content-wrapper">
        
        <section class="content-header">
         
        </section>
        
        <div class="container">
        
          </div>

        <!-- Main content -->
        <section class="content">
         <?php
			$error_msg = $this->session->flashdata('error_msg'); 
			$success_msg = $this->session->flashdata('success_msg');
			$info_msg =  $this->session->flashdata('info_msg');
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
			if(!empty($error_msg)){
			?>
             <div class="row">
            	<div class="col-md-12">
                    <div class="alert alert-danger alert-dismissable">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4>	<i class="icon fa fa-info"></i> Problem!</h4>
                        <?php echo $error_msg; ?>
                    </div>
                </div>
            </div>
            <?php
			}
			?>
             <?php
			if(!empty($info_msg)){
			?>
			<div class="row">
				<div class="col-md-12">
					<div class="alert alert-warning alert-dismissable">
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
						<h4>	<i class="icon fa fa-info"></i> Info!</h4>
						<?php echo $info_msg; ?>
					</div>
				</div>
			</div>
			<?php
			}
			?>
            <?php
            if(!$is_active){
			?>
            	<div class="row">
                    <div class="col-md-12">
                        <div class="alert alert-danger alert-dismissable">                            
                            <h4>	<i class="icon fa fa-info"></i> Alert!</h4>
                            <?php echo "Student is diabled.<br>Reason: ". $student_detail[0]->deactivation_reason; ?>
                        </div>
                    </div>
                </div>
            <?php
			}
			?>
          <div class="row">
            <!-- left column -->
            <div class="col-md-6">
              <!-- general form elements -->
              
              <!-- /.box -->
              
              
              
              <div class="box box-primary" >
                <div class="box-header with-border">
                  <h3 class="box-title">Student Information</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
              
                  <div class="box-body">
                    <div class="row">
                    <div class="col-md-7">
                    	<div class="form-group">
                        <div class="update_image">
                        <?php if($student_detail[0]->student_image!=""){?>
                    		<img  src="<?php echo STUDENT_IMAGE_UPLOAD_PATH.$student_detail[0]->student_image?>"/>
                            <?php }
							else {?>
								
                                <img src="<?php echo STUDENT_IMAGE_UPLOAD_PATH?>./dumy.jpg" />
							<?php }?>
                            </div>
                    	</div>
                    </div>
                    
                    <div class="col-md-5">
                  		<div class="form-group">
                      	<label for="">Student Id:</label>
                      	<span><?php echo $student_detail[0]->id; ?></span><br> 
                      </div>
                      <div class="form-group">
                      	<label for="">College Roll No:</label>
                      	<span><?php echo $student_detail[0]->college_roll_number; ?></span><br> 
                      </div>
                  	  <div class="form-group">
                      	<label for="">Full Name:</label>
                      	<span><?php echo $student_detail[0]->student_full_name; ?></span><br> 
                      </div>
                      <div class="form-group">
                      	<label for="">D/O/B:</label>
                      	<span><?php echo date('d-M-Y', strtotime($student_detail[0]->date_of_birth)); ?></span><br>
                      </div>
                      <div class="form-group">
                      	<label for="">CNIC:</label>
                      	<span><?php echo $student_detail[0]->student_cnic; ?></span><br>
                      </div>
                      
                      <div class="form-group">
                      	<label for="">Gender:</label>
                      	<span><?php echo $student_detail[0]->gender; ?></span><br>
                      </div>
                      
                      <div class="form-group">
                      	<label for="">Caste:</label>
                      	<span><?php echo $student_detail[0]->caste; ?></span><br>
                      </div>
                      
                      <div class="form-group">
                      	<label for="">Religion:</label>
                      	<span><?php echo $student_detail[0]->religion; ?></span><br>
                      </div>
                   </div>
                 </div>     
                    
                    <div class="clr"></div>
                    
                    
                  
                  
                  </div><!-- /.box-body -->

                  
                
              </div><!-- /.box -->
              
              
              
              
              
              
              
              
              
              
              
              
              
             <div class="box box-primary" style="min-height:190px;">
                <div class="box-header with-border">
                  <h3 class="box-title">Program Information</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                
                  <div class="box-body">
                    
                    
                  
                    <div class="form-group">
                      <label for="">Enroller in Program:</label>
                      <span><?php echo $student_detail[0]->program_name; ?></span>
                    </div>
                    <div class="form-group"> 
                      <label for="">Program Offering Body:</label>
                      <span><?php echo $student_detail[0]->university_name; ?></span><br>
                    </div>
                    <div class="form-group">
                      <label for="">Session:</label>
                      <span><?php echo $student_detail[0]->session_name; ?></span><br>
                    </div>
    
                    
                    
                  
                  
                  </div><!-- /.box-body -->
    
                  
               
              </div>     
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              <div class="box box-primary" style="min-height:190px;">
                <div class="box-header with-border">
                  <h3 class="box-title">Parent/Guardian Information</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                
                  <div class="box-body">
                    
                    
                  
                  	<div class="form-group">
                      <label for="">Father's Name:</label>
                      <span><?php echo $student_detail[0]->student_father_name; ?></span>
                    </div>
                    <div class="form-group"> 
                      <label for="">Father's Occupation:</label>
                      <span><?php echo $student_detail[0]->father_occupation; ?></span><br>
                    </div>
                    <div class="form-group">
                      <label for="">Father's CNIC:</label>
                      <span><?php echo $student_detail[0]->student_father_cnic; ?></span><br>
                    </div>
  
                    
                    
                  
                  
                  </div><!-- /.box-body -->

                  
               
              </div>
              
              <div class="box box-primary" style="min-height:190px;">
                <div class="box-header with-border">
                  <h3 class="box-title">Contact Details</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                   <div class="box-body">
                    
                    
                  
                  	<div class="form-group">
                      <label for="">Telephone #:</label>
                      <span><?php echo $student_detail[0]->telephone; ?></span>
                    </div>
                    <div class="form-group"> 
                      <label for="">Mobile #:</label>
                      <span><?php echo $student_detail[0]->mobile; ?></span>
                    </div>
                    <div class="form-group">
                      <label for="">Mailing Address:</label>
                      <span><?php echo $student_detail[0]->mail_address; ?></span>
                    </div>
  
                    
                    
                  
                  
                  </div><!-- /.box-body -->

                  
             
              </div>
              
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Relative Studying in COMAND College</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  
                   <table class="table table-bordered">
                    <tbody><tr class="odd">
                      <th>Name</th>
                      <th>Relation</th>
                      <th>Class</th>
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

                 
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
              
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"> Subject Prefrence</h3>
                </div>
                <div class="box-body">
                	<div class="form-group">
                      <label for="">Compulsory Subjects:</label>
                     
                      <span><?php echo $student_detail[0]->complusry_subject; ?></span>
                     
                    </div>
                    
                    <div class="form-group">
                      <label for="">Optional Subjects:</label>
                     
                      <span><?php echo $student_detail[0]->optional_subject; ?></span>
                      
                    </div>
                  
                </div><!-- /.box-body -->
              </div>
              
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Committee's Recommendation</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                	
                    <div class="form-group" style="text-align: center;line-height: 106px;color: red;font-weight: bold;
    				font-size: 30px;">
                      <?php echo $student_detail[0]->committee_views; ?>
                    </div>
                </div><!-- /.box-body -->
                
                
              </div>
              
            </div>
              
           
           
           
           <div class="col-md-6">
           <!--n-->
           <div class="row">
            <div class="col-md-4">
              <!-- small box -->
              <div class="small-box bg-aqua">
                <div class="inner">
                  <p>Total Fee<br> Package</p>
                  <h1><?php echo $totalSemesterFeePackage; ?></h1>
                </div>
                <div class="icon">
                  <i class="ion ion-bag f"></i>
                </div>
                
              </div>
            </div><!-- ./col -->

            <div class="col-md-4">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <p>Total Fee <br>Received<p>
                  <h1><?php echo $totalReceived; ?></h1>
                </div>
                <div class="icon">
                  <i class="ion-social-usd f"></i>
                </div>
                
              </div>
            </div><!-- ./col -->
            
            <div class="col-md-4">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <p>Total Fee<br> Pending</p>
                  <h1><?php echo $totalPending;?></h1>
                </div>
                <div class="icon">
                  <i class="ion-social-euro f"></i>
                </div>
                
              </div>
            </div>
            
            <div class="col-md-4">
              <!-- small box -->
              <div class="small-box bg-purple">
                <div class="inner">
                  <p>Total Discount<br> Given</p>
                  <h1><?php echo $paidDiscount; ?></h1>
                </div>
                <div class="icon">
                  <i class="ion ion-bag f"></i>
                </div>
                
              </div>
            </div><!-- ./col -->

            <!-- ./col -->
            
            
            
          </div>
           <!--end n-->
           <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Operations</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                   <div class="form-group">
                      <button onClick="redirectToBioData(<?php echo $student_detail[0]->id?>)" class="btn bg-maroon margin" >Update Biodata</button>
                     <?php
                      if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){?>
                      
                      <button onClick="deleteStudent(<?php echo $student_detail[0]->id?>)" class="btn bg-purple margin">Delete Student</button>
                      <?php }?>
                      <button class="btn bg-navy margin">Promote Student</button>
                      <button onClick="redirectToForm(<?php echo $student_detail[0]->id?>)" class="btn bg-orange margin">Print Biodata</button>
                      <button onClick="deactivateStudent(<?php echo $student_detail[0]->id?>)" class="btn bg-orange margin">Deactivate Student</button>
                    </div>
                    <div class="form-group">
                      <button onClick="updateFeeStructure(<?php echo $student_detail[0]->id?>)" class="btn bg-olive margin">Update Fee Package</button>
                      <button onClick="receiveFee(<?php echo $student_detail[0]->id?>)" class="btn bg-orange margin">Receive Fee</button>
                      <button onClick="printFeeRecord(<?php echo $student_detail[0]->id?>)"  class="btn bg-maroon margin">Print Fee Record</button>
                    </div>
                    
                    
                    
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
              
              <!--new section-->
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Fee Structure</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                 
                   <table class="table table-bordered">
                    <tbody><tr class="odd">
                      <th>Sr #</th>
                      <th>Due Before</th>
                      <th>Income Head</th>
                      <th>Total Amount</th>
                      
                      </tr>
                      <?php $counter = 1;?>
                      <?php foreach($stdFeeStructure as $single_record){ ?>
				 <tr>
                      <td><?php echo $counter?></td>
                      <td><?php echo date ("d-M-Y", strtotime(  $single_record['due_date']));?></td>
                      <td><?php echo $single_record['income_head_description'];?> </td>
                      <td><?php echo $single_record['amount_pending'];?></td>
                      
                      
                    </tr>
                    <?php
							$counter++; 
						}
					$counter = 1;
					
					?>
                    
                  </tbody></table>

                 
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
              <!--end of t-->
              
              <!--t-->
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Payment Received Record</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                 
                   <table class="table table-bordered">
                    <tbody><tr class="odd">
                      <th>Sr #</th>
                      <th>Voucher #</th>
                      <th>Re-print voucher</th>
                      <th>Received On</th>
                      <th>Received Amount</th>
                      <th>Discount Given</th>
                      <th>Comments</th>
                    </tr>
                    
                    <?php foreach($receivedFee as $single_fee){?>
                    
                    <tr>
                      <td><?php echo $counter?></td>
                      <td><?php echo $single_fee['id'];?></td>
                      <td style="text-align:center; cursor:pointer"><a onClick="printVoucher(<?php echo $student_detail[0]->id?>)"><i class="fa fa-print y"></i></a></td>
                      <td><?php echo date( "d-M-Y" ,strtotime( $single_fee['generated_date']));?></td>
                      <td><?php echo $single_fee['voucher_amount'];?></td>
                      <td><?php echo $single_fee['voucher_discount'];?></td>
                      <td><?php echo $single_fee['comments'];?></td>
                    </tr>
                    <?php
						$counter++; 
						}
					
					?>
                  
                  </tbody></table>

                 
                    
                    <div class="clr"></div>
                </div><!-- /.box-body -->
                
              </div>
              <!--end of t-->
              <!--end of new section-->
           </div><!--col-md-6-->
           
        </div><!--row-->   
        
                
                
                
                  <!--educational record-->
            <div class="row">
             <div class="col-md-12">	  
              <div class="box box-warning">
                <div class="box-header with-border">
                  <h3 class="box-title">Educational Record</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                 
                   <table class="table table-bordered">
                    <tbody><tr class="odd">
                      <th>Class</th>
                      <th>Roll No.</th>
                      <th>Univ/Board</th>
                      <th>Year</th>
                      <th>Subject</th>
                      <th>Total Marks</th>
                      <th>Marks Obtained</th>
                      <th>Division</th>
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
                      <td><?php echo $student_detail[0]->other_devision; ?></td>
                    </tr>
                  </tbody></table>

                  
                </div><!-- /.box-body -->
              </div>
             </div>
           <div>   
              <!--end of educational record-->
                
                
              
              
          
                            

                    </section> <!--content-->
      </div> <!--content-wrapper-->
      <?php $this->load->view('components/footer');?>
       <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
    <?php $this->load->view('components/footer_includes');?>
  <script type="text/javascript">
	function redirectToBioData(id){
		var url = "<?php echo site_url('student/editStudentDetails');?>/" + id;
		window.location.href = url;
		}
	function deleteStudent(id){
		job=confirm("Are you sure to delete permanently?");
		if(job==true){
			var url = "<?php echo site_url('student/delete');?>/" + id;
			window.location.href = url;
		}
	}
	function updateFeeStructure(id){
		
		var url = "<?php echo site_url('student/defineFeePackage');?>/" + id;
		window.location.href = url;
	}
	function redirectToForm(id){
		var url = "<?php echo site_url('student/printStudentData');?>/" + id;
		//window.location.href = url;
		window.open(url,'_blank');
		}
	function receiveFee(id){
		var url = "<?php echo site_url('student/receiveStudentFee');?>/" + id;
		window.location.href = url;
		}
	function printVoucher(id){
		var url = "<?php echo site_url('student/printStudentFee');?>/" + id;
		//window.location.href = url;
		 window.open(url,'_blank');
		}
		function printFeeRecord(id){
		var url = "<?php echo site_url('student/printStudentFeeRecord');?>/" + id;
		//window.location.href = url;
		 window.open(url,'_blank');
		}
		function deactivateStudent(id){
		
		var url = "<?php echo site_url('student/deActivate');?>/" + id;
		window.location.href = url;
	}
		
	</script>

  
  </body>
</html>
