<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
 <style >

  table.dataTable thead tr {
  color: #fff;
  background: #f39c12;
  background-color: #f39c12;
  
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
  background: #00a65a;
  background-color: #00a65a;
}
.blue td {
	font-weight: bold;	  	
}

</style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Main content -->
    <section class="content">

 	<div class="row">
		<!-- /.col -->
		<div class="col-md-11 col-sm-11 col-xs-12">
          <div class="box box-primary">
            <div class="box-header with-border">
				<!-- /.box-header -->
				<div class="box-body no-padding">
				  <table class="table blue">
					<tr>
					  <th>Periodo</th>
					  <th>Presentación</th>				  
					  <th>Obra Social</th>
					  <th>Sanatorio</th>

					</tr>
					<tr>
					  <td><?=$encaFactu->Mes_Fac."/".$encaFactu->Anio_Fac ?> </td>
					  <td><?=$encaFactu->presentacion."-".$encaFactu->des_presentacion ?></td>
					  <td><?=$encaFactu->IDObraSocial."-".$encaFactu->sigla ?></td>
					  <td><?=$encaFactu->CodigoSanatorio."-".$encaFactu->Sanatorio ?></td>				  
					</tr>
				  </table>
				</div>
				<!-- /.box-body -->

              <!-- /.box-tools -->
            </div>
			
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <div class="mailbox-controls">
                <!-- Check all button -->
				<a href="<?php echo site_url("facturaciones/fverfacpdo/".$fmes."/".$fanio) ?>">
					<button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="fa fa-chevron-circle-left"></i>
					 </button>
				</a>	
                <!-- /.btn-group -->

 
                <!-- /.pull-right -->
              </div>
			  <!-- tabla -->
              <div class="table-responsive mailbox-messages">
                <table id="dtDesliqui"  class="table table-hover table-striped">
						  <thead>
							<tr>
							  <th>Sanatorio</th>							
							  <th>Cod</th>
							  <th>Descripción</th>
							  <th>Cant.</th>							  
							  <th>Honor.</th>
							  <th>Gastos</th>						  
							  <th>Categ.</th>						  							  
							  <th>Total</th>						  							  							  
							</tr>
						  </thead>				
                  <tbody>
				  
							<?php $xTotalD=0;
								foreach ($resuFactu->result() as $registro): ?>
						  
								<tr>
									<?php if(($registro->codigosanatorio) > 0) : ?>
										<td><?= $registro->codigosanatorio.' - '.$registro->sanatorio ?></td>
									<?php else : ?>
										<td></td>									
									<?php endif; ?>		
									<td><?= $registro->nomcodigo ?></td>
									<td ><?= $registro->nomdescripcion ?></td>								
									<td><?= $registro->Cantidades ?></td>
									<td><?= $registro->honorarios ?></td>									
									<td><?= $registro->gastos ?></td>									
									<td><?= $registro->categoria ?></td>									
									<td><?= $registro->total ?></td>									
									
								</tr>
							<?php endforeach; ?>					  
                  </tbody>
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
                <!-- /.btn-group -->

                <div class="pull-right">
	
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
		<div class="col-md-11 col-sm-11 col-xs-12">
          <div class="box box-primary">
            <div class="box-header with-border">


              <!-- /.box-tools -->
            </div>
			
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <div class="mailbox-controls">
                <!-- Check all button -->
				<a href="<?php echo site_url("facturaciones/fverfacpdo/".$fmes."/".$fanio) ?>">
					<button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="fa fa-chevron-circle-left"></i>
					 </button>
				</a>	
                <!-- /.btn-group -->

 
                <!-- /.pull-right -->
              </div>
              <div class="table table-responsive ">
				<table id="dtFactu" class="table table-bordered table-hover table-condensed">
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
                <!-- /.btn-group -->

                <div class="pull-right">
					 <h4>Total:
				 	<span id="lSubTotal" class="label label-info">
                      $ <?php echo number_format($totFactu ,2,",","."); ?> 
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



  </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
