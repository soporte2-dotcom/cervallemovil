<?php
/* librerias necesarias para que el proyecto pueda enviar emails */
require('class.phpmailer.php');
include("class.smtp.php");

/* llamada de las clases necesarias que se usaran en el envio del mail */
require_once("../config/conexionserver.php");
require_once("../models/mdlnovedades.php");

class Email extends PHPMailer{

    //variable que contiene el correo del destinatario
    protected $gCorreo = 'ticketscervalle@gmail.com';
    protected $gContrasena = 'pagqetqwlrnccdna';
    //variable que contiene la contraseña del destinatario

    // Array de correos bloqueados
    private $correos_bloqueados = [
        'conductor@cervalle.com',
        'conductor1@cervalle.com'
    ];

    /**
     * Valida si un correo está en la lista de bloqueados
     * @param string $email Correo a validar
     * @return bool True si el correo NO está bloqueado, False si está bloqueado
     */
    private function validar_correo($email) {
        if (empty($email)) {
            return false;
        }
        $email = strtolower(trim($email));
        return !in_array($email, $this->correos_bloqueados);
    }

    /**
     * Agrega un destinatario solo si no está bloqueado
     * @param string $email Correo del destinatario
     * @return bool True si se agregó, False si está bloqueado
     */
    private function addAddressSafe($email) {
        if ($this->validar_correo($email)) {
            $this->addAddress($email);
            return true;
        }
        // Log opcional para debug
        error_log("Email bloqueado: " . $email);
        return false;
    }

    public function novedad_nueva($consecutivo){
        $novedades = new Novedades();
        $datos = $novedades->get_novedades_id($consecutivo);
        foreach ($datos as $row){
            $consecutivo = $row["consecutivo"];
            $fecha_creacion = date_format($row["nvd_fecha_creacion"],"d-m-Y");            
            $prefijo = $row["Prefijo"];
            $fac_id = $row["Prefijo"]."-".$row["fac_id"];
            $cliente = $row["cliente"];
            $nombre_cli = $row["nombre"];
            $direccion = $row["direccion"];
            $estado = $row["estado"];
            $observacion = $row["observacion"];
            $usu_correo = $row["usu_correo"];
            $correo_cliente = $row["apartado_aereo"];
        }

        $datos1=$novedades->get_novedadesid($_POST["consecutivo"]);
        $listaproductos = '<table border="1" class="default" align="center">
        <tr>
        <th>Id</th>
        <th>Producto</th>
        <th>Cant Facturada</th>
        <th>Cant Afectada</th>
        <th>Cant Recibida</th>
        <th>Observacion</th>
        </tr>';

        $contador=0;
     
        foreach ($datos1 as $row){
            $contador++;
            $listaproductos .= '<tr>
                <td>'.$row["nvd_producto_id"].'</td>
                <td>'.$row["Producto"].'</td>
                <td>'.round($row["nvd_cantidad_facturada"],2).'</td>
                <td>'.round($row["nvd_cantidad_afectada"],2).'</td>
                <td>'.round($row["nvd_cantidad_recibir"],2).'</td>
                <td>'.$row["observacion"].'</td>
                </tr>';
        }

        $correo = 'cartera@cervalle.com';
        $correo1 = 'facturacionelectronica@cervalle.com';

        //Igual//
        $this->IsSMTP();
        $this->Host = 'smtp.gmail.com';
        $this->Port = 587;
        $this->SMTPAuth = true;
        $this->Username = $this->gCorreo;
        $this->Password = $this->gContrasena;
        $this->From = $this->gCorreo;
        $this->SMTPSecure = 'tls';
        $this->FromName = $this->tu_nombre = "Novedad en la entrega producto CERVALLE #".$consecutivo;
        $this->CharSet = 'UTF8';
        
        // Agregar destinatarios con validación
        $this->addAddressSafe($correo);
        $this->addAddressSafe($correo1);
        $this->addAddressSafe($correo_cliente);
        $this->addAddressSafe($usu_correo);
        
        $this->WordWrap = 50;
        $this->IsHTML(true);
        $this->Subject = "Novedad en la entrega producto CERVALLE #".$consecutivo;
        
        $cuerpo = file_get_contents('../public/NovedadNueva.html');
        $cuerpo = str_replace("xnronovedad", $consecutivo, $cuerpo);
        $cuerpo = str_replace("lblFecha", $fecha_creacion, $cuerpo);
        $cuerpo = str_replace("lblFac", $fac_id, $cuerpo);
        $cuerpo = str_replace("lblCliente", $cliente, $cuerpo);
        $cuerpo = str_replace("lblNombre", $nombre_cli, $cuerpo);
        $cuerpo = str_replace("lblDireccion", $direccion, $cuerpo);
        $cuerpo = str_replace("lblEstado", $estado, $cuerpo);
        $cuerpo = str_replace("lblObservacion", $observacion, $cuerpo);
        $cuerpo = str_replace("lblProductos", $listaproductos, $cuerpo);

        $this->Body = $cuerpo;
        $this->AltBody = strip_tags("Novedad Nueva");
        return $this->Send();
    }

