<?php
    require_once("../config/conexionserver.php");
    require_once("../models/mdlnovedades.php");
    $novedades = new Novedades();

    //$op="prueba";
        //switch($op){
    switch($_GET["op"]){

        case "guardar":
                 
            $novedades->insert_novedades($_POST["documento"],$_POST["IdProducto"], $_POST["Cantidad_Facturada"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"] );
           
        break;

        case "combo":
            $datos = $novedad->get_novedad();
            if(is_array($datos)==true and count($datos)>0){
                foreach($datos as $row)
                {
                    $html.= "<option value='".$row['tnv_id']."'>".$row['tnv_descripcion']."</option>";
                }
                echo $html;
            }
        break;

        case "combo_vend":
            $datos = $novedades->get_vendedor();
            $html = "";
            if(is_array($datos)==true and count($datos)>0){
                $html .= "<option value='' disabled selected>Seleccione...</option>";
                foreach($datos as $row)
                {
                    $html.= "<option value='".$row['Idvendedor']."'>".$row['Vendedor']."</option>";
                }
                echo $html;
            }
        break;

        case "eliminar":
            $novedad->delete_novedad($_POST["tnv_id"]);
        break;

        case "listar_doc":
            $datos=$novedades->get_novedades();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["consecutivo"];
                $sub_array[] = $row["TipoDoctos"];
                $sub_array[] = $row["fac_id"];
                $sub_array[] = $row["cliente"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["usu_usuario"];
                $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                $sub_array[] = $row["Novedades"];
                $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
               
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_doc_pendiente":
            $datos=$novedades->get_novedades_pendiente();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_doc_pendiente_cedi":
            $datos=$novedades->get_novedades_pendiente_cedi();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_dev_pendiente_cedi":
            $datos=$novedades->get_dev_pendiente_cedi();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_dev_pendiente_supervisorCedi":
            $datos=$novedades->get_dev_pendiente_supervisorCedi();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_doc_pendiente_mercadeo":
            $datos=$novedades->get_novedades_pendiente_mercadeo();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_doc_cedi":
            $datos=$novedades->get_novedades_cedi();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_doc_mercadeo":
            $datos=$novedades->get_novedades_mercadeo();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_novedades_x_usu":
            $datos=$novedades->get_novedades_x_usu($_POST["usu_id"]);
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["consecutivo"];
                $sub_array[] = $row["TipoDoctos"];
                $sub_array[] = $row["fac_id"];
                $sub_array[] = $row["cliente"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["usu_usuario"];
                $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                $sub_array[] = $row["Novedades"];
                $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
               
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_novedades_logistica":
            $datos=$novedades->get_novedades_logistica();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["consecutivo"];
                $sub_array[] = $row["TipoDoctos"];
                $sub_array[] = $row["fac_id"];
                $sub_array[] = $row["cliente"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["usu_usuario"];
                $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                $sub_array[] = $row["Novedades"];
                $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
               
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_novedades_auditoria":
            $datos=$novedades->get_novedades_auditoria();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["consecutivo"];
                $sub_array[] = $row["TipoDoctos"];
                $sub_array[] = $row["fac_id"];
                $sub_array[] = $row["cliente"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["usu_usuario"];
                $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                $sub_array[] = $row["Novedades"];
                $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
               
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "mostrar":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){
                
                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->get_novedades_id($_POST["consecutivo"]);
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["consecutivo"] = $row["consecutivo"];
                        $output["tipo"] = $row["tipo"];
                        $output["fac_id"] = $row["Prefijo"]." - " . $row["fac_id"];
                        $output["nvd_fecha_creacion"] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                        $output["usu_usuario"] = $row["usu_usuario"];
                        $output["cliente"] = $row["cliente"];
                        $output["ciudad"] = $row["ciudad"];
                        $output["direccion"] = $row["direccion"];
                        $output["NombreSucursal"] = $row["NombreSucursal"];
                        $output["nombre"] = $row["nombre"];
                        $output["DescuentoOrdenVenta"] = $row["DescuentoOrdenVenta"];
                        $output["estado"] = $row["estado"];
                        $output["observacion"] = $row["observacion"];
                        $output["numero_factura"] = $row["fac_id"];
                    }
                    echo json_encode($output);
                }
            }else{
                $datos=$novedades->get_novedades_id($_POST["consecutivo"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["consecutivo"] = $row["consecutivo"];
                        $output["tipo"] = $row["tipo"];
                        $output["fac_id"] = $row["Prefijo"]." - " . $row["fac_id"];
                        $output["nvd_fecha_creacion"] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                        $output["usu_usuario"] = $row["usu_usuario"];
                        $output["cliente"] = $row["cliente"];
                        $output["ciudad"] = $row["ciudad"];
                        $output["direccion"] = $row["direccion"];
                        $output["NombreSucursal"] = $row["NombreSucursal"];
                        $output["nombre"] = $row["nombre"];
                        $output["DescuentoOrdenVenta"] = $row["DescuentoOrdenVenta"];
                        $output["estado"] = $row["estado"];
                        $output["observacion"] = $row["observacion"];
                        $output["numero_factura"] = $row["fac_id"];  
                    }
                    echo json_encode($output);
                }
            }

        break;

        case "listar":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

            $novedades_frigo = new Novedades_Frigo();
            $datos=$novedades_frigo->get_novedades_x_id($_POST["consecutivo"]);
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["nvd_producto_id"];
                $sub_array[] = $row["Producto"];
                $sub_array[] = number_format($row["nvd_cantidad_facturada"],2);
                $sub_array[] = number_format($row["nvd_cantidad_afectada"],2);
                $sub_array[] = number_format($row["nvd_cantidad_recibir"],2);
                $sub_array[] = number_format($row["cantidad_cambiar"],2);
                $sub_array[] = number_format($row["valor_uni"]);
                $sub_array[] = number_format($row["valor_cambiar"]);
                $sub_array[] = number_format($row["valor_cambiar"] * $row["cantidad_cambiar"],2);
                $sub_array[] = $row["tnv_descripcion"];
                $sub_array[] = $row["con_descripcion"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["observacion"];

                if($_SESSION["rol_id"] == 12) {

                    $sub_array[] = '';

                } else if($_SESSION["rol_id"]!=4 ) {

                    if ($row["estado"] !=="ANULADO" && $row["estado"] !=="APROBADO" && $row["est"]=="PENDIENTE" ){
                        $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                    }else{
                        $sub_array[] = '';
                    }

                }else{
                    if ($row["est"] !=="PENDIENTE") {
                        
                        //if ($row["estado"]=="PENDIENTE" ||  $row["estado"]=="EXPORTADO" && $row["est"]=="PENDIENTE"){
                        //$sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                        $sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                    }else{
                        $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                        //$sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                    }
                }

                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
            }else{
                $datos=$novedades->get_novedades_x_id($_POST["consecutivo"]);
                $data= Array();
                foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["nvd_producto_id"];
                $sub_array[] = $row["Producto"];
                $sub_array[] = number_format($row["nvd_cantidad_facturada"],2);
                $sub_array[] = number_format($row["nvd_cantidad_afectada"],2);
                $sub_array[] = number_format($row["nvd_cantidad_recibir"],2);
                $sub_array[] = number_format($row["cantidad_cambiar"],2);
                $sub_array[] = number_format($row["valor_uni"]);
                $sub_array[] = number_format($row["valor_cambiar"]);
                $sub_array[] = number_format($row["valor_cambiar"] * $row["cantidad_cambiar"],2);
                $sub_array[] = $row["tnv_descripcion"];
                $sub_array[] = $row["con_descripcion"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["observacion"];

                if($_SESSION["rol_id"] == 12) {

                    $sub_array[] = '';

                }else if($_SESSION["rol_id"]!=4 ){

                    if ($row["estado"] !=="ANULADO" && $row["estado"] !=="APROBADO" && $row["est"]=="PENDIENTE" ){
                    $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                    }else{
                    $sub_array[] = '';
                    }
                }else{
                    if ($row["est"] !=="PENDIENTE"){
                    //if ($row["estado"]=="PENDIENTE" ||  $row["estado"]=="EXPORTADO" && $row["est"]=="PENDIENTE"){
                        //$sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                        $sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                    }else{
                        $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                        //$sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                    }
                }

                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
            }
        break;

        case "listarX2":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->get_novedadesX2_x_id($_POST["consecutivo"]);
                $data= Array();
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["nvd_producto_id"];
                    $sub_array[] = $row["Producto"];
                    $sub_array[] = number_format($row["nvd_cantidad_facturada"],2);
                    $sub_array[] = number_format($row["cantidad_devolucion"],2);
                    $sub_array[] = number_format($row["cantidad_faltante"],2);
                    $sub_array[] = number_format($row["nvd_cantidad_recibir"],2);
                    $sub_array[] = $row["novedades"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["observacion"];

                    if ($_SESSION["rol_id"]!=4 ){

                        if ($row["estado"] !=="ANULADO" && $row["estado"] !=="APROBADO" && $row["est"]=="PENDIENTE" ){
                        $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                        }else{
                        $sub_array[] = '';
                        }
                    }else{
                        if ($row["est"] !=="PENDIENTE"){
                            $sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                        }else{
                            $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                        }
                    }

                    $data[] = $sub_array;
                }

                $results = array(
                    "sEcho"=>1,
                    "iTotalRecords"=>count($data),
                    "iTotalDisplayRecords"=>count($data),
                    "aaData"=>$data);
                echo json_encode($results);

            }else{

                $datos=$novedades->get_novedadesX2_x_id($_POST["consecutivo"]);
                $data= Array();
                foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["nvd_producto_id"];
                $sub_array[] = $row["Producto"];
                $sub_array[] = number_format($row["nvd_cantidad_facturada"],2);
                $sub_array[] = number_format($row["cantidad_devolucion"],2);
                $sub_array[] = number_format($row["cantidad_faltante"],2);
                $sub_array[] = number_format($row["nvd_cantidad_recibir"],2);
                $sub_array[] = $row["novedades"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["observacion"];

                if ($_SESSION["rol_id"]!=4 ){

                    if ($row["estado"] !=="ANULADO" && $row["estado"] !=="APROBADO" && $row["est"]=="PENDIENTE" ){
                    $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                    }else{
                    $sub_array[] = '';
                    }
                }else{
                    if ($row["est"] !=="PENDIENTE"){
                        $sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                    }else{
                        $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_producto_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_producto_id"].', '.$_POST["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                    }
                }

                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
            }

        break;

        case "mostrarXproductoX2":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->get_novedadesX2_x_producto($_POST["consecutivo"], $_POST["nvd_producto_id"] );  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["nvd_id"] = $row["nvd_id"];
                        $output["fac_id"] = $row["fac_id"];
                        $output["consecutivo"] = $row["consecutivo"];
                        $output["nvd_producto_id"] = $row["nvd_producto_id"];
                        $output["Producto"] = $row["Producto"];
                        $output["nvd_cantidad_facturada"] = round($row["nvd_cantidad_facturada"],2);
                        $output["tnv_id1"] = $row["tnv_id1"];
                        $output["con_id1"] = $row["con_id1"];
                        $output["cantidad_devolucion"] = round($row["cantidad_devolucion"],2);  
                        $output["tnv_id2"] = $row["tnv_id2"];
                        $output["con_id2"] = $row["con_id2"];
                        $output["cantidad_faltante"] = round($row["cantidad_faltante"],2);
                        $output["nvd_cantidad_recibir"] = round($row["nvd_cantidad_recibir"],2);                        
                        $output["observacion"] = $row["observacion"]; 
                        $output["estado"] = $row["estado"];
                        $output["valor_uni"] = round($row["valor_uni"],2);
                        $output["otra_novedad"] = $row["otra_novedad"];
                        $output["tipo_dv"] = $row["tipo_dv"];
                       // $output["peso_cedi"] = $row["peso_cedi"];
                       $output["transformacion"] = $row["transformacion"];
                    }
                    echo json_encode($output);
                }
            }else{

                $datos=$novedades->get_novedadesX2_x_producto($_POST["consecutivo"], $_POST["nvd_producto_id"] );  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["nvd_id"] = $row["nvd_id"];
                        $output["fac_id"] = $row["fac_id"];
                        $output["consecutivo"] = $row["consecutivo"];
                        $output["nvd_producto_id"] = $row["nvd_producto_id"];
                        $output["Producto"] = $row["Producto"];
                        $output["nvd_cantidad_facturada"] = round($row["nvd_cantidad_facturada"],2);
                        $output["tnv_id1"] = $row["tnv_id1"];
                        $output["con_id1"] = $row["con_id1"];
                        $output["cantidad_devolucion"] = round($row["cantidad_devolucion"],2);  
                        $output["tnv_id2"] = $row["tnv_id2"];
                        $output["con_id2"] = $row["con_id2"];
                        $output["cantidad_faltante"] = round($row["cantidad_faltante"],2);
                        $output["nvd_cantidad_recibir"] = round($row["nvd_cantidad_recibir"],2);                        
                        $output["observacion"] = $row["observacion"]; 
                        $output["estado"] = $row["estado"];
                        $output["valor_uni"] = round($row["valor_uni"],2);
                        $output["otra_novedad"] = $row["otra_novedad"];
                        $output["tipo_dv"] = $row["tipo_dv"];
                       // $output["peso_cedi"] = $row["peso_cedi"];
                       $output["transformacion"] = $row["transformacion"];                       
                        
                    }
                    echo json_encode($output);
                }
            } 

        break;

        case "mostrarXproducto":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->get_novedades_x_producto($_POST["consecutivo"], $_POST["nvd_id"] );  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["nvd_id"] = $row["nvd_id"];
                        $output["fac_id"] = $row["fac_id"];
                        $output["consecutivo"] = $row["consecutivo"];
                        $output["nvd_producto_id"] = $row["nvd_producto_id"];
                        $output["Producto"] = $row["Producto"];
                        $output["nvd_cantidad_facturada"] = round($row["nvd_cantidad_facturada"],2);
                        $output["nvd_cantidad_afectada"] = round($row["nvd_cantidad_afectada"],2);  
                        $output["nvd_cantidad_recibir"] = round($row["nvd_cantidad_recibir"],2);
                        $output["tnv_id"] = $row["tnv_id"];
                        $output["con_id"] = $row["con_id"];
                        $output["observacion"] = $row["observacion"]; 
                        $output["estado"] = $row["estado"];
                        $output["valor_uni"] = round($row["valor_uni"],2);
                        $output["valor_cambiar"] = round($row["valor_cambiar"],2);
                        $output["cantidad_cambiar"] = round($row["cantidad_cambiar"],2);
                        $output["otra_novedad"] = $row["otra_novedad"];
                        $output["tipo_dv"] = $row["tipo_dv"];
                       // $output["peso_cedi"] = $row["peso_cedi"];
                       $output["transformacion"] = $row["transformacion"];
                       $output["numOrden"] = $row["numOrden"];
                    }
                    echo json_encode($output);
                }
            }else{

                $datos=$novedades->get_novedades_x_producto($_POST["consecutivo"], $_POST["nvd_id"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["nvd_id"] = $row["nvd_id"];
                        $output["fac_id"] = $row["fac_id"];
                        $output["consecutivo"] = $row["consecutivo"];
                        $output["nvd_producto_id"] = $row["nvd_producto_id"];
                        $output["Producto"] = $row["Producto"];
                        $output["nvd_cantidad_facturada"] = round($row["nvd_cantidad_facturada"],2);
                        $output["nvd_cantidad_afectada"] = round($row["nvd_cantidad_afectada"],2);  
                        $output["nvd_cantidad_recibir"] = round($row["nvd_cantidad_recibir"],2);
                        $output["tnv_id"] = $row["tnv_id"];
                        $output["con_id"] = $row["con_id"];
                        $output["observacion"] = $row["observacion"]; 
                        $output["estado"] = $row["estado"];
                        $output["valor_uni"] = round($row["valor_uni"],2);
                        $output["valor_cambiar"] = round($row["valor_cambiar"],2);
                        $output["cantidad_cambiar"] = round($row["cantidad_cambiar"],2);
                        $output["otra_novedad"] = $row["otra_novedad"];
                        $output["tipo_dv"] = $row["tipo_dv"];
                        //$output["peso_cedi"] = $row["peso_cedi"];
                        $output["transformacion"] = $row["transformacion"];
                        $output["numOrden"] = $row["numOrden"];
                    }
                    echo json_encode($output);
                }
            } 

        break;

        case "estadosXrol":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->get_estado_x_rol($_POST["consecutivo"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["usu_id"] = $row["usu_id"];
                        $output["rol_id"] = $row["rol_id"];
                        $output["estado"] = $row["estado"];
                        $output["est"] = $row["est"];
                        
                    }
                    echo json_encode($output);
                } 
            }else{

                $datos=$novedades->get_estado_x_rol($_POST["consecutivo"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["usu_id"] = $row["usu_id"];
                        $output["rol_id"] = $row["rol_id"];
                        $output["estado"] = $row["estado"];
                        $output["est"] = $row["est"];
                        
                    }
                    echo json_encode($output);
                }

            }  
        break;

        case "listar_novedades":
           
            $datos=$novedades->get_novedades_consecutivo($_POST["consecutivo"]);
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["nvd_producto_id"];
                $sub_array[] = $row["Producto"];
                $sub_array[] = round($row["nvd_cantidad_facturada"],2);
                $sub_array[] = round($row["nvd_cantidad_afectada"],2);
                $sub_array[] = round($row["nvd_cantidad_recibir"],2);
                $sub_array[] = round(($row["nvd_cantidad_afectada"]/$row["nvd_cantidad_facturada"])*100,2);
                $sub_array[] = round($row["cantidad_cambiar"],2);
                $sub_array[] = number_format($row["valor_uni"],2);
                $sub_array[] = number_format($row["valor_cambiar"],2);
                $sub_array[] = number_format($row["valor_cambiar"] * $row["cantidad_cambiar"] ,2);
                $sub_array[] = $row["tnv_descripcion"];
                $sub_array[] = $row["con_descripcion"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["observacion"];

                if ($_SESSION["rol_id"]==1 || $_SESSION["rol_id"]==2 || $_SESSION["rol_id"]==3 || $_SESSION["rol_id"]==7  || $_SESSION["rol_id"]==9 || $_SESSION["rol_id"]==10 ){

                    if ($row["est"] !== "ANULADO" && $row["est"] !=="APROBADO" ){
                        
                        $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_id"].', '.$row["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                    }else{
                        $sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_id"].', '.$row["tipo"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                    }

                }else{
                    $sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_id"].', '.$row["tipo"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                }
                
               
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "listarobservaciones":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->listar_observaciones_consecprod($_POST["nvd_id"] ); 

                if(empty($datos)){
                    echo "Sin Observaciones";
                }else{
            
                        foreach($datos as $row){
                            ?>
                            <div class="activity-line-item-user-name"><?php echo $row['usu_nombres'].' '.$row['usu_apellidos'];?></div>
                                <article class="activity-line-item box-typical">
                                    <div class="activity-line-action-list">
                                        <section class="activity-line-action">
                                            <div class="time"><?php echo date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");?></div>
                                            <div class="cont">
                                                <div class="cont-in">
                                                    <p>
                                                        <?php echo $row["observacion"];?>
                                                    </p>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </article>
                            <?php
                        }
                    }
                    ?>
                <?php
            }else{
                
                $datos=$novedades->listar_observaciones_consecprod($_POST["nvd_id"] ); 

                if(empty($datos)){
                    echo "Sin Observaciones";
                }else{
            
                        foreach($datos as $row){
                            ?>
                            <div class="activity-line-item-user-name"><?php echo $row['usu_nombres'].' '.$row['usu_apellidos'];?></div>
                                <article class="activity-line-item box-typical">
                                    <div class="activity-line-action-list">
                                        <section class="activity-line-action">
                                            <div class="time"><?php echo date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");?></div>
                                            <div class="cont">
                                                <div class="cont-in">
                                                    <p>
                                                        <?php echo $row["observacion"];?>
                                                    </p>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </article>
            <?php
                        }
                    }
                }
        break;

        case "listarobservaciones1":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->listar_observaciones_consecprod1($_POST["consecutivo"], $_POST["nvd_producto_id"]); 

                if(empty($datos)){
                    echo "Sin Observaciones";
                }else{
            
                    foreach($datos as $row){
                        ?>
                        <div class="activity-line-item-user-name"><?php echo $row['usu_nombres'].' '.$row['usu_apellidos'];?></div>
                            <article class="activity-line-item box-typical">
                                <div class="activity-line-action-list">
                                    <section class="activity-line-action">
                                        <div class="time"><?php echo date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");?></div>
                                        <div class="cont">
                                            <div class="cont-in">
                                                <p>
                                                    <?php echo $row["observacion"];?>
                                                </p>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </article>
                <?php
                    }
                }
                 
            }else{
                
                $datos=$novedades->listar_observaciones_consecprod1($_POST["consecutivo"], $_POST["nvd_producto_id"] ); 

                if(empty($datos)){
                    echo "Sin Observaciones";
                }else{
            
                        foreach($datos as $row){
                            ?>
                            <div class="activity-line-item-user-name"><?php echo $row['usu_nombres'].' '.$row['usu_apellidos'];?></div>
                                <article class="activity-line-item box-typical">
                                    <div class="activity-line-action-list">
                                        <section class="activity-line-action">
                                            <div class="time"><?php echo date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");?></div>
                                            <div class="cont">
                                                <div class="cont-in">
                                                    <p>
                                                        <?php echo $row["observacion"];?>
                                                    </p>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </article>
            <?php
                        }
                    }
            }
        break;

        case "listarobservaciones_generales":

            $tipo = $_POST["tipo"] ?? NULL;
            $consecutivo = $_POST["consecutivo"] ?? NULL;

            if($tipo && $consecutivo){            

                if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                    $novedades_frigo = new Novedades_Frigo();
                    $datos=$novedades_frigo->listar_observaciones($_POST["consecutivo"] ); 

                    if(empty($datos)){
                        echo "Sin Observaciones";
                    }else{
                
                        foreach($datos as $row){
                            ?>
                            <div class="activity-line-item-user-name"><?php echo $row['usu_nombres'].' '.$row['usu_apellidos'];?></div>
                                <article class="activity-line-item box-typical">
                                    <div class="activity-line-action-list">
                                        <section class="activity-line-action">
                                            <div class="time"><?php echo date_format($row["fecha_creacion"],"Y-m-d H:i:s");?></div>
                                            <div class="cont">
                                                <div class="cont-in">
                                                    <p>
                                                        <?php echo $row["observacion"];?>
                                                    </p>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </article>
                            <?php
                        }
                    }                
                    
                }else{
                    
                    $datos=$novedades->listar_observaciones($_POST["consecutivo"] );

                    if(empty($datos)){
                        echo "Sin Observaciones";
                    }else{
                
                            foreach($datos as $row){
                                ?>
                                <div class="activity-line-item-user-name"><?php echo $row['usu_nombres'].' '.$row['usu_apellidos'];?></div>
                                    <article class="activity-line-item box-typical">
                                        <div class="activity-line-action-list">
                                            <section class="activity-line-action">
                                                <div class="time"><?php echo date_format($row["fecha_creacion"],"Y-m-d H:i:s");?></div>
                                                <div class="cont">
                                                    <div class="cont-in">
                                                        <p>
                                                            <?php echo $row["observacion"];?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </section>
                                        </div>
                                    </article>
                <?php
                            }
                    }
                }
            }
        break;

        case "insert_tmp":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $novedades_frigo->insert_doc_tmp($_POST["tipo"],$_POST["Numero_documento"]);

            }else{

                $novedades->insert_doc_tmp($_POST["tipo"],$_POST["Numero_documento"]);
            }
           
        break;

        case "insert_doc":

           
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $novedades_frigo->insert_doc($_POST["tipo"],$_POST["Numero_documento"], $_POST["usu_id"]);

            }else{ 

                $novedades->insert_doc($_POST["tipo"],$_POST["Numero_documento"], $_POST["usu_id"]);
            }
            
        break;

        case "consultar_doc":

           
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $novedades_frigo->consultar_doc($_POST["tipo"],$_POST["Numero_documento"]);

            }else{ 

                $novedades->consultar_doc($_POST["tipo"],$_POST["Numero_documento"]);
            }
            
        break;

        case "consultar_doc1":

           
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->consultar_doc1($_POST["Numero_documento"]);
                if(empty($datos)){
                    echo json_encode($datos);
                }else{
                    foreach($datos as $row){
                        $sub_array = array();
                        $sub_array =  $row["TipoDoctos"].": ".$row["prefijo"]."-".$row["Numero_documento"]." Con la novedad # ".$row["notas"];  
                        $data[] = $sub_array;
                    }
                    echo json_encode($data);
                }

            }else{ 
                $datos=$novedades->consultar_doc1($_POST["Numero_documento"]);
                if(empty($datos)){
                    echo json_encode($datos);
                }else{
                    foreach($datos as $row){
                        $sub_array = array();
                        $sub_array =  $row["TipoDoctos"].": ".$row["prefijo"]."-".$row["Numero_documento"]." Con la novedad # ".$row["notas"];
                        $data[] = $sub_array;
                    }
                    echo json_encode($data);
                }
            }
            
        break;

        case "consultar_time_doc":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){
                
                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->consultar_time_doc($_POST["tipo"], $_POST["Numero_documento"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["tipo"] = $row["tipo"];
                        $output["Numero_documento"] = $row["Numero_documento"];
                    }
                    echo json_encode($output);
                }
            }else{

                $datos=$novedades->consultar_time_doc($_POST["tipo"], $_POST["Numero_documento"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["tipo"] = $row["tipo"];
                        $output["Numero_documento"] = $row["Numero_documento"];
                    
                    }
                    echo json_encode($output);
                }

            }
           
        break;

        case "validar_tercero_bloqueado":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){
                
                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->get_tercero_bloqueado($_POST["tipo"], $_POST["Numero_documento"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["nit_cedula"] = $row["nit_cedula"];
                        $output["nombre"] = $row["nombre"];
                        $output["cliente"] = $row["Cliente"];
                        $output["bloqueo"] = $row["bloqueo"];
                    
                    }
                    echo json_encode($output);
                }
            }else{

                $datos=$novedades->get_tercero_bloqueado($_POST["tipo"], $_POST["Numero_documento"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["nit_cedula"] = $row["nit_cedula"];
                        $output["nombre"] = $row["nombre"];
                        $output["cliente"] = $row["Cliente"];
                        $output["bloqueo"] = $row["bloqueo"];
                    
                    }
                    echo json_encode($output);
                }

            }
           
        break;

        case "consecutivo":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){
                
                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->get_consecutivo($_POST["tipo"], $_POST["Numero_documento"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["consecutivo"] = $row["consecutivo"];
                        $output["tipo"] = $row["tipo"];
                    
                    }
                    echo json_encode($output);
                }
            }else{

                $datos=$novedades->get_consecutivo($_POST["tipo"], $_POST["Numero_documento"]);  
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["consecutivo"] = $row["consecutivo"];
                        $output["tipo"] = $row["tipo"];
                    
                    }
                    echo json_encode($output);
                }

            }
           
        break;

        case "update_novedades":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
          
                if(empty($_POST["observacion1"])){
                    $novedades_frigo->update_novedades($_POST["nvd_id"],$_POST["fac_id"],$_POST["tipo"],$_POST["consecutivo"],$_POST["nvd_producto_id"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"], $_POST["valor_cambiar"], $_POST["cantidad_cambiar"], $_POST["otra_novedad"] );                    
                }else{  
                               
                    $novedades_frigo->update_novedades($_POST["nvd_id"],$_POST["fac_id"],$_POST["tipo"],$_POST["consecutivo"],$_POST["nvd_producto_id"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"], $_POST["valor_cambiar"], $_POST["cantidad_cambiar"], $_POST["otra_novedad"] );                    
                    $novedades_frigo->update_novedades_detalle($_POST["nvd_id"],$_POST["consecutivo"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"]);
                    $novedades_frigo->update_observacion($_POST["nvd_id"], $_POST["observacion1"]);
                }
            }else{

                if(empty($_POST["observacion1"])){
                    $novedades->update_novedades($_POST["nvd_id"],$_POST["fac_id"],$_POST["tipo"],$_POST["consecutivo"],$_POST["nvd_producto_id"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"], $_POST["valor_cambiar"], $_POST["cantidad_cambiar"], $_POST["otra_novedad"], $_POST["devolucion"] );                    
                }else{                
                    $novedades->update_novedades($_POST["nvd_id"],$_POST["fac_id"],$_POST["tipo"],$_POST["consecutivo"],$_POST["nvd_producto_id"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"], $_POST["valor_cambiar"], $_POST["cantidad_cambiar"], $_POST["otra_novedad"], $_POST["devolucion"] );
                    $novedades->update_novedades_detalle($_POST["nvd_id"], $_POST["consecutivo"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"]);
                    $novedades->update_observacion($_POST["nvd_id"], $_POST["observacion1"]);
                }
            }
           
        break;

        case "update_novedadesp":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
          
                if(empty($_POST["observacion1"])){
                    $novedades_frigo->update_novedades($_POST["nvd_id"],$_POST["fac_id"],$_POST["tipo"],$_POST["consecutivo"],$_POST["nvd_producto_id"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"], $_POST["valor_cambiar"], $_POST["cantidad_cambiar"], $_POST["otra_novedad"] );                    
                }else{  
                               
                    $novedades_frigo->update_novedades($_POST["nvd_id"],$_POST["fac_id"],$_POST["tipo"],$_POST["consecutivo"],$_POST["nvd_producto_id"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"], $_POST["valor_cambiar"], $_POST["cantidad_cambiar"], $_POST["otra_novedad"] );                    
                    $novedades_frigo->update_novedades_detalle($_POST["nvd_id"],$_POST["consecutivo"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"]);
                    $novedades_frigo->update_observacion($_POST["nvd_id"], $_POST["observacion1"]);
                }
            }else{

                $novedades->update_novedadesp($_POST["fac_id"],$_POST["tipo"],$_POST["consecutivo"],$_POST["nvd_producto_id"],$_POST["nvd_cantidad_facturada"], $_POST["valor_uni"], 
                $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_afectada"], $_POST["novedad2"], $_POST["concepto2"], $_POST["cantidad_afectada2"], $_POST["cantidad_afectada_total"], $_POST["observacion1"] );

                $novedades->update_novedades_detalle($_POST["nvd_id"], $_POST["consecutivo"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"]);
                //$novedades->update_observacion($_POST["nvd_id"], $_POST["observacion1"]);
                
            }


           
        break;

        case "guardar_doc":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();                 
                $novedades_frigo->update_novedades_doc($_POST["usu_id"], $_POST["consecutivo"], $_POST["observacion"], $_POST["DescuentoOrdenVenta"]);

            }else{

                $novedades->update_novedades_doc($_POST["usu_id"], $_POST["consecutivo"], $_POST["observacion"], $_POST["DescuentoOrdenVenta"]);

            }
           
        break;

        case "aprobar_doc":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                 
                $novedades_frigo->aprobar_novedades_doc($_POST["consecutivo"], $_POST["observacion"]);
                $novedades_frigo->aprobar_novedades_docdetalle($_POST["consecutivo"], $_POST["observacion"]);
            }else{
                 
                $novedades->aprobar_novedades_doc($_POST["consecutivo"], $_POST["observacion"]);
                $novedades->aprobar_novedades_docdetalle($_POST["consecutivo"], $_POST["observacion"]);
            }
           
        break;

        case "rechazar_doc":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                 
                //$novedades_frigo->rechazar_novedades_doc($_POST["consecutivo"], $_POST["observacion"], $_POST["usuario"]);
                $novedades_frigo->rechazar_novedades_doc($_POST["consecutivo"], $_POST["usuario"]);
                $novedades_frigo->rechazar_novedades_docdetalle($_POST["consecutivo"]);
            }else{
                 
                //$novedades->rechazar_novedades_doc($_POST["consecutivo"], $_POST["observacion"], $_POST["usuario"]);
                $novedades->rechazar_novedades_doc($_POST["consecutivo"], $_POST["usuario"]);
                $novedades->rechazar_novedades_docdetalle($_POST["consecutivo"]);
            }

        break;

        case "anular_doc":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                
                $novedades_frigo->anular_novedades_doc($_POST["consecutivo"], $_POST["observacion"]);
                $novedades_frigo->anular_novedades_docdetalle($_POST["consecutivo"]);
            }else{                 
                $novedades->anular_novedades_doc($_POST["consecutivo"], $_POST["observacion"]);
                $novedades->anular_novedades_docdetalle($_POST["consecutivo"]);
            }
           
        break;

        case "auditar_doc":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                 
                $novedades_frigo->auditar_novedades_doc($_POST["consecutivo"], $_POST["observacion"]);
                $novedades_frigo->auditar_novedades_docdetalle($_POST["consecutivo"]);
            }else{                       
                $novedades->auditar_novedades_doc($_POST["consecutivo"], $_POST["observacion"]);
                $novedades->auditar_novedades_docdetalle($_POST["consecutivo"]);
            }
           
        break;

        case "rechazar_novedades":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                 
                $novedades_frigo->rechazar_novedades($_POST["nvd_id"], $_POST["observacion1"]);
                $novedades_frigo->rechazar_novedades_detalle($_POST["consecutivo"], $_POST["nvd_id"], $_POST["nvd_producto_id"],  $_POST["observacion1"], $_POST["usu_id"]);
            }else{    
                 
                $novedades->rechazar_novedades($_POST["nvd_id"], $_POST["observacion1"]);
                $novedades->rechazar_novedades_detalle($_POST["consecutivo"], $_POST["nvd_id"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"]);
            }
        break;

        case "aprobar_novedades":
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                 
                $novedades_frigo->aprobar_novedades($_POST["consecutivo"], $_POST["nvd_id"], $_POST["observacion1"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"]);
                $novedades_frigo->aprobar_novedades_detalle($_POST["consecutivo"], $_POST["nvd_id"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"]);
            }else{                
                $novedades->aprobar_novedades($_POST["consecutivo"], $_POST["nvd_id"], $_POST["observacion1"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"]);
                $novedades->aprobar_novedades_detalle($_POST["consecutivo"], $_POST["nvd_id"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"]);
            }
        break;

        /** Se crea esta funcion para el supervisor cedi para el tipo de novedad Devolucion PPC, por producto  si pone el 
         * numero de orden  estado pasa a "Transformacion" sino pasa a "Ingresado"
        **/
        case "aprobar_novedades1":
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                 
                $novedades_frigo->aprobar_novedades1($_POST["consecutivo"], $_POST["nvd_id"], $_POST["observacion1"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"], $_POST["orden"], $_POST["transformacion"]);
                $novedades_frigo->aprobar_novedades_detalle1($_POST["consecutivo"], $_POST["nvd_id"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"], $_POST["orden"]);
            }else{
                
                if($_POST["tipo"] == '1352') {
                    $novedades->aprobar_novedades1($_POST["consecutivo"], $_POST["nvd_id"], $_POST["observacion1"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"], $_POST["orden"], $_POST["transformacion"]);
                    $novedades->aprobar_novedades_detalle1($_POST["consecutivo"], $_POST["nvd_id"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"], $_POST["orden"]);
                } else {
                    $novedades->aprobar_novedades($_POST["consecutivo"], $_POST["nvd_id"], $_POST["observacion1"], $_POST["novedad"], $_POST["concepto"], $_POST["cantidad_recibir"], $_POST["cantidad_afectada"]);
                    $novedades->aprobar_novedades_detalle($_POST["consecutivo"], $_POST["nvd_id"], $_POST["nvd_producto_id"], $_POST["observacion1"], $_POST["usu_id"]);
                }
            }
        break;

        case "aprobado":
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $novedades_frigo->aprobado($_POST["consecutivo"]);

            }else{                              
                $novedades->aprobado($_POST["consecutivo"]);
            }
        break;

        case "aprobado2":
            
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->aprobado2($_POST["consecutivo"]);
                //$data= Array();
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array = $row["tnv_id"];                
                    $data[] = $sub_array;
                }
                echo json_encode($data);
            }else{
                $datos=$novedades->aprobado2($_POST["consecutivo"]);
                //$data= Array();
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array = $row["tnv_id"];                
                    $data[] = $sub_array;
                }
                echo json_encode($data);
            }
        break;

        case "validar_rechazo_producto":
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                $novedades_frigo->rechazo_producto($_POST["consecutivo"]);

            }else{                              
                $novedades->rechazo_producto($_POST["consecutivo"]);
            }
        break;

        case "validar_doc":
            
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){
                $novedades_frigo = new Novedades_Frigo();
                $datos=$novedades_frigo->validar_doc($_POST["consecutivo"]);
                if(empty($datos)){
                    echo json_encode($datos);
                }else{
                    foreach($datos as $row){
                        $sub_array = array();
                        $sub_array =  $row["TipoDoctos"].": ".$row["prefijo"]."-".$row["Numero_documento"];  
                        $data[] = $sub_array;
                    }
                    echo json_encode($data);
                }
            }else{
                $datos=$novedades->validar_doc($_POST["consecutivo"]);
                if(empty($datos)){
                    echo json_encode($datos);
                }else{
                    foreach($datos as $row){
                        $sub_array = array();
                        $sub_array =  $row["TipoDoctos"].": ".$row["prefijo"]."-".$row["Numero_documento"];               
                        $data[] = $sub_array;
                    }
                    echo json_encode($data);
                }
            }
        break;

        /*** DEVOLUCION ***/
        case "guardar_devolucion":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                 
                //$novedades_frigo->guardar_devolucion($_POST["consecutivo"], $_POST["observacion"], $_POST["usuario"]);
                $novedades_frigo->guardar_devolucion($_POST["consecutivo"], $_SESSION["usu_id"]);
            }else{
                 
                //$novedades->guardar_devolucion($_POST["consecutivo"], $_POST["observacion"], $_POST["usuario"]);
                $novedades->guardar_devolucion($_POST["consecutivo"], $_SESSION["usu_id"]);
            }

        break;
        /*** ***/

        case "aprobado_devolucion": 
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();           
                $novedades_frigo->aprobado_devolucion($_POST["consecutivo"], $_SESSION["usu_id"]);
            }else{
                $novedades->aprobado_devolucion($_POST["consecutivo"], $_SESSION["usu_id"]);
            }
        break;

        case "aprobado_merma":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){
                $novedades_frigo = new Novedades_Frigo();           
                $novedades_frigo->aprobado_merma($_POST["consecutivo"], $_SESSION["usu_id"]);
            }else{
                $novedades->aprobado_merma($_POST["consecutivo"], $_SESSION["usu_id"]);        
            }
            
        break;

        case "aprobado_nc":
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();           
                $novedades_frigo->aprobado_nc($_POST["consecutivo"], $_SESSION["usu_id"]);        
            }else{
                $novedades->aprobado_nc($_POST["consecutivo"], $_SESSION["usu_id"]);        
            }          
            
        break;

        case "aprobado_nd":
            
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();           
                $novedades_frigo->aprobado_nd($_POST["consecutivo"], $_SESSION["usu_id"]);        
            }else{
                $novedades->aprobado_nd($_POST["consecutivo"], $_SESSION["usu_id"]);
            }
        break;

        case "tecnocarnes":
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

            $novedades_frigo = new Novedades_Frigo();
            $datos=$novedades_frigo->get_tecnocarnes($_POST["consecutivo"]);
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                /*$sub_array['consecutivo'] = $row['consecutivo'];
                $sub_array['novedad'] = $row['tnv_descripcion'];*/
                $sub_array[] = $row["TipoDoctos"].": ".$row["prefijo"]."-".$row["tecnocarnes"]."\n";         
               
                $data[] = $sub_array;
            }
            echo json_encode($data);

            }else{

                $datos=$novedades->get_tecnocarnes($_POST["consecutivo"]);
                $data= Array();
                foreach($datos as $row){
                    $sub_array = array();
                    /*$sub_array['consecutivo'] = $row['consecutivo'];
                    $sub_array['novedad'] = $row['tnv_descripcion'];*/
                    $sub_array[] = $row["TipoDoctos"].": ".$row["prefijo"]."-".$row["tecnocarnes"]."\n";         
                
                    $data[] = $sub_array;
                }
                echo json_encode($data);
        }
        break;

        case "tecnocarnes1":
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

            $novedades_frigo = new Novedades_Frigo();
            $datos=$novedades_frigo->get_tecnocarnes_dev($_POST["consecutivo"]);
            if(is_array($datos)==true and count($datos)>0){
                foreach($datos as $row)
                {
                    $output["tipo2"] = $row["tipo2"];
                    $output["tecnocarnes"] = $row["tecnocarnes"];
                
                }
                echo json_encode($output);
            }

            }else{

                $datos=$novedades->get_tecnocarnes_dev($_POST["consecutivo"]);
                if(is_array($datos)==true and count($datos)>0){
                    foreach($datos as $row)
                    {
                        $output["tipo2"] = $row["tipo2"];
                        $output["tecnocarnes"] = $row["tecnocarnes"];
                    
                    }
                    echo json_encode($output);
                }
            }            
            
        break;

        case "actualizar_inventario":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){
                $novedades_frigo = new Novedades_Frigo();           
                $novedades_frigo->update_inventario($_POST["tipo2"],$_POST["numero"]);
            }else{ 
                $novedades->update_inventario($_POST["tipo2"],$_POST["numero"]);      
            }

        break;

        case "actualizar_estado":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){
                $novedades_frigo = new Novedades_Frigo();           
                //$novedades_frigo->update_aprobado($_POST["consecutivo"], $_POST["observacion"], $_POST["usuario"]); //Se comenta por orden de jenny Cedi
                $novedades_frigo->update_aprobado($_POST["consecutivo"], $_POST["usuario"]);
                $novedades_frigo->update_aprobado_detalle($_POST["consecutivo"]);
            }else{ 
                //$novedades->update_aprobado($_POST["consecutivo"], $_POST["observacion"], $_POST["usuario"]); //Se comenta por orden de jenny Cedi
                $novedades->update_aprobado($_POST["consecutivo"], $_POST["usuario"]);
                $novedades->update_aprobado_detalle($_POST["consecutivo"]);            
            }

        break;

        case "listar_novedades_frigo":
           
            $novedades_frigo = new Novedades_Frigo();  
            $datos=$novedades_frigo->get_novedades_consecutivo($_POST["consecutivo"]);
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["nvd_producto_id"];
                $sub_array[] = $row["Producto"];
                $sub_array[] = round($row["nvd_cantidad_facturada"],2);
                $sub_array[] = round($row["nvd_cantidad_afectada"],2);
                $sub_array[] = round($row["nvd_cantidad_recibir"],2);
                $sub_array[] = round(($row["nvd_cantidad_afectada"]/$row["nvd_cantidad_facturada"])*100,2);
                $sub_array[] = round($row["cantidad_cambiar"],2);
                $sub_array[] = round($row["valor_uni"],2);
                $sub_array[] = round($row["valor_cambiar"],2);
                $sub_array[] = number_format($row["valor_cambiar"] * $row["cantidad_cambiar"] ,2);
                $sub_array[] = $row["tnv_descripcion"];
                $sub_array[] = $row["con_descripcion"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["observacion"];

                if ($_SESSION["rol_id"]==1 || $_SESSION["rol_id"]==2 || $_SESSION["rol_id"]==3 || $_SESSION["rol_id"]==7 || $_SESSION["rol_id"]==9  ){

                    if ($row["est"] !== "ANULADO" && $row["est"] !=="APROBADO" ){
                        
                        $sub_array[] = '<button type="button" onClick="editar('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_id"].', '.$row["tipo"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                    }else{
                        $sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_id"].', '.$row["tipo"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                    }

                }else{
                    $sub_array[] = '<button type="button" onClick="ver('.$_POST["consecutivo"].', '.$row["nvd_id"].', '.$_POST["tipo"].');"  id="'.$_POST["consecutivo"].','.$row["nvd_id"].', '.$row["tipo"].'" class="btn btn-inline btn-primary btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                }
                
            
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_doc_frigo":
            $novedades_frigo = new Novedades_Frigo();  
            $datos=$novedades_frigo->get_novedades();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["consecutivo"];
                $sub_array[] = $row["TipoDoctos"];
                $sub_array[] = $row["fac_id"];
                $sub_array[] = $row["cliente"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["usu_usuario"];
                $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                $sub_array[] = $row["Novedades"];
                $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
            
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_doc_pendiente_frigo":
            $novedades_frigo = new Novedades_Frigo();  
            $datos=$novedades_frigo->get_novedades_pendiente();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "listar_doc_pendiente_cedi_frigo":

            $novedades_frigo = new Novedades_Frigo();  
            $datos=$novedades_frigo->get_novedades_pendiente_cedi();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "listar_dev_pendiente_cedi_frigo":

            $novedades_frigo = new Novedades_Frigo();  
            $datos=$novedades_frigo->get_dev_pendiente_cedi();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "listar_dev_pendiente_supervisorCedi_frigo":
            $datos=$novedades->get_dev_pendiente_supervisorCedi();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "listar_doc_pendiente_mercadeo_frigo":

            $novedades_frigo = new Novedades_Frigo();  
            $datos=$novedades_frigo->get_novedades_pendiente_mercadeo();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "listar_doc_cedi_frigo":
            $novedades_frigo = new Novedades_Frigo();  
            $datos=$novedades_frigo->get_novedades_cedi();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "listar_doc_mercadeo_frigo":
            $novedades_frigo = new Novedades_Frigo();  
            $datos=$novedades_frigo->get_novedades_mercadeo();
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "listar_novedades_x_usu_frigo":

            $novedades_frigo = new Novedades_Frigo();  
            $datos=$novedades_frigo->get_novedades_x_usu($_POST["usu_id"]);
            $data= Array();
            if(empty($datos)){

            }else{
                foreach($datos as $row){
                    $sub_array = array();
                    $sub_array[] = $row["consecutivo"];
                    $sub_array[] = $row["TipoDoctos"];
                    $sub_array[] = $row["fac_id"];
                    $sub_array[] = $row["cliente"];
                    $sub_array[] = $row["estado"];
                    $sub_array[] = $row["usu_usuario"];
                    $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                    $sub_array[] = $row["Novedades"];
                    $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
                
                    $data[] = $sub_array;
                }
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "listar_novedades_logistica_frigo":

            $novedades_frigo = new Novedades_Frigo(); 
            $datos=$novedades_frigo->get_novedades_logistica();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["consecutivo"];
                $sub_array[] = $row["TipoDoctos"];
                $sub_array[] = $row["fac_id"];
                $sub_array[] = $row["cliente"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["usu_usuario"];
                $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                $sub_array[] = $row["Novedades"];
                $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
            
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "listar_novedades_auditoria_frigo":
            $novedades_frigo = new Novedades_Frigo(); 
            $datos=$novedades_frigo->get_novedades_auditoria();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["consecutivo"];
                $sub_array[] = $row["TipoDoctos"];
                $sub_array[] = $row["fac_id"];
                $sub_array[] = $row["cliente"];
                $sub_array[] = $row["estado"];
                $sub_array[] = $row["usu_usuario"];
                $sub_array[] = date_format($row["nvd_fecha_creacion"],"Y-m-d H:i:s");
                $sub_array[] = $row["Novedades"];
                $sub_array[] = '<button type="button" onClick="ver('.$row["consecutivo"].','.$row["tipo"].' );"  id="'.$row["consecutivo"].', '.$row["tipo"].'" class="btn btn-inline btn-info btn-sm ladda-button"><i class="fa fa-eye"></i></button>';
            
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);

        break;

        case "dev_total":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){

                $novedades_frigo = new Novedades_Frigo();
                 
                $novedades_frigo->dev_total($_POST["consecutivo"], $_POST["observacion"]);
                $novedades_frigo->detalle_dev_total($_POST["consecutivo"], $_POST["concepto2"], $_POST["observacion2"]);
            }else{                       
                $novedades->dev_total($_POST["consecutivo"], $_POST["observacion"]);
                $novedades->detalle_dev_total($_POST["consecutivo"], $_POST["concepto2"], $_POST["observacion2"]);
            }
           
        break;

        case "consultarDetalle":
            
            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){
                $novedades_frigo = new Novedades_Frigo();
                $datos = $novedades_frigo->get_detalle($_POST["consecutivo"], $_POST["tipo"]);  
            } else {
                $datos = $novedades->get_detalle($_POST["consecutivo"], $_POST["tipo"]);
            }

            if(is_array($datos) && count($datos) > 0){
                echo json_encode($datos); // devuelve todo el array
            } else {
                echo json_encode([]); // vacío
            }

        break;

        /*case "peso_cedi_novedades":

            if($_POST["tipo"] == '119' || $_POST["tipo"] == '400'){                
                $novedades_frigo = new Novedades_Frigo();
                $novedades_frigo->peso_cedi_novedades($_POST["nvd_id"], $_POST["peso_cedi"]);
            }else{ 
                var_dump($_POST["nvd_id"], $_POST["peso_cedi"]);
                $novedades->peso_cedi_novedades($_POST["nvd_id"], $_POST["peso_cedi"]);
            }

        break;*/
       
    }
?>