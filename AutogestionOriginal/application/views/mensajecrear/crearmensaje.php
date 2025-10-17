
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <!-- Main content -->
    <section class="content">
     
      <div class="row">

        <div class="col-md-9">

          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Mensajes
                <small>a enviar a los Socios </small>
              </h3>
              <!-- tools box -->
              <div class="pull-right box-tools">
                <button type="button" class="btn btn-info btn-sm" data-widget="collapse" data-toggle="tooltip"
                        title="Collapse">
                  <i class="fa fa-minus"></i></button>

              </div>
              <!-- /. tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body pad">
			
			<?php  echo form_open('mensajescrear/fRegistroMensaje'); ?>
					<div class="form-group">			
						<label for="titulo">Titulo</label>					
						<?php 
						$data_name = array(
							'name' => 'titulo',
							'id' => 'titulo',
							'placeholder' => 'Ingrese Titulo maximo 150 Caracteres',
							'type' => 'text',
							'class' => 'form-control',
							'required' => 'required',							
							'maxlength' => '150'
							);
							echo form_input($data_name);
						?>
					</div>
				<!--
					<div class="form-group">			
						<label for="titulo">Titulo Reducido</label>					
						<?php 
						$data_name = array(
							'name' => 'titulocorto',
							'id' => 'titulocorto',
							'placeholder' => 'Ingrese Titulo Reducido  Maximo 45 Caracteres',
							'type' => 'text',
							'class' => 'form-control',
							'required' => 'required',														
							'maxlength' => '45'
							);
							echo form_input($data_name);
						?>
					</div>  -->
					
					<div class="form-group">			
						<label for="titulo">Resumen</label>					

						<?php
							$data_textarea = array(
							'name' => 'copete',
							'id' => 'copete',							
							'rows' => 3,
							'cols' => 80,
							'required' => 'required',																					
							'class' => 'form-control',							
							'placeholder' => 'Ingrese Resumen  Maximo 250 Caracteres',							
							'maxlength' => '250'							
							);
							echo form_textarea($data_textarea);					
						?>

					</div>
					
					<div class="form-group">			
						<label for="titulo">Mensaje</label>					
						<?php
							$data_textarea = array(
							'name' => 'noticia',
							'id' => 'noticia',							
							'rows' => 120,
							'cols' => 80,
							'required' => 'required'																					
							);
							echo form_textarea($data_textarea);					
						?>
					</div>	
					<!-- Date -->
					  <div class="form-group">

						<label>Fecha de Vencimiento:</label>
						<div class="input-group date">
						  <div class="input-group-addon">
							<i class="fa fa-calendar"></i>
						  </div>
						  <?php	
							$data_name = array(
								'type'=>'text',
								'class'=>'form-control pull-right',
								'id'=>'fechavencimiento',
								'name'=>'fechavencimiento',
								'value'=>$fechavencimiento
								);
							echo form_input($data_name);
							?>		

						</div>
						<!-- /.input group -->
					  </div>
					  <!-- /.form group -->					
    <br/>
   <?php if($this->session->flashdata('Success')){ ?>
        <div class="alert alert-success">
            <a href="#" class="close" data-dismiss="alert">&times;</a>
            <strong>Enviado!</strong> <?php echo $this->session->flashdata('Success'); ?>
        </div>
   <?php } ?>
  
    <p class="error" style="color: red;"></p>
    <p class="results" style="color: green;"></p>
					
					<div class="form-group">	
					    <div class="col-xs-4">

						</div>	
					    <div class="col-xs-4">
							<?php  echo form_submit('submit', 'Registrar',"class='btn btn-warning btn-block btn-flat'");?>
						</div>	
						
					</div>	
              <?php echo form_close(); ?>
            </div>
          </div>
          <!-- /.box -->

        </div>
        <!-- /.col -->        

      </div>
      <!-- /.row -->

	  
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  