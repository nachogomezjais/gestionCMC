<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <img src="vistas/assets/dist/img/logoBase1.png" alt="AdminLTE Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Sistema C.M.C.</span>
    </a>


    <!-- Sidebar -->
    <div class="sidebar">


        <!-- Sidebar user panel (optional) -->
        <!-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">Alexander Pierce</a>
            </div>
        </div> -->

        <!-- SidebarSearch Form -->
        <!-- <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div> -->

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills sidebar-collapse nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu"
                data-accordion="false">
                <li class="nav-item">
                    <a style="cursor: pointer;" class="nav-link active"
                        onclick="CargarContenido('vistas/dashboard.php', 'content-wrapper')">
                        <i class="nav-icon fas fa-th"></i>
                        <p>
                            Tablero Pricipal
                            <!-- <span class="right badge badge-danger">New</span> -->
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link ">
                        <i class="nav-icon fas fa-address-book"></i>
                        <p>
                            Secretaria
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a style="cursor: pointer;" class="nav-link"
                                onclick="CargarContenido('vistas/legajos.php', 'content-wrapper')">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Legajos</p>
                            </a>
                        </li>
                         <li class="nav-item">
                            <a href="#" class="nav-link" 
                                onclick="CargarContenido('vistas/estadistica.php', 'content-wrapper')">
                                
                                <i class="far fa-circle nav-icon"></i>
                                <p>Estadísticas</p>
                            </a>
                        </li>
                        <!--<li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Categorias</p>
                            </a>
                        </li> -->
                    </ul>
                </li>
                <li class="nav-item">
                    <a style="cursor: pointer;" class="nav-link"
                        onclick="CargarContenido('vistas/facturacion.php', 'content-wrapper')">
                        <i class="nav-icon fas fa-file"></i>
                        <p>
                            Facturación
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a style="cursor: pointer;" class="nav-link"
                        onclick="CargarContenido('vistas/os.php', 'content-wrapper')">
                        <i class="nav-icon fas fa-check-square"></i>
                        <p>
                            Deudas O Sociales
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a style="cursor: pointer;" class="nav-link"
                        onclick="CargarContenido('vistas/liquidacion.php', 'content-wrapper')">
                        <i class="nav-icon fas fa-tasks"></i>
                        <p>
                            Liquidación
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a style="cursor: pointer;" class="nav-link"
                        onclick="CargarContenido('vistas/tesoreria.php', 'content-wrapper')">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>
                            Tesorería
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a style="cursor: pointer;" class="nav-link"
                        onclick="CargarContenido('vistas/contable.php', 'content-wrapper')">
                        <i class="nav-icon fas fa-calculator"></i>
                        <p>
                            Contable
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a style="cursor: pointer;" class="nav-link"
                        onclick="CargarContenido('vistas/departamentos.php', 'content-wrapper')">
                        <i class="nav-icon fas fa-calculator"></i>
                        <p>
                            Departamentos
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a style="cursor: pointer;" class="nav-link"
                        onclick="CargarContenido('vistas/configuracion.php', 'content-wrapper')">
                        <i class="nav-icon fas fa-server"></i>
                        <p>
                            Configuración
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<script>
$(".nav-link").click(function() {
    $(".nav-link").removeClass("active");
    $(this).addClass("active");
});
</script>