<div id="modalnovedades" class="modal fade bd-example-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close">
                    <i class="font-icon-close-2"></i>
                </button>
                <h4 class="modal-title" id="mdltitulo"></h4>
            </div>
            <!--<form method="post" id="novedades_form">-->
                <div class="modal-body">

                    <div class="form-group">
                        <label class="form-label">Tipo de Documento</label>
                        <select id="tipo" name="tipo" class="form-control" required>
                            <option value='' disabled selected>Seleccione...</option>
                            <option value="501">ACOPI - Venta X Desposte (SD)</option>
                            <option value="1301">ACOPI - Venta PPC (PC)</option>
                            <option value="224">ACOPI - Traslado X Desposte (TRD)</option>
                            <option value="240">ACOPI - Traslado A Frigopork (0)</option>
                            <option value="1352">ACOPI - Traslado Desposte PPC (0)</option>
                            <option value="119">FRIGOPORK - Venta Credito (VF)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Factura y/o Traslado</label>
                        <input type="number" class="form-control" id="Numero_documento" name="Numero_documento" placeholder="Factura y/o Traslado" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Cerrar</button>
                    <button type="button" id="btnconsultar" class="btn btn-rounded btn-primary">Consultar</button>
                </div>
            <!--</form>-->
        </div>
    </div>
</div>
