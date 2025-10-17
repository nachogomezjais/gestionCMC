<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema C.M.C.</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

    <link rel="shortcut icon" href="vistas/assets/dist/img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="vistas/assets/plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="vistas/assets/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="vistas/assets/dist/css/plantilla.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="vistas/assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="vistas/assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="vistas/assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">


<link rel="stylesheet" href="https://cdn.datatables.net/2.0.2/css/dataTables.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/select/2.0.0/css/select.dataTables.css">
<link rel="stylesheet" href="//code.highcharts.com/css/highcharts.css">


<!--  extension earchPanes  -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/searchpanes/1.2.0/css/searchPanes.bootstrap4.min.css"/> 
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.3.1/css/select.bootstrap4.min.css"/> 


    <!-- jQuery -->
    <script src="vistas/assets/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="vistas/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- ChartJS -->
    <!-- <script src="vistas/assets/plugins/chart.js/Chart.min.js"></script>     -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- AdminLTE App -->
    <script src="vistas/assets/dist/js/adminlte.min.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="vistas/assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="vistas/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="vistas/assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="vistas/assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="vistas/assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="vistas/assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="vistas/assets/plugins/jszip/jszip.min.js"></script>
    <script src="vistas/assets/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="vistas/assets/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="vistas/assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="vistas/assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="vistas/assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    
<!-- SUM()  Datatables-->
<script src="https://cdn.datatables.net/plug-ins/1.10.20/api/sum().js"></script>


 <!-- extension  searchPanes-->
 
<script src="https://cdn.datatables.net/searchpanes/1.2.0/js/dataTables.searchPanes.min.js"></script>
<script src="https://cdn.datatables.net/searchpanes/1.2.0/js/searchPanes.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js"></script>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-3d.js"><script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>





</head>
<style>
table.dataTable thead {
font-family: Verdana;
background-color:#ff851b;
color:#fff;
font-size: 12px;
}

table.dataTable tbody {
background-color:#ffff;
color:#111111;
font-size: 12px;
font-family: Verdana;
}

table.dataTable tfoot {
background-color:#8a9597;
color:#fff;
font-size: 12px;
font-family: Verdana;
}
</style>
<body class="hold-transition sidebar-mini sidebar-collapse">
    <div class="wrapper">

    <a href="http://www.cirmedcat.org.ar/admin/" class="brand-link bg-dark text-white">
        <img src="vistas/assets/dist/img/logoBase1.png" alt="AdminLTE Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Sistema C.M.C.</span>
    </a>

        <?php 
        include "modulos/navbar.php";
        include "modulos/aside.php";
    ?>
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <?php include "vistas/dashboard.php"; ?>
        </div>
        <!-- /.content-wrapper -->
        <?php 
        include "modulos/footer.php";
      ?>
    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->
    <script>
    function CargarContenido(pagina_php, contenedor) {
        $("." + contenedor).load(pagina_php);
    }
    </script>

</body>

</html>