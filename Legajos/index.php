<?php
    include('templates/header.php');
    include("config.php");   
    $zsocio = $_GET['mp'];
    //echo $mp;

    if (empty($_GET['mp'])) {
        $zsocio=$_SESSION['idusuario'];
    } else {
        //$_SESSION['idusuario']="";
        //$zsocio=$_GET['id'];
    
        $sql="SELECT IDNroInscripcion, Nombre, MatriculaProvincial FROM LegajoMedico WHERE MatriculaProvincial ='$zsocio'";    
        
        $query = $connect -> prepare($sql); 
        $query -> execute(); 
        $result=$query->fetchAll(PDO::FETCH_ASSOC);
    
    

        foreach($result as $row){
            //$zsocio=$_GET['id'];
            //$_SESSION['idusuario']=$zsocio;
            //$_SESSION['idusuario']=$row['IDNroInscripcion'];
            $zsocio=$row['IDNroInscripcion'];
            //$_SESSION['idusuario']=$zsocio;
        }
    }


?>


<div class="container">
<br>
    <!--<div class="form-row">
        <div class="col-md-3">
            <div class="industry-card" index="0" tabindex="0" id="tab2-1" role="tab" aria-selected="false" aria-controls="tabpanel2-1" aria-label="Education">
                <div class="industry-content">
                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="29" fill="currentColor" class="bi bi-intersect" viewBox="0 0 16 16">
                    <path d="M0 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2H2a2 2 0 0 1-2-2V2zm5 10v2a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1h-2v5a2 2 0 0 1-2 2H5zm6-8V2a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h2V6a2 2 0 0 1 2-2h5z"/>
                    </svg>
                    <h2><p class="big-font font-happy">Ciencia</p></h2> 
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="industry-card" index="0" tabindex="0" id="tab2-1" role="tab" aria-selected="false" aria-controls="tabpanel2-1" aria-label="Education">
                <div class="industry-content">
                    <svg width="44" height="29" viewBox="0 0 44 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M42.2592 8.68427L22.0007 16.3685L1.74219 8.68427L22.0007 1L42.2592 8.68427Z" stroke="#00053D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M33.8757 11.8622L22 8.68372" stroke="#00053D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M33.8737 19.162C34.6453 19.162 35.2708 18.5364 35.2708 17.7648C35.2708 16.9932 34.6453 16.3677 33.8737 16.3677C33.1021 16.3677 32.4766 16.9932 32.4766 17.7648C32.4766 18.5364 33.1021 19.162 33.8737 19.162Z" stroke="#00053D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M33.8728 16.368V11.8622" stroke="#00053D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M32.4766 27.5457C32.4766 21.7615 33.8737 19.1628 33.8737 19.1628C33.8737 19.1628 35.2708 21.7615 35.2708 27.5457H32.4766Z" stroke="#00053D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.127 11.8622V22.6551C10.127 25.3586 15.4431 27.5451 22.0026 27.5451C26.6341 27.5451 30.63 26.4553 32.593 24.8626" stroke="#00053D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <h2><p class="big-font font-happy">Educación</p></h2> 
                </div>
            </div>
        </div>
    </div>    
<br>-->
<ul class="list-group" style="width: 100%;">
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <!--<h5>Gestión Legajo Médico <div id="zsocio"></div></h5>-->
            <h5><div id="zsocio"></div></h5>
            <div id="fotosoc" width="100px" heigth="100px">
           
            </div>  

            <span class="badge">
            </span>
            <div class="gap-3 d-md-flex justify-content-md-end mb-3" id="cambiafotosocio">
                        <!-- <a href="#" data-toggle="modalfoto" data-target="#staticBackdrop" title="haga clic aqui para cambiar su foto"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16">
                            <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg>                        
                        </a> -->
            </div>
        </li>

</ul>
<!--<h5><input type="text" class="form-control" name="zsocio12121" id="zsocio1211" placeholder="Legajo Médico: " readonly></h5>-->


