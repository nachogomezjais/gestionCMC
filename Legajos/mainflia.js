
function ListaFlia(){
            var id = $.trim($("#IDNroInscripcion").val());
            opcion = "Listaflia";
            //alert(opcion);    
            $.ajax({
            url: "guardoflia.php",
            method: "POST",
            data: {id:id, opcion:opcion },
            dataSrc:""
            })
            .done(function(resulflia) {
            var datosflia=JSON.parse(resulflia)
            //console.log(datosflia);
            $('#tablagrupofiliar').DataTable( {
            "bDestroy": true,
            "paging" : false,
		    "responsive": true,
			"async" : false,
            "autoWidth": false,
            "searching": false,
            data : datosflia,
            "columns": [
            {"data": "op"},
            {"data": "Nombre"},
            {"data": "Detalle"},
            {"data": "FechaNac"},
            {"data": "Edad"},            
            {"data": "Documento"}
            ],
			"columnDefs": [
					{ "width": "5%", "targets": 0 },
                    { "width": "30%", "targets": 1 }
			],             
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
              }	                
            });


            });    
    };    

//botón BORRAR FLIA
	$(document).on('click', '.btnBorrarflia', function(){
        var znro = document.getElementById('IDNroInscripcion').value;
        fila = $(this);
        id = parseInt($(this).closest("tr").find('td:eq(5)').text());
            if (znro != '') {
                opcion=2;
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
                            url:"borroflia.php",
                            //async:false,
                            method:'POST',
                            data:{opcion:opcion, dni:id}, //enviamos opcion 4 para que haga un SELECT
                            success: function(respuestaborroflia){
                                var datosresp=JSON.parse(respuestaborroflia);
                                if (datosresp.status=='success'){
                                    ListaFlia()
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

    //botón EDITAR FLIA
	$(document).on('click', '.btnupdateflia', function(){
        var znro = document.getElementById('IDNroInscripcion').value;
        let pTipoFlia;
        let Tipo;
        fila = $(this);
        znombreflia = $(this).closest("tr").find('td:eq(1)').text();
        pTipoFlia= $(this).closest("tr").find('td:eq(2)').text();
        zFechaNacflia = $(this).closest("tr").find('td:eq(3)').text();
        zDNIflia = $(this).closest("tr").find('td:eq(5)').text();

        /*switch ($.trim(pTipoFlia)) {
            case "Titular":
                Tipo=0
                break;
            case "Conyuge":
                Tipo=1
                break;
            case "Hijo":
                Tipo=2
                break;
            case "Madre":
                Tipo=3
                break;
            case "Padre":
                Tipo=4
                break;
            default:
                break;
        } */   
        //zDNIflia = parseInt($(this).closest("tr").find('td:eq(2)').text());
            if (znro != '') {
                //alert(id);
                $("#nombreflia").val(znombreflia);
                $("#TipoFlia").val($.trim(pTipoFlia));
                $("#FechaNacflia").val(zFechaNacflia);
                $("#DNIflia").val(zDNIflia);
                $( "#DNIflia" ).prop( "disabled", true ); //Disable
                opcion="Modificaflia";
                //alert(opcion);
                $(".card-header").css("background-color", "#00CCFF");
                $(".card-header").css("color", "white");
                $("#tablagrupofiliar").hide();
                $("#Muestraflia").show();
                $("#frmcrud").show(); 
            }else{
                Swal.fire("Atención Socio No Encontrado!", "Nro de socio incorrecto, por favor verificar e intente nuevamente!", "error");
            }
	});	

    

        //botón GUARDAR FLIA    
        $(document).on('click', '#botonguardadatosflia', function(event){
            //Swal.fire('Ud no tiene permiso para modificar los datos')
            event.preventDefault();
            var id = $.trim($("#IDNroInscripcion").val());  
            var zdniflia = $.trim($("#DNIflia").val());
            var znombreflia = $.trim($("#nombreflia").val());
            var zTipoFlia = $.trim($("#TipoFlia").val());
            var zFechaNacflia = $.trim($("#FechaNacflia").val());
            //alert(x);
            //alert(opcion);
            if(id != '' && opcion !='' && zdniflia != '' && znombreflia != '' && zTipoFlia != '' && zFechaNacflia != '')            
            {
                if (opcion != 'Modificaflia' && opcion != 'Agregarflia' ) {
                //alert("Por favor, escribe tu nombre.");
                Swal.fire("Atención", "Por favor, haga clic en el botón Agregar Miembro si desea agregar un nuevo integrante al grupo familiar, o bien seleccione un miembro de la grilla que desea modificar sus datos!", "error");
                $("#nombreflia").focus();
                return false;
                }else{                   
                    $.ajax({
                    url: "guardoflia.php",
                    method: "POST",
                    data: {id:id, znombreflia:znombreflia, zTipoFlia:zTipoFlia, zFechaNacflia:zFechaNacflia, zdniflia:zdniflia , opcion:opcion},
                    dataSrc:""
                    })
                    .done(function(resultado) {
                        ListaFlia()
                        $("#DNIflia").val("");
                        $("#nombreflia").val("");
                        $("#TipoFlia").val("");
                        $("#FechaNacflia").val("");
                        $("#DNIflia" ).prop( "disabled", false ); //Disable
                        $("#tablagrupofiliar").show();
                        $("#Muestraflia").hide(); 
                        $("#frmcrud").hide();                        
                        Swal.fire("Actualizado!", "Los cambios han sido guardado!", "success");
                        //console.log(id);
                        $.ajax({
                            url:"correo.php", //enviamos correo
                            method:"POST",
                            data:{id:id}                             
                        });
                    });
                }        
            }else{
                if (id === '') {
                    //alert("Por favor, escribe tu nombre.");
                    Swal.fire("Atención", "Por favor, seleccione un socio!", "error");
                    $("#IDNroInscripcion").focus();
                    return false;
                }
                if (znombreflia === '') {
                        //alert("Por favor, escribe tu nombre.");
                        Swal.fire("Atención", "Por favor, escribe tu nombre!", "error");
                        $("#nombreflia").focus();
                        return false;
                    }
                if (zdniflia === '') {
                    //alert("Por favor, escribe tu DNI.");
                    Swal.fire("Atención", "Por favor, escribe tu DNI", "error");
                    $("#DNIflia").focus();
                    return false;
                }
                if (zTipoFlia === '') {
                    //alert("Por favor, seleciona un miembro de grupo familiar.");
                    Swal.fire("Atención", "Por favor, seleciona un miembro de grupo familiar", "error");
                    $("#TipoFlia").focus();
                    return false;
                }
                if (zFechaNacflia === '') {
                    //alert("Por favor, seleciona tu fecha de nacimineto.");
                    Swal.fire("Atención", "Por favor, seleciona tu fecha de nacimineto", "error");
                    $("#FechaNacflia").focus();
                    return false;
                }
            }    
        

	});	

     //botón NUEVO FLIA    
     $(document).on('click', '#Nuevoflia', function(){
        $("#DNIflia" ).prop( "disabled", false ); //Disable
        $("#DNIflia").val("");
        $("#nombreflia").val("");
        $("#TipoFlia").val("");
        $("#FechaNacflia").val("");
        opcion="Agregarflia";
        //alert(opcion);
        $(".card-header").css("background-color", "#28a745");
        $(".card-header").css("color", "white");
        $("#tablagrupofiliar").hide();
        $("#Muestraflia").show();
        $("#frmcrud").show(); 
     });	



