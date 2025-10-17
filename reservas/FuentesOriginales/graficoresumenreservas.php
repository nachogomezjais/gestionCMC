<?php

	include('config.php');

	$sql = "SELECT distinct nromesa	as nromesa FROM Reservas Order by nromesa";
	$leyendasmesas = $connect -> prepare($sql); 
	$leyendasmesas -> execute(); 
	$leyendasmesas=$leyendasmesas->fetchAll(PDO::FETCH_ASSOC);
	$leyendasmesas = json_encode(array_column($leyendasmesas, 'nromesa'),JSON_NUMERIC_CHECK);		
		
	$sql = "SELECT Sum(nrosilla) AS Ocupadas 
			FROM Reservas
			GROUP BY nromesa
			ORDER BY nromesa";

	$viewer = $connect -> prepare($sql); 
	$viewer -> execute(); 
	$viewer=$viewer->fetchAll(PDO::FETCH_ASSOC);
	$viewer = json_encode(array_column($viewer, 'Ocupadas'),JSON_NUMERIC_CHECK);		


	$sql = "SELECT (10-Sum(nrosilla)) as Libres   
			FROM Reservas
			GROUP BY nromesa
			ORDER BY nromesa";		

	$click = $connect -> prepare($sql); 
	$click -> execute(); 
	$click=$click->fetchAll(PDO::FETCH_ASSOC);
	$click = json_encode(array_column($click, 'Libres'),JSON_NUMERIC_CHECK);					
	
?>


<!DOCTYPE html>
<html>
<head>
	<title>HighChart</title>
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/css/bootstrap.min.css" />
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.js"></script>
	<script src="https://code.highcharts.com/highcharts.js"></script>
</head>
<body>


<script type="text/javascript">


$(function () { 

    var data_leyendasmesas = <?php echo $leyendasmesas; ?>;
    var data_click = <?php echo $click; ?>;
    var data_viewer = <?php echo $viewer; ?>;


    $('#container').highcharts({
        chart: {
            type: 'column'
        },
        title: {
            text: 'Cantidad reservar por Mesa'
        },
        xAxis: {
           //categories: [1,2,3,4,5]
		   categories: data_leyendasmesas
			//data: data_click
        },
        yAxis: {
            title: {
                text: 'Capacidad 10 Lugares'
            }
        },
        series: [{

            name: 'Ocupadas',
			color: '#f20521',
			tooltip: {valueSuffix: 'sillas'},					
            data: data_viewer

        }, {
			name: 'Libres',
			color: '#07612b',
			tooltip: {valueSuffix: 'sillas'},							
            data: data_click
        }]
    });
});


</script>



	<br/>
	<h2 class="text-center">Highcharts php mysql json example</h2>
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-default">
                <div class="panel-heading">Dashboard</div>
                <div class="panel-body">
                    <div id="graficor"></div>
                </div>
            </div>
        </div>
    </div>



</body>
</html>