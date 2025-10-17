<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2019 <a href="" >Lic.Felix Cusipuma</a>. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Puna <i class="mdi mdi-panorama text-danger"></i></span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
</div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="<?= base_url('js/vendor.bundle.base.js') ?>"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <script src="<?= base_url('js/Chart.min.js') ?>"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?= base_url('js/off-canvas.js') ?>"></script>
  <script src="<?= base_url('js/hoverable-collapse.js') ?>"></script>
  <script src="<?= base_url('js/template.js') ?>"></script>
  <!-- endinject -->
  <script src="<?= base_url('js/jquery-3.4.0.min.js') ?>"></script>   
  
   
  <!-- Custom js for this page-->
  <script src="<?= base_url('js/dashboard.js') ?>"></script>
  <script src="<?= base_url('js/jquery.dataTables.js') ?>"></script>
  <script src="<?= base_url('js/datatables.min.js') ?>"></script>
  
  <!-- convertir en loaccalllllllllllllll
 <script src="https://cdn.datatables.net/responsive/2.2.2/js/dataTables.responsive.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.2.2/js/responsive.bootstrap4.min.js"></script> -->
 dataTables.foundation.min
   
   <link rel="stylesheet" href="<?= base_url('css/DataTables-css/js/dataTables.bootstrap4.min.js') ?>">  

  <script src="<?= base_url('js/moment-with-locales.min.js') ?>"></script>  
  
  <script src="<?= base_url('js/bootstrap-datetimepicker.min.js') ?>"></script>
  
  <?php $this->load->view($pie_js); ?>
  
</body>

</html>

