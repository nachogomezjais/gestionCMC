<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">



      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">Menú Principal</li>
        


		<li class="<?=$xMenu[0]?>">
		  <a href="<?= base_url('bienvenido')?>">
			<i class="fa fa-dashboard"></i> <span>Inicio </span>
		  </a>
		</li>

        <li class="<?=$xMenu[1]?>">
			<a href="<?= base_url('liquidaciones_por_periodo')?>">
				<i class="fa fa-money"></i> <span>Liquidación</span>
			</a>
		</li>		

        <li class="<?=$xMenu[2]?>">
			<a href="<?= base_url('facturaciones_por_periodo')?>">
				<i class="fa fa-edit"></i> <span>Facturación</span>
			</a>
		</li>				
        

        <li class="treeview <?=$xMenu[3]?>">
          <a href="#">
            <i class="fa fa-laptop"></i>
            <span>Nomencladores</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class=" <?=$xMenu[4]?>" >
				<a href="<?= base_url('nomenclador_consultas/C/0')?>">
					<i class="fa fa-circle-o  text-aqua"></i>Consultas
				</a>
			</li>
			
            <li class=" <?=$xMenu[5]?>" >
				<a href="<?= base_url('nomenclador_osep/O/327')?>">
					<i class="fa fa-circle-o  text-aqua"></i>Nomenclador OSEP
				</a>
			</li>
            <li  class=" <?=$xMenu[6]?>" >
				<a href="<?= base_url('nomencladores_todos')?>">
					<i class="fa fa-circle-o text-aqua"></i>Nomencladores Todos
				</a>
			</li>

			
          </ul>
        </li> 

        <li class="treeview <?=$xMenu[7]?>">
          <a href="#">
            <i class="fa  fa-university"></i>
            <span>Impuestos</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class=" <?=$xMenu[8]?>" >
				<a href="<?= base_url('ingresos_brutos')?>">
					<i class="fa fa-circle-o  text-danger"></i>Ingresos Brutos
				</a>
			</li>
			
            <li class=" <?=$xMenu[9]?>" >
				<a href="<?= base_url('ganancias')?>">
					<i class="fa fa-circle-o  text-danger"></i>Ganancias
				</a>
			</li>

			
          </ul>
        </li> 		

        <li class="treeview <?=$xMenu[10]?>">
          <a href="#">
            <i class="fa fa-calendar"></i>
            <span>Resumen</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class=" <?=$xMenu[11]?>" >
				<a href="<?= base_url('liquidaciones_anuales')?>">
					<i class="fa fa-circle-o  text-yellow"></i>Liquidaciones Anuales
				</a>
			</li>
			
            <li class=" <?=$xMenu[12]?>" >
				<a href="<?= base_url('descuentos_anuales')?>">
					<i class="fa fa-circle-o  text-yellow"></i>Descuentos Anuales
				</a>
			</li>

			
          </ul>
        </li> 	

        <!--<li class="<?//=$xMenu[13]?>">
			<a href="<?//= base_url('mensajes')?>">
				<i class="fa  fa-send"></i> <span>Mensajes</span>
			</a>
		</li>-->
		
        <li class="<?=$xMenu[14]?>">
			<!--<a href="<? //= base_url('leyantiplus')?>">
				<i class="fa fa-warning"></i> <span>Ley Antiplus</span>
			</a>-->
			
			<a href="http://cirmedcat.org.ar/legajos/?mp=<?= $matri_prov?>" target="_blank" >
			
				<i class="fa fa-id-card"></i> <span>Mi Legajo</span> 
			</a>			
		</li>				
        <li class="<?=$xMenu[15]?>">
			<a href="<?= base_url('carnetsocio')?>">
				<i class="fa fa-user"></i> <span>Carnet de Socio</span>
			</a>

		</li>				

        <li class="<?=$xMenu[16]?>">
			<a href="<?= base_url('diadelmedico')?>">
				<i class="fa fa-user"></i> <span>Dia del Médico</span>
			</a>

		</li>				

      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>
