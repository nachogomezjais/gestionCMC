  <style>
  table.dataTable thead tr {
   color: #fff;
  background: #33aecc;
  background-color: #33aecc;
}
</style>

  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Content Header (Page header) -->

  
      <!-- Main content -->
    <section class="content">
     
 	<div class="row">
		<!-- /.col -->
        <div class="col-md-9">
          <div class="box box-success with-border">
            <div class="box-header with-border">
              <h3 class="box-title" id="p1" ></h3>
			  
              <!-- /.box-tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding ">
               <div class="mailbox-controls">
                <!-- Check all button -->
                <div class="btn-group">
                  <button type="button" onclick="genpdf()" class="btn btn-default btn-sm"><i class="fa fa-file-pdf-o"></i></button>
                </div>
                <!-- /.btn-group -->
              <div class="box-tools pull-right">
					<label for="buscar" class="col-sm-4 control-label hidden-xs ">Periodo</label>
					<div id="buscar" class="input-group input-group-sm " style="width: 150px;">
						<input id="datetimepicker4" type="text" name="table_search" class="form-control pull-right" placeholder="Periodo"  value="<?= $Mes.'/'.$Anio?>">

					  <div class="input-group-btn">
						<button  id="btn-buscar"  type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
					  </div>
					</div>			  
              </div>
 
                <!-- /.pull-right -->
              </div>

              <div class="table-responsive mailbox-messages">
                <table  id="liquimensual" class="table table-hover ">
                  <thead>
                    <tr>
                      <th>Liquid.</th>
                      <th>Fecha</th>
                      <th>Recibo</th>
                      <th>SubTotal</th>
                      <th>Desc.</th>
                      <th>Total</th>
                      <th>LiqCMC</th>
                      <th>LMes</th>
                      <th>LAño</th>
                      <th>LNro</th>
                      <th>Ver Liq</th>					  
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th colspan="5">Total Periodo:</th>
                      <th colspan="2"></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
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

 </div>
 	


	  
  </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  