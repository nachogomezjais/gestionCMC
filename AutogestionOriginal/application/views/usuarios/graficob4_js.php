<script type="text/javascript">
$(function () {

var ctx = document.getElementById('salesChart').getContext('2d');
var Liquis=<?php echo $LiquiMensu;?>;
  
  
  // console.log(Liquis);
  var xLongi=Liquis[0].length;
  var Meses=[];
  var Neto=[];
  var Bruto=[];
  
  if (xLongi > 0 ) {
	  var i;
	  for (i=0;i < Liquis[0].length;i++) {
		  Meses.push(Liquis[0][i]['Mes_Nom']);
		  Neto.push(Liquis[0][i]['totpagado']);
		  Bruto.push(Liquis[0][i]['TotBruto']) ;		  
	  }
	  
//	  console.log(Meses);
//	  console.log(Neto);	  
//	  console.log(Bruto);	  	  
  }
  else {
	  
  } 		
var myChart = new Chart(ctx, {
  type: 'line',
  data: {
    labels: Meses,
    datasets: [{
      label: 'Tot OS Pagadas',
      data: Bruto,
      backgroundColor: "rgba(153,255,51,0.4)"
    }, {
      label: 'Importe Pagado',
      data: Neto,
      backgroundColor: "rgba(255,153,0,0.4)"
    }]
  }
});



  var xLongi=Liquis[0].length;
  var Factus=<?php echo $FactuMensu;?>;
  
  console.log(Factus);
  
  var Meses2=[];
  var TotFactu=[];

  
  if (xLongi > 0 ) {
	  var i;
	  for (i=0;i < Factus[0].length;i++) {
		  Meses2.push(Factus[0][i]['Mes_Nom']);
		  TotFactu.push(Factus[0][i]['TotMes']);

	  }
	  
//	  console.log(Meses);
//	  console.log(Neto);	  
//	  console.log(Bruto);	  	  
  }
  else {
	  
  } 		


var ctx = document.getElementById("lineChart").getContext('2d');
var myChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: Meses2,
    datasets: [{
      label: 'Facturado',
	  backgroundColor: "rgba(255,153,0,0.4)",	  
      data: TotFactu
    }]
  }
});

   
})


</script>