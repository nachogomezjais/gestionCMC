<h1><?php echo lang('forgot_password_heading');?></h1>
<p><?php echo sprintf(lang('forgot_password_subheading'), $identity_label);?></p>

<div id="infoMessage"><?php echo $message;?></div>

<?php echo form_open("auth/forgot_password");?>

      <p>
      	<label for="identity"><?php echo (($type=='email') ? sprintf(lang('forgot_password_email_label'), $identity_label) : sprintf(lang('forgot_password_identity_label'), $identity_label));?></label> <br />
      	<?php echo form_input($identity);?>
      </p>

      <p><?php echo form_submit('submit', lang('forgot_password_submit_btn'));?></p>

<?php echo form_close();?>


<?php defined('BASEPATH') OR exit('No direct script access allowed');?>			  
<div class="login-box">
  <div class="login-logo">
	<img src="<?= base_url('images/logocmc3.png') ?>">	
  </div>
  <!-- /.login-logo -->
  <div class="register-box-body">
    <p class="login-box-msg"><?php echo lang('forgot_password_heading');?></p>

<?php echo form_open("auth/forgot_password");?>

		<div class="form-group has-feedback">
			<?php
				echo form_input($identity );  					?>
            <span class="glyphicon glyphicon-user form-control-feedback"></span>				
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



