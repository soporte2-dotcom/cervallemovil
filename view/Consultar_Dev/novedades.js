var tabla;

function init(){
}

$(document).ready(function(){

    var consecutivo = getUrlParameter('consecutivo');
    var tipo = getUrlParameter('tipo');
    listardetalle(consecutivo, tipo);

    $.post("../../controller/novedad.php?op=combo",function(data, status){
        $('#idnovedad').html(data);    
     });

     $.post("../../controller/concepto.php?op=combo",function(data, status){
        $('#idconcepto').html(data);    
     });
     
    
     $("#idnovedad").change(function () {
        
        $("#idnovedad option:selected").each(function () {
            idnovedad = $(this).val();
            $.post("../../controller/concepto.php?op=combo1", { idnovedad: idnovedad }, function(data){
                $("#idconcepto").html(data);
            });            
        });
    })
    

    $.post("../../controller/novedad.php?op=combo",function(data, status){
        $('#idnovedad1').html(data);    
    });

    $.post("../../controller/concepto.php?op=combo",function(data, status){
       $('#idconcepto1').html(data);    
    });     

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

function editar(consecutivo, idnvd, tipo){
    $('#mdltitulo').html('Editar Registro');

    let rol = document.getElementById("rol_id").value
    console.log("Rol", rol)
    
    $.post("../../controller/novedades.php?op=listarobservaciones", {
        nvd_id : idnvd, tipo: tipo
    }, function (data) {
        $('#lbldetalle').html(data);
    });

    $.post("../../controller/novedades.php?op=mostrarXproducto", {consecutivo : consecutivo, nvd_id : idnvd, tipo : tipo}, function (data) {
        data = JSON.parse(data);
        $('#nvd_id').val(data.nvd_id);
        $('#fac_id').val(data.fac_id);
        $('#consecutivo').val(data.consecutivo);
        $('#nvd_producto_id').val(data.nvd_producto_id);
        $('#Producto').val(data.Producto);
        $('#nvd_cantidad_facturada').val(data.nvd_cantidad_facturada);
        $('#cantidad_afectada').val(data.nvd_cantidad_afectada);
        $('#cantidad_recibir').val(data.nvd_cantidad_recibir);
        $('#idnovedad').val(data.tnv_id);
        $('#idconcepto').val(data.con_id);
        $('#valor_uni').val(data.valor_uni);
        $('#valor_cambiar').val(data.valor_cambiar);
        $('#cantidad_cambiar').val(data.cantidad_cambiar);
        $('#otra_novedad').val(data.otra_novedad);
        //$('#peso_cedi').val(data.peso_cedi);
        $('#transformacion').val(data.transformacion);
        $('#orden').val(data.numOrden);


        $.post("../../controller/novedad.php?op=combo",function(data1, status){
            $('#idnovedad').html(data1).val(data.tnv_id);    
        });
    
        $.post("../../controller/concepto.php?op=combo",function(data2, status){
            $('#idconcepto').html(data2).val(data.con_id);    
        });
         
        
         $("#idnovedad").change(function () {
            
            $("#idnovedad option:selected").each(function () {
                idnovedad = $(this).val();
                $.post("../../controller/concepto.php?op=combo1", { idnovedad: idnovedad }, function(data){
                    $("#idconcepto").html(data);
                });            
            });
        })

        //Si tipo de documento igual a TRASLADO DESPOSTE-PPC se habilitan los campos del siguiente si para DV Fase 2
        if(tipo == 1352) {        

            //Si rol Supervisor Cedi puede editar el peso recibido por ppc en caso de ser necesario
            if (rol == 10 || rol == 1) {
                
                // Seleccionar los campos de entrada
                var concepto = document.getElementById("idconcepto");
                var cantidadRecibir = document.getElementById("cantidad_recibir");
                //var cantidadAfectada = document.getElementById("cantidad_afectada");
                var orden = document.getElementById("orden");

                // Habilitar los campos
                concepto.removeAttribute("readonly");
                cantidadRecibir.removeAttribute("readonly");
                //cantidadAfectada.removeAttribute("readonly");
                orden.removeAttribute("readonly");
            }

            //Si rol Auditor Cedi Ingresa el numero de la transformacion
            if (rol == 9 || rol == 1) {
                
                // Seleccionar los campos de entrada
                var transformacion = document.getElementById("transformacion");

                // Habilitar los campos
                transformacion.removeAttribute("readonly");
            }
        }

        console.log(data.estado);

        if (data.estado == "APROBADO") {
            $('#btnaprobar').prop('disabled', true);
            $('#btnrechazar').prop('disabled', true);
        }        

        if (data.estado == "RECHAZADO") {
           $('#btnaprobar').prop('disabled', true);
           $('#btnrechazar').prop('disabled', true);
        }

        if (data.estado == "EXPORTADO") {
            $('#btnaprobar').prop('disabled', false);
            $('#btnrechazar').prop('disabled', false);
        }
               
        console.log(data.tnv_id);

        if(data.tnv_id == "104" || data.tnv_id == "105"){

            document.getElementById("cantidad_recibir").style.display = "inline-block";
            document.getElementById("cantidad_afectada").style.display = "inline-block";
            document.getElementById("valor_cambiar").style.display = "none";
            document.getElementById("cantidad_cambiar").style.display = "none";
            document.getElementById("txt_cantidad_recibir").style.display = "inline-block";
            document.getElementById("txt_cantidad_afectada").style.display = "inline-block";
            document.getElementById("txt_valor_cambiar").style.display = "none";
            document.getElementById("txt_cantidad_cambiar").style.display = "none";
            
            if(data.tnv_id == "104"){
              document.getElementById("txt_devolucion").style.display = "inline-block";
              document.getElementById("devolucion").style.display = "inline-block";
            }else{
              document.getElementById("txt_devolucion").style.display = "none";
              document.getElementById("devolucion").style.display = "none";
            }
      
        }else if(data.tnv_id == "107" || data.tnv_id == "108"){
      
            document.getElementById("cantidad_recibir").style.display = "none";
            document.getElementById("cantidad_afectada").style.display = "none";
            document.getElementById("valor_cambiar").style.display = "inline-block";
            document.getElementById("cantidad_cambiar").style.display = "inline-block";
            document.getElementById("txt_cantidad_recibir").style.display = "none";
            document.getElementById("txt_cantidad_afectada").style.display = "none";
            document.getElementById("txt_valor_cambiar").style.display = "inline-block";
            document.getElementById("txt_cantidad_cambiar").style.display = "inline-block";
            document.getElementById("txt_devolucion").style.display = "none";
            document.getElementById("devolucion").style.display = "none";
      
        }else if(data.tnv_id == "106"){
      
              document.getElementById("cantidad_recibir").style.display = "none";
              document.getElementById("cantidad_afectada").style.display = "none";
              document.getElementById("valor_cambiar").style.display = "none";
              document.getElementById("cantidad_cambiar").style.display = "none";
              document.getElementById("txt_cantidad_recibir").style.display = "none";
              document.getElementById("txt_cantidad_afectada").style.display = "none";
              document.getElementById("txt_valor_cambiar").style.display = "none";
              document.getElementById("txt_cantidad_cambiar").style.display = "none";
              document.getElementById("txt_devolucion").style.display = "none";
              document.getElementById("devolucion").style.display = "none";
        }
    }); 

    $('#agregar').modal('show');
}


function ver(consecutivo, idnvd, tipo){
    $('#mdltitulo').html('Ver Registro');

    $.post("../../controller/novedades.php?op=listarobservaciones", {
        nvd_id : idnvd, tipo: tipo
    }, function (data) {
        $('#lbldetalle2').html(data);
    });

    $.post("../../controller/novedades.php?op=mostrarXproducto", {consecutivo : consecutivo, nvd_id : idnvd, tipo : tipo}, function (data) {
        data = JSON.parse(data);
        $('#nvd_id1').val(data.nvd_id);
        $('#fac_id1').val(data.fac_id);
        $('#consecutivo1').val(data.consecutivo);
        $('#nvd_producto_id1').val(data.nvd_producto_id);
        $('#Producto1').val(data.Producto);
        $('#nvd_cantidad_facturada1').val(data.nvd_cantidad_facturada);
        $('#cantidad_afectada1').val(data.nvd_cantidad_afectada);
        $('#cantidad_recibir1').val(data.nvd_cantidad_recibir);
        $('#idnovedad1').val(data.tnv_id);
        $('#idconcepto1').val(data.con_id);
        $('#valor_uni1').val(data.valor_uni);
        $('#valor_cambiar1').val(data.valor_cambiar);
        $('#cantidad_cambiar1').val(data.cantidad_cambiar);
        $('#otra_novedad1').val(data.otra_novedad);
        $('#peso_cedi').val(data.peso_cedi);
        $('#transformacion').val(data.transformacion);
        $('#orden').val(data.numOrden);
        
        console.log(data.tnv_id);

        if(data.tnv_id == "104" || data.tnv_id == "105"){

            document.getElementById("cantidad_recibir1").style.display = "inline-block";
            document.getElementById("cantidad_afectada1").style.display = "inline-block";
            document.getElementById("valor_cambiar1").style.display = "none";
            document.getElementById("cantidad_cambiar1").style.display = "none";
            document.getElementById("txt_cantidad_recibir1").style.display = "inline-block";
            document.getElementById("txt_cantidad_afectada1").style.display = "inline-block";
            document.getElementById("txt_valor_cambiar1").style.display = "none";
            document.getElementById("txt_cantidad_cambiar1").style.display = "none";
            
            if(data.tnv_id == "104"){
              document.getElementById("txt_devolucion1").style.display = "inline-block";
              document.getElementById("devolucion1").style.display = "inline-block";
            }else{
              document.getElementById("txt_devolucion1").style.display = "none";
              document.getElementById("devolucion1").style.display = "none";
            }
      
        }else if(data.tnv_id == "107" || data.tnv_id == "108"){
      
            document.getElementById("cantidad_recibir1").style.display = "none";
            document.getElementById("cantidad_afectada1").style.display = "none";
            document.getElementById("valor_cambiar1").style.display = "inline-block";
            document.getElementById("cantidad_cambiar1").style.display = "inline-block";
            document.getElementById("txt_cantidad_recibir1").style.display = "none";
            document.getElementById("txt_cantidad_afectada1").style.display = "none";
            document.getElementById("txt_valor_cambiar1").style.display = "inline-block";
            document.getElementById("txt_cantidad_cambiar1").style.display = "inline-block";
            document.getElementById("txt_devolucion1").style.display = "none";
            document.getElementById("devolucion1").style.display = "none";
      
        }else if(data.tnv_id == "106"){
      
              document.getElementById("cantidad_recibir1").style.display = "none";
              document.getElementById("cantidad_afectada1").style.display = "none";
              document.getElementById("valor_cambiar1").style.display = "none";
              document.getElementById("cantidad_cambiar1").style.display = "none";
              document.getElementById("txt_cantidad_recibir1").style.display = "none";
              document.getElementById("txt_cantidad_afectada1").style.display = "none";
              document.getElementById("txt_valor_cambiar1").style.display = "none";
              document.getElementById("txt_cantidad_cambiar1").style.display = "none";
              document.getElementById("txt_devolucion1").style.display = "none";
              document.getElementById("devolucion1").style.display = "none";
        }
    }); 

    $('#ver').modal('show');
}

function listardetalle(consecutivo, tipo){

    let rol = document.getElementById("rol_id").value
    console.log("Rol", rol)

    $.post("../../controller/novedades.php?op=listarobservaciones_generales", {
        consecutivo : consecutivo, tipo : tipo
    }, function (data) {
        $('#lbldetalle1').html(data);
    });

    $.post("../../controller/novedades.php?op=mostrar", { consecutivo : consecutivo, tipo : tipo }, function (data) {
        data = JSON.parse(data);
        console.log(data);                
        $('#consecutivo').val(data.consecutivo);
        $('#tipo').val(data.tipo);
        $('#numero_factura').val(data.numero_factura);
        $('#documento').val(data.fac_id);
        $('#fecha_creacion').val(data.nvd_fecha_creacion);
        $('#nit_Cedula').val(data.cliente);
        $('#nombre').val(data.nombre);
        $('#DescuentoOrdenVenta').val(data.DescuentoOrdenVenta);
        $('#ciudad').val(data.ciudad);
        $('#sucursal').val(data.NombreSucursal);
        $('#usu').val(data.usu_usuario);
        $('#estado').html(data.estado);
        //$('#observacion').html(data.observacion);

        if (data.estado == "REVISION" || data.estado == "INGRESADO") {
            $('#btnaprobardoc').prop('disabled', true);
            document.getElementById("btnguardardoc").style.display = "inline-block";
            document.getElementById("btnaprobardoc").style.display = "none";
        }

        if (data.estado == "EXPORTADO") {
            document.getElementById("btnguardardoc").style.display = "none";
            document.getElementById("btnaprobardoc").style.display = "inline-block";
        }


        if (data.estado == "APROBADO" || data.estado == "PENDIENTE") {
            $('#btnaprobardoc').prop('disabled', true);
            $('#btnrechazardoc').prop('disabled', true);
            document.getElementById("observacion").disabled = true;

            $.post("../../controller/novedades.php?op=tecnocarnes", {consecutivo : consecutivo, tipo : tipo}, function (data, status) {
                data = JSON.parse(data);
                document.getElementById("documentos").innerHTML = (data);        
                console.log(data);
            });
            
            document.getElementById("txtdocumentos").style.display = "inline-block";
        }else{
            document.getElementById("txtdocumentos").style.display = "none";  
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
            url: '../../controller/novedades.php?op=listar_novedades',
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
        /*"createdRow": function(row, data, index) {
            console.log(data);
            if(data[0] === "Duplicado"){
                $(row).addClass("bg-danger text-white");
            }
        },*/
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
           
        }     
    }).on('draw.dt', function() {
        // Obtener las filas del DataTable
        var rows = $(this).DataTable().rows().nodes();
      
        // Crear un arreglo para guardar los ids repetidos
        var repeatedIds = [];
      
        // Recorrer cada fila del DataTable
        $(rows).each(function(index, row) {
          // Obtener el id de la fila actual
          var id = $(row).find("td:first").text();
      
          // Verificar si el id ya está en el arreglo de ids repetidos
          if (repeatedIds.indexOf(id) === -1) {
            // Recorrer el resto de las filas
            for (var i = index + 1; i < rows.length; i++) {
              // Verificar si el id de la fila actual es igual al id de la fila siguiente
              if ($(rows[i]).find("td:first").text() === id) {
                // Agregar el id a la lista de ids repetidos
                repeatedIds.push(id);
                // Pintar la fila actual
                $(row).css("background-color", "#ffcccc");
                // Pintar la fila siguiente
                $(rows[i]).css("background-color", "#ffcccc");
              }
            }
          }
        });
      });
        
}

$(document).on("click","#btnrechazar", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let tipo = getUrlParameter('tipo');
    let producto = document.getElementById("nvd_producto_id").value;
    let nvd_id = document.getElementById("nvd_id").value;

    let formData = new FormData($("#novedades_form")[0]);
    if ($('#observacion1').val()==''){
        swal("Advertencia!", "La observacion esta Vacia", "warning");
    }else{

        $.ajax({
                url: "../../controller/novedades.php?op=rechazar_novedades",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(datos){                  
                     
                    $.post("../../controller/email.php?op=novedad_producto_rechazada", {consecutivo : consecutivo, nvd_id : nvd_id, tipo : tipo }, function (data) {
                        console.log('Envio Producto Rechazado');
                        console.log(data);
                    });
                    
                    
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
                    $('#observacion1').val('');
                    $('#agregar').modal('hide');
                    
                }     
                

            });
    }  
  
});

/*$(document).on("click","#btnguardardoc", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let tipo = getUrlParameter('tipo');
    let doc_entrada = document.getElementById("doc_entrada").value;

    let formData = new FormData($("#novedades_form")[0]);

    if ($('#doc_entrada').val()=='si'){
                
        //Se debe redirigir a crear el documento de entrada
        //Se debe Actualizar el Estado del documento de Novedades
        $.post("../../controller/novedades.php?op=producto_rechazada", {consecutivo : consecutivo, nvd_id : nvd_id, tipo : tipo }, function (data) {
            console.log('Envio Producto Rechazado');
            console.log(data);
        });

        swal({
            title: "Correcto!", 
            text: "Se Redirigira a Crear el documento de Entrada",
            type: "success"
        }, function(){
        });

    }else{

        $.ajax({
                url: "../../controller/novedades.php?op=rechazar_novedades",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(datos){                  
                     
                    $.post("../../controller/email.php?op=novedad_producto_rechazada", {consecutivo : consecutivo, nvd_id : nvd_id, tipo : tipo }, function (data) {
                        console.log('Envio Producto Rechazado');
                        console.log(data);
                    });
                    
                    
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
                    $('#observacion1').val('');
                    $('#agregar').modal('hide');
                    
                }     
                

        });
    }  
  
});*/


$(document).on("click","#btnguardardoc", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let tipo = getUrlParameter('tipo');
    let formData = new FormData($("#novedades_form")[0]);

        $.ajax({
                url: "../../controller/novedades.php?op=guardar_devolucion",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(datos){                  
                     
                    swal({
                        title: "Correcto!", 
                        text: "Novedad Guardada Correctamente", 
                        type: "success"
                        }, function(){
                            window.location.href ='../Consultar_dev/';
                    });
                    console.log(datos);
                   
                    
                }     
                

        });  
});


