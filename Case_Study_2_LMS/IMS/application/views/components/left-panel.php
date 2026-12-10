<style>
.sidebar-menu .treeview-menu {
  		display: none;
  		list-style: none;
  		padding: 0;
  		margin: 0;
  		padding-left: 45px;
	}
</style>
<!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
               <img src="<?php echo asset_url(); ?>dist/img/avatar04.png" class="img-circle" alt="User Image" />
            </div>
            <div class="pull-left info">
              <p><?php echo $this->session->userdata('display_name'); ?></p>
              <a href="#"><i class="fa fa-circle text-success"></i> Online</a><br>
            </div>
          </div>&nbsp; &nbsp;
          
          <!-- sidebar menu: : style can be found in sidebar.less -->
          
          <ul class="sidebar-menu">

            <li class="header">MAIN NAVIGATION</li>
            <li><a href="<?php echo basic_url('dashboard') ?>"><i class="fa fa-tachometer"></i> <span>Dashboard</span></a></li>

            <li class=" treeview">
              <a href="#">
                <i class="fa fa-user"></i>
                <span>Students Record</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>

              <ul class="treeview-menu">

                <li><a href="<?php  echo basic_url('student/addStudent');?>"><i class="fa fa-circle-o"></i> Add Student</a></li>
                <li><a href="<?php  echo basic_url('student');?>"><i class="fa fa-circle-o"></i> List Students</a></li>
               
               
              </ul>
            </li>
    <?php if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){?>
		<li class="treeview">
              <a href="#">
                <i class="fa fa-university"></i>
                <span>Program</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="<?php echo basic_url('program_detail/addProgram')?>"><i class="fa fa-circle-o"></i> Add Program</a></li>
                <li><a href="<?php echo basic_url('program_detail')?>"><i class="fa fa-circle-o"></i> List Program</a></li>
              </ul>
            </li>
            <?php }?>
            <!--start-->
  <?php if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){?>
	<li class="treeview">
              <a href="#">
                <i class="fa fa-university"></i>
                <span>University</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="<?php echo basic_url('university/addUniversity')?>"><i class="fa fa-circle-o"></i> Add University</a></li>
                <li><a href="<?php echo basic_url('university')?>"><i class="fa fa-circle-o"></i> List University</a></li>
              </ul>
            </li>
            <?php }?>
  <?php if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){?>

            <li class="treeview">
              <a href="#">
                <i class="fa fa-credit-card"></i>
                <span>Accounts</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="<?php  echo basic_url('new_account');?>"><i class="fa fa-circle-o"></i> New Account</a></li>
                <li><a href="<?php  echo basic_url('new_account/account_list');?>"><i class="fa fa-circle-o"></i> List Account</a></li>
                <li><a href="<?php  echo basic_url('new_account/account_balance');?>"><i class="fa fa-circle-o"></i> Account Balance</a></li>
              </ul>
            </li>
            <?php }?>
               <?php if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){?>

            <li class="treeview">
              <a href="#">
                <i class="fa fa-credit-card"></i>
                <span>Payment Heads</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="new_account.html"><i class="fa fa-circle"></i> Income Heads</a>
                	<ul class="treeview-menu">
                    	 <li><a href="<?php echo basic_url('payment_heads/addIncomeHead');?>"><i class="fa fa-circle-o"></i> New Income Head</a></li>
                         <li><a href="<?php echo basic_url('payment_heads/listIncomeHeads');?>"><i class="fa fa-circle-o"></i> List Income Head</a></li>
                    </ul>
                </li>
               
                <li><a href="list_account.html"><i class="fa fa-circle"></i> Expense Heads</a>
                	<ul class="treeview-menu">

                    	 <li><a href="<?php echo basic_url('payment_heads/addExpenseHead')?>"><i class="fa fa-circle-o"></i> New Expense Head</a></li>
                         <li><a href="<?php echo basic_url('payment_heads/listExpenseHeads')?>"><i class="fa fa-circle-o"></i> List Expense Head</a></li>
                         
                    </ul>
                </li>
                
              </ul>
            </li>
           <?php }?>
                     <?php if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){?>

            <li class="treeview">
              <a href="#">
                <i class="fa fa-user-plus"></i> <span>Contacts</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="<?php echo basic_url('contact/addContact')?>"><i class="fa fa-circle-o"></i> Add Contact</a></li>
              	<li><a href="<?php echo basic_url('contact')?>"><i class="fa fa-circle-o"></i> List Contact</a></li>
              </ul>
            </li>
            <?php }?>
  <?php if($this->session->has_userdata('is_logged_in') && $this->session->userdata('is_logged_in') !== FALSE && $this->session->userdata('user_role') == USER_IS_ADMIN){?>
	<li class="treeview">
              <a href="#">
                <i class="fa fa-university"></i>
                <span>Sessions</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="<?php echo basic_url('sessions/addSession')?>"><i class="fa fa-circle-o"></i> Add Session</a></li>
                <li><a href="<?php echo basic_url('sessions')?>"><i class="fa fa-circle-o"></i> Session List </a></li>
              </ul>
            </li>
            <?php }?>
            <li class="treeview">
              <a href="#">
                <i class="fa fa-money"></i> <span>Expenses</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">

              	<li><a href="<?php echo basic_url('expenses');?>"><i class="fa fa-circle-o"></i> List Expense</a></li>
                 <li><a href="<?php echo basic_url('expenses/addExpenses');?>"><i class="fa fa-circle-o"></i> Add Expense</a></li>
               
              </ul>
            </li>
            <!--end-->
            </ul>
        </section>
        <!-- /.sidebar -->
      </aside>
      