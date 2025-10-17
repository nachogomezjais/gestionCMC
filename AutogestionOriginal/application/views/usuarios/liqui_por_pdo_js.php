         <script type="text/javascript">
            $(function () {
                $('#datetimepicker4').datetimepicker({
                viewMode: 'months',
                format: 'MM/YYYY',
				 locale: 'es'
            });
            });
			
function RefreshTable()
{
	var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
	var mes=periodo.getMonth()+1;
	var anio=periodo.getFullYear();
	urlData= "<?php echo base_url();?>"+ "user/liquis_pdo/" + mes + "/" + anio
	console.log(urlData);
	
	$('#liquimensual').DataTable().ajax.url(urlData).load();	
	document.getElementById("p1").innerHTML = "Liquidaciones del Periodo: " + mes + "/" + anio;	
//	$('#liquimensual').DataTable().ajax.reload();
 
};
			
        </script>
 <script type="text/javascript">
$(document).ready(function() {
	var periodo=new Date($("#datetimepicker4").data("DateTimePicker").viewDate());
	var mes=periodo.getMonth()+1;
	var anio=periodo.getFullYear();
	$.fn.dataTable.ext.errMode = 'throw';
	
	document.getElementById("p1").innerHTML = "Liquidaciones del Periodo: " + mes + "/" + anio;	
    var table=$('#liquimensual').DataTable({
		"responsive": true,
		"processing": true,		
        "serverSide": true,
		"searching": false,	
		"info": false,			
		 "dom": "lfrti",
		"lengthChange": false,	
        "columns": [
		null,
			null,
            null,
            { orderable: false},
            { orderable: false},			
            { orderable: false},
			null,

        ],
		select:true,
		"columnDefs": [
        { className: 'text-right', targets: [3,4,5] },
 			{
            targets: [-1], render: function (a, b, data, d) {
                if (data[6] > 0) {
                    return "<button type='button' class='btn btn-outline-info' aria-label='Profile'> <i class='mdi mdi-eye' aria-hidden='true'></i></button>";
                }
                return "";
            }
			} ,
			
		],				
        "ajax": {
            url : "<?php echo base_url();?>"+ "user/liquis_pdo/" + mes + "/" + anio,
            type : 'GET'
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
 
			console.log(intVal);
			
            // Total over this page
            pageTotal = api
                .column( 5, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
			console.log(pageTotal);
			
            // Update footer
            $( api.column( 5 ).footer() ).html(
                '$  '+ pageTotal.toFixed(2) 
            );
        }		

    });

	
//table.buttons().container()
//    .appendTo( $('.col-sm-6:eq(0)', table.table().container() ) );	
   // var versionNo = $.fn.dataTable.version;
    //alert(versionNo);	

	});
</script>
