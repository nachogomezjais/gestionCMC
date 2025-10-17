          <div class="row justify-content-md-center" >
 
 
 
           <div class="col-md-8 grid-margin stretch-card">
              <div class="card">
				  <div class="card-body">
                  <h4 class="card-title">Usuario: <?= $usuario;?></h4>
                  <div class="media">
                    <i class="mdi mdi-earth icon-md text-info d-flex align-self-center mr-3"></i>
                    <div class="media-body">
                      <p class="card-text">Bienvenido a la Página de Autogestión del Circulo Médico de Catamarca.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
		</div>
 
		  <div class="row">
		  
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
				  <div class="card-body">
                  <h4 class="card-title">Información</h4>
				  
                      <div class="d-flex flex-wrap justify-content-xl-between">
						<?php foreach ($qmasinfo as $registro): ?>						
						
							<div class="d-flex border-md-right flex-grow-1 align-items-left justify-content-left p-3 item">
							  <i class="mdi mdi-eye mr-3 icon-lg text-success"></i>
							  <div class="d-flex flex-column justify-content-around">
								<small class="mb-1 text-muted"><?= $registro->Descripcion ?></small>
								<h5 class="mr-2 mb-0"><?= $registro->Valor ?></h5>
							  </div>
							</div>
						<?php endforeach; ?>			  				  						
                      </div>
				  
				  
                </div>
              </div>
            </div>
			
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Especialidades</h4>
				  
                      <div class="d-flex flex-wrap justify-content-xl-between">
						<?php foreach ($qcertificaciones as $registro): ?>                        
							<div class="d-flex border-md-right flex-grow-1 align-items-left justify-content-left p-3 item">
								<?php if ($registro->estado === '3'): ?>							  
									<i class="mdi mdi-calendar-heart icon-lg mr-3 text-danger"></i>
								<?php elseif ($registro->estado === '2'): ?> 						
									<i class="mdi mdi-calendar-heart icon-lg mr-3 text-warning"></i>								
								<?php else: ?> 											
									<i class="mdi mdi-calendar-heart icon-lg mr-3 text-primary"></i>																
								<?php  endif; ?>									
							  <div class="d-flex flex-column justify-content-around">
								<small class="mb-1 text-muted"><?= $registro->especialidad ?></small>
								<div class="dropdown">
								  <a class="btn btn-secondary  p-0 bg-transparent border-0 text-dark shadow-none font-weight-medium" href="#" role="button" id="dropdownMenuLinkA"  aria-haspopup="true" aria-expanded="false">
									<h5 class="mb-0 d-inline-block">Vence el <?= $registro->fecha_venc ?></h5>
								  </a>
								</div>
							  </div>
							</div>
							
						<?php endforeach; ?>			  
                      </div>


                </div>
              </div>
            </div>
		  
		  
		  
		  
	 </div>
		  

  


