<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">



      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">Menú Principal</li>
        


		<li class="<?=$xMenu[0]?>">
		  <a href="<?= base_url('user/bienvenido')?>">
			<i class="fa fa-dashboard"></i> <span>Inicio </span>
		  </a>
		</li>

        <li class="<?=$xMenu[1]?>">
			<a href="<?= base_url('mensajescrear/fcrearmensaje')?>">
				<i class="fa fa-money"></i> <span>Publicar Mensaje</span>
			</a>
		</li>		

        <li class="<?=$xMenu[2]?>">
			<a href="<?= base_url('mensajescrear/listarmensajes')?>">
				<i class="fa fa-edit"></i> <span>Mensajes Publicados</span>
			</a>
		</li>				
   
 
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>
