<?php

class Novedad extends Conectarserver{

        
        public function get_novedad(){
            $cn = new Conectarserver;
            $query = "SELECT * FROM fmv_p_tipo_Novedad";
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

        public function get_novedad_x_id($tnv_id){
            $cn = new Conectarserver;
            $query = "SELECT * FROM fmv_p_tipo_Novedad WHERE tnv_id = '$tnv_id'";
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

        public function insert_novedad($tnv_descripcion){
            $cn = new Conectarserver;
            $sql="INSERT INTO fmv_p_tipo_Novedad (tnv_descripcion, tnv_fecha_creacion)
            VALUES ('$tnv_descripcion', GETDATE())";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Agregado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Agregado";
            }
            
        }

        public function update_novedad($tnv_id, $tnv_descripcion){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_p_tipo_Novedad SET 
            tnv_descripcion = '$tnv_descripcion', 
            WHERE tnv_id = '$tnv_id'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Agregado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Agregado";
            }
            
        }
}


?>