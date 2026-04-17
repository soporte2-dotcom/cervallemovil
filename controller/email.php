<?php
    /* llamada a las clases necesarias */
    require_once("../config/conexionserver.php");
    require_once("../models/Email.php");
    $email = new Email();

    /* opciones del controlador */
    switch ($_GET["op"]) {
        /*  enviar Novedad con el consecutivo */
        case "novedad_nueva":

            if($_POST["tipo"] == '119'){
                $email->novedad_nueva_frigo($_POST["consecutivo"]);
                
            }else{
                $email->novedad_nueva($_POST["consecutivo"]);
                //$email->novedad_nueva_cliente($_POST["consecutivo"]);
            }

        break;

        case "novedad_anulada":
            $email->novedad_anulada($_POST["consecutivo"]);
            break;

        case "novedad_producto_rechazada":
            $email->novedad_producto_rechazada($_POST["consecutivo"], $_POST["nvd_id"]);
            break;

        case "novedad_aprobada":
            $email->novedad_aprobada($_POST["consecutivo"]);
            break;
        
        case "novedad_rechazada":
            $email->novedad_rechazada($_POST["consecutivo"]);
           break;
    }
?>