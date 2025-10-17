
function buscasocio(){
    //alert('Has presionado ENTER');
    var id = $.trim($("#IDNroInscripcion").val());
    var action = 'update';
    //alert(x);
    $.ajax({
    url: "datos.php",
    method: "POST",
    data: {id:id},
    dataSrc:""
    })
    .done(function(resultado) {
    var datos=JSON.parse(resultado)
    //console.log(datos);
    if(Array.isArray(datos) && datos.length){        
        $('#nombres').val(datos[0].Nombre);
        $('#FechaNac').val(datos[0].FechaNac);
        $('#NacidoEn').val(datos[0].NacidoEn);
        $('#LugarOrigen').val(datos[0].LugarOrig);
        $('#EstadoCivil').val(datos[0].EstadoCivil);
        $('#Sexo').val(datos[0].Sexo);
        $('#TipoDoc').val(datos[0].TipoDoc);
        $('#dni').val(datos[0].Documento);   
        $('#Nacionalidad').val(datos[0].Nacionalidad);   
        $('#Provincia').val(datos[0].Provincia);   
        $('#Departamento').val(datos[0].Departamento);   
        $('#Localidad').val(datos[0].Localidad);           
        $('#Barrio').val(datos[0].BarrioParticular); 
        $('#Calle').val(datos[0].CalleParticular); 
        $('#NroCasa').val(datos[0].NroCasaParticular); 
        $('#Piso').val(datos[0].PisoParticular); 
        $('#Dpto').val(datos[0].DeptoParticular); 
        $('#CodigoPostal').val(datos[0].CodigoPostalParticular); 
        $('#Telefono').val(datos[0].TelefonoParticular); 
        $('#Celular').val(datos[0].CelularParticular); 
        $('#Email').val(datos[0].EMail); 
        $('#FechaInscripcion').val(datos[0].FechaInscripcion);
        $('#MatriculaProvincial').val(datos[0].MatriculaProvincial);
        $('#MatriculaNacional').val(datos[0].MatriculaNacional);
        $('#TipoSocio').val(datos[0].TipoSoc);
        $('#MedicoResp').val(datos[0].Responsable);
        $('#FechaBaja').val(datos[0].FechaBaja);
        $('#MotivoBaja').val(datos[0].MotivoBaja);
        $('#NroIngBrutos').val(datos[0].NroIngBto);
        $('#ImpuestoGanancias').val(datos[0].Condicion);
        $('#CUIT').val(datos[0].Cuit);
        $('#CondicionIVA').val(datos[0].DescripcionIVA);
        $('#Titulo').val(datos[0].Titulo);
        $('#EspecialidadPrincipal').val(datos[0].EspecPrincipal);
        $('#FechaRecibido').val(datos[0].FechaRecibido);  
        $('#Categoria').val(datos[0].Categoria);  
        $('#Universidad').val(datos[0].Universidad);  
        $('#Facultad').val(datos[0].Facultad);  
        $('#NroSupIntSalud').val(datos[0].NroAnsal);  
        $('#FechaVencNroSupIntSalud').val(datos[0].NroAnsal1);  
        $('#PrestadorPami').val(datos[0].PrestadorPami);
        $('#EstadoRojo').val(datos[0].EstadoRojo);  
        
        //$('#zsocio').val("Legajo Médico Socio Nro: " + id + " - " + datos[0].Nombre + " - M.P.: " + datos[0].MatriculaProvincial);
        //$('#zsocio').html("Socio Nro: " + id + " - " + datos[0].Nombre + " - M.P.: " + datos[0].MatriculaProvincial);
        //ListaFlia()
        //Listadatosespecialidad()
        //Listadatosdomilab()
        /*$.ajax({
            method: "POST",
            url: "muestrafoto.php",
            data: {id:id},
          })
            .done(function( response ) {
              $("#fotosoc").html(response);
        });*/

    }else{ 
        //alert("no hay datos"); 
        //console.log(datos.length);
        $('#nombres').val("");
        $('#FechaNac').val("");
        $('#NacidoEn').val("");
        $('#LugarOrigen').val("");   
        $('#EstadoCivil').val("");
        $('#Sexo').val("");        
        $('#TipoDoc').val("");
        $('#dni').val("");   
        $('#Nacionalidad').val("");   
        $('#Provincia').val("");
        $('#Departamento').val("");   
        $('#Localidad').val("");   
        $('#Barrio').val(""); 
        $('#Calle').val(""); 
        $('#NroCasa').val(""); 
        $('#Piso').val("");         
        $('#Dpto').val(""); 
        $('#CodigoPostal').val(""); 
        $('#Telefono').val(""); 
        $('#Celular').val(""); 
        $('#Email').val(""); 
        $('#FechaInscripcion').val("");
        $('#MatriculaProvincial').val("");
        $('#MatriculaNacional').val("");
        $('#TipoSocio').val("");
        $('#MedicoResp').val("");
        $('#FechaBaja').val("");
        $('#MotivoBaja').val("");
        $('#NroIngBrutos').val("");
        $('#ImpuestoGanancias').val("");
        $('#CUIT').val("");     
        $('#CondicionIVA').val("");
        $('#Titulo').val("");
        $('#EspecialidadPrincipal').val("");
        $('#FechaRecibido').val("");  
        $('#Categoria').val(""); 
        $('#Universidad').val(""); 
        $('#Facultad').val("");
        $('#NroSupIntSalud').val("");  
        $('#FechaVencNroSupIntSalud').val("");  
        $('#PrestadorPami').val("");  
        $('#zsocio').val(""); 
        $('#EstadoRojo').val("");                    
        Swal.fire("Atención Socio No Encontrado!", "Nro de socio incorrecto, por favor verificar e intente nuevamente!", "error");
    }       
    });        
};    



//Presiona ENTER para buscar socio   
$("#IDNroInscripcion").keyup(function(e) {
if(e.keyCode == 13) {
    var znro = document.getElementById('IDNroInscripcion').value;
    if (znro != '') {
        buscasocio()
    }else{
        Swal.fire("Atención Socio No Encontrado!", "Nro de socio incorrecto, por favor verificar e intente nuevamente!", "error");
    }
}
});
	



