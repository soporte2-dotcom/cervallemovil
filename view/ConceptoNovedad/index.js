var tabla;

function init(){
    $("#concepto_form").on("submit",function(e){
        guardaryeditar(e);	
    });
}

function guardaryeditar(e){
    e.preventDefault();
	var formData = new FormData($("#concepto_form")[0]);
    $.ajax({
        url: "../../controller/concepto.php?op=guardaryeditar_con_nov",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(datos){    
            console.log(datos);
            $('#concepto_form')[0].reset();
            $("#modalconcepto").modal('hide');
            $('#concepto_data').DataTable().ajax.reload();

            swal({
                title: "Concepto Por Novedad!",
                text: "Completado.",
                type: "success",
                confirmButtonClass: "btn-success"
            });
        }
    }); 
}

$(document).ready(function(){

    $.post("../../controller/novedad.php?op=combo",function(data, status){
        $('#tnv_id').html(data); 
        //console.log(data);    
     });

     $.post("../../controller/concepto.php?op=combo",function(data, status){
        $('#con_id').html(data); 
        //console.log(data);    
     });

    tabla=$('#concepto_data').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        "searching": true,
        lengthChange: false,
        colReorder: true,
        buttons: [		          
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdfHtml5'
                ],
        "ajax":{
            url: '../../controller/concepto.php?op=listar_concepto_X_novedad',
            type : "post",
            dataType : "json",						
            error: function(e){
                console.log(e.responseText);	
            }
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo":true,
        "iDisplayLength": 10,
        "autoWidth": false,
        "language": {
            "sProcessing":     "Procesando...",
            "sLengthMenu":     "Mostrar _MENU_ registros",
            "sZeroRecords":    "No se encontraron resultados",
            "sEmptyTable":     "Ningún dato disponible en esta tabla",
            "sInfo":           "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty":      "Mostrando un total de 0 registros",
            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix":    "",
            "sSearch":         "Buscar:",
            "sUrl":            "",
            "sInfoThousands":  ",",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst":    "Primero",
                "sLast":     "Último",
                "sNext":     "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }
        }     
    }).DataTable(); 

});

function editar(id){
    $('#mdltitulo').html('Editar Registro');

    $.post("../../controller/concepto.php?op=mostrar_concepto_X_novedad", {id : id}, function (data) {
        data = JSON.parse(data);
        $('#id').val(data.id);
        $('#con_id').val(data.con_id);
        $('#con_descripcion').val(data.con_descripcion);
        $('#tnv_id').val(data.tnv_id);
        $('#con_fecha_creacion').val(data.con_fecha_creacion);
               
        console.log(data);
    }); 

    $('#modalconceptonovedad').modal('show');
}

function eliminar(id){
    swal({
        title: "Concepto",
        text: "Esta seguro de Eliminar el registro?",
        type: "error",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Si",
        cancelButtonText: "No",
        closeOnConfirm: false
    },
    function(isConfirm) {
        if (isConfirm) {
            $.post("../../controller/concepto.php?op=eliminar", {id : id}, function (data) {

            }); 

            $('#concepto_data').DataTable().ajax.reload();	

            swal({
                title: "Concepto Por Novedad!",
                text: "Registro Eliminado.",
                type: "success",
                confirmButtonClass: "btn-success"
            });
        }
    });
}

$(document).on("click","#btnnuevo", function(){
    $('#mdltitulo').html('Nuevo Registro');
    $('#concepto_form')[0].reset();
    $('#modalconceptonovedad').modal('show');
});

init();