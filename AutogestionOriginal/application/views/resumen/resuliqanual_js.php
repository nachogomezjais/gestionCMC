 <script type="text/javascript">
           $(function () {
                $('#datetimepicker4').datetimepicker({
                viewMode: 'years',
                format: 'YYYY',
				 locale: 'es'
            });
            });
 
 
function genpdf() {

  var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
  var anio=periodo.getFullYear();
  //alert(mes + '  ' + anio);
  var r = confirm("Descargar el PDF del listado Actual ?");
  if (r == true) {
	window.location.href = "<?php echo base_url();?>"+ "resumen/fverGraficoRSLA/" + anio;    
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
		  Neto.push(xDatos[0][i]['Tot_Gto']);
		  Bruto.push(xDatos[0][i]['Tot_Hon']) ;		  
	  }
	  
	  // console.log(Meses);
	  // console.log(Neto);	  
	  // console.log(Bruto);	  	  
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
	  type: 'bar',
	  data: {
		labels: Meses,
		datasets: [{
		  label: 'Total Honorarios',
		  data: Bruto,
		  backgroundColor: "rgba(153,255,51,0.4)"
		}, {
		  label: 'Total Gastos',
		  data: Neto,
		  backgroundColor: "rgba(255,153,0,0.4)"
		}]
	  },
	 options:{
		scales: {
			xAxes: [{
				stacked: true,
					}],
				yAxes: [{
					stacked: true
					}]
				},
		tooltips: {
					mode: 'index',
					intersect: false
				}				
	 } 
	});
		
}
			

function RefreshTable()
{
  var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
  var anio=periodo.getFullYear();

	document.getElementById("p1").innerHTML = "Obras Sociales Liquidadas Año " + anio;	
	urlData= "<?php echo base_url();?>"+ "resumen/cargoResuliqanual/" + anio;    
	
	$('#liquimensual').DataTable().ajax.url(urlData).load();	

 $.ajax({
    url: "<?php echo base_url();?>"+ "resumen/fverGraficoRSLA/"+anio,
    success: function(data) {
      // process your data to pull out what you plan to use to update the chart
      // e.g. new label and a new data point
	 var  objJSON = JSON.parse(data); 
	  
	  // console.log(objJSON);
	  
	  // console.log(objJSON[0].length);
	  // console.log(objJSON.length);	  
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


$.ajax({
    url: "<?php echo base_url();?>"+ "resumen/fverGraficoRSLA/"+anio,
    success: function(data) {
      // process your data to pull out what you plan to use to update the chart
      // e.g. new label and a new data point
	  //console.log("<?php echo base_url();?>"+ "resumen/fverGraficoRSLA/"+anio);
	  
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
   
//	// console.log(mes);
//	// console.log(anio);
	
	$.fn.dataTable.ext.errMode = 'throw';
	
	document.getElementById("p1").innerHTML = "Obras Sociales Liquidadas Año "+anio;	

	// console.log(anio);
    var table=$('#liquimensual').DataTable({
		"pageLength": 240,		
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
             { data: 'Tot_hon' },			 
             { data: 'Tot_gto' },			 
             { data: 'Total' },
        ],
		select:true,
		"columnDefs": [
        { className: 'text-right', targets: [3,4,5] },
		],	
		'serverMethod': 'post',
        "ajax": {
            url : "<?php echo base_url();?>"+ "resumen/cargoResuliqanual/"+anio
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
 
			//// console.log(intVal);
			
            // Total over this page
            pageTotal = api
                .column( 5, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
			//// console.log(pageTotal);
			
            // Update footer
            $( api.column(5).footer() ).html(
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
              var salary = vals['Total'] ? parseFloat(vals['Total']) : 0;
               
			   
              if (typeof aData[group] == 'undefined') {
                 aData[group] = new Array();
                 aData[group].rows = [];
                 aData[group].salary = [];
              }
          
           		aData[group].rows.push(i); 
        			aData[group].salary.push(salary); 
                
            } );
    

            var idx= 0;


			
          	for(var Mes_Liqui in aData){
       
					//console.log(Mes_Liqui);
					
				  idx =  Math.max.apply(Math,aData[Mes_Liqui].rows);
      
                   var sum = 0; 
                   $.each(aData[Mes_Liqui].salary,function(k,v){
                        sum = sum + v;
                   });
  									
                   $(rows).eq( idx ).after(
                        '<tr class="group blue"><td colspan="4" class="text-right" >Total mes '+Mes_Liqui + '</td>'+
                        '<td colspan="2" class="text-right">'+currencyFormat(sum)+'</td></tr>'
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
