<?php

session_start();
//echo $varnrosocio;
session_register("$codigodpto"); // registrar $variable en session.
$codigodpto=$varnrosocio; // El valor de la $variable se puede dar

$codigodpto=$_GET['codigodpto'];

require_once('conexioncalendario.php');
$sql = "SELECT id, title, start, end, color FROM events WHERE Codigo='".$codigodpto."'";

$req = $bdd->prepare($sql);
$req->execute();

$events = $req->fetchAll();
 
?>
 
<!DOCTYPE html>
<html lang="es">
 
<head>
 
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
 
    <title>Circulo M&eacutedico de Catamarca - Argentina</title>
 
      <!-- Bootstrap Core JavaScript -->
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">

	<!--bootstrap.min.css-->
	<link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
	<link rel="stylesheet" href="css/bootsnav.css" type="text/css">
 
	<script src="js/jquery.min.js"></script>
	<script src='js/moment.min.js'></script>

    <link rel="stylesheet" href="css/fullcalendar.min.css" />	
	<script src='js/fullcalendar.min.js'></script>
	<script src='js/fullcalendar.js'></script>
	<script src='js/es.js'></script>	

	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"</script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"</script>	
    <!-- Custom CSS --> 

    <!-- Custom CSS -->
    <style>
    body {
        padding-top: 10px;
	    font-family: "Lucida Grande",Helvetica,Arial,Verdana,sans-serif;
	    font-size: 14px;		

		
		background-color:#5499C7;
        
    }
#calendar {
max-width: 800px;
}
.col-centered{
float: none;
margin: 0 auto;
}

.button {
  display: inline-block;
  border-radius: 4px;

  background-color:rgb(26, 26, 166);
  border: none;
  color: #FFFFFF;
  text-align: center;
  font-size: 14px;
  padding: 15px;
  width: 150px;
  transition: all 0.5s;
  cursor: pointer;
  margin: 1em 0 1em 2em;
  position: relative;
  
}

.button span {
  cursor: pointer;
  display: inline-block;
  position: relative;
  transition: 0.5s;
}

.button span:after {
  content: '>';
  position: absolute;
  opacity: 0;
  top: 0;
  right: -20px;
  transition: 0.5s;
}

.button:hover span {
  padding-right: 25px;
}

.button:hover span:after {
  opacity: 1;
  right: 0;
}		

.visible {
  visibility: visible;
}
.invisible {
  visibility: hidden;
}
</style>
 
</head>
 
<body>
 
    <!-- Page Content -->
<div class="container">
	<div class="row">
	<div class="s-12 l-five">
		<button class="button" style="vertical-align:middle" onclick="self.close()"><span>Cerrar</span></button>
	</div>	
	
		<div class="col-lg-12 text-center">
			<h3 style="color:#FFFFFF";>Reserva: <?php 
				echo  '<tr>
				      <td align="left">' .$codigodpto.'</h3></td> 
				    </tr>';
							
				?></h3>			
			<div id="calendar" class="col-centered"></div>
		</div>
	</div>
	<!-- /.row -->

