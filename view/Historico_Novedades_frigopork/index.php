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
  <title>Cervalle::Consultar Novedades Frigopork</title>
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
                <h3 id="lblnomidconsulta">Consultar Novedades Frigopork</h3>
                
                <ol class="breadcrumb breadcrumb-simple">
                  <li><a href="#">Home</a></li>
                  <li class="active">Consultar Novedades Frigopork</li>
                </ol>
              </div>
            </div>
          </div>
        </header>    

        <div class="box-typical box-typical-padding">
        <div class="container-fluid">
			<div class="row py-3">
          <div class="col-lg-3">
            Seleccione rango de fechas: <input type='text'  id='Date_search' placeholder='Buscar por Fecha'  class="form-control"/>
          </div>
				<div class="col-lg-12 col-md-12 col-sm-12">
                    <table id="tb-data" class="table table-bordered table-striped table-vcenter js-dataTable-full">
                        <thead>
                            <tr>
                                <th>Consecutivo</th>
                                <th>Tipo</th>
                                <th>N° Documento</th>
                                <th>Cliente</th>
                                <th>Estado</th>
                                <th>Usuario</th>
                                <th>Fecha</th>
                                <th>Novedades</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
				</div>
			</div>
		</div>                   
        </div>

       </div>
    </div>
    <!-- Contenido -->
  
    <?php require_once("../MainJs/js.php"); ?>

    <script type="text/javascript" src="index.js??v=2"></script>

  </body>

  </html>
<?php

} else {
  header("Location:../../index.php");
}
?>
