   <!-- Header Navbar: style can be found in header.less -->
   
   
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </a>



      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- Messages: style can be found in dropdown.less-->
		  	<?php if (empty($qmensajes)): ?>
				  <li class="dropdown messages-menu" data-toggle="tooltip" data-placement="bottom" title="Mensajes">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					  <i class="fa fa-envelope-o"></i>
					</a>
			<?php else: $Primero=true; ?>	
			  <li class="dropdown messages-menu">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">
				  <i class="fa fa-envelope-o"></i>

		  		<?php foreach ($qmensajes as $registro): ?>
						<?php if ($Primero): ?>
							  <span class="label label-success"><?=$registro['Cantidad']; ?></span>
							</a>
							
							
							<ul class="dropdown-menu">
							  <li class="header">Usted tiene <?=$registro['Cantidad']; ?> mensajes</li>
							  <li>
								<!-- inner menu: contains the actual data -->
								<ul class="menu">
							<?php $Primero=false; ?>
						<?php endif; ?>			
							  <li><!-- start message -->
								<a  href="<?php echo base_url().'mensajesver/fUnmensaje/'.$registro['Id'];?>">
								  <h4>
									<small><i class="fa fa-clock-o"></i><?=$registro['Tiempo']; ?></small>
								  </h4>
								  <p> <?=substr($registro['TituloCorto'],0,33); ?></p>
								</a>
							  </li>
							  <!-- end message -->
				<?php endforeach; ?>						  						  
							</ul>
						  </li>
				
						  <li class="footer"><a href="<?= base_url('mensajesver')?>">Ver todos los mensajes</a></li>
						</ul>
					  </li>

			<?php endif;?>
			


			
          <!-- Notifications: style can be found in dropdown.less -->
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"  data-toggle="tooltip" data-placement="bottom" title="Especialidades">
              <i class="fa fa-bell-o"></i>
              <span class="label label-warning"></span>
            </a>
            <ul class="dropdown-menu">
              <li class="header">Especialidades</li>
              <li>
                <!-- inner menu: contains the actual data -->
                 <!-- inner menu: contains the actual data -->
                <ul class="menu">
				  <?php foreach ($qcertificaciones as $registro): ?>				                  
					  <li><!-- start message -->
						<a href="#">
						  <h4>
						   <?php if ($registro->estado === '3'): ?>
								<i class="fa fa-warning text-red"></i> 					  
						  <?php elseif ($registro->estado === '2'): ?> 		
								<i class="fa fa-warning text-yellow"></i> 					  
						  <?php else: ?> 
								<i class="fa fa-warning text-aqua"></i> 					  
						  <?php  endif; ?>					  
							<?= $registro->especialidad ?>
						  </h4>
						  <p>Vence el <?= $registro->fecha_venc ?></p>
						</a>
					  </li>
				  <?php endforeach; ?>			  								  
                  <!-- end message -->
                </ul>
              </li>

            </ul>
			
         </li>


          <!-- Tasks: style can be found in dropdown.less -->
          <li class="dropdown tasks-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"  data-toggle="tooltip" data-placement="bottom" title="Tutoriales">
              <i class="fa fa-graduation-cap"></i>
              <span class="label label-danger">3</span>
            </a>
            <ul class="dropdown-menu">
              <li class="header">Tutorial</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  <li><!-- Task item -->
                    <a href="<?= base_url('tutorial/fvertutorial/0')?>">
                      <h3>
                        Olvidó la Clave
                        <small class="pull-right">15seg</small>
                      </h3>
                      <div class="progress xs">
                        <div class="progress-bar progress-bar-aqua" style="width: 15%" role="progressbar"
                             aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                          <span class="sr-only">15seg </span>
                        </div>
                      </div>
                    </a>
                  </li>
                  <!-- end task item -->
                  <li><!-- Task item -->
                    <a href="<?= base_url('tutorial/fvertutorial/1')?>">
                      <h3>
                        Consultar liquidaciones
                        <small class="pull-right">20seg</small>
                      </h3>
                      <div class="progress xs">
                        <div class="progress-bar progress-bar-green" style="width: 20%" role="progressbar"
                             aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                          <span class="sr-only">20seg</span>
                        </div>
                      </div>
                    </a>
                  </li>
                  <!-- end task item -->
                  <li><!-- Task item -->
                    <a href="<?= base_url('tutorial/fvertutorial/2')?>">
                      <h3>
                        Consultar Facturaciones
                        <small class="pull-right">10seg</small>
                      </h3>
                      <div class="progress xs">
                        <div class="progress-bar progress-bar-red" style="width: 10%" role="progressbar"
                             aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                          <span class="sr-only">10seg</span>
                        </div>
                      </div>
                    </a>
                  </li>
                  <!-- end task item -->
                </ul>
              </li>
            </ul>
          </li>
		  
 		  
		  
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="<?= base_url('images/user-azul.png')?>" class="user-image" alt="User Image">
              <span class="hidden-xs"><?=$usuario;?></span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="<?= base_url('images/user-azul.png')?>" class="img-circle" alt="User Image">

                <p>
                  <?=$usuario;?>
                  <small>Matriculado </small>
                </p>
              </li>
              <!-- Menu Body -->
 
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="<?= base_url('user/perfil')?>" class="btn btn-default btn-flat">Perfil</a>
                </div>
                <div class="pull-right">
                  <a href="<?= base_url('user/logout')?>" class="btn btn-default btn-flat">Cerrar Sesión</a>
                </div>
              </li>
            </ul>
          </li>
		  
		  
		  		  
        </ul>
      </div>
    </nav>