<br>
    <ul class="nav nav-pills text-white bg-warning" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tabdatospersonales" data-toggle="tab" data-target="#datospersonales" type="button" role="tab" aria-controls="home" aria-selected="true">Datos Personales</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tabdatosprof" data-toggle="tab" data-target="#datosprof" type="button" role="tab" aria-controls="profile" aria-selected="false">Datos Profesionales</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tabEspecialidades" data-toggle="tab" data-target="#especialidades" type="button" role="tab" aria-controls="contact" aria-selected="false">Especialidades</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tabGrupoDomiLab" data-toggle="tab" data-target="#DomiLab" type="button" role="tab" aria-controls="contact" aria-selected="false">Domicilios Laborales</button>
        </li>        
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tabGrupoFamiliar" data-toggle="tab" data-target="#grupofiliar" type="button" role="tab" aria-controls="contact" aria-selected="false">Grupo Familiar</button>
        </li>        
    </ul>

   

    <div class="tab-content" id="myTabContent">
        <!-----Inicio Tab Datos personales-------> 
        <div class="tab-pane fade show active" id="datospersonales"  role="tabpanel" aria-labelledby="datospersonales">
            <div class="container">
                <br>
                <!-----Fila 1-------> 
                <div class="form-row">
                    <!--<div class="form-group col-md-2">
                        <label>Socio Nro:</label>
                        <input autocomplete="off" name="IDNroInscripcion" id="IDNroInscripcion" type="number" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Nro Socio">
                    </div>-->
	
                    <div class="form-group col-md-3">
                        <label>Socio Nro:</label>
                    <div class="input-group">
                        <input autocomplete="off" name="IDNroInscripcion" id="IDNroInscripcion" type="number"  value="<?php echo $zsocio ?>" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" required ReadOnly>
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="button" id="buscarsocio">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                    </div>

                    <div class="form-group col-md-9">
                        <label>Nombre</label>
                        <input autocomplete="off" type="text" class="form-control" name="nombres" id="nombres" placeholder="Nombre" required ReadOnly>
                    </div>							


                </div>
                <!-----Fila 2-------> 
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Fecha Nac.:</label>
                        <input autocomplete="off" name="FechaNac" id="FechaNac" type="date" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Fecha Nacimiento">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Nacido en:</label>
                        <input type="text" class="form-control" name="NacidoEn" id="NacidoEn" placeholder="Nacido en" required>
                    </div>	
                    <div class="form-group col-md-4">
                        <label>Lugar Residencia:</label>
                        <select class="form-control" name="LugarOrigen" id="LugarOrigen" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <option>Capital</option>
                            <option>Interior</option>
                        </select>
                    </div>	
                </div>
                <!-----Fila 3-------> 
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Estado Civil:</label>
                        <select class="form-control" name="EstadoCivil" id="EstadoCivil" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <option>Casado/a</option>
                            <option>Soltero/a</option>
                            <option>Divorciado/a</option>
                            <option>Viudo/a</option>
                        </select>                        
                    </div>
                    <div class="form-group col-md-4">
                        <label>Sexo:</label>
                        <select class="form-control" name="Sexo" id="Sexo" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <option>Sin Dato</option>
                            <option>Femenino</option>
                            <option>Masculino</option>
                        </select>                        
                    </div>	
                    <div class="form-group col-md-2">
                        <label>Tipo DNI:</label>
                        <select class="form-control" name="TipoDoc" id="TipoDoc" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <option>DNI</option>
                            <option>LC</option>
                            <option>LE</option>
                        </select>                         
                    </div>	
                    <div class="form-group col-md-2">
                        <label>DNI:</label>
                        <input type="text" class="form-control" name="dni" id="dni" placeholder="DNI" required>
                    </div>	
                </div>
                <!-----Fila 4-------> 
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>Nacionalidad:</label>
                        <select class="form-control" name="Nacionalidad" id="Nacionalidad" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <option>Argentina</option>
                            <option>Extranjera</option>
                        </select>                         
                    </div>
                    <div class="form-group col-md-3">
                        <label>Provincia:</label>
                        <!--<input type="text" class="form-control" name="Provincia" id="Provincia" placeholder="Provincia" required>-->
                        <select class="form-control" name="Provincia" id="Provincia" required>
                            <option selected disabled hidden>Elige una opción</option>                        
                            <?php
                                $queryprovi = $connect->prepare("SELECT IDProvincia, Provincia FROM Provincias ORDER BY IDProvincia");
                                $queryprovi->execute();
                                $dataprovi = $queryprovi->fetchAll();
                                foreach ($dataprovi as $valoresprovi):
                                echo '<option>'.$valoresprovi["Provincia"].'</option>';
                                endforeach;
                            ?>
                        </select>  
                    </div>	
                    <div class="form-group col-md-3">
                        <label>Departamento:</label>
                        <!--<input type="text" class="form-control" name="Departamento" id="Departamento" placeholder="Departamento" required>-->
                        <select class="form-control" name="Departamento" id="Departamento" required>
                            <option selected disabled hidden>Elige una opción</option>    
                            <?php
                                $querydpto = $connect->prepare("SELECT IDDepartamento, Departamento FROM Departamentos ORDER BY IDDepartamento");
                                $querydpto->execute();
                                $datadpto = $querydpto->fetchAll();
                                foreach ($datadpto as $valoresdpto):
                                echo '<option>'.$valoresdpto["Departamento"].'</option>';
                                endforeach;
                            ?>
                        </select> 
                        

                    </div>	
                    <div class="form-group col-md-4">
                        <label>Localidad:</label>
                        <input type="text" class="form-control" name="Localidad" id="Localidad" placeholder="Localidad" required>
                    </div>	
                </div>                
                <!-----Fila 5-------> 
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Barrio:</label>
                        <input autocomplete="off" name="Barrio" id="Barrio" type="text" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Barrio">
                    </div>
                    <div class="form-group col-md-5">
                        <label>Calle:</label>
                        <input type="text" class="form-control" name="Calle" id="Calle" placeholder="Calle" required>
                    </div>	
                    <div class="form-group col-md-1">
                        <label>Casa:</label>
                        <input type="text" class="form-control" name="NroCasa" id="NroCasa" placeholder="Nro Casa" required>
                    </div>	
                    <div class="form-group col-md-1">
                        <label>Piso:</label>
                        <input type="text" class="form-control" name="Piso" id="Piso" placeholder="Piso" required>
                    </div>	
                    <div class="form-group col-md-1">
                        <label>Dpto:</label>
                        <input type="text" class="form-control" name="Dpto" id="Dpto" placeholder="Dpto" required>
                    </div>	
                </div>	    
                <!-----Fila 6-------> 
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>Código Postal:</label>
                        <input autocomplete="off" name="CodigoPostal" id="CodigoPostal" type="text" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Código Postal">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Teléfono:</label>
                        <input type="text" class="form-control" name="Telefono" id="Telefono" placeholder="Teléfono" required>
                    </div>	
                    <div class="form-group col-md-2">
                        <label>Celular:</label>
                        <input type="text" class="form-control" name="Celular" id="Celular" placeholder="Nro Casa" required>
                    </div>	
                    <div class="form-group col-md-6">
                        <label>Email:</label>
                        <input type="text" class="form-control" name="Email" id="Email" placeholder="Email" required>
                    </div>	
                </div>   
                <!-----Fin--------> 
            </div>    
        </div>
        <!-----Fin Tab Datos personales------->
        <!-----Inicio Tab Datos profesionales------->
        <div class="tab-pane fade" id="datosprof" role="tabpanel" aria-labelledby="tabdatosprof">
            <div class="container">
                <br>
                <!-----Fila 1------->
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>Fecha Inscripción:</label>
                        <input autocomplete="off" name="FechaInscripcion" id="FechaInscripcion" type="date" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Fecha Inscripción">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Mat. Provincial</label>
                        <input type="text" class="form-control" name="MatriculaProvincial" id="MatriculaProvincial" placeholder="Matricula Provincial" required>
                    </div>							
                    <div class="form-group col-md-2">
                        <label>Mat. Nacional</label>
                        <input type="text" class="form-control" name="MatriculaNacional" id="MatriculaNacional" placeholder="Matricula Nacional" required>
                    </div>							
                    <div class="form-group col-md-3">
                        <label>Tipo Socio</label>
                        <select class="form-control" name="TipoSocio" id="TipoSocio" required>
                            <option selected disabled hidden>Elige una opción</option>
                        <?php
                                $querytiposocio = $connect->prepare("SELECT TipoMedicos, Descripcion FROM TipodeMedicos ORDER BY TipoMedicos");
                                $querytiposocio->execute();
                                $datatiposocio = $querytiposocio->fetchAll();
                                foreach ($datatiposocio as $valorestiposocio):
                                echo '<option>'.$valorestiposocio["Descripcion"].'</option>';
                                endforeach;
                            ?>
                        </select>      
                    </div>							
                    <div class="form-group col-md-3">
                        <label>Médico Responsable</label>
                        <input type="text" class="form-control" name="MedicoResp" id="MedicoResp" placeholder="Médico Responsable" required>
                    </div>
                </div>                     
                <!-----Fila 2------->
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Fecha de Baja:</label>
                        <input autocomplete="off" name="FechaBaja" id="FechaBaja" type="date" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Fecha de Baja">
                    </div>
                    <div class="form-group col-md-8">
                        <label>Motivo Baja</label>
                        <input type="text" class="form-control" name="MotivoBaja" id="MotivoBaja" placeholder="Motivo Baja" required>
                    </div>							
                </div>                     
                <!-----Fila 3------->
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label>Nro Ing Brutos:</label>
                        <input autocomplete="off" name="NroIngBrutos" id="NroIngBrutos" type="text" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Nro Ing Brutos">
                    </div>
                    <div class="form-group col-md-3">
                        <label>Categoria en Iva</label>
                        <select class="form-control" name="ImpuestoGanancias" id="ImpuestoGanancias" required>
                            <option selected disabled hidden>Elige una opción</option>    
                            <?php
                                $query = $connect->prepare("SELECT IDCondicionIVA, Condicion, Gupo FROM CondicionIVA ORDER BY Condicion");
                                $query->execute();
                                $data = $query->fetchAll();
                                foreach ($data as $valores):
                                echo '<option>'.$valores["Condicion"].'</option>';
                                endforeach;
                            ?>
                        </select>                          
                    </div>							
                    <div class="form-group col-md-3">
                        <label>CUIT</label>
                        <input type="text" class="form-control" name="CUIT" id="CUIT" placeholder="CUIT" required>
                    </div>							
                    <div class="form-group col-md-3">
                        <label>Condición IVA</label>
                        <select class="form-control" name="CondicionIVA" id="CondicionIVA" required>
                            <option selected disabled hidden>Elige una opción</option> 
                            <?php
                                $queryIva = $connect->prepare("SELECT IdIva, DescripcionIVA FROM Iva");
                                $queryIva->execute();
                                $dataIva = $queryIva->fetchAll();
                                foreach ($dataIva as $valoresIva):
                                echo '<option>'.$valoresIva["DescripcionIVA"].'</option>';
                                endforeach;
                            ?>
                        </select>                         
                    </div>							
                </div>                     
                <!-----Fila 4------->
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Titulo:</label>
                        <input autocomplete="off" name="Titulo" id="Titulo" type="text" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Titulo">
                    </div>
                    <div class="form-group col-md-5">
                        <label>Especialidad Principal</label>
                        <select class="form-control" name="EspecialidadPrincipal" id="EspecialidadPrincipal" required>
                            <option selected disabled hidden>Elige una opción</option> 
                            <?php
                                $queryEsp = $connect->prepare("SELECT IDEspecialidad, Descripcion FROM Especialidades");
                                $queryEsp->execute();
                                $dataEsp = $queryEsp->fetchAll();
                                foreach ($dataEsp as $valoresEsp):
                                echo '<option>'.$valoresEsp["Descripcion"].'</option>';
                                endforeach;
                            ?>
                        </select> 

                    </div>							
                    <div class="form-group col-md-2">
                        <label>Fecha Recibido</label>
                        <input type="date" class="form-control" name="FechaRecibido" id="FechaRecibido" placeholder="Fecha Recibido" required>
                    </div>							
                    <div class="form-group col-md-1">
                        <label>Categoria</label>
                        <select class="form-control" name="Categoria" id="Categoria" required>
                            <option selected disabled hidden>Elige una opción</option>    
                            <option>A</option>
                            <option>B</option>
                            <option>C</option>
                        </select> 
                    </div>							
                </div>                
                <!-----Fila 5------->
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Universidad:</label>
                        <select class="form-control" name="Universidad" id="Universidad" required>
                            <option selected disabled hidden>Elige una opción</option> 
                            <?php
                                $queryUniv = $connect->prepare("SELECT IDUniversidad, Universidad FROM Universidades");
                                $queryUniv->execute();
                                $datauniv = $queryUniv->fetchAll();
                                foreach ($datauniv as $valoresUniv):
                                echo '<option>'.$valoresUniv["Universidad"].'</option>';
                                endforeach;
                            ?>
                        </select>                         
                    </div>
                    <div class="form-group col-md-8">
                        <label>Facultad</label>
                        <input type="text" class="form-control" name="Facultad" id="Facultad" placeholder="Facultad" required>
                    </div>							
                    <!--<div class="form-group col-md-4">
                        <label>Provincia Recibido</label>
                        <input type="text" class="form-control" name="ProvinciaRecibido" id="ProvinciaRecibido" placeholder="Provincia Recibido" required>
                        <select class="form-control" name="ProvinciaRecibido" id="ProvinciaRecibido" required>
                            <?php/*
                                $queryprovirecibido = $connect->prepare("SELECT IDProvincia, Provincia FROM Provincias ORDER BY IDProvincia");
                                $queryprovirecibido->execute();
                                $dataprovirecibido = $queryprovirecibido->fetchAll();
                                foreach ($dataprovirecibido as $valoresprovirecibido):
                                echo '<option>'.$valoresprovirecibido["Provincia"].'</option>';
                                endforeach;
                            */?>
                        </select> 

                    </div>-->							
                </div>   
                <!-----Fila 6------->
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Nro Sup. Int. Salud:</label>
                        <input autocomplete="off" name="NroSupIntSalud" id="NroSupIntSalud" type="text" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Nro Sup. Int. Salud">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Fecha Vencimiento</label>
                        <input type="text" class="form-control" name="FechaVencNroSupIntSalud" id="FechaVencNroSupIntSalud" placeholder="Fecha Vencimiento" required>
                    </div>							
                    <div class="form-group col-md-4">
                        <label>Prestador de PAMI</label>
                        <select class="form-control" name="PrestadorPami" id="PrestadorPami" required>
                            <option selected disabled hidden>Elige una opción</option> 
                            <option>Si</option>
                            <option>No</option>
                            <option>Médico de Cabecera</option>
                            <option>Especialista</option>
                        </select>                        
                    </div>							
                </div>   
                <!-----Fin--------> 
            </div>        
        </div>
        <!-----Fin Tab Datos profesionales------->

        <!-----Inicio Tab Especialidades------->
        <div class="tab-pane fade" id="especialidades" role="tabpanel" aria-labelledby="tabEspecialidades">
            <br>    
            <div class="container">

            <div class="bg-info clearfix">
                <button type="button" class="btn btn-secondary float-left" id="NuevaEsp">Agregar Especialidad 
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-file-earmark-plus" viewBox="0 0 16 16">
                <path d="M8 6.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V9.5H6a.5.5 0 0 1 0-1h1.5V7a.5.5 0 0 1 .5-.5z"/>
                <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z"/>
                </svg>  
                </button> 
                
                <!--<button type="button" class="btn btn-secondary float-left">Example Button floated left</button>-->
                <!--<button type="button" class="btn btn-secondary float-right">Example Button floated right</button>-->
                <!--<button type="button" class="btn btn-secondary float-right" id="MuestraDomiLab" >
                    Ver Listado
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                    <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                    </svg>
                </button>-->
            </div>  

                <div class="table-responsive">
                    <table id="tablaEsp" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th>Acción</th>
                                <th>Nro</th>
                                <th>Tipo</th>
                                <th>Código</th>
                                <th>Especialidad</th>
                                <th>Matricula</th>
                                <th>Fecha Matricula</th>
                                <th>Fecha Venc.</th>
                                <th>Univ.</th>
                                <th>Recertifico</th>
                                <th>Fecha Recert.</th>
                                <th>Fecha Vence Recert.</th>
                            </tr>
                        </thead>

                        <tfoot>
                            <tr>
                                <th>Acción</th>
                                <th>Nro</th>
                                <th>Tipo</th>
                                <th>Código</th>
                                <th>Especialidad</th>
                                <th>Matricula</th>
                                <th>Fecha Matricula</th>
                                <th>Fecha Venc.</th>
                                <th>Univ.</th>
                                <th>Recertifico</th>
                                <th>Fecha Recert.</th>
                                <th>Fecha Vence Recert.</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>    
            </div>
        </div>
        <!-----Fin Tab Especialidades------->
        <!-----Inicio Tab Grupo Domi Lab------->
        <div class="tab-pane fade" id="DomiLab" role="tabpanel" aria-labelledby="DomiLab">
        <br>    
            <div class="container">

            <div class="bg-info clearfix">
                <button type="button" class="btn btn-secondary float-left" id="NuevoDomiLab">Agregar Domicilio 
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-file-earmark-plus" viewBox="0 0 16 16">
                <path d="M8 6.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V9.5H6a.5.5 0 0 1 0-1h1.5V7a.5.5 0 0 1 .5-.5z"/>
                <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z"/>
                </svg>  
                </button> 
                
                <!--<button type="button" class="btn btn-secondary float-left">Example Button floated left</button>-->
                <!--<button type="button" class="btn btn-secondary float-right">Example Button floated right</button>-->
                <!--<button type="button" class="btn btn-secondary float-right" id="MuestraDomiLab" >
                    Ver Listado
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                    <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                    </svg>
                </button>-->
            </div>  

                <div class="table-responsive">
                    <table id="tablaDomiLab" class="display" style="width:100%">
                        <thead>
                            <tr>
                            <th>Acción</th>                                
                                <th>Nro</th>
                                <th>Tipo</th>
                                <th>Lugar Servicio</th>
                                <th>Atención</th>
                                <th>Provincia</th>
                                <th>Depto</th>
                                <th>Localidad</th>
                                <th>Barrio</th>
                                <th>Calle</th>
                                <th>Nro Casa</th>
                                <th>Piso</th>
                                <th>Dpto</th>
                                <th>Teléfono</th>
                                <th>Celular</th>
                                <th>Horario Lunes</th>
                                <th>Horario Martes</th>
                                <th>Horario Miercoles</th>
                                <th>Horario Jueves</th>
                                <th>Horario Viernes</th>
                                <th>Horario Sabado</th>
                                <th>Horario Domingo</th>
                                <th>Otros Horarios</th>
                                <th>Lugares Atencion Interiror</th>
                                <th>Horarios Atencion Interiror</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>Acción</th>                                
                                <th>Nro</th>
                                <th>Tipo</th>
                                <th>Lugar Servicio</th>
                                <th>Atención</th>
                                <th>Provincia</th>
                                <th>Depto</th>
                                <th>Localidad</th>
                                <th>Barrio</th>
                                <th>Calle</th>
                                <th>Nro Casa</th>
                                <th>Piso</th>
                                <th>Dpto</th>
                                <th>Teléfono</th>
                                <th>Celular</th>
                                <th>Horario Lunes</th>
                                <th>Horario Martes</th>
                                <th>Horario Miercoles</th>
                                <th>Horario Jueves</th>
                                <th>Horario Viernes</th>
                                <th>Horario Sabado</th>
                                <th>Horario Domingo</th>
                                <th>Otros Horarios</th>
                                <th>Lugares Atencion Interiror</th>
                                <th>Horarios Atencion Interiror</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>        
            </div>

        </div>
        <!-----Fin Tab Grupo Domi Lab------->

        <!-----Inicio Tab Grupo Filiar------->
        <div class="tab-pane fade" id="grupofiliar" role="tabpanel" aria-labelledby="tabGrupoFiliar">
        <br>    
            <div class="container">
            <!--<div class="form-row">
                <div class="form-group col-md-3">
                   
                </div>    
                <div class="form-group col-md-3">    
                   
                </div>
            </div>-->

            <div class="bg-info clearfix">
                <button type="button" class="btn btn-secondary float-left" id="Nuevoflia" >Agregar Miembro
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-file-earmark-plus" viewBox="0 0 16 16">
                <path d="M8 6.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V9.5H6a.5.5 0 0 1 0-1h1.5V7a.5.5 0 0 1 .5-.5z"/>
                <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z"/>
                </svg>                      
                </button> 
                <!--<button type="button" class="btn btn-secondary float-left">Example Button floated left</button>-->
                <!--<button type="button" class="btn btn-secondary float-right">Example Button floated right</button>-->
                <button type="button" class="btn btn-secondary float-right" id="Muestraflia" >
                    Ver Grupo Familiar
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                    <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                    </svg>
                </button>
            </div>            
            <div class="table-responsive">
                <table id="tablagrupofiliar" class="display" cellspacing="0" width="100%">
                    <thead>
                    <tr>
                    <th>Acción</th>
                    <th>Nombre</th>
                    <th>Miembro</th>
                    <th>Fecha Nac</th> 
                    <th>Edad</th>
                    <th>Documento</th>
                    </tr>
                    </thead>

                    <tfoot>
                    <tr>
                    <th>Acción</th>
                    <th>Nombre</th>
                    <th>Miembro</th>
                    <th>Fecha Nac</th> 
                    <th>Edad</th>
                    <th>Documento</th>
                    </tr>
                    </tfoot>            
                </table>
            </div>	
            <br>
            <div class="card" id="frmcrud" >
                <div class="card-header">
                    <h5>Modificar/Agregar Datos:</h5>
                </div>
                <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-5">
                                <label>Nombre</label>
                                <input autocomplete="off" type="text" class="form-control" name="nombreflia" id="nombreflia" placeholder="Nombre" required>
                            </div>		
                            <div class="form-group col-md-2">
                                <label>Miembro</label>
                                <select class="form-control" id="TipoFlia" name="TipoFlia">
                                    <option>Titular</option>
                                    <option>Conyuge</option>
                                    <option>Hijo</option>
                                    <option>Madre</option>
                                    <option>Padre</option>
                                </select> 
                            </div>		
                            <div class="form-group col-md-3">
                                <label>Fecha Nac.:</label>
                                <input autocomplete="off" name="FechaNacflia" id="FechaNacflia" type="date" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Fecha Nacimiento">
                            </div>                    					
                            <div class="form-group col-md-2">
                                <label>DNI:</label>
                                <input autocomplete="off" name="DNIflia" id="DNIflia" type="number" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="DNI">
                            </div>                
                        </div>
                        <button type="submit" class="btn btn-primary" id="botonguardadatosflia">Guardar</button>
                </div>
            </div>    
        </div>
        <!-----Fin Tab Grupo Filiar------->

    </div>
    </div>
    <br>
    <div class="alert alert-primary" role="alert" id="barra1"> 
        <div class="row">    
            <div class="col clearfix">
                <!--<button type="button" id="buscar" class="btn btn-info btn-sm float-left">Buscar Socio</button>--> 
                <button type="button" id="update" class="btn btn-info btn-sm float-left">Guardar</button> 
                <!--<button class="button" style="vertical-align:middle" onclick="window.close();"><span>Volver</span></button>-->
                <a class="btn btn-secondary text-white float-right"  onclick="window.close();">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                    <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                    </svg>                        
                Volver</a>
            </div>              
        </div>    
    </div>

</div>

<?php 
	include('modaldatosesp.php');
?>

<?php 
	include('modaldomilab.php');
?>

<?php 
	//include('modalcambiafoto.php');
?>


<?php 
	include('templates/footer.php');
?>
