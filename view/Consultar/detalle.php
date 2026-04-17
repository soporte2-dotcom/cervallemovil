<?php
require_once("../../config/conexionserver.php"); 
if(isset($_SESSION["usu_usuario"])){ 
date_default_timezone_set("America/Bogota");
$DateAndTime = date('d-m-Y h:i:s a', time());

?>
  <!DOCTYPE html>
  <html>
  <?php require_once("../MainHead/head.php"); ?>
  <?php require_once("../MainJs/js.php"); ?>
  <title>Cervalle::Detalle Novedades</title>
  </head>

  <body class="with-side-menu">

    <?php require_once("../MainHeader/header.php"); ?>

    <div class="mobile-menu-left-overlay"></div>

    <?php require_once("../MainNav/nav.php"); ?>

    <!-- Contenido -->
    <div class="page-content">
      <div class="container-fluid">

        <header class="section-header">
          <div class="tbl">
            <div class="tbl-row">
              <div class="tbl-cell">
                <h3 id="lblnomidconsulta">Detalle Novedades</h3>
                
                <ol class="breadcrumb breadcrumb-simple">
                  <li><a href="#">Home</a></li>
                  <li class="active">Detalle Novedades</li>
                </ol>
              </div>
            </div>
          </div>
        </header>    

        <div class="box-typical box-typical-padding">

        <form method="post" id="novedades_form">

        <div class="row">
          <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
            <fieldset class="form-group">
					      <input type="text" id="consecutivo" name="consecutivo" class="form-control"  readonly>
            </fieldset>
          </div> 
        </div>

        <div class="row">

          <div class="col-lg-4">
				    <fieldset class="form-group">
					    <label class="form-label semibold" for="exampleInput">Factura y/o Traslado</label>
					    <input type="text" id="documento" name="documento" class="form-control"  readonly>
              <font color="red"><label class="form-label semibold"  id="estado" name="estado" ></label></font>
            </fieldset>
		      </div>

          <div class="col-lg-4">
				    <fieldset class="form-group">
					    <label class="form-label semibold" for="exampleInput">Fecha</label>
					    <input type="text" id="fecha" name="fecha" value="<?php echo $DateAndTime ?>" class="form-control"  readonly />
				    </fieldset>
			    </div>

          <div class="col-lg-4">
            <fieldset class="form-group">
              <label class="form-label semibold" for="exampleInput">Cliente</label>
              <input type="text" id="nit_Cedula" name="nit_Cedula" class="form-control"  readonly />
            </fieldset>
			    </div>

        </div>

        <div class="container-fluid">
					<div class="row py-3">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<table id="devolucion_data" class="table table-bordered table-striped table-vcenter js-dataTable-full">
								<thead>
									<tr>
                    <th>Id</th>
										<th>Producto</th>
										<th>Cant Facturada</th>
                    <th>Cant merma/dv</th>
                    <th>Cant rec cliente</th>
                    <th>Novedad</th>
                    <th>Concepto</th>
                    <th>Estado</th>
                    <th> </th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
				</div>

          <div class="row py-5">
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnaprobar" id="btnaprobar" class="d-flex w-15 btn btn-rounded btn-inline btn-warning">Aprobar</button>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnrechazar" id="btnrechazar" class="d-flex w-15 btn btn-rounded btn-inline btn-danger">Rechazar</button>
            </div>    
          </div>

        

        <div class="container-fluid">
					<div class="row py-3">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<table id="merma_data" class="table table-bordered table-striped table-vcenter js-dataTable-full">
								<thead>
									<tr>
                    <th>Id</th>
										<th>Producto</th>
										<th>Cant Facturada</th>
                    <th>Cant merma/dv</th>
                    <th>Cant rec cliente</th>
                    <th>Novedad</th>
                    <th>Concepto</th>
                    <th>Estado</th>
                    <th> </th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
				</div>

        <div class="row py-5">
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnaprobar" id="btnaprobar" class="d-flex w-15 btn btn-rounded btn-inline btn-warning">Aprobar</button>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnrechazar" id="btnrechazar" class="d-flex w-15 btn btn-rounded btn-inline btn-danger">Rechazar</button>
            </div>    
          </div>

          <div class="form-group py-5">
					<label class="font-weight-bold">Observaciones: </label>
					<textarea class="form-control" rows="4" name="observacion" id="observacion"></textarea>
        </div>
         
          </div>
        </div>

        <!-- Modal Agregar-->
			<div class="modal fade" id="agregar" tabindex="-1" role="dialog" aria-labelledby="agregar" aria-hidden="true" data-backdrop="static" data-keyboard="false">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="agregar">Consultar</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						 
						<div class="modal-body">

            <input type="hidden" class="form-control" id="nvd_producto_id" name="nvd_producto_id" readonly>

              <div class="form-group">
                <label class="form-label semibold">Producto</label>
                <input type="text" class="form-control" id="Producto" name="Producto" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Cantidad Facturada</label>
                <input type="text" class="monto form-control" id="nvd_cantidad_facturada" name="nvd_cantidad_facturada" onkeyup="restar()" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Novedad</label>
                <select id="idnovedad" name="novedad" class="form-control">
                </select>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Concepto</label>
                <select id="idconcepto" name="concepto" class="form-control">
                </select>
              </div>

              <div class="form-group">
                <label class="form-label">Cantidad Recibida Cliente</label>
                <input type="number" class="monto form-control" id="cantidad_recibir" name="cantidad_recibir" placeholder="Cantidad recibida por el cliente" onkeyup="restar()" required>
              </div>

              <div class="form-group">
                <label class="form-label">Cantidad Afectada</label>
                <input type="number" class="form-control" id="cantidad_afectada" name="cantidad_afectada" readonly>
              </div>

            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Cerrar</button>
              <button type="button" id="btnrechazar" class="btn btn-rounded btn-danger">Rechazar</button>
            </div>
					</div>					
				</div>
			</div>
			</form>
			<!-- Fin modal Agregar -->

       
      

      </div>
    </div>
    <!-- Contenido -->
  
    <?php require_once("consultar.php"); ?>
    <?php require_once("../MainJs/js.php"); ?>

    <script type="text/javascript" src="novedades.js"></script>

  </body>

  </html>
<?php

} else {
  header("Location:".Conectar::ruta()."../index.php");
}
?>
?>