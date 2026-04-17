<?php
  require_once("../../config/conexionserver.php"); 
  if(isset($_SESSION["usu_usuario"])){ 
?>
<!DOCTYPE html>
<html>
    <?php require_once("../MainHead/head.php");?>
	<title>Cervalle::Mantenimiento Usuario</title>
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
							<h3>Mantenimiento Usuario</h3>
							<ol class="breadcrumb breadcrumb-simple">
								<li><a href="#">Home</a></li>
								<li class="active">Mantenimiento Usuario</li>
							</ol>
						</div>
					</div>
				</div>
			</header>

			<div class="box-typical box-typical-padding">
				<button type="button" id="btnnuevo" class="btn btn-inline btn-primary">Nuevo Registro</button>
				<table id="usuario_data" class="table table-bordered table-striped table-vcenter js-dataTable-full">
					<thead>
						<tr>
                            <th>Id</th>
                            <th>Usuario</th>
							<th>Nombre</th>
							<th>Apellido</th>
							<th class="d-none d-sm-table-cell" >Correo</th>
							<th class="d-none d-sm-table-cell" >Rol</th>
							<th class="text-center" >Fecha Creacion</th>
							<th class="text-center"></th>
						</tr>
					</thead>
					<tbody>

					</tbody>
				</table>
			</div>

		</div>
	</div>
	<!-- Contenido -->

	<?php require_once("modalusuario.php");?>

	<?php require_once("../MainJs/js.php");?>
	
	<script type="text/javascript" src="usuario.js"></script>

</body>
</html>
<?php
  } else {
    header("Location:../../index.php");
  }
?>