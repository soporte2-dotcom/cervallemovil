<div id="modalconceptonovedad" class="modal fade bd-example-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close">
                    <i class="font-icon-close-2"></i>
                </button>
                <h4 class="modal-title" id="mdltitulo"></h4>
            </div>
            <form method="post" id="concepto_form">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Id</label>
                        <input type="text" class="form-control" id="id" name="id" readonly>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Concepto</label>
                        <select class="form-control" id="con_id" name="con_id" required> </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Novedad</label>
                        <select class="form-control" id="tnv_id" name="tnv_id" required> </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Cerrar</button>
                    <button type="submit" name="action" id="#" value="add" class="btn btn-rounded btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
