<?php

class Novedades extends Conectarserver{    
        
        //Consultar Novedades
        public function get_novedades() {
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion,
            STRING_AGG(v.novedades, ',') AS Novedades
            FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
            WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id
            GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
            ORDER BY fd.consecutivo DESC";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        //Consultar Vendedor
        public function get_vendedor(){
            $cn = new Conectarserver;
            $query = "SELECT * FROM TblVendedor WHERE Activo = 'S' ORDER BY Vendedor ";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        //Consultar Novedades Pendientes
        public function get_novedades_pendiente(){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id AND estado IN ('EXPORTADO', 'REVISION')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                 
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $resultado[] = $stmt;
                }
                return $resultado;                
            }
                
        }

        //Consultar Novedades Pendientes con tipo de novedad (Nota Debito y Nota Credito)
        public function get_novedades_pendiente_mercadeo(){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND estado IN ('EXPORTADO') AND v.novedades IN ('NOTA CREDITO', 'NOTA DEBITO')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                 
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $resultado[] = $stmt;
                }
                return $resultado;                
            }                
        }

        //Consultar Novedades Pendientes con tipo de novedad (Merma)
        public function get_novedades_pendiente_cedi(){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND estado IN ('EXPORTADO', 'REVISION') AND v.novedades IN ('MERMA')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                 
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $resultado[] = $stmt;
                }
                return $resultado;                
            }
                
        }

        //Consultar Novedades Pendientes con tipo de novedad (Devolucion)
        public function get_dev_pendiente_cedi(){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND estado IN ('EXPORTADO', 'REVISION', 'INGRESADO') AND v.novedades IN ('DEVOLUCION')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                 
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $resultado[] = $stmt;
                }
                return $resultado;                
            }
                
        }

        //Consultar Novedades con tipo de novedad (Devolucion) y estado en "REVISION" para los supervisores del CEDI
        public function get_dev_pendiente_supervisorCedi(){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                        FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                        WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos 
                        AND u.usu_id = fd.usu_id AND estado IN ('REVISION') AND v.novedades IN ('DEVOLUCION')
                        GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                        ORDER BY fd.consecutivo ASC
                    ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                 
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $resultado[] = $stmt;
                }
                return $resultado;                
            }
                
        }

        //Consultar Novedades con tipo de novedad (Nota Debito y Nota Credito)
        public function get_novedades_mercadeo(){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND v.novedades IN ('NOTA CREDITO', 'NOTA DEBITO')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                 
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $resultado[] = $stmt;
                }
                return $resultado;
            }
                
        }

        //Consultar Novedades con tipo de novedad (Merma y devolucion)
        public function get_novedades_cedi(){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND v.novedades NOT IN ('NOTA CREDITO', 'NOTA DEBITO')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo DESC";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                 
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $resultado[] = $stmt;
                }
                return $resultado;
            }                
        }

        //Consultar Novedades por Usuario
        public function get_novedades_x_usu($usu_id){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, fd.tipo, TipoDoctos, fac_id, cliente, estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd, TblTipoDoctos td, fmv_usuario u
                WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id AND fd.usu_id = '$usu_id'
                GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                ORDER BY fd.consecutivo DESC";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }            
        }

        //Consultar Novedades para el Rol Logistica
        public function get_novedades_logistica(){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, fd.tipo, TipoDoctos, fac_id, cliente, estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
            FROM VISTA_FMVNOVEDADESXDOC v,fmv_documento fd, TblTipoDoctos td, fmv_usuario u
            WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id AND u.rol_id = '4'
            GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
            ORDER BY fd.consecutivo DESC";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }            
        }

        //Consultar Novedades con el estado AUDITORIA
        public function get_novedades_auditoria(){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, fd.tipo, TipoDoctos, fac_id, cliente, estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
            FROM VISTA_FMVNOVEDADESXDOC v,fmv_documento fd, TblTipoDoctos td, fmv_usuario u
            WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id AND fd.estado = 'AUDITORIA'
            GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion,
            ORDER BY fd.consecutivo DESC";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        //Consutar detalle Novedades por consecutivo
        public function get_novedades_x_id($consecutivo){
            $cn = new Conectarserver;
            $query = "SELECT d.nvd_id, d.consecutivo, d.nvd_producto_id, p.Producto, d.nvd_cantidad_facturada, d.nvd_cantidad_afectada, 
            d.nvd_cantidad_recibir, pn.tnv_descripcion, pc.con_descripcion, d.estado, d.observacion, n.estado AS est, d.valor_uni, d.valor_cambiar, d.cantidad_cambiar  
            FROM fmv_documentotmp d, TblProducto p, fmv_p_concepto pc, fmv_p_tipo_Novedad pn, fmv_documento n
            WHERE d.consecutivo = '$consecutivo'
            AND P.IdProducto = d.nvd_producto_id
            AND d.tnv_id = pn.tnv_id AND d.con_id = pc.con_id 
            AND n.consecutivo = d.consecutivo
            ORDER BY d.nvd_producto_id ASC";

            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }            
        }

        /** Para enviar el correo se muestra solo los porductos que se les realizo la novedad **/
        public function get_novedadesid($consecutivo){
            $cn = new Conectarserver;
            $query = "SELECT d.nvd_id, d.consecutivo, d.nvd_producto_id, p.Producto, d.nvd_cantidad_facturada, d.nvd_cantidad_afectada, 
            d.nvd_cantidad_recibir, pn.tnv_descripcion, pc.con_descripcion, d.estado, d.observacion, n.estado AS est, d.valor_uni, d.valor_cambiar, d.cantidad_cambiar  
            FROM fmv_documentotmp d, TblProducto p, fmv_p_concepto pc, fmv_p_tipo_Novedad pn, fmv_documento n
            WHERE d.consecutivo = '$consecutivo'
            AND P.IdProducto = d.nvd_producto_id
            AND d.tnv_id = pn.tnv_id AND d.con_id = pc.con_id 
            AND n.consecutivo = d.consecutivo
            AND d.tnv_id <> 106
            ORDER BY d.nvd_producto_id ASC";

            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }            
        }

        public function get_estado_x_rol($consecutivo){
            $cn = new Conectarserver;
            $query = "SELECT d.usu_id, u.rol_id, d.estado, dt.estado AS est 
                    FROM fmv_documento d, fmv_usuario u, fmv_documentotmp dt
                    WHERE dt.consecutivo = '$consecutivo' AND d.consecutivo = dt.consecutivo AND d.usu_id = u.usu_id";

            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }            
        }

        //Esta Funcion tiene el peso Cedi, para realizar las devoluciones
        /*public function get_novedades_consecutivo($consecutivo){
            $cn = new Conectarserver;
            $query = "SELECT d.nvd_id, d.consecutivo, n.tipo, d.nvd_producto_id, p.Producto, d.nvd_cantidad_facturada, d.nvd_cantidad_afectada, d.nvd_cantidad_recibir,
            pn.tnv_descripcion, pc.con_descripcion, d.estado, d.observacion, n.estado AS est, d.valor_uni, d.valor_cambiar, d.cantidad_cambiar, d.peso_cedi  
            FROM fmv_documentotmp d, TblProducto p, fmv_p_concepto pc, fmv_p_tipo_Novedad pn, fmv_documento n
            WHERE d.consecutivo = '$consecutivo' 
            AND P.IdProducto = d.nvd_producto_id
            AND d.tnv_id = pn.tnv_id AND d.con_id = pc.con_id 
            AND n.consecutivo = d.consecutivo
            ORDER BY d.nvd_producto_id ASC";

            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }*/
        public function get_novedades_consecutivo($consecutivo){
            $cn = new Conectarserver;
            $query = "SELECT d.nvd_id, d.consecutivo, n.tipo, d.nvd_producto_id, p.Producto, d.nvd_cantidad_facturada, d.nvd_cantidad_afectada, d.nvd_cantidad_recibir,
            pn.tnv_descripcion, pc.con_descripcion, d.estado, d.observacion, n.estado AS est, d.valor_uni, d.valor_cambiar, d.cantidad_cambiar 
            FROM fmv_documentotmp d, TblProducto p, fmv_p_concepto pc, fmv_p_tipo_Novedad pn, fmv_documento n
            WHERE d.consecutivo = '$consecutivo' 
            AND P.IdProducto = d.nvd_producto_id
            AND d.tnv_id = pn.tnv_id AND d.con_id = pc.con_id 
            AND n.consecutivo = d.consecutivo
            ORDER BY d.nvd_producto_id ASC";

            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        //Consultar encabezado de novedades por consecutivo
        public function get_novedades_id($consecutivo){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, fd.tipo, p.Prefijo, fd.fac_id, fd.cliente, t.nombre, fd.estado, fd.usu_id, 
            u.usu_correo, td.ciudad, td.direccion, td.NombreSucursal, u.usu_usuario,
            fd.observacion, d.codigo_direccion, td.direccion, td.apartado_aereo, fd.DescuentoOrdenVenta, fd.nvd_fecha_creacion
            FROM fmv_documento fd, TblTipoDoctos p, fmv_usuario u, Documentos d, Terceros_Dir td, TblTerceros t
            WHERE consecutivo = '$consecutivo' AND fd.tipo=p.idTipoDoctos AND
            u.usu_id = fd.usu_id AND fd.tipo = d.tipo AND fd.fac_id = d.Numero_documento AND
            td.nit =  cast (fd.cliente As varchar(18)) AND d.codigo_direccion = td.codigo_direccion AND
			t.nit_cedula =  cast (fd.cliente As varchar(18))";
            
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        //Consultar encabezado de novedades por consecutivo para enviar por email
        public function get_novedades_email($consecutivo){
            $cn = new Conectarserver;
            $query = "SELECT fd.consecutivo, fd.tipo, p.prefijo, fd.fac_id, fd.cliente, fd.estado, fd.observacion, d.codigo_direccion, t.apartado_aereo 
                    FROM fmv_documento fd, Documentos d,Terceros_Dir t, TblTipoDoctos p
                    WHERE consecutivo = '$consecutivo' AND d.Numero_documento = fd.fac_id AND d.tipo = fd.tipo AND
                    d.nit_Cedula = t.nit AND d.codigo_direccion = t.codigo_direccion AND fd.tipo = p.idTipoDoctos";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        //Esta Funcion tiene peso cedi para poder realizar las devoluciones
        /*public function get_novedades_x_producto($consecutivo, $idnvd){
            $cn = new Conectarserver;
            $query = "SELECT d.nvd_id, d.fac_id, d.consecutivo, d.nvd_producto_id, d.nvd_cantidad_facturada, p.Producto, d.nvd_cantidad_afectada, 
                        d.nvd_cantidad_recibir, d.tnv_id, d.con_id, d.observacion, d.estado, d.valor_uni, d.valor_cambiar, d.cantidad_cambiar, d.otra_novedad, d.peso_cedi
                        FROM fmv_documentotmp d, TblProducto p
                        WHERE consecutivo = '$consecutivo' AND nvd_id = '$idnvd'
                        AND P.IdProducto = d.nvd_producto_id
                    ";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }*/
        public function get_novedades_x_producto($consecutivo, $idnvd){
            $cn = new Conectarserver;
            $query = "SELECT d.nvd_id, d.fac_id, d.consecutivo, d.nvd_producto_id, d.nvd_cantidad_facturada, p.Producto, 
                        d.nvd_cantidad_afectada, d.nvd_cantidad_recibir, d.tnv_id, d.con_id, d.observacion, d.estado, 
                        d.valor_uni, d.valor_cambiar, d.cantidad_cambiar, d.otra_novedad, d.tipo_dv, d.transformacion, d.numOrden
                        FROM fmv_documentotmp d, TblProducto p
                        WHERE consecutivo = '$consecutivo' AND nvd_id = '$idnvd'
                        AND P.IdProducto = d.nvd_producto_id
                    ";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        /*public function insert_novedades($documento,$IdProducto, $Cantidad_Facturada, $novedad, $concepto, $cantidad_recibir, $cantidad_afectada){
            $cn = new Conectarserver;
            $sql="INSERT INTO fmv_novedad_factura (fac_id, nvd_producto_id, nvd_cantidad_facturada, tnv_id, con_id, nvd_cantidad_afectada, nvd_cantidad_recibir, nvd_fecha_creacion)
            VALUES ($documento,$IdProducto, $Cantidad_Facturada, $novedad, $concepto, $cantidad_afectada, $cantidad_recibir, GETDATE())";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);            
            if(sqlsrv_execute($registros)){
                echo"Agregado correctamente";
            }else{
                echo"No Agregado";
            }
            
        }*/

       /* public function get_novedades_x_doc($numero){
            $cn = new Conectarserver;
            $query = "SELECT n.nvd_producto_id, p.Producto, n.nvd_cantidad_facturada, n.nvd_cantidad_afectada, n.nvd_cantidad_recibir, pn.tnv_descripcion, pc.con_descripcion 
                    FROM fmv_novedad_factura n, TblProducto p, fmv_p_concepto pc, fmv_p_tipo_Novedad pn  
                    WHERE  n.nvd_producto_id = p.IdProducto AND n.tnv_id = pn.tnv_id AND n.con_id = pc.con_id AND fac_id = '$numero'";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }            
        }*/

        public function insert_doc_tmp($tipo,$numero_documento){
            $cn = new Conectarserver;

            $sql1= "SELECT f.fac_id, f.nvd_producto_id, f.estado 
                FROM fmv_documentotmp f
                WHERE f.fac_id = '$numero_documento' AND f.tipo = '$tipo'
                AND f.estado IN ('PENDIENTE', 'EXPORTADO', 'RECHAZADO', 'REVISION') ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){
                echo "Ya existe";
            }else{

                $sql="INSERT INTO fmv_documentotmp (fac_id, nvd_producto_id, nvd_cantidad_facturada, tnv_id, con_id, consecutivo, tipo, estado, valor_uni, otra_novedad)
                    (SELECT dl.Numero_Documento, dl.IdProducto, SUM(dl.Cantidad_Facturada) AS Cantidad_Facturada, '106', '68', f.consecutivo, dl.tipo, 'PENDIENTE', (dl.Valor_Unitario-(dl.Valor_Unitario*MAX(dl.Porcentaje_Descuento_1)/100)) AS Valor_Unitario, 0
                        FROM Documentos_Lin dl, fmv_documento f
                        WHERE dl.tipo = '$tipo' AND dl.Numero_Documento = '$numero_documento' AND dl.Numero_Documento = f.fac_id AND f.estado = 'PENDIENTE'
                        GROUP BY dl.Numero_Documento, dl.IdProducto, consecutivo, dl.tipo, Valor_Unitario
                    )";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                
                if(sqlsrv_execute($registros)){
                    echo"Cuerpo Agregado correctamente";
                    echo"".$registros;
                }else{
                    echo"".$registros; 
                    echo"Cuerpo No Agregado";
                }
            }
            
        }

        public function insert_doc($tipo,$numero_documento,$usu_id){

            $cn = new Conectarserver;
            

            $sql1= "SELECT * FROM fmv_documento WHERE fac_id = '$numero_documento' AND tipo = '$tipo' AND estado IN ('PENDIENTE', 'EXPORTADO', 'AUDITORIA') ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){
                echo "Ya existe", $tipo,$numero_documento,$usu_id;
            }else{
                
                $sql2= "SELECT * FROM Documentos WHERE tipo = '$tipo' AND Numero_documento = '$numero_documento'";
                $params = array();
                $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                $reg = sqlsrv_query($cn->getConecta(), $sql2, $params, $options);
                $row_count = sqlsrv_num_rows($reg);
                if($row_count > 0){

                    $sql="INSERT INTO fmv_documento (fac_id, cliente, estado, nvd_fecha_creacion, tipo, usu_id, DescuentoOrdenVenta)
                    (SELECT Numero_documento, nit_Cedula,'PENDIENTE', GETDATE(), tipo, '$usu_id', DescuentoOrdenVenta
                        FROM Documentos
                        WHERE tipo = '$tipo' AND Numero_Documento = '$numero_documento'
                    )";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                    
                    if(sqlsrv_execute($registros)){
                        echo"Cabeza Agregado correctamente";
                        echo"\n".$registros;
                    }else{
                        echo"".$registros; 
                        echo"Cabeza No Agregado";
                    }
                    
                }else{                   
                    echo "0";
                }
            
            }
            
        }

        public function consultar_doc($tipo,$numero_documento){

            $cn = new Conectarserver;           

            $sql1= "SELECT * FROM fmv_documento WHERE fac_id = '$numero_documento' AND tipo = '$tipo' AND estado IN ('PENDIENTE', 'EXPORTADO', 'APROBADO', 'AUDITORIA') ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){
                echo "Ya existe", $tipo,$numero_documento;
            }else{
                //Se modifica la consulta para que valide que la factura no sea mayor a 12 meses
                //$sql2= "SELECT * FROM Documentos WHERE tipo = '$tipo' AND Numero_documento = '$numero_documento'";
                $sql2= "SELECT * FROM Documentos WHERE tipo = '$tipo' AND Numero_documento = '$numero_documento' AND CONVERT(date, Fecha_Hora_Factura) >= DATEADD(YEAR, -1, GETDATE())";
                $params = array();
                $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                $reg = sqlsrv_query($cn->getConecta(), $sql2, $params, $options);
                $row_count = sqlsrv_num_rows($reg);
                if($row_count > 0){
                    echo "Documento existente en tecnocarnes";                    
                }else{                   
                    echo "0";
                }            
            }
            
        }

        public function consultar_doc1($numero_documento){

            $cn = new Conectarserver;            

            $sql= "SELECT d.tipo, p.TipoDoctos, d.prefijo, d.Numero_documento, d.Numero_Docto_Base, d.notas
                FROM Documentos d, TblTipoDoctos p
                WHERE d.Numero_Docto_Base = '$numero_documento' AND  d.tipo = p.idTipoDoctos AND d.Fecha_Hora_Factura > '01-01-2022' AND
                d.tipo IN ('1114','1017', '1127', '1131','1302','1317', '1332', '1331', '225') ";
            
            $registros = sqlsrv_query($cn->getConecta(), $sql);

             if( $registros === false ){
                 echo "Error al ejecutar consulta.</br>";
             }  else {
                     while($stmt= sqlsrv_fetch_array($registros)) {
                         $resultado[] = $stmt;                     
                     }
                     
                         if(empty($resultado)){
                             $resultado[] = null;
                         }else{
                             return $resultado;
                         }
             }
            
        }

        public function consultar_time_doc($tipo,$numero_documento){
            $cn = new Conectarserver;
            $sql= "SELECT * FROM Documentos WHERE tipo = '$tipo' AND Numero_documento = '$numero_documento' AND CONVERT(date, Fecha_Hora_Factura) >= DATEADD(YEAR, -1, GETDATE())";            
            $registros = sqlsrv_query($cn->getConecta(), $sql);
            if ( $registros === false ) {
                echo "Error al ejecutar consulta";
            }  else {
                
                while($stmt= sqlsrv_fetch_array($registros)) {
                    $resultado[] = $stmt;                     
                }
                     
                if(empty($resultado)){
                    $resultado[] = null;
                }else{
                    return $resultado;
                }
             }
            
        }

        public function get_tercero_bloqueado($tipo, $numero_documento){

            $cn = new Conectarserver;            

            $sql= "SELECT t.nit_cedula, t.nombre, t.Cliente, t.bloqueo
            FROM Documentos d, TblTerceros t
            WHERE d.nit_Cedula = t.nit_cedula AND d.tipo = '$tipo' AND d.Numero_documento = '$numero_documento' ";
            
            $registros = sqlsrv_query($cn->getConecta(), $sql);

             if ( $registros === false ) {
                 echo "Error al ejecutar consulta";
             }  else {
                     while($stmt= sqlsrv_fetch_array($registros)) {
                         $resultado[] = $stmt;                     
                     }
                     
                         if(empty($resultado)){
                             $resultado[] = null;
                         }else{
                             return $resultado;
                         }
             }
            
        }

        public function update_novedades($nvd_id,$fac_id,$tipo,$consecutivo,$IdProducto, $novedad, $concepto, $cantidad_recibir, $cantidad_afectada, $valor_cambiar, $cantidad_cambiar, $otra_novedad, $tipo_dv){
            $cn = new Conectarserver;

            if($novedad == '104' || $novedad == '105'){

                $sql="  UPDATE fmv_documentotmp SET 
                        nvd_cantidad_afectada = '$cantidad_afectada',
                        nvd_cantidad_recibir = '$cantidad_recibir',
                        tnv_id = '$novedad',
                        con_id = '$concepto',
                        otra_novedad = '$otra_novedad',
                        tipo_dv = '$tipo_dv',
                        estado = 'EXPORTADO'
                        WHERE consecutivo = '$consecutivo' AND nvd_id = '$nvd_id' ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
                    if(sqlsrv_execute($registros)){
                        echo"Actualizado correctamente ";
                        echo "Consecutivo: ",$consecutivo," idproducto: ",$IdProducto," novedad: ", $novedad," concepto: ", $concepto," cant afectada: ", $cantidad_afectada, "\n";
                    }else{
                        echo"".$registros; 
                            echo"No Actualizado";
                            echo $documento,"  ",$IdProducto,"   ",  "  ",$novedad, "   ", $concepto,"   ", $cantidad_afectada, "\n";
                    }
                
                    if($otra_novedad==1){

                        $sql="INSERT INTO fmv_documentotmp (fac_id, tipo, tnv_id, con_id, consecutivo, nvd_producto_id, nvd_cantidad_facturada, estado, nvd_fecha_creacion, otra_novedad)
                        VALUES ($fac_id, $tipo, '106', '68', $consecutivo, $IdProducto, $cantidad_recibir, 'PENDIENTE', GETDATE(), 0)";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
                        if(sqlsrv_execute($registros)){
                            echo"Agregado correctamente \n";
                        }else{
                            echo"No Agregado \n";
                        }

                    }else{
                        echo"Producto Sin nueva Novedad \n";
                    }

            }else{

                $sql="UPDATE fmv_documentotmp SET 
                    nvd_cantidad_afectada = 0,
                    nvd_cantidad_recibir = nvd_cantidad_facturada,
                    valor_cambiar = '$valor_cambiar',
                    cantidad_cambiar = '$cantidad_cambiar',
                    tnv_id = '$novedad',
                    con_id = '$concepto',
                    otra_novedad = '$otra_novedad',
                    estado = 'EXPORTADO'
                    WHERE consecutivo = '$consecutivo' AND nvd_id = '$nvd_id' ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
                    if(sqlsrv_execute($registros)){
                        echo"Actualizado correctamente";
                        echo"".$registros;
                        echo "Consecutivo: ",$consecutivo," idproducto: ",$IdProducto," novedad: ", $novedad," concepto: ", $concepto," cant afectada: ", $cantidad_afectada;
                    }else{
                        echo"".$registros; 
                            echo"No Actualizado";
                            echo $documento,"  ",$IdProducto,"   ",  "  ",$novedad, "   ", $concepto,"   ", $cantidad_afectada;
                    }
            }
            
            
        }

        /****** Novedades Por Producto *****/
        public function get_novedadesX2_x_id($consecutivo){
            $cn = new Conectarserver;
            $query = "SELECT d.consecutivo, d.tipo, nvd_producto_id,p.Producto, nvd_cantidad_facturada, d.valor_uni,
            SUM(CASE WHEN d.tnv_id = '104' THEN nvd_cantidad_afectada ELSE 0 END) as 'cantidad_devolucion',
            SUM(CASE WHEN d.tnv_id = '105' THEN nvd_cantidad_afectada ELSE 0 END) as 'cantidad_faltante', 
            d.nvd_cantidad_recibir, d.estado, d.observacion, n.estado AS est, STRING_AGG(tn.tnv_descripcion, ',') AS novedades
            FROM fmv_documentotmp d, TblProducto p, fmv_documento n, fmv_p_tipo_novedad tn
            WHERE d.consecutivo = '$consecutivo'
            AND P.IdProducto = d.nvd_producto_id
            AND n.consecutivo = d.consecutivo
            AND d.tnv_id = tn.tnv_id
            GROUP BY  d.consecutivo, d.tipo, nvd_producto_id,p.Producto, nvd_cantidad_facturada, nvd_cantidad_recibir, 
            d.estado, d.observacion, n.estado, d.valor_uni
            ORDER BY d.nvd_producto_id ASC";

            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        public function get_novedadesX2_x_producto($consecutivo, $idproducto){
            $cn = new Conectarserver;
            $query = "SELECT d.consecutivo, d.fac_id, d.tipo, nvd_producto_id,p.Producto, nvd_cantidad_facturada,
                        MAX(CASE WHEN tnv_id = '104' THEN nvd_id ELSE nvd_id END) AS 'nvd_id', 
                        MAX(CASE WHEN tnv_id = '104' THEN tnv_id ELSE 0 END) AS 'tnv_id1',
                        MAX(CASE WHEN tnv_id = '104' THEN con_id ELSE 0 END) AS 'con_id1',
                        SUM(CASE WHEN tnv_id = '104' THEN nvd_cantidad_afectada ELSE 0 END) AS 'cantidad_devolucion',
                        MAX(CASE WHEN tnv_id = '105' THEN tnv_id ELSE 0 END) AS 'tnv_id2',
                        MAX(CASE WHEN tnv_id = '105' THEN con_id ELSE 0 END) AS 'con_id2',
                        SUM(CASE WHEN tnv_id = '105' THEN nvd_cantidad_afectada ELSE 0 END) AS 'cantidad_faltante', 
                        d.nvd_cantidad_recibir, d.estado, d.observacion, d.valor_uni,
                        SUM(CASE WHEN tnv_id = '104' THEN otra_novedad ELSE 0 END) AS 'otra_novedad', tipo_dv, transformacion
                    FROM fmv_documentotmp d, TblProducto p
                    WHERE d.consecutivo = '$consecutivo' AND d.nvd_producto_id = '$idproducto'
                    AND P.IdProducto = d.nvd_producto_id
                    GROUP BY  d.consecutivo, d.fac_id, d.tipo, nvd_producto_id,p.Producto, nvd_cantidad_facturada, 
                    nvd_cantidad_recibir, d.estado, d.observacion, d.valor_uni";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        public function update_novedadesp($fac_id,$tipo,$consecutivo,$IdProducto, $cantidad_facturada, $valor_uni, $novedad, $concepto, $cantidad_afectada, 
                                            $novedad2, $concepto2, $cantidad_afectada2, $cantidad_afectada_total, $observacion){
            
            $cn = new Conectarserver;            

            if($cantidad_afectada_total > 0){
                $cantidad_recibir = $cantidad_afectada_total;
            }

            $sql="UPDATE fmv_documentotmp SET 
                nvd_cantidad_afectada = '$cantidad_afectada',
                nvd_cantidad_recibir = '$cantidad_recibir',
                tnv_id = '$novedad',
                con_id = '$concepto',
                observacion = '$observacion',
                otra_novedad = '1',
                estado = 'EXPORTADO'
                WHERE consecutivo = '$consecutivo' AND nvd_producto_id = '$IdProducto' ";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
                if(sqlsrv_execute($registros)){
                    echo"Se Actualizo la Novedad con Producto $IdProducto \n";
                }else{
                    echo"No se Actualizo la Novedad con Producto $IdProducto \n";
                }

                echo "Cantidad Afectada: ".$cantidad_afectada." Cantidad Recibir: ".$cantidad_recibir." Novedad: ".$novedad." concepto: ".$concepto." Consecutivo: ".$consecutivo;
                
            $sql="INSERT INTO fmv_documentotmp (fac_id, tipo, tnv_id, con_id, consecutivo, nvd_producto_id, nvd_cantidad_facturada, valor_uni, nvd_cantidad_recibir, nvd_cantidad_afectada,estado, nvd_fecha_creacion, otra_novedad, observacion)
                VALUES ($fac_id, $tipo, '$novedad2', '$concepto2', $consecutivo, $IdProducto, $cantidad_facturada, $valor_uni, $cantidad_recibir, $cantidad_afectada2, 'EXPORTADO', GETDATE(), 0, '$observacion')";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                if(sqlsrv_execute($registros)){
                    echo"Se Agrego el faltande del producto $IdProducto \n";
                }else{
                    echo"No Agregado \n";
                }               
            
        }

        public function update_novedades_doc($usu_id, $consecutivo, $observaciones, $descuento){
            $cn = new Conectarserver;

            $query= "SELECT * FROM fmv_documentotmp WHERE consecutivo = $consecutivo AND estado IN ('EXPORTADO') AND tnv_id = 104";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            
            if($row_count > 0){

                $sql="UPDATE fmv_documento SET 
                    observacion = '$observaciones',
                    DescuentoOrdenVenta = '$descuento',
                    nvd_fecha_creacion = getdate(),
                    usu_id = $usu_id,
                    estado = 'REVISION'
                    WHERE consecutivo = '$consecutivo'";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                
                if(sqlsrv_execute($registros)){
                    echo"Actualizado correctamente";
                }else{
                    echo"No Actualizado";
                }
                
            }else{
                $sql="UPDATE fmv_documento SET 
                    observacion = '$observaciones',
                    DescuentoOrdenVenta = '$descuento',
                    nvd_fecha_creacion = getdate(),
                    usu_id = $usu_id,
                    estado = 'EXPORTADO'
                    WHERE consecutivo = '$consecutivo'";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                
                if(sqlsrv_execute($registros)){
                    echo"Actualizado correctamente";
                }else{
                    echo"No Actualizado";
                }
            }

            $sql1="INSERT INTO fmv_documento_observ(consecutivo, usu_id, observacion, fecha_creacion, estado)
            VALUES ($consecutivo, $usu_id, '$observaciones', GETDATE(), 'EXPORTADO')";
            $registros1 =  sqlsrv_prepare($cn->getConecta(), $sql1);
            
            if(sqlsrv_execute($registros1)){
                echo"Se ingreso la observacion correctamente";
                
            }else{
                echo"No se inserto la Observacion";
            }
            
        }

        public function aprobar_novedades_doc($consecutivo, $observaciones){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documento SET 
                    observacion = '$observaciones',
                    estado = 'APROBADO'
                    WHERE consecutivo = '$consecutivo'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Observacion Actualizado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Actualizado";
            }
            
        }
        
        //public function rechazar_novedades_doc($consecutivo, $observaciones, $usuario){
        public function rechazar_novedades_doc($consecutivo, $usuario){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documento SET 
                    estado = 'PENDIENTE'
                    WHERE consecutivo = '$consecutivo'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Observacion Actualizado correctamente";
            }else{
                echo"No Actualizado";                    
            }

           /* $sql1="INSERT INTO fmv_documento_observ(consecutivo, usu_id, observacion, fecha_creacion, estado)
            VALUES ($consecutivo, $usuario, '$observaciones', GETDATE(), 'RECHAZADO')";
            $registros1 =  sqlsrv_prepare($cn->getConecta(), $sql1);
            
            if(sqlsrv_execute($registros1)){
                echo"Se ingreso la observacion correctamente";
                
            }else{
                echo"No se inserto la Observacion";
            }*/
            
        }


        public function rechazar_novedades_docdetalle($consecutivo){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documentotmp SET 
                    estado = 'RECHAZADO'
                    WHERE consecutivo = '$consecutivo' AND estado IN ('EXPORTADO', 'ANULADO', 'PENDIENTE')";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Actualizado correctamente";
                echo"".$registros;
                echo "Consecutivo: ",$consecutivo;
            }else{
                echo"".$registros; 
                    echo"No Actualizado";
                    echo $documento;
            }
            
        }

        public function anular_novedades_doc($consecutivo, $observaciones){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documento SET 
                    observacion = '$observaciones',
                    estado = 'ANULADO'
                    WHERE consecutivo = '$consecutivo'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if (sqlsrv_execute($registros)) {
                echo "Doc Anulado correctamente";
            } else {
                echo "No Anulado";                    
            }
            
        }

        public function anular_novedades_docdetalle($consecutivo){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documentotmp SET 
                    estado = 'ANULADO'
                    WHERE consecutivo = '$consecutivo'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo "Detalle Anulado correctamente";
            }else{
                echo "Detalle No Anulado";                    
            }            
        }

        public function auditar_novedades_doc($consecutivo, $observaciones){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documento SET 
                    observacion = '$observaciones',
                    estado = 'AUDITORIA'
                    WHERE consecutivo = '$consecutivo' ";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if (sqlsrv_execute($registros)) {
                echo "Doc Anulado correctamente";
            } else {
                echo"No Anulado";                    
            }            
        }

        public function auditar_novedades_docdetalle($consecutivo){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documentotmp SET 
                    estado = 'AUDITORIA'
                    WHERE consecutivo = '$consecutivo' AND tnv_id <> '106' ";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Detalle Anulado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"Detalle No Anulado";
                    
            }
            
        }

         //public function guardar_devolucion($consecutivo, $observaciones, $usuario){
            public function guardar_devolucion($consecutivo, $usuario) {
                
                $cn = new Conectarserver;

                if ($_SESSION["rol_id"] == 10 ) {

                    $sql=" UPDATE fmv_documento SET estado = 'INGRESADO' WHERE consecutivo = $consecutivo ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                
                    if(sqlsrv_execute($registros)){
                        echo"Actualizado correctamente";
                    }else{
                        echo"No Actualizado";
                    }

                } else {
                    
                    $sql=" UPDATE fmv_documento SET estado = 'EXPORTADO' WHERE consecutivo = $consecutivo ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                    if(sqlsrv_execute($registros)){
                        echo"Documento Actualizado correctamente";
                    }else{
                        echo"No Actualizado";
                    }

                    $sql1=" UPDATE fmv_documentotmp SET estado = 'EXPORTADO' WHERE consecutivo = $consecutivo ";
                    $registros1 =  sqlsrv_prepare($cn->getConecta(), $sql1);                
                    if(sqlsrv_execute($registros1)){
                        echo"Detalle Actualizado correctamente";
                    }else{
                        echo"No Actualizado";
                    }
                }
                
                
    
               /* $sql1="INSERT INTO fmv_documento_observ(consecutivo, usu_id, observacion, fecha_creacion, estado)
                VALUES ($consecutivo, $usuario, '$observaciones', GETDATE(), 'RECHAZADO')";
                $registros1 =  sqlsrv_prepare($cn->getConecta(), $sql1);
                
                if(sqlsrv_execute($registros1)){
                    echo"Se ingreso la observacion correctamente";
                    
                }else{
                    echo"No se inserto la Observacion";
                }*/
                
            }

        public function get_consecutivo($tipo, $numero){
            $cn = new Conectarserver;
            $query = "SELECT * FROM fmv_documento
                        WHERE tipo = '$tipo' AND fac_id = '$numero'
                    ";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        public function rechazar_novedades($idnvd, $observacion1){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documentotmp SET 
                    estado = 'RECHAZADO',
                    observacion = '$observacion1'
                    WHERE nvd_id = '$idnvd'
                ";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Actualizado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Actualizado";
            }
            
        }

        public function aprobar_novedades($consecutivo,$idnvd, $observacion1, $novedad, $concepto, $cantidad_recibir, $cantidad_afectada){
            $cn = new Conectarserver;
            
            $sql="UPDATE fmv_documentotmp SET 
                    estado = 'APROBADO',
                    observacion = '$observacion1',
                    tnv_id = '$novedad',
                    con_id = '$concepto',
                    nvd_cantidad_recibir = '$cantidad_recibir',
                    nvd_cantidad_afectada = '$cantidad_afectada'
                    WHERE nvd_id = '$idnvd'";

            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Actualizado correctamente";
            }else{
                echo"No Actualizado";
            }
            
        }

        /** Se crea esta funcion para el supervisor cedi para el tipo de novedad Devolucion PPC, por producto  si pone el 
         * numero de transformacion  estado pasa a "Transformacion" sino pasa a "Ingresado"
        **/
        public function aprobar_novedades1($consecutivo, $idnvd, $observacion1, $novedad, $concepto, $cantidad_recibir, $cantidad_afectada, $orden, $transformacion){
            $cn = new Conectarserver;

            echo "#transformacion ", $transformacion;
            
            if(isset($orden)) {

                if(empty($transformacion)) {
                    $transformacion = 0;
                }
            
                $sql="UPDATE fmv_documentotmp 
                        SET 
                            estado = 'TRANSFORMACION',
                            observacion = '$observacion1',
                            tnv_id = '$novedad',
                            con_id = '$concepto',
                            nvd_cantidad_recibir = '$cantidad_recibir',
                            nvd_cantidad_afectada = '$cantidad_afectada',
                            numOrden = '$orden',
                            transformacion = $transformacion
                        WHERE nvd_id = $idnvd ";

            } else {

                $sql="UPDATE fmv_documentotmp 
                        SET 
                            estado = 'INGRESADO',
                            observacion = '$observacion1',
                            tnv_id = '$novedad',
                            con_id = '$concepto',
                            nvd_cantidad_recibir = '$cantidad_recibir',
                            nvd_cantidad_afectada = '$cantidad_afectada'
                        WHERE nvd_id = $idnvd ";
            }

            $stmt =  sqlsrv_prepare($cn->getConecta(), $sql);

            // if ($stmt === false) {
            //     die(print_r(sqlsrv_errors(), true));
            // }
            // if (sqlsrv_execute($stmt) === false) {
            //     die(print_r(sqlsrv_errors(), true));
            // }
    
            
            if(sqlsrv_execute($stmt)){
                echo"Se ingreso Transformacion o Ingreso Correctamente numeroOrden", $orden;
            }else{
                echo $consecutivo," ", $idnvd," ", $observacion1," ", $novedad, " ", $concepto, " ", $cantidad_recibir, " ", 
                $cantidad_afectada, " ", $orden, " ", $transformacion;
            }
            
        }

        public function update_observacion($nvd_id, $observacion1){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documentotmp SET 
                    observacion = '$observacion1'
                    WHERE nvd_id = '$nvd_id'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Observacion Actualizado correctamente \n";
            }else{
                echo"Observacion No Actualizada \n";
            }
            
        }

        //Se comenta por Orden de Jenny Cedi
        //public function update_aprobado($consecutivo, $observacion, $usuario){
        public function update_aprobado($consecutivo, $usuario){
            $cn = new Conectarserver;

                $sql="UPDATE fmv_documento SET 
                        estado = 'APROBADO'
                        WHERE consecutivo = '$consecutivo'
                    ";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                
                if(sqlsrv_execute($registros)){
                    echo"Actualizado correctamente: ".$consecutivo."\n";
                }else{
                    echo"NO Actualizado: ".$consecutivo."\n";
                }

            /*$sql1="INSERT INTO fmv_documento_observ(consecutivo, usu_id, observacion, fecha_creacion, estado)
            VALUES ($consecutivo, $usuario, '$observacion', GETDATE(), 'APROBADO')";
            $registros1 =  sqlsrv_prepare($cn->getConecta(), $sql1);
            
            if(sqlsrv_execute($registros1)){
                echo"Se ingreso la observacion correctamente";
                
            }else{
                echo"No se inserto la Observacion";
            }*/
            
        }

        public function update_aprobado_detalle($consecutivo){
            $cn = new Conectarserver;

            $sql="UPDATE fmv_documentotmp SET 
                estado = 'APROBADO'
                WHERE consecutivo = '$consecutivo'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                
            if(sqlsrv_execute($registros)){
                echo"Actualizado correctamente: ".$consecutivo."\n";
            }else{
                echo"NO Actualizado: ".$consecutivo."\n";
            }         
            
        }


        public function listar_observaciones_consecprod($nvd_id){
            $cn = new Conectarserver;

            $sql1= "SELECT dd.consecutivo, dd.observacion, dd.nvd_fecha_creacion, dd.usu_id , u.usu_nombres, u.usu_apellidos
                    FROM fmv_documentotmp_detalle dd, fmv_usuario u
                    WHERE dd.nvd_id = '$nvd_id' AND
                    u.usu_id = dd.usu_id ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                
                $query = "SELECT dd.consecutivo, dd.observacion, dd.nvd_fecha_creacion, dd.usu_id , u.usu_nombres, u.usu_apellidos
                            FROM fmv_documentotmp_detalle dd, fmv_usuario u
                            WHERE dd.nvd_id = '$nvd_id' AND
                            u.usu_id = dd.usu_id";
                $registros = sqlsrv_query($cn->getConecta(), $query);
                    if( $registros === false ){
                        echo "Error al ejecutar consulta.</br>";
                    }  else {
                            while($stmt= sqlsrv_fetch_array($registros)) {
                                $resultado[] = $stmt;                     
                            }
                            return $resultado;
                    }
            }            
        }

        public function listar_observaciones_consecprod1($consecutivo, $idproducto){
            $cn = new Conectarserver;

            $sql1= "SELECT dd.consecutivo, dd.observacion, dd.nvd_fecha_creacion, dd.usu_id , u.usu_nombres, u.usu_apellidos
                    FROM fmv_documentotmp_detalle dd, fmv_usuario u
                    WHERE dd.consecutivo = '$consecutivo' AND dd.nvd_producto_id = '$idproducto'
                    AND u.usu_id = dd.usu_id";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                
                $query = "SELECT dd.consecutivo, dd.observacion, dd.nvd_fecha_creacion, dd.usu_id , u.usu_nombres, u.usu_apellidos
                            FROM fmv_documentotmp_detalle dd, fmv_usuario u
                            WHERE dd.consecutivo = '$consecutivo' AND dd.nvd_producto_id = '$idproducto'
                            AND u.usu_id = dd.usu_id";
                $registros = sqlsrv_query($cn->getConecta(), $query);
                    if( $registros === false ){
                        echo "Error al ejecutar consulta.</br>";
                    }  else {
                            while($stmt= sqlsrv_fetch_array($registros)) {
                                $resultado[] = $stmt;                     
                            }
                            return $resultado;
                    }
            }            
        }

        public function listar_observaciones($consecutivo){
            $cn = new Conectarserver;

            $sql1= "SELECT do.consecutivo, do.observacion, do.fecha_creacion, do.usu_id , u.usu_nombres, u.usu_apellidos
                    FROM fmv_documento_observ do, fmv_usuario u
                    WHERE do.consecutivo = '$consecutivo' AND
                    u.usu_id = do.usu_id ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){                
                $query = "SELECT do.consecutivo, do.observacion, do.fecha_creacion, do.usu_id , u.usu_nombres, u.usu_apellidos
                            FROM fmv_documento_observ do, fmv_usuario u
                            WHERE do.consecutivo = '$consecutivo' AND
                            u.usu_id = do.usu_id";
                $registros = sqlsrv_query($cn->getConecta(), $query);
                    if( $registros === false ){
                        echo "Error al ejecutar consulta.</br>";
                    }  else {
                            while($stmt= sqlsrv_fetch_array($registros)) {
                                $resultado[] = $stmt;                     
                            }
                            return $resultado;
                    }
            }            
        }

        public function aprobar_novedades_detalle($consecutivo, $nvd_id, $producto, $observacion, $usu_id){
            $cn = new Conectarserver;

            $sql="INSERT INTO fmv_documentotmp_detalle (consecutivo, nvd_id, nvd_producto_id, estado, observacion, nvd_fecha_creacion, usu_id)
                VALUES ($consecutivo, $nvd_id, $producto,'APROBADO', '$observacion', GETDATE(), '$usu_id')";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Agregado correctamente";
            }else{
                echo "No Agregado";
            }
            
        }

        public function aprobar_novedades_detalle1($consecutivo, $nvd_id, $producto, $observacion, $usu_id, $orden){
            $cn = new Conectarserver;

            if ( isset($orden) ) {
                $sql="INSERT INTO fmv_documentotmp_detalle (consecutivo, nvd_id, nvd_producto_id, estado, observacion, nvd_fecha_creacion, usu_id)
                VALUES ($consecutivo, $nvd_id, $producto,'TRANSFORMACION', '$observacion', GETDATE(), '$usu_id')";
            } else {
                $sql="INSERT INTO fmv_documentotmp_detalle (consecutivo, nvd_id, nvd_producto_id, estado, observacion, nvd_fecha_creacion, usu_id)
                VALUES ($consecutivo, $nvd_id, $producto,'INGRESADO', '$observacion', GETDATE(), '$usu_id')";
            }
            
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Agregado correctamente";
            }else{
                echo "No Agregado";
            }
            
        }

        public function rechazar_novedades_detalle($consecutivo,$nvd_id, $producto, $observacion, $usu_id){
            $cn = new Conectarserver;
            $sql="INSERT INTO fmv_documentotmp_detalle (consecutivo, nvd_id, nvd_producto_id, estado, observacion, nvd_fecha_creacion, usu_id)
            VALUES ($consecutivo, $nvd_id, $producto,'RECHAZADO', '$observacion', GETDATE(), '$usu_id')";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Agregado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Agregado";
            }
            
        }

        public function update_novedades_detalle($nvd_id, $consecutivo,$producto, $observacion, $usu_id){
            $cn = new Conectarserver;
            $sql="INSERT INTO fmv_documentotmp_detalle (nvd_id, consecutivo, nvd_producto_id, estado, observacion, nvd_fecha_creacion, usu_id)
            VALUES ($nvd_id, $consecutivo, $producto,'EXPORTADO', '$observacion', GETDATE(), '$usu_id')";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Agregado correctamente \n";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Agregado \n";
            }
            
        }

        public function aprobado2($consecutivo){
            $cn = new Conectarserver;

                $query = "SELECT DISTINCT tnv_id FROM fmv_documentotmp 
                           WHERE consecutivo = '$consecutivo' AND estado IN ('APROBADO', 'EXPORTADO')";
                $registros = sqlsrv_query($cn->getConecta(), $query);
                    
                    if( $registros === false ){
                        echo "Error al ejecutar consulta.</br>";
                    }else{
                            while($stmt= sqlsrv_fetch_array($registros)) {
                                $resultado[] = $stmt;                     
                            }
                            return $resultado;
                    }     
            
        }

        public function aprobado($consecutivo){
            $cn = new Conectarserver;

            $sql1= "SELECT * FROM fmv_documentotmp WHERE tnv_id IN ('104', '105', '107', '108')
            AND consecutivo = '$consecutivo' AND estado <> 'APROBADO' ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){
                echo "0";
            }else{
                echo "1";       
            }
            
        }

        public function rechazo_producto($consecutivo){
            $cn = new Conectarserver;

            $sql1= "SELECT * FROM fmv_documentotmp WHERE tnv_id IN ('104', '105', '107', '108')
            AND consecutivo = '$consecutivo' AND estado = 'EXPORTADO' ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){
                echo "0";
            }else{
                echo "1";       
            }
            
        }

        public function dev_total($consecutivo, $observaciones){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documento SET 
                    observacion = '$observaciones',
                    estado = 'REVISION'
                    WHERE consecutivo = '$consecutivo' 
                ";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Doc Dv Total correctamente";
            }else{
                echo"No Dv Total";                    
            }
            
        }

        public function detalle_dev_total($consecutivo, $concepto2, $observacion2){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documentotmp SET 
                    estado = 'EXPORTADO',
                    con_id = '$concepto2',
                    tnv_id = '104',
                    nvd_cantidad_afectada = nvd_cantidad_facturada,
                    nvd_cantidad_recibir = 0,
                    observacion = '$observacion2',
                    tipo_dv = 1
                    WHERE consecutivo = '$consecutivo' 
                ";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Detalle DV totalmente correctamente";
            }else{
                echo"Detalle DV No Anulado";                    
            }
            
        }

        public function aprobado_devolucion($consecutivo, $usuario){
            $cn = new Conectarserver;

            try{
                sqlsrv_begin_transaction($cn->getConecta()); // Iniciar la transacción

                $query = "SELECT tipo FROM fmv_documento WHERE consecutivo = '$consecutivo'";
                $params = array();
                $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
                if( $reg === false ){
                    echo "Error al ejecutar consulta.</br>";
                }else{
                    while($stmt= sqlsrv_fetch_array($reg)) {  
                        $tipo = $stmt["tipo"];                    
                    }
                }

                if($tipo == '501'){

                    $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '104' ";
                    $params = array($consecutivo);
                    $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                    $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
                    if( $reg === false ){
                        throw new Exception("Error al ejecutar consulta.");
                    }else{
                        while($stmt= sqlsrv_fetch_array($reg)) {
                            $tecnocarnes = $stmt["tecnocarnes"];
                        }
                    }

                    if($tecnocarnes == NULL){

                        $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                            nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                            condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                            retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                            notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                            exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                            Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                            Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                            Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, RangoResolucion,
                            Nit_Empresa, Codigo_Direccion_Empresa)

                            (SELECT '2' AS SW, '1114' AS TIPO, '1114' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                            fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                            t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                            0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, td.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                            '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                            'S' AS exportado, 'DP' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                            d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                            td.telefono_2 AS Telefono_De_Envio_2, 'N' AS Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '$tipo' AS Tipo_Docto_Base, 
                            '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 'DP 0 0' AS RangoResolucion,
                            d.Nit_Empresa, d.Codigo_Direccion_Empresa

                            FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                            WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '1114' AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                            cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                            
                        $stmt =  sqlsrv_prepare($cn->getConecta(), $sql);                            
                            if(!sqlsrv_execute($stmt)){
                                throw new Exception("Error con Doc Devolucion 501");                                
                            }else{
                                echo"Doc Devolucion 501 Creada Correctamente\n";
                            }

                        $sql1="INSERT INTO Documentos_Lin
                            (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                            IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                            Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                            Valor_Comision_Vendedor, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                            Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                            Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                            Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                            Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, Bodega, IdOtroImpuesto, TarifaOtroImpuesto)

                            (SELECT '2' AS sw, '1114' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, dl.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base, dl.Numero_Lote AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dl.Cantidad_Facturada AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dl.Cantidad_Facturada AS Cantidad_Orden, 
                            dl.Costo_Unitario, dl.Valor_Unitario, dl.Valor_Impuesto, dl.Porcentaje_Impuesto, dl.Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            dl.IdBodega AS IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, dl.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            dl.Bodega AS Bodega, dl.IdOtroImpuesto, dl.TarifaOtroImpuesto
                                                            
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, Documentos_Lin dl
                                        
                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND c.tipo = '1114' AND
                            dt.consecutivo = fd.consecutivo AND 
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = dl.tipo AND dt.fac_id = dl.Numero_Documento AND dl.idproducto = dt.nvd_producto_id)";
                            
                        $stmt =  sqlsrv_prepare($cn->getConecta(), $sql1);
                            if(!sqlsrv_execute($stmt)){
                                throw new Exception("Error DocLin Dev 501");
                            }else{
                                echo"DocLin Dev 501 Creado Correctamente \n";
                            }
                            
                        $sql2="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '1114' ";
                        $stmt =  sqlsrv_prepare($cn->getConecta(), $sql2);                                
                        if(!sqlsrv_execute($stmt)){
                            throw new Exception("Error al actualizar Consecutivo Dev 501");                         
                        }else{
                            echo"Consecutivo DEV 501 Actualizado correctamente \n";
                        }
                    
                        $sql3="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '1114'), tipo2='1114' WHERE tnv_id = '104' AND consecutivo = '$consecutivo' ";
                        $stmt =  sqlsrv_prepare($cn->getConecta(), $sql3);                                
                        if(!sqlsrv_execute($stmt)){
                            throw new Exception("Error No se Actualizo #Doc Tecnocarnes 501 ");          
                        }else{
                            echo"Se Actualizo #Doc Tecnocarnes 501 \n";
                        }

                        $sql4="UPDATE Documentos SET
                            valor_total = (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto))
                            FROM  Documentos_Lin DL, fmv_documentotmp dt
                            WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1114' AND dt.nvd_producto_id = DL.IdProducto),
                            Total_Items = (SELECT COUNT(*) 
                            FROM  Documentos_Lin DL, fmv_documentotmp dt
                            WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1114' AND dt.nvd_producto_id = DL.IdProducto),
                            descuento_1 = (SELECT SUM(ROUND((DL.Cantidad_Facturada * DL.Valor_Unitario) * (DL.Porcentaje_Descuento_1 / 100), 2)) 
                            FROM  Documentos_Lin DL, fmv_documentotmp dt
                            WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1114' AND dt.nvd_producto_id = DL.IdProducto),
                            Valor_impuesto = (SELECT SUM(((DL.Cantidad_Facturada * DL.Valor_Unitario) * (1 - DL.Porcentaje_Descuento_1 / 100)) * (DL.Porcentaje_Impuesto / 100))
                            FROM  Documentos_Lin DL, fmv_documentotmp dt
                            WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1114' AND dt.nvd_producto_id = DL.IdProducto)
                            WHERE tipo = '1114' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '1114' ) ";
                        
                        $stmt =  sqlsrv_prepare($cn->getConecta(), $sql4);
                        if(!sqlsrv_execute($stmt)){
                            throw new Exception("Error No se Actualizo el Valor Total");
                        }else{
                            echo"Valor Total Actualizado correctamente \n";
                        }

                        /******** Esta parte es para ejecutar el procedimiento almacenado y mover inventario ********/

                        // Obtener parámetros del tipo de documento
                        $sqlTipoDoc = "SELECT * FROM TblTipoDoctos WHERE idTipoDoctos = 1114";
                        $stmtTipoDoc = sqlsrv_query($cn->getConecta(), $sqlTipoDoc);
                        
                        if ($stmtTipoDoc === false) {
                            throw new Exception("Error al consultar tipo de documento: " . print_r(sqlsrv_errors(), true));
                        }

                        // Obtener los valores de los parámetros
                        if ($rowTipoDocParams = sqlsrv_fetch_array($stmtTipoDoc, SQLSRV_FETCH_ASSOC)) {
                            $idBodega = $rowTipoDocParams['IdBodega'];
                            $idBodegaOrigen = $rowTipoDocParams['IdBodegaOrigen'];
                            $sw = $rowTipoDocParams['tipo'];
                        } else {
                            die("No se encontraron los valores de los parámetros");
                        }

                         // Consultar todos los productos del documento
                         $sqlProductos = "SELECT dl.*, YEAR(dl.Fecha_Documento) AS Año, MONTH(dl.Fecha_Documento) AS Mes
                                            FROM Documentos_Lin dl 
                                            INNER JOIN fmv_documentotmp dt ON dl.tipo = dt.tipo2 
                                            AND dl.Numero_Documento = dt.tecnocarnes
                                            AND dt.nvd_producto_id = dl.IdProducto
                                            WHERE dt.consecutivo = ? 
                                            AND dl.tipo = '1114' ";
                        $stmtProductos = sqlsrv_query($cn->getConecta(), $sqlProductos, [$consecutivo]);

                        if ($stmtProductos === false) {
                            throw new Exception("Error al consultar productos: " . print_r(sqlsrv_errors(), true));
                        }

                        // Preparar la llamada al procedimiento almacenado
                        $sqlUpdateStock = "EXEC UPDATE_PRODUCTO_STO @BODEGA_1=?, @IDPRODUCTO_2=?, @ANO_3=?, @MES_4=?, @CANTIDAD_5=?, @VALOR_6=?, @COSTO_7=?, @SW_8=?, @BODEGA_ORIGEN_9=?";

                        // Procesar cada producto
                        while ($producto = sqlsrv_fetch_array($stmtProductos, SQLSRV_FETCH_ASSOC)) {
                            $params = [
                                $idBodega,
                                $producto['IdProducto'],
                                $producto['Año'],
                                $producto['Mes'],
                                $producto['Cantidad_Facturada'],
                                0,
                                0,
                                $sw,
                                $idBodegaOrigen
                            ];
                            
                            $stmt = sqlsrv_prepare($cn->getConecta(), $sqlUpdateStock, $params);

                            if ($stmt === false) {
                                throw new Exception("Error al preparar actualización de stock para producto " . $producto['IdProducto']);
                            }

                            if (!sqlsrv_execute($stmt)) {
                                throw new Exception("Error al ejecutar actualización de stock para producto " . $producto['IdProducto'] . ": " . print_r(sqlsrv_errors(), true));
                            }
                            
                            echo "Inventario actualizado para producto " . $producto['IdProducto'] . "\n";
                        }

                        /*******************FIN PROCEDIMIENTO ALMACENADO***************************************/

                    }else{
                        echo "Ya Tiene Novedades Realizadas";
                    }
                        
                }elseif($tipo == '1301'){

                    $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '104' ";
                    $params = array($consecutivo);
                    $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                    $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
                    if( $reg === false ){
                        throw new Exception("Error al ejecutar consulta.");
                    }else{
                        while($stmt= sqlsrv_fetch_array($reg)) {
                            $tecnocarnes = $stmt["tecnocarnes"];
                        }
                    }

                    if($tecnocarnes == NULL){

                        $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                            nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                            condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                            retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                            notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                            exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                            Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                            Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                            Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, RangoResolucion,
                            Nit_Empresa, Codigo_Direccion_Empresa)

                            (SELECT '2' AS SW, '1302' AS TIPO, '1302' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                            fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                            t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                            0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, td.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                            '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                            'S' AS exportado, 'DZ' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                            d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                            td.telefono_2 AS Telefono_De_Envio_2, 'N' AS Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '$tipo' AS Tipo_Docto_Base, 
                            '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 'DZ 0 0' AS RangoResolucion,
                            d.Nit_Empresa, d.Codigo_Direccion_Empresa

                            FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                            WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '1302' AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                            cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                            
                            if(sqlsrv_execute($registros)){
                                echo"DEVOLUCION 1301 Agregado correctamente \n";                              
                            }else{
                                throw new Exception("DEVOLUCION 1301 No Agregado ");
                            }

                        $sql1="INSERT INTO Documentos_Lin
                            (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                            IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                            Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                            Valor_Comision_Vendedor, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                            Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                            Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                            Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                            Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, Bodega, IdOtroImpuesto, TarifaOtroImpuesto)
                
                            /*(SELECT '2' AS sw, '1302' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base, '0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.nvd_cantidad_afectada AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                            vd.Costo_Unitario, vd.Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, vd.Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            vd.IdBodega AS IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            vd.IdBodega AS Bodega, vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                                        
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd
                
                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND c.tipo = '1302' AND
                            dt.consecutivo = fd.consecutivo AND 
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)*/

                            (SELECT '2' AS sw, '1302' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, dl.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base, dl.Numero_Lote AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dl.Cantidad_Facturada AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dl.Cantidad_Facturada AS Cantidad_Orden, 
                            dl.Costo_Unitario, dl.Valor_Unitario, dl.Valor_Impuesto, dl.Porcentaje_Impuesto, dl.Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            dl.IdBodega AS IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, dl.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            dl.Bodega AS Bodega, dl.IdOtroImpuesto, dl.TarifaOtroImpuesto
                                                                
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, Documentos_Lin dl
                                        
                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND c.tipo = '1302' AND
                            dt.consecutivo = fd.consecutivo AND 
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = dl.tipo AND dt.fac_id = dl.Numero_Documento AND dl.idproducto = dt.nvd_producto_id)
                            
                            ";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql1);                                
                            if(sqlsrv_execute($registros)){
                                echo"DV 1301 aprobado detalle correctamente \n";                                    
                            }else{
                                throw new Exception("DV 1301 No aprobado detalle");
                            } 
                            
                        $sql2="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '1302' ";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql2);                                    
                        if(sqlsrv_execute($registros)){
                            echo"No Actualizado consecutivo DEV 1301 \n";                            
                        }else{
                            throw new Exception("Consecutivo DEV 1301 Actualizado correctamente");
                        }
                    
                        $sql3="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '1302'), tipo2='1302' WHERE tnv_id = '104' AND consecutivo = '$consecutivo' ";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql3);                                    
                        if(sqlsrv_execute($registros)){
                            echo"Se Actualizo #Doc Tecnocarnes 1301 \n";                            
                        }else{
                            throw new Exception("No se Actualizo #Doc Tecnocarnes 1301");
                        }

                        $sql4="UPDATE Documentos SET
                        valor_total = (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto))
                        FROM  Documentos_Lin DL, fmv_documentotmp dt
                        WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1302' AND dt.nvd_producto_id = DL.IdProducto),
                        Total_Items = (SELECT COUNT(*) 
                        FROM  Documentos_Lin DL, fmv_documentotmp dt
                        WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1302' AND dt.nvd_producto_id = DL.IdProducto),
                        valor_aplicado = (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto))
                        FROM  Documentos_Lin DL, fmv_documentotmp dt
                        WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1302' AND dt.nvd_producto_id = DL.IdProducto),
                        descuento_1 = (SELECT SUM(ROUND((DL.Cantidad_Facturada * DL.Valor_Unitario) * (DL.Porcentaje_Descuento_1 / 100), 2)) 
                        FROM  Documentos_Lin DL, fmv_documentotmp dt
                        WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1302' AND dt.nvd_producto_id = DL.IdProducto),
                        Valor_impuesto = (SELECT SUM(((DL.Cantidad_Facturada * DL.Valor_Unitario) * (1 - DL.Porcentaje_Descuento_1 / 100)) * (DL.Porcentaje_Impuesto / 100))
                        FROM  Documentos_Lin DL, fmv_documentotmp dt
                        WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1302' AND dt.nvd_producto_id = DL.IdProducto)
                        WHERE tipo = '1302' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '1302' ) ";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql4);                                    
                        if(sqlsrv_execute($registros)){
                            echo"Valor Total Actualizado correctamente \n";
                        }else{
                            throw new Exception("No Actualizado Valor Total");
                        }

                        
                        /******** Esta parte es para ejecutar el procedimiento almacenado y mover inventario ********/

                        // Obtener parámetros del tipo de documento
                        $sqlTipoDoc = "SELECT * FROM TblTipoDoctos WHERE idTipoDoctos = 1302";
                        $stmtTipoDoc = sqlsrv_query($cn->getConecta(), $sqlTipoDoc);
                        
                        if ($stmtTipoDoc === false) {
                            throw new Exception("Error al consultar tipo de documento: " . print_r(sqlsrv_errors(), true));
                        }

                        // Obtener los valores de los parámetros
                        if ($rowTipoDocParams = sqlsrv_fetch_array($stmtTipoDoc, SQLSRV_FETCH_ASSOC)) {
                            $idBodega = $rowTipoDocParams['IdBodega'];
                            $idBodegaOrigen = $rowTipoDocParams['IdBodegaOrigen'];
                            $sw = $rowTipoDocParams['tipo'];
                        } else {
                            die("No se encontraron los valores de los parámetros");
                        }

                         // Consultar todos los productos del documento
                         $sqlProductos = "SELECT dl.*, YEAR(dl.Fecha_Documento) AS Año, MONTH(dl.Fecha_Documento) AS Mes
                                            FROM Documentos_Lin dl 
                                            INNER JOIN fmv_documentotmp dt ON dl.tipo = dt.tipo2 
                                            AND dl.Numero_Documento = dt.tecnocarnes
                                            AND dt.nvd_producto_id = dl.IdProducto
                                            WHERE dt.consecutivo = ? 
                                            AND dl.tipo = '1302' ";
                        $stmtProductos = sqlsrv_query($cn->getConecta(), $sqlProductos, [$consecutivo]);

                        if ($stmtProductos === false) {
                            throw new Exception("Error al consultar productos: " . print_r(sqlsrv_errors(), true));
                        }

                        // Preparar la llamada al procedimiento almacenado
                        $sqlUpdateStock = "EXEC UPDATE_PRODUCTO_STO @BODEGA_1=?, @IDPRODUCTO_2=?, @ANO_3=?, @MES_4=?, @CANTIDAD_5=?, @VALOR_6=?, @COSTO_7=?, @SW_8=?, @BODEGA_ORIGEN_9=?";

                        // Procesar cada producto
                        while ($producto = sqlsrv_fetch_array($stmtProductos, SQLSRV_FETCH_ASSOC)) {
                            $params = [
                                $idBodega,
                                $producto['IdProducto'],
                                $producto['Año'],
                                $producto['Mes'],
                                $producto['Cantidad_Facturada'],
                                0,
                                0,
                                $sw,
                                $idBodegaOrigen
                            ];
                            
                            $stmt = sqlsrv_prepare($cn->getConecta(), $sqlUpdateStock, $params);

                            if ($stmt === false) {
                                throw new Exception("Error al preparar actualización de stock para producto " . $producto['IdProducto']);
                            }

                            if (!sqlsrv_execute($stmt)) {
                                throw new Exception("Error al ejecutar actualización de stock para producto " . $producto['IdProducto'] . ": " . print_r(sqlsrv_errors(), true));
                            }
                            
                            echo "Inventario actualizado para producto " . $producto['IdProducto'] . "\n";
                        }

                        /*******************FIN PROCEDIMIENTO ALMACENADO***************************/

                    }else{
                        echo "Ya Tiene Novedades Realizadas";
                    }

                }elseif($tipo == '224'){

                    $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '104' ";
                    $params = array($consecutivo);
                    $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                    $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
                    if( $reg === false ){
                        throw new Exception("Error al ejecutar consulta.");
                    }else{
                        while($stmt= sqlsrv_fetch_array($reg)) {
                            $tecnocarnes = $stmt["tecnocarnes"];
                        }
                    }

				    if($tecnocarnes == NULL){

                        $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                            nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                            condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                            retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                            notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                            exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                            Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                            Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                            Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, RangoResolucion,
                            Nit_Empresa, Codigo_Direccion_Empresa)

                            (SELECT '12' AS SW, '225' AS TIPO, '225' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                            fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                            t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                            0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, td.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                            '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                            'S' AS exportado, '0' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                            d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                            td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '$tipo' AS Tipo_Docto_Base, 
                            '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '03/10/2019' AS FechaResolucion, '0 0 0' AS RangoResolucion,
                            d.Nit_Empresa, d.Codigo_Direccion_Empresa

                            FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                            WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '225' AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                            cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                            
                            if(sqlsrv_execute($registros)){
                                echo"Devolucion 224 Agregado correctamente \n";                               
                            }else{
                                throw new Exception("Devolucion 224 No Agregado");
                            }

                        $sql1="INSERT INTO Documentos_Lin
                            (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                            IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                            Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                            Valor_Comision_Vendedor, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                            Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                            Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                            Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                            Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, IdOtroImpuesto, TarifaOtroImpuesto)
                
                            /*(SELECT '12' AS sw, '225' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base, '0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.nvd_cantidad_afectada AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                            vd.Costo_Unitario, vd.Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, vd.Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            1 AS IdBodega, '' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                                        
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd
                
                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND c.tipo = '225' AND
                            dt.consecutivo = fd.consecutivo AND 
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)*/

                            (SELECT '12' AS sw, '225' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, dl.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base, dl.Numero_Lote AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dl.Cantidad_Facturada AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dl.Cantidad_Facturada AS Cantidad_Orden, 
                            dl.Costo_Unitario, dl.Valor_Unitario, dl.Valor_Impuesto, dl.Porcentaje_Impuesto, dl.Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            dl.IdBodega AS IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, dl.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            dl.Bodega AS Bodega, dl.IdOtroImpuesto, dl.TarifaOtroImpuesto
                                                                
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, Documentos_Lin dl
                                        
                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND c.tipo = '225' AND
                            dt.consecutivo = fd.consecutivo AND 
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = dl.tipo AND dt.fac_id = dl.Numero_Documento AND dl.idproducto = dt.nvd_producto_id)
                            
                            ";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql1);                                
                            if(sqlsrv_execute($registros)){
                                echo"DV 224 aprobado detalle correctamente \n";                                    
                            }else{
                                throw new Exception("DV 224 No aprobado detalle");
                            } 
                            
                        $sql2="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '225' ";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql2);                                    
                        if(sqlsrv_execute($registros)){
                            echo"No Actualizado consecutivo DEV 224 \n";                            
                        }else{
                            throw new Exception("Consecutivo DEV 224 Actualizado correctamente");
                        }
                    
                        $sql3="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '225'), tipo2='225' WHERE tnv_id = '104' AND consecutivo = '$consecutivo' ";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql3);                                    
                        if(sqlsrv_execute($registros)){
                            echo"Se Actualizo #Doc Tecnocarnes 224 \n";                            
                        }else{
                            throw new Exception("No se Actualizo #Doc Tecnocarnes 224");
                        }

                        $sql4="UPDATE Documentos SET valor_total = 
                        (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                        FROM  Documentos_Lin DL, fmv_documentotmp dt
                        WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='225' AND dt.nvd_producto_id = DL.IdProducto)
                        WHERE tipo = '225' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '225' ) ";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql4);                                        
                        if(sqlsrv_execute($registros)){
                            echo"Valor Total Actualizado correctamente \n";
                        }else{
                            throw new Exception("No Actualizado Valor Total");
                        }

                        /******** Esta parte es para ejecutar el procedimiento almacenado y mover inventario ********/

                        // Obtener parámetros del tipo de documento
                        $sqlTipoDoc = "SELECT * FROM TblTipoDoctos WHERE idTipoDoctos = 225";
                        $stmtTipoDoc = sqlsrv_query($cn->getConecta(), $sqlTipoDoc);
                        
                        if ($stmtTipoDoc === false) {
                            throw new Exception("Error al consultar tipo de documento: " . print_r(sqlsrv_errors(), true));
                        }

                        // Obtener los valores de los parámetros
                        if ($rowTipoDocParams = sqlsrv_fetch_array($stmtTipoDoc, SQLSRV_FETCH_ASSOC)) {
                            $idBodega = $rowTipoDocParams['IdBodega'];
                            $idBodegaOrigen = $rowTipoDocParams['IdBodegaOrigen'];
                            $sw = $rowTipoDocParams['tipo'];
                        } else {
                            die("No se encontraron los valores de los parámetros");
                        }

                         // Consultar todos los productos del documento
                         $sqlProductos = "SELECT dl.*, YEAR(dl.Fecha_Documento) AS Año, MONTH(dl.Fecha_Documento) AS Mes
                                            FROM Documentos_Lin dl 
                                            INNER JOIN fmv_documentotmp dt ON dl.tipo = dt.tipo2 
                                            AND dl.Numero_Documento = dt.tecnocarnes
                                            AND dt.nvd_producto_id = dl.IdProducto
                                            WHERE dt.consecutivo = ? 
                                            AND dl.tipo = '225' ";
                        $stmtProductos = sqlsrv_query($cn->getConecta(), $sqlProductos, [$consecutivo]);

                        if ($stmtProductos === false) {
                            throw new Exception("Error al consultar productos: " . print_r(sqlsrv_errors(), true));
                        }

                        // Preparar la llamada al procedimiento almacenado
                        $sqlUpdateStock = "EXEC UPDATE_PRODUCTO_STO @BODEGA_1=?, @IDPRODUCTO_2=?, @ANO_3=?, @MES_4=?, @CANTIDAD_5=?, @VALOR_6=?, @COSTO_7=?, @SW_8=?, @BODEGA_ORIGEN_9=?";

                        // Procesar cada producto
                        while ($producto = sqlsrv_fetch_array($stmtProductos, SQLSRV_FETCH_ASSOC)) {
                            $params = [
                                $idBodega,
                                $producto['IdProducto'],
                                $producto['Año'],
                                $producto['Mes'],
                                $producto['Cantidad_Facturada'],
                                0,
                                0,
                                $sw,
                                $idBodegaOrigen
                            ];
                            
                            $stmt = sqlsrv_prepare($cn->getConecta(), $sqlUpdateStock, $params);

                            if ($stmt === false) {
                                throw new Exception("Error al preparar actualización de stock para producto " . $producto['IdProducto']);
                            }

                            if (!sqlsrv_execute($stmt)) {
                                throw new Exception("Error al ejecutar actualización de stock para producto " . $producto['IdProducto'] . ": " . print_r(sqlsrv_errors(), true));
                            }
                            
                            echo "Inventario actualizado para producto " . $producto['IdProducto'] . "\n";
                        }

                        /*******************FIN PROCEDIMIENTO ALMACENADO***************************/

                    }else{
                        echo "Ya Tiene Novedades Realizadas";
                    }
                                                    
                }elseif($tipo == '1352'){

                    $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '104' ";
                    $params = array($consecutivo);
                    $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                    $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
                    if( $reg === false ){
                        throw new Exception("Error al ejecutar consulta.");
                    }else{
                        while($stmt= sqlsrv_fetch_array($reg)) {
                            $tecnocarnes = $stmt["tecnocarnes"];
                        }
                    }

				    if($tecnocarnes == NULL){

                        $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                            nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                            condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                            retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                            notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                            exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                            Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                            Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                            Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, RangoResolucion,
                            Nit_Empresa, Codigo_Direccion_Empresa)

                            (SELECT '12' AS SW, '1344' AS TIPO, '1344' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                            fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                            t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_re1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                            0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, td.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                            '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                            'S' AS exportado, '0' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                            d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                            td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '$tipo' AS Tipo_Docto_Base, 
                            '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '03/10/2019' AS FechaResolucion, '0 0 0' AS RangoResolucion,
                            d.Nit_Empresa, d.Codigo_Direccion_Empresa

                            FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                            WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '1344' AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                            cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                            
                            if(sqlsrv_execute($registros)){
                                echo"DEVOLUCION 1344 Agregado correctamente \n";                                
                            }else{
                                throw new Exception("DEVOLUCION 1344 No Agregado");
                            }

                        $sql1="INSERT INTO Documentos_Lin
                            (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                            IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                            Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                            Valor_Comision_Vendedor, Bodega, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                            Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                            Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                            Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                            Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, IdOtroImpuesto, TarifaOtroImpuesto)
                
                            (SELECT t.tipo AS sw, '1344' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base, '0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.nvd_cantidad_afectada AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                            vd.Costo_Unitario, vd.Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, vd.Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            vd.Bodega, vd.IdBodega, '' AS Maneja_Inventario, 'S' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                                        
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd, TblTipoDoctos t
                
                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND c.tipo = '1344' AND t.idTipoDoctos = '1344' AND
                            dt.consecutivo = fd.consecutivo AND 
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)
                            
                            /*(SELECT '16' AS sw, '1344' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, dl.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base, dl.Numero_Lote AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dl.Cantidad_Facturada AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dl.Cantidad_Facturada AS Cantidad_Orden, 
                            dl.Costo_Unitario, dl.Valor_Unitario, dl.Valor_Impuesto, dl.Porcentaje_Impuesto, dl.Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            dl.IdBodega AS IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, dl.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            dl.IdBodega AS Bodega, dl.IdOtroImpuesto, dl.TarifaOtroImpuesto
                                                                
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, Documentos_Lin dl
                                        
                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND c.tipo = '1344' AND
                            dt.consecutivo = fd.consecutivo AND 
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = dl.tipo AND dt.fac_id = dl.Numero_Documento AND dl.idproducto = dt.nvd_producto_id)*/
                            
                            ";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql1);                                
                            if(sqlsrv_execute($registros)){
                                echo"DV 1344 aprobado detalle correctamente \n";
                            }else{
                                throw new Exception("DV 1344 No aprobado detalle");
                            } 
                                
                        $sql2="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '1344' ";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql2);                                        
                        if(sqlsrv_execute($registros)){
                            echo"No Actualizado consecutivo DEV 1344 \n";                            
                        }else{
                            throw new Exception("Consecutivo DEV 1344 Actualizado correctamente");
                        }
                            
                        $sql3="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '1344'), tipo2='1344' WHERE tnv_id = '104' AND consecutivo = '$consecutivo' ";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql3);                                        
                        if(sqlsrv_execute($registros)){
                            echo"Se Actualizo #Doc Tecnocarnes 1344 \n";                            
                        }else{
                            throw new Exception("No se Actualizo #Doc Tecnocarnes 1344");
                        }

                        $sql4="UPDATE Documentos SET valor_total = 
                            (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                            FROM  Documentos_Lin DL, fmv_documentotmp dt
                            WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1344' AND dt.nvd_producto_id = DL.IdProducto)
                            WHERE tipo = '1344' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '1344' ) ";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql4);                                        
                        if(sqlsrv_execute($registros)){
                            echo"Valor Total Actualizado correctamente \n";
                        }else{
                            throw new Exception("No Actualizado Valor Total");
                        }

                        /******** Esta parte es para ejecutar el procedimiento almacenado y mover inventario ********/

                        // Obtener parámetros del tipo de documento
                        $sqlTipoDoc = "SELECT * FROM TblTipoDoctos WHERE idTipoDoctos = 1344";
                        $stmtTipoDoc = sqlsrv_query($cn->getConecta(), $sqlTipoDoc);
                        
                        if ($stmtTipoDoc === false) {
                            throw new Exception("Error al consultar tipo de documento: " . print_r(sqlsrv_errors(), true));
                        }

                        // Obtener los valores de los parámetros
                        if ($rowTipoDocParams = sqlsrv_fetch_array($stmtTipoDoc, SQLSRV_FETCH_ASSOC)) {
                            $idBodega = $rowTipoDocParams['IdBodega'];
                            $idBodegaOrigen = $rowTipoDocParams['IdBodegaOrigen'];
                            $sw = $rowTipoDocParams['tipo'];
                        } else {
                            die("No se encontraron los valores de los parámetros");
                        }

                         // Consultar todos los productos del documento
                         $sqlProductos = "SELECT dl.*, YEAR(dl.Fecha_Documento) AS Año, MONTH(dl.Fecha_Documento) AS Mes
                                            FROM Documentos_Lin dl 
                                            INNER JOIN fmv_documentotmp dt ON dl.tipo = dt.tipo2 
                                            AND dl.Numero_Documento = dt.tecnocarnes
                                            AND dt.nvd_producto_id = dl.IdProducto
                                            WHERE dt.consecutivo = ? 
                                            AND dl.tipo = '1344' ";
                        $stmtProductos = sqlsrv_query($cn->getConecta(), $sqlProductos, [$consecutivo]);

                        if ($stmtProductos === false) {
                            throw new Exception("Error al consultar productos: " . print_r(sqlsrv_errors(), true));
                        }

                        // Preparar la llamada al procedimiento almacenado
                        $sqlUpdateStock = "EXEC UPDATE_PRODUCTO_STO @BODEGA_1=?, @IDPRODUCTO_2=?, @ANO_3=?, @MES_4=?, @CANTIDAD_5=?, @VALOR_6=?, @COSTO_7=?, @SW_8=?, @BODEGA_ORIGEN_9=?";

                        // Procesar cada producto
                        while ($producto = sqlsrv_fetch_array($stmtProductos, SQLSRV_FETCH_ASSOC)) {
                            $params = [
                                $idBodega,
                                $producto['IdProducto'],
                                $producto['Año'],
                                $producto['Mes'],
                                $producto['Cantidad_Facturada'],
                                0,
                                0,
                                $sw,
                                $idBodegaOrigen
                            ];
                            
                            $stmt = sqlsrv_prepare($cn->getConecta(), $sqlUpdateStock, $params);

                            if ($stmt === false) {
                                throw new Exception("Error al preparar actualización de stock para producto " . $producto['IdProducto']);
                            }

                            if (!sqlsrv_execute($stmt)) {
                                throw new Exception("Error al ejecutar actualización de stock para producto " . $producto['IdProducto'] . ": " . print_r(sqlsrv_errors(), true));
                            }
                            
                            echo "Inventario actualizado para producto " . $producto['IdProducto'] . "\n";
                        }

                        /*******************FIN PROCEDIMIENTO ALMACENADO***************************/

                    }else{
                        echo "Ya Tiene Novedades Realizadas";
                    }
                }

                sqlsrv_commit($cn->getConecta()); // Confirmar la transacción si todo ha ido bien

               echo "Transacción completada correctamente.";

               // Cerrar la conexión
               sqlsrv_close($cn->getConecta());
            
            }catch (Exception $e) {
                sqlsrv_rollback($cn->getConecta()); // Deshacer la transacción en caso de error
                $errorMessage = $e->getMessage();
                echo "Error: " . $errorMessage;
            }
            
        }

        public function aprobado_merma($consecutivo, $usuario){
            $cn = new Conectarserver;

            try{

                $conexion = $cn->getConecta();
                sqlsrv_begin_transaction($conexion);

                //sqlsrv_begin_transaction($cn->getConecta()); // Iniciar la transacción
                
                $query = "SELECT TOP(1) tipo FROM fmv_documento WHERE consecutivo = ?";
                $params = array($consecutivo);
                $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                $reg = sqlsrv_query($conexion, $query, $params, $options);
                if( $reg === false ){
                    throw new Exception("Error al ejecutar consulta: " . print_r(sqlsrv_errors(), true));
                }else{
                    while($stmt= sqlsrv_fetch_array($reg)) {
                        $tipo = $stmt["tipo"];
                    }
                }     
                    
                    if($tipo == '501'){

                        $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = '$consecutivo' AND tnv_id = '105' ";
                        $params = array();
                        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                        $reg = sqlsrv_query($conexion, $query, $params, $options);
                        if( $reg === false ){
                            throw new Exception("Error al ejecutar consulta: " . print_r(sqlsrv_errors(), true));
                        }else{
                            while($stmt= sqlsrv_fetch_array($reg)){
                                $tecnocarnes = $stmt["tecnocarnes"];
                            }
                        }

                        if($tecnocarnes == NULL){

                            $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                            nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                            condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                            retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                            notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                            exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                            Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                            Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                            Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, 
                            Nit_Empresa, Codigo_Direccion_Empresa)

                            (SELECT '17' AS SW, '1017' AS TIPO, '1017' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                            fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                            t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                            0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, d.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                            '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                            'S' AS exportado, 'FD' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                            d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                            td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '501' AS Tipo_Docto_Base, 
                            '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 
                            d.Nit_Empresa, d.Codigo_Direccion_Empresa

                            FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                            WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '1017' AND 
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                            cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                                                        
                            $registros =  sqlsrv_prepare($conexion, $sql);
                            if(sqlsrv_execute($registros)){
                                echo"Merma Agregado correctamente \n";                                
                            }else{
                                throw new Exception("Merma No Agregado");
                            }

                            $sql1="INSERT INTO Documentos_Lin
                            (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                            IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                            Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                            Valor_Comision_Vendedor, Bodega, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                            Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                            Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                            Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                            Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, IdOtroImpuesto, TarifaOtroImpuesto)

                            (SELECT '17' AS sw, '1017' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base,'0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.nvd_cantidad_afectada AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                            vd.Costo_Unitario, vd.Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, vd.Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            vd.Bodega, vd.IdBodega, '' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8, 
                            vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                                        
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd

                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '105' AND c.tipo = '1017' AND dt.estado <> 'RECHAZADO' AND
                            dt.consecutivo = fd.consecutivo AND dt.nvd_cantidad_afectada > 0 AND
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";
                            
                            $registros =  sqlsrv_prepare($conexion, $sql1);                                
                            if(sqlsrv_execute($registros)){                                    
                                echo"Merma aprobado detalle correctamente \n";
                            }else{
                                throw new Exception("Merma No aprobado detalle");
                            }

                            $sql2="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '1017' ";
                            $registros =  sqlsrv_prepare($conexion, $sql2);
                                        
                            if(sqlsrv_execute($registros)){
                                echo"Consecutivo Merma Actualizado correctamente \n";                        
                            }else{
                                throw new Exception("Consecutivo Merma No Actualizado");
                            }

                            $sql3="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '1017'), tipo2='1017'
                            WHERE tnv_id = '105' AND consecutivo = '$consecutivo' ";
                            $registros =  sqlsrv_prepare($conexion, $sql3);
                                            
                            if(sqlsrv_execute($registros)){
                                echo"Se Actualizo #Doc Tecnocarnes \n";                            
                            }else{
                                throw new Exception("No se Actualizo #Doc Tecnocarnes");
                            }
                           

                            $sql4="UPDATE Documentos SET valor_total = 
                            (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                            FROM  Documentos_Lin DL, fmv_documentotmp dt
                            WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1017' AND dt.nvd_producto_id = DL.IdProducto)
                            WHERE tipo = '1017' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '1017' ) ";
                            $registros =  sqlsrv_prepare($conexion, $sql4);
                                            
                            if(sqlsrv_execute($registros)){
                                echo"Valor Total Actualizado correctamente \n";
                            }else{
                                throw new Exception("No Actualizado Valor Total");
                            }
                            

                        }else{
                            echo "Ya Tiene Novedades Realizadas";
                        }

                    }if($tipo == '1301'){

                        $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = '$consecutivo' AND tnv_id = '105' ";
                        $params = array();
                        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                        $reg = sqlsrv_query($conexion, $query, $params, $options);
                        if( $reg === false ){
                            echo "Error al ejecutar consulta.</br>";
                        }else{
                            while($stmt= sqlsrv_fetch_array($reg)) {
                                $tecnocarnes = $stmt["tecnocarnes"];
                            }
                        }

                        if($tecnocarnes == NULL){

                            $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                            nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                            condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                            retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                            notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                            exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                            Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                            Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                            Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, 
                            Nit_Empresa, Codigo_Direccion_Empresa)

                            (SELECT '17' AS SW, '1317' AS TIPO, '1317' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                            fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                            t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                            0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, d.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                            '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                            'S' AS exportado, 'FZ' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                            d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                            td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '1301' AS Tipo_Docto_Base, 
                            '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 
                            d.Nit_Empresa, d.Codigo_Direccion_Empresa

                            FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                            WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '1317' AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            d.codigo_direccion = td.codigo_direccion AND u.usu_id = fd.usu_id AND
                            cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";

                            $registros =  sqlsrv_prepare($conexion, $sql);                            
                            if(sqlsrv_execute($registros)){
                                echo"Merma Agregado correctamente \n";                                
                            }else{
                                throw new Exception("Merma No Agregado ");
                            }

                            $sql1="INSERT INTO Documentos_Lin
                            (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                            IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                            Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                            Valor_Comision_Vendedor, Bodega, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                            Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                            Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                            Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                            Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, IdOtroImpuesto, TarifaOtroImpuesto)

                            (SELECT '17' AS sw, '1317' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base,'0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.nvd_cantidad_afectada AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                            vd.Costo_Unitario, vd.Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, vd.Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            vd.Bodega, vd.IdBodega, '' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                            
                                        
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd

                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '105' AND c.tipo = '1317' AND dt.estado <> 'RECHAZADO' AND
                            dt.consecutivo = fd.consecutivo AND dt.nvd_cantidad_afectada > 0 AND
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";
                            
                            $registros =  sqlsrv_prepare($conexion, $sql1);                                
                            if(sqlsrv_execute($registros)){
                                echo"Merma aprobado detalle correctamente \n";
                            }else{
                                throw new Exception("Merma No aprobado detalle ");
                            }

                            $sql2="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '1317' ";
                            $registros =  sqlsrv_prepare($conexion, $sql2);
                                    
                            if(sqlsrv_execute($registros)){
                                echo"Consecutivo Merma Actualizado correctamente \n";
                            }else{
                                throw new Exception("Consecutivo Merma No Actualizado");
                            }

                            $sql3="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '1317'), tipo2='1317'
                            WHERE tnv_id = '105' AND consecutivo = '$consecutivo' ";
                            $registros =  sqlsrv_prepare($conexion, $sql3);
                                        
                            if(sqlsrv_execute($registros)){
                                echo"Se Actualizo #Doc Tecnocarnes \n";                            
                            }else{
                                throw new Exception("No se Actualizo #Doc Tecnocarnes ");
                            }

                            $sql4="UPDATE Documentos SET valor_total = 
                            (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                            FROM  Documentos_Lin DL, fmv_documentotmp dt
                            WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1317' AND dt.nvd_producto_id = DL.IdProducto)
                            WHERE tipo = '1317' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '1317' ) ";
                            $registros =  sqlsrv_prepare($conexion, $sql4);
                                        
                            if(sqlsrv_execute($registros)){
                                echo"Valor Total Actualizado correctamente \n";
                            }else{
                                throw new Exception(" No Actualizado Valor Total ");
                            }

                        }else{
                            echo "Ya Tiene Novedades Realizadas";
                        }

                    }

                    sqlsrv_commit($conexion);
                    echo "Operación exitosa";

            }catch (Exception $e) {
        
                if (isset($conexion)) {
                    sqlsrv_rollback($conexion);
                }
                echo "Error: " . $e->getMessage();
            }
        }

        public function aprobado_nc($consecutivo, $usuario){
            $cn = new Conectarserver;

            try{

                sqlsrv_begin_transaction($cn->getConecta()); // Iniciar la transacción

                $query = "SELECT TOP(1) tipo FROM fmv_documento WHERE consecutivo = ?";
                $params = array($consecutivo);
                $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
                if( $reg === false ){
                    throw new Exception("Error al ejecutar consulta: " . print_r(sqlsrv_errors(), true));
                }else{
                    while($stmt= sqlsrv_fetch_array($reg)) {
                        $tipo = $stmt["tipo"];
                    }
                }     
                    
                    if($tipo == '501'){
    
                        $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '107' ";
                        $params = array($consecutivo);
                        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
                        if( $reg === false ){
                            throw new Exception("Error al ejecutar consulta.");
                        }else{
                            while($stmt= sqlsrv_fetch_array($reg)) {
                                $tecnocarnes = $stmt["tecnocarnes"];
                            }
                        }
            
                        if($tecnocarnes == NULL){

                            $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                            nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                            condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                            retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                            notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                            exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                            Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                            Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                            Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, 
                            Nit_Empresa, Codigo_Direccion_Empresa)

                            (SELECT '32' AS SW, '1127' AS TIPO, '1127' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                            fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                            t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                            0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, d.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                            '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                            'S' AS exportado, 'RD' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                            d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                            td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '501' AS Tipo_Docto_Base, 
                            '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 
                            d.Nit_Empresa, d.Codigo_Direccion_Empresa

                            FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                            WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '1127' AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                            cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                    
                            if(sqlsrv_execute($registros)){
                                echo"Nota Cerdito Agregado correctamente \n";                 
                            }else{
                                throw new Exception("Nota Cerdito No Agregado");
                            }
                    
                            $sql1="INSERT INTO Documentos_Lin
                            (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                            IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                            Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                            Valor_Comision_Vendedor, Bodega, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                            Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                            Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                            Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                            Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, IdOtroImpuesto, TarifaOtroImpuesto)
            
                            (SELECT '32' AS sw, '1127' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base, '0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  
                            CASE WHEN dt.nvd_cantidad_facturada = dt.cantidad_cambiar then 
                            dt.nvd_cantidad_facturada ELSE dt.cantidad_cambiar END AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, vd.Costo_Unitario, 
                            CASE WHEN dt.valor_uni = dt.valor_cambiar THEN dt.valor_uni ELSE  dt.valor_cambiar END AS Valor_Unitario,
                            vd.Valor_Impuesto, vd.Porcentaje_Impuesto, 0 AS Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            vd.Bodega, vd.IdBodega, '' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                                    
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd
            
                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '107' AND c.tipo = '1127' AND
                            dt.consecutivo = fd.consecutivo AND 
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql1);                    
                            if(sqlsrv_execute($registros)){                        
                                echo"NC aprobado detalle correctamente \n";                  
                            }else{
                                throw new Exception("NC No aprobado detalle");
                            }

                            $sql2="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '1127' ";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql2);                                
                            if(sqlsrv_execute($registros)){
                                echo"Consecutivo NC Actualizado correctamente \n";
                            }else{
                                throw new Exception("Consecutivo NC No Actualizado");
                            }
                    
                            $sql3="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '1127'), tipo2='1127' WHERE tnv_id = '107' AND consecutivo = '$consecutivo' ";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql3);                        
                            if(sqlsrv_execute($registros)){
                                echo"Se Actualizo #Doc Tecnocarnes \n";                            
                            }else{
                                throw new Exception("No se Actualizo #Doc Tecnocarnes");
                            }

                            $sql4="UPDATE Documentos SET valor_total = 
                            (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                            FROM  Documentos_Lin DL, fmv_documentotmp dt
                            WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1127' AND dt.nvd_producto_id = DL.IdProducto)
                            WHERE tipo = '1127' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '1127' ) ";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql4);
                            if(sqlsrv_execute($registros)){
                                echo" Valor Total Actualizado correctamente \n";
                            }else{
                                throw new Exception("No Actualizado Valor Total");
                            }

                        }else{
                            echo "Ya Tiene Novedades Realizadas";
                        }

                    }if($tipo == '1301'){

                        $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '107' ";
                        $params = array($consecutivo);
                        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
                        if( $reg === false ){
                            throw new Exception("Error al ejecutar consulta.");
                        }else{
                            while($stmt= sqlsrv_fetch_array($reg)) {
                                $tecnocarnes = $stmt["tecnocarnes"];
                            }
                        }
            
                        if($tecnocarnes == NULL){

                            $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                            nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                            condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                            retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                            notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                            exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                            Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                            Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                            Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, 
                            Nit_Empresa, Codigo_Direccion_Empresa)

                            (SELECT '32' AS SW, '1332' AS TIPO, '1332' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                            fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                            t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                            0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, d.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                            '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                            'S' AS exportado, 'RZ' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                            d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                            td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '1301' AS Tipo_Docto_Base, 
                            '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 
                            d.Nit_Empresa, d.Codigo_Direccion_Empresa

                            FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                            WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '1332' AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                            cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                    
                            if(sqlsrv_execute($registros)){
                                echo"Nota Cerdito Agregado correctamente \n";                 
                            }else{
                                throw new Exception("Nota Cerdito No Agregado");
                            }
                    
                            $sql1="INSERT INTO Documentos_Lin
                            (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                            IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                            Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                            Valor_Comision_Vendedor, Bodega, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                            Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                            Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                            Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                            Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, IdOtroImpuesto, TarifaOtroImpuesto)
            
                            (SELECT '32' AS sw, '1332' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                            dt.fac_id AS Numero_Docto_Base, '0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                            dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  
                            CASE WHEN dt.nvd_cantidad_facturada = dt.cantidad_cambiar then 
                            dt.nvd_cantidad_facturada ELSE dt.cantidad_cambiar END AS Cantidad_Facturada,
                            (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, vd.Costo_Unitario, 
                            CASE WHEN dt.valor_uni = dt.valor_cambiar THEN dt.valor_uni ELSE  dt.valor_cambiar END AS Valor_Unitario,
                            vd.Valor_Impuesto, vd.Porcentaje_Impuesto, 0 AS Porcentaje_Descuento_1,
                            0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                            vd.Bodega, vd.IdBodega, '' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                            ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                            0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                            0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                            0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                            vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                                    
                            FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd
            
                            WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '107' AND c.tipo = '1332' AND
                            dt.consecutivo = fd.consecutivo AND 
                            d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                            d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                            dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql1);                    
                            if(sqlsrv_execute($registros)){                        
                                echo"NC aprobado detalle correctamente \n";                  
                            }else{
                                throw new Exception("NC No aprobado detalle");
                            }

                            $sql2="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '1332' ";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql2);                                
                            if(sqlsrv_execute($registros)){
                                echo"Consecutivo NC Actualizado correctamente \n";
                            }else{
                                throw new Exception("Consecutivo NC No Actualizado");
                            }
                    
                            $sql3="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '1332'), tipo2='1332' WHERE tnv_id = '107' AND consecutivo = '$consecutivo' ";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql3);                        
                            if(sqlsrv_execute($registros)){
                                echo"Se Actualizo #Doc Tecnocarnes \n";                            
                            }else{
                                throw new Exception("No se Actualizo #Doc Tecnocarnes");
                            }

                            $sql4="UPDATE Documentos SET valor_total = 
                            (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                            FROM  Documentos_Lin DL, fmv_documentotmp dt
                            WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1332' AND dt.nvd_producto_id = DL.IdProducto)
                            WHERE tipo = '1332' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '1332' ) ";
                            $registros =  sqlsrv_prepare($cn->getConecta(), $sql4);
                            if(sqlsrv_execute($registros)){
                                echo" Valor Total Actualizado correctamente \n";
                            }else{
                                throw new Exception("No Actualizado Valor Total");
                            }

                        }else{
                            echo "Ya Tiene Novedades Realizadas";
                        }
                    }
    
                sqlsrv_commit($cn->getConecta()); // Confirmar la transacción si todo ha ido bien    
                echo "Transacción completada correctamente.";
    
                
            }catch (Exception $e) {    
                sqlsrv_rollback($cn->getConecta()); // Deshacer la transacción en caso de error    
                $errorMessage = $e->getMessage();
                echo "Error: " . $errorMessage;
            }
        }

        public function aprobado_nd($consecutivo, $usuario){
            $cn = new Conectarserver;

            try{
                sqlsrv_begin_transaction($cn->getConecta()); // Iniciar la transacción
                    
                $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '108' ";
                $params = array($consecutivo);
                $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
                if( $reg === false ){
                    throw new Exception("Error al ejecutar consulta.");
                }else{
                    while($stmt= sqlsrv_fetch_array($reg)) {
                        $tecnocarnes = $stmt["tecnocarnes"];
                    }
                }
    
                if($tecnocarnes == NULL){

                    $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                    nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                    condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                    retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                    notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                    exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                    Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                    Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                    Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, 
                    Nit_Empresa, Codigo_Direccion_Empresa)

                    (SELECT '31' AS SW, '1131' AS TIPO, '1131' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                    fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                    t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                    0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, td.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                    '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                    'S' AS exportado, 'BD' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                    d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                    td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '501' AS Tipo_Docto_Base, 
                    '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 
                    d.Nit_Empresa, d.Codigo_Direccion_Empresa

                    FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                    WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '1131' AND
                    d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                    d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                    cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                    
                    if(sqlsrv_execute($registros)){
                        echo"Nota Debito Agregado correctamente \n";                 
                    }else{
                        echo"Nota Debito No Agregado \n";
                    }
            
                    $sql1="INSERT INTO Documentos_Lin
                    (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                    IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                    Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                    Valor_Comision_Vendedor, Bodega, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                    Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                    Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                    Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                    Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, IdOtroImpuesto, TarifaOtroImpuesto)
    
                    (SELECT '31' AS sw, '1131' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                    dt.fac_id AS Numero_Docto_Base, '0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                    dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.cantidad_cambiar AS Cantidad_Facturada,
                    (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                    vd.Costo_Unitario, dt.valor_cambiar AS Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, 0 AS Porcentaje_Descuento_1,
                    0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                    vd.Bodega, vd.IdBodega, '' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                    ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                    0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                    0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                    0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8,
                    vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                            
                    FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd
    
                    WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '108' AND c.tipo = '1131' AND
                    dt.consecutivo = fd.consecutivo AND 
                    d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                    d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                    dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql1);                    
                    if(sqlsrv_execute($registros)){                        
                        echo"ND aprobado detalle correctamente \n";
                    }else{
                        throw new Exception("ND No aprobado detalle");
                    }
                    
                    $sql2="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '1131' ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql2);
                    if(sqlsrv_execute($registros)){
                        echo"Consecutivo ND Actualizado correctamente \n";
                    }else{
                        throw new Exception("Consecutivo ND No Actualizado");
                    }

                    $sql3="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '1131'), tipo2='1131' WHERE tnv_id = '108' AND consecutivo = '$consecutivo' ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql3);                                
                    if(sqlsrv_execute($registros)){
                        echo" Se Actualizo #Doc Tecnocarnes \n";                            
                    }else{
                        throw new Exception("No se Actualizo #Doc Tecnocarnes");
                    }

                    $sql4="UPDATE Documentos SET valor_total = 
                    (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                    FROM  Documentos_Lin DL, fmv_documentotmp dt
                    WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='1131' AND dt.nvd_producto_id = DL.IdProducto)
                    WHERE tipo = '1131' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '1131' ) ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql4);                                    
                    if(sqlsrv_execute($registros)){
                        echo"Valor Total Actualizado correctamente \n";
                    }else{
                        throw new Exception("No Actualizado Valor Total");
                    }

                }else{
                    echo "Ya Tiene Novedades Realizadas";
                }
    
                sqlsrv_commit($cn->getConecta()); // Confirmar la transacción si todo ha ido bien
    
                echo "Transacción completada correctamente.";
    
                
            }catch (Exception $e) {    
                sqlsrv_rollback($cn->getConecta()); // Deshacer la transacción en caso de error    
                $errorMessage = $e->getMessage();
                echo "Error: " . $errorMessage;
            }
            
        }

        public function get_tecnocarnes($consecutivo){
            $cn = new Conectarserver;
                $query = "SELECT DISTINCT dt.consecutivo, n.tnv_descripcion, dt.tecnocarnes, dt.tipo2, p.prefijo, p.TipoDoctos
                        FROM fmv_documentotmp dt, fmv_p_tipo_novedad n, TblTipoDoctos p
                        WHERE  consecutivo = '$consecutivo' AND dt.tnv_id IN ('104', '105', '107', '108') AND
                        dt.tnv_id = n.tnv_id AND p.idTipoDoctos = dt.tipo2";
    
                $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        public function get_tecnocarnes_dev($consecutivo){
            $cn = new Conectarserver;
                $query = "SELECT DISTINCT dt.consecutivo, n.tnv_descripcion, dt.tecnocarnes, dt.tipo2, p.prefijo, p.TipoDoctos
                        FROM fmv_documentotmp dt, fmv_p_tipo_novedad n, TblTipoDoctos p
                        WHERE  consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND
                        dt.tnv_id = n.tnv_id AND p.idTipoDoctos = dt.tipo2 ";
    
                $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }

        public function validar_doc($consecutivo){
            $cn = new Conectarserver;
                $query = "SELECT d.tipo, p.TipoDoctos, d.prefijo, d.Numero_documento, d.Numero_Docto_Base
                FROM Documentos d, fmv_documento fd, TblTipoDoctos p
                WHERE d.Numero_Docto_Base = fd.fac_id AND  d.tipo = p.idTipoDoctos AND d.Fecha_Hora_Factura > '01-01-2022' AND
                d.tipo IN ('1114','1017', '1127', '1131','1302','1317', '1332', '1331', '225') AND fd.consecutivo = '$consecutivo'";
    
                $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                            if(empty($resultado)){
                                $resultado[] = null;
                            }else{
                                return $resultado;
                            }
                }
            
        }

        public function update_inventario($tipo2, $numero){
            $cn = new Conectarserver;
                $query = "EXEC SP_ACTUALIZAR_INVENTARIO  $tipo2, $numero, 1 ";    
                $registros = sqlsrv_prepare($cn->getConecta(), $query);
                if(sqlsrv_execute($registros)){
                    echo" ".$registros;
                    echo" Procedimiento No Actualizado \n". $tipo2." ".$numero;                   
                }else{
                    echo" ".$registros; 
                    echo" Procedimiento Actualizado Correctamente \n". $tipo2." ".$numero; 
                    
                }            
        }

        public function get_detalle($consecutivo, $tipo){
            $cn = new Conectarserver;
            $query = "SELECT * FROM fmv_documentotmp
                        WHERE consecutivo = $consecutivo  AND tipo = '$tipo' AND tnv_id <> 106";
            $registros = sqlsrv_query($cn->getConecta(), $query);
            $resultado = [];
            if($registros === false){
                echo "Error al ejecutar consulta.</br>";
            } else {
                while($stmt = sqlsrv_fetch_array($registros, SQLSRV_FETCH_ASSOC)) {
                    $resultado[] = $stmt;                     
                }
            }
            return $resultado;
        }


        /*public function peso_cedi_novedades($nvd_id, $peso){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_documentotmp SET peso_cedi = '$peso' WHERE nvd_id = $nvd_id";
            $stmt =  sqlsrv_prepare($cn->getConecta(), $sql);          
            if(sqlsrv_execute($stmt)){
                echo"Peso Cedi Actualizado correctamente";
            }else{
                echo"Peso Cedi No Actualizado";
            }            
        }*/

}

