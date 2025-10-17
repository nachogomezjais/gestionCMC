  <style>
  table.dataTable thead tr {
   color: #fff;
  background: #f39c12;
  background-color: #f39c12;}
</style>

  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Main content -->
    <section class="content">
     
 	<div class="row">
		<!-- /.col -->
        <div class="col-md-11">
          <div class="box box-warning with-border">
            <div class="box-header with-border">
              <h3 class="box-title text-green" id="p1"  ></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding ">
				<div class="mailbox-controls">
					<!-- Check all button -->
				  <div class="btn-group">
					  <button type="button" onclick="genpdf()" class="btn btn-default btn-sm"><i class="fa fa-file-pdf-o"></i></button>
				  </div>
				  <div class="box-tools pull-right">
						<label for="buscr" class="col-sm-4 control-label">Periodo</label>
						<div id="buscar" class="input-group input-group-sm " style="width: 150px;">
							<input id="datetimepicker4" type="text" name="table_search" class="form-control pull-right" placeholder="Periodo"  value="<?= $Mes.'/'.$Anio?>">

						  <div class="input-group-btn">
							<button  id="btn-buscar"  type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
						  </div>
						</div>			  
				  </div>
              <!-- /.box-tools -->
				</div>

				
              <div class="table-responsive mailbox-messages">
                <table  id="liquimensual" class="table table-hover ">
                  <thead>
                    <tr>
                      <th>Presentacion</th>
                      <th>Obra Social</th>
                      <th>Sanatorio</th>
                      <th>Tipo</th>
                      <th>Unid.Paga</th>
                      <th>TUG</th>
                      <th>TUH</th>
                      <th>Total</th>
					  <th>id_tipo</th>
                      <th>idpres</th>							  
                      <th>idos</th>							  					  
                      <th>idsan</th>
					  <th>VerFac</th>	
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th colspan="5" class="text-right">Total Periodo:</th>
                      <th colspan="2"></th>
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
  