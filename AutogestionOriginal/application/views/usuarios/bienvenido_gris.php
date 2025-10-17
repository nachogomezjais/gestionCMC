        <div class="container">
		
            <div class="row">
                <div class="col">
                    <p class="tm_texto_01 mt-5 mb-5">Bienvenido, <b><?= $usuario;?></b></p>
                </div>
            </div>
            <!-- row -->
            <div class="row tm-content-row">
                <div class="col-sm-12 col-md-12 col-lg-6 col-xl-6 tm-block-col">
                    <div class="tm-bg-primary-dark tm-block tm-block-taller">
                        <h2 class="tm-block-title">Datos Útiles</h2>

            <div class="tm-product-table-container">
				<table class="table tm-table-small tm-product-table">
                <tbody>
					<?php foreach ($qmasinfo as $registro): ?>										
				
					  <tr>
						<td class="tm-product-name"><?= $registro->Descripcion ?></td>
						<td class="tm-product-name"><?= $registro->Valor ?></td>						
						<td class="text-center">
						  <a href="#" class="tm-product-delete-link">
							<i class="far fa-bookmark tm-product-delete-icon"></i>
						  </a>
						</td>
					  </tr>
				  
					<?php endforeach; ?>			  				  										  
                </tbody>
              </table>
            </div>
            <!-- table container -->
						
						
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-6 col-xl-6 tm-block-col">
                    <div class="tm-bg-primary-dark tm-block tm-block-taller tm-block-overflow">
                        <h2 class="tm-block-title">Especialidades</h2>

			<div class="tm-product-table-container">
				<table class="table tm-table-small tm-product-table">
					<tbody>
					<?php foreach ($qcertificaciones as $registro): ?>										
				
					  <tr>
						<td class="text-center">
						  <a href="#" class="tm-product-delete-link">
							<i class="far fa-calendar-plus tm-product-delete-icon"></i>
						  </a>
						</td>
					  
						<td class="tm-product-name"><?= $registro->especialidad ?></td>
						<?php if ($registro->estado === '3'): ?>	
							<td class="tm-product-name">Vence el <?= $registro->fecha_venc ?></td>					
						<?php elseif ($registro->estado === '2'): ?> 																	
							<td class="tm-product-name">Vence el <?= $registro->fecha_venc ?></td>					
						<?php else: ?> 																		
							<td class="tm-product-name">Vence el <?= $registro->fecha_venc ?></td>											
						<?php  endif; ?>																											
					  </tr>
				  
					<?php endforeach; ?>			  				  										  
                </tbody>
              </table>
            </div>
            <!-- table container -->						
						
						

                    </div>
                </div>
				
				
            </div>

			
		</div>
		
