var tabla;
var rol_id =  $('#rol_id').val();

function init(){
}

$(document).ready(function(){

    var consecutivo = getUrlParameter('consecutivo');
    var tipo = getUrlParameter('tipo');
    listardetalle(consecutivo, tipo);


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


$(document).on("click","#btnconsultar", function(){

    let tipo = document.getElementById("tipo").value;
    let Numero_documento = document.getElementById("Numero_documento").value;
    let usu_id = document.getElementById("usu_id").value;

    swal({
        title: "Cervalle Movil",
        text: "Esta seguro de consultar ese Documento?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-succes",
        confirmButtonText: "Si",
        cancelButtonText: "No",
        closeOnConfirm: false
    },
    function(isConfirm) {
        if (isConfirm) {

            $.post("../../controller/novedades.php?op=consultar_doc", {tipo : tipo, Numero_documento : Numero_documento}, function (data) {                    
                console.log(data);
                
                if (data == 0) {
                    swal({
                        title: "Cervalle Movil!",
                        text: "DOCUMENTO NO EXISTE",
                        type: "warning",
                        confirmButtonClass: "btn-warning"
                    });
                }else{

                    $.post("../../controller/novedades.php?op=consultar_doc1", {tipo : tipo, Numero_documento : Numero_documento}, function (data) {
                        data = JSON.parse(data);
                        console.log("Validacion",data);

                        if(data !== null){ 

                            swal({
                                title: "Cervalle Movil",
                                text: "Esta Factura Contiene las Sgtes Novedades \n "+data +"\n ¿Aun desea Continuar la novedad?",
                                type: "success",
                                showCancelButton: true,
                                confirmButtonClass: "btn-success",
                                confirmButtonText: "Si",
                                cancelButtonText: "No",
                                closeOnConfirm: false
                            },
                            function(isConfirm) {
                                if (isConfirm) {

                                    $.post("../../controller/novedades.php?op=insert_doc", {tipo : tipo, Numero_documento : Numero_documento, usu_id : usu_id}, function (data) {
                    
                                        console.log(data);
                                        
                                        if (data == 0) {
                                            swal({
                                                title: "Cervalle Movil!",
                                                text: "DOCUMENTO NO EXISTE",
                                                type: "warning",
                                                confirmButtonClass: "btn-warning"
                                            });
                                        }else{
                                            swal({
                                                title: "Cervalle Movil!",
                                                text: "Consulta Realizada.",
                                                type: "success",
                                                confirmButtonClass: "btn-success"
                                            }, function(){
                    
                                            $.post("../../controller/novedades.php?op=insert_tmp", {tipo : tipo, Numero_documento : Numero_documento}, function (data) {
                                                    console.log(data);            
                                                });
                                                
                                                $.post("../../controller/novedades.php?op=consecutivo", {tipo : tipo, Numero_documento : Numero_documento}, function (data) {
                                                    data = JSON.parse(data);
                    
                                                    console.log(data);                        
                                                    console.log(data.consecutivo);
                                                    console.log(data.tipo);
                                                    window.location.href = 'index.php?consecutivo='+ data.consecutivo +'&tipo='+ data.tipo;
                                                });                            
                    
                                            });
                                        }
                                    });
                                }
                            });
                        }else{

                            $.post("../../controller/novedades.php?op=insert_doc", {tipo : tipo, Numero_documento : Numero_documento, usu_id : usu_id}, function (data) {
                    
                                console.log(data);
                                
                                if (data == 0) {
                                    swal({
                                        title: "Cervalle Movil!",
                                        text: "DOCUMENTO NO EXISTE",
                                        type: "warning",
                                        confirmButtonClass: "btn-warning"
                                    });
                                }else{
                                    swal({
                                        title: "Cervalle Movil!",
                                        text: "Consulta Realizada.",
                                        type: "success",
                                        confirmButtonClass: "btn-success"
                                    }, function(){
            
                                    $.post("../../controller/novedades.php?op=insert_tmp", {tipo : tipo, Numero_documento : Numero_documento}, function (data) {
                                            console.log(data);            
                                        });
                                        
                                        $.post("../../controller/novedades.php?op=consecutivo", {tipo : tipo, Numero_documento : Numero_documento}, function (data) {
                                            data = JSON.parse(data);
            
                                            console.log(data);                        
                                            console.log(data.consecutivo);
                                            console.log(data.tipo);
                                            window.location.href = 'index.php?consecutivo='+ data.consecutivo +'&tipo='+ data.tipo;
                                        });                            
            
                                    });
                                }
                            });

                        }
                    });
                    
                }
            });
            
               /* $.post("../../controller/novedades.php?op=insert_doc", {tipo : tipo, Numero_documento : Numero_documento, usu_id : usu_id}, function (data) {
                    
                    console.log(data);
                    
                    if (data == 0) {
                        swal({
                            title: "Cervalle Movil!",
                            text: "DOCUMENTO NO EXISTE",
                            type: "warning",
                            confirmButtonClass: "btn-warning"
                        });
                    }else{
                        swal({
                            title: "Cervalle Movil!",
                            text: "Consulta Realizada.",
                            type: "success",
                            confirmButtonClass: "btn-success"
                        }, function(){

                        $.post("../../controller/novedades.php?op=insert_tmp", {tipo : tipo, Numero_documento : Numero_documento}, function (data) {
                                console.log(data);            
                            });
                            
                            $.post("../../controller/novedades.php?op=consecutivo", {tipo : tipo, Numero_documento : Numero_documento}, function (data) {
                                data = JSON.parse(data);

                                console.log(data);                        
                                console.log(data.consecutivo);
                                console.log(data.tipo);
                                window.location.href = 'index.php?consecutivo='+ data.consecutivo +'&tipo='+ data.tipo;
                            });                            

                        });
                    }
                });*/
            
           
        }
    });         
  
});

function listardetalle(consecutivo, tipo){

    $.post("../../controller/novedades.php?op=mostrar", { consecutivo : consecutivo, tipo : tipo }, function (data) {
        data = JSON.parse(data);
        
        console.log('documento y cedula');
        console.log(data);                
        $('#consecutivo').val(data.consecutivo);
        $('#tipo1').val(data.tipo);
        $('#documento').val(data.fac_id);
        $('#nit_Cedula').val(data.cliente);
        $('#nombre').val(data.nombre);
        $('#DescuentoOrdenVenta').val(data.DescuentoOrdenVenta);
        $('#estado').html(data.estado);
        $('#observacion').html(data.observacion);
        

        if (data.estado !== "PENDIENTE") {
            $('#btnguardar').prop('disabled', true);
            $('#btnauditar').prop('disabled', true);
            document.getElementById("observacion").disabled = true;
            document.getElementById("DescuentoOrdenVenta").disabled = true;
        }

        if (data.estado == "APROBADO" || data.estado == "ANULADO") {
            
            $('#btnanular').prop('disabled', true);
        }

    });

    $.post("../../controller/novedades.php?op=estadosXrol", { consecutivo : consecutivo, tipo : tipo }, function (data) {
        data = JSON.parse(data);
        console.log(data);
        
        if (data.estado == "PENDIENTE" && data.est == "RECHAZADO" && rol_id == "4") {
            $('#btnguardar').prop('disabled', true);
            $('#btnanular').prop('disabled', true);
            document.getElementById("observacion").disabled = true;
        }

    });

    tabla=$('#novedades_data').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        "paging": false,
        dom: 'Bfrtip',
        "searching": false,
        lengthChange: false,
        colReorder: false,
        buttons:[],
        "ajax":{
            url: '../../controller/novedades.php?op=listarX2',
            type : "post",
            dataType : "json",	
            data:{ consecutivo : consecutivo, tipo : tipo },						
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


function showInp(){
    getSelectValue = document.getElementById("otra_novedad").value;
    if(getSelectValue=="0"){
      document.getElementById("idnovedad2").style.display = "none";
      document.getElementById("idconcepto2").style.display = "none";
      document.getElementById("cantidad_afectada2").style.display = "none";
      document.getElementById("cantidad_afectada_total").style.display = "none";

      document.getElementById("txt_idnovedad2").style.display = "none";
      document.getElementById("txt_idconcepto2").style.display = "none";
      document.getElementById("txt_cantidad_afectada2").style.display = "none";
      document.getElementById("txt_cantidad_afectada_total").style.display = "none";

    }else{

      document.getElementById("idnovedad2").style.display = "inline-block";
      document.getElementById("idconcepto2").style.display = "inline-block";
      document.getElementById("cantidad_afectada2").style.display = "inline-block";
      document.getElementById("cantidad_afectada_total").style.display = "inline-block";

      document.getElementById("txt_idnovedad2").style.display = "inline-block";
      document.getElementById("txt_idconcepto2").style.display = "inline-block";
      document.getElementById("txt_cantidad_afectada2").style.display = "inline-block";
      document.getElementById("txt_cantidad_afectada_total").style.display = "inline-block";

    }
}


function editar(consecutivo, nvd_producto_id, tipo){
    $('#mdltitulo').html('Editar Registro');   

    $.post("../../controller/novedades.php?op=listarobservaciones1", {
        consecutivo : consecutivo, nvd_producto_id : nvd_producto_id, tipo : tipo
    }, function (data) {
        $('#lbldetalle').html(data);
    });

    $.post("../../controller/concepto.php?op=combo",function(data, status){
        $('#idconcepto').html(data); 
        $('#idconcepto2').html(data);    
     

    $.post("../../controller/novedades.php?op=mostrarXproductoX2", {consecutivo : consecutivo, nvd_producto_id : nvd_producto_id, tipo : tipo}, function (data) {
        data = JSON.parse(data);
        
        if(data.estado == "EXPORTADO"){

            $('#estado').val(data.estado);
            $('#nvd_id').val(data.nvd_id);
            $('#fac_id').val(data.fac_id);
            $('#consecutivo').val(data.consecutivo);
            $('#nvd_producto_id').val(data.nvd_producto_id);
            $('#Producto').val(data.Producto);
            $('#nvd_cantidad_facturada').val(data.nvd_cantidad_facturada);
            $('#cantidad_afectada_total').val(data.nvd_cantidad_recibir);
            $('#cantidad_afectada').val(data.cantidad_devolucion);
            $('#cantidad_afectada2').val(data.cantidad_faltante);
            $('#idnovedad').val(data.tnv_id1);
            $('#idnovedad2').val(data.tnv_id2);
            $('#valor_uni').val(data.valor_uni);
            $('#otra_novedad').val(data.otra_novedad);

            $('#idconcepto').val(data.con_id1);
            $('#idconcepto2').val(data.con_id2);

            console.log("Estado: ",data.estado);

            $('#otra_novedad').val(data.otra_novedad);
            console.log("Novedad: ",data.otra_novedad);
            if(data.otra_novedad=="1"){
                document.getElementById("idnovedad2").style.display = "inline-block";
                document.getElementById("idconcepto2").style.display = "inline-block";
                document.getElementById("cantidad_afectada2").style.display = "inline-block";
                document.getElementById("cantidad_afectada_total").style.display = "inline-block";

                document.getElementById("txt_idnovedad2").style.display = "inline-block";
                document.getElementById("txt_idconcepto2").style.display = "inline-block";
                document.getElementById("txt_cantidad_afectada2").style.display = "inline-block";
                document.getElementById("txt_cantidad_afectada_total").style.display = "inline-block";
            }else{
                document.getElementById("idnovedad2").style.display = "none";
                document.getElementById("idconcepto2").style.display = "none";
                document.getElementById("cantidad_afectada2").style.display = "none";
                document.getElementById("cantidad_afectada_total").style.display = "none";

                document.getElementById("txt_idnovedad2").style.display = "none";
                document.getElementById("txt_idconcepto2").style.display = "none";
                document.getElementById("txt_cantidad_afectada2").style.display = "none";
                document.getElementById("txt_cantidad_afectada_total").style.display = "none";
            }

        }else{
            
            $("#idnovedad").change(function () {
        
                $("#idnovedad option:selected").each(function () {
                    idnovedad = $(this).val();
                    $.post("../../controller/concepto.php?op=combo1", { idnovedad: idnovedad }, function(data){
                        $("id#concepto").html(data);
                    });            
                });
            });
        
            $("#idnovedad2").change(function () {
                
                $("#idnovedad2 option:selected").each(function () {
                    idnovedad = $(this).val();
                    $.post("../../controller/concepto.php?op=combo1", { idnovedad: idnovedad }, function(data){
                        $("#idconcepto2").html(data);
                    });            
                });
            });

            $('#estado').val(data.estado);
            $('#nvd_id').val(data.nvd_id);
            $('#fac_id').val(data.fac_id);
            $('#consecutivo').val(data.consecutivo);
            $('#nvd_producto_id').val(data.nvd_producto_id);
            $('#Producto').val(data.Producto);
            $('#nvd_cantidad_facturada').val(data.nvd_cantidad_facturada);
            $('#cantidad_afectada_total').val(data.nvd_cantidad_recibir);
            $('#cantidad_afectada').val(data.cantidad_devolucion);
            $('#cantidad_afectada2').val(data.cantidad_faltante);
            $('#valor_uni').val(data.valor_uni);
            $('#otra_novedad').val(data.otra_novedad);
            console.log("Novedad: ",data.otra_novedad);
            if(data.otra_novedad=="1"){
                document.getElementById("idnovedad2").style.display = "inline-block";
                document.getElementById("idconcepto2").style.display = "inline-block";
                document.getElementById("cantidad_afectada2").style.display = "inline-block";
                document.getElementById("cantidad_afectada_total").style.display = "inline-block";

                document.getElementById("txt_idnovedad2").style.display = "inline-block";
                document.getElementById("txt_idconcepto2").style.display = "inline-block";
                document.getElementById("txt_cantidad_afectada2").style.display = "inline-block";
                document.getElementById("txt_cantidad_afectada_total").style.display = "inline-block";
            }else{
                document.getElementById("idnovedad2").style.display = "none";
                document.getElementById("idconcepto2").style.display = "none";
                document.getElementById("cantidad_afectada2").style.display = "none";
                document.getElementById("cantidad_afectada_total").style.display = "none";

                document.getElementById("txt_idnovedad2").style.display = "none";
                document.getElementById("txt_idconcepto2").style.display = "none";
                document.getElementById("txt_cantidad_afectada2").style.display = "none";
                document.getElementById("txt_cantidad_afectada_total").style.display = "none";
            }
        }

    });

});      

    $('#agregar').modal('show');
}

$(document).on("click","#btnregistrar", function(){

    let concepto = document.getElementById("idconcepto").value;
    let observacion1 = document.getElementById("observacion1").value;
    var tipo = getUrlParameter('tipo');
    
    var formData = new FormData($("#novedades_form")[0]);
    if (concepto=='' || observacion1==''){
        swal("Advertencia!", "Campo Concepto U Observacion esta Vacio", "warning");
    }else{ 
            $.ajax({
                    url: "../../controller/novedades.php?op=update_novedadesp",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(datos){                  
                        swal({
                            title: "Correcto!", 
                            text: "Novedades Registrada Correctamente", 
                            type: "success"
                        }, function(){
                        });
                        
                        console.log(datos);
                        console.log(tipo);
                        $('#novedades_data').DataTable().ajax.reload();

                            $('#idnovedad').val('');
                            $('#idconcepto').val('');
                            $('#cantidad_recibir').val('');
                            $('#cantidad_afectada').val('');
                            $('#observacion1').val('');
                            $('#valor_cambiar').val('');
                            $('#otra_novedad').val('');
                            $('#txt_otra_novedad').val('');                         
            
                            $("#idnovedad2").val('');
                            $("idconcepto2").val('');
                            $("cantidad_afectada2").val('');
                            $("cantidad_afectada_total").val('');
                            $("txt_idnovedad2").val('');
                            $("txt_idconcepto2").val('');
                            $("txt_cantidad_afectada2").val('');
                            $("txt_cantidad_afectada_total").val(''); 

                            $('#agregar').modal('hide');
                    }     

            }); 
    } 
  
});

$(document).on("click","#btnguardar", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let formData = new FormData($("#novedades_form")[0]);        

        $.ajax({
                url: "../../controller/novedades.php?op=guardar_doc",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(data){
                    console.log(consecutivo);

                    $.post("../../controller/email.php?op=novedad_nueva", {consecutivo : consecutivo}, function (data) {
                        console.log('Envio');
                        console.log(data);
                    });

                    swal("Correcto!", "Registrado Correctamente", "success");

                    console.log(data);
                    setTimeout("location.reload(true);",1500);
                    
                }
                

            });   
  
});

$(document).on("click","#btnanular", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let formData = new FormData($("#novedades_form")[0]);
    
     $.ajax({
            url: "../../controller/novedades.php?op=anular_doc",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(data){
                console.log(consecutivo);

                /*.post("../../controller/email.php?op=novedad_anulada", {consecutivo : consecutivo}, function (data) {
                    console.log('Envio Doc Anulado');
                    console.log(data);
                });*/

                swal("Correcto!", "Anulado Correctamente", "success");

                console.log(data);
                setTimeout("location.reload(true);",1500);
            }
            

        });  
});

$(document).on("click","#btnauditar", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let formData = new FormData($("#novedades_form")[0]);
    
     $.ajax({
            url: "../../controller/novedades.php?op=auditar_doc",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(data){
                console.log(consecutivo);

               /* $.post("../../controller/email.php?op=novedad_anulada", {consecutivo : consecutivo}, function (data) {
                    console.log('Envio Doc Anulado');
                    console.log(data);
                });*/

                swal("Correcto!", "Novedad pasa a Auditoria", "success");

                console.log(data);
                setTimeout("location.reload(true);",1500);
            }
            

        });  
});


function restartotal()
{
  var valor = $('#nvd_cantidad_facturada');
  var valor1 = $('#cantidad_afectada');
  var valor2 = $('#cantidad_afectada2');
  var total = $('#cantidad_afectada_total');
  
  operacion = parseFloat(valor.val()) - parseFloat(valor1.val()) - parseFloat(valor2.val());
  total.val(operacion);
    console.log("Resta Total: ".total);

}

$("#cantidad_afectada").keyup(function(){
      
    var dos;
    dos = $('#cantidad_afectada2').val();
    
    if(dos != ""){
        restartotal()
    }
    
});

$("#cantidad_afectada2").keyup(function(){
      
    var uno;
    uno = $('#cantidad_afectada').val();
    
    if(uno != ""){
        restartotal()
    }
    
});



$(document).on("click","#btncerrar", function(){
   
    $('#idnovedad').val('');
    $('#idconcepto').val('');
    $('#cantidad_recibir').val('');
    $('#cantidad_afectada').val('');   
    $('#otra_novedad').val('');
    $('#valor_cambiar').val('');
    $('#txt_otra_novedad').val('');
    $("#idnovedad2").val('');
    $("idconcepto2").val('');
    $("cantidad_afectada2").val('');
    $("cantidad_afectada_total").val('');
    $("txt_idnovedad2").val('');
    $("txt_idconcepto2").val('');
    $("txt_cantidad_afectada2").val('');
    $("txt_cantidad_afectada_total").val(''); 
    
    $('#agregar').modal('hide');
           
});



init();