<script>

  $(function () {

var table =$('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false,
	"columnDefs": [
            {
                "targets": [0 ],
                "visible": false,
                "searchable": false
            }
        ]	  
    });

 $('#example2 tbody').on( 'click', '#delete', function () {
        var data = table.row( $(this).parents('tr') ).data();
		var result = confirm("Borrar Mensaje: " + data[1]  +" ?");
		if (result) {
			var xLink= "<?php echo base_url();?>"+ "mensajescrear/BorrarMensaje/" + data[0];    			 
			console.log(xLink);
			window.location=xLink;
		}		

    } );
	  
 $('#example2 tbody').on( 'click', '#ver', function () {
        var data = table.row( $(this).parents('tr') ).data();
		
		var xLink= "<?php echo base_url();?>"+ "mensajescrear/fUnmensaje/" + data[0];    
	
		//window.open(xLink);		
		window.location=xLink;

    } );

    
  })
</script>