    public function novedad_nueva_frigo($consecutivo){
        $novedades_frigo = new Novedades_Frigo();
        $datos = $novedades_frigo->get_novedades_id($consecutivo);
        foreach ($datos as $row){
            $consecutivo = $row["consecutivo"];
            $fecha_creacion = date_format($row["nvd_fecha_creacion"],"d-m-Y");            
            $prefijo = $row["Prefijo"];
            $fac_id = $row["Prefijo"]."-".$row["fac_id"];
            $cliente = $row["cliente"];
            $nombre_cli = $row["nombre"];
            $direccion = $row["direccion"];
            $estado = $row["estado"];
            $observacion = $row["observacion"];
            $usu_correo = $row["usu_correo"];
            $correo_cliente = $row["apartado_aereo"];
        }

        $datos1=$novedades_frigo->get_novedadesid($_POST["consecutivo"]);
        $listaproductos = '<table border="1" class="default" align="center">
        <tr>
        <th>Id</th>
        <th>Producto</th>
        <th>Cant Facturada</th>
        <th>Cant Afectada</th>
        <th>Cant Recibida</th>
        <th>Observacion</th>
        </tr>';

        $contador=0;
     
        foreach ($datos1 as $row){
            $contador++;
            $listaproductos .= '<tr>
                <td>'.$row["nvd_producto_id"].'</td>
                <td>'.$row["Producto"].'</td>
                <td>'.round($row["nvd_cantidad_facturada"],2).'</td>
                <td>'.round($row["nvd_cantidad_afectada"],2).'</td>
                <td>'.round($row["nvd_cantidad_recibir"],2).'</td>
                <td>'.$row["observacion"].'</td>
                </tr>';
        }

        $correo = 'cartera@cervalle.com';
        $correo1 = 'facturacionelectronica@cervalle.com';

        //Igual//
        $this->IsSMTP();
        $this->Host = 'smtp.gmail.com';
        $this->Port = 587;
        $this->SMTPAuth = true;
        $this->Username = $this->gCorreo;
        $this->Password = $this->gContrasena;
        $this->From = $this->gCorreo;
        $this->SMTPSecure = 'tls';
        $this->FromName = $this->tu_nombre = "Novedad en la entrega producto CERVALLE #".$consecutivo;
        $this->CharSet = 'UTF8';
        
        // Agregar destinatarios con validación
        $this->addAddressSafe($correo);
        $this->addAddressSafe($correo1);
        $this->addAddressSafe($correo_cliente);
        $this->addAddressSafe($usu_correo);
        
        $this->WordWrap = 50;
        $this->IsHTML(true);
        $this->Subject = "Novedad en la entrega producto CERVALLE #".$consecutivo;
        
        $cuerpo = file_get_contents('../public/NovedadNueva.html');
        $cuerpo = str_replace("xnronovedad", $consecutivo, $cuerpo);
        $cuerpo = str_replace("lblFecha", $fecha_creacion, $cuerpo);
        $cuerpo = str_replace("lblFac", $fac_id, $cuerpo);
        $cuerpo = str_replace("lblCliente", $cliente, $cuerpo);
        $cuerpo = str_replace("lblNombre", $nombre_cli, $cuerpo);
        $cuerpo = str_replace("lblDireccion", $direccion, $cuerpo);
        $cuerpo = str_replace("lblEstado", $estado, $cuerpo);
        $cuerpo = str_replace("lblObservacion", $observacion, $cuerpo);
        $cuerpo = str_replace("lblProductos", $listaproductos, $cuerpo);

        $this->Body = $cuerpo;
        $this->AltBody = strip_tags("Novedad Nueva");
        return $this->Send();
    }

