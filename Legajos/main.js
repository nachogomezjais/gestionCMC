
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
        
        //$('#zsocio').val("Legajo Médico Socio Nro: " + id + " - " + datos[0].Nombre + " - M.P.: " + datos[0].MatriculaProvincial);
        $('#zsocio').html("Socio Nro: " + id + " - " + datos[0].Nombre + " - M.P.: " + datos[0].MatriculaProvincial);
        ListaFlia()
        Listadatosespecialidad()
        Listadatosdomilab()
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
        Swal.fire("Atención Socio No Encontrado!", "Nro de socio incorrecto, por favor verificar e intente nuevamente!", "error");
    }       
    });        
};    

//botón EDITAR DATOS DEL SOCIO    
$(document).on('click', '#update', function(){
    //Swal.fire('Ud no tiene permiso para modificar los datos')
    var id = $.trim($("#IDNroInscripcion").val());
    var znombre = $.trim($("#nombres").val());
    var zfechanac= $("#FechaNac").val();
    var znacidoen= $('#NacidoEn').val();
    var zlugarorigen=$('#LugarOrigen').val();
    var zestadocivil= $('#EstadoCivil').val();
    var zsexo= $('#Sexo').val();     
    var zdni = $.trim($("#dni").val());
    var znacionalidad=$('#Nacionalidad').val();
    var zprovincia=$('#Provincia').val();           
    var zdpto=$('#Departamento').val();                      
    var zlocalidad=$('#Localidad').val();
    var zbarrio=$('#Barrio').val(); 
    var zcalle=$('#Calle').val(); 
    var znrocasa=$('#NroCasa').val(); 
    var zdptocasa=$('#Dpto').val();
    var zpiso=$('#Piso').val();  
    var zcp=$('#CodigoPostal').val(); 
    var ztelefono=$('#Telefono').val(); 
    var zCelular = $.trim($("#Celular").val());
    var zEmail = $.trim($("#Email").val());
    var zfechainscripcion=$('#FechaInscripcion').val();
    var zmp=$('#MatriculaProvincial').val();
    var zmpnac=$('#MatriculaNacional').val();
    var ztiposocio=$('#TipoSocio').val();
    var zmedicoresp=$('#MedicoResp').val();
    var zfechabaja=$('#FechaBaja').val();
    var zmotivobaja=$('#MotivoBaja').val();
    var znroingbto=$('#NroIngBrutos').val();
    var znroimpg=$('#ImpuestoGanancias').val();    
    var zcuit=$('#CUIT').val();  
    var zcondiva=$('#CondicionIVA').val();
    var ztitulo=$('#Titulo').val();
    var zesp=$('#EspecialidadPrincipal').val();
    var zfecharecibido= $('#FechaRecibido').val();  
    var zcategoria=$('#Categoria').val();     
    var zuniversidad=$('#Universidad').val(); 
    var zfacultad=$('#Facultad').val();
    var znrosupintsalud=$('#NroSupIntSalud').val();  
    var zfechavennrosupintsalud=$('#FechaVencNroSupIntSalud').val();  
    var zprestadorpami=$('#PrestadorPami').val(); 

    if(id != '' && znombre !='' && zdni != '' && zCelular != '' && zEmail !=''  && zmp !=''  && ztiposocio !='' && zcuit !='')            
    {
        //alert(zlugarorigen);    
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
                    url: "guardadatos.php",
                    method: "POST",
                    data: {id:id, znombre:znombre, zfechanac:zfechanac, znacidoen:znacidoen, zlugarorigen:zlugarorigen, zestadocivil:zestadocivil, zsexo:zsexo, zdni:zdni,
                          znacionalidad:znacionalidad, zprovincia:zprovincia, zdpto:zdpto, zlocalidad:zlocalidad, zbarrio:zbarrio, zcalle:zcalle, znrocasa:znrocasa,
                          zdptocasa:zdptocasa, zpiso:zpiso, zcp:zcp, ztelefono:ztelefono, zCelular:zCelular, zEmail:zEmail,
                          zfechainscripcion:zfechainscripcion, zmp:zmp, zmpnac:zmpnac, ztiposocio:ztiposocio, zmedicoresp:zmedicoresp, zfechabaja:zfechabaja, zmotivobaja:zmotivobaja,
                          znroingbto:znroingbto, znroimpg:znroimpg, zcuit:zcuit, zcondiva:zcondiva, ztitulo:ztitulo, zesp:zesp, zfecharecibido:zfecharecibido, zcategoria:zcategoria,
                          zuniversidad:zuniversidad, zfacultad:zfacultad, znrosupintsalud:znrosupintsalud, zfechavennrosupintsalud:zfechavennrosupintsalud, zprestadorpami:zprestadorpami
                          },
                    dataSrc:""
                    })
                    .done(function(resultado) {
                        Swal.fire("Actualizado!", "Los cambios han sido guardado!", "success");
                    });
                }else{        
                    Swal.fire("Atención Datos No Guardados!", "Ud decidio no guarda los datos!", "error");
            }            
        });	                    
    }else{
        if (id === '') {
            //alert("Por favor, escribe tu nombre.");
            Swal.fire("Atención", "Por favor, seleccione un socio!", "error");
            $("#IDNroInscripcion").focus();
            return false;
        }
        if (znombre === '') {
                //alert("Por favor, escribe tu nombre.");
                Swal.fire("Atención", "Por favor, escribe tu nombre!", "error");
                $("#nombreflia").focus();
                return false;
            }
        if (zdni === '') {
            //alert("Por favor, escribe tu DNI.");
            Swal.fire("Atención", "Por favor, escribe tu DNI", "error");
            $("#DNIflia").focus();
            return false;
        }

        if (zCelular === '') {
            //alert("Por favor, escribe tu celular.");
            Swal.fire("Atención", "Por favor, escribe tu número de celular", "error");
            $("#Celular").focus();
            return false;
        }
        
        if (zEmail === '') {
            //alert("Por favor, escribe tu email.");
            Swal.fire("Atención", "Por favor, escribe tu direción de correo electronico", "error");
            $("#Email").focus();
            return false;
        }        

        if (zmp === '') {
            //alert("Por favor, escribe tu mp.");
            Swal.fire("Atención", "Por favor, escribe tu Matrícula", "error");
            $("#MatriculaProvincial").focus();
            return false;
        }  
        if (ztiposocio === '') {
            //alert("Por favor, seleciona tipo de socio.");
            Swal.fire("Atención", "Por favor, selecciona el tipo de socio al que pertenece", "error");
            $("#TipoSocio").focus();
            return false;
        }  
        if (zcuit === '') {
            //alert("Por favor, seleciona tipo de socio.");
            Swal.fire("Atención", "Por favor, escribe tu nro de CUIT", "error");
            $("#CUIT").focus();
            return false;
        }  

        
        
    }        

});	


