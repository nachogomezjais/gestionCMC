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
			

function currencyFormat(num) {
  return  num.toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
}

 </script>
 <script type="text/javascript">
$(document).ready(function() {


	
	$.fn.dataTable.ext.errMode = 'throw';
	
	document.getElementById("p1").innerHTML = "Obras Sociales";	


    var table=$('#liquimensual').DataTable({
		"pageLength": 20,		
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
             { data: 'RazonSocial' },
             { data: 'CUIT' },
             { data: 'Estado' },

			 {
	  "width":"50px",			 
      "mData": null,
      "bSortable": false,
      "mRender": function(data, type, full) {
        return "<a href='<?php echo base_url();?>nomencladores/fvernomenclador/O/" + data['IDObraSocial'] + "'  class='btn btn-primary btn-circle btn-sm' aria-label='Profile'> <i class='fa fa-search-plus' aria-hidden='true'></i> </a>";
		
			 }}			
			 
        ],
		select:true,
		"columnDefs": [
        { className: 'text-right', targets: [4] },
		],	
		'serverMethod': 'post',
        "ajax": {
            url : "<?php echo base_url();?>"+ "obrassociales/cargoObraSocial"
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
