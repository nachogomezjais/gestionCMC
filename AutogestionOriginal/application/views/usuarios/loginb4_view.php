<?php defined('BASEPATH') OR exit('No direct script access allowed');?>		
  <!-- Content Wrapper. Contains page content -->

 

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-12" style="background: url('<?= base_url('images/cmclogin.jpg')?>'); background-repeat: no-repeat; background-size: cover;">
				  <!-- Widget: user widget style 1 -->
          <div class="box_trasnparente box-widget widget-user" >

	  
<div class="login-box"  >
  <div class="login-logo">

	<img src="<?= base_url('images/logocmc3.png') ?>">	
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <p class="login-box-msg">Ingrese Usuario y Contraseña</p>

	<?php
		$attributes = array('class' => 'tm-login-form', 'id' => 'myform');
		echo form_open('', $attributes);	 ?>

		<div class="form-group has-feedback">
			<?php
				$data=array( 'type'=>'text', 'class'=>'form-control validate', 'id'=>'username', 'name'=>'username','value'=>'','required'=>'required', 'autofocus'=>'autofocus','placeholder'=>'DNI', 'onkeypress'=>'return isNumber(event)' );
				echo form_input($data );  					?>
            <span class="glyphicon glyphicon-user form-control-feedback"></span>				
		</div>
		
		<div class="form-group has-feedback">
			<?php
				$data=array('type'=>'password', 'class'=>'form-control validate', 'id'=>'password', 'name'=>'password', 'required'=>'required','data-eye'=>'data-eye','placeholder'=>'Clave');
				echo form_password($data); ?>
				<span class="glyphicon glyphicon-lock form-control-feedback"></span>				
		</div>
	  

      <div class="row">
        <div class="col-xs-8">
          <div class="checkbox icheck">
            <label>
              <!-- <input id="" name=""  type="checkbox"> Recordar -->
              <?php echo lang('login_remember_label', 'remember');?>			  
		      <?php echo form_checkbox('remember', '1', FALSE, 'id="remember"');?>
            </label>
          </div>
        </div>
        <!-- /.col -->
        <div class="col-xs-4">
          <button type="submit" class="btn btn-primary btn-block btn-flat">Login</button>
        </div>
        <!-- /.col -->
      </div>



   <?php echo form_close(); ?>
	<div class="social-auth-links text-center">
			<?php	echo isset($_SESSION['auth_message']) ? '<div class="alert alert-danger" role="alert">'.$_SESSION['auth_message'].'</div>' : FALSE; ?>
		
	</div>

 <a href="<?= base_url('user/olvide_clave')?>">Olvidó su clave ?</a>
  


  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

          </div>
          <!-- /.widget-user -->
		</div>
	  </div>

	</section>

