<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
 <style >

  table.dataTable thead tr {
   color: #fff;
  background: #00a65a;
  background-color: #00a65a;
}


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
.blue th {
   color: #fff;
  background:  #00c0ef;
  background-color:  #00c0ef;
}
.blue td {
	font-weight: bold;	  	
}

.modal-header {
  padding: 9px 15px;
  border-bottom: 1px solid #eee;
  background-color:#2fb3f5;
}

#div1 {
    overflow:scroll;
    max-height: 600px;
    width:100%;
}

#div1 table {
    width:100%;
    background-color:lightgray;
}

</style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Main content -->
    <section class="content">
      <h3>
        <?=$title?>
      </h3>

 	<div class="row">
		<!-- /.col -->
		<div class="col-md-10 col-sm-11 col-xs-12">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Obras Sociales Liquidadas</h3>

              <!-- /.box-tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <div class="mailbox-controls">
                <!-- Check all button -->
				<a href="<?php echo site_url("liquidaciones/fverliqui/".$lmes."/".$lanio) ?>"">
					<button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="fa fa-chevron-circle-left"></i>
					 </button>
				</a>	
                <div class="btn-group">
                  <button type="button" onclick="genpdf()" class="btn btn-default btn-sm"><i class="fa fa-file-pdf-o"></i></button>
                </div>
                <!-- /.btn-group -->

 
                <!-- /.pull-right -->
              </div>
              <div class="table-responsive mailbox-messages">
				<table id="example" class="table table-bordered table-hover">
                </table>
                <!-- /.table -->
              </div>
              <!-- /.mail-box-messages -->
            </div>
            <!-- /.box-body -->
            <div class="box-footer no-padding">
              <div class="mailbox-controls">
                <!-- Check all button -->
				
				<a href="javascript:window.history.go(-1);">
					<button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="fa fa-chevron-circle-left"></i>
					 </button>
				</a>	
                <div class="btn-group">
                  <button type="button" onclick="genpdf()" class="btn btn-default btn-sm"><i class="fa fa-file-pdf-o"></i></button>
                </div>
                <!-- /.btn-group -->

                <div class="pull-right">
					 <h4>Subtotal:
				 	<span id="lSubTotal" class="label label-info">
                       
					</span></h4>

                  <!-- /.btn-group -->
                </div>
                <!-- /.pull-right -->
              </div>
            </div>
          </div>
          <!-- /. box -->
        </div>
        <!-- /.col -->
    </div>
        <!-- /.col -->

		<!-- /.col -->
 	<div class="row">
		<!-- /.col -->
	    <div class="col-md-8">
          <div class="box box-success">
            <div class="box-header with-border">
              <h3 class="box-title">Descuentos de Liquidación</h3>

              <!-- /.box-tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
 
              <div class="table-responsive mailbox-messages">
                <table id="dtDesliqui"  class="table table-hover table-striped">
						  <thead>
							<tr>
							  <th>Cod</th>
							  <th>Descuento</th>
							  <th>Pdo Pasaje</th>
							  <th>Importe</th>						  
							  <th></th>						  							  
							</tr>
						  </thead>				
                  <tbody>
				  
							<?php $xTotalD=0;
								foreach ($desLiquis as $registro): ?>
						  
								<tr>
									<td><?= $registro->Cod_Descu ?></td>
									<td ><?= $registro->Descuento ?></td>								
									<td><?= $registro->PdoPasaje ?></td>
									<td class="text-right">
										
										<?php if (($registro->Importe) <=0): ?>
											<span class="badge bg-light-blue">		
										<?php else:?>		
											<span class="badge bg-yellow">	
										<?php endif;?>		
										<?= number_format($registro->Importe,2,",",".") ?>
											</span>
									</td>	
									<td></td>		
									<?php $xTotalD+=$registro->Importe; ?>
									
								</tr>
							<?php endforeach; ?>					  
                  </tbody>
                </table>
                <!-- /.table -->
              </div>
              <!-- /.mail-box-messages -->
            </div>
            <!-- /.box-body -->
            <div class="box-footer">
              <div class="row">
                <div class="col-sm-3 col-xs-6">
                  <div class="description-block border-right">
  
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-xs-6">
                  <div class="description-block border-right">
                    <span class="description-percentage text-yellow"><i class="fa fa-caret-left"></i> </span>
                    <h5 id="lSubTotal2" class="description-header">$ <?php echo number_format($totLiqui->Subtotal ,2,",","."); ?></h5>
                    <span class="description-text">Subtotal</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-xs-6">
                  <div class="description-block border-right">
                    <span class="description-percentage text-green"><i class="fa fa-caret-up"></i> </span>
                    <h5 class="description-header">$ <?php echo number_format($totLiqui->Descuentos ,2,",","."); ?></h5>
                    <span class="description-text">Descuentos</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-xs-6">
                  <div class="description-block">
                    <span class="description-percentage text-red"><i class="fa fa-caret-down"></i> </span>
                    <h5 class="description-header">$ <?php echo number_format($totLiqui->Total ,2,",","."); ?></h5>
                    <span class="description-text">Total</span>
                  </div>
                  <!-- /.description-block -->
                </div>
              </div>
              <!-- /.row -->
            </div>
            <!-- /.box-footer -->
			
			
          </div>
          <!-- /. box -->
    </div> 
        <!-- /.col -->
    <div class="col-md-4">		
		

          <div class="box box-default">
            <div class="box-header with-border">
              <h3 class="box-title">Liquidación</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="row">
                <div class="col-md-12">
                  <div class="chart-responsive">
                    <canvas id="pieChart" height="150"></canvas>
                  </div>
                  <!-- ./chart-responsive -->
                </div>
  
              </div>
              <!-- /.row -->
            </div>
            <!-- /.box-body -->
			<?php $Sumo= $totLiqui->Descuentos+$totLiqui->Total ;
				if ($Sumo > 0) {
					$Porc2=($totLiqui->Descuentos /$Sumo)*100;
					$Porc3=($totLiqui->Total/$Sumo )*100;}
				else {
					$Porc2=0;
					$Porc3=0;
				}
					?>
            <div class="box-footer no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li><a href="">Total Obras Sociales Liquidadas
                  <span class="pull-right text-yellow"><i class="fa fa-angle-down"></i> $ <?php echo number_format($totLiqui->Subtotal ,2,",","."); ?></span></a></li>
                <li><a href="">Descuentos Aplicados <span class="pull-right text-red"><i class="fa fa-angle-up"></i><?=number_format($Porc2,2)?>%</span></a>
                </li>
                <li><a href="">Total Liquidado
                  <span class="pull-right text-green"><i class="fa fa-angle-left"></i><?=number_format($Porc3,2)?>%</span></a></li>
              </ul>
            </div>
            <!-- /.footer -->
          </div>
          <!-- /.box -->		
		
		
	</div>

        <div class="modal fade" id="modal-detalle">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="Titulo-modal"></h4>
              </div>
              <div class="modal-body">
				
					<div id="detalle_factu">

					
				</div>
				
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-primary " data-dismiss="modal">Cerrar</button>

              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>
        <!-- /.modal -->
	</div>

		<!-- /.col -->
 	<div class="row">
		<!-- /.col -->
	    <div class="col-md-8">
          <div class="box box-danger">
            <div class="box-header with-border">
              <h3 class="box-title">Conceptos No Descontados (Saldos Pendientes)</h3>

              <!-- /.box-tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
 
              <div class="table-responsive mailbox-messages">
                <table id="dtDesliqui"  class="table table-hover table-striped">
						  <thead>
							<tr>
							  <th>Cod</th>
							  <th>Descuento</th>
							  <th>Pdo Pasaje</th>
							  <th>Importe</th>						  
							  <th></th>						  							  
							</tr>
						  </thead>				
                  <tbody>
				  
							<?php $xTotalD=0;
								foreach ($desRojos as $registro): ?>
						  
								<tr>
									<td><?= $registro->Cod_Descu ?></td>
									<td ><?= $registro->Descuento ?></td>								
									<td><?= $registro->PdoPasaje ?></td>
									<td class="text-right">
										
										<?php if (($registro->Importe) <=0): ?>
											<span class="badge bg-light-blue">		
										<?php else:?>		
											<span class="badge bg-yellow">	
										<?php endif;?>		
										<?= number_format($registro->Importe,2,",",".") ?>
											</span>
									</td>	
									<td></td>		
									<?php $xTotalD+=$registro->Importe; ?>
									
								</tr>
							<?php endforeach; ?>					  
                  </tbody>
                </table>
                <!-- /.table -->
              </div>
              <!-- /.mail-box-messages -->
            </div>
            <!-- /.box-body -->
 
			
			
          </div>
          <!-- /. box -->
    </div> 
        <!-- /.col -->

 </div> 
        <!-- /.row -->


  </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
