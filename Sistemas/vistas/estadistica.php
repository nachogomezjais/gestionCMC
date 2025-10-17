<?php
// Incluir el archivo de conexión a la base de datos
// Asegúrate de que 'BDconect.php' esté en la ruta correcta y que la conexión sea exitosa.
require_once('BDconect.php');

// Es una buena práctica verificar si la conexión se estableció correctamente
if (!isset($connect) || !$connect) {
    // Puedes manejar el error de conexión aquí, por ejemplo, loguearlo o mostrar un mensaje
    // Para depuración, podrías mostrar un error visible:
    // echo "<div style='color: red; text-align: center;'>Error: No se pudo conectar a la base de datos.</div>";
    // exit(); // Detener la ejecución si no hay conexión
}
?>

<style>
#example thead{
    background-color: #e74c3c;        
    color: #ffffff;
}
#example tfoot{
    background-color: #2c3e50;        
    color: #ffffff;
}
.chart-container {
    width: 100%;
    margin-bottom: 30px;
    min-height: 300px; /* Altura mínima para los gráficos */
}
/* Estilos para las tarjetas de los gráficos */
.card {
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    padding: 15px;
}
.card-title {
    margin-bottom: 0;
    font-size: 1.25rem;
    color: #343a40;
}
.card-body {
    padding: 20px;
}
</style>

