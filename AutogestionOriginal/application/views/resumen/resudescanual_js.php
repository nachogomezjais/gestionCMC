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
function getRandomColor() {
  var letters = '0123456789ABCDEF';
  var color = '#';
  for (var i = 0; i < 6; i++) {
    color += letters[Math.floor(Math.random() * 16)];
  }
  return color;
}


function Grafica(xDatos) {
  var Color=[];
  var xLongi=xDatos[0].length;
  var Meses=[];
  var Neto=[];
  var Bruto=[];	
  if (xLongi > 0 ) {
	  var i;
	  var j;
	  // console.log(xDatos);
	  for (i=0;i < xDatos[0].length;i++) {
		  Meses.push(xDatos[0][i]['Descuento']);
		  Neto.push(xDatos[0][i]['Total']);
		  Color.push(getRandomColor())
		  
	  }
	  
	 //  console.log(Color);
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
                    height: 450
                });
	$('#GContenedor').append(newCanvas);

 
	var ctx = document.getElementById('salesChart').getContext('2d');
	var myChart = new Chart(ctx, {
	  type: 'doughnut',
	  data: {
		labels: Meses,
		datasets: [{
		  label: 'Total Descuentos',
		  data: Neto,
		  backgroundColor: Color,
		} ]
	  }

	});
		
}
			

function RefreshTable()
{
  var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
  var anio=periodo.getFullYear();

	document.getElementById("p1").innerHTML = "Obras Sociales Liquidadas Año " + anio;	
	urlData= "<?php echo base_url();?>"+ "resumen/cargoResudescanual/" + anio;    
	
	$('#liquimensual').DataTable().ajax.url(urlData).load();	

 $.ajax({
    url: "<?php echo base_url();?>"+ "resumen/fverGraficoDESC/"+anio,
    success: function(data) {
      // process your data to pull out what you plan to use to update the chart
      // e.g. new label and a new data point
	 var  objJSON = JSON.parse(data); 
	  
	 //  console.log(objJSON);
	  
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
    url: "<?php echo base_url();?>"+ "resumen/fverGraficoDESC/"+anio,
    success: function(data) {
      // process your data to pull out what you plan to use to update the chart
      // e.g. new label and a new data point
	  //console.log("<?php echo base_url();?>"+ "resumen/fverGraficoRSLA/"+anio);
	  
	  
	 var  objJSON = JSON.parse(data); 
	 
	//  console.log(objJSON);
	  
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
	
	document.getElementById("p1").innerHTML = "Descuentos aplicados Año "+anio;	

	// console.log(anio);
    var table=$('#liquimensual').DataTable({
		"pageLength": 40,		
		"responsive": true,
		"processing": true,		
        "serverSide": true,
		"searching": false,	
		"info": true,			
		"lengthChange": false,	
		"autowidth":false,		
        "columns": [
             { data: 'Anio_Liqui' },
             { data: 'Cod_Descu' },
             { data: 'Descuento' },			 
             { data: 'Tot_desc' },			 
        ],
		select:true,
		"columnDefs": [
        { className: 'text-right', targets: [3] },
		],	
		'serverMethod': 'post',
        "ajax": {
            url : "<?php echo base_url();?>"+ "resumen/cargoResudescanual/"+anio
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
                .column( 3, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
			//// console.log(pageTotal);
			
            // Update footer
            $( api.column(3).footer() ).html(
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
		
		
		});

	
//table.buttons().container()
//    .appendTo( $('.col-sm-6:eq(0)', table.table().container() ) );	
   // var versionNo = $.fn.dataTable.version;
    //alert(versionNo);	

	});
</script>
