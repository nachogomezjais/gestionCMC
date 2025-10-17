<?php defined('BASEPATH') OR exit('No direct script access allowed');?>			  
<div class="login-box">
  <div class="login-logo">
	<img src="<?= base_url('images/logocmc3.png') ?>">	
	
  </div>
  <!-- /.login-logo -->
  <div class="register-box-body">
    <p class="login-box-msg"><?php echo lang('forgot_password_heading');?></p>
	<p><?php echo sprintf(lang('forgot_password_subheading'), $identity_label);?></p>
<?php echo form_open("user/olvide_clave");?>

      <div class="form-group has-feedback">

      	<?php echo form_input($identity);?>
        <span class="glyphicon glyphicon-envelope  form-control-feedback"></span>
      </div>
	
      <div class="row">
        <div class="col-xs-4">

        </div>
        <div class="col-xs-4">

        </div>

        <!-- /.col -->
        <div class="col-xs-4">
          <?php  echo form_submit('submit', 'Enviar',"class='btn btn-warning btn-block btn-flat'");?>
        </div>
        <!-- /.col -->
      </div>
<?php echo form_close();?>
	<br>
    <div class="text-center text-red">
      <?php echo $message;?>
    </div>

 
  </div>
  <!-- /.form-box -->
</div>
<!-- /.login-box -->


