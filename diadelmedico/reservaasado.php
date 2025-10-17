<?php
session_start();

$zsocio= $_SESSION['idusuario'];
echo $zsocio;
include("config.php");   
include("encabezado.php");   
?>
 
 <style>
    .form-control {
    font-size: 14px;
    background-color: #def;
    border: 1px solid blue;
    border-radius: 4px; 
    }
</style>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <!-- <h1 class="mt-4">Obras Sociales</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Obras Sociales</li>
            </ol> -->
            <br>
            <div class="row">
                <?php
                    include("menu.php");   
                ?>
            </div>
            <!-- <div class="row">
                <div class="col-xl-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-area me-1"></i>
                            Area Chart Example
                        </div>
                        <div class="card-body"><canvas id="myAreaChart" width="100%" height="40"></canvas></div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-bar me-1"></i>
                            Bar Chart Example
                        </div>
                        <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
                    </div>
                </div>
            </div> -->


            <div class="card mb-4">
                <div class="card-header text-white  bg-dark">
                    <i class="fas fa-table me-1"></i>
                        Tarjeta Asado día del Médico
                    <!-- Reserva Tarjeta Asado -->
                    <?php 
                      //echo "Reserva Tarjeta Asado Usuario: " .$_SESSION['idusuario']. " - ". $_SESSION['nombreusuario'] ;
      		        ?>
                </div>
                <div class="card-body">

                    <div class="form-row">
                        <div class="form-group col-md-2">
                        <h5>Datos Socio:</h5>
                        </div>	
                                
                        <div class="form-group col-md-2">
                            <!-- <form role="form" id ="form4" name="form4" action="http://localhost/diadelmedico/pdf/tarjetaasado.php" method="post" target="_blank">   -->
                            <form role="form" id ="form4" name="form4" action="http://www.cirmedcat.org.ar/diadelmedico/pdf/tarjetaasado.php" method="post" target="_blank">
                                    <button class="btn btn-primary btn-md float-center" type="submit" id="guarda">Ver tarjeta en PDF
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                    <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                                    </svg>
                                    <input autocomplete="off" name="IDNroInscripcion" id="IDNroInscripcion" type="hidden"  value="<?php echo $zsocio ?>" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" ReadOnly>
                                    </button>
                            </form>
                        </div>

                        <div class="form-group col-md-2">
                            <!-- <button class="btn btn-danger btn-md" type="submit"  id="btnBorraTarjetaAsado">Anula Reserva Tarjeta Asado
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                            <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z"/>
                            </svg> 
                            </button> -->
                        </div>
                    </div>	

                <hr class="form-group bg-black">      

                 <!-----Fila 1-------> 
                 <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>Socio Nro:</label>
                        <input autocomplete="off" name="IDNroInscripcion" id="IDNroInscripcion" type="number"  value="<?php echo $zsocio ?>" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" ReadOnly>
                    </div>

                    <div class="form-group col-md-2">
                        <label>Mat. Provincial</label>
                        <input type="text" class="form-control" name="MatriculaProvincial" id="MatriculaProvincial" placeholder="Matricula Provincial" ReadOnly>
                    </div>							

                    <div class="form-group col-md-5">
                        <label>Nombre</label>
                        <input autocomplete="off" type="text" class="form-control" name="nombres" id="nombres" placeholder="Nombre" ReadOnly>
                    </div>	
                    <div class="form-group col-md-3">
                        <label>Tipo Socio:</label>
                        <a id="nombre_marcador1"></a>
                        <input type="text" class="form-control" name="TipoSocio" id="TipoSocio" ReadOnly>
                    </div>                     							

                </div>
                <!-----Fila 2-------> 
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>DNI:</label>
                        <input type="text" class="form-control" name="dni" id="dni" placeholder="DNI" ReadOnly>
                    </div>	
                    <div class="form-group col-md-2">
                        <label>Celular:</label>
                        <input type="text" class="form-control" name="Celular" id="Celular" placeholder="Nro Casa">
                    </div>	
                    <div class="form-group col-md-5">
                        <label>Email:</label>
                        <a id="nombre_marcador2"></a>
                        <input type="text" class="form-control" name="Email" id="Email" placeholder="Email">
                    </div>	

                    <div class="form-group col-md-3">
                        <label>Posee Saldo Deudor:</label>
                        <a id="nombre_marcador1"></a>
                        <input type="text" class="form-control" name="EstadoRojo" id="EstadoRojo" ReadOnly>
                    </div>                    

                </div>   
               <!-----Fin-------->                 
               <hr class="form-group bg-info">
                <h5>Tarjetas Asado día del Médico:</h5>
                <li class="text-danger">Metodo de descuento: por liquidación en 1 pago</li>
                <hr class="form-group bg-black">
                    <div class="form-row">	
                        <div class="form-group col-md-3">
                            <li>Socio Titular: Sin Cargo </li>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Cantidad Tarjeta Titular:</label>
                            <select class="form-control" name="cantidadtarjetas" id="cantidadtarjetas" required>
                                <option selected disabled hidden>Elige una opción</option>
                                <option>1</option>
                            </select>                        
                        </div>
                        <div class="form-group col-md-3">
                            <label for="importetarjeta" class="form-label">Importe Total Titular</label>
                            <input type="number" class="form-control form-control-sm text-right recaudado" id="importetarjeta" autocomplete="off" ReadOnly>
                        </div> 
                    </div>

                    <div class="form-row">	
                        <div class="form-group col-md-3">
                            <li>Acompañante mayores a 12 años $17000</li>
                        </div>                        
                        <div class="form-group col-md-3">
                            <label>Cantidad Tarjetas Acompañantes:</label>
                            <select class="form-control" name="cantidadtarjetasacomp" id="cantidadtarjetasacomp" required>
                                <option selected disabled hidden>Elige una opción</option>
                                <option>0</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>                        
                        </div>
                        <div class="form-group col-md-3">
                            <label for="importetarjetaacomp" class="form-label text-right">Importe Total Acopañantes</label>
                            <input type="number" class="form-control form-control-sm text-right recaudado" id="importetarjetaacomp"  autocomplete="off" ReadOnly>
                        </div> 
                        <!-- <div class="form-group col-md-7">
                            <label for="inputmail" class="form-label">e-mail</label>
                            <input type="email" class="form-control form-control-sm" id="inputmail" placeholder="name@example.com" autocomplete="off" required>
                        </div> -->
                    </div>

                    <div class="form-row">	
                        <div class="form-group col-md-3">
                            <li>Acompañante de 12 años o menores $ 0  </li>
                        </div>                        
                        <div class="form-group col-md-3">
                            <label>Cantidad Tarjetas Acompañantes:</label>
                            <select class="form-control" name="cantidadtarjetasacomp12" id="cantidadtarjetasacomp12" required>
                                <option selected disabled hidden>Elige una opción</option>
                                <option>0</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>                        
                        </div>  
                            
                        <div class="form-group col-md-3">
                            <label for="importetarjetaacomp12" class="form-label text-right">Importe Total Acopañantes</label>
                            <input type="number" class="form-control form-control-sm text-right recaudado" id="importetarjetaacomp12"  autocomplete="off" ReadOnly>
                        </div> 
                        <!-- <div class="form-group col-md-7">
                            <label for="inputmail" class="form-label">e-mail</label>
                            <input type="email" class="form-control form-control-sm" id="inputmail" placeholder="name@example.com" autocomplete="off" required>
                        </div> -->
                    </div>

                    <!-- <div class="form-row">	
                        <div class="form-group col-md-3">
                            <li>Acompañante menor 12 años: 12000 </li>
                        </div>                        
                        <div class="form-group col-md-3">
                            <label>Cantidad Tarjetas Acompañantes:</label>
                            <select class="form-control" name="cantidadtarjetasacompmenoredad" id="cantidadtarjetasacompmenoredad" required>
                                <option selected disabled hidden>Elige una opción</option>
                                <option>0</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>                        
                        </div>
                        <div class="form-group col-md-3">
                            <label for="importetarjetaacompmenoredad" class="form-label text-right">Importe Total Acopañantes</label>
                            <input type="number" class="form-control form-control-sm text-right recaudado" id="importetarjetaacompmenoredad" autocomplete="off" ReadOnly>
                        </div> 
                    </div> -->


                    
                    <div class="form-group collapse" id="collapseExample">
                    <h5>Datos Acompañante/s:</h5>
                    <hr class="form-group bg-black">
                            <!-----Fila 1 Acomp-------> 
                            <div class="form-row" id="filaAcomp1">
                                <div class="form-group col-md-3">
                                    <li>Acompañante 1</li>
                                </div>                                 
                                <div class="form-group col-md-5">
                                    <label>Nombre Acompañante</label>
                                    <input autocomplete="off" type="text" class="form-control claseacomp" name="nombreacomp1" id="nombreacomp1">
                                </div>		

                                <div class="form-group col-md-2">
                                    <label>DNI Acompañante</label>
                                    <input type="text" class="form-control" name="dniacomp1" id="dniacomp1">
                                </div>	

                                <div class="form-group col-md-2">
                                    <label>Edad Acompañante</label>
                                    <input type="number" class="form-control" name="edadacomp1" id="edadacomp1">
                                </div>	

                            </div>                        
                            <!-----Fila 2 Acomp-------> 
                            <div class="form-row" id="filaAcomp2">
                            <div class="form-group col-md-3">
                                    <li>Acompañante 2</li>
                                </div>                                 

                                <div class="form-group col-md-5">
                                    <label>Nombre Acompañante</label>
                                    <input autocomplete="off" type="text" class="form-control claseacomp" name="nombreacomp2" id="nombreacomp2">
                                </div>		

                                <div class="form-group col-md-2">
                                    <label>DNI Acompañante</label>
                                    <input type="text" class="form-control" name="dniacomp2" id="dniacomp2">
                                </div>	

                                <div class="form-group col-md-2">
                                    <label>Edad Acompañante</label>
                                    <input type="text" class="form-control" name="edadacomp2" id="edadacomp2">
                                </div>	

                            </div>                        
                            <!-----Fila 3 Acomp-------> 
                            <div class="form-row" id="filaAcomp3">
                            <div class="form-group col-md-3">
                                    <li>Acompañante 3</li>
                                </div>                                 

                                <div class="form-group col-md-5">
                                    <label>Nombre Acompañante</label>
                                    <input autocomplete="off" type="text" class="form-control claseacomp" name="nombreacomp3" id="nombreacomp3">
                                </div>		

                                <div class="form-group col-md-2">
                                    <label>DNI Acompañante</label>
                                    <input type="text" class="form-control" name="dniacomp3" id="dniacomp3">
                                </div>	

                                <div class="form-group col-md-2">
                                    <label>Edad Acompañante</label>
                                    <input type="text" class="form-control" name="edadacomp3" id="edadacomp3">
                                </div>	
                            </div>                        

                            <!-----Fila 4 Acomp-------> 
                            <div class="form-row" id="filaAcomp4">
                            <div class="form-group col-md-3">
                                    <li>Acompañante 4</li>
                                </div>                                 

                                <div class="form-group col-md-5">
                                    <label>Nombre Acompañante</label>
                                    <input autocomplete="off" type="text" class="form-control claseacomp" name="nombreacomp4" id="nombreacomp4">
                                </div>		

                                <div class="form-group col-md-2">
                                    <label>DNI Acompañante</label>
                                    <input type="text" class="form-control" name="dniacomp4" id="dniacomp4">
                                </div>	

                                <div class="form-group col-md-2">
                                    <label>Edad Acompañante</label>
                                    <input type="text" class="form-control" name="edadacomp4" id="edadacomp4">
                                </div>	

                            </div>                        

                            <!-----Fila 5 Acomp-------> 
                            <div class="form-row" id="filaAcomp5">
                            <div class="form-group col-md-3">
                                    <li>Acompañante 5</li>
                                </div>                                 

                                <div class="form-group col-md-5">
                                    <label>Nombre Acompañante</label>
                                    <input autocomplete="off" type="text" class="form-control claseacomp" name="nombreacomp5" id="nombreacomp5">
                                </div>		

                                <div class="form-group col-md-2">
                                    <label>DNI Acompañante</label>
                                    <input type="text" class="form-control" name="dniacomp5" id="dniacomp5">
                                </div>	

                                <div class="form-group col-md-2">
                                    <label>Edad Acompañante</label>
                                    <input type="text" class="form-control" name="edadacomp5" id="edadacomp5">
                                </div>	

                            </div>                        
                    </div>

                    <hr class="form-group bg-black">
                    <div class="form-row">
                        <div class="form-group col-md-3">
                        </div>                        	    
                        <div class="form-group col-md-3">
                                <!-- <label for="importetotal" class="form-label " >Importe Total</label> -->
                                <p  class="text-right">Importe Total</p>
                        </div> 

                        <div class="form-group col-md-3">
                                <input type="number" class="form-control form-control-sm text-right" id="importetotal" autocomplete="off" ReadOnly>
                        </div> 
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                        </div>                        	    
                        <div class="form-group col-md-3">
                        </div>                        	    
                        <!-- <div class="d-grid gap-2 col-3 mx-auto"> -->
                        <div class="form-group col-md-3">                        
                            <!-- <button class="btn btn-primary btn-block" type="submit" id="guardatarjeta">Confirmar Compra</button> -->
                            <button class="btn btn-danger btn-block" type="submit" id="guardatarjeta" disabled>Confirmar Compra - Desabilitado</button>
                            <div id="respuesta"></div>
                        </div>	
                    </div>	
                <!-- <button type="button" onclick="GenerarPDF()">click</button>
                <div id="resultado"></div> 
                <embed src="http://localhost/diadelmedico/pdf/Tarjeta.pdf" type="application/pdf" width="100%" height="600px" />    -->


               <!----Fin Cardo Body--------->
                </div>
            </div>
        </div>
    </main>


