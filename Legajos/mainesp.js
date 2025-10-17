//botón LISTA ESPECIALIDADES DEL SOCIO
function Listadatosespecialidad(){
    //Swal.fire('Ud no tiene permiso para modificar los datos')
    var id = $.trim($("#IDNroInscripcion").val());
    var opcion=1;
    //alert(x);
    $.ajax({
    url: "datosespecialidad.php",
    method: "POST",
    data: {id:id, opcion:opcion},
    dataSrc:""
    })
    .done(function(resultado) {
        var datosesp=JSON.parse(resultado)
        //console.log(datosesp);
          $('#tablaEsp').DataTable( {
			"bDestroy": true,
            "paging" : false,
		    "responsive": true,
			"async" : false,
            "autoWidth": false,
            "searching": false,
            data : datosesp,
            "columns": [
            {"data": "op"},                        
            {"data": "IdItemCuenta"},
            {"data": "DetalleJerarquiaEspecialidad"},
            {"data": "IDEspecialidad"},
            {"data": "Descripcion"},            
            {"data": "MatriculaEspecialidad"},
            {"data": "FechaMatriculacion"},
            {"data": "VencimientoFechaMatriculacion"},            
            {"data": "Universidad"},
            {"data": "Recertifico"},
            {"data": "FechaRecertificacion"},
            {"data": "FechaVenceRecertificacion"}
            ],
			"columnDefs": [
                    { "width": "0%", "targets": 0 },
                    { "width": "10%", "targets": 1 },
                    { "width": "5%", "targets": 2 },
                    { "width": "20%" , "targets": 3 },
                    { "width": "10%", "targets": 4 },
                    { "width": "10%", "targets": 5 }
            ],  
            "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
              }	                
            });        
    });
};	

///Boton Editar Domicilios Lab-----------
$(document).on('click', '.btnUpdateEsp', function(){ 
    var id = $.trim($("#IDNroInscripcion").val());
    fila = $(this);
    zitem = $(this).closest("tr").find('td:eq(1)').text();
    //alert(zitem);
    var opcion=2;
    banderamodifico="ModificoEspecialidad";
    //alert(opcion);
    //alert(banderamodifico);
    $.ajax({
    url: "datosespecialidad.php",
    method: "POST",
    data: {id:id, opcion:opcion, zitem:zitem},
    dataSrc:""
    })
    .done(function(resultado) {
        var datoslabindiv=JSON.parse(resultado)
        //console.log(datoslab);
        $('#IdItemEsp').val(datoslabindiv[0].IdItemCuenta);
        $('#IdTipoEspc').val(datoslabindiv[0].DetalleJerarquiaEspecialidad);
        $('#IdEspecialidad').val(datoslabindiv[0].Descripcion);
        $('#MatriculaEsp').val(datoslabindiv[0].MatriculaEspecialidad);
        $('#FechaMatriculaEsp').val(datoslabindiv[0].FechaMatriculacion);
        $('#FechaVenceMatriculaEsp').val(datoslabindiv[0].VencimientoFechaMatriculacion);
        $('#UniversidadEsp').val(datoslabindiv[0].Universidad);
        $('#RecertificoME').val(datoslabindiv[0].Recertifico);
        $('#FechaRecertifaEsp').val(datoslabindiv[0].FechaRecertificacion);
        $('#FechaVenceRecerticaEsp').val(datoslabindiv[0].FechaVenceRecertificacion);

        $(".modal-header").css("background-color", "#5D6D7E");
        $(".modal-footer").css("background-color", "#F2F4F4");
        $(".modal-header").css("color", "white");
        $('.modal-title').html("Modificar Datos especialidad");	
        $("#modalesp").modal("show");
    
    });      
}); 

///Boton Editar Domicilios Lab-----------
$(document).on('click', '#NuevaEsp', function(){   
    //alert(1);
    $('#IdItemEsp').val("");
    $('#IdTipoEspc').val("");
    $('#IdEspecialidad').val("");
    $('#MatriculaEsp').val("");
    $('#FechaMatriculaEsp').val("");
    $('#FechaVenceMatriculaEsp').val("");
    $('#Universidad').val("");
    $('#RecertificoME').val("");
    $('#FechaRecertifaEsp').val("");
    $('#FechaVenceRecerticaEsp').val("");
  
    $(".modal-header").css("background-color", "#5D6D7E");
    $(".modal-footer").css("background-color", "#F2F4F4");
    $(".modal-header").css("color", "white");
    $('.modal-title').html("Nueva Especialidad");	
    $("#modalesp").modal("show");
    banderamodifico="NuevaEspecialidad";
    //alert(banderamodifico);  
  });   