$(document).on("click","#btnaprobar", function(){

    var formData = new FormData($("#novedades_form")[0]);
    if ($('#observacion1').val()==''){
        swal("Advertencia!", "La observacion esta Vacia", "warning");
    }else{

        $.ajax({

                url: "../../controller/novedades.php?op=aprobar_novedades1",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(datos){                  
                    swal({
                        title: "Correcto!", 
                        text: "Novedad Aprobada Correctamente", 
                        type: "success"
                        }, function(){
                    });
                    console.log(datos);
                    $('#novedades_data').DataTable().ajax.reload();

                    $('#idnovedad').val('');
                    $('#idconcepto').val('');
                    $('#cantidad_recibir').val('');
                    $('#cantidad_afectada').val('');
                    $('#observacion1').val('');
                    $('#agregar').modal('hide');
                }     
                

        });
    }
    
});

$(document).on("click","#btnauditardoc", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let tipo = getUrlParameter('tipo');
    let observacion = document.getElementById("observacion").value;

    swal({
        title: "Cervalle Movil",
        text: "Esta seguro de Cerrar el Documento?",
        type: "success",
        showCancelButton: true,
        confirmButtonClass: "btn-success",
        confirmButtonText: "Si",
        cancelButtonText: "No",
        closeOnConfirm: false
    },
    function(isConfirm) {
        if (isConfirm) {
            $.post("../../controller/novedades.php?op=guardar_doc", {consecutivo : consecutivo, observacion : observacion, tipo : tipo}, function (data) {

            }); 
                       
            
            swal({
                title: "Cervalle Movil!",
                text: "Documento Auditado",
                type: "success",
                confirmButtonClass: "btn-success"
            });

            setTimeout("location.reload(true);",1500);

        }

    });
    
});


