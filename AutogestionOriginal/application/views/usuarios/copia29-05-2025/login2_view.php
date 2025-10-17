<?php

		

	
	$attributes = array('class' => 'pt-3', 'id' => 'myform');
	echo form_open('', $attributes);	 
				echo isset($_SESSION['auth_message']) ? '<div class="alert alert-danger" role="alert">'.$_SESSION['auth_message'].'</div>' : FALSE; ?>
	
                <div class="form-group">
                  <label for="username">Usuario</label>
                  <div class="input-group">
                    <div class="input-group-prepend bg-transparent">
                      <span class="input-group-text bg-transparent border-right-0">
                        <i class="mdi mdi-account-outline text-primary"></i>
                      </span>
                    </div>
					<?php
					    
                    	$data=array( 'type'=>'text', 'class'=>'form-control form-control-lg border-left-0', 'id'=>'username', 'name'=>'username', 'placeholder'=>'Usuario');
						echo form_input($data);  					?>
                  </div>
						<?php echo form_error('username') ; ?>
                </div>
                <div class="form-group">
                  <label for="password">Clave</label>
                  <div class="input-group">
                    <div class="input-group-prepend bg-transparent">
                      <span class="input-group-text bg-transparent border-right-0">
                        <i class="mdi mdi-lock-outline text-primary"></i>
                      </span>
                    </div>
					<?php
						
                    	$data=array('type'=>'password', 'class'=>'form-control form-control-lg border-left-0', 'id'=>'password', 'name'=>'password', 'placeholder'=>'Password');
						echo form_password($data); ?>
                  </div>
					<?php echo form_error('password') ; ?>				  
                </div>
                <div class="my-2 d-flex justify-content-between align-items-center">
					<div class="form-check">
                    <label class="form-check-label text-muted">
                      <?php	$data=array( 'class'=>'form-check-input');
							echo form_checkbox($data); ?>

                      Mantenerme conectado
                    </label>
                  </div>
                  <a href="#" class="auth-link text-black">Olvidó su Clave?</a>
                </div>
                <div class="my-3">
					<input class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" type="submit" value="Ingresar">

                </div>
				
				
    <?php echo form_close(); ?>
			  
