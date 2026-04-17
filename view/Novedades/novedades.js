var tabla;
var rol_id =  $('#rol_id').val();

function init(){
}

$(document).ready(function(){

    var consecutivo = getUrlParameter('consecutivo');
    var tipo = getUrlParameter('tipo');
    listardetalle(consecutivo, tipo);

   /* $.post("../../controller/novedad.php?op=combo",function(data, status){
        $('#idnovedad').html(data);    
     });

     $("#idnovedad").change(function () {
        
        $("#idnovedad option:selected").each(function () {
            idnovedad = $(this).val();
            $.post("../../controller/concepto.php?op=combo1", { idnovedad: idnovedad }, function(data){
                $("#idconcepto").html(data);
            });            
        });
    });*/

    $.post("../../controller/novedad.php?op=combo",function(data, status){
        $('#idnovedad1').html(data);    
     });

     $.post("../../controller/concepto.php?op=combo",function(data, status){
        $('#idconcepto1').html(data);    
     });


    $.post("../../controller/concepto.php?op=combo",function(data, status){
       $('#idconcepto2').html(data);    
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

function showInp(){
    getSelectValue = document.getElementById("idnovedad").value;
    if(getSelectValue=="104" || getSelectValue=="105"){

      document.getElementById("cantidad_recibir").style.display = "inline-block";
      document.getElementById("cantidad_afectada").style.display = "inline-block";
      document.getElementById("valor_cambiar").style.display = "none";
      document.getElementById("cantidad_cambiar").style.display = "none";
      document.getElementById("txt_cantidad_recibir").style.display = "inline-block";
      document.getElementById("txt_cantidad_afectada").style.display = "inline-block";
      document.getElementById("txt_valor_cambiar").style.display = "none";
      document.getElementById("txt_cantidad_cambiar").style.display = "none";
      
      if(getSelectValue=="104"){
        document.getElementById("txt_devolucion").style.display = "inline-block";
        document.getElementById("devolucion").style.display = "inline-block";
      }else{
        document.getElementById("txt_devolucion").style.display = "none";
        document.getElementById("devolucion").style.display = "none";
      }

    }else if(getSelectValue=="107" || getSelectValue=="108"){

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

    }else if(getSelectValue=="106"){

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
}

$(document).on("click","#btnconsultar", function(){

    let tipo = document.getElementById("tipo").value;
    let Numero_documento = document.getElementById("Numero_documento").value;
    let usu_id = document.getElementById("usu_id").value;

    swal({
        title: "Cervalle Movil",
        text: "¿Esta seguro de consultar ese Documento?",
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
                        text: "DOCUMENTO NO EXISTE O SUPERIOR A 12 MESES",
                        type: "warning",
                        confirmButtonClass: "btn-warning"
                    });
                }else{

                    $.post("../../controller/novedades.php?op=consultar_time_doc", {tipo : tipo, Numero_documento : Numero_documento}, function (dataTimeDoc) {
                        //dataTimeDoc = JSON.parse(dataTimeDoc);
                        console.log("dataTimeDoc: ",dataTimeDoc);
                        if (dataTimeDoc && dataTimeDoc.length > 0) {
                            //Para consultar Si el tercero es Cliente y esta bloqueado
                            $.post("../../controller/novedades.php?op=validar_tercero_bloqueado", {tipo : tipo, Numero_documento : Numero_documento}, function (dataTerceroBloq) {
                                dataTerceroBloq = JSON.parse(dataTerceroBloq);
                                console.log("Bloqueo: ",dataTerceroBloq);

                                let nombreCliente = dataTerceroBloq.nombre.trim()
                                
                                //Se quita esta condicion orden de cartera
                                //if (dataTerceroBloq.bloqueo === 0 && dataTerceroBloq.cliente === 'S' || dataTerceroBloq.nit_cedula !== '805018495') {
                                if (dataTerceroBloq.nit_cedula !== '805018495111') {

                                    $.post("../../controller/novedades.php?op=consultar_doc1", {tipo : tipo, Numero_documento : Numero_documento}, function (data) {
                                        data = JSON.parse(data);
                                        console.log("Validacion",data);

                                        if(data !== null){ 

                                            swal({
                                                title: "Cervalle Movil",
                                                text: "Esta Factura Contiene las Siguientes Novedades \n "+data +"\n ¿Aun desea Continuar la novedad?",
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

                                } else {

                                    swal({
                                        title: "Cervalle Movil!",
                                        text: `Cliente ${nombreCliente} NO es posible hacer novedad`,
                                        type: "warning",
                                        confirmButtonClass: "btn-warning"
                                    });
                                }
                            });
                        } else {
                            swal({
                                title: "Cervalle Movil!",
                                text: `Documento Superior a 12 Meses`,
                                type: "warning",
                                confirmButtonClass: "btn-warning"
                            });
                        }
                    });

                    
                    
                }
            });
            
               
        }
    });         
  
});

function editar(consecutivo, idnvd, tipo){

    $('#mdltitulo').html('Editar Registro');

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
        $('#devolucion').val(data.tipo_dv);
        
        $.post("../../controller/novedad.php?op=combo",function(data1, status){
            $('#idnovedad').html(data1).val(data.tnv_id);    
            showInp();
        });
             
        $("#idnovedad").change(function () {
            
            $("#idnovedad option:selected").each(function () {
                idnovedad = $(this).val();
                $.post("../../controller/concepto.php?op=combo1", { idnovedad: idnovedad }, function(data2){
                    $("#idconcepto").html(data2).val(data.con_id);
                });            
            });
        });

        $.post("../../controller/concepto.php?op=combo",function(data3, status){
            $('#idconcepto').html(data3).val(data.con_id);  
        });

        if(data.valor_cambiar == 0 || data.valor_cambiar == '' ){
            document.getElementById("valor_cambiar").value = document.getElementById("valor_uni").value;
        }
        if(data.cantidad_cambiar == 0 || data.cantidad_cambiar == ''){
            document.getElementById("cantidad_cambiar").value = document.getElementById("nvd_cantidad_facturada").value;
        }
               
        console.log(data);

        console.log("Otra Novedad: ",data.otra_novedad);

        /*if(data.otra_novedad==1){
            document.getElementById("txt_otra_novedad").style.display = "none";
            document.getElementById("otra_novedad").style.display = "none";
        }*/

    });      

    $('#agregar').modal('show');
    
}

function ver(consecutivo, idnvd, tipo){
    $('#mdltitulo').html('Ver Registro');

    $.post("../../controller/novedades.php?op=listarobservaciones", {
        consecutivo : consecutivo, nvd_id : idnvd, tipo: tipo
    }, function (data) {
        $('#lbldetalle2').html(data);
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
        $('#devolucion').val(data.tipo_dv);

        console.log(data.estado);
               
        console.log(data);
        console.log(data.otra_novedad);

        /*if(data.otra_novedad==1){
            document.getElementById("txt_otra_novedad").style.display = "none";
            document.getElementById("otra_novedad").style.display = "none";
        }*/

    }); 

    $('#ver').modal('show');
}



function listardetalle(consecutivo, tipo){

    $.post("../../controller/novedades.php?op=listarobservaciones_generales", {
        consecutivo : consecutivo, tipo : tipo
    }, function (data) {
        $('#lbldetalle1').html(data);
    });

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
        //$('#observacion').html(data.observacion);
        

        if (data.estado !== "PENDIENTE") {
            $('#btnguardar').prop('disabled', true);
            $('#btndevtotal').prop('disabled', true);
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
            url: '../../controller/novedades.php?op=listar',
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
        },
        // "createdRow": function(row, data, dataIndex) {
        //     // Aquí puedes agregar lógica para mostrar u ocultar columnas
        //     var tipoNovedad = data[9]; // Suponiendo que el tipo de novedad está en la columna 10
        //     if (tipoNovedad === 'NOTA CREDITO' || tipoNovedad === 'NOTA DEBITO') {
        //         $('td:eq(3)', row).hide(); // Oculta 'Cant Falt/dv'
        //         $('td:eq(4)', row).hide(); // Oculta 'Cant rec cliente'
        //     } else if (tipoNovedad === 'MERMA' || tipoNovedad === 'DEVOLUCION') {
        //         $('td:eq(6)', row).hide(); // Oculta 'Valor Unit'
        //         $('td:eq(7)', row).hide(); // Oculta 'Valor Cambiar'
        //         $('td:eq(8)', row).hide(); // Oculta 'Total Nota'
        //     }
        // }     
    }).DataTable();
        
}

