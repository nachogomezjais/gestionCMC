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
	xLink= "<?php echo base_url();?>"+ "liquidaciones/fverliqui_pdf/" + mes + "/" + anio; 
	//console.log(xLink);
	window.open(xLink);
	
  }  

  
};
			

function RefreshTable()
{
	var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
	var mes=periodo.getMonth()+1;
	var anio=periodo.getFullYear();
	urlData= "<?php echo base_url();?>"+ "liquidaciones/liquis_pdo/" + mes + "/" + anio
	//console.log(urlData);
	
	$('#liquimensual').DataTable().ajax.url(urlData).load();	
	document.getElementById("p1").innerHTML = "Liquidaciones del Periodo: " + mes + "/" + anio;	
//	$('#liquimensual').DataTable().ajax.reload();


};
			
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

	document.getElementById("p1").innerHTML = "Liquidaciones del Periodo: " + mes + "/" + anio;	
    var table=$('#liquimensual').DataTable({
		"responsive": true,
		"processing": true,		
        "serverSide": true,
		"searching": false,	
		"info": false,			
		 "dom": "lfrti",
		"lengthChange": false,	
		"autowidth":false,		
        "columns": [
				{"width":"60px"},
					{"width":"50px"},
            		{"width":"50px"},
            {"width":"60px",orderable: false,render: function(data,type,row){
			return 	' <p class="text-green">'+$.fn.dataTable.render.number( ',', '.', 2, '$').display(data)+'</p>'
			} },
            {"width":"60px" ,orderable: false,render: function(data,type,row){
			return 	'<p class="text-red">'+$.fn.dataTable.render.number( ',', '.', 2, '$').display(data)+'</p>'
			} },			
            {"width":"65px", orderable: false,render: function(data,type,row){
			return 	'<span class="label label-warning label-fontxl">'+$.fn.dataTable.render.number( ',', '.', 2, '$').display(data)+'</span>'
			} },
			null,			
			null,			
			null,			
			null,			
			 {
	  "width":"50px",			 
      "mData": null,
      "bSortable": false,
      "mRender": function(data, type, full) {
		
		var link=full[7]+"/"+full[8]+"/"+full[9];
		
		var xRef=' href="<?php echo base_url();?>liquidaciones/fverunaliqui/' + link ;
	//	console.log (xRef);
	//	console.log ("										<button id='btnFA' class='btn-table btn-primary'><i class='fa fa-server'></i></button>");
		
        return "<a href='<?php echo base_url();?>liquidaciones/fverunaliqui/" + link + "'  class='btn btn-primary btn-circle btn-sm' aria-label='Profile'> <i class='fa fa-search-plus' aria-hidden='true'></i> </a>";
		
			 }}			

        ],
		select:true,
		"columnDefs": [
        { className: 'text-right', targets: [3,4,5] },
        { className: 'text-center', targets: [10] },		
			{
                "targets": [ 6,7,8,9 ],
                "visible": false,
                "searchable": false
            }, 	
			
		],				
        "ajax": {
            url : "<?php echo base_url();?>"+ "liquidaciones/liquis_pdo/" + mes + "/" + anio,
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
                .column( 5, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
			//console.log(pageTotal);
			
            // Update footer
            $( api.column( 5 ).footer() ).html(
                '<span class="label label-primary label-fontxl">$  '+ $.fn.dataTable.render.number( ',', '.', 2, '').display(pageTotal) +'</span>'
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
