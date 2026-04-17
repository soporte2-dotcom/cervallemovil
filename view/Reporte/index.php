<?php
require_once("../../config/conexionserver.php");
if(isset($_SESSION["usu_usuario"])){ 
	if(isset($_POST["db"])){
		$_SESSION['db'] = $_POST['db'];
		$cone = isset($_SESSION['db']) ? $_SESSION['db'] : '';	
	}else{
		$cone = "planta";
	}
?>
  <!DOCTYPE html>
  <html>
  <?php require_once("../MainHead/head.php"); ?>
  <title>Cervalle::Merma X Kilos X Porc</title>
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
					<h3>Merma X Kilos X Porc</h3>
					<div id="lblestado"></div>
					<ol class="breadcrumb breadcrumb-simple">
					<li><a href="#">Home</a></li>
					<li class="active">Merma X Kilos X Porc</li>
					</ol>
				</div>
				</div>
			</div>
			</header>
        
        	<div class="box-typical box-typical-padding">
			<form method="post">

				<div class="row">
					<div class="col-lg-4">
						<label for="bd">BD</label>
						<select class="form-control" name="db">					  
							<option value="planta" <?php if($cone == 'planta'){ echo 'selected'; } ?>>Planta Acopi</option>
							<option value="planta_frigopork" <?php if($cone== 'planta_frigopork'){ echo 'selected'; } ?> >Planta Frigopork</option>							
						</select>
					</div>				
				</div>
				<br/>
				
    			<div class="row">
					<div class="col-lg-3">
						<fieldset class="form-group">
							<label class="form-label semibold" for="exampleInput">Nit</label>
							<input type="text" class="form-control" name="nit" id="nit"/>
						</fieldset>
					</div>

					<div class="col-lg-3">
						<fieldset class="form-group">
							<label class="form-label semibold" for="exampleInput">Cliente</label>
							<input type="text" class="form-control" name="cliente" id="cliente"/>
						</fieldset>
					</div>

            		<div class="col-lg-3">
						<fieldset class="form-group">
							<label class="form-label semibold" for="exampleInput">Id Producto (separados por ',')</label>
							<input type="text" class="form-control" name="producto" id="producto"/>
						</fieldset>
					</div>
				</div>

				<div class="row">

					<div class="col-lg-4">
						<fieldset class="form-group">
							<label class="form-label semibold" for="exampleInput">Vendedor</label>
							<select class="form-control" name="vendedor" id="vendedor"></select>
						</fieldset>
					</div>
					
					<div class="col-lg-3">
						<label class="form-label semibold">Fecha Inicio</label>
						<input type="date" class="form-control" name="fecha1">
					</div>

					<div class="col-lg-3">
						<label class="form-label semibold">Fecha Fin</label>
						<input type="date" class="form-control" name="fecha2" >
					</div>

				</div>
				<br/>			
				
				<div class="row">
					<div class="col-lg-4">
						<button type="submit" class="btn btn-primary" name="generar_reporte">Consultar</button>
					</div>
				</div>
				
				</form>
				<br/>

				<div class="row">
					<div class="col-lg-4">
						<button type="submit" id="export_data" name='export_data' value="Export to excel" class="btn btn-info">Exportar a excel</button>
					</div>
				</div>
				<br/>
	
				<div class="table-responsive">
			<table class="table" id="dataTable" style="font-size: 13px;">

				<thead class="thead-dark">
					<tr>
						<th>Documento</th>
						<th>Factura</th>
						<th>Vendedor</th>
						<th>Cliente</th>
						<th>IdProd</th>
						<th>Producto</th>
						<th>Cant Fact</th>
						<th>Cant Afect</th>
						<th>Cant Recibida</th>
						<th>%Merma</th>
					</tr>
				</thead>

				<tbody>

				<?php
					require_once("../../config/conexion.php");
					
					// Verificación de conexión exitosa
					if ($con === false) {
						die("Error de conexión: " . print_r(sqlsrv_errors(), true));
					}

					$sql="SELECT TOP(300) fd.consecutivo, dt.fac_id, d.IdVendedor, v.Vendedor, fd.cliente, t.nombre, dt.nvd_producto_id, p.Producto, SUM(dt.nvd_cantidad_facturada) AS cantidad_facturada, 
					SUM(dt.nvd_cantidad_afectada) AS cantidad_afectada, SUM(dt.nvd_cantidad_recibir) AS cantidad_recibida
					FROM fmv_documento fd, fmv_documentotmp dt, Documentos d, TblTerceros t, TblProducto p, TblVendedor v
					WHERE fd.tipo = d.tipo AND fd.fac_id = d.Numero_documento 
					AND t.nit_cedula =  cast (fd.cliente As varchar(18)) 
					AND dt.nvd_producto_id = p.IdProducto 
					AND fd.consecutivo = dt.consecutivo AND v.Idvendedor = d.IdVendedor
					AND dt.tnv_id = '105' AND dt.estado = 'APROBADO'  ";

					$params = array();
					$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );					

					if (isset($_POST["producto"]) && !empty($_POST["producto"])) {
						$ids_producto = $_POST["producto"];
						$ids_producto_array = explode(',', $ids_producto);
						$placeholders = rtrim(str_repeat('?,', count($ids_producto_array)), ',');
					
						$sql .= " AND dt.nvd_producto_id IN ($placeholders)";
						$params = array_merge($params, $ids_producto_array);
					}
					
					if(isset($_POST['fecha1'], $_POST['fecha2']) && !empty($_POST['fecha1']) && !empty($_POST['fecha2'])){
						$fecha1 = date('Y-m-d', strtotime($_POST['fecha1']));
						$fecha2 = date('Y-m-d', strtotime($_POST['fecha2']));
						$sql .= "
						AND CONVERT(date, fd.nvd_fecha_creacion) BETWEEN '$fecha1' AND '$fecha2' ";
					}

					if(isset($_POST["cliente"]) && !empty($_POST["cliente"])){
						$sql .= "
						AND t.nombre like '%".$_POST["cliente"]."%' ";
					}

					if(isset($_POST["nit"]) && !empty($_POST["nit"])){
						$sql .= "
						AND fd.cliente = '".$_POST["nit"]."'";
					}

					if(isset($_POST["vendedor"]) && !empty($_POST["vendedor"])){
						$sql .= "
						AND d.IdVendedor ='".$_POST["vendedor"]."' ";
					}

					$sql.=" GROUP BY fd.consecutivo, dt.fac_id, d.IdVendedor, v.Vendedor, fd.cliente, t.nombre, dt.nvd_producto_id, p.Producto
							ORDER BY consecutivo DESC";
							
					
					$stmt = sqlsrv_query( $con, $sql, $params, $options );					

					$row_count = sqlsrv_num_rows( $stmt );
					if($row_count == 0){
						echo '<tr><td colspan="8">No hay datos.</td></tr>';
					}else{						
					
						while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){

							echo'<tr>
									<td>'.$row['consecutivo'].'</td>
									<td>'.$row['fac_id'].'</td>
									<td>'.$row['Vendedor'].'</td>
									<td>'.$row['nombre'].'</td>
									<td>'.$row['nvd_producto_id'].'</td>								
									<td>'.$row['Producto'].'</td>
									<td>'.number_format($row['cantidad_facturada'],2).'</td>
									<td>'.number_format($row['cantidad_afectada'],2).'</td>
									<td>'.number_format($row['cantidad_recibida'],2).'</td>
									<td>'.round(($row["cantidad_afectada"]/$row["cantidad_facturada"])*100,2).'</td>										
								</tr>';
						}
					}
					
					sqlsrv_close($con); 
				?>
				</tbody>
			</table>
	 </div>

			</div>	
        </div>
    </div>

    <?php require_once("../MainJs/js.php"); ?>

	<script src="https://unpkg.com/xlsx/dist/xlsx.core.min.js"></script>
	<script type="text/javascript" src="reporte.js?v=6"></script>

  </body>

  </html>
<?php
} else {
	header("Location:../../index.php");
}
?>