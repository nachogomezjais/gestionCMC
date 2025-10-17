 <script type="text/javascript">
function genpdf() {

  var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
  var mes=periodo.getMonth()+1;
  var anio=periodo.getFullYear();
  //alert(mes + '  ' + anio);
  var r = confirm("Descargar el PDF del listado Actual ?");
  if (r == true) {
	window.location.href = "<?php echo base_url();?>"+ "facturaciones/fverfactu_pdf/" + mes + "/" + anio;    
  }  

  
};
			

function RefreshTable(zTipo)
{

	if (zTipo=='C') {
		urlData= "<?php echo base_url();?>"+ "nomencladores/cargoNomenclador/OC<?='/'.$idOs ?>"		
	  document.getElementById("p1").innerHTML = "Valor Consulta de Obras Sociales";	
	}
	else {
		urlData= "<?php echo base_url();?>"+ "nomencladores/cargoNomenclador<?= '/'.$tipo.'/'.$idOs ?>"
	  document.getElementById("p1").innerHTML = "Nomenclador Obra Social";			
	}


	
	$('#liquimensual').DataTable().ajax.url(urlData).load();	




};
function currencyFormat(num) {
  return  num.toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
}
function isBackAvailable()
{
    if (document.referrer === "") return false;
    if (document.referrer.substr(0, 16) !== "http://localhost") return false;
    // it can be (!document.referrer.startsWith("http://domain.com")) in ES6

    return true;
}

function goBack()
{
    if (isBackAvailable()) {
        history.go(-1);
    }
}
 </script>
 <script type="text/javascript">
$(document).ready(function() {
   $('#btn-atras').on('click', function() {
		        history.go(-1);
   })		
   
   $('#btn-buscar').on('click', function() {
		RefreshTable();

   })		
   $('#btn-consu').on('click', function() {
		RefreshTable('C');
   })		

   $('#btn-todos').on('click', function() {
		RefreshTable('T');
   })		
   
//	console.log(mes);
//	console.log(anio);
	
	$.fn.dataTable.ext.errMode = 'throw';
	
	document.getElementById("p1").innerHTML = "Valor Consulta de Obras Sociales";	


    var table=$('#liquimensual').DataTable({
		"pageLength": 30,		
		"responsive": true,
		"processing": true,		
        "serverSide": true,
		"searching": true,	
		"info": true,			
		"lengthChange": false,	
		"autowidth":false,		
        "columns": [
				 { data: 'IDObraSocial' },
             { data: 'Sigla' },
             { data: 'NomCodigo' },
             { data: 'NomDescripcion' },
             { data: 'Pesos' },
        ],
		select:true,
		"columnDefs": [
        { className: 'text-right', targets: [4] },
		],	
		'serverMethod': 'post',
        "ajax": {
            url : "<?php echo base_url();?>"+ "nomencladores/cargoNomenclador<?= '/'.$tipo.'/'.$idOs ?>"
        },
      "language": {
            "lengthMenu": "Visualizando _MENU_ registros por Página",
            "zeroRecords": "No hay registros con el Periodo ingresado ",
            "info": "Visualizando página _PAGE_ de _PAGES_",
            "infoEmpty": "NO hay registros disponibles",
            "search": "Buscar"

        }		

    });

	
//table.buttons().container()
//    .appendTo( $('.col-sm-6:eq(0)', table.table().container() ) );	
   // var versionNo = $.fn.dataTable.version;
    //alert(versionNo);	

	});
</script>