<?php
include("pie.php");   
?>

<script src="https://code.jquery.com/jquery-1.12.1.min.js"></script>
<script type="text/javascript" src="main.js"></script>  

<script> 
    $(document).ready(function () {
        buscasocio(); 
    }); 

    $(document).on('click', '#btnBorraTarjeta', function(){
            //alert();
    });     
    function SumaImportesTarjeta(){
        var zimportetitular=$("#importetarjeta").val();
        if(zimportetitular !='' ){
            zimportetitular=$("#importetarjeta").val();        
        }else{
            zimportetitular=0; 
        }    
        var zimporteacomp=$("#importetarjetaacomp").val();
        if(zimporteacomp !='' ){
            zimporteacomp=$("#importetarjetaacomp").val();        
        }else{
            zimporteacomp=0; 
        }    
        // var zimporteacompmenoredad=$("#importetarjetaacompmenoredad").val();
        // if(zimporteacompmenoredad !='' ){
        //     zimporteacompmenoredad=$("#importetarjetaacompmenoredad").val();        
        // }else{
        //     zimporteacompmenoredad=0; 
        // }  
        //var zimportetotal= parseFloat(zimportetitular) + parseFloat(zimporteacomp) + parseFloat(zimporteacompmenoredad);
        var zimportetotal= parseFloat(zimportetitular) + parseFloat(zimporteacomp);
        $("#importetotal").val(zimportetotal);            
    }

    $(document).on('change', '#cantidadtarjetas', function(){
        let zimporte=$("#cantidadtarjetas").val() * 0; 
        $("#importetarjeta").val(zimporte);
        //Sumart()
        SumaImportesTarjeta()
    })
    $(document).on('change', '#cantidadtarjetasacomp', function(){
        let zimporteAcompAdulto=$("#cantidadtarjetasacomp").val() * 17000; 
        $("#importetarjetaacomp").val(zimporteAcompAdulto);
        //Sumart()
        SumaImportesTarjeta()
    })  

    $(document).on('change', '#cantidadtarjetasacomp12', function(){
        let zimporteCero=$("#cantidadtarjetasacomp12").val() * 0; 
        $("#importetarjetaacomp12").val(zimporteCero);    
        //SumaImportesTarjeta()
    })  

    function compra(){
      
       // alert("guardo datos");
        event.preventDefault();
        SumaImportesTarjeta()

        var zIDNroInscripcion = $.trim($("#IDNroInscripcion").val());
        var zMatriculaProvincial =$.trim($("#MatriculaProvincial").val());
        var znombres =$.trim($("#nombres").val());
        var zdni =$.trim($("#dni").val());    
        var zCelular =$.trim($("#Celular").val());
        var zEmail =$.trim($("#Email").val());

        //var zcantidadtarjetasacomp =$.trim($("#cantidadtarjetasacomp").val());
        
        var zcantidadacomp=$("#cantidadtarjetasacomp").val();

        if(typeof zcantidadacomp === "undefined"){
            zcantidadacomp=0; 
        }else{
            zcantidadacomp=$("#cantidadtarjetasacomp").val();
        } 

        if(zcantidadacomp == null){
               zcantidadacomp=0; 
        }   

//        alert("Cant Mayores: " + zcantidadacomp);

        var zcantidadacomp12=$("#cantidadtarjetasacomp12").val();

        if(typeof zcantidadacomp12 === "undefined" ){
            zcantidadacomp12=0; 
        }else{
            zcantidadacomp12=$("#cantidadtarjetasacomp12").val(); 
        }         

        if(zcantidadacomp12 == null){
               zcantidadacomp12=0; 
        }    

//        alert("Cant Menores: " + zcantidadacomp12);

        var zcantidadtarjetasacomp = parseFloat(zcantidadacomp) + parseFloat(zcantidadacomp12);

//        alert("Cant Total: " + zcantidadtarjetasacomp);

        var zimportetitular=$("#importetarjeta").val();

        var zimportetarjetaacomp=$("#importetarjetaacomp").val();

        var zimportetotal=$("#importetotal").val();
        
        /*Datos Acompañantes*/
        // var znombreacomp1 =$.trim($("#nombreacomp1").val());
        // var zdniacomp1 =$.trim($("#dniacomp1").val());
        // var zedadacomp1=$.trim($("#edadacomp1").val());

        // var znombreacomp2 =$('#nombreacomp2').val();
        // var zdniacomp2 =$('#dniacomp2').val();
        // var zedadacomp2=$.trim($("#edadacomp2").val());

        // var znombreacomp3 =$('#nombreacomp3').val();
        // var zdniacomp3 =$('#dniacomp3').val();
        // var zedadacomp3=$.trim($("#edadacomp3").val());

        // var znombreacomp4 =$('#nombreacomp4').val();
        // var zdniacomp4 =$('#dniacomp4').val();
        // var zedadacomp4=$.trim($("#edadacomp4").val());

        // var znombreacomp5 =$('#nombreacomp5').val();
        // var zdniacomp5 =$('#dniacomp5').val();
        // var zedadacomp5=$.trim($("#edadacomp5").val());

        var opcion=3; 
        
        
        if(zIDNroInscripcion !='' && zMatriculaProvincial != '' && znombres !='' && zdni !='' && zCelular !=''  && zEmail != '' 
        &&  zimportetitular !=='')            
        {
        //&&  parseFloat(zimportetotal) !==0     
        var zvalido=true;
        // $(".claseacomp").each(function(){
        // if($(".claseacomp").is(":visible")) {
        //         if($(".claseacomp").val() ===''){
        //             //alert("Falta Nombre del Acompañante");  
        //             Swal.fire("Atención Datos No Guardados!", "Falta Nombre del Acompañante", "error");
        //             zvalido=false;
        //             return false;
        //         }    
        // }
        // });
        //alert(zvalido);
        if (zvalido===true){
           
            //--Primer ajax valido si ya tiene una compra de tarjeta echa-------//
            $.ajax({
                    url: "validocompra.php",
                    method: "POST",
                    data: {zIDNroInscripcion:zIDNroInscripcion, opcion:2},
                    dataSrc:""
                    })
                    .done(function(resultadoreserva) {
                        //alert(resultadoreserva);
                        if (resultadoreserva == 1) {
                            Swal.fire("Atención Compra Tarjeta!", "Ud ya tiene una tarjeta comprada.", "success");
                        }else{
                            
                            //--Segundo ajax valido tope de tarjetas vendidas-------//
                            $.ajax({
                                url: "validotopeasado.php",
                                method: "POST",
                                data: {},
                                dataSrc:""
                                })
                                .done(function(resultadotope) {
                                    //alert(resultadotope);
                                    if (resultadotope == 1) {
                                        Swal.fire("Tope Ventas!", "Se llego al tope de ventas.", "success");
                                    }else{
                                        //Swal.fire("Segir Vendiendo", "No llego al tope de ventas.", "success");

                                           Swal.fire({
                                            title: 'Registrar Datos?',
                                            text: "Est\u00E1 seguro que desea guardar los datos?",
                                            icon: 'success',
                                            showCancelButton: true,
                                            confirmButtonColor: '#3085d6',
                                            cancelButtonColor: '#d33',
                                            cancelButtonText: 'No',
                                            confirmButtonText: 'Si'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                //--Segundo ajax guardo los datos de la compra de tarjeta-------//  
                                                //alert(zcantidadtarjetasacomp); 
                                                $.ajax({
                                                    url: "crudasado.php",
                                                    method: "POST",
                                                    data: {zIDNroInscripcion:zIDNroInscripcion, zMatriculaProvincial:zMatriculaProvincial, znombres:znombres, zdni:zdni, 
                                                        zCelular:zCelular, zEmail:zEmail, zcantidadtarjetasacomp:zcantidadtarjetasacomp, opcion:opcion, 
                                                        zimportetitular:zimportetitular, zimportetarjetaacomp:zimportetarjetaacomp, zimportetotal:zimportetotal
                                                        },
                                                    dataSrc:""
                                                    })
                                                    .done(function(resultado) {
                                                        //--Cuarto ajax envio por mail compra de tarjeta-------//    
                                                        $.ajax({
                                                                url:"correocmcasado.php",
                                                                method:'POST',
                                                                data: {zIDNroInscripcion:zIDNroInscripcion, zMatriculaProvincial:zMatriculaProvincial, znombres:znombres, zdni:zdni, 
                                                                        zCelular:zCelular, zEmail:zEmail, zimportetotal:zimportetotal, opcion:opcion},
                                                            });
                                                        Swal.fire("Registrar Datos!", "Los cambios han sido guardado!", "success");
                                                        $(".recaudado").each(function(){
                                                            $(this).val("");
                                                        });
                                                        $("#importetotal").val("");
                                                        $("#cantidadtarjetas").val("Elige una opción");
                                                        $("#cantidadtarjetasacomp").val("Elige una opción");
                                                        $("#cantidadtarjetasacompmenoredad").val("Elige una opción");
                                                        $("#cantidadtarjetasacomp12").val("Elige una opción");
                                                        $("#collapseExample").hide();
                                                        
                                                    });
                                                }else{        
                                                    Swal.fire("Atención Datos No Guardados!", "Ud decidio no guarda los datos!", "error");
                                            }            
                                        });	 

                                    }
                                });    


                        }
                    });                  

       
        }  
        }else{
            if (zIDNroInscripcion === '') {
                    Swal.fire("Atención", "Por favor, falta nro de socio", "error");
                    return false;
                }
            if (zMatriculaProvincial === '') {
                Swal.fire("Atención", "Por favor, falta nro de MP", "error");
                return false;
            }
            if (znombres === '') {
                //alert("Por favor, escribe tu DNI.");
                Swal.fire("Atención", "Por favor, falta el Nombre", "error");
                return false;
            }
            if (zdni === '') {
                //alert("Por favor, escribe tu DNI.");
                Swal.fire("Atención", "Por favor, falta el DNI", "error");
                return false;
            }        
            if (zCelular === '') {
                //alert("Por favor, escribe tu DNI.");
                Swal.fire("Atención", "Por favor, falta nro de celular", "error");
                return false;
            }   
            if (zEmail === '') {
                //alert("Por favor, seleciona un miembro de grupo familiar.");
                Swal.fire("Atención", "Por favor, falta el mail", "error");
                return false;
            }
            if (zimportetitular === '') {
                //alert("Por favor, seleciona tu fecha de nacimineto.");
                Swal.fire("Atención", "Por favor, Seleccione Cantidad Socio Titular", "error");
                $("#importetarjeta").focus();
                return false;
            }
            if (zimportetotal === '0') {
                //alert("Por favor, seleciona tu fecha de nacimineto.");
                Swal.fire("Atención", "Por favor, el importe Total no puede ser cero o vacio", "error");
                $("#importetotal").focus();
                return false;
            }
        }              

    }    
