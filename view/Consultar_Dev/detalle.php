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

        <input type="hidden" id="usu_usuario" value="<?php echo $_SESSION["usu_usuario"] ?>"><!-- Nom del Usuario-->
        <input type="hidden" id="usu_id" name="usu_id" value="<?php echo $_SESSION["usu_id"] ?>"><!-- ID del Usuario-->
        <input type="hidden" id="rol_id" value="<?php echo $_SESSION["rol_id"] ?>"><!-- Rol del Usuario-->
        <input type="hidden" id="tipo" name="tipo" class="form-control">
        <input type="hidden" id="numero_factura" name="numero_factura" class="form-control">

        <div class="row">
          <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
            <fieldset class="form-group">
            <label class="form-label semibold" for="exampleInput">Consecutivo</label>
					      <input type="text" id="consecutivo" name="consecutivo" class="form-control"  readonly>
            </fieldset>
          </div> 
          <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
            <fieldset class="form-group">
            <label class="form-label semibold" for="exampleInput">Orden de Compra</label>
            <input type="text" id="DescuentoOrdenVenta" name="DescuentoOrdenVenta" class="form-control" readonly>
            </fieldset>
          </div> 
          <div class="col-lg-3">
				    <fieldset class="form-group">
					    <label class="form-label semibold" for="exampleInput">Fecha</label>
					    <input type="text" id="fecha_creacion" name="fecha_creacion" class="form-control"  readonly />
				    </fieldset>
			    </div>
          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label semibold" for="exampleInput">Usuario</label>
              <input type="text" id="usu" name="usu" class="form-control"  readonly />
            </fieldset>
			    </div>
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label semibold" for="exampleInput">Ciudad</label>
              <input type="text" id="ciudad" name="ciudad" class="form-control"  readonly />
            </fieldset>
			    </div>
        </div>

        <div class="row">

        <div class="col-lg-2">
				    <fieldset class="form-group">
					    <label class="form-label semibold" for="exampleInput">Factura o Traslado</label>
					    <input type="text" id="documento" name="documento" class="form-control"  readonly>
              <font color="red"><label class="form-label semibold"  id="estado" name="estado" ></label></font>
            </fieldset>
		      </div>

          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label semibold" for="exampleInput">Nit</label>
              <input type="text" id="nit_Cedula" name="nit_Cedula" class="form-control" readonly />
            </fieldset>
			    </div>

          <div class="col-lg-4">
            <fieldset class="form-group">
              <label class="form-label semibold" for="exampleInput">Cliente</label>
              <input type="text" id="nombre" name="nombre" class="form-control" readonly />
            </fieldset>
			    </div>

          <div class="col-lg-4">
            <fieldset class="form-group">
              <label class="form-label semibold" for="exampleInput">Sucursal</label>
              <input type="text" id="sucursal" name="sucursal" class="form-control" readonly />
            </fieldset>
			    </div>

        </div>

        <div class="container-fluid">
					<div class="row py-3">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<table id="novedades_data" class="table table-bordered">
								<thead>
									<tr>
                    <th>id</th>
										<th>Producto</th>
										<th>Cant Facturada</th>
                    <th>Cant Falt/dv</th>
                    <th>Cant rec cliente</th>
                    <th>% Nov</th>
                    <th>Cant NC/ND</th>
                    <th>Valor Unit</th>
                    <th>Valor Cambiar</th>
                    <th>Total Nota</th>
                    <th>Novedad</th>
                    <th>Concepto</th>
                    <th>Estado</th>
                    <th>Observacion</th>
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
          <div id="txtdocumentos">
              <label class="font-weight-bold">Se crearon los Numeros de Documento: 
              <span class="form-label semibold" id="documentos" name="documentos"></span>
            </label>
          </div>
        </div>
        <!--
          <div class="row" id="txtdocumentos1">
            <div class="col-lg-3">
              <label class="font-weight-bold">Desea Crear Documento de Entrada: </label>
              <select id="doc_entrada" name="doc_entrada" class="form-control">
                <option value="si">Si</option>
                <option value="no">No</option>
              </select>
            </div>
            <div class="col-lg-3">
              <br/>
              <button type="button" name="action" value="btnguardardoc" id="btnguardardoc" class="d-flex w-15 btn btn-rounded btn-inline btn-warning">Guardar</button>
            </div>
          </div>-->
          
          <div class="row">
          <?php
            if ($_SESSION["rol_id"]==1 || $_SESSION["rol_id"]==2 || $_SESSION["rol_id"]==3 ){
          ?>
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnaprobardoc" id="btnaprobardoc" class="d-flex w-15 btn btn-rounded btn-inline btn-primary">Aprobar</button>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnrechazardoc" id="btnrechazardoc" class="d-flex w-15 btn btn-rounded btn-inline btn-danger">Rechazar</button>
            </div>
          <?php
            }
          ?>
          
          <?php
            if ($_SESSION["rol_id"] == 9 || $_SESSION["rol_id"]==10 ){ 
          ?>
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnguardardoc" id="btnguardardoc" class="d-flex w-15 btn btn-rounded btn-inline btn-primary">Guardar</button>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnaprobardoc" id="btnaprobardoc" class="d-flex w-15 btn btn-rounded btn-inline btn-primary">Aprobar</button>
            </div>

            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnrechazardoc" id="btnrechazardoc" class="d-flex w-15 btn btn-rounded btn-inline btn-danger">Rechazar</button>
            </div>
          <?php
            }
          ?>

           <?php
            if ($_SESSION["rol_id"]==7){
          ?>
            <div class="col-sm-6 col-md-3 col-lg-2 d-flex mx-auto">
              <button type="button" name="action" value="btnauditardoc" id="btnauditardoc" class="d-flex w-15 btn btn-rounded btn-inline btn-warning">Auditado</button>
            </div>
          <?php
            }
          ?>   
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
            <input type="hidden" class="form-control" id="nvd_id" name="nvd_id" readonly>
            <input type="hidden" class="form-control" id="fac_id" name="fac_id" readonly>

              <div class="form-group">
                <label class="form-label semibold">Producto</label>
                <input type="text" class="form-control" id="Producto" name="Producto" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Cantidad Facturada</label>
                <input type="text" class="monto form-control" id="nvd_cantidad_facturada" name="nvd_cantidad_facturada" onkeyup="restar()" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Valor Facturado Unit</label>
                <input type="text" class="monto form-control" id="valor_uni" name="valor_uni" readonly>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Novedad</label>
                <select id="idnovedad" name="novedad" class="form-control" readonly>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label semibold">Concepto</label>
                <select id="idconcepto" name="concepto" class="form-control" readonly>
                </select>
              </div>
              <hr>
              <div class="form-group">
                <label class="form-label" id="txt_cantidad_recibir">Cantidad Recibida Cliente</label>
                <input type="number" class="monto form-control" id="cantidad_recibir" name="cantidad_recibir" placeholder="Cantidad recibida por el cliente" onkeyup="restar()" readonly>
              </div>

              <div class="form-group">
                <label class="form-label" id="txt_cantidad_afectada">Cantidad Afectada</label>
                <input type="number" class="form-control" id="cantidad_afectada" name="cantidad_afectada" readonly>
              </div>
              <hr>
              <div class="form-group">
                <label class="form-label" id="txt_cantidad_cambiar">Cantidad A Cambiar</label>
                <input type="number" class="monto form-control"  id="cantidad_cambiar" name="cantidad_cambiar" placeholder="cantidad NC/ND" readonly>
              </div>

              <div class="form-group">
                <label class="form-label" id="txt_valor_cambiar">Valor A Cambiar</label>
                <input type="number" class="monto form-control"  id="valor_cambiar" name="valor_cambiar" placeholder="valor A cambiar" readonly>
              </div>

              <!-- <div class="form-group">
                <label class="form-label" id="txt_peso_cedi">Peso Cedi</label>
                <input type="number" class="monto form-control"  id="peso_cedi" name="peso_cedi" >
              </div> -->

              <div class="form-group">
                <label class="form-label" id="txt_peso_cedi"># Orden</label>
                <input type="number" class="monto form-control"  id="orden" name="orden" readonly>
              </div>

              <div class="form-group">
                <label class="form-label" id="txt_peso_cedi"># Transformacion</label>
                <input type="number" class="monto form-control"  id="transformacion" name="transformacion" readonly>
              </div>

              <hr>

              <label class="font-weight-bold">Observaciones: </label>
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

              <?php 
              //if ($_SESSION["rol_id"]==9){
              ?>
               <!-- <button type="button" id="btnguardar" class="btn btn-rounded btn-primary">Guardar</button>-->

              <?php 
              //}else{
              ?>
                <button type="button" id="btnaprobar" class="btn btn-rounded btn-primary">Aprobar</button>
                <button type="button" id="btnrechazar" class="btn btn-rounded btn-danger">Rechazar</button>

              <?php
              //}
              ?>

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
                <input type="number" class="monto form-control" id="cantidad_recibir1" name="cantidad_recibir1" placeholder="Cantidad recibida por el cliente" onkeyup="restar()" readonly>
              </div>

              <div class="form-group">
                <label class="form-label" id="txt_cantidad_afectada1">Cantidad Afectada</label>
                <input type="number" class="form-control" id="cantidad_afectada1" name="cantidad_afectada1" readonly>
              </div>
              <hr>
              <div class="form-group">
                <label class="form-label" id="txt_cantidad_cambiar1">Cantidad A Cambiar</label>
                <input type="number" class="monto form-control"  id="cantidad_cambiar1" name="cantidad_cambiar1" placeholder="cantidad NC/ND" readonly>
              </div>

              <div class="form-group">
                <label class="form-label" id="txt_valor_cambiar1">Valor A Cambiar</label>
                <input type="number" class="monto form-control"  id="valor_cambiar1" name="valor_cambiar1" placeholder="valor A cambiar" readonly>
              </div>

              <!-- <div class="form-group">
                <label class="form-label" id="txt_peso_cedi1">Peso Cedi</label>
                <input type="number" class="monto form-control"  id="peso_cedi1" name="peso_cedi1" placeholder="peso cedi" readonly>
              </div> -->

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
			</form>
    </div>
    </div>
    <!-- Contenido -->

    <?php require_once("../MainJs/js.php"); ?>
    <script type="text/javascript" src="novedades.js?v=3"></script>

  </body>

  </html>
<?php

} else {
  header("Location:../../index.php");
}

?>