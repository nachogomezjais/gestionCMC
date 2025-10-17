  <style>
  table.dataTable thead tr {
   color: #fff;
  background: #f39c12;
  background-color: #f39c12;}
  
.blue th {
   color: #fff;
  background:  #E8E3E3;
  background-color:  #E8E3E3;
}
.blue td {
   color: #4E4949;
  background: #E8E3E3;
  background-color:  #E8E3E3;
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
        <div class="col-md-6">
          <div class="box box-warning with-border">
            <div class="box-header with-border">
              <h3 class="box-title text-green" id="p1"  ></h3>

              <div class="box-tools pull-right">
					<div id="buscar" class="input-group input-group-sm " style="width: 150px;">
						<input id="datetimepicker4" type="text" name="table_search" class="form-control pull-right" placeholder="Periodo"  value="<?= $Anio?>">

					  <div class="input-group-btn">
						<button  id="btn-buscar"  type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
					  </div>
					</div>			  

				
              </div>
			  
			  
			  
			  
              <!-- /.box-tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding ">
 
              <div class="table-responsive mailbox-messages">
                <table  id="liquimensual" class="table table-hover table-striped">
                  <thead>
                    <tr>
                      <th>Mes Liq</th>
                      <th>Año Liq</th>
                      <th>Nro Liq</th>
                      <th>id Gan</th>					  
                      <th>Descripcion</th>					  					  
                      <th>Nro Recibo</th>					  
                      <th>Monto Hon.</th>
                      <th>Imp.Retenido</th>
                   </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th colspan="5" class="text-right">Total Periodos:</th>
                      <th colspan="3" class="text-right"></th>
                    </tr>
                  </tfoot>
                  <tbody>
                  </tbody>
                </table>
                <!-- /.table -->
              </div>
              <!-- /.mail-box-messages -->
            </div>
            <!-- /.box-body -->
            <div class="box-footer no-padding">
  
            </div>
          </div>
          <!-- /. box -->
		  
		  
		  
		  
        </div>
        <!-- /.col -->

              <div class="col-12 col-md-6 col-sm-12">
					   <!-- AREA CHART -->
					  <div class="box box-primary">
						<div class="box-header with-border">
						  <h3 class="box-title">Impuestos a las Ganancias</h3>

						  <div class="box-tools pull-right">
							<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
							</button>
							<button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
						  </div>
						</div>
						<div class="box-body">
						  <div id="GContenedor" class="chart">
							<canvas id="salesChart" style="height:250px"></canvas>
						  </div>
						</div>
						<!-- /.box-body -->
					  </div>
					  <!-- /.box -->
                </div>

	</div>
    <!-- /.row --> 	
 	  
  </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  