    public function novedad_nueva_cliente($consecutivo){
        $novedades = new Novedades();
        $datos = $novedades->get_novedades_email($consecutivo);
        foreach ($datos as $row){
            $consecutivo = $row["consecutivo"];
            $fac_id = $row["fac_id"];
            $cliente = $row["cliente"];
            $estado = $row["estado"];
            $observacion = $row["observacion"];
        }

        $datos1=$novedades->get_novedades_x_id($_POST["consecutivo"]);
        $listaproductos  = ''; 
        $listaproductos .= '<table border="1">
        <tr>
        <th>Id</th>
        <th>Producto</th>
        <th>Cant Fact</th>
        <th>Cant Afectada</th>
        <th>Cant Recibida</th>
        <th>Estado</th>
        <th>Observacion</th>
        </tr>';

        $contador=0;
     
        foreach ($datos1 as $row){
            $contador++;
            $listaproductos .= '<tr>
                <td>'.$row["nvd_producto_id"].'</td>
                <td>'.$row["Producto"].'</td>
                <td>'.round($row["nvd_cantidad_facturada"],2).'</td>
                <td>'.round($row["nvd_cantidad_afectada"],2).'</td>
                <td>'.round($row["nvd_cantidad_recibir"],2).'</td>
                <td>'.$row["estado"].'</td>
                <td>'.$row["observacion"].'</td>
                </tr>';
        }

        $email = 'soporte2@cervalle.com';
        
        //Igual//
        $this->IsSMTP();
        $this->Host = 'smtp.gmail.com';
        $this->Port = 587;
        $this->SMTPAuth = true;
        $this->Username = $this->gCorreo;
        $this->Password = $this->gContrasena;
        $this->From = $this->gCorreo;
        $this->SMTPSecure = 'tls';
        $this->FromName = $this->tu_nombre = "Novedad #".$consecutivo;
        $this->CharSet = 'UTF8';
        
        $this->addAddressSafe($email);
        
        $this->WordWrap = 50;
        $this->IsHTML(true);
        $this->Subject = "Nueva Novedad #".$consecutivo;
        
        $cuerpo = file_get_contents('../public/NovedadNuevaCliente.html');
        $cuerpo = str_replace("xnronovedad", $consecutivo, $cuerpo);
        $cuerpo = str_replace("lblFac", $fac_id, $cuerpo);
        $cuerpo = str_replace("lblCliente", $cliente, $cuerpo);
        $cuerpo = str_replace("lblEstado", $estado, $cuerpo);
        $cuerpo = str_replace("lblObservacion", $observacion, $cuerpo);
        $cuerpo = str_replace("lblProductos", $listaproductos, $cuerpo);

        $this->Body = $cuerpo;
        $this->AltBody = strip_tags("Novedad Nueva");
        return $this->Send();
    }

