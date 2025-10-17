<!-- CK Editor -->
<script src="<?= base_url('css/bower_components/ckeditor/ckeditor.js')?>"></script>
<script type="text/javascript">



			
  $(function () {
	  
	$('#fechavencimiento').datetimepicker({
		format: 'DD/MM/YYYY',
		 locale: 'es'
	})
	
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    CKEDITOR.replace('noticia',{
    filebrowserBrowseUrl: '<?=base_url()?>css/bower_components/ckfinder/ckfinder.html',
    filebrowserImageBrowseUrl: '<?=base_url()?>css/bower_components/ckfinder/ckfinder.html?type=Images',
    filebrowserImageUploadUrl: '<?=base_url()?>css/bower_components/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',

} );

      $("form").submit( function(e) {
            var total_length = CKEDITOR.instances['noticia'].getData().replace(/<[^>]*>/gi, '').length;
            if( !total_length ) {
               $(".results").html('');
                $(".error").html('Ingrese el Mensaje' );
                e.preventDefault();
            }
        });
  //Date picker

  });
  

</script>