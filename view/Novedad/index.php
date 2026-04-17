<?php
  require_once("../../config/conexionserver.php"); 
  if(isset($_SESSION["usu_usuario"])){ 
?>
<!DOCTYPE html>
<html>
    <?php require_once("../MainHead/head.php");?>
	<title>Cervalle::Novedades</title>
</head>
<body class="with-side-menu">

    <?php require_once("../MainHeader/header.php");?>

    <div class="mobile-menu-left-overlay"></div>
    
    <?php require_once("../MainNav/nav.php");?>

	<!-- Contenido -->
	<div class="page-content">
		<div class="container-fluid">
			<header class="section-header">
				<div class="tbl">
					<div class="tbl-row">
						<div class="tbl-cell">
							<h3>Novedades</h3>
							<ol class="breadcrumb breadcrumb-simple">
								<li><a href="#">Home</a></li>
								<li class="active">Novedades</li>
							</ol>
						</div>
					</div>
				</div>
			</header>

			<div class="box-typical box-typical-padding">
				<button type="button" id="btnnuevo" class="btn btn-inline btn-primary">Nuevo Registro</button>
				<table id="novedad_data" class="table table-bordered table-striped table-vcenter js-dataTable-full">
					<thead>
						<tr>
                            <th>Id Novedad</th>
                            <th>Descripcion Novedad</th>
                            <th>Fecha Creacion</th>
							<th class="text-center">Editar</th>
						</tr>
					</thead>
					<tbody>

					</tbody>
				</table>
			</div>

		</div>
	</div>
	<!-- Contenido -->

	<?php require_once("modalnovedad.php");?>

	<?php require_once("../MainJs/js.php");?>
	
	<script type="text/javascript" src="novedad.js"></script>

</body>
</html>
<?php
  } else {
    header("Location:../../index.php");
  }
?>