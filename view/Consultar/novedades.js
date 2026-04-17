var tabla;

function init(){
}

$(document).ready(function(){

    var consecutivo = getUrlParameter('consecutivo');
    listardetalle(consecutivo);

    $.post("../../controller/novedad.php?op=combo",function(data, status){
        $('#idnovedad').html(data);    
     });

     $.post("../../controller/concepto.php?op=combo",function(data, status){
        $('#idconcepto').html(data);    
     });
     
    /*
     $("#idnovedad").change(function () {
        
        $("#idnovedad option:selected").each(function () {
            idnovedad = $(this).val();
            $.post("../../controller/concepto.php?op=combo1", { idnovedad: idnovedad }, function(data){
                $("#idconcepto").html(data);
            });            
        });
    })
    */

});

var getUrlParameter = function getUrlParameter(sParam) {
    var sPageURL = decodeURIComponent(window.location.search.substring(1)),
        sURLVariables = sPageURL.split('&'),
        sParameterName,
        i;

    for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : sParameterName[1];
        }
    }
};

function editar(consecutivo, producto){
    $('#mdltitulo').html('Editar Registro');

    $.post("../../controller/novedades.php?op=mostrarXproducto", {consecutivo : consecutivo, nvd_producto_id : producto}, function (data) {
        data = JSON.parse(data);
        $('#consecutivo').val(data.consecutivo);
        $('#nvd_producto_id').val(data.nvd_producto_id);
        $('#Producto').val(data.Producto);
        $('#nvd_cantidad_facturada').val(data.nvd_cantidad_facturada);
        $('#cantidad_afectada').val(data.nvd_cantidad_afectada);
        $('#cantidad_recibir').val(data.nvd_cantidad_recibir);
        $('#idnovedad').val(data.tnv_id);
        $('#idconcepto').val(data.con_id);
               
        console.log(data);
    }); 

    $('#agregar').modal('show');
}

function listardetalle(consecutivo){

    $.post("../../controller/novedades.php?op=mostrar", { consecutivo : consecutivo }, function (data) {
        data = JSON.parse(data);
        
        console.log('documento y cedula');
        console.log(data);                
        $('#consecutivo').val(data.consecutivo);
        $('#documento').val(data.fac_id);
        $('#nit_Cedula').val(data.cliente);
        $('#estado').html(data.estado);
        $('#observacion').html(data.observacion);
    });

    tabla=$('#devolucion_data').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        "paging": false,
        dom: 'Bfrtip',
        "searching": false,
        lengthChange: false,
        colReorder: false,
        buttons:[],
        "ajax":{
            url: '../../controller/novedades.php?op=listar_devolucion',
            type : "post",
            dataType : "json",	
            data:{ consecutivo : consecutivo },						
            error: function(e){
                console.log(e.responseText);	
            }
           
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo":true,
        "ordering": false,
        "iDisplayLength": 60,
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

    tabla=$('#merma_data').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        "paging": false,
        dom: 'Bfrtip',
        "searching": false,
        lengthChange: false,
        colReorder: false,
        buttons:[],
        "ajax":{
            url: '../../controller/novedades.php?op=listar_merma',
            type : "post",
            dataType : "json",	
            data:{ consecutivo : consecutivo },						
            error: function(e){
                console.log(e.responseText);	
            }
           
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo":true,
        "ordering": false,
        "iDisplayLength": 60,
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
        
}



$(document).on("click","#btnrechazar", function(){

    var formData = new FormData($("#novedades_form")[0]);

     $.ajax({
            url: "../../controller/novedades.php?op=rechazar_novedades",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(datos){                  
                swal({
                    title: "Correcto!", 
                    text: "Novedad rechazada Correctamente", 
                    type: "success"
                }, function(){
                });
                console.log(datos);
                $('#novedades_data').DataTable().ajax.reload();

                $('#idnovedad').val('');
                $('#idconcepto').val('');
                $('#cantidad_recibir').val('');
                $('#cantidad_afectada').val('');
                
            }     
            

        });   
  
});

$(document).on("click","#btnaprobar", function(){

    var Numero_documento = getUrlParameter('numero');
    let observacion = document.getElementById("observacion").value;

    swal({
        title: "Cervalle Movil",
        text: "Esta seguro de Guardar el Documento?",
        type: "success",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Si",
        cancelButtonText: "No",
        closeOnConfirm: false
    },
    function(isConfirm) {
        if (isConfirm) {
            $.post("../../controller/novedades.php?op=guardar_doc", {fac_id : Numero_documento, observacion : observacion}, function (data) {

            }); 	
            
            
            swal({
                title: "Cervalle Movil!",
                text: "Documento Guardado",
                type: "success",
                confirmButtonClass: "btn-success"
            });

            setTimeout("location.reload(true);",1500);

        }

    });
    
});

$(document).on("click","#btnrechazar", function(){

    var Numero_documento = getUrlParameter('numero');
    let observacion = document.getElementById("observacion").value;

    swal({
        title: "Cervalle Movil",
        text: "Esta seguro de rechazar el Documento?",
        type: "success",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Si",
        cancelButtonText: "No",
        closeOnConfirm: false
    },
    function(isConfirm) {
        if (isConfirm) {
            $.post("../../controller/novedades.php?op=rechazar_doc", {fac_id : Numero_documento, observacion : observacion}, function (data) {

            }); 	
            
            
            swal({
                title: "Cervalle Movil!",
                text: "Documento Rechazado",
                type: "success",
                confirmButtonClass: "btn-success"
            });

            setTimeout("location.reload(true);",1500);

        }

    });
    
});


function restar(){

  let valor1 = document.getElementById('Cantidad_Facturada');
  let valor2 = document.getElementById('cantidad_recibir');
  let total = document.getElementById('cantidad_afectada');
 
    valor2.addEventListener("change", () => {
        total.value = (parseFloat(valor1.value) - parseFloat(valor2.value)).toFixed(2);
    });
}

$(document).on("click","#btncerrar", function(){
   
    $('#idnovedad').val('');
    $('#idconcepto').val('');
    $('#cantidad_recibir').val('');
    $('#cantidad_afectada').val('');                
           
});

init();