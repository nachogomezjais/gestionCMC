<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<!DOCTYPE html>
<html lang="es">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Circulo Médico de Catamarca</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?= base_url('css/materialdesignicons.min.css') ?>">
<!--  <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">  -->
  
  <link rel="stylesheet" href="<?= base_url('css/vendor.bundle.base.css') ?>">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <link rel="stylesheet" href="<?= base_url('css/datatables.min.css') ?>">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
  <!-- endinject -->
  <link rel="shortcut icon" href="<?= base_url('images/favicon.png') ?>" />
  <!-- Date picker min solo en fechas--> 
  
  
  <link rel="stylesheet" href="<?= base_url('css/bootstrap-datetimepicker.min.css') ?>">  
  
  <!-- Convertir en local llll--> 
  <!--  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.bootstrap4.min.css">   -->
 <!-- <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.2/css/responsive.bootstrap4.min.css">  -->

  <link rel="stylesheet" href="<?= base_url('css/DataTables-css/css/dataTables.bootstrap4.min.css') ?>">  
  <?php echo $encabezado_extra;?>
</head>
<body>
  <div class="container-scroller">
<!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">  
          <a class="navbar-brand brand-logo" href="index.html"><img src="<?= base_url('images/logobase3.png') ?>" alt="logo"/></a>
        </div>  
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
<?PHP
	$this->load->view('plantillas/_parts/auto_menu_view'); 
    $this->load->view('plantillas/_parts/auto_menu_usu_view'); 
?>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
<div class="container-fluid page-body-wrapper">
		<!-- partial:partials/_sidebar.html -->
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
      <!-- aqui va el contenidoodddd -->