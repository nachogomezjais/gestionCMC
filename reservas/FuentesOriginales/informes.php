<?php   
	include("referenciascss.php");
?>
    <!-- Page Wrapper -->
    <div id="wrapper">
            <!-- Begin Page Content -->
            <div class="container-fluid">
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
						<div class="card-header"><h4 class="m-0 font-weight-bold text-primary"> Informe Estad&iacutestico </h4> <small class="float-sm-right">
						</div>						
                        <div class="card-body">
						
						<?php  
							include ('informepormesa.php');	
						?>					
  
                        </div>
                    </div>
            </div>
            <!-- /.container-fluid -->
    </div>
<?php
include("referenciasjs.php");
?>