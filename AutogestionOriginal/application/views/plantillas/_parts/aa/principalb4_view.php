 <style>
#tablaae thead {
    font-family: Verdana;
    background-color: #ff851b;
    color: #fff;
    font-size: 12px;
}

#tablaae tbody {
    background-color: #ffff;
    color: #111111;
    font-size: 12px;
    font-family: Verdana;
}

#tablaae tfoot {
    background-color: #8a9597;
    color: #fff;
    font-size: 12px;
    font-family: Verdana;
}
</style>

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
		   <a href="http://cirmedcat.org.ar/legajos/?mp=<?= $matri_prov?>" target="_blank" >
		   
            <span class="info-box-icon bg-yellow"><i class="ion ion-person"></i></span>
			
            <div class="info-box-content">
              
			  <!--<span class="info-box-text">Generar</span>
				<span class="info-box-number">Constancia de Acreditación</span>-->
			  <span class="info-box-text">Mi</span>
              <span class="info-box-number">Legajo</span>
			  <span class="info-box-text" style="color:red;">Validación de Datos Personales </span>
			  <p style="color:red;">Con el fin de mantener nuestra base de datos actualizada, solicitamos valide sus datos personales, para el beneficio de todos.</p>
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
		
       <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="ion ion-ios-pricetag-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Día del Médico </span>

					<a style="color:black;" href="http://cirmedcat.org.ar/diadelmedico/?id=<?= $matri_prov?>" role="button" target="_blank" >Reserva tarjeta Cena/Asado día del Médico</a>
					
			</span>			  
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->			
		
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="info-box">
			<a href="#" data-toggle="modal" data-target="#ModalAE">
				<span class="info-box-icon bg-aqua"><i class="ion ion-ios-pricetag-outline"></i></span>
	            <div class="info-box-content">
					<!-- Button trigger modal -->
					<h4><p style="color:black;">Para Solicitar/Ver Plan de Pago Anticipos Especiales<p></h4>
					<h4 style="color:black;">Vigencia Febrero 2025</h4>
	            </div>
			</a>	
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->			
		
     </div>
 

<!-- Inicio  Modal -->
<div class="modal fade" id="ModalAE" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h3 class="modal-title" id="exampleModalLabel">Anticipos Especiales</h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
		<table id="tablaae" class="table table-bordered table-striped">
			 <thead class="thead-dark">
			    <tr>
			      <th scope="col">Monto</th>
				  <th scope="col">Cuotas</th>
			      <th scope="col">Valor Cta</th>
				  <th scope="col">Interés Aplicado</th>
			    </tr>
			 </thead>
			<tbody>
			    <tr>
			      <th scope="row">$ 1.000.000</th>
			      <td>12 Ctas</td>
			      <td>$104.167</td>
			      <td>25%</td>
			    </tr>
			    <tr>
			      <th scope="row">$ 1.000.000</th>
			      <td>18 Ctas</td>
			      <td>$76.389</td>
			      <td>37.5%</td>
			    </tr>
			    
			    <tr>
			      <th scope="row">$ 2.000.000</th>
			      <td>12 Ctas</td>
			      <td>$208.333</td>
			      <td>25%</td>
			    </tr>
			    <tr>
			      <th scope="row">$ 2.000.000</th>
			      <td>18 Ctas</td>
			      <td>$152.778</td>
			      <td>37.5%</td>
			    </tr>
				
			    <tr>
			      <th scope="row">$ 3.000.000</th>
			      <td>12 Ctas</td>
			      <td>$312.500</td>
			      <td>25%</td>
			    </tr>
			    <tr>
			      <th scope="row">$ 3.000.000</th>
			      <td>18 Ctas</td>
			      <td>$229.167</td>
			      <td>37.5%</td>
			    </tr>				
				
			    <tr>
			      <th scope="row">$ 4.000.000</th>
			      <td>12 Ctas</td>
			      <td>$416.667</td>
			      <td>25%</td>
			    </tr>
			    <tr>
			      <th scope="row">$ 4.000.000</th>
			      <td>18 Ctas</td>
			      <td>$305.556</td>
			      <td>37.5%</td>
			    </tr>	
				
			    <tr>
			      <th scope="row">$ 5.000.000</th>
			      <td>12 Ctas</td>
			      <td>$520.833</td>
			      <td>25%</td>
			    </tr>
			    <tr>
			      <th scope="row">$ 5.000.000</th>
			      <td>18 Ctas</td>
			      <td>$381.944</td>
			      <td>37.5%</td>
			    </tr>	
				
			    <tr>
			      <th scope="row">$ 6.000.000</th>
			      <td>12 Ctas</td>
			      <td>$625.000</td>
			      <td>25%</td>
			    </tr>
			    <tr>
			      <th scope="row">$ 6.000.000</th>
			      <td>18 Ctas</td>
			      <td>$458.333</td>
			      <td>37.5%</td>
			    </tr>					
				
			    <tr>
			      <th scope="row">$ 7.000.000</th>
			      <td>12 Ctas</td>
			      <td>$729.167</td>
			      <td>25%</td>
			    </tr>
			    <tr>
			      <th scope="row">$ 7.000.000</th>
			      <td>18 Ctas</td>
			      <td>$534.722</td>
			      <td>37.5%</td>
			    </tr>									
				
			</tbody>
		</table>

		Para Soicitar:<br>
		Enviar e-mail a secretariacmc@cirmedcat.org.ar, dirigida a dr. Néestor David Andrada - Secretario de Hacienda informando:<br>
		1- Monto solicitado<br>
		2- Cantidad de Cuotas<br>
		3- Nombre y Apellido de un Socio Garante Activo	
  
  
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>

      </div>
    </div>
  </div>
</div>
<!-- fin Modal -->

 
        <!--<div class="row">
            <div class="col-12 col-md-8 col-sm-12">
              <div class="alert alert-danger alert-dismissible">
                <h4><i class="icon fa fa-info"></i> Validación de Datos Personales</h4>
                <h5><p>Estimados socio: <br>
                Con el fin de mantener nuestra base de datos actualizada, solicitamos valide sus datos personales, para el beneficio de todos.
                
                             Saludos Cordiales Comisión Directiva                            
                </p></h5>
                <h3><a href="http://cirmedcat.org.ar/legajos/?mp=<?= $matri_prov?>" target="_blank" >Mi Legajo</a></h3> 
              </div>
			</div>
			<br>
		</div>-->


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

  
  
  
  