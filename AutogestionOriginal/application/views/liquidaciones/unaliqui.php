<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                                        <p class="mb-md-0">Liquidaciones</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Analytics</p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap">
                  <button type="button" class="btn btn-light bg-white btn-icon mr-3 d-none d-md-block"  >
                    <i class="mdi mdi-download text-muted"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
		  
 
		  
       <div class="row justify-content-md-center" >		  
           <div class="col-lg-8 col-sm-10 grid-margin stretch-card">
              <div class="card ">
                <div class="card-body">
                  <h4 class="card-title">Obras Sociales Liquidadas</h4>
				  <div class="table-responsive">
                    <table id="dtOSliqui"  class="table table-hover "   >
					

					
                      <thead>
                        <tr>
                            <th>Pdo Fac</th>
                            <th>Nro.O.S.</th>
                            <th>Sigla</th>
                            <th>Nro.Pres</th>
                            <th>%Liq</th>
                            <th>Tipo.Fac</th>
                            <th>Honor.</th>							
                            <th>Gastos</th>														
                            <th>Total</th>														
                            <th>Ver+</th>																					
                        </tr>
                      </thead>
                      <tbody>
					  	<?php $xTotal=0;
							foreach ($osLiquis as $registro): ?>
					  
							<tr>
								<td><?= $registro->Periodo ?></td>
								<td><?= $registro->Id_OS ?></td>								
								<td><?= $registro->Sigla ?></td>
								<td><?= $registro->Nro_Pres ?></td>								
								<td class="text-right"><?= $registro->Porcentaje ?></td>								
								<td class="text-right"><?= $registro->Tipo ?></td>																
								<td class="text-right"><?= $registro->TUH ?></td>								
								<td class="text-right"><?= $registro->TUG ?></td>								
								<td class="text-right">
								<?php if (($registro->TUH + $registro->TUG) <=0): ?>
										<label class="badge badge-danger">
								<?php else:?>		
										<label class="badge badge-success">
								<?php endif;?>		
								<?= number_format($registro->TUH + $registro->TUG,2,",",".") ?></label></td>								
								<td> 
									<button type='button' class='btn btn-outline-info btn-xs' aria-label='Profile'> <i class='mdi mdi-eye' aria-hidden='true'></i></button>
								</td>
								<?php $xTotal+=$registro->TUH + $registro->TUG; ?>
							</tr>
						<?php endforeach; ?>	
                      </tbody>
                    </table>
                  </div>
				  
				  
<div class="card-footer text-right">
   Total Facturado:  <label class="badge badge-info"><h4>$ <?php echo number_format($xTotal,2,",","."); ?> </h4></label>
  </div>
	
				  
				  

				  
				  
				
              </div>
            </div>
</div>
</div>
     <div class="row justify-content-md-center" >		 
            <div class="col-lg-6 col-sm-8 col-md-10 col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
				
                  <h4 class="card-title">Descuentos Aplicados</h4>
                  <p class="card-description">
                    Liquidacion Nro:
                  </p>
                  <div class="table-responsive">
                    <table id="dtDesliqui"  class="table table-hover" >
                      <thead>
                        <tr>
                          <th>Cod</th>
                          <th>Descuento</th>
                          <th>Pdo Pasaje</th>
                          <th>Importe</th>						  
                        </tr>
                      </thead>
                      <tbody>

					  	<?php $xTotal=0;
							foreach ($desLiquis as $registro): ?>
					  
							<tr>
								<td><?= $registro->Cod_Descu ?></td>
								<td><?= $registro->Descuento ?></td>								
								<td><?= $registro->PdoPasaje ?></td>
								<td class="text-right">
								<?php if (($registro->Importe) <=0): ?>
										<label class="badge badge-success">								
								<?php else:?>		
										<label class="badge badge-danger">
								<?php endif;?>		
								<?= number_format($registro->Importe,2,",",".") ?></label></td>								
								<?php $xTotal+=$registro->Importe; ?>
								</td>
							</tr>
						<?php endforeach; ?>	
        						
                      </tbody>
                    </table>
                  </div>
				  
                </div>
  <div class="card-footer text-right">
	  Total Descuentos:  <label class="badge badge-info"><h4>$ <?php echo number_format($xTotal,2,",","."); ?> </h4></label>
  </div>
				
				
              </div>
            </div>		  
		  

			
          </div>

  
          