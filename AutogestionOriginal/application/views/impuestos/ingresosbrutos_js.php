 <!-- DataTables -->
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src=" https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>

 <script type="text/javascript">
           $(function () {
                $('#datetimepicker4').datetimepicker({
                viewMode: 'years',
                format: 'YYYY',
				 locale: 'es'
            });


			//getData;
			
             });



 
function genpdf() {

  var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
  var anio=periodo.getFullYear();
  //alert(mes + '  ' + anio);
  var r = confirm("Descargar el PDF del listado Actual ?");
  if (r == true) {
	window.location.href = "<?php echo base_url();?>"+ "impuestos/cargoIngresosBrutos/" + anio;    
  }  

  
};
function Grafica(xDatos) {
  var xLongi=xDatos[0].length;
  var Meses=[];
  var Neto=[];
  var Bruto=[];	
  if (xLongi > 0 ) {
	  var i;
	 // console.log(xDatos);
	  for (i=0;i < xDatos[0].length;i++) {
		  Meses.push(xDatos[0][i]['Mes_Nom']);
		  Neto.push(xDatos[0][i]['ImpRetenido']);
		  Bruto.push(xDatos[0][i]['baseImponible']) ;		  
	  }
	  
	  //console.log(Meses);
	  //console.log(Neto);	  
	  //console.log(Bruto);	  	  
  }	
	
//	var canvas= document.getElementById('salesChart');
//    var ctx = canvas.getContext('2d');
//	ctx.clearRect(0, 0,  canvas.width, canvas.height);				
	$('#salesChart').remove();
	var newCanvas = $('<canvas/>',{
                   'class':'radHuh',
                    id: 'salesChart'                    
                }).prop({
                    height: 250
                });
	$('#GContenedor').append(newCanvas);

 
	var ctx = document.getElementById('salesChart').getContext('2d');
	var myChart = new Chart(ctx, {
	  type: 'line',
	  data: {
		labels: Meses,
		datasets: [{
		  label: 'Base Imponible',
		  data: Bruto,
		  backgroundColor: "rgba(153,255,51,0.4)"
		}, {
		  label: 'Importe Retenido',
		  data: Neto,
		  backgroundColor: "rgba(237, 9, 55,0.6)"
		}]
	  }
	});
		
}
				

