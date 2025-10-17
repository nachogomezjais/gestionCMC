<?php defined('BASEPATH') OR exit('No direct script access allowed');?>			  
    <div class="container tm-mt-big tm-mb-big">
      <div class="row">
        <div class="col-12 mx-auto tm-login-col">
          <div class="tm-bg-primary-dark tm-block tm-block-h-auto">
            <div class="row">
              <div class="col-12 text-center">
                <h2 class="tm-block-title mb-4">Bienvenido al Sitio de Autogestión, Ingrese</h2>
              </div>
            </div>
            <div class="row mt-2">
              <div class="col-12">
<?php
	$attributes = array('class' => 'tm-login-form', 'id' => 'myform');
	echo form_open('', $attributes);	 
				echo isset($_SESSION['auth_message']) ? '<div class="alert alert-danger" role="alert">'.$_SESSION['auth_message'].'</div>' : FALSE; ?>
			  
			  

                  <div class="form-group">
                    <label for="username">Usuario</label>
					<?php
                    	$data=array( 'type'=>'text', 'class'=>'form-control validate', 'id'=>'username', 'name'=>'username', 'placeholder'=>'Usuario','required'=>'required');
						echo form_input($data);  					?>
                  </div>
                  <div class="form-group mt-3">
                    <label for="password">Clave</label>
					<?php
                    	$data=array('type'=>'password', 'class'=>'form-control validate', 'id'=>'password', 'name'=>'password', 'placeholder'=>'Password','required'=>'required');
						echo form_password($data); ?>
                  </div>
                  <div class="form-group mt-4">
                    <button
                      type="submit"
                      class="btn btn-primary btn-block text-uppercase"
                    >
                      Ingresar
                    </button>
                  </div>
                  <button class="mt-5 btn btn-primary btn-block text-uppercase">
                    Olvido su Clave?
                  </button>
   <?php echo form_close(); ?>
   
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
