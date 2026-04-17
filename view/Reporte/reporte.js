var usu_id = $('#usu_id').val();
var rol_id = $('#rol_id').val();

function init() {

}

$(document).ready(function () {
    $.post("../../controller/novedades.php?op=combo_vend",function(data, status){
        $('#vendedor').html(data);
    });
});

$(document).ready(function () {

    $("#export_data").on("click", function(){
        var data = [],
            table = document.getElementById('dataTable'),
            rows = table.getElementsByTagName('tr'),
            rowCount = rows.length,
            colCount = table.rows[0].cells.length;

        for(var i = 1; i < rowCount; i++){
            var row = [],
                cells = rows[i].getElementsByTagName('td');
            for(var j = 0; j < colCount; j++){
                row.push(cells[j].textContent);
            }
            data.push(row);
        }
        
        var ws = XLSX.utils.json_to_sheet(data);
        var wb = XLSX.utils.book_new();
        ws.A1 = {v: "Documento"};
        ws.B1 = {v: "Factura"};
        ws.C1 = {v: "Vendedor"};
        ws.D1 = {v: "Cliente"};
        ws.E1 = {v: "Idprod"};
        ws.F1 = {v: "Producto"};
        ws.G1 = {v: "Cant Fact"};
        ws.H1 = {v: "Cant Afect"};
        ws.I1 = {v: "Cant Recibida"};
        ws.J1 = {v: "%Merma"};
        XLSX.utils.book_append_sheet(wb, ws, "Reporte");

        var filename = "Reporte.xlsx";
        XLSX.writeFile(wb, filename);
    });
   
});



init();