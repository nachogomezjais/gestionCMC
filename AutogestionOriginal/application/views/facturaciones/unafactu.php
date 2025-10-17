<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
 
       <div class="container">
			<div class="col-12 tm-block-col-titulo">
                <div class="tm-bg-bloqtitu-tabla  tm-block-titulo tm-block-taller ">
					<div class="view   d-flex justify-content-between align-items-center">
						<h2 class="tm-block-title">Facturación</h2>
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

						<table id="FacEnca"  class="table  table-hover "   >
						  <thead>
							<tr>
								<th>Obra Social</th>
								<th>2-O.S.A.P.M 1-1820</th>
								<th>Fecha Cierre</th>
								<th>10/07/2018</th>
								<th>Presentacion</th>
								<th>1-Ambulatorio</th>
								<th>Categoria</th>							
								<th>B</th>														
								<th></th>														
							</tr>
						  </thead>
						  <tbody>
						  </tbody>
						</table>
				
			</div>			   
			
			<div class="col-12 tm-block-col-titulo">
					
                    <div class="tm-bg-primary-dark tm-block-ampliado tm-block-taller tm-block-scroll">

						<table id="dtFactu"  class="table table-font-reducido  table-hover "   >
						  <thead>
							<tr>
								<th>NroOrden</th>
								<th>Fecha</th>
								<th>NroAfil</th>
								<th>Apellido Nombre</th>
								<th>CodNom</th>
								<th>Nomenclador</th>
								<th>Cant</th>								
								<th>Honor.</th>							
								<th>Gasto</th>														
								<th>Total</th>														
							</tr>
						  </thead>
						  <tbody>
						  </tbody>
						</table>
						
					</div>
			</div>	
			<div class="col-12 tm-block-col-titulo">
				<div class="tm-bg-bloqtitu-tabla  tm-block-titulo tm-block-taller ">				
	<!--				<h2 class="tm-block-title-monto"><?php echo number_format($xTotal,2,",","."); ?></h2>	-->																 
					<h2 class="tm-block-title-dere">Total Facturación: $</h2>
				</div>
			</div>		
			
		</div>	
 
		  
