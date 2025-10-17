 <script type="text/javascript">
            $(function () {
                $('#datetimepicker4').datetimepicker({
                viewMode: 'months',
                format: 'MM/YYYY',
				 locale: 'es'
            });
            });
function genpdf() {

  var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
  var mes=periodo.getMonth()+1;
  var anio=periodo.getFullYear();
  //alert(mes + '  ' + anio);
  var r = confirm("Descargar el PDF del listado Actual ?");
  if (r == true) {

	xLink= "<?php echo base_url();?>"+ "facturaciones/fverfactu_pdf/" + mes + "/" + anio;    
	//console.log(xLink);
	window.open(xLink);
	
  }  

  
};
			

function RefreshTable()
{
	var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
	var mes=periodo.getMonth()+1;
	var anio=periodo.getFullYear();
	urlData= "<?php echo base_url();?>"+ "facturaciones/factus_pdo/" + mes + "/" + anio
	//console.log(urlData);
	
	$('#liquimensual').DataTable().ajax.url(urlData).load();	
	document.getElementById("p1").innerHTML = "Facturaciones del Periodo: " + mes + "/" + anio;	
//	$('#liquimensual').DataTable().ajax.reload();


};
function currencyFormat(num) {
  return  num.toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
}

 </script>
 <script type="text/javascript">
$(document).ready(function() {
	var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
	var mes=periodo.getMonth()+1;
	var anio=periodo.getFullYear();

   $('#btn-buscar').on('click', function() {
		RefreshTable();

   })		
//	console.log(mes);
//	console.log(anio);
	
	$.fn.dataTable.ext.errMode = 'throw';
	
	document.getElementById("p1").innerHTML = "Facturaciones del Periodo: " + mes + "/" + anio;	
    var table=$('#liquimensual').DataTable({
		"responsive": true,
		"processing": true,		
        "serverSide": true,
		"searching": false,	
		"info": false,			
		 "dom": "lfrti",
		"lengthChange": false,	
		"pageLength": 200,		 		
		"autowidth":false,		
        "columns": [
				{"width":"60px"},
					{"width":"150px"},
            		{"width":"150px"},
            {"width":"50px",orderable: false,render: function(data,type,row){
				var xRegre='';	
				if (row[8]==1) {
					xRegre='<span class="label label-success">'+data+'</span>'
				}else {
					xRegre='<span class="label label-warning">'+data+'</span>'					
				}
				
			return 	xRegre
			} },
            {"width":"30px" ,orderable: false},			
            {render: $.fn.dataTable.render.number( '.', ',', 2 )},
            {render: $.fn.dataTable.render.number( '.', ',', 2 )},
            {render: $.fn.dataTable.render.number( '.', ',', 2 )},
			null,			
			null,			
			null,						
			null,									
			 {
	  "width":"50px",			 
      "mData": null,
      "bSortable": false,
      "mRender": function(data, type, full) {
				var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
				var mes=periodo.getMonth()+1;
				var anio=periodo.getFullYear();

				var link=mes+"/"+anio+"/"+full[10]+"/"+full[9]+"/"+full[11] 	
				var xRegre='';	
				if (full[8]==1) {
					xRegre="<a href='<?php echo base_url();?>facturaciones/fverunafactu/" + link + "'  class='btn btn-table btn-primary ' aria-label='Profile'> <i class='fa fa-search-plus' aria-hidden='true'></i> </a>";
				}else {
					xRegre="<a href='<?php echo base_url();?>facturaciones/fverunafactu/" + link + "'  class='btn btn-table btn-primary disabled' aria-label='Profile'> <i class='fa fa-search-plus' aria-hidden='true'></i> </a>";
				}

		
        return xRegre;
		
			 }}			

        ],
		select:true,
		"columnDefs": [
        { className: 'text-right', targets: [3,4,5,6,7] },
			{
                "targets": [8, 9,10,11 ],
                "visible": false,
                "searchable": false
            }, 	
			
		],				
        "ajax": {
            url : "<?php echo base_url();?>"+ "facturaciones/factus_pdo/" + mes + "/" + anio,
            type : 'GET'
        },
        "footerCallback": function ( row, data, start, end, display ) {
            var api = this.api(), data;
 
 // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
			//console.log(intVal);
			
            // Total over this page
            pageTotal = api
                .column( 7, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
			//console.log(pageTotal);
			
            // Update footer
            $( api.column( 7 ).footer() ).html(
                '$  '+ currencyFormat(pageTotal) 
            );
        },
      "language": {
            "lengthMenu": "Visualizando _MENU_ registros por Página",
            "zeroRecords": "No hay registros con el Periodo ingresado ",
            "info": "Visualizando página _PAGE_ de _PAGES_",
            "infoEmpty": "NO hay registros disponibles",
            "infoFiltered": "(Filtrado  _MAX_ del total de registros)"
        }		

    });

	
//table.buttons().container()
//    .appendTo( $('.col-sm-6:eq(0)', table.table().container() ) );	
   // var versionNo = $.fn.dataTable.version;
    //alert(versionNo);	

	});
</script>