//---------Agregar domicilo----------------
$(document).on('click', '#guardaesp', function(event){
    //alert("guardo datos");
    event.preventDefault();
    var id = $.trim($("#IDNroInscripcion").val());
    var zIdItemCuenta =$.trim($("#IdItemEsp").val());
    var zIdTipoEspc =$.trim($("#IdTipoEspc").val());
    var zIdEspecialidad =$.trim($("#IdEspecialidad").val());    
    var zMatriculaEsp =$.trim($("#MatriculaEsp").val());
    var zFechaMatriculaEsp =$.trim($("#FechaMatriculaEsp").val());
    var zFechaVenceMatriculaEsp =$.trim($("#FechaVenceMatriculaEsp").val());
    var zUniversidadEsp =$.trim($("#UniversidadEsp").val());
    var zRecertificoME =$('#RecertificoME').val();
    var zFechaRecertifaEsp =$('#FechaRecertifaEsp').val();
    var zFechaVenceRecerticaEsp =$('#FechaVenceRecerticaEsp').val();
  
    var opcion=3; 

    if(IdTipoEspc !='' && zIdEspecialidad != '' && zMatriculaEsp !='' && zFechaMatriculaEsp !='' && zFechaVenceMatriculaEsp !=''  && zUniversidadEsp != '' && zRecertificoME != '')            
    {
        //alert(banderamodifico);
        //alert(zIdItemCuenta);
        //alert(id);
        //alert(opcion); 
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
                    $.ajax({
                        url: "datosespecialidad.php",
                        method: "POST",
                        data: {id:id, zIdItemCuenta:zIdItemCuenta, zIdTipoEspc:zIdTipoEspc, zIdEspecialidad:zIdEspecialidad, 
                            zMatriculaEsp:zMatriculaEsp, zFechaMatriculaEsp:zFechaMatriculaEsp, zFechaVenceMatriculaEsp:zFechaVenceMatriculaEsp,
                            zUniversidadEsp:zUniversidadEsp, zRecertificoME:zRecertificoME, zFechaRecertifaEsp: zFechaRecertifaEsp, zFechaVenceRecerticaEsp:zFechaVenceRecerticaEsp,
                            opcion:opcion, banderamodifico:banderamodifico},
                        dataSrc:""
                        })
                        .done(function(resultado) {
                            Listadatosespecialidad();
                            $('#modalesp').modal('hide');
                            Swal.fire("Actualizado!", "Los cambios han sido guardado!", "success");
                            
                        });
                    }else{        
                        Swal.fire("Atención Datos No Guardados!", "Ud decidio no guarda los datos!", "error");
                }            
            });	        

    }else{
        if (IdTipoEspc === '') {
                //alert("Por favor, escribe tu nombre.");
                Swal.fire("Atención", "Por favor, seleccione el tipo de especialidad ", "error");
                $("#IdTipoEspc").focus();
                return false;
            }
        if (zIdEspecialidad === '') {
            //alert("Por favor, escribe tu DNI.");
            Swal.fire("Atención", "Por favor, seleccione una especialidad", "error");
            $("#IdEspecialidad").focus();
            return false;
        }
        if (zMatriculaEsp === '') {
            //alert("Por favor, escribe tu DNI.");
            Swal.fire("Atención", "Por favor, falta especificar la Matricula de la Especialidad", "error");
            $("#MatriculaEsp").focus();
            return false;
        }
        if (zFechaMatriculaEsp === '') {
            //alert("Por favor, escribe tu DNI.");
            Swal.fire("Atención", "Por favor, falta especificar la fecha de matriculación de la especialidad", "error");
            $("#FechaMatriculaEsp").focus();
            return false;
        }        
        if (zFechaVenceMatriculaEsp === '') {
            //alert("Por favor, escribe tu DNI.");
            Swal.fire("Atención", "Por favor, falta especificar la fecha de vencimiento de matriculación de la especialidad", "error");
            $("#FechaVenceMatriculaEsp").focus();
            return false;
        }   
        if (zUniversidadEsp === '') {
            //alert("Por favor, seleciona un miembro de grupo familiar.");
            Swal.fire("Atención", "Por favor, seleciona la Universidad", "error");
            $("#UniversidadEsp").focus();
            return false;
        }
        if (zRecertificoME === '') {
            //alert("Por favor, seleciona tu fecha de nacimineto.");
            Swal.fire("Atención", "Por favor, seleciona si la especialidad está recertificada o no", "error");
            $("#RecertificoME").focus();
            return false;
        }
    }      

});

//botón BORRAR Espc
$(document).on('click', '.btnBorrarEsp', function(){
    var znro = document.getElementById('IDNroInscripcion').value;
    fila = $(this);
    zitem= parseInt($(this).closest("tr").find('td:eq(1)').text());
        if (znro != '') {
            //alert(id);
            Swal.fire({
            title: 'Borrar Registro?',
            text: "Est\u00E1 seguro que desea borrar este registro",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'No',
            confirmButtonText: 'Si'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url:"borroEsp.php",
                        method:'POST',
                        data: {znro:znro, zitem:zitem},
                        success: function(respuestaborroflia){
                            var datosresp=JSON.parse(respuestaborroflia);
                            if (datosresp.status=='success'){
                                Listadatosespecialidad();
                                Swal.fire({icon: datosresp.status, title: datosresp.message})
                            } else {
                                Swal.fire({icon: datosresp.status, title: datosresp.message})
                            } 

                        }
                        });	
                }else{        
                        Swal.fire("Atención Registro No Borrado!", "Ud decidio no borrar el registro seleccionado!", "error");
                }            
            });	


        }else{
            Swal.fire("Atención Socio No Encontrado!", "Nro de socio incorrecto, por favor verificar e intente nuevamente!", "error");
        }
});	 