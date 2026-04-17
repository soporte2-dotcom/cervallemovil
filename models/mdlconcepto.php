<?php

class Concepto extends Conectarserver{

        
        public function get_concepto(){
            $cn = new Conectarserver;
            $query = "SELECT * FROM fmv_p_concepto";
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

        public function get_concepto_novedad(){
            $cn = new Conectarserver;
            $query = "SELECT cn.id, c.con_descripcion, n.tnv_descripcion, cn.con_fecha_creacion
                    FROM fmv_p_concepto c, fmv_p_tipo_Novedad n, fmv_conceptoXnovedad cn
                    WHERE c.con_id = cn.con_id AND n.tnv_id = cn.tnv_id";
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

        public function get_concepto_novedad_x_id($id){
            $cn = new Conectarserver;
            $query = "SELECT cn.id, cn.con_id, cn.tnv_id, c.con_descripcion, n.tnv_descripcion, cn.con_fecha_creacion
                    FROM fmv_p_concepto c, fmv_p_tipo_Novedad n, fmv_conceptoXnovedad cn
                    WHERE c.con_id = cn.con_id AND n.tnv_id = cn.tnv_id AND cn.id = '$id'";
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

        public function get_concepto_X_novedad($idnovedad){
            $cn = new Conectarserver;
            $query = "SELECT cn.id, cn.con_id, cn.tnv_id, c.con_descripcion, n.tnv_descripcion, cn.con_fecha_creacion
            FROM fmv_p_concepto c, fmv_p_tipo_Novedad n, fmv_conceptoXnovedad cn
            WHERE c.con_id = cn.con_id AND n.tnv_id = cn.tnv_id AND cn.tnv_id  = '$idnovedad' ";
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

        public function get_concepto_x_id($con_id){
            $cn = new Conectarserver;
            $query = "SELECT * FROM fmv_p_concepto WHERE con_id = '$con_id'";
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

        public function insert_concepto($con_descripcion, $tnv_id){
            $cn = new Conectarserver;
            $sql="INSERT INTO fmv_p_concepto (con_descripcion, con_fecha_creacion)
            VALUES ('$con_descripcion', '$tnv_id', GETDATE())";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Agregado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Agregado";
            }
            
        }

        public function update_concepto($con_id, $con_descripcion){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_p_concepto SET 
            con_descripcion = '$con_descripcion'
            WHERE con_id = '$con_id'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Modificado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Modificado";
            }
            
        }

        public function insert_concepto_X_novedad($con_id, $tnv_id){
            $cn = new Conectarserver;
            $sql="INSERT INTO fmv_conceptoXnovedad (con_id, tnv_id)
            VALUES ('$con_id', '$tnv_id')";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Novedad Concepto Agregado correctamente  \n";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"Novedad Concepto No Agregado \n";
            }
            
        }

        public function update_concepto_X_novedad($con_id, $tnv_id, $id){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_conceptoXnovedad SET 
            con_id = '$con_id',
            tnv_id = '$tnv_id'
            WHERE id = '$id'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Novedad Concepto Modificado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"Novedad Concepto No Modificado";
            }
            
        }
}


?>