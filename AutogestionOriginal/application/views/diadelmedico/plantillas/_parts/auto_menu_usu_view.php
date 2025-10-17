        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item dropdown mr-1">
            <a class="nav-link count-indicator dropdown-toggle d-flex justify-content-center align-items-center" id="messageDropdown" href="#" data-toggle="dropdown">
              <i class="mdi mdi-calendar-clock mx-0"></i>
			  <?php if ($cer_vencida > 0): ?>
				 <span class="count"></span>
			  <?php endif;?>	
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="messageDropdown">
              <p class="mb-0 font-weight-normal float-left dropdown-header">Especialidades</p>
			  
				<?php foreach ($qcertificaciones as $registro): ?>
				  <a class="dropdown-item">
					<div class="item-thumbnail">
						<img src="<?= base_url('images/faces/medicina.png') ?>" alt="image" class="profile-pic"> 
					</div> 
					
					<div class="item-content flex-grow">
					  <h6 class="ellipsis font-weight-normal small-text"><?= $registro->especialidad ?>
					  </h6>
					  <?php if ($registro->estado === '3'): ?>
							<p class="font-weight-light small-text text-danger mb-0">
					  <?php elseif ($registro->estado === '2'): ?> 		
							<p class="font-weight-light small-text text-warning mb-0">
					  <?php else: ?> 		
							<p class="font-weight-light small-text text-primary mb-0">
					  <?php  endif; ?>
					  
						Vence el <?= $registro->fecha_venc ?>
					  </p>
					</div>
				  </a>
				<?php endforeach; ?>			  
			  
            </div>
          </li>
          <li class="nav-item dropdown mr-4">
            <a class="nav-link count-indicator dropdown-toggle d-flex align-items-center justify-content-center notification-dropdown" id="notificationDropdown" href="#" data-toggle="dropdown">
              <i class="mdi mdi-bell mx-0"></i>
			 <?php if ($alerta_menu > 0): ?>  
               <span class="count"></span>
             <?php endif;?>	
			</a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="notificationDropdown">
              <p class="mb-0 font-weight-normal float-left dropdown-header">Información</p>
			  
			  <?php foreach ($qmasinfo as $registro): ?>
				  <a class="dropdown-item">
					<div class="item-thumbnail">
					  <div class="item-icon bg-success">
						<i class="<?= $registro->icono ?>"></i>
					  </div>
					</div>
					<div class="item-content">
					  <h6 class="font-weight-normal"><?= $registro->Descripcion ?></h6>
					  <p class="font-weight-light small-text text-primary mb-0 ">
						<?= $registro->Valor ?>
					  </p>
					</div>
				  </a>
				<?php endforeach; ?>			  				  
            </div>
          </li>
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
               <img src="<?= base_url('images/faces/face5.jpg')?>" alt="profile"/> 
  
              <span class="nav-profile-name"><?=$usuario;?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item">
                <i class="mdi mdi-settings text-primary"></i>
                Configuración
              </a>
              <a class="dropdown-item"  href="logout">
                <i class="mdi mdi-logout text-primary"></i>
                Salir
              </a>
            </div>
          </li>
        </ul>