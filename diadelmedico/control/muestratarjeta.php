<?php


//$zsocio =$_POST["IDNroInscripcion"];
$zsocio =2221;

 echo "<div class='form-group col-md-2'>
    <form role='form' id ='form4' name='form4' action='http://localhost/diadelmedico/pdf/tarjetaasado.php' method='post' target='_blank'>  
             <button class='btn btn-primary btn-md float-center' type='submit' id='guarda'>Ver tarjeta en PDF
             <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='currentColor' class='bi bi-eye-fill' viewBox='0 0 16 16'>
             <path d='M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z'/>
             <path d='M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z'/>
             </svg>
             <input autocomplete='off' name='IDNroInscripcion' id='IDNroInscripcion' type='hidden'  value='<?php echo $zsocio ?>' class='form-control' rel='gp' data-size='6' data-character-set='A-Z,0-9' placeholder='Nro Socio' ReadOnly>
             </button>
     </form>
 </div>"



?>