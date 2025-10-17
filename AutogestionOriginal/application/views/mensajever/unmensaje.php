
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <!-- Main content -->
    <section class="content">
     
      <div class="row">

        <div class="col-md-9">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Mensaje </h3>

              <div class="box-tools pull-right">
                <a href="javascript:history.back(-1);" class="btn btn-box-tool" data-toggle="tooltip" title="Mensajes"><i class="fa fa-chevron-left"></i></a>
              </div>
            </div>
            <!-- /.box-header -->
			<?php foreach ($dmensaje as $registro): ?>
			
				<div class="box-body no-padding">
				  <div class="mailbox-read-info">
					<h3><?=$registro['Titulo']; ?></h3>
					<h5> CMC
					
					  <span class="mailbox-read-time pull-right"><?=$registro['Fecha']; ?></span></h5>
				  </div>
				  <!-- /.mailbox-read-info -->

             <div class="mailbox-controls with-border text-center">
                <div class="btn-group">
                <a href="javascript:history.back(-1);" class="btn btn-default btn-sm" data-toggle="tooltip" data-container="body" title="Atras"><i class="fa fa-reply"></i></a>									  
                </div>
              </div>

				  <div class="mailbox-read-message">
					<?=$registro['Noticia'];?>
				  </div>
				  <!-- /.mailbox-read-message -->
				</div>
				<!-- /.box-body -->
			<?php endforeach; ?>					  			
  
            <div class="box-footer">
			
              <div class="box-tools pull-right">
				<h5> Publicó:  <?=$registro['Autor']; ?> 
                <a href="javascript:history.back(-1);" class="btn btn-box-tool" data-toggle="tooltip" title="Mensajes"><i class="fa fa-chevron-left"></i></a> </h5>
              </div>
            </div>
            <!-- /.box-footer -->
          </div>
          <!-- /. box -->
        </div>
        <!-- /.col -->        

      </div>
      <!-- /.row -->

	  
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  