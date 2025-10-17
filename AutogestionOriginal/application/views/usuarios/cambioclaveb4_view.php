<?php defined('BASEPATH') OR exit('No direct script access allowed');?>			  
<div class="login-box">
  <div class="login-logo">
	<img src="<?= base_url('images/logocmc3.png') ?>">	
  </div>
  <!-- /.login-logo -->
  <div class="register-box-body">
    <p class="login-box-msg">Cambio de clave</p>

<?php echo form_open("user/cambio_clave");?>
      <div class="form-group has-feedback">

		<?php echo form_input($old_password);?>		
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
	
      <div class="form-group has-feedback">
        <?php echo form_input($new_password);?>
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <?php echo form_input($new_password_confirm);?>
        <span class="glyphicon glyphicon-log-in form-control-feedback"></span>
      </div>
      <div class="row">
        <div class="col-xs-4">

          <a href="<?= base_url($retorno)?>"  class="btn btn-primary btn-block btn-flat"><b>Volver</b></a>		  
        </div>
        <div class="col-xs-4">

        </div>
		
		<?php echo form_input($user_id);?>
        <!-- /.col -->
        <div class="col-xs-4">
          <?php  echo form_submit('submit', 'Cambiar',"class='btn btn-warning btn-block btn-flat'");?>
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



