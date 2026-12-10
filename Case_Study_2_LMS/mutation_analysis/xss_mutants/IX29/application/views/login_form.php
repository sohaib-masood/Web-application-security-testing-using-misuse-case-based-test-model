<!DOCTYPE html>
<html>
  <head>
    <title>COMAND | Log in</title>
    <?php $this->load->view('components/header_includes'); ?>
  </head>
  <body class="login-page">
    <div class="login-box">
      <div class="login-logo">
        <a href="http://www.eiglou.com" target="_blank"><img src="<?php echo asset_url(); ?>images/final.png"></a>
      </div><!-- /.login-logo -->
      <div class="login-box-body">
        <p class="login-box-msg">Sign in to start your session</p>
        <form action="<?php echo basic_url('dashboard/load'); ?>" method="post" name="signin-form" id="signin-form">
          <div class="form-group has-feedback">
            <input type="email" class="form-control" placeholder="Username" name="user_name" id="user_name"  value="<?php echo set_value('user_name', '', FALSE); ?>" />
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
            <input type="password" class="form-control" placeholder="Password" name="password" id="password"  value="<?php echo set_value('password'); ?>" />
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
          <div class="row">
            <div class="col-xs-8">
             
            </div><!-- /.col -->
            <div class="col-xs-4">
              <button type="button" onClick="validateForm();" class="btn btn-primary btn-block btn-flat">Sign In</button>
            </div><!-- /.col -->
          </div>
        </form>

		
       <div class="err_msg">
		<?php 
			echo "<p>". $this->session->flashdata('error_msg') . "</p>";
		?>
       </div>

      </div><!-- /.login-box-body -->
      <div class="login-copyyright">Developed & Maintained by <a href="http://www.eiglou.com" target="_blank">Eiglou</a>.</div>
    </div><!-- /.login-box -->    

    <?php $this->load->view('components/footer_includes'); ?>
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
	  function validateForm(){
		 var user_name = document.getElementById('user_name').value;
		if(user_name == ""){
			alert("Please Enter Valid User name!");
			document.getElementById('user_name').focus();
			return false;
		}
		 var password = document.getElementById('password').value;
		if(password == ""){
			alert("Password can not be empty!");
			document.getElementById('password').focus();
			return false;
		}
			document.forms["signin-form"].submit();
		  
		  
		  }
    </script>
  </body>
</html>