<?php
switch ($codigodpto) {
  case 1:
	echo "<div id='map' >	  
	    <h4  class='text-uppercase text-strong' style='color:#FFFFFF'><span class='text-primary'><i class='icon-sli-home'></i></span> DPTO. CHACABUCO 375 2do. Piso Dpto. 'D'</h4>  
		<iframe src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3404.754223696772!2d-64.18379318477268!3d-31.420896981402702!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9432a29aeac4b7ab%3A0xbf5825c8531fe726!2sBv.+Chacabuco+375%2C+X5000IID+C%C3%B3rdoba!5e0!3m2!1ses!2sar!4v1475070856389' width='100%' height='300' frameborder='0' style='border:0' allowfullscreen></iframe>
	</div>";	
    break;
	
  case 2:
	echo "<div id='map'>	  
	  	<h4 class='text-uppercase text-strong' style='color:#FFFFFF'><span class='text-primary'><i class='icon-sli-home'></i></span> DPTO. AYACUCHO 360 1er. Piso Dpto. 'E'</h4>
		<iframe src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3404.8267437960467!2d-64.19128605197064!3d-31.41889925892913!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9432a28131eb4a27%3A0xc86caab9617d4638!2sAyacucho+360%2C+X5000JUG+Alta+C%C3%B3rdoba%2C+C%C3%B3rdoba!5e0!3m2!1ses!2sar!4v1475071004046' width='100%' height='300' frameborder='0' style='border:0' allowfullscreen></iframe>
	</div>";	
    break;
  case 3:
	echo "<div id='map'>	  
	  	<h4 class='text-uppercase text-strong' style='color:#FFFFFF'><span class='text-primary'><i class='icon-sli-home'></i></span> DPTO. RONDEAU 38 1er. Piso Dpto. 'F'</h4>
		<iframe src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3404.7075125089073!2d-64.18829168477262!3d-31.422183681402046!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9432a285752459ff%3A0x8cd25da2505fa813!2sRondeau+38%2C+X5000AVB+C%C3%B3rdoba!5e0!3m2!1ses!2sar!4v1475071050791' width='100%' height='300' frameborder='0' style='border:0' allowfullscreen></iframe>
	</div>";								
    break;

  case 4:
	echo "<div id='map'>
			<h4 class='text-uppercase text-strong' style='color:#FFFFFF'><span class='text-primary'><i class='icon-sli-home'></i></span> DPTO.  TUCUMAN 971 3er. Piso Dpto. 6 2do. Cuerpo</h4>  
			<iframe src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3284.1143606814626!2d-58.38283668469387!3d-34.60126958046021!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95bccac8dbfa75bb%3A0xf882df20d464bcf8!2sTucum%C3%A1n+971%2C+C1049AAS+CABA!5e0!3m2!1ses!2sar!4v1475070296700' width='100%' height='300' frameborder='0' style='border:0' allowfullscreen></iframe>
		</div>";								
    break;
		
		
  case 5:
	echo "<div id='map'>	  
			<h4 class='text-uppercase text-strong' style='color:#FFFFFF'><span class='text-primary'><i class='icon-sli-home'></i></span> DPTO. URIBURU 1010 10mo.P.D.'H' 2do.Cuerpo Asc.Fdo.</h4>
			<iframe src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3284.2923983563323!2d-58.40120258469408!3d-34.596766980461325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95bcca96bd2351cb%3A0x654201e85b9a541c!2sPres.+Jos%C3%A9+Evaristo+Uriburu+1010%2C+C1114AAF+CABA!5e0!3m2!1ses!2sar!4v1475070403672' width='100%' height='300' frameborder='0' style='border:0' allowfullscreen></iframe>
		</div>";								
    break;							

  case 6:
	echo "<div id='map'>
		  <h4 class='text-uppercase text-strong' style='color:#FFFFFF'><span class='text-primary'><i class='icon-sli-home'></i></span> DPTO. Ubicado en calle Maipu 449 1º 'E'</h4>															
          <iframe src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.432975124366!2d-65.7836244848395!3d-28.46650458248358!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x942428bf0728463f%3A0xe67e8fd6ab0ea97c!2sMaip%C3%BA+449%2C+K4700EAC+San+Fernando+del+Valle+de+Catamarca%2C+Catamarca!5e0!3m2!1ses!2sar!4v1475070077128' width='100%' height='300' frameborder='0' style='border:0' allowfullscreen></iframe>
         </div>";								
    break;			
	
  case 9:
	echo "<div id='map'>	  
			<h4 class='text-uppercase text-strong' style='color:#FFFFFF'><span class='text-primary'><i class='icon-sli-home'></i></span> DPTO. CARLOS CALVO 1901 2o 'c'</h4>
			<iframe src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3283.3585721695654!2d-58.395411784693515!3d-34.62037788045525!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95bccadff0c1ddd9%3A0x9180a8dcbe5ba777!2sCarlos+Calvo+1901%2C+C1230AAC+CABA!5e0!3m2!1ses!2sar!4v1475070475572' width='100%' height='300' frameborder='0' style='border:0' allowfullscreen></iframe>
		</div>";								
    break;									
	
	//case 14:
	//echo "<div id='map'>
			//<h4 class='text-uppercase text-strong' style='color:#FFFFFF'><span class='text-primary'><i class='icon-sli-home'></i></span>CLUB MEDICO</h4>
			//<iframe src='https://www.google.com/maps/embed?pb=!1m0!3m2!1ses!2sar!4v1475071951346!6m8!1m7!1senuJxnUUrpiYo6FMhTA5Pg!2m2!1d-28.35738794018248!2d-65.70728342943215!3f93.79056123956305!4f-3.749267064086254!5f0.7820865974627469' width='100%' height='320' frameborder='0' style='border:0' allowfullscreen></iframe>	
		//</div>";								
    //break;			
									
}
?>
	
