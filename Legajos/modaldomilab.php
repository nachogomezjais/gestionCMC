<!----Modal Domicilios Laborales---->
<div class="modal fade" id="domilabmodal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Modificar Datos Domicilio Laboral</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
                <!-----Fila 1-------> 
                <div class="form-row">
                    <div class="form-group col-md-1">
                        <label>Item:</label>
                        <input autocomplete="off" name="IdItemCuenta" id="IdItemCuenta" type="number" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Item">
                    </div>

                    <div class="form-group col-md-3">
                        <label>Tipo Domi. Lab.:</label>
                        <select class="form-control" name="IdTipoDomicilioLaboral" id="IdTipoDomicilioLaboral" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <option>Consultorio</option>
                            <option>Consultorio Externo</option>
                        </select>
                    </div>	

                    <div class="form-group col-md-4">
                        <label>Establecimiento:</label>
                        <select class="form-control" name="IdEstablecimiento" id="IdEstablecimiento" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <?php
                                $queryestablecimientos = $connect->prepare("SELECT IdEstablecimiento, Establecimiento FROM EstablecimientosLaborales");
                                $queryestablecimientos->execute();
                                $dataest = $queryestablecimientos->fetchAll();
                                foreach ($dataest as $valoresest):
                                echo '<option>'.$valoresest["Establecimiento"].'</option>';
                                endforeach;
                            ?>
                        </select> 
                    </div>

                    <div class="form-group col-md-4">
                        <label>Tipo Atención:</label>
                        <select class="form-control" name="IdTipoHorario" id="IdTipoHorario" required>
                        <option selected disabled hidden>Elige una opción</option>
                            <?php
                                $querytiposh = $connect->prepare("SELECT IdTipoHorario, TipoHorario FROM TipodeHorarios");
                                $querytiposh->execute();
                                $datatiposh = $querytiposh->fetchAll();
                                foreach ($datatiposh as $valorestiposh):
                                echo '<option>'.$valorestiposh["TipoHorario"].'</option>';
                                endforeach;
                            ?>
                        </select> 

                        

	                </div>	
                </div>      

                <!-----Fila 2-------> 
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label>Provincia:</label>
                        <!--<input type="text" class="form-control" name="Provincia" id="Provincia" placeholder="Provincia" required>-->
                        <select class="form-control" name="IdProvinciaLaboral" id="IdProvinciaLaboral" required>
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
                        <select class="form-control" name="IdDepartamentoLaboral" id="IdDepartamentoLaboral" required>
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
                    <div class="form-group col-md-6">
                        <label>Localidad:</label>
                        <input type="text" class="form-control" name="LocalidadDomiLab" id="LocalidadDomiLab" placeholder="Localidad" required>
                    </div>	
                </div>                
                <!-----Fila 3-------> 
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Barrio:</label>
                        <input autocomplete="off" name="BarrioDomiLab" id="BarrioDomiLab" type="text" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Barrio">
                    </div>
                    <div class="form-group col-md-5">
                        <label>Calle:</label>
                        <input type="text" class="form-control" name="CalleDomiLab" id="CalleDomiLab" placeholder="Calle" required>
                    </div>	
                    <div class="form-group col-md-1">
                        <label>Casa:</label>
                        <input type="text" class="form-control" name="NroCasaDomiLab" id="NroCasaDomiLab" placeholder="Nro Casa" required>
                    </div>	
                    <div class="form-group col-md-1">
                        <label>Piso:</label>
                        <input type="text" class="form-control" name="PisoDomiLab" id="PisoDomiLab" placeholder="Piso" required>
                    </div>	
                    <div class="form-group col-md-1">
                        <label>Dpto:</label>
                        <input type="text" class="form-control" name="DptoDomiLab" id="DptoDomiLab" placeholder="Dpto" required>
                    </div>	
                </div>	    
                <!-----Fila 4-------> 
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>Código Postal:</label>
                        <input autocomplete="off" name="CodigoPostalDomiLab" id="CodigoPostalDomiLab" type="text" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Código Postal">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Teléfono:</label>
                        <input type="text" class="form-control" name="TelefonoDomiLab" id="TelefonoDomiLab" placeholder="Teléfono" required>
                    </div>	
                    <div class="form-group col-md-2">
                        <label>Celular:</label>
                        <input type="text" class="form-control" name="CelularDomiLab" id="CelularDomiLab" placeholder="Celular" required>
                    </div>	

                    <div class="form-group col-md-3">
                        <label>Horario Lunes:</label>
                        <input autocomplete="off" name="HorarioLunes" id="HorarioLunes" type="text" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Horario Lunes">
                    </div>
                    <div class="form-group col-md-3">
                        <label>Horario Martes:</label>
                        <input type="text" class="form-control" name="HorarioMartes" id="HorarioMartes" placeholder="Horario Martes" required>
                    </div>	                    
                </div>   
                <!-----Fila 5-------> 
                <div class="form-row">
 
                    <div class="form-group col-md-3">
                        <label>Horario Miercoles:</label>
                        <input type="text" class="form-control" name="HorarioMiercoles" id="HorarioMiercoles" placeholder="Horario Miercoles" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Horario Jueves:</label>
                        <input type="text" class="form-control" name="HorarioJueves" id="HorarioJueves" placeholder="Horario Jueves" required>
                    </div>    

                   <div class="form-group col-md-3">
                        <label>Horario Viernes:</label>
                        <input autocomplete="off" name="HorarioViernes" id="HorarioViernes" type="text" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Horario Viernes">
                    </div>
                    <div class="form-group col-md-3">
                        <label>Horario Sabado:</label>
                        <input type="text" class="form-control" name="HorarioSabado" id="HorarioSabado" placeholder="Horario Sabado" required>
                    </div>	                                    	
                </div>   
                <!-----Fila 6-------> 
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>Atención Interiro:</label>
                        <select class="form-control" name="AtencionInterior" id="AtencionInterior" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <option>Si</option>
                            <option>No</option>
                        </select>
                    </div>	

                    <div class="form-group col-md-4">
                        <label>Lugar:</label>
                        <input type="text" class="form-control" name="LugaresAtencionInteriror" id="LugaresAtencionInteriror" placeholder="Atención Interiror" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Horario Atención Interiror:</label>
                        <input type="text" class="form-control" name="HorariosLugaresAtencionInteriror" id="HorariosLugaresAtencionInteriror" placeholder="Horario Atención Interiror" required>
                    </div> 
                </div> 
                <!-----Fin--------> 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="guardadomilab">Guardar</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Salir</button>
      </div>
    </div>
  </div>
</div>
<!----Fim Modal Domicilios Laborales---->