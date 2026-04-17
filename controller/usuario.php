<?php
    require_once("../config/conexionserver.php");
    require_once("../models/Usuario.php");
    $usuario = new Usuario();

    switch($_GET["op"]){
        
        case "guardaryeditar":
            if(empty($_POST["usu_id"])){       
                $usuario->insert_usuario($_POST["usu_usuario"],$_POST["usu_nombres"],$_POST["usu_apellidos"],$_POST["usu_contrasena"],$_POST["usu_correo"],$_POST["rol"]);     
                $usuarioFrigo = new UsuarioFrigo();
                $usuarioFrigo->insert_usuario($_POST["usu_usuario"],$_POST["usu_nombres"],$_POST["usu_apellidos"],$_POST["usu_contrasena"],$_POST["usu_correo"],$_POST["rol"]);
            }
            else {
                $usuario->update_usuario($_POST["usu_id"],$_POST["usu_usuario"],$_POST["usu_nombres"],$_POST["usu_apellidos"],$_POST["usu_contrasena"],$_POST["usu_correo"],$_POST["rol"]);
                $usuarioFrigo = new UsuarioFrigo();
                $usuarioFrigo->update_usuario($_POST["usu_id"],$_POST["usu_usuario"],$_POST["usu_nombres"],$_POST["usu_apellidos"],$_POST["usu_contrasena"],$_POST["usu_correo"],$_POST["rol"]);
            }
        break;

        case "combo":
            $datos = $usuario->get_usuario();
            $html = "";
            if(is_array($datos)==true and count($datos)>0){
                foreach($datos as $row)
                {
                    $html.= "<option value='".$row['usu_id']."'>".$row['usu_nombres']." ".$row['usu_apellidos']."</option>";
                }
                echo $html;
            }
        break;

        case "combo_rol":
            $datos = $usuario->get_rol();
            $html = "";
            if(is_array($datos)==true and count($datos)>0){
                foreach($datos as $row)
                {
                    $html.= "<option value='".$row['rol_id']."'>" .$row['rol_descripcion']. " </option>";
                }
                echo $html;
            }
        break;

        case "lista":
            $datos = $tercero->get_lista();
            $html = "";
            if (is_array($datos) == true and count($datos) > 0) {
                $html .= "<option value='' disabled selected>Seleccione...</option>";
                foreach ($datos as $row) {
                    $html .= "<option value='" . $row['IdLista'] . "'> " . $row['Lista'] . " </option>";
                }
                echo $html;
            }
        break;

        case "listar":
            $datos=$usuario->get_usuario();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["usu_id"];
                $sub_array[] = $row["usu_usuario"];
                $sub_array[] = $row["usu_nombres"];
                $sub_array[] = $row["usu_apellidos"];
                $sub_array[] = $row["usu_correo"];
                $sub_array[] = $row["rol_descripcion"];
                $sub_array[] = date_format($row["usu_fecha_creacion"],"Y-m-d");  
                $sub_array[] = '<button type="button" onClick="editar('.$row["usu_id"].');"  id="'.$row["usu_id"].'" class="btn btn-inline btn-warning btn-sm ladda-button"><i class="fa fa-edit"></i></button>';
                $sub_array[] = '<button type="button" onClick="eliminar('.$row["usu_id"].');"  id="'.$row["usu_id"].'" class="btn btn-inline btn-danger btn-sm ladda-button"><i class="fa fa-trash"></i></button>';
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
            $usuario->delete_usuario($_POST["usu_id"]);
            $usuarioFrigo = new UsuarioFrigo();
            $usuarioFrigo->delete_usuario($_POST["usu_id"]);
        break;

        case "mostrar":
            $datos=$usuario->get_usuario_x_id($_POST["usu_id"]);  
            if(is_array($datos)==true and count($datos)>0){
                foreach($datos as $row)
                {
                    $output["usu_id"] = $row["usu_id"];
                    $output["usu_usuario"] = $row["usu_usuario"];
                    $output["usu_nombres"] = $row["usu_nombres"];
                    $output["usu_apellidos"] = $row["usu_apellidos"];
                    $output["usu_correo"] = $row["usu_correo"];
                    $output["usu_contrasena"] = $row["usu_contrasena"];
                    $output["rol_id"] = $row["rol_id"];
                    
                }
                echo json_encode($output);
            }   
        break;
        
    }
?>