<?php
    require_once("../config/conexionserver.php");
    require_once("../models/mdlnovedad.php");
    $novedad = new Novedad();

    switch($_GET["op"]){
        
        case "guardaryeditar":
            if(empty($_POST["tnv_id"])){       
                $novedad->insert_novedad($_POST["tnv_descripcion"]);     
            }
            else {
                $novedad->update_novedad($_POST["tnv_id"],$_POST["tnv_descripcion"]);
            }
        break;

        case "combo":
            $datos = $novedad->get_novedad();
            $html = "";
            if(is_array($datos)==true and count($datos)>0){
                $html .= "<option value='' disabled selected>Seleccione...</option>";
                foreach($datos as $row)
                {
                    $html.= "<option value='".$row['tnv_id']."'>".$row['tnv_descripcion']."</option>";
                }
                echo $html;
            }
        break;

        case "listar":
            $datos=$novedad->get_novedad();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["tnv_id"];
                $sub_array[] = $row["tnv_descripcion"];
                $sub_array[] = date_format($row["tnv_fecha_creacion"],"Y-m-d H:i:s");  
                $sub_array[] = '<button type="button" onClick="editar('.$row["tnv_id"].');"  id="'.$row["tnv_id"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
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
            $novedad->delete_novedad($_POST["tnv_id"]);
        break;

        case "mostrar";
            $datos=$novedad->get_novedad_x_id($_POST["tnv_id"]);  
            if(is_array($datos)==true and count($datos)>0){
                foreach($datos as $row)
                {
                    $output["tnv_id"] = $row["tnv_id"];
                    $output["tnv_descripcion"] = $row["tnv_descripcion"];  
                }
                echo json_encode($output);
            }   
        break;
        
    }
?>