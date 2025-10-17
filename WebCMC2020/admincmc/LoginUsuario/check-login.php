<?php
session_start();
?>

<!doctype html>
<html lang="en">
	<head>
		<title>Colegio Médico de Catamarca | Argentina </title>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/css/bootstrap.min.css" integrity="sha384-PsH8R72JQ3SOdhVi3uxftmaW6Vc51MKb0q5P2rRUpPvrszuE4W1povHYgTpBfshb" crossorigin="anonymous">
	</head>
	<body>
		<div class="container">
		    <h1> - Verifique Iniciar sesión ó bien cree sesión </h1>
			<?php
			// Connection info. file
			include 'conn.php';	
			
			// Connection variables
			//$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
			$conn = mysqli_connect('66.97.34.80', 'siscmc18', 'CNcirculo2018', 'cmc');
			// Check connection
			if (!$conn) {
				die("Connection failed: " . mysqli_connect_error());
			}
			
			// data sent from form login.html 
			
			//$email = $_POST['email'];
			$dni = $_POST['dni'];
			echo $dni; 
			
			$password = $_POST['password'];
			echo $password;
			// Query sent to database
			//$result = mysqli_query($conn, "SELECT Email, Password, Name FROM users WHERE Email = '$email'");
			$result = mysqli_query($conn, "SELECT nombre, dni, matricula, email, password FROM usuarioscolegio WHERE dni = '$dni'");
			
			// Variable $row hold the result of the query
			$row = mysqli_fetch_assoc($result);
			
			// Variable $hash hold the password hash on database
			$hash =$row['password'];
			echo $hash;
			/* 
			password_Verify() function verify if the password entered by the user
			match the password hash on the database. If everything is OK the session
			is created for one minute. Change 1 on $_SESSION[start] to 5 for a 5 minutes session.
			*/


			//if (password_verify($_POST['password'], $hash)) {	

			if ($password = $hash ) {
			
				$_SESSION['loggedin'] = true;
				$_SESSION['nombre'] = $row['nombre'];
				$_SESSION['dni'] = $row['dni'];
				$_SESSION['matricula'] = $row['matricula'];
				$_SESSION['start'] = time();
				$_SESSION['expire'] = $_SESSION['start'] + (5 * 60) ;						
				
				header("location: http://www.cirmedcat.org.ar/colmed/"); // Redireccionando a la pagina profile.php
				
				//echo "<div class='alert alert-success mt-4' role='alert'><strong>Bienvenido!</strong> $row[Name]			
				//<p><a href='edit-profile.php'>Editar perfil</a></p>	
				//<p><a href='http://localhost/dashboard/webcolegiomedico/AdminLTE-master/'>Administración</a></p>	 
				//<p><a href='logout.php'>Cerrar sesión</a></p></div>";	
			
			} else {
				echo "<div class='alert alert-danger mt-4' role='alert'>DNI o contraseña son incorrectas!
				<p><a href='index.html'><strong>Por favor intente otra vez!</strong></a></p></div>";			
			}	
			?>
		</div>
		<!-- Optional JavaScript -->
		<!-- jQuery first, then Popper.js, then Bootstrap JS -->
		<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>

	</body>
</html>