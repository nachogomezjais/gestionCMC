<style>
  img {
  border-radius: 30%;
}
</style>
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
  <section class="content-header">
      <h1>
        Carnet de Socio
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Inicio</a></li>
        <li class="active">Carnet Socio</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">  
	  <div class="row">  
          <div class="col-md-6">
              <!-- USERS LIST -->
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title">-</h3>

                  <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i>
                    </button>
                  </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body no-padding">
				  <div class="col-md-4">				
					  
						  <img src="<?= base_url($user_img)?>" alt="User Image" class="img-responsive ">
						  <a class="users-list-name" href="#"><p class="text-center"><?= $dSocio->trato.'. '.$dSocio->Nombre ?></p></a>
						  <span class="users-list-date"><p class="text-center">Nro Socio: <?= $dSocio->MatriculaProvincial ?></p></span>

					   <!-- /.users-list -->
					</div>	
					<div class="col-md-6">								
						<!-- /.box-header -->
						<div class="box-body">
						  <dl class="dl-horizontal">
							<dt>Nro Socio:</dt>
							<dd><?= $dSocio->IDNroInscripcion ?></dd>
							<dt>M.P.:</dt>
							<dd><?= $dSocio->MatriculaProvincial ?></dd>
							<dt>Apellido y Nombres:</dt>
							<dd><?= $dSocio->trato.'. '.$dSocio->Nombre ?></dd>
							<dt>DNI:</dt>
							<dd><?= $dSocio->Documento ?></dd>
							<dt>Fecha Inscrip:</dt>
							<dd><?= $dSocio->FechaInscrip ?></dd>
							
						  </dl>
						</div>
						<!-- /.box-body -->
					</div>
					<div class="col-md-2">	
					
						<img src="<?= base_url($imgqr)?>" alt="User Image" class="img-responsive ">
					</div>
                </div>
                <!-- /.box-body -->
                <div class="box-footer text-center">

                </div>
                <!-- /.box-footer -->
              </div>
              <!--/.box -->
            </div>
            <!-- /.col -->
	  </div>
            <!-- /.row -->
			
	  <div class="row">  
          <div class="col-md-6">
              <!-- USERS LIST -->
              <div class="box box-success">
                <div class="box-header with-border">
                  <h3 class="box-title">Grupo Familiar</h3>

                  <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i>
                    </button>
                  </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body no-padding">
	
					<div class="box-body table-responsive no-padding">
					  <table class="table table-hover">
						<tr>
						  <th>Miembro</th>
						  <th>Nombre</th>
						  <th>Fecha Nac.</th>
						  <th>Edad</th>
						  <th>DNI</th>
						</tr>
						<?php foreach ($grupofamiliar as $registro): ?>	
							<tr>
							  <td><?= $registro->Detalle ?></td>
							  <td><?= $registro->Nombre ?></td>
							  <td><?= $registro->FechaNac ?></td>
							  <td><span class="label label-success"><?= $registro->Edad ?></span></td>
							  <td><?= $registro->Documento ?></td>
							</tr>
						
						<?php endforeach; ?>			  								  		   
						
					  </table>
					</div>
					<!-- /.box-body -->	
					
                </div>
                <!-- /.box-body -->
                <div class="box-footer text-center">

                </div>
                <!-- /.box-footer -->
              </div>
              <!--/.box -->
            </div>
            <!-- /.col -->
	  </div>
            <!-- /.row -->		

     <!-- this row will not appear when printing -->
      <div class="row no-print">
        <div class="col-xs-6">

<!--
          <button type="button" class="btn btn-primary pull-right" style="margin-right: 5px;">
            <i class="fa fa-download"></i> Generar PDF
          </button> -->
        </div>
      </div>			
    </section>		  
            <!-- /.section content -->	
  </div>
  <!-- /.content-wrapper -->
  