    public function novedad_anulada($consecutivo){
        $novedades = new Novedades();
        $datos = $novedades->get_novedades_id($consecutivo);
        foreach ($datos as $row){
            $consecutivo = $row["consecutivo"];
            $fac_id = $row["fac_id"];
            $cliente = $row["cliente"];
            $estado = $row["estado"];
            $observacion = $row["observacion"];
        }

        $datos1=$novedades->get_novedades_x_id($_POST["consecutivo"]);
        $listaproductos  = 'NOVEDADES'; 
        $listaproductos .= '<table border="1">
        <tr>
        <th>Id</th>
        <th>Producto</th>
        <th>Cant Fact</th>
        <th>Cant Afectada</th>
        <th>Cant Recibida</th>
        <th>Estado</th>
        <th>Observacion</th>
        </tr>';

        $contador=0;
     
        foreach ($datos1 as $row){
            $contador++;
            $listaproductos .= '<tr>
                <td>'.$row["nvd_producto_id"].'</td>
                <td>'.$row["Producto"].'</td>
                <td>'.round($row["nvd_cantidad_facturada"],2).'</td>
                <td>'.round($row["nvd_cantidad_afectada"],2).'</td>
                <td>'.round($row["nvd_cantidad_recibir"],2).'</td>
                <td>'.$row["estado"].'</td>
                <td>'.$row["observacion"].'</td>
                </tr>';
        }
        
        $correo1 = 'soporte2@cervalle.com';
        $correo2 = 'jhonatanshr@gmail.com';

        //Igual//
        $this->IsSMTP();
        $this->Host = 'smtp.gmail.com';
        $this->Port = 587;
        $this->SMTPAuth = true;
        $this->Username = $this->gCorreo;
        $this->Password = $this->gContrasena;
        $this->From = $this->gCorreo;
        $this->SMTPSecure = 'tls';
        $this->FromName = $this->tu_nombre = "Se Anulo la Novedad #".$consecutivo;
        $this->CharSet = 'UTF8';
        
        $this->addAddressSafe($correo1);
        $this->addAddressSafe($correo2);
        
        $this->WordWrap = 50;
        $this->IsHTML(true);
        $this->Subject = "Se Anulo la Novedad #".$consecutivo;
        
        $cuerpo = file_get_contents('../public/NovedadAnulada.html');
        $cuerpo = str_replace("xnronovedad", $consecutivo, $cuerpo);
        $cuerpo = str_replace("lblFac", $fac_id, $cuerpo);
        $cuerpo = str_replace("lblCliente", $cliente, $cuerpo);
        $cuerpo = str_replace("lblEstado", $estado, $cuerpo);
        $cuerpo = str_replace("lblObservacion", $observacion, $cuerpo);
        $cuerpo = str_replace("lblProductos", $listaproductos, $cuerpo);

        $this->Body = $cuerpo;
        $this->AltBody = strip_tags("Novedad Anulada");
        return $this->Send();
    }