function RefreshTable()
{
  var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
  var anio=periodo.getFullYear();

	document.getElementById("p1").innerHTML = "Retenciones Ingresos Brutos Año " + anio;	
	urlData= "<?php echo base_url();?>"+ "impuestos/cargoIngresosBrutos/" + anio;    


	$('#liquimensual').DataTable().ajax.url(urlData).load();	

	//console.log(xLiqui);

  $.ajax({
    url: "<?php echo base_url();?>"+ "impuestos/fverGraficoIB/"+anio,
    success: function(data) {
      // process your data to pull out what you plan to use to update the chart
      // e.g. new label and a new data point
	 var  objJSON = JSON.parse(data); 
	  
	  //console.log(objJSON);
	  
	  //console.log(objJSON[0].length);
	  //console.log(objJSON.length);	  
	  Grafica(objJSON);
    }
  });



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
	var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
	var anio=periodo.getFullYear();
	
//llamo ajay para grafico

  $.ajax({
    url: "<?php echo base_url();?>"+ "impuestos/fverGraficoIB/"+anio,
    success: function(data) {
      // process your data to pull out what you plan to use to update the chart
      // e.g. new label and a new data point
	 var  objJSON = JSON.parse(data); 

	  Grafica(objJSON)	;
 
    }
  });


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
	
	document.getElementById("p1").innerHTML = "Retenciones Ingresos Brutos Año "+anio;	

	//console.log(anio);
    var table=$('#liquimensual').DataTable({
		dom: 'PlBfrtipB',
       buttons: [
            {
                extend:    'copyHtml5', 
				footer: true,
                text:      '<i class="fa fa-files-o"></i>',
                titleAttr: 'Copiar'
            },
            {
                extend:    'excelHtml5',
				footer: true,
                text:      '<i class="fa fa-file-excel-o"></i>',
                titleAttr: 'Exportar a Excel'
            },
            {
                extend:    'csvHtml5',
				footer: true,
                text:      '<i class="fa fa-file-text-o"></i>',
                titleAttr: 'Exportar a CSV Formato Texto'
            },
            {
                extend:    'pdfHtml5',
				footer: true,
                text:      '<i class="fa fa-file-pdf-o"></i>',
                titleAttr: 'Imprime en PDF'
            }
        ],
	
		"pageLength": 40,		
		"responsive": true,
		"processing": true,		
        "serverSide": true,
		"searching": false,	
		"info": true,			
		"lengthChange": false,	
		"autowidth":false,		
        "columns": [
				 { data: 'Mes_Liqui' },
             { data: 'Anio_Liqui' },
             { data: 'Nro_Liqui' },
             { data: 'NroRecibo' },
             { data: 'TUH' },
             { data: 'ImpRetenido' },			 
        ],
		select:true,
		"columnDefs": [ {
         className: 'text-right', targets: [4,5] },
		],	
		'serverMethod': 'post',
        "ajax": {
            url : "<?php echo base_url();?>"+ "impuestos/cargoIngresosBrutos/"+anio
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
                '$  '+ currencyFormat(pageTotal) 
            );
        },		
      "language": {
            "lengthMenu": "Visualizando _MENU_ registros por Página",
            "zeroRecords": "No hay registros con el Periodo ingresado ",
            "info": "Visualizando página _PAGE_ de _PAGES_",
            "infoEmpty": "NO hay registros disponibles",
            "search": "Buscar"

        },
        "drawCallback": function ( settings ) {
            var api = this.api();
            var rows = api.rows( {page:'current'} ).nodes();
            var last=null;
            var subTotal = new Array();
            var groupID = -1;
            var aData = new Array();
            var index = 0;
            
            api.column(0, {page:'current'} ).data().each( function ( group, i ) {
            	
              // console.log(group+">>>"+i);
            
              var vals = api.row(api.row($(rows).eq(i)).index()).data();
              var salary = vals['TUH'] ? parseFloat(vals['TUH']) : 0;
              var retenido = vals['ImpRetenido'] ? parseFloat(vals['ImpRetenido']) : 0;			  
               
			   
              if (typeof aData[group] == 'undefined') {
                 aData[group] = new Array();
                 aData[group].rows = [];
                 aData[group].salary = [];
                 aData[group].retenido = [];				 
              }
          
           		aData[group].rows.push(i); 
        			aData[group].salary.push(salary); 
        			aData[group].retenido.push(retenido); 					
                
            } );
    

            var idx= 0;


			
          	for(var Mes_Liqui in aData){
       
					//console.log(Mes_Liqui);
					
				  idx =  Math.max.apply(Math,aData[Mes_Liqui].rows);
      
                   var sum = 0; 
                   var sum2 = 0; 				   
                   $.each(aData[Mes_Liqui].salary,function(k,v){
                        sum = sum + v;
                   });
                   $.each(aData[Mes_Liqui].retenido,function(k,v){
                        sum2 = sum2 + v;
                   });

  									
                   $(rows).eq( idx ).after(
                        '<tr class="group blue"><td colspan="4" class="text-right" >Total mes '+Mes_Liqui + '</td>'+
                        '<td  class="text-right">'+currencyFormat(sum)+'</td>'+ '<td  class="text-right">'+currencyFormat(sum2)+'</td></tr>'
                    );
                    
            };

        }				
		});

	
//table.buttons().container()
//    .appendTo( $('.col-sm-6:eq(0)', table.table().container() ) );	
   // var versionNo = $.fn.dataTable.version;
    //alert(versionNo);	

	});
</script>
