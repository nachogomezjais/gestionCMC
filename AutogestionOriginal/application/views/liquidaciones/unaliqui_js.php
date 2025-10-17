 <script type="text/javascript">
 
var ctx = document.getElementById("pieChart").getContext('2d');
var myChart = new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ["Descuentos", "Total Liq"],
    datasets: [{
      backgroundColor: [
        "#f56954",
        "#00a65a",
      ],
      data: [<?=$totLiqui->Descuentos?>,<?=$totLiqui->Total?>]
    }]
  }
});

function fDetalle(xMes,xAnio,xOs,xPresenta,xSanatorio,xSigla) {
	console.log(xOs);
	document.getElementById("Titulo-modal").innerHTML = "Obra Social: " + xOs + " - " + xSigla + " - Periodo: " + xMes + "/" + xAnio ;	   
	$('#modal-detalle').modal('show');  
  
  
  $.ajax({
		 // Path for controller function which fetches selected phone data
			url: "<?php echo base_url() ?>facturaciones/get_DetalleFactu_Totales",
			// Method of getting data
			method: "POST",
			// Data is sent to the server
			data: {pMes:xMes,pAnio:xAnio,pOs:xOs,pPresenta:xPresenta,pid_Sanatorio:xSanatorio},
			// Callback function that is executed after data is successfully sent and recieved
			success: function(data){
			 // Print the fetched data of the selected phone in the section called #phone_result 
			 // within the Bootstrap modal
				$('#detalle_factu').html(data);
				// Display the Bootstrap modal
				$('#modal-detalle').modal('show');
			}
	 });
	 // End AJAX function   
	 
	 
} 
 

