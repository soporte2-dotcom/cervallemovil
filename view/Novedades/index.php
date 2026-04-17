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
  <title>Cervalle:: Novedades</title>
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
                <h3 id="lblnomidconsulta">Novedades</h3>                
                <ol class="breadcrumb breadcrumb-simple">
                  <li><a href="#">Home</a></li>
                  <li class="active">Novedades</li>
                </ol>
              </div>
            </div>
          </div>
        </header>    

        <div class="box-typical box-typical-padding">

        <form method="post" id="novedades_form">

        <input type="hidden" id="usu_usuario" value="<?php echo $_SESSION["usu_usuario"] ?>"><!-- Nom del Usuario-->
        <input type="hidden" id="usu_id" name="usu_id" value="<?php echo $_SESSION["usu_id"] ?>"><!-- ID del Usuario-->
        <input type="hidden" id="rol_id" value="<?php echo $_SESSION["rol_id"] ?>"><!-- Rol del Usuario-->
        <input type="hidden" id="tipo1" name="tipo" class="form-control"  readonly>

        <div class="row">
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
                <button type="button" name="action"  class="modalnovedades d-flex w-15 btn btn-rounded btn-inline btn-.bg-primary" data-toggle="modal" data-target="#modalnovedades">Consultar</button>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-2 d-flex mx-auto">
              <fieldset class="form-group">
                  <input type="text" id="consecutivo" name="consecutivo" class="form-control"  readonly>
              </fieldset>
            </div> 
            <div class="col-sm-6 col-md-6 col-lg-2 d-flex mx-auto">
              <fieldset class="form-group">
                  <label class="form-label semibold" for="exampleInput">Orden de Compra</label>
              </fieldset>
            </div> 
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <fieldset class="form-group">
                  <input type="text" id="DescuentoOrdenVenta" name="DescuentoOrdenVenta" class="form-control"  readonly>
              </fieldset>
            </div> 
        </div>

        <div class="row">       
        
        </div>

        <div class="row">

          <div class="col-lg-3">
				    <fieldset class="form-group">
					    <label class="form-label semibold" for="exampleInput">Factura y/o Traslado</label>
					    <input type="text" id="documento" name="documento" class="form-control"  readonly>
              <font color="red"><label class="form-label semibold"  id="estado" name="estado" ></label></font>
            </fieldset>
		      </div>

          <div class="col-lg-3">
				    <fieldset class="form-group">
					    <label class="form-label semibold" for="exampleInput">Fecha</label>
					    <input type="text" id="fecha" name="fecha" value="<?php echo $DateAndTime ?>" class="form-control"  readonly />
				    </fieldset>
			    </div>

          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label semibold" for="exampleInput">Nit</label>
              <input type="text" id="nit_Cedula" name="nit_Cedula" class="form-control"  readonly />
            </fieldset>
			    </div>

          <div class="col-lg-4">
            <fieldset class="form-group">
              <label class="form-label semibold" for="exampleInput">Cliente</label>
              <input type="text" id="nombre" name="nombre" class="form-control"  readonly />
            </fieldset>
			    </div>

        </div>

        <div class="container-fluid">
					<div class="row py-3">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<table id="novedades_data" class="table table-bordered table-striped table-vcenter js-dataTable-full">
								<thead>
									<tr>
                    <th>Id</th>
										<th>Producto</th>
										<th>Cant Facturada</th>
                    <th>Cant Falt/dv</th>
                    <th>Cant rec cliente</th>
                    <th>Cant NC/ND</th>
                    <th>Valor Unit</th>
                    <th>Valor Cambiar</th>
                    <th>Total Nota</th>
                    <th>Novedad</th>
                    <th>Concepto</th>
                    <th>Estado</th>
                    <th>observacion</th>
                    <th> </th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
				</div>

        <div class="form-group py-5">
          <section class="activity-line" id="lbldetalle1"></section>        
          <div class="box-typical box-typical-padding" id="pnldetalle">            
              <label class="font-weight-bold">Observaciones: </label>
              <textarea class="form-control" rows="4" name="observacion" id="observacion"></textarea>
          </div>
        </div>

          <div class="row">

            <?php if($_SESSION["rol_id"] != 12 ){ ?>
              <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
                <button type="button" name="action" value="btnguardar" id="btnguardar" class="d-flex w-15 btn btn-rounded btn-inline btn-primary">Guardar</button>
              </div>
            <?php } ?>

            <?php if($_SESSION["rol_id"]==2 || $_SESSION["rol_id"]==9 || $_SESSION["rol_id"]==12 || $_SESSION["rol_id"]==1){ ?>
              <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
                <!--<button type="button" name="action"  class="d-flex w-15 btn btn-rounded btn-inline btn-warning">Devolucion Total</button>-->
                <button type="button" name="action"  class="devConcepto d-flex w-15 btn btn-rounded btn-inline btn-warning" data-toggle="modal" data-target="#devConcepto">Devolucion Total</button>
              </div>
            <?php } ?>

            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <!-- Se quita el boton de Anular por Orden de Cartera -->
           <!-- <button type="button" name="action" value="btnanular" id="btnanular" class="d-flex w-15 btn btn-rounded btn-inline btn-danger">Anular</button> -->
            </div>
            <?php if($_SESSION["rol_id"]==6){ ?>
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnauditar" id="btnauditar" class="d-flex w-15 btn btn-rounded btn-inline btn-warning">Auditoria</button>
            </div>    
            <?php } ?>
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

            <input type="hidden" class="form-control" id="nvd_id" name="nvd_id" readonly>
            <input type="hidden" class="form-control" id="fac_id" name="fac_id" readonly>
            <input type="hidden" class="form-control" id="nvd_producto_id" name="nvd_producto_id" readonly>

              <div class="form-group">
                <label class="form-label semibold">Producto</label>
                <input type="text" class="form-control" id="Producto" name="Producto" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Cantidad Facturada</label>
                <input type="text" class="monto form-control" id="nvd_cantidad_facturada" name="nvd_cantidad_facturada" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Valor Facturado Unit</label>
                <input type="text" class="monto form-control" id="valor_uni" name="valor_uni" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Tipo Novedad</label>
                <select id="idnovedad" name="novedad" class="form-control" onchange="showInp()" autofocus>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label semibold" id="txt_devolucion" style="display: none">Tipo Devolucion</label>
                <select id="devolucion" name="devolucion" class="form-control"  style="display: none">
                  <option value='0' selected>Seleccione...</option>
                  <option value="1">Dv Sin Salida de Planta </option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Concepto</label> 
                <select id="idconcepto" name="concepto" class="form-control">
                </select>
              </div>

              <div class="form-group">
                <label class="form-label" style="display: none" id="txt_cantidad_recibir">Cantidad Recibida Cliente</label>
                <!-- <input type="text" class="form-control" style="display: none" id="cantidad_recibir" name="cantidad_recibir" placeholder="Cantidad recibida por el cliente" onkeyup="restar()" required> -->
                <input type="text" class="form-control" style="display: none" id="cantidad_recibir" name="cantidad_recibir" placeholder="Cantidad recibida por el cliente" required>
              </div>

              <div class="form-group">
                <label class="form-label" style="display: none" id="txt_cantidad_afectada">Cantidad Afectada</label>
                <input type="number" class="form-control" style="display: none" id="cantidad_afectada" name="cantidad_afectada" readonly>
              </div>

              <div class="form-group">
                <label class="form-label" style="display: none" id="txt_cantidad_cambiar">Cantidad A Cambiar</label>
                <input type="number" class="monto form-control" style="display: none" id="cantidad_cambiar" name="cantidad_cambiar" placeholder="cantidad_cambiar" required>
              </div>

              <div class="form-group">
                <label class="form-label" style="display: none" id="txt_valor_cambiar">Valor A Cambiar</label>
                <input type="number" class="monto form-control" style="display: none" id="valor_cambiar" name="valor_cambiar" placeholder="valor_cambiar" required>
              </div>

              <!-- Se comenta porque aun no va a funcionar lo que realiza esto es que si presiona si, duplica el registro -->
             <div class="form-group">
                <label class="form-label semibold" id="txt_otra_novedad">Producto con otro tipo de Novedad</label>
                <select id="otra_novedad" name="otra_novedad" class="form-control">
                  <option value="0">No</option>
                  <!--<option value="1">Si</option>-->
                </select>
              </div>

              <section class="activity-line" id="lbldetalle"></section>
              <div class="box-typical box-typical-padding" id="pnldetalle">

                <div class="form-group">
                  <label class="font-weight-bold">Observaciones: </label>
                  <textarea class="form-control" rows="3" name="observacion1" id="observacion1"></textarea>
                </div>

              </div>

            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Cerrar</button>
              <button type="button" id="btnregistrar" class="btn btn-rounded btn-primary">Registrar</button>
            </div>
					</div>					
				</div>
			</div>
      <!-- Fin modal Agregar -->

      <!-- Modal ver-->
			<div class="modal fade" id="ver" tabindex="-1" role="dialog" aria-labelledby="ver" aria-hidden="true" data-backdrop="static" data-keyboard="false">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="ver">Consultar</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						 
						<div class="modal-body">

            <input type="hidden" class="form-control" id="nvd_producto_id1" name="nvd_producto_id1" readonly>
            <input type="hidden" class="form-control" id="nvd_id1" name="nvd_id1" readonly>
            <input type="hidden" class="form-control" id="fac_id1" name="fac_id1" readonly>

              <div class="form-group">
                <label class="form-label semibold">Producto</label>
                <input type="text" class="form-control" id="Producto1" name="Producto1" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Cantidad Facturada</label>
                <input type="text" class="monto form-control" id="nvd_cantidad_facturada1" name="nvd_cantidad_facturada1" onkeyup="restar()" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Novedad</label>
                <select id="idnovedad1" name="novedad1" class="form-control" readonly>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Concepto</label>
                <select id="idconcepto1" name="concepto1" class="form-control" readonly>
                </select>
              </div>
              <hr>
              <div class="form-group">
                <label class="form-label">Cantidad Recibida Cliente</label>
                <input type="number" class="monto form-control" id="cantidad_recibir1" name="cantidad_recibir1" placeholder="Cantidad recibida por el cliente" onkeydown="if(event.key==='Enter' || event.key==='Tab') restar()" readonly>
              </div>

              <div class="form-group">
                <label class="form-label">Cantidad Afectada</label>
                <input type="number" class="form-control" id="cantidad_afectada1" name="cantidad_afectada1" readonly>
              </div>
              <hr>
              <div class="form-group">
                <label class="form-label" id="txt_cantidad_cambiar">Cantidad A Cambiar</label>
                <input type="number" class="monto form-control"  id="cantidad_cambiar1" name="cantidad_cambiar1" placeholder="cantidad NC/ND" readonly>
              </div>

              <div class="form-group">
                <label class="form-label" id="txt_valor_cambiar">Valor A Cambiar</label>
                <input type="number" class="monto form-control"  id="valor_cambiar1" name="valor_cambiar1" placeholder="valor A cambiar" readonly>
              </div>

              <hr>
              <label class="font-weight-bold">Observaciones: </label>
              <section class="activity-line" id="lbldetalle2"></section>
              <div class="box-typical box-typical-padding" id="pnldetalle1">
              </div>

            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Cerrar</button>
            </div>
					</div>					
				</div>
			</div>
      <!-- Fin modal ver -->

       <!-- Modal Dev Concepto-->
			<div class="modal fade" id="devConcepto" tabindex="-1" role="dialog" aria-labelledby="devConcepto" aria-hidden="true" data-backdrop="static" data-keyboard="false">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="devConcepto">Consultar</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						 
						<div class="modal-body">
              <div class="form-group">
                <label class="form-label semibold">Concepto</label>
                <select id="idconcepto2" name="concepto2" class="form-control">
                </select>
              </div>
              
              <div class="form-group">
                <label class="font-weight-bold">Observaciones: </label>
                <textarea class="form-control" rows="3" name="observacion2" id="observacion2"></textarea>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Cerrar</button>
              <button type="button" id="btndevtotal" class="btn btn-rounded btn-primary">Registrar DV</button>
            </div>
					</div>					
				</div>
			</div>
      <!-- Fin Modal Dev Concepto -->
			</form> 

      </div>
    </div>
    <!-- Contenido -->

  
    <?php require_once("consultar.php"); ?>
    <?php require_once("../MainJs/js.php"); ?>

    <script type="text/javascript" src="novedades.js?v=4"></script>

  </body>

  </html>
<?php

} else {
  header("Location:../../index.php");
}
?>