$(document).on("click","#btnrechazardoc", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let tipo = getUrlParameter('tipo');
    //let observacion = document.getElementById("observacion").value;
    let usuario = document.getElementById("usu_id").value;

    /*if(observacion==''){
        swal({
            title: "Cervalle Movil!",
            text: "Por favor llenar la Observacion",
            type: "warning",
            confirmButtonClass: "btn-warning"
        }); 
    }else{*/

        $.post("../../controller/novedades.php?op=validar_rechazo_producto", {consecutivo : consecutivo, tipo : tipo}, function (data) {
            console.log(data);

            //Se comenta por orden del jefe a peticion de Jenny
           /* if(data == 0){

                swal({
                    title: "Cervalle Movil!",
                    text: "Existen Devoluciones, Mermas o Notas que Aun estan en estado EXPORTADO; Recuerda que primero debes rechazar o aprobar por producto y llenar la observacion ",
                    type: "warning",
                    confirmButtonClass: "btn-warning"
                });                       

            }else{*/

                swal({
                    title: "Cervalle Movil",
                    text: "Esta seguro de rechazar el Documento?",
                    type: "error",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Si",
                    cancelButtonText: "No",
                    closeOnConfirm: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        /*$.post("../../controller/novedades.php?op=rechazar_doc", {consecutivo : consecutivo, observacion : observacion, tipo : tipo, usuario : usuario}, function (data) {
                        }); */

                        $.post("../../controller/novedades.php?op=rechazar_doc", {consecutivo : consecutivo, tipo : tipo, usuario : usuario}, function (data) {
                        });
                        
                        $.post("../../controller/email.php?op=novedad_rechazada", {consecutivo : consecutivo}, function (data) {
                            console.log('Envio Rechazado');
                            console.log(data);
                        });                        
                        
                        swal({
                            title: "Cervalle Movil!",
                            text: "Documento Rechazado",
                            type: "success",
                            confirmButtonClass: "btn-success"
                        }, function(){
                            window.location.href ='../Consultar_Novedades/'; 
                        });

                    }

                });
           // }
        });
   // }
    
});


