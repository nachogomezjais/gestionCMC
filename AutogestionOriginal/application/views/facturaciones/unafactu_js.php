 <!-- DataTables -->
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src=" https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>


 <script type="text/javascript">
 function genpdf() {

  //alert(mes + '  ' + anio);
  var r = confirm("Descargar el PDF del Recibo Actual <?= $this->uri->segment(3)."-".$this->uri->segment(4)."-".$this->uri->segment(5)."-".$this->uri->segment(6);?> ?");
  if (r == true) {
	// window.location.href = "<?php echo base_url();?>"+ "liquidaciones/fverliqui_pdf/" + mes + "/" + anio;    
  }  

  
};

 
// Material Design example
$(document).ready(function () {

    var table=$('#dtFactu').DataTable({
    		"language": {
            "url": "<?= base_url('js/Spanish.json') ?>"
        },
		dom: 'Bfrtip',
       buttons: [ {
                extend:    'excelHtml5',
				footer: true,
                text:      '<i class="fa fa-file-excel-o"></i>',
                titleAttr: 'Exportar a Excel', exportOptions: {
                modifier: {
                  page: 'all',
                  search: 'none'   
                }}
            },
            {
                extend:    'pdfHtml5',
				footer: true,
                text:      '<i class="fa fa-file-pdf-o"></i>',
                titleAttr: 'Imprime en PDF', exportOptions: {
                modifier: {
                  page: 'all',
                  search: 'none'   
                }}
            }
        ],	
		"responsive": true,
        "pageLength" : 16,
        "serverSide": true,
		"searching": false,		
		"lengthChange": false,				
        "order": [
          [1, "asc" ]
        ],
		"autowidth":false,
        "columns": [
		{title: "Nro.Orden","width":"50px"},
		{title: "Fecha","width":"40px"},
		{title: "Nro.Afil","width":"50px"},
		{title: "Nombre.Afil","width":"100px"},
		{title: "CodNom","width":"50px"},
		{title: "Descripcion","width":"100px"},
			{title: "Cant","width":"24px", orderable: false},
			{title: "TH","width":"34px",  orderable: false},			
			{title: "TG","width":"34px",  orderable: false},			
            {title: "Total", render: $.fn.dataTable.render.number( ',', '.', 2, '$') ,"width":"34px", orderable: false},			
            ],
		"columnDefs": [
        { className: 'text-right', targets: [6,7,8,9] },
 
			
		],		
		select:true,
        "ajax": {
            url : "<?php echo site_url("facturaciones/fverunafactu_dtable/"). $this->uri->segment(3)."/".$this->uri->segment(4)."/".$this->uri->segment(5)."/".$this->uri->segment(6)."/".$this->uri->segment(7); ?>",
            type : 'GET'
        },
 
    });
	
	
});	
</script>