    public function novedad_producto_rechazada($consecutivo, $idnvd){
        $novedades = new Novedades();
        $datos = $novedades->get_novedades_x_producto($consecutivo, $idnvd);
        foreach ($datos as $row){
            $idnvd = $row["nvd_id"];
            $consecutivo = $row["consecutivo"];
            $nvd_producto_id = $row["nvd_producto_id"];
            $Producto = $row["Producto"];
            $nvd_cantidad_facturada = round($row["nvd_cantidad_facturada"],2);
            $nvd_cantidad_afectada = round($row["nvd_cantidad_afectada"],2);  
            $nvd_cantidad_recibir = round($row["nvd_cantidad_recibir"],2);
            $tnv_id = $row["tnv_id"];
            $con_id = $row["con_id"];
            $observacion1 = $row["observacion"]; 
            $estado = $row["estado"];
        }

        $datos1 = $novedades->get_novedades_id($consecutivo);
        foreach ($datos1 as $row){
            $consecutivo = $row["consecutivo"];
            $fac_id = $row["fac_id"];
            $cliente = $row["cliente"];
            $observacion = $row["observacion"];
        }

        $correo1 = 'soporte2@cervalle.com';
        $correo2 = 'jhonatanshr@gmail.com';

        //Igual//
        $this->IsSMTP();
        $this->Host = 'smtp.gmail.com';
        $this->Port = 587;
        $this->SMTPAuth = true;
        $this->Username = $this->gCorreo;
        $this->Password = $this->gContrasena;
        $this->From = $this->gCorreo;
        $this->SMTPSecure = 'tls';
        $this->FromName = $this->tu_nombre = "Se Rechaza Producto en la Novedad #".$consecutivo;
        $this->CharSet = 'UTF8';
        
        $this->addAddressSafe($correo1);
        $this->addAddressSafe($correo2);
        
        $this->WordWrap = 50;
        $this->IsHTML(true);
        $this->Subject = "Se Rechaza Producto la Novedad #".$consecutivo;
        
        $cuerpo = file_get_contents('../public/ProductoRechazado.html');
        $cuerpo = str_replace("xnronovedad", $consecutivo, $cuerpo);
        $cuerpo = str_replace("lblFac", $fac_id, $cuerpo);
        $cuerpo = str_replace("lblIdProducto", $nvd_producto_id, $cuerpo);
        $cuerpo = str_replace("lblProducto", $Producto, $cuerpo);
        $cuerpo = str_replace("lblCantFac",  $nvd_cantidad_facturada, $cuerpo);
        $cuerpo = str_replace("lblCantMerma",  $nvd_cantidad_afectada, $cuerpo);
        $cuerpo = str_replace("lblCantCliente",  $nvd_cantidad_recibir, $cuerpo);
        $cuerpo = str_replace("lblEstado", $estado, $cuerpo);
        $cuerpo = str_replace("lblObservacion", $observacion1, $cuerpo);

        $this->Body = $cuerpo;
        $this->AltBody = strip_tags("Producto Rechazado");
        return $this->Send();
    }

    public function novedad_aprobada($consecutivo){
        $novedades = new Novedades();
        $datos = $novedades->get_novedades_id($consecutivo);
        foreach ($datos as $row){
            $consecutivo = $row["consecutivo"];
            $fac_id = $row["fac_id"];
            $cliente = $row["cliente"];
            $estado = $row["estado"];
            $observacion = $row["observacion"];
        }

        $datos1=$novedades->get_novedades_x_id($_POST["consecutivo"]);
        $listaproductos  = 'NOVEDADES'; 
        $listaproductos .= '<table border="1">
        <tr>
        <th>Id</th>
        <th>Producto</th>
        <th>Cant Fact</th>
        <th>Cant Afectada</th>
        <th>Cant Recibida</th>
        <th>Estado</th>
        <th>Observacion</th>
        </tr>';

        $contador=0;
     
        foreach ($datos1 as $row){
            $contador++;
            $listaproductos .= '<tr>
                <td>'.$row["nvd_producto_id"].'</td>
                <td>'.$row["Producto"].'</td>
                <td>'.round($row["nvd_cantidad_facturada"],2).'</td>
                <td>'.round($row["nvd_cantidad_afectada"],2).'</td>
                <td>'.round($row["nvd_cantidad_recibir"],2).'</td>
                <td>'.$row["estado"].'</td>
                <td>'.$row["observacion"].'</td>
                </tr>';
        }
        
        $correo1 = 'soporte2@cervalle.com';
        $correo2 = 'jhonatanshr@gmail.com';

        //Igual//
        $this->IsSMTP();
        $this->Host = 'smtp.gmail.com';
        $this->Port = 587;
        $this->SMTPAuth = true;
        $this->Username = $this->gCorreo;
        $this->Password = $this->gContrasena;
        $this->From = $this->gCorreo;
        $this->SMTPSecure = 'tls';
        $this->FromName = $this->tu_nombre = "Novedad Aprobada #".$consecutivo;
        $this->CharSet = 'UTF8';
        
        $this->addAddressSafe($correo1);
        $this->addAddressSafe($correo2);
        
        $this->WordWrap = 50;
        $this->IsHTML(true);
        $this->Subject = "Novedad Aprobada #".$consecutivo;
        
        $cuerpo = file_get_contents('../public/NovedadAprobada.html');
        $cuerpo = str_replace("xnronovedad", $consecutivo, $cuerpo);
        $cuerpo = str_replace("lblFac", $fac_id, $cuerpo);
        $cuerpo = str_replace("lblCliente", $cliente, $cuerpo);
        $cuerpo = str_replace("lblEstado", $estado, $cuerpo);
        $cuerpo = str_replace("lblObservacion", $observacion, $cuerpo);
        $cuerpo = str_replace("lblProductos", $listaproductos, $cuerpo);

        $this->Body = $cuerpo;
        $this->AltBody = strip_tags("Novedad Aprobada");
        return $this->Send();
    }