<!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Estadísticas</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="http://www.cirmedcat.org.ar/admin/"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                         <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                         </svg>
                         Inicio</a></li>
                         <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/legajos.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                         Legajos Médicos</a>
                    </li>                                                 
                         <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/estadistica.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                         Estadísticas</a>
                    </li>                       
                        
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

        <h4 class="text-center">Consulta de Datos según:</h4>    
    
    
       <div class="row">
           <div class="col-lg-12">
            <table id="example" class="table table-bordered   dt-responsive nowrap" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>M.P.</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Sexo</th>
                        <th>Edad</th>
                        <th>Dpto</th>
                        <th>Reside en</th>
                        <th>CondIVA</th>
                        <th>Especialidad</th>
                        <th>Prest Pami</th>                      
                    </tr>
                </thead>
                <tbody>

            <?php
              // Consulta SQL para obtener los datos de la vista_LegajoMedico
              $sql="SELECT MatriculaProvincial, Nombre, Descripcion, Sexo, Edad, Departamento, LugarOrigen, Condicion, Especialidad, PrestadorPami FROM vista_LegajoMedico WHERE IDNroInscripcion<>'0'";    
                $query = $connect -> prepare($sql); 
                $query -> execute(); 
                
                // Arrays para almacenar los datos para Highcharts (iniciales, con todos los datos)
                $data_tipo_initial = [];
                $data_sexo_initial = [];
                $data_departamento_initial = [];
                $data_condicion_iva_initial = [];
                $data_especialidad_initial = [];
                $data_prestador_pami_initial = [];
                $data_edad_rangos_initial = [
                    '0-18' => 0, '19-30' => 0, '31-45' => 0, '46-60' => 0, '61+' => 0
                ];
                $data_reside_en_initial = [];


                while($result = $query->fetch(PDO::FETCH_OBJ)){
                        // Mostrar los datos en la tabla (tu código existente)
                        echo "<tr>
                        <td>".$result -> MatriculaProvincial."</td>
                        <td>".utf8_encode($result -> Nombre)."</td>
                        <td>".utf8_encode($result -> Descripcion)."</td>
                        <td>".$result -> Sexo."</td>
                        <td>".$result -> Edad."</td>
                        <td>".utf8_encode($result -> Departamento)."</td>
                        <td>".utf8_encode($result -> LugarOrigen)."</td>
                        <td>".utf8_encode($result -> Condicion)."</td>
                        <td>".utf8_encode($result -> Especialidad)."</td>
                        <td>".utf8_encode($result -> PrestadorPami)."</td>
                        </tr>";
                        
                        // Recopilar datos para Highcharts:
                        // Se decodifican los caracteres UTF-8 para asegurar la correcta visualización en los gráficos
                        // Si tu base de datos ya está en UTF-8, utf8_encode podría no ser necesario o incluso causar doble codificación.
                        // Si experimentas problemas con caracteres especiales, prueba a quitar utf8_encode.
                        $tipo = utf8_encode($result->Descripcion);
                        $sexo = $result->Sexo;
                        $departamento = utf8_encode($result->Departamento);
                        $condicion_iva = utf8_encode($result->Condicion);
                        $especialidad = utf8_encode($result->Especialidad);
                        $prestador_pami = utf8_encode($result->PrestadorPami);
                        $edad = (int)$result->Edad; // Convertir edad a entero para comparaciones
                        $reside_en = utf8_encode($result->LugarOrigen);

                        // Contar por Tipo
                        $data_tipo_initial[$tipo] = isset($data_tipo_initial[$tipo]) ? $data_tipo_initial[$tipo] + 1 : 1;
                        
                        // Contar por Sexo
                        $data_sexo_initial[$sexo] = isset($data_sexo_initial[$sexo]) ? $data_sexo_initial[$sexo] + 1 : 1;

                        // Contar por Departamento
                        $data_departamento_initial[$departamento] = isset($data_departamento_initial[$departamento]) ? $data_departamento_initial[$departamento] + 1 : 1;

                        // Contar por Condición IVA
                        $data_condicion_iva_initial[$condicion_iva] = isset($data_condicion_iva_initial[$condicion_iva]) ? $data_condicion_iva_initial[$condicion_iva] + 1 : 1;

                        // Contar por Especialidad
                        $data_especialidad_initial[$especialidad] = isset($data_especialidad_initial[$especialidad]) ? $data_especialidad_initial[$especialidad] + 1 : 1;
                        
                        // Contar por Prestador Pami
                        $data_prestador_pami_initial[$prestador_pami] = isset($data_prestador_pami_initial[$prestador_pami]) ? $data_prestador_pami_initial[$prestador_pami] + 1 : 1;

                        // Contar por Reside en
                        $data_reside_en_initial[$reside_en] = isset($data_reside_en_initial[$reside_en]) ? $data_reside_en_initial[$reside_en] + 1 : 1;

                        // Contar por Rangos de Edad
                        if ($edad <= 18) {
                            $data_edad_rangos_initial['0-18']++;
                        } elseif ($edad >= 19 && $edad <= 30) {
                            $data_edad_rangos_initial['19-30']++;
                        } elseif ($edad >= 31 && $edad <= 45) {
                            $data_edad_rangos_initial['31-45']++;
                        } elseif ($edad >= 46 && $edad <= 60) {
                            $data_edad_rangos_initial['46-60']++;
                        } else {
                            $data_edad_rangos_initial['61+']++;
                        }
                    };
                
                // Convertir arrays asociativos a formato de Highcharts
                // Highcharts espera un array de objetos con 'name' y 'y'
                $chart_data_tipo_initial = [];
                foreach ($data_tipo_initial as $key => $value) {
                    $chart_data_tipo_initial[] = ['name' => $key, 'y' => $value];
                }

                $chart_data_sexo_initial = [];
                foreach ($data_sexo_initial as $key => $value) {
                    $chart_data_sexo_initial[] = ['name' => $key, 'y' => $value];
                }

                $chart_data_departamento_initial = [];
                foreach ($data_departamento_initial as $key => $value) {
                    $chart_data_departamento_initial[] = ['name' => $key, 'y' => $value];
                }

                $chart_data_condicion_iva_initial = [];
                foreach ($data_condicion_iva_initial as $key => $value) {
                    $chart_data_condicion_iva_initial[] = ['name' => $key, 'y' => $value];
                }

                $chart_data_especialidad_initial = [];
                foreach ($data_especialidad_initial as $key => $value) {
                    $chart_data_especialidad_initial[] = ['name' => $key, 'y' => $value];
                }
                
                $chart_data_prestador_pami_initial = [];
                foreach ($data_prestador_pami_initial as $key => $value) {
                    $chart_data_prestador_pami_initial[] = ['name' => $key, 'y' => $value];
                }

                $chart_data_reside_en_initial = [];
                foreach ($data_reside_en_initial as $key => $value) {
                    $chart_data_reside_en_initial[] = ['name' => $key, 'y' => $value];
                }

                $chart_data_edad_rangos_initial = [];
                foreach ($data_edad_rangos_initial as $key => $value) {
                    $chart_data_edad_rangos_initial[] = ['name' => $key, 'y' => $value];
                }

            ?>                
                </tbody>
                <tfoot>
                    <tr>
                        <th>M.P.</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Sexo</th>
                        <th>Edad</th>
                        <th>Dpto</th>
                        <th>Reside en</th>
                        <th>CondIVA</th>
                        <th>Especialidad</th>
                        <th>Prest Pami</th>                            
                    </tr>
                </tfoot>
            </table>  
         
           </div>
       </div> 
    
        <hr>
        <h4 class="text-center">Gráficos Estadísticos</h4>
        <div class="row">
            <!-- Contenedor para el gráfico de Tipo -->
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Distribución por Tipo de Profesional</h3>
                    </div>
                    <div class="card-body">
                        <div id="chartTipo" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <!-- Contenedor para el gráfico de Sexo -->
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Distribución por Sexo</h3>
                    </div>
                    <div class="card-body">
                        <div id="chartSexo" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <!-- Contenedor para el gráfico de Departamento -->
             <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Distribución por Departamento</h3>
                    </div>
                    <div class="card-body">
                        <div id="chartDepartamento" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <!-- Contenedor para el gráfico de Condición IVA -->
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Distribución por Condición IVA</h3>
                    </div>
                    <div class="card-body">
                        <div id="chartCondIVA" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <!-- Contenedor para el gráfico de Especialidad -->
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Distribución por Especialidad</h3>
                    </div>
                    <div class="card-body">
                        <div id="chartEspecialidad" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <!-- Contenedor para el gráfico de Prestador Pami -->
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Distribución por Prestador Pami</h3>
                    </div>
                    <div class="card-body">
                        <div id="chartPrestPami" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <!-- Contenedor para el gráfico de Edad -->
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Distribución por Rangos de Edad</h3>
                    </div>
                    <div class="card-body">
                        <div id="chartEdad" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <!-- Contenedor para el gráfico de Reside en -->
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Distribución por Lugar de Residencia</h3>
                    </div>
                    <div class="card-body">
                        <div id="chartResideEn" class="chart-container"></div>
                    </div>
                </div>
            </div>
        </div>

            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->

