<?php
    require_once("../config/conexionserver.php");
    require_once("../models/mdlconcepto.php");
    $concepto = new Concepto();

    switch($_GET["op"]){
        
        case "guardaryeditar":
            if(empty($_POST["con_id"])){       
                $concepto->insert_concepto($_POST["con_descripcion"]);     
            }
            else {
                $concepto->update_concepto($_POST["con_id"],$_POST["con_descripcion"]);
            }
        break;

        case "combo":
            $datos = $concepto->get_concepto();
            $html="";
            if(is_array($datos)==true and count($datos)>0){
                $html .= "<option value='' disabled selected>Seleccione...</option>";
                foreach($datos as $row)
                {
                    $html.= "<option value='".$row['con_id']."'>".$row['con_descripcion']."</option>";
                }
                echo $html;
            }
        break;

        case "combo1":
            $datos = $concepto->get_concepto_X_novedad($_POST["idnovedad"]);
            if(is_array($datos)==true and count($datos)>0){
                $html .= "<option value='' disabled selected>Seleccione...</option>";
                foreach($datos as $row)
                {
                    $html.= "<option value='".$row['con_id']."'>".$row['con_descripcion']."</option>";
                }
                echo $html;
            }
        break;

        case "listar":
            $datos=$concepto->get_concepto();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["con_id"];
                $sub_array[] = $row["con_descripcion"];
                $sub_array[] = date_format($row["con_fecha_creacion"],"Y-m-d H:i:s");  
                $sub_array[] = '<button type="button" onClick="editar('.$row["con_id"].');"  id="'.$row["con_id"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "eliminar":
            $concepto->delete_concepto($_POST["con_id"]);
        break;

        case "mostrar";
            $datos=$concepto->get_concepto_x_id($_POST["con_id"]);  
            if(is_array($datos)==true and count($datos)>0){
                foreach($datos as $row)
                {
                    $output["con_id"] = $row["con_id"];
                    $output["con_descripcion"] = $row["con_descripcion"];
                    $output["tnv_id"] = $row["tnv_id"];  
                }
                echo json_encode($output);
            }   
        break;

        case "guardaryeditar_con_nov":
            if(empty($_POST["id"])){       
                $concepto->insert_concepto_X_novedad($_POST["con_id"],$_POST["tnv_id"]);     
            }
            else {
                $concepto->update_concepto_X_novedad($_POST["id"],$_POST["con_id"],$_POST["tnv_id"]);
            }
        break;

        case "listar_concepto_X_novedad":
            $datos=$concepto->get_concepto_novedad();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["con_descripcion"];
                $sub_array[] = $row["tnv_descripcion"];
                $sub_array[] = date_format($row["con_fecha_creacion"],"Y-m-d H:i:s");  
                $sub_array[] = '<button type="button" onClick="editar('.$row["id"].');"  id="'.$row["id"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
        break;

        case "mostrar_concepto_X_novedad";
            $datos=$concepto->get_concepto_novedad_x_id($_POST["id"]);  
            if(is_array($datos)==true and count($datos)>0){
                foreach($datos as $row)
                {
                    $output["id"] = $row["id"];
                    $output["con_id"] = $row["con_id"];
                    $output["con_descripcion"] = $row["con_descripcion"];
                    $output["tnv_id"] = $row["tnv_id"];  
                    $output["tnv_descripcion"] = $row["tnv_descripcion"];  
                }
                echo json_encode($output);
            }   
        break;
        
    }
?>