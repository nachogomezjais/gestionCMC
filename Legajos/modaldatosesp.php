
<!-- Modal -->
<div class="modal fade" id="modalesp" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Especialidades</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
                <!-----Fila 1-------> 
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>Item:</label>
                        <input autocomplete="off" name="IdItemEsp" id="IdItemEsp" type="number" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Item">
                    </div>

                    <div class="form-group col-md-4">
                        <label>Tipo Esp.:</label>
                        <select class="form-control" name="IdTipoEspc" id="IdTipoEspc" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <?php
                                $queryestablecimientos = $connect->prepare("SELECT IdJerarquiaEspecialidad, DetalleJerarquiaEspecialidad FROM TablaJerarquiaEspecialidades");
                                $queryestablecimientos->execute();
                                $dataest = $queryestablecimientos->fetchAll();
                                foreach ($dataest as $valoresest):
                                echo '<option>'.$valoresest["DetalleJerarquiaEspecialidad"].'</option>';
                                endforeach;
                            ?>
                        </select> 
                    </div>

                    <div class="form-group col-md-6">
                        <label>Especialidad:</label>
                        <select class="form-control" name="IdEspecialidad" id="IdEspecialidad" required>
                        <option selected disabled hidden>Elige una opción</option>
                            <?php
                                $querytiposh = $connect->prepare("SELECT IDEspecialidad, Descripcion FROM Especialidades");
                                $querytiposh->execute();
                                $datatiposh = $querytiposh->fetchAll();
                                foreach ($datatiposh as $valorestiposh):
                                echo '<option>'.$valorestiposh["Descripcion"].'</option>';
                                endforeach;
                            ?>
                        </select> 
	                </div>
                </div>   

                <div class="form-row">
                    
                     <div class="form-group col-md-2">
                        <label>Mat. Esp.</label>
                        <input type="numeric" class="form-control" name="MatriculaEsp" id="MatriculaEsp" placeholder="Matricula Especialidad" required>
                     </div>

                     <div class="form-group col-md-3">
                        <label>Fecha Matricula:</label>
                        <input autocomplete="off" name="FechaMatriculaEsp" id="FechaMatriculaEsp" type="date" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Fecha de Baja">
                    </div>                     

                    <div class="form-group col-md-3">
                        <label>Fecha Venc.:</label>
                        <input autocomplete="off" name="FechaVenceMatriculaEsp" id="FechaVenceMatriculaEsp" type="date" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Fecha de Baja">
                    </div>                     

                    <div class="form-group col-md-4">
                        <label>Universidad:</label>
                        <select class="form-control" name="UniversidadEsp" id="UniversidadEsp" required>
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

                </div>

                <div class="form-row">

                    <div class="form-group col-md-2">
                        <label>Resertifico:</label>
                        <select class="form-control" name="RecertificoME" id="RecertificoME" required>
                            <option selected disabled hidden>Elige una opción</option>
                            <option>Si</option>
                            <option>No</option>
                        </select>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Fecha Recert. Esp.:</label>
                        <input autocomplete="off" name="FechaRecertifaEsp" id="FechaRecertifaEsp" type="date" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Fecha de Baja">
                    </div>                     

                    <div class="form-group col-md-3">
                        <label>Fecha Venc. Recert. Esp.:</label>
                        <input autocomplete="off" name="FechaVenceRecerticaEsp" id="FechaVenceRecerticaEsp" type="date" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" required placeholder="Fecha de Baja">
                    </div>   

                </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="guardaesp">Guardar</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Salir</button>

      </div>
    </div>
  </div>
</div>