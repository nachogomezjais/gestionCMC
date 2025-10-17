
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <!-- Main content -->
    <section class="content">
     
      <div class="row">
        
		
		<!-- /.col -->
        <div class="col-md-9">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Mensajes</h3>

    
              <!-- /.box-tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <div class="mailbox-controls">
                <!-- /.btn-group -->
                <button type="button" class="btn btn-default btn-sm"><i class="fa fa-refresh"></i></button>
                <!-- /.pull-right -->
              </div>
              <div class="table-responsive mailbox-messages">
                <table class="table table-hover table-striped">
                  <tbody>

					<?php foreach ($dmensajes as $registro): ?>

                  <tr>
					<?php if ($registro['Leida']==1): ?>
						<td class="mailbox-star"><a href="#"><i class="fa fa-star text-yellow"></i></a></td>					
					<?php else: ?>
						<td class="mailbox-star"><a href="#"><i class="fa fa-star-o text-yellow"></i></a></td>					
					<?php endif;?>

                    <td class="mailbox-name"><a href="<?php echo base_url().'mensajesver/fUnmensaje/'.$registro['Id'];?>"><?=$registro['Titulo']; ?></a></td>
                    <td class="mailbox-subject"><?=$registro['Copete']; ?> </td>

                    <td class="mailbox-date"><?=$registro['Tiempo']; ?></td>
                  </tr>

					
					<?php endforeach; ?>					  
				  

                  </tbody>
                </table>
                <!-- /.table -->
              </div>
              <!-- /.mail-box-messages -->
            </div>
            <!-- /.box-body -->
            <div class="box-footer no-padding">
              <div class="mailbox-controls">
                <!-- Check all button -->
                <!-- /.btn-group -->
                <button type="button" class="btn btn-default btn-sm"><i class="fa fa-refresh"></i></button>

                <!-- /.pull-right -->
              </div>
            </div>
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
  