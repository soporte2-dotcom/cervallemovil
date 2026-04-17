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
        var ws = XLSX.utils.aoa_to_sheet(data);
        var wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Consulta_tesoreria");

        var filename = "consulta_tesoreria.xlsx";
        XLSX.writeFile(wb, filename);
    });
   
});


function consultar(consecutivo){
    window.location.href = '../DetalleConsulta/?ID='+ consecutivo +'';
}



init();