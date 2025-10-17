<script type="text/javascript">
   $('form').submit(function(e) {
        e.preventDefault();


       var email = $("input[name='email']").val();
       var email_ori = $("input[name='email_original']").val();	   
	   var targetDiv = document.getElementById('mensaje');	   
		if (email != email_ori) {
			xLink= "<?php echo base_url();?>"+ "user/cambio_email";			
			console.log(xLink);			
			$.ajax({
			   url: xLink,
			   type: 'POST',
			   data: {email: email },
			   error: function() {
				  targetDiv.innerHTML = '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="icon fa fa-ban"></i> Error!</h4>Erroy al Actualizar el Email.</div>';  
			   },
			   success: function(data) {
					var json= JSON.parse(data);
					console.log(json);
					if (json["status"]=="Error") {
						targetDiv.innerHTML = '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="icon fa fa-ban"></i> Error!</h4>'+ json["error_msg"]+'</div>';  
						
					}
					else {
						targetDiv.innerHTML = '<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="icon fa fa-check"></i> Actualizado!</h4>'+ json["error_msg"]+'</div>';  

					}						
					
			   }
			});
		}
		else {
			  targetDiv.innerHTML = '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="icon fa fa-ban"></i> Error!</h4>No Modificó el Email</div>';  			
		}




    });
</script>