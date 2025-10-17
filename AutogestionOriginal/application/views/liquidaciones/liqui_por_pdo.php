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
                  <button type="button" onclick="genpdf()" class="btn btn-warning bg-white btn-icon mr-3  d-md-block">
                    <i class="mdi mdi-file-pdf text-muted"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
		  
          <div class="row">
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card">
                
                <div class="card-body">
                  <h4 class="card-title">Filtrar por Periodo</h4>
                  <p class="card-description">
                    
                  </p>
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
                </div>
				
              </div>
            </div>
            
            <div class="col-md-9 stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title" id="p1">Liquidaciones del Periodo: </p>
                  <div class="table-responsive">
                    <table id="liquimensual" class="table table-striped table-bordered dt-responsive nowrap">
                      <thead>
                        <tr>
                            <th>Liquid</th>
                            <th>Fecha</th>
                            <th>Recibo</th>
                            <th>Subtotal</th>
                            <th>Desc.</th>
                            <th>Total</th>
                            <th>LiqCMC</th>							
                            <th>Lmes</th>							
                            <th>LAnio</th>							
                            <th>LNro</th>							
                            <th>Ver Liq</th>														
                        </tr>
						</thead>
					<tbody>
					</tbody>						
					<tfoot>
						<tr>
							<th colspan="5" style="text-align:right">Total Periodo:</th>
							<th> </th>
							<th></th>
							<th></th>
							<th></th>
							<th></th>							
							<th></th>														
						</tr>
								
					</tfoot>							
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
		  