$(document).on("click","#btnregistrar", function(){

    let concepto = document.getElementById("idconcepto").value;
    let observacion1 = document.getElementById("observacion1").value;
    let otra_novedad = document.getElementById("otra_novedad").value;
    let cantidad_facturada = document.getElementById("nvd_cantidad_facturada").value;
    let cantidad_recibir = document.getElementById("cantidad_recibir").value;
    let cantidad_afectada = document.getElementById("cantidad_afectada").value;
    var tipo = getUrlParameter('tipo');
    
    var formData = new FormData($("#novedades_form")[0]);
    if (concepto=='' || observacion1==''){
        swal("Advertencia!", "Campo Concepto u Observacion esta Vacio", "warning");
    }else{

        if (cantidad_afectada < 0){

            console.log('cantidad a recibir',cantidad_recibir);
            console.log('Cantidad Facturada', cantidad_facturada);
            swal("Advertencia!", "La cantidad afectada no puede ser Negativa o 0", "warning");

        }else{

            $.ajax({
                url: "../../controller/novedades.php?op=update_novedades",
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
                        $('#agregar').modal('hide');                
                }
            });
        } 
    } 
  
});

$(document).on("click","#btnguardar", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let tipo = getUrlParameter('tipo');
    let formData = new FormData($("#novedades_form")[0]);

    //Se comenta por orden de Jenny Cedi
   // let observacion = document.getElementById("observacion").value;
    
   /* if(observacion==''){
        swal({
            title: "Cervalle Movil!",
            text: "Por favor llenar la Observacion General",
            type: "warning",
            confirmButtonClass: "btn-warning"
        }); 
    }else{*/

    $.post("../../controller/novedades.php?op=consultarDetalle", { consecutivo : consecutivo, tipo : tipo }, 
        function (data) {
            data = JSON.parse(data);
            console.log("Detalle productos:", data);

            if(data.length === 0){
                // No hay novedades válidas        
                swal({
                    title: "Cervalle Movil!",
                    text: "No puede guardar debe agregar tipo de novedad",
                    type: "warning",
                    confirmButtonClass: "btn-warning"
                });
                return;
            }    

            // --- Si SI hay novedades, puede guardar ---
            $.ajax({
                url: "../../controller/novedades.php?op=guardar_doc",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(data){
                    console.log(consecutivo);

                    $.post("../../controller/email.php?op=novedad_nueva", {consecutivo : consecutivo, tipo : tipo}, 
                        function (data) {
                            console.log('Envio');
                            console.log(data);
                        }
                    );

                    swal({
                        title: "Correcto!", 
                        text: "Registrado Correctamente", 
                        type: "success"
                    }, function(){
                        setTimeout("location.reload(true);");
                    });                    
                    
                    console.log(data);
                    
                } 

            });
    });
   // }   
  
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

                $.post("../../controller/email.php?op=novedad_anulada", {consecutivo : consecutivo}, function (data) {
                    console.log('Envio Doc Anulado');
                    console.log(data);
                });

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


document.getElementById("cantidad_recibir").addEventListener("keypress", function(event) {
    if (event.key === "Enter") {
        restar();
        event.preventDefault();
    }
});

// Escuchar el evento "blur" para ejecutar la función restar()
document.getElementById("cantidad_recibir").addEventListener("blur", function() {
    restar();
});

function restar() {
    let valor1 = parseFloat(document.getElementById('nvd_cantidad_facturada').value);
    let valor2 = parseFloat(document.getElementById('cantidad_recibir').value);
    let total = document.getElementById('cantidad_afectada');

    // Verificar si los valores ingresados son numéricos
    if (!isNaN(valor1) && !isNaN(valor2)) {
        total.value = (valor1 - valor2).toFixed(2);
    } else {
        total.value = "Valores no válidos";
    }

    console.log("Operación de resta realizada");
}



// function restar()
// {
//   let valor1 = document.getElementById('nvd_cantidad_facturada');
//   let valor2 = document.getElementById('cantidad_recibir');
//   let total = document.getElementById('cantidad_afectada');
 
//   valor2.addEventListener("change", () => {
//     total.value = (parseFloat(valor1.value) - parseFloat(valor2.value)).toFixed(2)

// })

// }

$(document).on("click","#btncerrar", function(){
   
    $('#idnovedad').val('');
    $('#idconcepto').val('');
    $('#cantidad_recibir').val('');
    $('#cantidad_afectada').val('');   
    $('#otra_novedad').val('');
    $('#txt_otra_novedad').val('');             
           
});


$(document).on("click","#btndevtotal", function(){

    let consecutivo = getUrlParameter('consecutivo');
    let formData = new FormData($("#novedades_form")[0]);

    let observacion = document.getElementById("observacion2").value
    let concepto = document.getElementById("idconcepto2").value

    if (observacion=='' || concepto=='') {
        swal({
            title: "Cervalle Movil!",
            text: "Por favor llenar el Concepto y la Observacion",
            type: "warning",
            confirmButtonClass: "btn-warning"
        });

    } else {
    
        $.ajax({
            url: "../../controller/novedades.php?op=dev_total",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(data){
                console.log(consecutivo);

                swal({
                    title: "Correcto!", 
                    text: "Se Realizo la Devolucion Total", 
                    type: "success"
                }, function(){
                    setTimeout("location.reload(true);");
                });                    
                
                console.log(data);

            }
            

        });
    } 
});



init();