<!-- Incluir Highcharts al final del body o en el head -->
<!-- Es importante que estos scripts se carguen antes de tu script principal -->
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
    
<script>
$(document).ready(function() {
    // Inicialización de DataTables (tu código existente)
    var table = $('#example').DataTable( {
        searchPanes: true,
        lengthChange: false,
        buttons: [ 'copy', 'excel', 'pdf', 'colvis' ],
        searchPanes:{
            cascadePanes: true,
            viewTotal: true,
        },      
        "language": {
                "emptyTable":           "No hay datos disponibles en la tabla.",
                "info":                 "Del _START_ al _END_ de _TOTAL_ ",
                "infoEmpty":            "Mostrando 0 registros de un total de 0.",
                "infoFiltered":         "(filtrados de un total de _MAX_ registros)",
                "infoPostFix":          "(actualizados)",
                "lengthMenu":           "Mostrar _MENU_ registros",
                "loadingRecords":       "Cargando...",
                "processing":           "Procesando...",
                "search":               "Buscar:",
                "searchPlaceholder":    "Dato para buscar",
                "zeroRecords":          "No se han encontrado coincidencias.",
                "paginate": {
                    "first":            "Primera",
                    "last":             "Última",
                    "next":             "Siguiente",
                    "previous":         "Anterior"
                },
                "aria": {
                    "sortAscending":    "Ordenación ascendente",
                    "sortDescending":   "Ordenación descendente"
                }
            },          
    } );
 
    table.buttons().container()
        .appendTo( '#example_wrapper .col-md-6:eq(0)' );
    table.searchPanes.container().prependTo(table.table().container());     

    // Almacenar las instancias de los gráficos
    var charts = {};

    // Mapeo de títulos de gráficos a índices de columna de DataTables
    // Esto es crucial para saber qué columna filtrar cuando se hace clic en un gráfico.
    // NOTA: El filtrado para 'Edad' no funcionará directamente con rangos de texto
    // en una columna numérica. Se necesitaría un filtro personalizado de DataTables.
    const chartColumnMapping = {
        'Distribución por Tipo de Profesional': 2, // Columna 'Tipo'
        'Distribución por Sexo': 3, // Columna 'Sexo'
        'Distribución por Rangos de Edad': 4, // Columna 'Edad' (limitación: no filtra por rango de texto)
        'Distribución por Departamento': 5, // Columna 'Dpto'
        'Distribución por Lugar de Residencia': 6, // Columna 'Reside en'
        'Distribución por Condición IVA': 7, // Columna 'CondIVA'
        'Distribución por Especialidad': 8, // Columna 'Especialidad'
        'Distribución por Prestador Pami': 9 // Columna 'Prest Pami'
    };

    /**
     * Función para crear un gráfico de pastel (pie chart) de Highcharts.
     * Retorna la instancia del gráfico para poder actualizarlo posteriormente.
     * @param {string} containerId - El ID del elemento DIV donde se renderizará el gráfico.
     * @param {string} titleText - El título del gráfico.
     * @param {string} seriesName - El nombre de la serie de datos (ej. 'Tipos', 'Sexos').
     * @param {Array<Object>} data - Los datos para el gráfico en formato [{ name: 'Categoría', y: Valor }].
     * @returns {Highcharts.Chart} La instancia del gráfico creado.
     */
    function createPieChart(containerId, titleText, seriesName, data) {
        return Highcharts.chart(containerId, {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie',
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            plotOptions: {
                                pie: {
                                    dataLabels: {
                                        enabled: false
                                    }
                                }
                            }
                        }
                    }]
                }
            },
            title: {
                text: titleText,
                style: {
                    fontSize: '16px'
                }
            },
            tooltip: {
                // Formato del tooltip: Nombre: Porcentaje% (Valor Absoluto)
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b> ({point.y})'
            },
            accessibility: {
                point: {
                    valueSuffix: '%'
                }
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        // Formato de la etiqueta de datos: Nombre: Porcentaje% (Valor Absoluto)
                        format: '<b>{point.name}</b>: {point.percentage:.1f} % ({point.y})',
                        connectorColor: 'silver',
                        style: {
                            fontSize: '12px'
                        }
                    },
                    showInLegend: true,
                    // Evento click para interactuar con la tabla y otros gráficos
                    point: {
                        events: {
                            click: function() {
                                const clickedCategory = this.name; // El valor de la porción clicada (ej. "Médico")
                                const chartTitle = this.series.chart.options.title.text; // El título del gráfico clicado (ej. "Distribución por Tipo de Profesional")
                                const columnIndex = chartColumnMapping[chartTitle]; // El índice de la columna de DataTables a filtrar

                                // Solo proceder si la columna de DataTables es mapeable
                                if (columnIndex !== undefined) {
                                    // Si la columna es 'Edad', no aplicamos el filtro directo debido a la incompatibilidad de rango/valor.
                                    if (chartTitle === 'Distribución por Rangos de Edad') {
                                        console.warn("Filtrado por rango de edad no soportado directamente. Se requiere un filtro personalizado de DataTables.");
                                        // Opcional: Podrías mostrar un mensaje al usuario aquí.
                                        return; // Salir de la función para evitar filtrar
                                    }

                                    if (this.selected) {
                                        // Si la porción ya estaba seleccionada, deseleccionarla y limpiar el filtro de esa columna
                                        table.column(columnIndex).search('').draw();
                                        this.select(false); // Deseleccionar la porción
                                    } else {
                                        // Si la porción no estaba seleccionada, aplicarla como filtro
                                        // Primero, deseleccionar cualquier otra porción en este mismo gráfico
                                        this.series.points.forEach(p => {
                                            if (p !== this) {
                                                p.select(false);
                                            }
                                        });
                                        // Aplicar el filtro a la columna de DataTables
                                        table.column(columnIndex).search(clickedCategory).draw();
                                        this.select(true); // Seleccionar la porción clicada
                                    }
                                }
                            }
                        }
                    }
                }
            },
            series: [{
                name: seriesName,
                colorByPoint: true,
                data: data
            }],
            credits: {
                enabled: false
            },
            exporting: {
                enabled: true
            }
        });
    }

    // Datos iniciales para Highcharts generados desde PHP (todos los datos sin filtrar)
    var chartDataTipoInitial = <?php echo json_encode($chart_data_tipo_initial); ?>;
    var chartDataSexoInitial = <?php echo json_encode($chart_data_sexo_initial); ?>;
    var chartDataDepartamentoInitial = <?php echo json_encode($chart_data_departamento_initial); ?>;
    var chartDataCondIVAInitial = <?php echo json_encode($chart_data_condicion_iva_initial); ?>;
    var chartDataEspecialidadInitial = <?php echo json_encode($chart_data_especialidad_initial); ?>;
    var chartDataPrestPamiInitial = <?php echo json_encode($chart_data_prestador_pami_initial); ?>;
    var chartDataEdadInitial = <?php echo json_encode($data_edad_rangos_initial); ?>;
    var chartDataResideEnInitial = <?php echo json_encode($chart_data_reside_en_initial); ?>;

    // Crear los gráficos iniciales y almacenar sus instancias
    charts.tipo = createPieChart('chartTipo', 'Distribución por Tipo de Profesional', 'Tipos', chartDataTipoInitial);
    charts.sexo = createPieChart('chartSexo', 'Distribución por Sexo', 'Sexos', chartDataSexoInitial);
    charts.departamento = createPieChart('chartDepartamento', 'Distribución por Departamento', 'Departamentos', chartDataDepartamentoInitial);
    charts.condIVA = createPieChart('chartCondIVA', 'Distribución por Condición IVA', 'Condiciones IVA', chartDataCondIVAInitial);
    charts.especialidad = createPieChart('chartEspecialidad', 'Distribución por Especialidad', 'Especialidades', chartDataEspecialidadInitial);
    charts.prestPami = createPieChart('chartPrestPami', 'Distribución por Prestador Pami', 'Prestadores Pami', chartDataPrestPamiInitial);
    charts.edad = createPieChart('chartEdad', 'Distribución por Rangos de Edad', 'Edades', chartDataEdadInitial);
    charts.resideEn = createPieChart('chartResideEn', 'Distribución por Lugar de Residencia', 'Lugares', chartDataResideEnInitial);

    /**
     * Función para actualizar todos los gráficos con los datos filtrados de la tabla.
     */
    function updateCharts() {
        // Obtener todos los datos de las filas actualmente filtradas/visibles en la tabla
        // El { search: 'applied' } asegura que solo se tomen las filas que coinciden con los filtros actuales
        var filteredData = table.rows({ search: 'applied' }).data();

        // Reiniciar los contadores para los datos de los gráficos
        var updatedDataTipo = {};
        var updatedDataSexo = {};
        var updatedDataDepartamento = {};
        var updatedDataCondIVA = {};
        var updatedDataEspecialidad = {};
        var updatedDataPrestPami = {};
        var updatedDataEdadRangos = {
            '0-18': 0, '19-30': 0, '31-45': 0, '46-60': 0, '61+': 0
        };
        var updatedDataResideEn = {};

        // Iterar sobre los datos filtrados y recalcular los conteos
        filteredData.each(function(rowData) {
            // rowData es un array donde cada índice corresponde a una columna de la tabla
            // Asegúrate de que los índices coincidan con las columnas de tu tabla HTML
            // (0: MatriculaProvincial, 1: Nombre, 2: Tipo, 3: Sexo, 4: Edad, 5: Dpto, 6: Reside en, 7: CondIVA, 8: Especialidad, 9: Prest Pami)
            var tipo = rowData[2]; // Columna 'Tipo'
            var sexo = rowData[3]; // Columna 'Sexo'
            var edad = parseInt(rowData[4]); // Columna 'Edad'
            var departamento = rowData[5]; // Columna 'Dpto'
            var resideEn = rowData[6]; // Columna 'Reside en'
            var condIVA = rowData[7]; // Columna 'CondIVA'
            var especialidad = rowData[8]; // Columna 'Especialidad'
            var prestPami = rowData[9]; // Columna 'Prest Pami'

            // Incrementar contadores para cada categoría
            updatedDataTipo[tipo] = (updatedDataTipo[tipo] || 0) + 1;
            updatedDataSexo[sexo] = (updatedDataSexo[sexo] || 0) + 1;
            updatedDataDepartamento[departamento] = (updatedDataDepartamento[departamento] || 0) + 1;
            updatedDataCondIVA[condIVA] = (updatedDataCondIVA[condIVA] || 0) + 1;
            updatedDataEspecialidad[especialidad] = (updatedDataEspecialidad[especialidad] || 0) + 1;
            updatedDataPrestPami[prestPami] = (updatedDataPrestPami[prestPami] || 0) + 1;
            updatedDataResideEn[resideEn] = (updatedDataResideEn[resideEn] || 0) + 1;

            // Recalcular rangos de edad
            if (edad <= 18) {
                updatedDataEdadRangos['0-18']++;
            } else if (edad >= 19 && edad <= 30) {
                updatedDataEdadRangos['19-30']++;
            } else if (edad >= 31 && edad <= 45) {
                updatedDataEdadRangos['31-45']++;
            } else if (edad >= 46 && edad <= 60) {
                updatedDataEdadRangos['46-60']++;
            } else {
                updatedDataEdadRangos['61+']++;
            }
        });

        // Convertir los datos recalculados al formato de Highcharts
        // (Array de objetos { name: 'Categoría', y: Valor })
        var newChartDataTipo = Object.keys(updatedDataTipo).map(key => ({ name: key, y: updatedDataTipo[key] }));
        var newChartDataSexo = Object.keys(updatedDataSexo).map(key => ({ name: key, y: updatedDataSexo[key] }));
        var newChartDataDepartamento = Object.keys(updatedDataDepartamento).map(key => ({ name: key, y: updatedDataDepartamento[key] }));
        var newChartDataCondIVA = Object.keys(updatedDataCondIVA).map(key => ({ name: key, y: updatedDataCondIVA[key] }));
        var newChartDataEspecialidad = Object.keys(updatedDataEspecialidad).map(key => ({ name: key, y: updatedDataEspecialidad[key] }));
        var newChartDataPrestPami = Object.keys(updatedDataPrestPami).map(key => ({ name: key, y: updatedDataPrestPami[key] }));
        var newChartDataResideEn = Object.keys(updatedDataResideEn).map(key => ({ name: key, y: updatedDataResideEn[key] }));
        var newChartDataEdad = Object.keys(updatedDataEdadRangos).map(key => ({ name: key, y: updatedDataEdadRangos[key] }));

        // Actualizar los datos de las series de cada gráfico usando setData()
        // Esto redibuja el gráfico con los nuevos datos
        charts.tipo.series[0].setData(newChartDataTipo);
        charts.sexo.series[0].setData(newChartDataSexo);
        charts.departamento.series[0].setData(newChartDataDepartamento);
        charts.condIVA.series[0].setData(newChartDataCondIVA);
        charts.especialidad.series[0].setData(newChartDataEspecialidad);
        charts.prestPami.series[0].setData(newChartDataPrestPami);
        charts.edad.series[0].setData(newChartDataEdad);
        charts.resideEn.series[0].setData(newChartDataResideEn);
    }

    // Adjuntar la función updateCharts al evento 'draw.dt' de la tabla
    // Este evento se dispara cada vez que la tabla se filtra, ordena o pagina.
    table.on('draw.dt', function() {
        updateCharts();
    });

    // Llama a updateCharts al cargar la página para asegurar que los gráficos reflejen el estado inicial de la tabla
    updateCharts();

} );  

</script>
