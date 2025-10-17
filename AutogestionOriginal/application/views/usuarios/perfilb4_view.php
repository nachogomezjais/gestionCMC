 <?php defined('BASEPATH') OR exit('No direct script access allowed');?>			  
   <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

   <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Perfil de Usuario
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">


      <div class="row">
        <div class="col-md-3">

          <!-- Profile Image -->
          <div class="box box-primary">
            <div class="box-body box-profile">
              <img class="profile-user-img img-responsive img-circle" src="<?= base_url('images/user-azul.png')?>" alt="User profile picture">

              <h3 class="profile-username text-center"><?= $usuario;?></h3>

              <p class="text-muted text-center">Socio Circulo Médico de Catamarca</p>

              <ul class="list-group list-group-unbordered">
                <li class="list-group-item">
                  <b>Matricula Provincial</b> <a class="pull-right"><?= $matri_prov;?></a>
                </li>
                <li class="list-group-item">
                  <b>Matricula Nacional</b> <a class="pull-right"><?= $matri_nac;?></a>
                </li>
              </ul>

              <a href="<?= base_url('user/cambio_clave')?>"  class="btn btn-primary btn-block"><b>Cambiar Clave</b></a>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

          <!-- About Me Box -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Especialidades</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
			  <?php foreach ($qcertificaciones as $registro): ?>	
				  <!-- Info Boxes Style 2 -->
					<!-- /.info-box-content -->
 					 <strong><i class="fa fa-book margin-r-5"></i> <?= $registro->especialidad ?></strong>					
					  <p class="text-muted">
						Matricula Espec: <?= $registro->Matri_espec ?> 
					  </p>

					  <p class="text-muted">
						Vencel el <?= $registro->fecha_venc ?> 
					  </p>
					  <hr>
					

			<?php endforeach; ?>			  								  		  

            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
        <div class="col-md-6">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Datos de Usuario</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
			<?php echo form_open();?>
                  <div class="form-group">
                    <label for="inputEmail" class="col-sm-2 control-label">Email</label>

                    <div class="col-sm-10">
						<?PHP
							$data=array( 'type'=>'email', 'class'=>'form-control validate', 'id'=>'email', 'name'=>'email','value'=>$email,'required'=>'required', 'autofocus'=>'autofocus','placeholder'=>'Email' );
							echo form_input($data );  							
							echo form_hidden('email_original', $email);
						?>

                    </div>
                  </div>
                  <div class="form-group">
                    <div class="col-sm-offset-2 col-sm-10">
                      <div class="checkbox">
                        <label>
                          <input type="checkbox"> Estoy de Acuerdo <a href="#">con los terminos y condiciones </a>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="col-sm-offset-2 col-sm-10">
                      <button type="submit" class="btn btn-danger">Modificar</button>
                    </div>
                  </div>
			<?php echo form_close();?>
			
            </div>
              <!-- /.box-body -->
          </div>
          <!-- /.box-primary -->
		  <div id="mensaje">	
		  </div>	
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
