<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

   <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0
    </div>
    <strong>Copyright Circulo Médico de Catamarca &copy; 2019  Todos los derechos reservados.
  </footer>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="<?= base_url('css/bower_components/jquery/dist/jquery.min.js')?>"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?= base_url('css/bower_components/bootstrap/dist/js/bootstrap.min.js')?>"></script>

  <script src="<?= base_url('js/moment-with-locales.min.js') ?>"></script>  
  
  <script src="<?= base_url('js/bootstrap-datetimepicker.min.js') ?>"></script>

<!-- DataTables -->
<script src="<?= base_url('css/bower_components/datatables.net/js/jquery.dataTables.min.js')?>"></script>
<script src="<?= base_url('css/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js')?>"></script>
<!-- SlimScroll -->
<script src="<?= base_url('css/bower_components/jquery-slimscroll/jquery.slimscroll.min.js')?>"></script>
<!-- FastClick -->
<script src="<?= base_url('css/bower_components/fastclick/lib/fastclick.js')?>"></script>
<!-- ChartJS -->
<script src="<?= base_url('css/bower_components/chart.js/Chart.js')?>"></script>

<!-- AdminLTE App -->
<script src="<?= base_url('js/adminlte.min.js')?>"></script>

  <!-- Cargo un js se viende del controlador-->    
	<?php $this->load->view($pie_js); ?>		

</body>
</html>
