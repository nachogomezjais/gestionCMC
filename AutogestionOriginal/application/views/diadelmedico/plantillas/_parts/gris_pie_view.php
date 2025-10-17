<?php defined('BASEPATH') OR exit('No direct script access allowed');?>


        <footer class="tm-footer row tm-mt-small">
            <div class="col-12 font-weight-light">
                <p class="text-center text-white mb-0 px-4 small">
                    Copyright &copy; <b>2019</b> Circulo Médico de Catamarca. Todos los derechos reservados. 
                    
                    Programación y Diseño: <a rel="nofollow noopener" href="#" class="tm-footer-link">?</a>
                </p>
            </div>
        </footer>
    </div>

  <script src="<?= base_url('js/jquery-3.4.0.min.js') ?>"></script>   
    <!-- https://jquery.com/download/ -->
<!--    <script src="<?= base_url('js/moment.min.js')?>"></script> -->
    <!-- https://momentjs.com/ 
    <script src="js/Chart.min.js"></script> -->
    <!-- http://www.chartjs.org/docs/latest/ -->
    <script src="<?= base_url('js/bootstrap.min.js')?>"></script>
    <!-- https://getbootstrap.com/ -->
    <script src="<?= base_url('js/tooplate-scripts.js')?>"></script>

  <script src="<?= base_url('js/jquery.dataTables.js') ?>"></script>
  <script src="<?= base_url('js/datatables.min.js') ?>"></script>
<script src="<?= base_url('css/DataTables-css/js/dataTables.bootstrap4.min.js') ?>"></script>
   
  <script src="<?= base_url('js/moment-with-locales.min.js') ?>"></script>  
  
  <script src="<?= base_url('js/bootstrap-datetimepicker.min.js') ?>"></script>
	
	
    <?php $this->load->view($pie_js); ?>	
</body>

</html>