class Novedades_Frigo extends Conectar_frigopork{        

    public function get_novedades(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario,fd.nvd_fecha_creacion,
        STRING_AGG(v.novedades, ',') AS Novedades
        FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
        WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id
        GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
        ORDER BY fd.consecutivo DESC
                    ";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function get_novedades_pendiente(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id AND estado IN ('EXPORTADO', 'REVISION')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
             
            while($stmt= sqlsrv_fetch_array($reg)) {
                $resultado[] = $stmt;                     
            }
            return $resultado;                
            
        }else{
            
        }        
    }

    public function get_novedades_pendiente_cedi(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion,
                    STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND estado IN ('EXPORTADO', 'REVISION') AND v.novedades NOT IN ('NOTA CREDITO', 'NOTA DEBITO', 'DEVOLUCION')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
             
            while($stmt= sqlsrv_fetch_array($reg)) {
                $resultado[] = $stmt;                     
            }
            return $resultado;                
            
        }
            
    }

    public function get_dev_pendiente_cedi(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion,
                    STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND estado IN ('EXPORTADO', 'REVISION', 'REVISION') AND v.novedades IN ('DEVOLUCION')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
             
            while($stmt= sqlsrv_fetch_array($reg)) {
                $resultado[] = $stmt;                     
            }
            return $resultado;                
            
        }            
    }

    //Consultar Novedades con tipo de novedad (Devolucion) y estado en "REVISION" para los supervisores del CEDI
    public function get_dev_pendiente_supervisorCedi(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos 
                    AND u.usu_id = fd.usu_id AND estado IN ('REVISION') AND v.novedades IN ('DEVOLUCION')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC
                ";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){                 
            while($stmt= sqlsrv_fetch_array($reg)) {
                $resultado[] = $stmt;
            }
            return $resultado;                
        }
            
    }

    public function get_novedades_pendiente_mercadeo(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion,
                    STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND estado IN ('EXPORTADO') AND v.novedades IN ('NOTA CREDITO', 'NOTA DEBITO')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
             
            while($stmt= sqlsrv_fetch_array($reg)) {
                $resultado[] = $stmt;                     
            }
            return $resultado;                
            
        }
            
    }

    public function get_novedades_cedi(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion,
                    STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND v.novedades NOT IN ('NOTA CREDITO', 'NOTA DEBITO')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo DESC";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
             
            while($stmt= sqlsrv_fetch_array($reg)) {
                $resultado[] = $stmt;                     
            }
            return $resultado;                
            
        }
            
    }

    public function get_novedades_mercadeo(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion,
                    STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd,  TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id 
                    AND v.novedades IN ('NOTA CREDITO', 'NOTA DEBITO')
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo ASC";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
             
            while($stmt= sqlsrv_fetch_array($reg)) {
                $resultado[] = $stmt;                     
            }
            return $resultado;                
            
        }
            
    }

    public function get_novedades_x_usu($usu_id){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, fd.tipo, TipoDoctos, fac_id, cliente, estado, usu_usuario,fd.nvd_fecha_creacion, STRING_AGG(v.novedades, ',') AS Novedades
                    FROM VISTA_FMVNOVEDADESXDOC v, fmv_documento fd, TblTipoDoctos td, fmv_usuario u
                    WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id AND fd.usu_id = '$usu_id'
                    GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
                    ORDER BY fd.consecutivo DESC";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
             
            while($stmt= sqlsrv_fetch_array($reg)) {
                $resultado[] = $stmt;                     
            }
            return $resultado;                
            
        }
        
    }

    public function get_novedades_logistica(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, fd.tipo, TipoDoctos, fac_id, cliente, estado, usu_usuario, fd.nvd_fecha_creacion,
        STRING_AGG(v.novedades, ',') AS Novedades
        FROM VISTA_FMVNOVEDADESXDOC v,fmv_documento fd, TblTipoDoctos td, fmv_usuario u
        WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id AND
        u.rol_id = '4'
        GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
        ORDER BY fd.consecutivo DESC
                    ";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function get_novedades_auditoria(){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, fd.tipo, TipoDoctos, fac_id, cliente, estado, usu_usuario, fd.nvd_fecha_creacion,
            STRING_AGG(v.novedades, ',') AS Novedades
            FROM VISTA_FMVNOVEDADESXDOC v,fmv_documento fd, TblTipoDoctos td, fmv_usuario u
            WHERE fd.consecutivo = v.consecutivo  AND fd.tipo = td.idTipoDoctos AND u.usu_id = fd.usu_id AND
            fd.estado = 'AUDITORIA'
            GROUP BY fd.consecutivo, TipoDoctos, fd.tipo, fd.fac_id, cliente, fd.estado, usu_usuario, fd.nvd_fecha_creacion
            ORDER BY fd.consecutivo DESC";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }


    public function get_novedades_x_id($consecutivo){
        $cn = new Conectar_frigopork;
        $query = "SELECT d.nvd_id, d.consecutivo, d.nvd_producto_id, p.Producto, d.nvd_cantidad_facturada, d.nvd_cantidad_afectada, 
        d.nvd_cantidad_recibir, pn.tnv_descripcion, pc.con_descripcion, d.estado, d.observacion, n.estado AS est, d.valor_uni, d.valor_cambiar, d.cantidad_cambiar  
        FROM fmv_documentotmp d, TblProducto p, fmv_p_concepto pc, fmv_p_tipo_Novedad pn, fmv_documento n
        WHERE d.consecutivo = '$consecutivo'
        AND P.IdProducto = d.nvd_producto_id
        AND d.tnv_id = pn.tnv_id AND d.con_id = pc.con_id 
        AND n.consecutivo = d.consecutivo
        ORDER BY d.nvd_producto_id ASC";

        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    /** Para enviar el correo se muestra solo los porductos que se les realizo la novedad **/
    public function get_novedadesid($consecutivo){
        $cn = new Conectar_frigopork;
        $query = "SELECT d.nvd_id, d.consecutivo, d.nvd_producto_id, p.Producto, d.nvd_cantidad_facturada, d.nvd_cantidad_afectada, 
        d.nvd_cantidad_recibir, pn.tnv_descripcion, pc.con_descripcion, d.estado, d.observacion, n.estado AS est, d.valor_uni, d.valor_cambiar, d.cantidad_cambiar  
        FROM fmv_documentotmp d, TblProducto p, fmv_p_concepto pc, fmv_p_tipo_Novedad pn, fmv_documento n
        WHERE d.consecutivo = '$consecutivo'
        AND P.IdProducto = d.nvd_producto_id
        AND d.tnv_id = pn.tnv_id AND d.con_id = pc.con_id 
        AND n.consecutivo = d.consecutivo
        AND d.tnv_id <> 106
        ORDER BY d.nvd_producto_id ASC";

        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function get_estado_x_rol($consecutivo){
        $cn = new Conectar_frigopork;
        $query = "SELECT d.usu_id, u.rol_id, d.estado, dt.estado AS est 
        FROM fmv_documento d, fmv_usuario u, fmv_documentotmp dt
        WHERE dt.consecutivo = '$consecutivo' AND d.consecutivo = dt.consecutivo AND
        d.usu_id = u.usu_id";

        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function get_novedades_consecutivo($consecutivo){
        $cn = new Conectar_frigopork;
        $query = "SELECT d.nvd_id, d.consecutivo, n.tipo, d.nvd_producto_id, p.Producto, d.nvd_cantidad_facturada, d.nvd_cantidad_afectada, 
        d.nvd_cantidad_recibir, pn.tnv_descripcion, pc.con_descripcion, d.estado, d.observacion, n.estado AS est, d.valor_uni, d.valor_cambiar, d.cantidad_cambiar  
        FROM fmv_documentotmp d, TblProducto p, fmv_p_concepto pc, fmv_p_tipo_Novedad pn, fmv_documento n
        WHERE d.consecutivo = '$consecutivo' 
        AND P.IdProducto = d.nvd_producto_id
        AND d.tnv_id = pn.tnv_id AND d.con_id = pc.con_id 
        AND n.consecutivo = d.consecutivo
        ORDER BY d.nvd_producto_id ASC";

        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function get_novedades_id($consecutivo){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, fd.tipo, p.Prefijo, fd.fac_id, fd.cliente, t.nombre, fd.estado, fd.usu_id, u.usu_correo, td.ciudad, td.direccion, td.NombreSucursal, u.usu_usuario, 
                    fd.observacion, d.codigo_direccion, td.direccion, td.apartado_aereo, fd.DescuentoOrdenVenta, fd.nvd_fecha_creacion
                    FROM fmv_documento fd, TblTipoDoctos p, fmv_usuario u, Documentos d, Terceros_Dir td, TblTerceros t
                    WHERE consecutivo = '$consecutivo' AND fd.tipo=p.idTipoDoctos AND
                    u.usu_id = fd.usu_id AND fd.tipo = d.tipo AND fd.fac_id = d.Numero_documento AND
                    td.nit =  cast (fd.cliente As varchar(18)) AND d.codigo_direccion = td.codigo_direccion AND
					t.nit_cedula =  cast (fd.cliente As varchar(18))
                    ";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function get_novedades_email($consecutivo){
        $cn = new Conectar_frigopork;
        $query = "SELECT fd.consecutivo, fd.tipo, p.prefijo, fd.fac_id, fd.cliente, fd.estado, fd.observacion, d.codigo_direccion, t.apartado_aereo 
        FROM fmv_documento fd, Documentos d,Terceros_Dir t, TblTipoDoctos p
        WHERE consecutivo = '$consecutivo' AND
        d.Numero_documento = fd.fac_id AND d.tipo = fd.tipo AND
        d.nit_Cedula = t.nit AND d.codigo_direccion = t.codigo_direccion AND fd.tipo=p.idTipoDoctos";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    //Esta funcion contiene campo peso cedi para realizar las devoluciones
    /*public function get_novedades_x_producto($consecutivo, $idnvd){
        $cn = new Conectar_frigopork;
        $query = "SELECT d.nvd_id, d.fac_id, d.consecutivo, d.nvd_producto_id, d.nvd_cantidad_facturada, p.Producto, d.nvd_cantidad_afectada, 
                    d.nvd_cantidad_recibir, d.tnv_id, d.con_id, d.observacion, d.estado, d.valor_uni, d.valor_cambiar, d.cantidad_cambiar, d.otra_novedad, d.peso_cedi
                    FROM fmv_documentotmp d, TblProducto p
                    WHERE consecutivo = '$consecutivo' AND nvd_id = '$idnvd'
                    AND P.IdProducto = d.nvd_producto_id
                ";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }*/

    public function get_novedades_x_producto($consecutivo, $idnvd){

        $cn = new Conectar_frigopork;

        $query = "SELECT d.nvd_id, d.fac_id, d.consecutivo, d.nvd_producto_id, d.nvd_cantidad_facturada, p.Producto, 
                    d.nvd_cantidad_afectada, d.nvd_cantidad_recibir, d.tnv_id, d.con_id, d.observacion, d.estado, 
                    d.valor_uni, d.valor_cambiar, d.cantidad_cambiar, d.otra_novedad, d.tipo_dv, d.transformacion, d.numOrden
                    FROM fmv_documentotmp d, TblProducto p
                    WHERE consecutivo = '$consecutivo' AND nvd_id = '$idnvd'
                    AND P.IdProducto = d.nvd_producto_id
                ";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function get_novedadesX2_x_producto($consecutivo, $idproducto){
        $cn = new Conectar_frigopork;
        $query = "SELECT d.consecutivo, d.fac_id, d.tipo, nvd_producto_id,p.Producto, nvd_cantidad_facturada,
                    MAX(CASE WHEN tnv_id = '104' THEN nvd_id ELSE nvd_id END) AS 'nvd_id', 
                    MAX(CASE WHEN tnv_id = '104' THEN tnv_id ELSE 0 END) AS 'tnv_id1',
                    MAX(CASE WHEN tnv_id = '104' THEN con_id ELSE 0 END) AS 'con_id1',
                    SUM(CASE WHEN tnv_id = '104' THEN nvd_cantidad_afectada ELSE 0 END) AS 'cantidad_devolucion',
                    MAX(CASE WHEN tnv_id = '105' THEN tnv_id ELSE 0 END) AS 'tnv_id2',
                    MAX(CASE WHEN tnv_id = '105' THEN con_id ELSE 0 END) AS 'con_id2',
                    SUM(CASE WHEN tnv_id = '105' THEN nvd_cantidad_afectada ELSE 0 END) AS 'cantidad_faltante', 
                    d.nvd_cantidad_recibir, d.estado, d.observacion, d.valor_uni,
                    SUM(CASE WHEN tnv_id = '104' THEN otra_novedad ELSE 0 END) AS 'otra_novedad', tipo_dv, transformacion
                FROM fmv_documentotmp d, TblProducto p
                WHERE d.consecutivo = '$consecutivo' AND d.nvd_producto_id = '$idproducto'
                AND P.IdProducto = d.nvd_producto_id
                GROUP BY  d.consecutivo, d.fac_id, d.tipo, nvd_producto_id,p.Producto, nvd_cantidad_facturada, 
                nvd_cantidad_recibir, d.estado, d.observacion, d.valor_uni";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    
    public function get_novedades_x_doc($numero){
        $cn = new Conectar_frigopork;
        $query = "SELECT n.nvd_producto_id, p.Producto, n.nvd_cantidad_facturada, n.nvd_cantidad_afectada, 
                n.nvd_cantidad_recibir, pn.tnv_descripcion, pc.con_descripcion 
                FROM fmv_novedad_factura n, TblProducto p, fmv_p_concepto pc, fmv_p_tipo_Novedad pn  
                WHERE  n.nvd_producto_id = p.IdProducto AND n.tnv_id = pn.tnv_id AND n.con_id = pc.con_id AND
                fac_id = '$numero'";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function insert_doc_tmp($tipo,$numero_documento){
        $cn = new Conectar_frigopork;

        $sql1= "SELECT f.fac_id, f.nvd_producto_id, f.estado 
                FROM fmv_documentotmp f
                WHERE f.fac_id = '$numero_documento' AND f.tipo = '$tipo'
                AND f.estado IN ('PENDIENTE', 'EXPORTADO', 'RECHAZADO') ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){
                echo "Ya existe";
            }else{

                $sql="INSERT INTO fmv_documentotmp (fac_id, nvd_producto_id, nvd_cantidad_facturada, tnv_id, con_id, consecutivo, tipo, estado, valor_uni, otra_novedad)
                    (SELECT dl.Numero_Documento, dl.IdProducto, SUM(dl.Cantidad_Facturada) AS Cantidad_Facturada, '106', '68', consecutivo, dl.tipo, 'PENDIENTE', dl.Valor_Unitario, 0
                        FROM Documentos_Lin dl, fmv_documento f
                        WHERE dl.tipo = '$tipo' AND dl.Numero_Documento = '$numero_documento' AND dl.Numero_Documento = f.fac_id AND f.estado = 'PENDIENTE'
                        GROUP BY dl.Numero_Documento, dl.IdProducto, consecutivo, dl.tipo, dl.Valor_Unitario
                    )";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                
                if(sqlsrv_execute($registros)){
                    echo"Cuerpo Agregado correctamente";
                    echo"".$registros;
                }else{
                    echo"".$registros; 
                    echo"Cuerpo No Agregado";
                }
            }
        
    }

    public function insert_doc($tipo,$numero_documento,$usu_id){
        $cn = new Conectar_frigopork;
        $sql1= "SELECT * FROM fmv_documento WHERE tipo = '$tipo' AND fac_id = '$numero_documento' AND estado IN ('PENDIENTE', 'EXPORTADO', 'AUDITORIA') ";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
            echo "Ya existe";
        }else{
            $sql2= "SELECT * FROM Documentos WHERE tipo = '$tipo' AND Numero_documento = '$numero_documento' ";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql2, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){

                $sql="INSERT INTO fmv_documento (fac_id, cliente, estado, nvd_fecha_creacion, tipo, usu_id, DescuentoOrdenVenta)
                    (SELECT Numero_documento, nit_Cedula,'PENDIENTE', GETDATE(), tipo, '$usu_id', DescuentoOrdenVenta
                        FROM Documentos
                        WHERE tipo = '$tipo' AND Numero_Documento = '$numero_documento'
                    )";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
                
                if(sqlsrv_execute($registros)){
                    echo"Cabeza Agregado correctamente";
                    echo"\n".$registros;
                }else{
                    echo"".$registros; 
                    echo"Cabeza No Agregado";
                }
                
            }else{                   
                echo "0";
            }
        
        }
        
    }

    public function update_novedades($nvd_id,$fac_id,$tipo,$consecutivo,$IdProducto, $novedad, $concepto, $cantidad_recibir, $cantidad_afectada, $valor_cambiar, $cantidad_cambiar, $otra_novedad){
        $cn = new Conectar_frigopork;

        if($novedad == '104' || $novedad == '105'){

            $sql="UPDATE fmv_documentotmp SET 
                nvd_cantidad_afectada = '$cantidad_afectada',
                nvd_cantidad_recibir = '$cantidad_recibir',
                tnv_id = '$novedad',
                con_id = '$concepto',
                otra_novedad = '$otra_novedad',
                estado = 'EXPORTADO'
                WHERE consecutivo = '$consecutivo' AND nvd_id = '$nvd_id'";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
                if(sqlsrv_execute($registros)){
                    echo"Actualizado correctamente ";
                    echo "Consecutivo: ",$consecutivo," idproducto: ",$IdProducto," novedad: ", $novedad," concepto: ", $concepto," cant afectada: ", $cantidad_afectada, "\n";
                }else{
                    echo"".$registros; 
                        echo"No Actualizado";
                        echo $documento,"  ",$IdProducto,"   ",  "  ",$novedad, "   ", $concepto,"   ", $cantidad_afectada, "\n";
                }
            
                if($otra_novedad==1){

                    $sql="INSERT INTO fmv_documentotmp (fac_id, tipo, tnv_id, con_id, consecutivo, nvd_producto_id, nvd_cantidad_facturada, estado, nvd_fecha_creacion, otra_novedad)
                    VALUES ($fac_id, $tipo, '106', '68', $consecutivo, $IdProducto, $cantidad_recibir, 'PENDIENTE', GETDATE(), 0)";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
                    if(sqlsrv_execute($registros)){
                        echo"Se Agrega Producto correctamente PAra nueva novedad \n";
                    }else{
                        echo"No Se Agrega Producto correctamente PAra nueva novedad \n";
                    }

                }else{
                    echo"Producto Sin nueva Novedad \n";
                }

        }else{

            $sql="UPDATE fmv_documentotmp SET 
                nvd_cantidad_afectada = 0,
                nvd_cantidad_recibir = nvd_cantidad_facturada,
                valor_cambiar = '$valor_cambiar',
                cantidad_cambiar = '$cantidad_cambiar',
                tnv_id = '$novedad',
                con_id = '$concepto',
                otra_novedad = '$otra_novedad',
                estado = 'EXPORTADO'
                WHERE consecutivo = '$consecutivo' AND nvd_id = '$nvd_id' ";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
                if(sqlsrv_execute($registros)){
                    echo"Actualizado correctamente";
                    echo"".$registros;
                    echo "Consecutivo: ",$consecutivo," idproducto: ",$IdProducto," novedad: ", $novedad," concepto: ", $concepto," cant afectada: ", $cantidad_afectada;
                }else{
                    echo"".$registros; 
                        echo"No Actualizado";
                        echo $documento,"  ",$IdProducto,"   ",  "  ",$novedad, "   ", $concepto,"   ", $cantidad_afectada;
                }
        }
        
        
    }

    public function update_novedades_doc($usu_id, $consecutivo, $observaciones, $descuento){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documento SET 
                observacion = '$observaciones',
                DescuentoOrdenVenta = '$descuento',
                estado = 'EXPORTADO'
                WHERE consecutivo = '$consecutivo'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Observacion Actualizado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Actualizado";
        }

        $sql1="INSERT INTO fmv_documento_observ(consecutivo, usu_id, observacion, fecha_creacion, estado)
        VALUES ($consecutivo, $usu_id, '$observaciones', GETDATE(), 'EXPORTADO')";
        $registros1 =  sqlsrv_prepare($cn->getConecta(), $sql1);
        
        if(sqlsrv_execute($registros1)){
            echo"Se ingreso la observacion correctamente";
            
        }else{
            echo"No se inserto la Observacion";
        }
        
    }

    public function aprobar_novedades_doc($consecutivo, $observaciones){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documento SET 
                observacion = '$observaciones',
                estado = 'APROBADO'
                WHERE consecutivo = '$consecutivo'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Observacion Actualizado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Actualizado";
        }
        
    }

    //public function rechazar_novedades_doc($consecutivo, $observaciones, $usuario){
    public function rechazar_novedades_doc($consecutivo, $usuario){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documento SET 
                estado = 'PENDIENTE'
                WHERE consecutivo = '$consecutivo'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Observacion Actualizado correctamente";
        }else{
            echo"No Actualizado";                
        }

    }


    public function rechazar_novedades_docdetalle($consecutivo){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documentotmp SET 
                estado = 'RECHAZADO'
                WHERE consecutivo = '$consecutivo' AND estado IN ('EXPORTADO', 'ANULADO', 'PENDIENTE')";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Actualizado correctamente";
            echo"".$registros;
            echo "Consecutivo: ",$consecutivo;
        }else{
            echo"".$registros; 
                echo"No Actualizado";
                echo $documento;
        }
        
    }

    public function anular_novedades_doc($consecutivo, $observaciones){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documento SET 
                observacion = '$observaciones',
                estado = 'ANULADO'
                WHERE consecutivo = '$consecutivo'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Doc Anulado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Anulado";
                
        }
        
    }

    public function anular_novedades_docdetalle($consecutivo){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documentotmp SET 
                estado = 'ANULADO'
                WHERE consecutivo = '$consecutivo'
                ";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Detalle Anulado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"Detalle No Anulado";
                
        }
        
    }

    public function auditar_novedades_doc($consecutivo, $observaciones){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documento SET 
                observacion = '$observaciones',
                estado = 'AUDITORIA'
                WHERE consecutivo = '$consecutivo' ";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Doc Anulado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Anulado";
                
        }
        
    }

    public function auditar_novedades_docdetalle($consecutivo){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documentotmp SET 
                estado = 'AUDITORIA'
                WHERE consecutivo = '$consecutivo' AND tnv_id <> '106' ";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Detalle Anulado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"Detalle No Anulado";
                
        }
        
    }

    //public function guardar_devolucion($consecutivo, $observaciones, $usuario){
        public function guardar_devolucion($consecutivo, $usuario){
            $cn = new Conectar_frigopork;
            
            if ($_SESSION["rol_id"] == 10 ) {
                $sql=" UPDATE fmv_documento SET estado = 'INGRESADO' WHERE consecutivo = $consecutivo ";
            } else {
                $sql=" UPDATE fmv_documento SET estado = 'EXPORTADO' WHERE consecutivo = $consecutivo ";
            }

            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Actualizado correctamente";
            }else{
                echo"No Actualizado";                    
            }

           /* $sql1="INSERT INTO fmv_documento_observ(consecutivo, usu_id, observacion, fecha_creacion, estado)
            VALUES ($consecutivo, $usuario, '$observaciones', GETDATE(), 'RECHAZADO')";
            $registros1 =  sqlsrv_prepare($cn->getConecta(), $sql1);
            
            if(sqlsrv_execute($registros1)){
                echo"Se ingreso la observacion correctamente";
                
            }else{
                echo"No se inserto la Observacion";
            }*/
            
        }

    public function get_consecutivo($tipo, $numero){
        $cn = new Conectar_frigopork;
        $query = "SELECT * FROM fmv_documento
                    WHERE tipo = '$tipo' AND fac_id = '$numero'
                ";
        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function rechazar_novedades($idnvd, $observacion1){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documentotmp SET 
                estado = 'RECHAZADO',
                observacion = '$observacion1'
                WHERE nvd_id = '$idnvd'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Actualizado correctamente \n";
        }else{
            echo"No Actualizado \n";
        }
        
    }

    public function aprobar_novedades($consecutivo,$idnvd, $observacion1, $novedad, $concepto, $cantidad_recibir, $cantidad_afectada){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documentotmp SET 
                estado = 'APROBADO',
                observacion = '$observacion1',
                tnv_id = '$novedad',
                con_id = '$concepto',
                nvd_cantidad_recibir = '$cantidad_recibir',
                nvd_cantidad_afectada = '$cantidad_afectada'
                WHERE nvd_id = '$idnvd'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Actualizado correctamente";
            echo"".$registros;
            echo "Consecutivo: ",$consecutivo;
        }else{
            echo"".$registros; 
                echo"No Actualizado";
                echo $documento;
        }
        
    }


    public function update_observacion($nvd_id, $observacion1){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documentotmp SET 
                observacion = '$observacion1'
                WHERE nvd_id = '$nvd_id'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Observacion Actualizado correctamente \n";
        }else{
            echo"Observacion No Actualizada \n";
        }
        
    }

    /*public function update_aprobado($consecutivo){
        $cn = new Conectar_frigopork;

        $sql1= "SELECT * FROM fmv_documentotmp 
                WHERE tnv_id IN ('104', '105', '107', '108')
                AND consecutivo = '$consecutivo' AND estado <> 'APROBADO' ";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
            echo "Todavia existen doc sin Aprobar";
        }else{

            $sql="UPDATE fmv_documento SET 
                    estado = 'APROBADO'
                    WHERE consecutivo = '$consecutivo'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Actualizado correctamente";
                echo" ".$registros;
                echo" ".$consecutivo;
            }else{
                echo" ".$registros; 
                echo" ".$consecutivo;
                    echo"No Actualizado";
            }
        }
        
    }*/

    //Se comenta por orden de Jenny Cedi
    //public function update_aprobado($consecutivo, $observacion, $usuario){
    public function update_aprobado($consecutivo, $usuario){
        $cn = new Conectar_frigopork;

            $sql="UPDATE fmv_documento SET 
                    estado = 'APROBADO'
                    WHERE consecutivo = '$consecutivo'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Actualizado correctamente: ".$consecutivo."\n";
            }else{
                echo"NO Actualizado: ".$consecutivo."\n";
            }

            /*$sql1="INSERT INTO fmv_documento_observ(consecutivo, usu_id, observacion, fecha_creacion, estado)
            VALUES ($consecutivo, $usuario, '$observacion', GETDATE(), 'APROBADO')";
            $registros1 =  sqlsrv_prepare($cn->getConecta(), $sql1);
            
            if(sqlsrv_execute($registros1)){
                echo"Se ingreso la observacion correctamente";
                
            }else{
                echo"No se inserto la Observacion";
            }*/
        
        
    }

    public function update_aprobado_detalle($consecutivo){
        $cn = new Conectar_frigopork;

        $sql="UPDATE fmv_documentotmp SET 
            estado = 'APROBADO'
            WHERE consecutivo = '$consecutivo'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
        if(sqlsrv_execute($registros)){
            echo"Actualizado correctamente: ".$consecutivo."\n";
        }else{
            echo"NO Actualizado: ".$consecutivo."\n";
        }            
        
    }


    public function listar_observaciones_consecprod($nvd_id){
        $cn = new Conectar_frigopork;

        $sql1= "SELECT dd.consecutivo, dd.observacion, dd.nvd_fecha_creacion, dd.usu_id , u.usu_nombres, u.usu_apellidos
                FROM fmv_documentotmp_detalle dd, fmv_usuario u
                WHERE dd.nvd_id = '$nvd_id' AND
                u.usu_id = dd.usu_id ";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){                
            $query = "SELECT dd.consecutivo, dd.observacion, dd.nvd_fecha_creacion, dd.usu_id , u.usu_nombres, u.usu_apellidos
                        FROM fmv_documentotmp_detalle dd, fmv_usuario u
                        WHERE dd.nvd_id = '$nvd_id' AND
                        u.usu_id = dd.usu_id";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
        }            
    }

    public function listar_observaciones_consecprod1($consecutivo, $idproducto){
        $cn = new Conectar_frigopork;

        $sql1= "SELECT dd.consecutivo, dd.observacion, dd.nvd_fecha_creacion, dd.usu_id , u.usu_nombres, u.usu_apellidos
                FROM fmv_documentotmp_detalle dd, fmv_usuario u
                WHERE dd.consecutivo = '$consecutivo' AND dd.nvd_producto_id = '$idproducto'
                AND u.usu_id = dd.usu_id";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){                
            $query = "SELECT dd.consecutivo, dd.observacion, dd.nvd_fecha_creacion, dd.usu_id , u.usu_nombres, u.usu_apellidos
                        FROM fmv_documentotmp_detalle dd, fmv_usuario u
                        WHERE dd.consecutivo = '$consecutivo' AND dd.nvd_producto_id = '$idproducto'
                        AND u.usu_id = dd.usu_id";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
        }            
    }

    public function listar_observaciones($consecutivo){
        $cn = new Conectar_frigopork;

        $sql1= "SELECT do.consecutivo, do.observacion, do.fecha_creacion, do.usu_id , u.usu_nombres, u.usu_apellidos
                FROM fmv_documento_observ do, fmv_usuario u
                WHERE do.consecutivo = '$consecutivo' AND
                u.usu_id = do.usu_id ";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){                
            $query = "SELECT do.consecutivo, do.observacion, do.fecha_creacion, do.usu_id , u.usu_nombres, u.usu_apellidos
                        FROM fmv_documento_observ do, fmv_usuario u
                        WHERE do.consecutivo = '$consecutivo' AND
                        u.usu_id = do.usu_id";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }  else {
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
        }            
    }

    public function aprobar_novedades_detalle($consecutivo, $nvd_id, $producto, $observacion, $usu_id){
        $cn = new Conectar_frigopork;
        $sql="INSERT INTO fmv_documentotmp_detalle (consecutivo, nvd_id, nvd_producto_id, estado, observacion, nvd_fecha_creacion, usu_id)
        VALUES ($consecutivo, $nvd_id, $producto,'APROBADO', '$observacion', GETDATE(), '$usu_id')";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Agregado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Agregado";
        }
        
    }

    public function rechazar_novedades_detalle($consecutivo,$nvd_id, $producto, $observacion, $usu_id){
        $cn = new Conectar_frigopork;
        $sql="INSERT INTO fmv_documentotmp_detalle (consecutivo, nvd_id, nvd_producto_id, estado, observacion, nvd_fecha_creacion, usu_id)
        VALUES ($consecutivo, $nvd_id, $producto,'RECHAZADO', '$observacion', GETDATE(), '$usu_id')";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Agregado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Agregado";
        }
        
    }

    public function update_novedades_detalle($nvd_id, $consecutivo,$producto, $observacion, $usu_id){
        $cn = new Conectar_frigopork;
        $sql="INSERT INTO fmv_documentotmp_detalle (nvd_id, consecutivo, nvd_producto_id, estado, observacion, nvd_fecha_creacion, usu_id)
        VALUES ($nvd_id, $consecutivo, $producto,'EXPORTADO', '$observacion', GETDATE(), '$usu_id')";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Agregado correctamente \n";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Agregado \n";
        }
        
    }