function genpdf() {



  var r = confirm("Descargar el PDF del listado Actual ?");
  
  if (r == true) {
	xLink= "<?php echo base_url();?>"+ "liquidaciones/fverunaliqui_pdf/<?= $lmes."/".$lanio."/".$lnumero?>";    
	//console.log(xLink);
	window.open(xLink);
	
  }  

  
};


 
$(document).ready(function() {

			
    var table = $('#example').DataTable( {
   		"language": {
            "url": "<?= base_url('js/Spanish.json') ?>"
        },
		"responsive": true,
        "serverSide": true,
		"searching": false,		
		"lengthChange": false,
		"bInfo" : true,		
        "order": [
          [1, "asc" ]
        ],
        "columns": [
		{
            className:      'details-control',
            orderable:      false,
            data:           null,
            defaultContent: ''
        },		
		{ title: "Periodo"} ,
		{ title: "Id"} ,
		{ title: "Sigla"} ,
		{ title: "Pres",orderable:false} ,		
		{ title: "Sanat",orderable:false} ,
		{ title: "Porc",orderable:false} ,		
		{ title: "Tipo",orderable:false} ,		
		{ title: "TUH",orderable:false} ,		
		{ title: "TUG",orderable:false} ,		
		{ title: "Total",orderable:false} ,		
		{
			  "width":"50px",			 
			  "mData": null,
			  "bSortable": false,
			  "mRender": function(data, type, full) {

						var xOs=full[1].split('/');
						var xSigla=new String(full[3])
						
						console.log(xOs);
						
						var xRegre='';	
						if (full[4]< 3 ) {
								xRegre="<button type='button' class='btn btn-default' onclick='fDetalle(" + xOs[0] + "," + xOs[1] + "," + full[2] + "," + full[4]  + "," + full[5] + ",\"" + full[3] +"\")' ><i class='fa fa-search-plus' aria-hidden='true'></i></button>";
						}else {
							xRegre="<button type='button' class='btn btn-default disabled' data-toggle='modal' data-target='#modal-default'><i class='fa fa-search-plus' aria-hidden='true'></i>              </button>";
						}

				
				return xRegre;
				
					 }}					

        ],
		"columnDefs": [
        { className: 'text-right', targets: [4,5,6,8,9,10] },
 
			
		],		
		select:true,
        "ajax": {
            url : "<?php echo site_url("liquidaciones/os_liquidadas/".$lanio."/".$lmes."/".$lnumero) ?>",
            type : 'GET'
        },
    "fnDrawCallback": function(oSettings) {
        if (oSettings._iDisplayLength > oSettings.fnRecordsDisplay()) {
            $(oSettings.nTableWrapper).find('.dataTables_paginate').hide();
        }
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
 
 
            // Total over this page
            pageTotal = api
                .column( 10, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
			//console.log(pageTotal.toFixed(2) );
			document.getElementById("lSubTotal").innerHTML = '$'+  parseFloat(pageTotal).toFixed(2)  ;	
			//document.getElementById("lSubTotal2").innerHTML = '$'+ pageTotal.toFixed(2) ;				
            // Update footer
            $( api.column( 10 ).footer() ).html(
                '$'+ pageTotal.toFixed(2) 
            );
        }		
    });
    

	
  $('#example').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
		var rows = table.row(tr).data();		 
		 //var xliqcomp_id= table.row( this ).data()[8] ;
		 //var xid_access= table.row( this ).data()[9] ;		 
		// console.log(rows);
		// console.log(rows[8]);		 
		//console.log(rows[row[0]][8])	;
		
		 var xPeriodo= rows[1] ;
		 var xid_os= rows[2] ;		 
		 var xPresen=rows[4];
		 var xidSanat=rows[5];
        	
			 
			 
		if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
			
			} else {
            // Open this row
			//console.log("<?php echo site_url("liquidaciones/os_factu_resumen")?>" + "/" + xPeriodo + "/" + xid_os  + "/" + xPresen  + "/" + xidSanat);
             format(row.child,xPeriodo,xid_os,xPresen,xidSanat);
            tr.addClass('shown');
        }
    });
	
   function format(callback,xPeriodo,xid_os,xPresen,xidSanat) {
        $.ajax({
        url:"<?php echo site_url("liquidaciones/os_factu_resumen")?>" + "/" + xPeriodo + "/" + xid_os  + "/" + xPresen  + "/" + xidSanat ,
        dataType: "json",
        complete: function (response) {
            var data = JSON.parse(response.responseText);
            //console.log("<?php echo site_url("liquidaciones/liqui_ops")?>+ '/' + xliqcomp_id + '/' + xid_access");
				var xsuma =0;
				var xCamino=""
				
				//console.log(xCamino);
				
                var thead = '',  tbody = '',tfoot='';
                //for (var key in data[0]) {
                    thead += '<thead><tr><th>Pres.</th><th>Sanatorio</th><th>Tipo</th><th>Unidad</th><th>TUH</th><th>TUG</th><th>Total</th></tr></thead>';
                //}
				
                $.each(data, function (i, d) {
					
					//console.log(d);
					var zTipo_unidad='';
                    tbody += '<tr ><td>' + d.presentacion + '</td><td>' + d.Sanatorio + '</td><td>' + d.Tipo + '</td><td>' + d.tipo_unidad + '</td><td style="text-align: right">' + parseFloat(d.tug).toFixed(2) + '</td><td style="text-align: right">'+ parseFloat(d.tuh).toFixed(2) + '</td><td style="text-align: right">'+ parseFloat(d.total).toFixed(2) +'</td></tr>';
					//console.log(tbody);
					xsuma += parseFloat(d.total);
                });
				var tSuma=xsuma.toLocaleString('en-US', { style: 'currency', currency: 'USD' });

				//var tSuma=xsuma.toLocaleString('en-US', { style: 'currency',  currency: 'USD',}); 
				tfoot += '<tfoot><tr><th colspan="6" style="text-align:right">Total Obra Social:</th><th style="text-align:right">'+tSuma+'</th></tr></tfoot>';	

//            console.log('<table>' + thead + tbody + '</table>');
            callback($('<table class="table blue table-bordered ">' + thead + tbody + tfoot + '</table>')).show();
        },
        error: function () {
            $('#output').html('Bummer: there was an error!');
        }
    });
    }
	
 


$('#dtDesliqui').find('label').each(function () {
$(this).parent().append($(this).children());
});
$('#dtDesliqui .dataTables_filter').find('input').each(function () {
$('input').attr("placeholder", "Search");
$('input').removeClass('form-control-sm');
});
$('#dtDesliqui .dataTables_length').addClass('d-flex flex-row');
$('#dtDesliqui .dataTables_filter').addClass('md-form');
$('#dtDesliqui select').removeClass(
'custom-select custom-select-sm form-control form-control-sm');
$('#dtDesliqui select').addClass('mdb-select');

$('#dtDesliqui .dataTables_filter').find('label').remove();	
	
	});
</script>