</div>
<br>

<div>
		


</div>


<script>
 
$(document).ready(function() {
 
			var date = new Date();
			       var yyyy = date.getFullYear().toString();
			       var mm = (date.getMonth()+1).toString().length == 1 ? "0"+(date.getMonth()+1).toString() : (date.getMonth()+1).toString();
			       var dd  = (date.getDate()).toString().length == 1 ? "0"+(date.getDate()).toString() : (date.getDate()).toString();
			$('#calendar').fullCalendar({
			header: {
			language: 'es',
			left: 'prev ,  next,  today',
			center: 'title',
			right: 'month, basicWeek',
			},

			defaultDate: yyyy+"-"+mm+"-"+dd,
			editable: true,
			eventLimit: true, // allow "more" link when too many events
			selectable: true,
			selectHelper: true,
			select: function(start, end) {
			$('#ModalAdd #start').val(moment(start).format('YYYY-MM-DD HH:mm:ss'));
			$('#ModalAdd #end').val(moment(end).format('YYYY-MM-DD HH:mm:ss'));
			$('#ModalAdd').modal('show');
			},
			eventRender: function(event, element) {
			element.bind('dblclick', function() {
			$('#ModalEdit #id').val(event.id);
			$('#ModalEdit #title').val(event.title);
			$('#ModalEdit #color').val(event.color);
			$('#ModalEdit').modal('show');
			});
			},

			viewRender: function(view, element) {
			//note: this is a hack, i don't know why the view title keep showing "undefined" text in it.
			//probably bugs in jquery fullcalendar
			$('.fc-center')[0].children[0].innerText = view.title.replace(new RegExp("undefined", 'g'), ""); ;

			},
			
			eventDrop: function(event, delta, revertFunc) { // si changement de position
			 
			edit(event);
			 
			},
			eventResize: function(event,dayDelta,minuteDelta,revertFunc) { // si changement de longueur
			 
			edit(event);
			 
			},
			events: [
			<?php foreach($events as $event):
			$start = explode(" ", $event['start']);
			$end = explode(" ", $event['end']);
			if($start[1] == '00:00:00'){
			$start = $start[0];
			}else{
			$start = $event['start'];
			}
			if($end[1] == '00:00:00'){
			$end = $end[0];
			}else{
			$end = $event['end'];
			}
			?>
			{
			id: '<?php echo $event['id']; ?>',
			title: '<?php echo $event['title']; ?>',
			start: '<?php echo $start; ?>',
			end: '<?php echo $end; ?>',
			color: '<?php echo $event['color']; ?>',
			},
			<?php endforeach; ?>
			]
			});
			function edit(event){
			start = event.start.format('YYYY-MM-DD HH:mm:ss');
			if(event.end){
			end = event.end.format('YYYY-MM-DD HH:mm:ss');
			}else{
			end = start;
			}
			id =  event.id;
			Event = [];
			Event[0] = id;
			Event[1] = start;
			Event[2] = end;
			$.ajax({
			url: 'editEventDate.php',
			type: "POST",
			data: {Event:Event},
			success: function(rep) {
			if(rep == 'OK'){
			alert('Evento se ha guardado correctamente');
			}else{
			alert('No se pudo guardar. Inténtalo de nuevo.');
			}
			}
			});
			}
});
 
</script>
 
</body>
 
</html>