/*
    public function aprobado2($consecutivo){
        $cn = new Conectar_frigopork;

        $sql1= "SELECT * FROM fmv_documentotmp WHERE tnv_id IN ('104', '105', '107', '108')
        AND consecutivo = '$consecutivo' AND estado <> 'APROBADO' ";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
            echo "0";
        }else{
            $query = "SELECT DISTINCT tnv_id FROM fmv_documentotmp 
                       WHERE consecutivo = '$consecutivo' AND estado = 'APROBADO'";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }else{
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }
            
        }
    }*/

    public function aprobado2($consecutivo){
        $cn = new Conectar_frigopork;

            $query = "SELECT DISTINCT tnv_id FROM fmv_documentotmp 
                       WHERE consecutivo = '$consecutivo' AND estado IN ('APROBADO', 'EXPORTADO')";
            $registros = sqlsrv_query($cn->getConecta(), $query);
                
                if( $registros === false ){
                    echo "Error al ejecutar consulta.</br>";
                }else{
                        while($stmt= sqlsrv_fetch_array($registros)) {
                            $resultado[] = $stmt;                     
                        }
                        return $resultado;
                }       
    }

    public function dev_total($consecutivo, $observaciones){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documento SET 
                observacion = '$observaciones',
                estado = 'REVISION'
                WHERE consecutivo = '$consecutivo' 
            ";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Doc Dv Total correctamente";
        }else{
            echo"No Dv Total";                    
        }
        
    }

    public function detalle_dev_total($consecutivo){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documentotmp SET 
                estado = 'EXPORTADO',
                con_id = '68',
                tnv_id = '104',
                nvd_cantidad_afectada = nvd_cantidad_facturada,
                nvd_cantidad_recibir = 0,
                tipo_dv = 1
                WHERE consecutivo = '$consecutivo' 
            ";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Detalle DV totalmente correctamente";
        }else{
            echo"Detalle DV No Anulado";                    
        }
        
    }

    //Esta Funcion da como resultado 0 si las novedades (Faltanta, Devolucion, NC y ND) son diferente de Aprobadas y 1 si todas las novedades esta Aprobadas

    public function aprobado($consecutivo){
        $cn = new Conectar_frigopork;
        $sql1= "SELECT * FROM fmv_documentotmp WHERE tnv_id IN ('104', '105', '107', '108')
        AND consecutivo = '$consecutivo' AND estado <> 'APROBADO' ";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
            echo "0";
        }else{
            echo "1";       
        }
        
    }

    public function rechazo_producto($consecutivo){
        $cn = new Conectar_frigopork;

        $sql1= "SELECT * FROM fmv_documentotmp WHERE tnv_id IN ('104', '105', '107', '108')
        AND consecutivo = '$consecutivo' AND estado = 'EXPORTADO' ";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
            echo "0";
        }else{
            echo "1";       
        }
        
    }

    public function aprobado_devolucion($consecutivo, $usuario){
        $cn = new Conectar_frigopork;

        try{
            sqlsrv_begin_transaction($cn->getConecta()); // Iniciar la transacción

            $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '104' ";
            $params = array($consecutivo);
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            if( $reg === false ){
                throw new Exception("Error al ejecutar consulta.");
            }else{
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $tecnocarnes = $stmt["tecnocarnes"];
                }
            }

				if($tecnocarnes == NULL){

                    $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                        nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                        condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                        retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                        notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                        exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                        Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                        Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                        Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, RangoResolucion,
                        Nit_Empresa, Codigo_Direccion_Empresa)

                        (SELECT '2' AS SW, '102' AS TIPO, '102' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                        fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                        t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                        0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, td.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                        '' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                        'S' AS exportado, 'DD' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                        d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                        td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '119' AS Tipo_Docto_Base, 
                        '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 'DD 0 0' AS RangoResolucion,
                        d.Nit_Empresa, d.Codigo_Direccion_Empresa

                        FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                        WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '102' AND
                        d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                        d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                        cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                        
                        if(sqlsrv_execute($registros)){
                           echo"Devolucion Frigo Agregado correctamente \n";                          
                        }else{
                            throw new Exception("Devolucion Frigo No Agregada");
                        }

                    $sql1="INSERT INTO Documentos_Lin
                    (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                    IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                    Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2, Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                    Valor_Comision_Vendedor, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                    Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                    Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                    Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                    Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, Bodega, IdOtroImpuesto, TarifaOtroImpuesto)
        
                    (SELECT '2' AS sw, '102' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                    dt.fac_id AS Numero_Docto_Base, '0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                    dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.nvd_cantidad_afectada AS Cantidad_Facturada,
                    (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                    vd.Costo_Unitario, vd.Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, vd.Porcentaje_Descuento_1,
                    0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                    vd.IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                    ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                    0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                    0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                    0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8, vd.Bodega,
                    vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                                
                    FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd
        
                    WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND c.tipo = '102' AND
                    dt.consecutivo = fd.consecutivo AND 
                    d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                    d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                    dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql1);                        
                    if(sqlsrv_execute($registros)){                           
                        echo"DV aprobado detalle correctamente \n";
                    }else{
                        throw new Exception("DV detalle No Agregada");
                    }                
                        
                    $sql3="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '102' ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql3);
                    if(sqlsrv_execute($registros)){
                        echo"Consecutivo DEV Actualizado Correctamente \n";
                    }else{
                        throw new Exception("consecutivo DEV No Actualizado");
                    }
                
                    $sql4="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '102'), tipo2='102' WHERE tnv_id = '104' AND consecutivo = '$consecutivo' ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql4);
                    if(sqlsrv_execute($registros)){
                        echo"Se Actualizo #Doc Tecnocarnes \n";                            
                    }else{
                        throw new Exception("No se Actualizo #Doc Tecnocarnes");
                    }

                    $sql2="UPDATE Documentos SET valor_total = 
                        (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                        FROM  Documentos_Lin DL, fmv_documentotmp dt
                        WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='102' AND dt.nvd_producto_id = DL.IdProducto)
                        WHERE tipo = '102' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '102' ) ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql2);
                    if(sqlsrv_execute($registros)){
                        echo"Actualizado Valor Total Merma \n";                        
                    }else{
                        throw new Exception("No Actualizado Valor Total Merma");
                    }

                    /******** Esta parte es para ejecutar el procedimiento almacenado y mover inventario ********/

                        // Obtener parámetros del tipo de documento
                        $sqlTipoDoc = "SELECT * FROM TblTipoDoctos WHERE idTipoDoctos = 225";
                        $stmtTipoDoc = sqlsrv_query($cn->getConecta(), $sqlTipoDoc);
                        
                        if ($stmtTipoDoc === false) {
                            throw new Exception("Error al consultar tipo de documento: " . print_r(sqlsrv_errors(), true));
                        }

                        // Obtener los valores de los parámetros
                        if ($rowTipoDocParams = sqlsrv_fetch_array($stmtTipoDoc, SQLSRV_FETCH_ASSOC)) {
                            $idBodega = $rowTipoDocParams['IdBodega'];
                            $idBodegaOrigen = $rowTipoDocParams['IdBodegaOrigen'];
                            $sw = $rowTipoDocParams['tipo'];
                        } else {
                            die("No se encontraron los valores de los parámetros");
                        }

                         // Consultar todos los productos del documento
                         $sqlProductos = "SELECT dl.*, YEAR(dl.Fecha_Documento) AS Año, MONTH(dl.Fecha_Documento) AS Mes
                                            FROM Documentos_Lin dl 
                                            INNER JOIN fmv_documentotmp dt ON dl.tipo = dt.tipo2 
                                            AND dl.Numero_Documento = dt.tecnocarnes
                                            AND dt.nvd_producto_id = dl.IdProducto
                                            WHERE dt.consecutivo = ? 
                                            AND dl.tipo = '225' ";
                        $stmtProductos = sqlsrv_query($cn->getConecta(), $sqlProductos, [$consecutivo]);

                        if ($stmtProductos === false) {
                            throw new Exception("Error al consultar productos: " . print_r(sqlsrv_errors(), true));
                        }

                        // Preparar la llamada al procedimiento almacenado
                        $sqlUpdateStock = "EXEC UPDATE_PRODUCTO_STO @BODEGA_1=?, @IDPRODUCTO_2=?, @ANO_3=?, @MES_4=?, @CANTIDAD_5=?, @VALOR_6=?, @COSTO_7=?, @SW_8=?, @BODEGA_ORIGEN_9=?";

                        // Procesar cada producto
                        while ($producto = sqlsrv_fetch_array($stmtProductos, SQLSRV_FETCH_ASSOC)) {
                            $params = [
                                $idBodega,
                                $producto['IdProducto'],
                                $producto['Año'],
                                $producto['Mes'],
                                $producto['Cantidad_Facturada'],
                                0,
                                0,
                                $sw,
                                $idBodegaOrigen
                            ];
                            
                            $stmt = sqlsrv_prepare($cn->getConecta(), $sqlUpdateStock, $params);

                            if ($stmt === false) {
                                throw new Exception("Error al preparar actualización de stock para producto " . $producto['IdProducto']);
                            }

                            if (!sqlsrv_execute($stmt)) {
                                throw new Exception("Error al ejecutar actualización de stock para producto " . $producto['IdProducto'] . ": " . print_r(sqlsrv_errors(), true));
                            }
                            
                            echo "Inventario actualizado para producto " . $producto['IdProducto'] . "\n";
                        }

                    /*******************FIN PROCEDIMIENTO ALMACENADO***************************/
                    

                }else{
                    echo "Ya Tiene Novedades Realizadas";
                }

                sqlsrv_commit($cn->getConecta()); // Confirmar la transacción si todo ha ido bien

                echo "Transacción completada correctamente.";
                
                // Cerrar la conexión
                sqlsrv_close($cn->getConecta());
            
        }catch (Exception $e) {
            sqlsrv_rollback($cn->getConecta()); // Deshacer la transacción en caso de error
            $errorMessage = $e->getMessage();
            echo "Error: " . $errorMessage;
        }
    }

    public function aprobado_merma($consecutivo, $usuario){
        $cn = new Conectar_frigopork;
        
        try{

            $conexion = $cn->getConecta();
            sqlsrv_begin_transaction($conexion);

            //sqlsrv_begin_transaction($cn->getConecta()); // Iniciar la transacción

            
            $query = "SELECT TOP(1) tipo FROM fmv_documento WHERE consecutivo = ?";
            $params = array($consecutivo);
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($conexion, $query, $params, $options);
            if( $reg === false ){
                throw new Exception("Error al ejecutar consulta: " . print_r(sqlsrv_errors(), true));
            }else{
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $tipo = $stmt["tipo"];
                }
            }     
                
            if($tipo == '119'){

                $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '105' ";
                $params = array($consecutivo);
                $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                $reg = sqlsrv_query($conexion, $query, $params, $options);
                if( $reg === false ){
                    throw new Exception("Error al ejecutar consulta.");
                }else{
                    while($stmt= sqlsrv_fetch_array($reg)) {
                        $tecnocarnes = $stmt["tecnocarnes"];
                    }
                }

				if($tecnocarnes == NULL){      

                    $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                    nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                    condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                    retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                    notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                    exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                    Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                    Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                    Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, RangoResolucion, 
                    Nit_Empresa, Codigo_Direccion_Empresa)

                    (SELECT '17' AS SW, '118' AS TIPO, '118' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                    fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                    t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                    0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, d.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                    '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                    'S' AS exportado, 'FT' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                    d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                    td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '119' AS Tipo_Docto_Base, 
                    '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 'FT 0 0'  AS RangoResolucion,
                    d.Nit_Empresa, d.Codigo_Direccion_Empresa

                    FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                    WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '118' AND
                    d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                    d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                    cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                    $reg =  sqlsrv_prepare($conexion, $sql);                    
                    if(sqlsrv_execute($reg)){
                        echo "Merma Agregado correctamente \n";                        
                    }else{
                        throw new Exception("Merma No Agregada");
                    }

                    $sql1="INSERT INTO Documentos_Lin
                        (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                        IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                        Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                        Valor_Comision_Vendedor, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                        Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                        Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                        Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                        Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, Bodega, IdOtroImpuesto, TarifaOtroImpuesto)

                        (SELECT '17' AS sw, '118' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                        dt.fac_id AS Numero_Docto_Base,'0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                        dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.nvd_cantidad_afectada AS Cantidad_Facturada,
                        (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                        vd.Costo_Unitario, vd.Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, vd.Porcentaje_Descuento_1,
                        0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                        vd.IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                        ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                        0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                        0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                        0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8, vd.Bodega,
                        vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                                
                        FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd

                        WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '105' AND c.tipo = '118' AND dt.estado <> 'RECHAZADO' AND
                        dt.consecutivo = fd.consecutivo AND dt.nvd_cantidad_afectada > 0 AND
                        d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                        d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                        dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";
                        $reg1 =  sqlsrv_prepare($conexion, $sql1);                        
                        if(sqlsrv_execute($reg1)){
                            echo "Merma detalle aprobado correctamente \n";
                        }else{
                            throw new Exception("Merma No aprobado detalle");
                        }                    

                    $sql3="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = 118 ";
                    $reg3 =  sqlsrv_prepare($conexion, $sql3);                        
                    if(sqlsrv_execute($reg3)){
                        echo "Consecutivo Merma Actualizado correctamente. \n";
                    }else{
                        throw new Exception("Se produjo un error desconocido al ejecutar la consulta de actualización.");
                    }

                    $sql4="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '118'), tipo2='118'
                            WHERE tnv_id = '105' AND consecutivo = '$consecutivo' ";
                    $reg4 =  sqlsrv_prepare($conexion, $sql4);                                
                    if(sqlsrv_execute($reg4)){
                        echo "Se Actualizo #Doc Tecnocarnes \n";                            
                    }else{
                        throw new Exception("No se Actualizo #Doc Tecnocarnes");
                    }

                    $sql2="UPDATE Documentos SET valor_total = 
                    (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                    FROM  Documentos_Lin DL, fmv_documentotmp dt
                    WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='118' AND dt.nvd_producto_id = DL.IdProducto)
                    WHERE tipo = '118' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '118' ) ";
                    $reg2 =  sqlsrv_prepare($conexion, $sql2);                                
                    if(sqlsrv_execute($reg2)){
                        echo "Valor Total Actualizado correctamente \n";                        
                    }else{
                        throw new Exception("No Actualizado Valor Total Merma ");
                    }
                }else{
                    echo "Ya Tiene Novedades Realizadas";
                }

            }else if($tipo == '400'){

                $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '105' ";
                $params = array($consecutivo);
                $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
                $reg = sqlsrv_query($conexion, $query, $params, $options);
                if( $reg === false ){
                    throw new Exception("Error al ejecutar consulta.");
                }else{
                    while($stmt= sqlsrv_fetch_array($reg)) {
                        $tecnocarnes = $stmt["tecnocarnes"];
                    }
                }

				if($tecnocarnes == NULL){      

                    $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                    nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                    condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                    retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                    notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                    exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                    Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                    Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                    Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, RangoResolucion, 
                    Nit_Empresa, Codigo_Direccion_Empresa)

                    (SELECT '17' AS SW, '403' AS TIPO, '403' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                    fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                    t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                    0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, d.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                    '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                    'S' AS exportado, 'FB' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                    d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                    td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '119' AS Tipo_Docto_Base, 
                    '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '21/01/2025' AS FechaResolucion, 'FB 0 0'  AS RangoResolucion,
                    d.Nit_Empresa, d.Codigo_Direccion_Empresa

                    FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                    WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '403' AND
                    d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                    d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                    cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                    $reg =  sqlsrv_prepare($conexion, $sql);                    
                    if(sqlsrv_execute($reg)){
                        echo "Merma Agregado correctamente \n";                        
                    }else{
                        throw new Exception("Merma No Agregada");
                    }

                    $sql1="INSERT INTO Documentos_Lin
                        (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                        IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                        Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                        Valor_Comision_Vendedor, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                        Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                        Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                        Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                        Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, Bodega, IdOtroImpuesto, TarifaOtroImpuesto)

                        (SELECT '17' AS sw, '403' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                        dt.fac_id AS Numero_Docto_Base,'0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                        dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.nvd_cantidad_afectada AS Cantidad_Facturada,
                        (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                        vd.Costo_Unitario, vd.Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, vd.Porcentaje_Descuento_1,
                        0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                        vd.IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                        ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                        0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                        0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                        0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8, vd.Bodega,
                        vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                                
                        FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd

                        WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '105' AND c.tipo = '403' AND dt.estado <> 'RECHAZADO' AND
                        dt.consecutivo = fd.consecutivo AND dt.nvd_cantidad_afectada > 0 AND
                        d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                        d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                        dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";
                        $reg1 =  sqlsrv_prepare($conexion, $sql1);                        
                        if(sqlsrv_execute($reg1)){
                            echo "Merma detalle aprobado correctamente \n";
                        }else{
                            throw new Exception("Merma No aprobado detalle");
                        }

                    $sql3="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = 403 ";
                    $reg3 =  sqlsrv_prepare($conexion, $sql3);                        
                    if(sqlsrv_execute($reg3)){
                        echo "Consecutivo Merma Actualizado correctamente. \n";
                    }else{
                        throw new Exception("Se produjo un error desconocido al ejecutar la consulta de actualización.");
                    }

                    $sql4="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '403'), tipo2='403'
                            WHERE tnv_id = '105' AND consecutivo = '$consecutivo' ";
                    $reg4 =  sqlsrv_prepare($conexion, $sql4);                                
                    if(sqlsrv_execute($reg4)){
                        echo "Se Actualizo #Doc Tecnocarnes \n";                            
                    }else{
                        throw new Exception("No se Actualizo #Doc Tecnocarnes");
                    }

                    $sql2="UPDATE Documentos SET valor_total = 
                    (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                    FROM  Documentos_Lin DL, fmv_documentotmp dt
                    WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='403' AND dt.nvd_producto_id = DL.IdProducto)
                    WHERE tipo = '403' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '403' ) ";
                    $reg2 =  sqlsrv_prepare($conexion, $sql2);                                
                    if(sqlsrv_execute($reg2)){
                        echo "Valor Total Actualizado correctamente \n";                        
                    }else{
                        throw new Exception("No Actualizado Valor Total Merma ");
                    }
                }else{
                    echo "Ya Tiene Novedades Realizadas";
                }

            }

            sqlsrv_commit($conexion); // Confirmar la transacción si todo ha ido bien

            echo "Transacción completada correctamente.";

            
        }catch (Exception $e) {

            if (isset($conexion)) {
                sqlsrv_rollback($conexion);
            }
            echo "Error: " . $e->getMessage();
        }
    }

    public function aprobado_nc($consecutivo, $usuario){
        $cn = new Conectar_frigopork;

        try{
            sqlsrv_begin_transaction($cn->getConecta()); // Iniciar la transacción

            $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '107' ";
            $params = array($consecutivo);
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            if( $reg === false ){
                throw new Exception("Error al ejecutar consulta.");
            }else{
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $tecnocarnes = $stmt["tecnocarnes"];
                }
            }

			if($tecnocarnes == NULL){

                $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                notas, pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, RangoResolucion,
                Nit_Empresa, Codigo_Direccion_Empresa)

                (SELECT '32' AS SW, '117' AS TIPO, '117' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                t.condicion, 0 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, td.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                'S' AS exportado, 'RF' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '501' AS Tipo_Docto_Base, 
                '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 'RF 0 0' AS RangoResolucion,
                d.Nit_Empresa, d.Codigo_Direccion_Empresa

                FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '117' AND
                d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";

                $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                
                if(sqlsrv_execute($registros)){
                    echo"Nota Cerdito Agregado correctamente \n";              
                }else{
                    throw new Exception("Nota Cerdito No Agregada");
                }
        
                $sql1="INSERT INTO Documentos_Lin
                (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                Valor_Comision_Vendedor, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, Bodega, vd.IdOtroImpuesto, vd.TarifaOtroImpuesto)

                (SELECT '32' AS sw, '117' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                dt.fac_id AS Numero_Docto_Base, '0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,   CASE WHEN dt.nvd_cantidad_facturada = dt.cantidad_cambiar then 
					dt.nvd_cantidad_facturada ELSE dt.cantidad_cambiar END AS Cantidad_Facturada,
                (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                vd.Costo_Unitario, CASE WHEN dt.valor_uni = dt.valor_cambiar THEN dt.valor_uni ELSE  (dt.valor_uni - dt.valor_cambiar) END AS Valor_Unitario,
                vd.Valor_Impuesto, vd.Porcentaje_Impuesto, 0 AS Porcentaje_Descuento_1,
                0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                vd.IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8, vd.Bodega,
                vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                        
                FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd

                WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '107' AND c.tipo = '117' AND
                dt.consecutivo = fd.consecutivo AND 
                d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";

                $registros =  sqlsrv_prepare($cn->getConecta(), $sql1);                
                if(sqlsrv_execute($registros)){                        
                    echo"NC aprobado detalle correctamente \n";                  
                }else{
                    throw new Exception("NC detalle No Agregada");
                }

                $sql3="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '117' ";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql3);                            
                if(sqlsrv_execute($registros)){
                    echo"Consecutivo NC Actualizado correctamente \n";                            
                }else{
                    throw new Exception("Consecutivo NC No Actualizado");
                }
                
                $sql4="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '117'), tipo2='117' WHERE tnv_id = '107' AND consecutivo = '$consecutivo' ";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql4);                            
                if(sqlsrv_execute($registros)){
                    echo" Se Actualizo #Doc Tecnocarnes \n";                            
                }else{
                    throw new Exception("No se Actualizo #Doc Tecnocarnes");
                }

                $sql2="UPDATE Documentos SET valor_total = 
                (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                FROM  Documentos_Lin DL, fmv_documentotmp dt
                WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='117' AND dt.nvd_producto_id = DL.IdProducto)
                WHERE tipo = '117' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '117' ) ";
                $registros =  sqlsrv_prepare($cn->getConecta(), $sql2);
                if(sqlsrv_execute($registros)){
                    echo"Valor Total Actualizado correctamente \n";                        
                }else{
                    throw new Exception("Valor Total No Actualizado");
                }

            }else{
                echo "Ya Tiene Novedades Realizadas";
            }

            sqlsrv_commit($cn->getConecta()); // Confirmar la transacción si todo ha ido bien

            echo "Transacción completada correctamente.";

            
        }catch (Exception $e) {

            sqlsrv_rollback($cn->getConecta()); // Deshacer la transacción en caso de error

            $errorMessage = $e->getMessage();
            echo "Error: " . $errorMessage;
        }
    }

    public function aprobado_nd($consecutivo, $usuario){
        $cn = new Conectar_frigopork;

        try{
            sqlsrv_begin_transaction($cn->getConecta()); // Iniciar la transacción

            $query = "SELECT TOP(1) tecnocarnes FROM fmv_documentotmp WHERE consecutivo = ? AND tnv_id = '108' ";
            $params = array($consecutivo);
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $query, $params, $options);
            if( $reg === false ){
                throw new Exception("Error al ejecutar consulta.");
            }else{
                while($stmt= sqlsrv_fetch_array($reg)) {
                    $tecnocarnes = $stmt["tecnocarnes"];
                }
            }

				if($tecnocarnes == NULL){

                    $sql="INSERT INTO Documentos (SW, TIPO, MODELO, Numero_Documento, Numero_Docto_Base,
                    nit_Cedula, codigo_direccion, Fecha_Hora_Factura,Fecha_Hora_Vencimiento,Fecha_orden_Venta,
                    condicion,valor_total, valor_aplicado, Retencion_1,Retencion_2, Retencion_3, retencion_causada, retencion_iva,retencion_ica,
                    retencion_descuento, descuento_pie, DescuentoOrdenVenta, descuento_1, descuento_2, descuento_3, costo, IdVendedor, anulado, usuario,
                    notas,pc, fecha_hora, duracion, bodega, Valor_impuesto, Impuesto_Consumo, impuesto_deporte, concepto, vencimiento_presup, 
                    exportado, prefijo, moneda, CentroDeCostosDoc, valor_mercancia, abono, Comision_Vendedor, Tasa_Moneda_Ext, Tomador, Tasa_Fija_o_Variable, Punto_FOB,
                    Fletes_Moneda_Ext, Miselaneos_Moneda_Ext, Cargo_Por_Fletes, Impuesto_Por_Fletes, Total_Items, Nombre_Cliente, Ordenado_Por, Telefono_De_Envio_1,
                    Telefono_De_Envio_2, Factura_Impresa, IdFormaEnvio, IdTransportador, nit_Cedula_2, codigo_direccion_2, Numero_Docto_Base_2, Tipo_Docto_Base, 
                    Tipo_Docto_Base_2, IdActividadEconomica, TarifaReteFuenteCree, Valor_ReteCree, IdVehiculo, d.Retencion_4, Resolucion, FechaResolucion, RangoResolucion, 
                    Nit_Empresa, Codigo_Direccion_Empresa)

                    (SELECT '31' AS SW, '116' AS TIPO, '116' AS MODELO, (c.siguiente+1) AS Numero_Documento, fd.fac_id AS Numero_Docto_Base,
                    fd.cliente As nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Hora_Factura, GETDATE() AS Fecha_Hora_Vencimiento, GETDATE() AS Fecha_orden_Venta,
                    t.condicion, 32000 AS valor_total, 0 AS valor_aplicado, 0 AS Retencion_1, 0 AS Retencion_2, 0 AS Retencion_3, 0 AS retencion_causada, 0 AS retencion_iva, 0 AS retencion_ica,
                    0 AS retencion_descuento, 0 AS descuento_pie, fd.DescuentoOrdenVenta, 0 AS descuento_1, 0 AS descuento_2,0 AS descuento_3, 0 AS costo, td.IdVendedor, 'N' AS anulado, u.usu_usuario AS usuario,
                    '$consecutivo' AS notas, HOST_NAME() AS pc, GETDATE() AS fecha_hora, 0 AS duracion, d.Bodega, d.Valor_impuesto, d.Impuesto_Consumo, d.impuesto_deporte, d.concepto, GETDATE() AS vencimiento_presup, 
                    'S' AS exportado, 'BF' AS prefijo, d.moneda, d.CentroDeCostosDoc, d.valor_mercancia, d.abono, d.Comision_Vendedor, d.Tasa_Moneda_Ext, d.Tomador, d.Tasa_Fija_o_Variable, d.Punto_FOB,
                    d.Fletes_Moneda_Ext, d.Miselaneos_Moneda_Ext, d.Cargo_Por_Fletes, d.Impuesto_Por_Fletes, 2 AS Total_Items, d.Nombre_Cliente, '' AS Ordenado_Por, td.telefono_1 AS Telefono_De_Envio_1,
                    td.telefono_2 AS Telefono_De_Envio_2, d.Factura_Impresa, d.IdFormaEnvio, d.IdTransportador, d.nit_Cedula_2, d.codigo_direccion_2, '0' AS Numero_Docto_Base_2, '501' AS Tipo_Docto_Base, 
                    '0' AS Tipo_Docto_Base_2, d.IdActividadEconomica, d.TarifaReteFuenteCree, d.Valor_ReteCree, d.IdVehiculo, d.Retencion_4, '0' AS Resolucion, '01/01/2001' AS FechaResolucion, 'BF 0 0' AS RangoResolucion,
                    d.Nit_Empresa, d.Codigo_Direccion_Empresa

                    FROM fmv_documento fd, consecutivos c, TblTerceros t, Terceros_Dir td, Documentos d, fmv_usuario u

                    WHERE fd.consecutivo = '$consecutivo' AND fd.estado <> 'ANULADO' AND c.tipo = '116' AND
                    d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                    d.codigo_direccion = td.codigo_direccion AND u.usu_id = $usuario AND
                    cast (fd.cliente As varchar(18)) = t.nit_cedula AND cast (fd.cliente As varchar(18)) = td.nit)";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql);                    
                    if(sqlsrv_execute($registros)){
                        echo"Nota Debito Agregado correctamente \n";                 
                    }else{
                        throw new Exception("Nota Debito No Agregado ");
                    }
        
                    $sql1="INSERT INTO Documentos_Lin
                    (sw,tipo, seq, modelo, Numero_Documento, Numero_Docto_Base, Numero_Lote, Nit_Cedula, Codigo_Direccion, Fecha_Documento,
                    IdProducto, IdUnidad, Factor_Conversion, Cantidad_Facturada, Cantidad_Pendiente, Cantidad_Orden, Costo_Unitario, Valor_Unitario,
                    Valor_Impuesto, Porcentaje_Impuesto, Porcentaje_Descuento_1, Porcentaje_Descuento_2,Porcentaje_Descuento_3, IdVendedor, Comision_Vendedor,
                    Valor_Comision_Vendedor, IdBodega, Maneja_Inventario, Tomador, IdMoneda, Tasa_Moneda_Ext, CentroDeCostosDoc,
                    Nota_Linea, Unidades, Fecha_Vence, Exportado, Costo_Unitario_Inicial,
                    Porcentaje_ReteFuente, Envase, Numero_Lote_Destino, serial, Impuesto_Consumo, Porcentaje_ReteFuente_2,
                    Porcentaje_ReteFuente_3, Porcentaje_ReteFuente_4, Emp_1, Emp_2, Emp_3, Emp_4, Emp_5, Emp_6,
                    Emp_7, Emp_8, Tara_1, Tara_2, Tara_3, Tara_4, Tara_5, Tara_6, Tara_7, Tara_8, Bodega, IdOtroImpuesto, TarifaOtroImpuesto)

                    (SELECT '31' AS sw, '116' AS tipo, ROW_NUMBER() OVER(ORDER BY  dt.nvd_producto_id ASC) AS seq, vd.Modelo AS Modelo,  (c.siguiente+1) AS Numero_Documento,
                    dt.fac_id AS Numero_Docto_Base, '0' AS Numero_Lote, fd.cliente AS Nit_Cedula, d.codigo_direccion,  GETDATE() AS Fecha_Documento,
                    dt.nvd_producto_id As IdProducto, '1' AS IdUnidad, '1' AS Factor_Conversion,  dt.cantidad_cambiar AS Cantidad_Facturada,
                    (dt.nvd_cantidad_recibir)* -1 AS Cantidad_Pendiente, dt.nvd_cantidad_facturada AS Cantidad_Orden, 
                    vd.Costo_Unitario, dt.valor_cambiar AS Valor_Unitario, vd.Valor_Impuesto, vd.Porcentaje_Impuesto, 0 AS Porcentaje_Descuento_1,
                    0 AS Porcentaje_Descuento_2, 0 AS Porcentaje_Descuento_3, d.IdVendedor, 0 AS Comision_Vendedor, 0 AS Valor_Comision_Vendedor,
                    vd.IdBodega, 'S' AS Maneja_Inventario, '' AS Tomador, vd.IdMoneda, 1 AS Tasa_Moneda_Ext, '0' AS CentroDeCostosDoc,
                    ' ' AS Nota_Linea, '1' AS Unidades, d.Fecha_Hora_Factura AS Fecha_Vence, 'N' AS Exportado, 0 AS Costo_Unitario_Inicial,
                    0 AS Porcentaje_ReteFuente, 0 AS Envase, 0 AS Numero_Lote_Destino, '' AS serial, 0 AS Impuesto_Consumo, 0 AS Porcentaje_ReteFuente_2,
                    0 AS Porcentaje_ReteFuente_3, 0 AS Porcentaje_ReteFuente_4, 0 AS Emp_1, 0 AS Emp_2, 0 AS Emp_3, 0 AS Emp_4, 0 AS Emp_5, 0 AS Emp_6,
                    0 AS Emp_7, 0 AS Emp_8, 0 AS Tara_1, 0 AS Tara_2, 0 AS Tara_3, 0 AS Tara_4, 0 AS Tara_5, 0 AS Tara_6, 0 AS Tara_7, 0 AS Tara_8, vd.Bodega,
                    vd.IdOtroImpuesto, vd.TarifaOtroImpuesto
                            
                    FROM fmv_documentotmp dt, fmv_documento fd, Documentos d, consecutivos c, VISTA_DOCUMENTOSLIN vd

                    WHERE dt.consecutivo = '$consecutivo' AND dt.tnv_id = '108' AND c.tipo = '116' AND
                    dt.consecutivo = fd.consecutivo AND 
                    d.Numero_Documento = dt.fac_id AND d.tipo = dt.tipo AND
                    d.Numero_Documento = fd.fac_id AND d.tipo = fd.tipo AND 
                    dt.tipo = vd.tipo AND dt.fac_id = vd.Numero_Documento AND vd.idproducto = dt.nvd_producto_id)";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql1);                
                    if(sqlsrv_execute($registros)){                        
                        echo"ND aprobado detalle correctamente \n";
                    }else{
                        throw new Exception("ND No aprobado detalle ");
                    }
    
                    $sql3="UPDATE Consecutivos SET siguiente = siguiente+1 WHERE tipo = '116' ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql3);
                    if(sqlsrv_execute($registros)){
                        echo"Consecutivo ND Actualizado correctamente \n";
                    }else{
                        throw new Exception("Consecutivo ND No Actualizado correctamente");
                    }

                    $sql4="UPDATE fmv_documentotmp SET tecnocarnes = (SELECT siguiente FROM Consecutivos WHERE tipo = '116'), tipo2='116' WHERE tnv_id = '108' AND consecutivo = '$consecutivo' ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql4);                    
                    if(sqlsrv_execute($registros)){
                        echo"Se Actualizo #Doc Tecnocarnes \n";                            
                    }else{
                        throw new Exception("No se Actualizo #Doc Tecnocarnes");
                    }

                    $sql2="UPDATE Documentos SET valor_total = 
                    (SELECT SUM(((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO)) - ((DL.CANTIDAD_FACTURADA * DL.VALOR_UNITARIO) * (DL.PORCENTAJE_DESCUENTO_1/100 ))+(CANTIDAD_FACTURADA * Valor_Impuesto)) AS valor_total
                    FROM  Documentos_Lin DL, fmv_documentotmp dt
                    WHERE  consecutivo = '$consecutivo' AND DL.tipo = dt.tipo2 AND DL.Numero_Documento = dt.tecnocarnes AND DL.tipo='116' AND dt.nvd_producto_id = DL.IdProducto)
                    WHERE tipo = '116' AND Numero_documento = (SELECT DISTINCT tecnocarnes from fmv_documentotmp where consecutivo = '$consecutivo' AND tipo2 = '116' ) ";
                    $registros =  sqlsrv_prepare($cn->getConecta(), $sql2);                            
                    if(sqlsrv_execute($registros)){
                        echo"Valor Total ND Actualizado correctamente \n";                        
                    }else{
                        throw new Exception("Valor Total No Actualizado");
                    }

                }else{
                    echo "Ya Tiene Novedades Realizadas";
                }
    
                sqlsrv_commit($cn->getConecta()); // Confirmar la transacción si todo ha ido bien
    
                echo "Transacción completada correctamente.";    
                
        }catch (Exception $e) {
            sqlsrv_rollback($cn->getConecta()); // Deshacer la transacción en caso de error    
            $errorMessage = $e->getMessage();
            echo "Error: " . $errorMessage;
        }
    }

    public function get_tecnocarnes($consecutivo){
        $cn = new Conectar_frigopork;
            $query = "SELECT DISTINCT dt.consecutivo, n.tnv_descripcion, dt.tecnocarnes, dt.tipo2, p.prefijo, p.TipoDoctos
                    FROM fmv_documentotmp dt, fmv_p_tipo_novedad n, TblTipoDoctos p
                    WHERE  consecutivo = '$consecutivo' AND dt.tnv_id IN ('104', '105', '107', '108') AND
                    dt.tnv_id = n.tnv_id AND p.idTipoDoctos = dt.tipo2";

            $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function validar_doc($consecutivo){
        $cn = new Conectar_frigopork;
            $query = "SELECT d.tipo, p.TipoDoctos, d.prefijo, d.Numero_documento, d.Numero_Docto_Base
            FROM Documentos d, fmv_documento fd, TblTipoDoctos p
            WHERE d.Numero_Docto_Base = fd.fac_id AND  d.tipo = p.idTipoDoctos AND d.Fecha_Hora_Factura > '01-01-2022' AND
            d.tipo IN ('102','118','117','116') AND fd.consecutivo = '$consecutivo'";

            $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                        if(empty($resultado)){
                            $resultado[] = null;
                        }else{
                            return $resultado;
                        }
            }
        
    }

    public function get_tecnocarnes_dev($consecutivo){
        $cn = new Conectar_frigopork;
            $query = "SELECT DISTINCT dt.consecutivo, n.tnv_descripcion, dt.tecnocarnes, dt.tipo2, p.prefijo, p.TipoDoctos
                    FROM fmv_documentotmp dt, fmv_p_tipo_novedad n, TblTipoDoctos p
                    WHERE  consecutivo = '$consecutivo' AND dt.tnv_id = '104' AND
                    dt.tnv_id = n.tnv_id AND p.idTipoDoctos = dt.tipo2 ";

            $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }

    public function update_inventario($tipo2, $numero){
        $cn = new Conectar_frigopork;
            $query = "EXEC SP_ACTUALIZAR_INVENTARIO  $tipo2, $numero, 1 ";    
            $registros = sqlsrv_prepare($cn->getConecta(), $query);
            if(sqlsrv_execute($registros)){
                echo" ".$registros;
                echo" Procedimiento No Actualizado \n". $tipo2." ".$numero;                   
            }else{
                echo" ".$registros; 
                echo" Procedimiento Actualizado Correctamente \n". $tipo2." ".$numero; 
                
            }                
        
    }

    public function consultar_doc($tipo,$numero_documento){

        $cn = new Conectar_frigopork;           

        $sql1= "SELECT * FROM fmv_documento WHERE fac_id = '$numero_documento' AND tipo = '$tipo' AND estado IN ('PENDIENTE', 'EXPORTADO', 'APROBADO', 'AUDITORIA') ";
        $params = array();
        $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
        $reg = sqlsrv_query($cn->getConecta(), $sql1, $params, $options);
        $row_count = sqlsrv_num_rows($reg);
        if($row_count > 0){
            echo "Ya existe", $tipo,$numero_documento;
        }else{
            //Se modifica la consulta para que valide que la factura no sea mayor a 12 meses
            //$sql2= "SELECT * FROM Documentos WHERE tipo = '$tipo' AND Numero_documento = '$numero_documento'";
            $sql2= "SELECT * FROM Documentos WHERE tipo = '$tipo' AND Numero_documento = '$numero_documento' AND CONVERT(date, Fecha_Hora_Factura) >= DATEADD(YEAR, -1, GETDATE())";
            $params = array();
            $options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
            $reg = sqlsrv_query($cn->getConecta(), $sql2, $params, $options);
            $row_count = sqlsrv_num_rows($reg);
            if($row_count > 0){
                echo "Documento existente en tecnocarnes";                    
            }else{                   
                echo "0";
            }            
        }        
    }

    public function consultar_doc1($numero_documento){

        $cn = new Conectar_frigopork;            

        $sql= "SELECT d.tipo, p.TipoDoctos, d.prefijo, d.Numero_documento, d.Numero_Docto_Base, d.notas
                FROM Documentos d, TblTipoDoctos p
                WHERE d.Numero_Docto_Base = '$numero_documento' AND  d.tipo = p.idTipoDoctos 
                AND d.Fecha_Hora_Factura > '01-01-2022' AND d.tipo IN ('102','118','117','116')
            ";        
        $registros = sqlsrv_query($cn->getConecta(), $sql);

        if( $registros === false )  {
             echo "Error al ejecutar consulta.</br>";
        }   else    {
                
            while($stmt= sqlsrv_fetch_array($registros)) {
                $resultado[] = $stmt;                     
            }                 
                
            if(empty($resultado)){
                $resultado[] = null;
            }else{
                return $resultado;
            }
         }
        
    }

    public function consultar_time_doc($tipo,$numero_documento){
        $cn = new Conectar_frigopork; 
        $sql= "SELECT * FROM Documentos WHERE tipo = '$tipo' AND Numero_documento = '$numero_documento' AND CONVERT(date, Fecha_Hora_Factura) >= DATEADD(YEAR, -1, GETDATE())";            
        $registros = sqlsrv_query($cn->getConecta(), $sql);
        if ( $registros === false ) {
            echo "Error al ejecutar consulta";
        }  else {
            
            while($stmt= sqlsrv_fetch_array($registros)) {
                $resultado[] = $stmt;                     
            }
                 
            if(empty($resultado)){
                $resultado[] = null;
            }else{
                return $resultado;
            }
         }
        
    }

    public function get_tercero_bloqueado($tipo, $numero_documento){

        $cn = new Conectar_frigopork;            

        $sql= "SELECT t.nit_cedula, t.nombre, t.Cliente, t.bloqueo
        FROM Documentos d, TblTerceros t
        WHERE d.nit_Cedula = t.nit_cedula AND d.tipo = '$tipo' AND d.Numero_documento = '$numero_documento' ";
        
        $registros = sqlsrv_query($cn->getConecta(), $sql);

         if ( $registros === false ) {
             echo "Error al ejecutar consulta";
         }  else {
                 while($stmt= sqlsrv_fetch_array($registros)) {
                     $resultado[] = $stmt;                     
                 }
                 
                     if(empty($resultado)){
                         $resultado[] = null;
                     }else{
                         return $resultado;
                     }
         }
        
    }

    /****** Novedades Por Producto *****/
    public function get_novedadesX2_x_id($consecutivo){
        $cn = new Conectar_frigopork;
        $query = "SELECT d.consecutivo, d.tipo, nvd_producto_id,p.Producto, nvd_cantidad_facturada, d.valor_uni,
        SUM(CASE WHEN d.tnv_id = '104' THEN nvd_cantidad_afectada ELSE 0 END) as 'cantidad_devolucion',
        SUM(CASE WHEN d.tnv_id = '105' THEN nvd_cantidad_afectada ELSE 0 END) as 'cantidad_faltante', 
        d.nvd_cantidad_recibir, d.estado, d.observacion, n.estado AS est, STRING_AGG(tn.tnv_descripcion, ',') AS novedades
        FROM fmv_documentotmp d, TblProducto p, fmv_documento n, fmv_p_tipo_novedad tn
        WHERE d.consecutivo = '$consecutivo'
        AND P.IdProducto = d.nvd_producto_id
        AND n.consecutivo = d.consecutivo
        AND d.tnv_id = tn.tnv_id
        GROUP BY  d.consecutivo, d.tipo, nvd_producto_id,p.Producto, nvd_cantidad_facturada, nvd_cantidad_recibir, 
        d.estado, d.observacion, n.estado, d.valor_uni
        ORDER BY d.nvd_producto_id ASC";

        $registros = sqlsrv_query($cn->getConecta(), $query);
            if( $registros === false ){
                echo "Error al ejecutar consulta.</br>";
            }  else {
                    while($stmt= sqlsrv_fetch_array($registros)) {
                        $resultado[] = $stmt;                     
                    }
                    return $resultado;
            }
        
    }    

    public function update_novedadesp($fac_id,$tipo,$consecutivo,$IdProducto, $cantidad_facturada, $valor_uni, $novedad, $concepto, $cantidad_afectada, 
                                        $novedad2, $concepto2, $cantidad_afectada2, $cantidad_afectada_total, $observacion){
        
        $cn = new Conectar_frigopork;            

        if($cantidad_afectada_total > 0){
            $cantidad_recibir = $cantidad_afectada_total;
        }

        $sql="UPDATE fmv_documentotmp SET 
            nvd_cantidad_afectada = '$cantidad_afectada',
            nvd_cantidad_recibir = '$cantidad_recibir',
            tnv_id = '$novedad',
            con_id = '$concepto',
            observacion = '$observacion',
            otra_novedad = '1',
            estado = 'EXPORTADO'
            WHERE consecutivo = '$consecutivo' AND nvd_producto_id = '$IdProducto' ";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
            if(sqlsrv_execute($registros)){
                echo"Se Actualizo la Novedad con Producto $IdProducto \n";
            }else{
                echo"No se Actualizo la Novedad con Producto $IdProducto \n";
            }

            echo "Cantidad Afectada: ".$cantidad_afectada." Cantidad Recibir: ".$cantidad_recibir." Novedad: ".$novedad." concepto: ".$concepto." Consecutivo: ".$consecutivo;
            
        $sql="INSERT INTO fmv_documentotmp (fac_id, tipo, tnv_id, con_id, consecutivo, nvd_producto_id, nvd_cantidad_facturada, valor_uni, nvd_cantidad_recibir, nvd_cantidad_afectada,estado, nvd_fecha_creacion, otra_novedad, observacion)
            VALUES ($fac_id, $tipo, '$novedad2', '$concepto2', $consecutivo, $IdProducto, $cantidad_facturada, $valor_uni, $cantidad_recibir, $cantidad_afectada2, 'EXPORTADO', GETDATE(), 0, '$observacion')";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            if(sqlsrv_execute($registros)){
                echo"Se Agrego el faltande del producto $IdProducto \n";
            }else{
                echo"No Agregado \n";
            }               
        
    }

    public function get_detalle($consecutivo, $tipo){
        $cn = new Conectar_frigopork; 
        $query = "SELECT * FROM fmv_documentotmp
                    WHERE consecutivo = $consecutivo  AND tipo = '$tipo' AND tnv_id <> 106";
        $registros = sqlsrv_query($cn->getConecta(), $query);
        $resultado = [];
        if($registros === false){
            echo "Error al ejecutar consulta.</br>";
        } else {
            while($stmt = sqlsrv_fetch_array($registros, SQLSRV_FETCH_ASSOC)) {
                $resultado[] = $stmt;                     
            }
        }
        return $resultado;
    }

   /* public function peso_cedi_novedades($nvd_id, $peso_cedi){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_documentotmp SET peso_cedi = $peso_cedi WHERE nvd_id = $nvd_id";
        $stmt =  sqlsrv_prepare($cn->getConecta(), $sql);            
        if(sqlsrv_execute($stmt)){
            echo"Peso Cedi Actualizado correctamente";
        }else{
            echo"Peso Cedi No Actualizado";
        }
        
    }*/


}


?>