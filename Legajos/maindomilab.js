var banderamodifico="";

//botón LISTA DOMICILIOS LAB DEL SOCIO
function Listadatosdomilab(){
    //Swal.fire('Ud no tiene permiso para modificar los datos')
    var id = $.trim($("#IDNroInscripcion").val());
    //alert(x);
    var opcion=1;
    $.ajax({
    url: "datosdomilab.php",
    method: "POST",
    data: {id:id, opcion:opcion},
    dataSrc:""
    })
    .done(function(resultado) {
        var datoslab=JSON.parse(resultado)
        //console.log(datoslab);
          $('#tablaDomiLab').DataTable( {
			"bDestroy": true,
            "paging" : false,
		    "responsive": true,
			"async" : false,
            "autoWidth": false,
            "searching": false,
            data : datoslab,
            "columns": [
                {"data": "op"},                                        
                {"data": "IdItemCuenta"},
                {"data": "TipoDomicilioLaboral"},
                {"data": "Establecimiento"},
                {"data": "TipoHorario"},            
                {"data": "Provincia"},
                {"data": "Departamento"},
                {"data": "LocalidadLaboral"},            
                {"data": "BarrioLaboral"},
                {"data": "CalleLaboral"},
                {"data": "NroCasaLaboral"},
                {"data": "PisoLaboral"},
                {"data": "DeptoLaboral"},
                {"data": "TelefonoLaboral"},
                {"data": "CelularLaboral"},
                {"data": "HorarioLunes"},
                {"data": "HorarioMartes"},
                {"data": "HorarioMiercoles"},
                {"data": "HorarioJueves"},
                {"data": "HorarioViernes"},
                {"data":  "HorarioSabado"},
                {"data":  "HorarioDomingo"},
                {"data": "OtrosHorarios"},
                {"data": "LugaresAtencionInteriror"},
                {"data": "HorariosLugaresAtencionInteriror"}
            ],
			"columnDefs": [
					{ "width": "5%", "targets": 0 },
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
$(document).on('click', '#NuevoDomiLab', function(){   
  //alert(1);
  
  $('#IdItemCuenta').val("");
  $('#IdTipoDomicilioLaboral').val("");
  $('#IdEstablecimiento').val("");
  $('#IdTipoHorario').val("");
  $('#IdProvinciaLaboral').val("");
  $('#IdDepartamentoLaboral').val("");
  $('#LocalidadDomiLab').val("");
  $('#BarrioLaboral').val("");
  $('#CalleDomiLab').val("");
  $('#NroCasaDomiLab').val("");
  $('#PisoDomiLab').val("");
  $('#DptoDomiLab').val("");
  $('#TelefonoDomiLab').val("");
  $('#CelularDomiLab').val("");
  $('#HorarioLunes').val("");
  $('#HorarioMartes').val("");        
  $('#HorarioMiercoles').val("");
  $('#HorarioJueves').val("");        
  $('#HorarioViernes').val("");        
  $('#HorarioSabado').val("");        
  $('#AtencionInterior').val("");        
  $('#LugaresAtencionInteriror').val("");        
  $('#HorariosLugaresAtencionInteriror').val("");   

  $(".modal-header").css("background-color", "#5D6D7E");
  $(".modal-footer").css("background-color", "#F2F4F4");
  $(".modal-header").css("color", "white");
  $('.modal-title').html("Nuevo Domicilio Laboral");	
  $("#domilabmodal").modal("show");
  banderamodifico="NuevoDomiLab";
  //alert(banderamodifico);  
});   

//---------Agregar domicilo----------------
$(document).on('click', '#guardadomilab', function(event){
    //alert("guardo datos");
    event.preventDefault();
    var id = $.trim($("#IDNroInscripcion").val());
    var zIdItemCuenta =$.trim($("#IdItemCuenta").val());
    var zIdProvinciaLaboral =$.trim($("#IdProvinciaLaboral").val());
    var zIdDepartamentoLaboral =$.trim($("#IdDepartamentoLaboral").val());
    var zIdTipoHorario =$.trim($("#IdTipoHorario").val());
    var zIdTipoDomicilioLaboral =$.trim($("#IdTipoDomicilioLaboral").val());
    var zIdEstablecimiento =$.trim($("#IdEstablecimiento").val());
    var zLocalidadDomiLab =$('#LocalidadDomiLab').val();
    var zBarrioLaboral =$('#BarrioDomiLab').val();
    var zCalleLaboral =$('#CalleDomiLab').val();
    var zNroCasaDomiLab =$('#NroCasaDomiLab').val();
    var zPisoDomiLab =$('#PisoDomiLab').val();
    var zDptoDomiLab =$('#DptoDomiLab').val();
    var zTelefonoDomiLab =$('#TelefonoDomiLab').val();
    var zCelularDomiLab =$('#CelularDomiLab').val();
    var zHorarioLunes =$('#HorarioLunes').val();
    var zHorarioMartes =$('#HorarioMartes').val();        
    var zHorarioMiercoles =$('#HorarioMiercoles').val();
    var zHorarioJueves =$('#HorarioJueves').val();        
    var zHorarioViernes =$('#HorarioViernes').val();        
    var zHorarioSabado =$('#HorarioSabado').val();        
    var zAtencionInterior =$('#AtencionInterior').val();        
    var zLugaresAtencionInteriror =$('#LugaresAtencionInteriror').val();        
    var zHorariosLugaresAtencionInteriror =$('#HorariosLugaresAtencionInteriror').val();    
    var opcion=3; 

    if(zIdTipoDomicilioLaboral !='' && zIdEstablecimiento != '' && zCalleLaboral !='' && zNroCasaDomiLab !='' && zCelularDomiLab !=''  && zIdTipoHorario != '' && zHorarioLunes != '' && zHorarioMartes != '')            
    {
        //alert(banderamodifico);
        //alert(zIdItemCuenta);
        //alert(id);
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
                        url: "datosdomilab.php",
                        method: "POST",
                        data: {id:id, zIdItemCuenta:zIdItemCuenta, zIdProvinciaLaboral:zIdProvinciaLaboral, zIdDepartamentoLaboral:zIdDepartamentoLaboral, 
                            zIdTipoDomicilioLaboral:zIdTipoDomicilioLaboral, zIdEstablecimiento:zIdEstablecimiento, zLocalidadDomiLab:zLocalidadDomiLab,
                            zBarrioLaboral:zBarrioLaboral, zCalleLaboral:zCalleLaboral, zNroCasaDomiLab: zNroCasaDomiLab, zPisoDomiLab:zPisoDomiLab, zDptoDomiLab:zDptoDomiLab, 
                            zTelefonoDomiLab:zTelefonoDomiLab, zCelularDomiLab:zCelularDomiLab, zHorarioLunes:zHorarioLunes, zHorarioMartes:zHorarioMartes, zHorarioMiercoles:zHorarioMiercoles,
                            zHorarioJueves:zHorarioJueves, zHorarioViernes:zHorarioViernes, zHorarioSabado:zHorarioSabado, zAtencionInterior:zAtencionInterior, 
                            zLugaresAtencionInteriror:zLugaresAtencionInteriror, zHorariosLugaresAtencionInteriror:zHorariosLugaresAtencionInteriror, zIdTipoHorario:zIdTipoHorario,
                            opcion:opcion, banderamodifico:banderamodifico},
                        dataSrc:""
                        })
                        .done(function(resultado) {
                            Listadatosdomilab();
                            $('#domilabmodal').modal('hide');
                            Swal.fire("Actualizado!", "Los cambios han sido guardado!", "success");
                            
                        });
                    }else{        
                        Swal.fire("Atención Datos No Guardados!", "Ud decidio no guarda los datos!", "error");
                }            
            });	        

    }else{
        if (zIdTipoDomicilioLaboral === '') {
                //alert("Por favor, escribe tu nombre.");
                Swal.fire("Atención", "Por favor, seleccione un tipo de domicilio laboral ", "error");
                $("#IdTipoDomicilioLaboral").focus();
                return false;
            }
        if (zIdEstablecimiento === '') {
            //alert("Por favor, escribe tu DNI.");
            Swal.fire("Atención", "Por favor, seleccione un establecimiento laboral", "error");
            $("#IdEstablecimiento").focus();
            return false;
        }
        if (zCalleLaboral === '') {
            //alert("Por favor, escribe tu DNI.");
            Swal.fire("Atención", "Por favor, falta especificar la calle", "error");
            $("#CalleDomiLab").focus();
            return false;
        }
        if (zNroCasaDomiLab === '') {
            //alert("Por favor, escribe tu DNI.");
            Swal.fire("Atención", "Por favor, falta especificar el nro de casa", "error");
            $("#NroCasaDomiLab").focus();
            return false;
        }        
        if (zCelularDomiLab === '') {
            //alert("Por favor, escribe tu DNI.");
            Swal.fire("Atención", "Por favor, falta especificar el nro de celular laboral", "error");
            $("#CelularDomiLab").focus();
            return false;
        }   
        if (zIdTipoHorario === '') {
            //alert("Por favor, seleciona un miembro de grupo familiar.");
            Swal.fire("Atención", "Por favor, seleciona tipo de atención", "error");
            $("#IdTipoHorario").focus();
            return false;
        }
        if (zHorarioLunes === '') {
            //alert("Por favor, seleciona tu fecha de nacimineto.");
            Swal.fire("Atención", "Por favor, seleciona un horario para el día Lunes", "error");
            $("#HorarioLunes").focus();
            return false;
        }
    }      

});

///Boton Editar Domicilios Lab-----------
$(document).on('click', '.btnupdateDomiLab', function(){   
    var id = $.trim($("#IDNroInscripcion").val());
    fila = $(this);
    zitem = $(this).closest("tr").find('td:eq(1)').text();
    //alert(zitem);
    var opcion=2;
    banderamodifico="ModificoDomiLab";
    //alert(opcion);
    //alert(banderamodifico);
    $.ajax({
    url: "datosdomilab.php",
    method: "POST",
    data: {id:id, opcion:opcion, zitem:zitem},
    dataSrc:""
    })
    .done(function(resultado) {
        var datoslabindiv=JSON.parse(resultado)
        //console.log(datoslab);
        $('#IdItemCuenta').val(datoslabindiv[0].IdItemCuenta);
        $('#IdTipoDomicilioLaboral').val(datoslabindiv[0].TipoDomicilioLaboral);
        $('#IdEstablecimiento').val(datoslabindiv[0].Establecimiento);
        $('#IdTipoHorario').val(datoslabindiv[0].TipoHorario);
        $('#IdProvinciaLaboral').val(datoslabindiv[0].Provincia);
        $('#IdDepartamentoLaboral').val(datoslabindiv[0].Departamento);
        $('#LocalidadDomiLab').val(datoslabindiv[0].LocalidadLaboral);
        $('#BarrioLaboral').val(datoslabindiv[0].BarrioLaboral);
        $('#CalleDomiLab').val(datoslabindiv[0].CalleLaboral);
        $('#NroCasaDomiLab').val(datoslabindiv[0].NroCasaLaboral);
        $('#PisoDomiLab').val(datoslabindiv[0].PisoLaboral);
        $('#DptoDomiLab').val(datoslabindiv[0].DeptoLaboral);
        $('#TelefonoDomiLab').val(datoslabindiv[0].TelefonoLaboral);
        $('#CelularDomiLab').val(datoslabindiv[0].CelularLaboral);
        $('#HorarioLunes').val(datoslabindiv[0].HorarioLunes);
        $('#HorarioMartes').val(datoslabindiv[0].HorarioMartes);        
        $('#HorarioMiercoles').val(datoslabindiv[0].HorarioMiercoles);
        $('#HorarioJueves').val(datoslabindiv[0].HorarioJueves);        
        $('#HorarioViernes').val(datoslabindiv[0].HorarioViernes);        
        $('#HorarioSabado').val(datoslabindiv[0].HorarioSabado);        
        $('#AtencionInterior').val(datoslabindiv[0].OtrosHorarios);        
        $('#LugaresAtencionInteriror').val(datoslabindiv[0].LugaresAtencionInteriror);        
        $('#HorariosLugaresAtencionInteriror').val(datoslabindiv[0].HorariosLugaresAtencionInteriror);        

        $(".modal-header").css("background-color", "#5D6D7E");
        $(".modal-footer").css("background-color", "#F2F4F4");
        $(".modal-header").css("color", "white");
        $('.modal-title').html("Modificar Datos Domicilio Laboral");	
        $("#domilabmodal").modal("show");
    
    });    
        
  });	

      
//botón BORRAR Domi Lab
$(document).on('click', '.btnBorrarDomiLab', function(){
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
                        url:"borrodomilab.php",
                        method:'POST',
                        data: {znro:znro, zitem:zitem},
                        success: function(respuestaborroflia){
                            var datosresp=JSON.parse(respuestaborroflia);
                            if (datosresp.status=='success'){
                                Listadatosdomilab();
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