 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Mensajes publicados por Usted</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Id</th>				
                  <th>Titulo</th>
                  <th>Resumen</th>
                  <th>Fecha</th>
                  <th>Visitas</th>				  				  
                  <th>Ver</th>
                  <th>Borrar</th>

                </tr>
                </thead>
                <tbody>
				<?php foreach ($qmensajes as $registro): ?>				
				
					<tr>
					  <td><?=$registro->id; ?></td>					
					  <td><?=$registro->titulo; ?></td>
					  <td><?=$registro->copete; ?> </td>
					  <td><?=$registro->fechacreacion ?></td>
					  <td><?=$registro->visitas ?></td>					  					  
					  <td> <p data-placement="top" data-toggle="tooltip" title="Ver"><button class="btn btn-primary btn-xs" id="ver" ><span class="glyphicon glyphicon-eye-open"></span></button></p></td>
					  <td>
					  <p data-placement="top" data-toggle="tooltip" title="Delete"><button class="btn btn-danger btn-xs"  id="delete"   ><span class="glyphicon glyphicon-trash"></span></button></p>
					  </td>

					</tr>
				
				<?php endforeach; ?>						  						  				
 
                </tbody>
              </table>
    <br/>
   <?php if($this->session->flashdata('Success')){ ?>
        <div class="alert alert-success">
            <a href="#" class="close" data-dismiss="alert">&times;</a>
            <strong>Resultado!</strong> <?php echo $this->session->flashdata('Success'); ?>
        </div>
   <?php } ?>
			  
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
	  </div>
	  <!-- /.col -->
  </div>
  <!-- /.row -->
 </section>		  
</div>