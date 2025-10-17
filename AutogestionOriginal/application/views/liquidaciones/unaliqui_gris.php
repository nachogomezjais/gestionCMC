<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
 <style >
 td.details-control {
    background: url('https://datatables.net/examples/resources/details_open.png') no-repeat center center;
    cursor: pointer;
}
tr.shown td.details-control {
    background: url('https://datatables.net/examples/resources/details_close.png') no-repeat center center;
}

div.dataTables_wrapper {
  width: auto;
  margin: 0 auto;
}
</style>
 
 
       <div class="container">
			<div class="col-12 tm-block-col-titulo">
                <div class="tm-bg-bloqtitu-tabla  tm-block-titulo tm-block-taller ">
					<div class="view   d-flex justify-content-between align-items-center">
						<h2 class="tm-block-title">Obras Sociales Liquidadas</h2>
						<div>
							<a href="javascript:window.history.go(-1);">
								<button type="button" class="btn-table btn-primary">
									<i class="fas fa-backward mt-1"></i>
								</button>
							</a>  
							<button type="button" onclick="genpdf()" class="btn-table btn-primary">
								<i class="fas fa-file-pdf mt-1"></i>
							</button>
						</div>

					</div>
				</div>
			</div>			   
			

					



					<div class="col-sm-12 col-md-12 col-lg-8 col-xl-8 tm-block-col-titulo">
						<table id="example" class="table-sm table-hover"   >
								
						</table>
					</div>




						


					<div class="col-12 tm-block-col-titulo">
						<div class="tm-bg-bloqtitu-tabla  tm-block-titulo tm-block-taller ">				
							<h2 class="tm-block-title-monto"><?php echo number_format($xTotal,2,",","."); ?></h2>																	
							<h2 class="tm-block-title-dere">Subtotal: $</h2>
						</div>
					</div>		
			<div class="row tm-content-row-der">		  					
			<div class="col-sm-12 col-md-12 col-lg-8 col-xl-8 tm-block-col-titulo">
                <div class="tm-bg-bloqtitu-tabla  tm-block-titulo tm-block-taller ">
					<div class="view   d-flex justify-content-between align-items-center">
						<h2 class="tm-block-title">Descuentos Aplicados</h2>
					</div>
				</div>
			</div>			   

					
					
			
                <div class="col-sm-12 col-md-12 col-lg-8 col-xl-8 tm-block-col-titulo ">
                    <div class="tm-bg-primary-dark tm-block-redu tm-block-taller tm-block-scroll ">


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

							<?php $xTotalD=0;
								foreach ($desLiquis as $registro): ?>
						  
								<tr>
									<td><?= $registro->Cod_Descu ?></td>
									<td style="word-wrap: break-word;min-width: 160px;max-width: 160px;"><?= $registro->Descuento ?></td>								
									<td><?= $registro->PdoPasaje ?></td>
									<td class="text-right">
										<h6>
										<?php if (($registro->Importe) <=0): ?>
												<label class="badge badge-success">								
										<?php else:?>		
												<label class="badge badge-danger">
										<?php endif;?>		
										<?= number_format($registro->Importe,2,",",".") ?></label>
										</h6>
									</td>								
									<?php $xTotalD+=$registro->Importe; ?>
									
								</tr>
							<?php endforeach; ?>	
									
						  </tbody>
						</table>


					</div>

				</div>	
			

					<div class="col-sm-12 col-md-12 col-lg-8 col-xl-8 tm-block-col-titulo">
						<div class="tm-bg-bloqtitu-tabla k tm-block-titulo tm-block-taller ">				
							<h2 class="tm-block-title-monto"><?php echo number_format($xTotalD,2,",","."); ?></h2>																	
							<h2 class="tm-block-title-dere">Descuentos: $</h2>
						</div>
					</div>		

					<div class="col-sm-12 col-md-12 col-lg-8 col-xl-8 tm-block-col-titulo">
						<div class="tm-bg-bloqtitu-tabla  tm-block-titulo tm-block-taller ">				
							<h2 class="tm-block-title-monto"><?php echo number_format($xTotal-$xTotalD,2,",","."); ?></h2>																	
							<h2 class="tm-block-title-dere">Total: $</h2>
						</div>
					</div>		
			</div>		
			
		</div>	
 
		  