    public function novedad_rechazada($consecutivo){
        $novedades = new Novedades();
        $datos = $novedades->get_novedades_id($consecutivo);
        foreach ($datos as $row){
            $consecutivo = $row["consecutivo"];
            $fecha_creacion = date_format($row["nvd_fecha_creacion"],"d-m-Y");            
            $prefijo = $row["Prefijo"];
            $fac_id = $row["Prefijo"]."-".$row["fac_id"];
            $cliente = $row["cliente"];
            $nombre_cli = $row["nombre"];
            $direccion = $row["direccion"];
            $estado = $row["estado"];
            $observacion = $row["observacion"];
            $usu_correo = $row["usu_correo"];
            $correo_cliente = $row["apartado_aereo"];
        }

        $datos1=$novedades->get_novedadeid($_POST["consecutivo"]);
        $listaproductos = '<table border="1">
        <tr>
        <th>Id</th>
        <th>Producto</th>
        <th>Cant Fact</th>
        <th>Cant Afectada</th>
        <th>Cant Recibida</th>
        <th>Observacion</th>
        </tr>';

        $contador=0;
     
        foreach ($datos1 as $row){
            $contador++;
            $listaproductos .= '<tr>
                <td>'.$row["nvd_producto_id"].'</td>
                <td>'.$row["Producto"].'</td>
                <td>'.round($row["nvd_cantidad_facturada"],2).'</td>
                <td>'.round($row["nvd_cantidad_afectada"],2).'</td>
                <td>'.round($row["nvd_cantidad_recibir"],2).'</td>
                <td>'.$row["observacion"].'</td>
                </tr>';
        }
        
        $correo1 = 'soporte2@cervalle.com';
        $correo2 = 'jhonatanshr@gmail.com';

        //Igual//
        $this->IsSMTP();
        $this->Host = 'smtp.gmail.com';
        $this->Port = 587;
        $this->SMTPAuth = true;
        $this->Username = $this->gCorreo;
        $this->Password = $this->gContrasena;
        $this->From = $this->gCorreo;
        $this->SMTPSecure = 'tls';
        $this->FromName = $this->tu_nombre = "Novedad Rechazada #".$consecutivo;
        $this->CharSet = 'UTF8';
        
        $this->addAddressSafe($correo1);
        $this->addAddressSafe($correo2);
        
        $this->WordWrap = 50;
        $this->IsHTML(true);
        $this->Subject = "Novedad Rechazada #".$consecutivo;
        
        $cuerpo = file_get_contents('../public/NovedadRechazada.html');
        $cuerpo = str_replace("xnronovedad", $consecutivo, $cuerpo);
        $cuerpo = str_replace("lblFac", $fac_id, $cuerpo);
        $cuerpo = str_replace("lblCliente", $cliente, $cuerpo);
        $cuerpo = str_replace("lblEstado", $estado, $cuerpo);
        $cuerpo = str_replace("lblObservacion", $observacion, $cuerpo);
        $cuerpo = str_replace("lblProductos", $listaproductos, $cuerpo);

        $this->Body = $cuerpo;
        $this->AltBody = strip_tags("Novedad Rechazada");
        return $this->Send();
    }
}
?>