//Presiona ENTER para buscar socio   
$("#IDNroInscripcion").keyup(function(e) {
if(e.keyCode == 13) {
    var znro = document.getElementById('IDNroInscripcion').value;
    if (znro != '') {
        buscasocio()
        $("#tablagrupofiliar").show();
        $("#Muestraflia").hide();
        $("#frmcrud").hide();
    }else{
        Swal.fire("Atención Socio No Encontrado!", "Nro de socio incorrecto, por favor verificar e intente nuevamente!", "error");
    }
}
});

//botón BUSCAR
/*$(document).on('click', '#buscar', function(){
var znro = document.getElementById('IDNroInscripcion').value;
    if (znro != '') {
        buscasocio()
    }else{
        Swal.fire("Atención Socio No Encontrado!", "Nro de socio incorrecto, por favor verificar e intente nuevamente!", "error");
    }
});*/	


//botón BUSCAR socio haciendo clic
$(document).on('click', '#buscarsocio', function(){
var znro = document.getElementById('IDNroInscripcion').value;
    if (znro != '') {
        buscasocio()
        $("#tablagrupofiliar").show();
        $("#Muestraflia").hide();
        $("#frmcrud").hide();                        
    }else{
        Swal.fire("Atención Socio No Encontrado!", "Nro de socio incorrecto, por favor verificar e intente nuevamente!", "error");
    }
});	

//SELECCIONA CONTENIDO INPUT
$("input[type=number]").focus(function(){	   
    this.select("#IDNroInscripcion");
});  

$("#tabEspecialidades").click(function(){
//$("#barra1").css("display", "block");
$('#barra1').css('display', 'none');
});

$("#tabGrupoDomiLab").click(function(){
//$("#barra1").css("display", "block");
$('#barra1').css('display', 'none');
});

$("#tabGrupoFamiliar").click(function(){
//$("#barra1").css("display", "block");
$('#barra1').css('display', 'none');
$("#tablagrupofiliar").show();
});


$("#tabdatospersonales").click(function(){
$("#barra1").css("display", "block");
});

$("#tabdatosprof").click(function(){
$("#barra1").css("display", "block");
});    

$("#Muestraflia").click(function(){
$("#tablagrupofiliar").show();
$("#Muestraflia").hide();
$("#frmcrud").hide();   
});


//botón BUSCAR
$(document).on('click', '#cambiafotosocio', function(){
    //alert("Foto");
    var id = document.getElementById('IDNroInscripcion').value;
    //alert(znro);
    if (id != '') {
        //alert(id);
        
        $.ajax({
            method: "POST",
            url: "modalcambiafoto.php",
            data: {id:id},
        })
            .done(function( response ) {
              $("#fotosoc").html(response);
              $(".modal-header").css("background-color", "#5D6D7E");
              $(".modal-footer").css("background-color", "#F2F4F4");
              $(".modal-header").css("color", "white");
              $('.modal-title').html("Foto - "+id);	
              $("#modalfoto").modal("show");  
        });

    }else{
        Swal.fire("Atención Socio No Encontrado!", "Nro de socio incorrecto, por favor verificar e intente nuevamente!", "error");
    }
});	