//---------Guardo Tarjeta---------------
$(document).on('click', '#guardatarjeta', function(event){
    
    var estadorojo = $("#EstadoRojo").val();
        var zTipoSocio = $("#TipoSocio").val();
        
        //alert(estado);
        if (estadorojo == '') {
            //alert("No esta en Rojo");
            if (zTipoSocio == 'Activo'  || zTipoSocio == 'Vitalicio Activo' || zTipoSocio == 'Vitalicio Pasivo (c/Caja Compnsd)') {
                compra()
            } else {
                Swal.fire("Atención socio no Activo!", "Para poder hacer la compra de su tarjeta, comunicarse por secretaria", "error");
                return false;
            };   

        } else if (estadorojo == 'Si') {
            //alert("Si esta en Rojo");
            Swal.fire("Atención ud posee Saldo deudor!", "Debe regularizar su situación para poder hacer la reserva de su tarjeta", "error");
            return false;
        }    

    });    

    $(document).on('click', '#btnBorraTarjetaAsado', function(){
    var zIDNroInscripcion = $.trim($("#IDNroInscripcion").val());
	Swal.fire({
	title: 'Anular Reserva Tarjeta?',
	text: "Est\u00E1 seguro que desea anular la reserva de la tarjeta",
	icon: 'warning',
	showCancelButton: true,
	confirmButtonColor: '#3085d6',
	cancelButtonColor: '#d33',
	cancelButtonText: 'No',
	confirmButtonText: 'Si'
  	}).then((result) => {
	if (result.isConfirmed) {
			let valor1 = prompt("Ingrese C\u00F3digo que enviamos por mail, para anular la reserva de la tarjeta");
			if(!isNaN(valor1) && valor1 != null && valor1 != ''){
				if (valor1 !=''){ 
					$.ajax({
						url:"borroreservaasado.php",
						//async:false,
						method:'POST',
						data:{zIDNroInscripcion:zIDNroInscripcion, codigoreserva:valor1}, //enviamos opcion 4 para que haga un SELECT
						success: function(respuestaborroreserva){

							var datosresp=JSON.parse(respuestaborroreserva);
							if (datosresp.status=='success'){
								Swal.fire({icon: datosresp.status, title: datosresp.message})
								$('#ModalVistaDetalle').modal('hide');
								table.ajax.reload();
							} else {
								Swal.fire({icon: datosresp.status, title: datosresp.message})
							} 

						}
						});	
						
			
				}else{
				   Swal.fire({icon: 'success', title: 'Debe ingresar el c\u00F3digo que enviamos por mail para anular la reserva de la tarjeta'})
				}
			}else{
				   Swal.fire({icon: 'error', title: 'El c\u00F3digo para anular debe ser un n\u00FAmero'})
			}  
	}
	})		
});

 </script>



    </body>
</html>
