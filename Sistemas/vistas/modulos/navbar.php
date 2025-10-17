  <style>
a.dropdown-item {
  color: black; /* Color de texto normal */
  background-color: white; /* Color de fondo normal */
  transition: background-color 0.3s ease; /* Transición suave */
}

a.dropdown-item:hover {
  color: white; /* Color de texto al pasar el mouse */
  background-color: #17a2b8 /* #ED5628 /*#B5ABA8 ; /* Color de fondo al pasar el mouse */
}

  </style>
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      
      <ul class="navbar-nav">
          <li class="nav-item">
              <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
              <a style="cursor: pointer;" class="nav-link active"
                  onclick="CargarContenido('vistas/dashboard.php', 'content-wrapper')">
                  Tablero Principal</a>
          </li>
          <!-- <li class="nav-item d-none d-sm-inline-block">
              
              <a style="cursor: pointer;" onclick="CargarContenido('vistas/legajos.php', 'content-wrapper')"  class="nav-link">Secretaría</a>
          </li> -->

          <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"> <i class='mdi mdi-file-document-multiple'></i> Secretaría</a>
                <div class="dropdown-menu">
                                    
                <a style="cursor: pointer;" class="dropdown-item" href="#" onclick="CargarContenido('vistas/legajos.php', 'content-wrapper')">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-icon lucide-user"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>                    
                    - Legajos
                </a>
                <div class="dropdown-divider"></div>
                <a style="cursor: pointer;" class="dropdown-item" href="#" onclick="CargarContenido('vistas/estadistica.php', 'content-wrapper')">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-spreadsheet-icon lucide-file-spreadsheet"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/></svg>
                   - Estadísticas
                </a>
                <!-- <a class="dropdown-item" href="#">Consulta por Codición IVA</a> -->
                </div>
            </li>


            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"> <i class='mdi mdi-file-document-multiple'></i> Facturación</a>
                <div class="dropdown-menu">
                                    
                <a style="cursor: pointer;" class="dropdown-item" href="#" onclick="CargarContenido('vistas/facturacion.php', 'content-wrapper')">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-check-icon lucide-file-check"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="m9 15 2 2 4-4"/></svg>
                    - Facturación O.S.
                </a>
                <div class="dropdown-divider"></div>
                <a style="cursor: pointer;" class="dropdown-item" href="#" onclick="CargarContenido('vistas/os.php', 'content-wrapper')">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-line-icon lucide-check-line"><path d="M20 4L9 15"/><path d="M21 19L3 19"/><path d="M9 15L4 10"/></svg>
                   - Deudas O Sociales
                </a>
                <!-- <a class="dropdown-item" href="#">Consulta por Codición IVA</a> -->
                </div>
            </li>

          <li class="nav-item d-none d-sm-inline-block">
              <a style="cursor: pointer;" class="nav-link"
                  onclick="CargarContenido('vistas/liquidacion.php', 'content-wrapper')">Liquidación</a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
              <a style="cursor: pointer;" class="nav-link"
                  onclick="CargarContenido('vistas/tesoreria.php', 'content-wrapper')">Tesorería</a>
          </li>

          <li class="nav-item d-none d-sm-inline-block">
              <a style="cursor: pointer;" class="nav-link"
                  onclick="CargarContenido('vistas/departamentos.php', 'content-wrapper')">Departamentos</a>
          </li>

          <li class="nav-item d-none d-sm-inline-block">
              <a style="cursor: pointer;" class="nav-link"
                  onclick="CargarContenido('vistas/contable.php', 'content-wrapper')">Contable</a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
              <a style="cursor: pointer;" class="nav-link"
                  onclick="CargarContenido('vistas/configuracion.php', 'content-wrapper')">Configuración</a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
            <a class="btn btn-secondary btn-block text-white" onclick="window.close();">  
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                        <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                        </svg>                        
                        Salir</a>            
            <!-- <a href="#" id="Salir" class="nav-link">Salir</a> -->

          </li>

      </ul>
  </nav>
  <!-- /.navbar -->
