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

              <p class="text-muted text-center">Administración Circulo Médico de Catamarca</p>


              <a href="<?= base_url('user/cambio_clave')?>"  class="btn btn-primary btn-block"><b>Cambiar Clave</b></a>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

          <!-- About Me Box -->
  
          <!-- /.box -->
        </div>
        <!-- /.col -->
 
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
