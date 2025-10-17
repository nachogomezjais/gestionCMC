function BuscaRLiq(zmp) {
     var parametros = {zmp};
	 alert(zmp);
$.ajax({
    data:parametros,
    //url:'verdatos.php',
    type: 'post',
    beforeSend: function () {
        $("#resultado").html("Procesando, espere por favor...");
    },
    success: function (response) {   
        $("#resultado").html(response);
    }
});
}

function Buscar(zmes,zanio,zsocio) {
     var parametros = {"zmes":zmes,"zanio":zanio,"zsocio":zsocio};
$.ajax({
    data:parametros,
    url:'procesoAjax.php',
    type: 'post',
    beforeSend: function () {
        $("#resultado").html("Procesando, espere por favor");
    },
    success: function (response) {   
        $("#resultado").html(response);
    }
});
}


function editar_modal(id){
  var id=id;
  alert();
  $.ajax({      
      data: {id: id},
      url: 'verdatos.php',
      type: 'get',
      dataType : "json",
      async: false,
      error: function(X){
            alert("ha ocurrido un error");            
        },
      success: function(respuesta){         
        /*alert(respuesta.bandera);*/
        if(respuesta.bandera){
          document.getElementById('form_nombre_editar').value=respuesta.MatriculaProvincial;
          document.getElementById('form_correo_editar').value=respuesta.Nombre;
          document.getElementById('form_pass_editar').value="";
          /*document.getElementById('form_estado_editar').value=respuesta.estado;*/
          document.getElementById('form_tipo_editar').value=respuesta.tipo;
          $("#editarUsuarioModal").modal("toggle");   
        }
      }
    });  
 }
 

$('.openBtn').on('click',function(){
     var zmp = $(this).attr('zmatricula');
	 //alert(zmp);
    $('.modal-body').load('verdatos.php?id='+zmp ,function(){
        $('#myModal').modal({show:true});
    });
});