$(document).on("click","#btnaprobardoc", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let tipo = getUrlParameter('tipo');
    let numero_factura = document.getElementById("numero_factura").value;
    let usuario = document.getElementById("usu_id").value;

    // Se comenta por orden de Jenny Cedi
    // let observacion = document.getElementById("observacion").value;
    // if(observacion==''){
    //     swal({
    //         title: "Cervalle Movil!",
    //         text: "Por favor llenar la Observacion general",
    //         type: "warning",
    //         confirmButtonClass: "btn-warning"
    //     }); 
    // }else{
    
    swal({
        title: "Cervalle Movil",
        text: "Esta seguro de Aprobar la Novedad #"+consecutivo,
        type: "success",
        showCancelButton: true,
        confirmButtonClass: "btn-success",
        confirmButtonText: "Si",
        cancelButtonText: "No",
        closeOnConfirm: false
    },
    function(isConfirm) {
        if (isConfirm) {
            
            // $.post("../../controller/novedades.php?op=aprobado", {consecutivo : consecutivo, tipo : tipo}, function (data) {
            //     console.log(data);

            //     if(data == 0){

            //         swal({
            //             title: "Cervalle Movil!",
            //             text: "Existen Devoluciones, Mermas o Notas que Aun No Estan Aprobadas",
            //             type: "warning",
            //             confirmButtonClass: "btn-warning"
            //         });

            //     }else{

                    $.post("../../controller/novedades.php?op=validar_tercero_bloqueado", {tipo : tipo, Numero_documento : numero_factura}, function (dataTerceroBloq) {
                        dataTerceroBloq = JSON.parse(dataTerceroBloq);
                        console.log("Bloqueo: ",dataTerceroBloq);

                        let nombreCliente = dataTerceroBloq.nombre.trim()
                        
                        //Se quita esta condicion orden de cartera
                        //if (dataTerceroBloq.bloqueo === 0 && dataTerceroBloq.cliente === 'S' || dataTerceroBloq.nit_cedula !== '805018495') {
                        if (dataTerceroBloq.nit_cedula !== '805018495111') {
                    
                            $.post("../../controller/novedades.php?op=validar_doc", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                data = JSON.parse(data);
                                console.log("Validacion",data);
                                
                                if(data !== null){                       
                                
                                    swal({
                                        title: "Cervalle Movil",
                                        text: "Esta Factura Contiene las Sgtes Novedades \n "+data +"\n ¿Aun desea Generar esta novedad?",
                                        type: "success",
                                        showCancelButton: true,
                                        confirmButtonClass: "btn-success",
                                        confirmButtonText: "Si",
                                        cancelButtonText: "No",
                                        closeOnConfirm: false
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {             
                        
                                            $.post("../../controller/novedades.php?op=aprobado2", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                data = JSON.parse(data);
                                                
                                                console.log(data);
                                                
                                                if(data.find(element => element == '104')){

                                                    $.post("../../controller/novedades.php?op=aprobado_devolucion", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                        console.log(data);
                                                    });
                                                }

                                                if(data.find(element => element == '105')){
                                                    $.post("../../controller/novedades.php?op=aprobado_merma", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                        console.log(data);
                                                    });
                                                }

                                                if(data.find(element => element == '107')){
                                                    $.post("../../controller/novedades.php?op=aprobado_nc", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                        console.log(data);
                                                    });
                                                }

                                                if(data.find(element => element == '108')){
                                                    $.post("../../controller/novedades.php?op=aprobado_nd", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                        console.log(data);
                                                    });
                                                }                             

                                            });          

                                            swal({
                                                title: "Cervalle Movil",
                                                text: "Documento Aprobado y Creado en Tecnocarnes Correctamente",
                                                type: "success",
                                                showCancelButton: false,
                                                confirmButtonClass: "btn-success",
                                                confirmButtonText: "OK",
                                                closeOnConfirm: false
                                            },
                                            function(isConfirm) {
                                                if (isConfirm) {

                                                    $.post("../../controller/novedades.php?op=tecnocarnes", {consecutivo : consecutivo, tipo : tipo}, function (data, status) {
                                                        data = JSON.parse(data);
                                                        $('#documento').html(data);
                                                        
                                                        console.log(data);
                                                        

                                                        swal({
                                                            title: "Cervalle Movil!",
                                                            text: "Documentos Creados \n"+data,
                                                            type: "success",
                                                            confirmButtonClass: "btn-success"
                                                        },
                                                        function(isConfirm) {
                                                            if (isConfirm) {

                                                                $.post("../../controller/novedades.php?op=tecnocarnes1", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                                    data = JSON.parse(data);
                                                                    console.log(data.tipo2);
                                                                    console.log(data.tecnocarnes);

                                                                    // $.post("../../controller/novedades.php?op=actualizar_inventario", {tipo2 : data.tipo2, numero : data.tecnocarnes, tipo : tipo }, function (data) {
                                                                    //     console.log(data);
                                                                    // });


                                                                });

                                                                //Se comenta por orden de Jenny Cedi
                                                                // $.post("../../controller/novedades.php?op=actualizar_estado", {consecutivo : consecutivo, tipo : tipo, observacion : observacion, usuario : usuario}, function (data) {
                                                                //     console.log(data);
                                                                //     window.location.href ='../Consultar_Novedades/';
                                                                // });
                                                                
                                                                $.post("../../controller/novedades.php?op=actualizar_estado", {consecutivo : consecutivo, tipo : tipo, usuario : usuario}, function (data) {
                                                                    console.log(data);
                                                                    window.location.href ='../Consultar_Dev/';
                                                                });
                                                            
                                                            }
                                                        
                                                        });                             
                                                        
                                                    });                           
                                                }
                                            });
                                        }
                                    });
                                }else{

                                    $.post("../../controller/novedades.php?op=aprobado2", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                        data = JSON.parse(data);
                                        
                                        console.log(data);
                                        
                                        if(data.find(element => element == '104')){

                                            $.post("../../controller/novedades.php?op=aprobado_devolucion", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                console.log(data);
                                            });
                                        }

                                        if(data.find(element => element == '105')){
                                            $.post("../../controller/novedades.php?op=aprobado_merma", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                console.log(data);
                                            });                                
                                        }

                                        if(data.find(element => element == '107')){
                                            $.post("../../controller/novedades.php?op=aprobado_nc", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                console.log(data);
                                            });                                
                                        }

                                        if(data.find(element => element == '108')){
                                            $.post("../../controller/novedades.php?op=aprobado_nd", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                console.log(data);
                                            });                                
                                        }                             

                                    });          

                                    swal({
                                        title: "Cervalle Movil",
                                        text: "Documento Aprobado y Creado en Tecnocarnes Correctamente",
                                        type: "success",
                                        showCancelButton: false,
                                        confirmButtonClass: "btn-success",
                                        confirmButtonText: "OK",
                                        closeOnConfirm: false
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {

                                            $.post("../../controller/novedades.php?op=tecnocarnes", {consecutivo : consecutivo, tipo : tipo}, function (data, status) {
                                                data = JSON.parse(data);
                                                $('#documento').html(data);
                                                
                                                console.log(data);
                                                

                                                swal({
                                                    title: "Cervalle Movil!",
                                                    text: "Documentos Creados \n"+data,
                                                    type: "success",
                                                    confirmButtonClass: "btn-success"
                                                },
                                                function(isConfirm) {
                                                    if (isConfirm) {

                                                        $.post("../../controller/novedades.php?op=tecnocarnes1", {consecutivo : consecutivo, tipo : tipo}, function (data) {
                                                            data = JSON.parse(data);
                                                            console.log(data.tipo2);
                                                            console.log(data.tecnocarnes);

                                                            // $.post("../../controller/novedades.php?op=actualizar_inventario", {tipo2 : data.tipo2, numero : data.tecnocarnes, tipo : tipo }, function (data) {
                                                            //     console.log(data);
                                                            // });


                                                        });

                                                        //Se comenta por orden de Jenny Cedi
                                                        // $.post("../../controller/novedades.php?op=actualizar_estado", {consecutivo : consecutivo, tipo : tipo, observacion : observacion, usuario : usuario}, function (data) {
                                                        //     console.log(data);
                                                        //     window.location.href ='../Consultar_Novedades/';
                                                        // });
                                                                
                                                        $.post("../../controller/novedades.php?op=actualizar_estado", {consecutivo : consecutivo, tipo : tipo, usuario : usuario}, function (data) {
                                                            console.log(data);
                                                            window.location.href ='../Consultar_Dev/';
                                                        });
                                                    
                                                    }
                                                
                                                });                             
                                                
                                            });                           
                                        }
                                    });

                                }
                            });
                            
                        } else {

                            swal({
                                title: "Cervalle Movil!",
                                text: `Cliente ${nombreCliente} se encuentra Bloqueado NO es posible hacer novedad`,
                                type: "warning",
                                confirmButtonClass: "btn-warning"
                            });
                        }
                    })
                //}
            //});	
        }

    });
   // }    

});


$(document).on("click","#btnguardar", function(){
    
    
    let formData = new FormData($("#novedades_form")[0]);
    //let peso_cedi = document.getElementById("peso_cedi").value;

    // if ( peso_cedi ==''){
    //     swal("Advertencia!", "El Peso esta Vacio", "warning");
    // }else{

        $.ajax({
            url: "../../controller/novedades.php?op=peso_cedi_novedades",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(datos){
                console.log(datos);

                swal({
                    title: "Correcto!", 
                    text: "Guardado Correctamente", 
                    type: "success"
                    }, function(){
                });
                    
                $('#novedades_data').DataTable().ajax.reload();
                    
                $('#idnovedad').val('');
                $('#idconcepto').val('');
                $('#cantidad_recibir').val('');
                $('#cantidad_afectada').val('');
                $('#observacion1').val('');
                $('#peso_cedi').val('');
                $('#agregar').modal('hide');
            }
        });
    //}
  
});


function restar(){

  let valor1 = document.getElementById('nvd_cantidad_facturada');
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
    $('#observacion1').val('');

    $('#btnaprobar').html(reset);
    $('#btnrechazar').html(reset);
    
    
           
});

init();