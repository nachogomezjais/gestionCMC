
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Bienvenido 
      </h1>
          <div class="pull-right btn-group">
					 <p>Acceso Directo a:</p>		  
					  <a href="<?= base_url('liquidaciones_por_periodo')?>" class="btn btn-info btn-xs" role="button">Liquidación</a>
					  <a href="<?= base_url('facturaciones_por_periodo')?>" class="btn btn-warning btn-xs" role="button">Facturación</a>					  
					  <a href="<?= base_url('nomenclador_consultas/C/0')?>" class="btn btn-success btn-xs" role="button">Nomencladores</a>					  					  
		  </div>	  
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Info boxes -->
      <div class="row">
        
        
		<div class="col-md-3 col-sm-6 col-xs-12">
          
		  <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="ion ion-ios-people-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Usuario</span>
              <span class="info-box-number"><?=$usuario?></span>
            </div>
            <!-- /.info-box-content -->
			
          </div>
          <!-- /.info-box -->
		  
        </div>
        <!-- /.col -->

        <div class="col-md-3 col-sm-6 col-xs-12">

          <div class="info-box">
		   <!--<a href="http://www.cirmedcat.org.ar/pdfqrcmc/index.php?mp=<?//= $matri_prov?>" target="_blank"> </a>-->
		   <a href="http://cirmedcat.org.ar/legajos/?mp=<?= $usuario_osep->clave?>" target="_blank" >
		   
            <span class="info-box-icon bg-yellow"><i class="ion ion-person"></i></span>
			
            <div class="info-box-content">
              
			  <!--<span class="info-box-text">Generar</span>
				<span class="info-box-number">Constancia de Acreditación</span>-->
			  <span class="info-box-text">Mi</span>
              <span class="info-box-number">Legajo</span>
			  
            </div>
            <!-- /.info-box-content -->
			</a>
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

        <div class="col-md-3 col-sm-6 col-xs-12">

          <div class="info-box">
		   <a href="http://www.cirmedcat.org.ar/dptos/index.html" target="_blank">
            <span class="info-box-icon bg-green"><i class="ion ion-home"></i></span>
			</a>
            <div class="info-box-content">
              <span class="info-box-text">Consultar</span>
              <span class="info-box-number">Reservas de Departamentos</span>
              
            </div>
            <!-- /.info-box-content -->
			
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

 <?php if ($grupo=='comision'): ?>
        <div class="col-md-3 col-sm-6 col-xs-12">

          <div class="info-box">
		   <a href="http://www.cirmedcat.org.ar/admin/" target="_blank">
            <span class="info-box-icon bg-green"><i class="ion ion-stats-bars"></i></span>
			</a>
            <div class="info-box-content">
              <span class="info-box-text">Ingreso a</span>
              <span class="info-box-number">Admin CMC</span>
              
            </div>
            <!-- /.info-box-content -->
			
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
  <?php endif; ?>
        <!-- /.col -->

        <!-- /.col -->

        <!-- fix for small devices only -->

        <!-- /.col -->

        <!-- /.col -->
      </div>
      <!-- /.row -->

     <div class="row">
        <div class="col-md-4">

		  <?php foreach ($qcertificaciones as $registro): ?>	
			  <!-- Info Boxes Style 2 -->
			  <?php if ($registro->estado === '3'): ?>
				<div class="info-box bg-red">
			  <?php elseif ($registro->estado === '2'): ?> 						
				<div class="info-box bg-yellow">			  
			  <?php else: ?> 			  
				<div class="info-box bg-aqua">	
			  <?php  endif; ?>					  				
				<span class="info-box-icon"><i class="ion ion-ios-pricetag-outline"></i></span>
				<div class="info-box-content">
				  <span class="info-box-text"><?= $registro->especialidad ?></span>
				  <span class="info-box-text">Matricula Espec: <?= $registro->Matri_espec ?></span>				  
				  <span class="info-box-number">Vence el <?= $registro->fecha_venc ?></span>

				</div>
				<!-- /.info-box-content -->
			  </div>
			<?php endforeach; ?>			  								  		  

		  
          <!-- /.info-box -->
        </div>
       <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="ion ion-ios-gear-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">OSEP </span>
              <span class="info-box-number"><small>Usuario: </small> <?= $usuario_osep->usuario ?> </span>
              <span class="info-box-text">Clave Inicial: </small><?= $usuario_osep->clave ?>

					<a href="https://www.osep.gob.ar/osep/?page_id=3312" target="_blank"  class="btn btn-warning btn-xs" role="button">Acceso a OSEP</a>				  
			</span>			  
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->		
		
     </div>
 

          <div class="row">
                <div class="col-12 col-md-8 col-sm-12">


              <div class="alert alert-danger alert-dismissible">
              <!--  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button> -->
                <h1><i class="icon fa fa-info"></i> Validación de Datos Personales</h1>
                <h3><p>Estimados socio: <br>
                Con el fin de mantener nuestra base de datos actualizada, solicitamos valide sus datos personales, para el beneficio de todos.
                
                             Saludos Cordiales Comisión Directiva                            
                </p></h3>
                <h2><a href="http://cirmedcat.org.ar/legajos/?mp=<?= $usuario_osep->clave?>" target="_blank" > VALIDAR</a> </h2> 
			<!--	<h4><a href="https://forms.gle/9HHDy7eaKBiypsVf8" target="_blank"> Formulario de Actualización de Datos</a> </h4> -->
              </div>

				</div>
			<!-- /.col -->		
				<br>
			</div>


      <!-- desde aqui -->

           <div class="row">
                <div class="col-12 col-md-6 col-sm-12">
					   <!-- AREA CHART -->
					  <div class="box box-primary">
						<div class="box-header with-border">
						  <h3 class="box-title">Liquidación Mensual</h3>

						  <div class="box-tools pull-right">
							<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
							</button>
							<button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
						  </div>
						</div>
						<div class="box-body">
						  <div class="chart">
							<canvas id="salesChart" style="height:250px"></canvas>
						  </div>
						</div>
						<!-- /.box-body -->
					  </div>
					  <!-- /.box -->
                </div>
 
                <div class="col-12 col-md-6 col-sm-12">
				  <!-- LINE CHART -->
				  <div class="box box-info">
					<div class="box-header with-border">
					  <h3 class="box-title">Facturación Mensual</h3>

					  <div class="box-tools pull-right">
						<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
						</button>
						<button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
					  </div>
					</div>
					<div class="box-body">
					  <div class="chart">
						<canvas id="lineChart" style="height:250px"></canvas>
					  </div>
					</div>
					<!-- /.box-body -->
				  </div>
				  <!-- /.box -->
			</div>				
                <!-- /.col -->
           </div>
              <!-- /.row -->
        <!-- /.col -->



      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
