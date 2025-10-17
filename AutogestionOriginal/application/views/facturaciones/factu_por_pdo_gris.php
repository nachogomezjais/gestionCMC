<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
	<div class="container mt-5">
      <div class="row tm-content-row">
        <div class="col-sm-12 col-md-12 col-lg-4 col-xl-4 tm-block-col">
			<div class="tm-bg-primary-dark tm-block tm-block-periodo-categories">
            <h2 class="tm-block-title">Filtrar por Periodo</h2>

                 <form class="forms-inline">
				<!--	<div class="input-group mb-3">
					  <input type="text" class="form-control" id="datetimepicker4" placeholder="Periodo" aria-label="Periodo a Filtrar" aria-describedby="basic-addon2" value="04/2019">
					  <div class="input-group-append">
						<button onclick="RefreshTable()" class="btn btn-outline-secondary" type="button">Buscar</button>
					  </div>
					</div> -->
					
                  <div class="form-group">
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="Periodo" aria-label="Periodo Liquidado" id="datetimepicker4" value="<?= $Mes.'/'.$Anio?>" >
                      <div class="input-group-append">
                        <button  onclick="RefreshTable()" class="btn btn-sm btn-primary" type="button">Buscar</button>
                      </div>
                    </div>
                  </div>
					
                  </form>			
			  

            <!-- table container -->
          </div>
        </div>
	  
	  
        <div class="col-sm-12 col-md-12 col-lg-8 col-xl-8 tm-block-col">
	
          <div class="tm-bg-primary-dark tm-block tm-block-products">

<!--Card image-->
  <div
    class="view  narrower py-2 mx-4 mb-3 d-flex justify-content-between align-items-center">


 <p class="tm-block-title-botones" id="p1">Facturaciones del Periodo: </p>

    <div>
      <button type="button" onclick="genpdf()" class="btn-table btn-primary">
        <i class="fas fa-file-pdf mt-2"></i>
      </button>
    </div>

  </div>
  <!--/Card image-->
		   
  
		   
		   
            <div class="tm-product-table-container">
              <table id="liquimensual"  class="table table-hover tm-table-small tm-product-table">
                <thead>
                  <tr>
                    <th scope="col">Cod</th>
                    <th scope="col">Obra Social</th>
                    <th scope="col">Presen</th>
                    <th scope="col">Sanatorio</th>
                    <th scope="col">Hon</th>					
					<th scope="col">Gtos</th>					
                    <th scope="col">Total</th>					
                            <th>cod_os</th>							
                            <th>nro_pres</th>							
                            <th>cod_san</th>							

					
                    <th scope="col">&nbsp;</th>
					
                  </tr>
                </thead>
                <tbody>
                </tbody>
					<tfoot>
						<tr>
							<th colspan="4" style="text-align:right">Total Periodo:</th>
							<th colspan="2" style="text-align:right"> </th>
							<th></th>
							<th></th>
							<th></th>
							<th></th>							
							<th></th>														
						</tr>
								
					</tfoot>							
				
              </table>
            </div>
            <!-- table container -->
          </div>
        </div>
		
		
      </div>
    </div>
	
