<?php

class Usuario extends Conectarserver{

        public function login(){
            $cn = new Conectarserver;
            if(isset($_POST["enviar"])){
                $usuario = $_POST["usu_usuario"];
                $pass = $_POST["usu_contrasena"];
                if(empty($usuario) and empty($pass)){
                    header("Location:".conectarserver::ruta()."index.php?m=2");
					exit();
                }else{
                    
                    $sql = "SELECT u.*, r.rol_descripcion 
                            FROM fmv_usuario u, fmv_p_roll r
                            WHERE usu_usuario='$usuario' AND usu_contrasena=CONVERT(VARCHAR(32),HASHBYTES('MD5','$pass'),2)
                            AND u.rol_id = r.rol_id";
                    $registros = sqlsrv_query($cn->getConecta(), $sql);
                    if( $registros === false ){
                        echo "Error al ejecutar consulta.</br>";
                    }  else {
                            while($stmt= sqlsrv_fetch_array($registros)) {
                                $resultado[] = $stmt; 
                               
                            }
                            if (is_array($resultado)==true and count($resultado)>0){
                                foreach($resultado as $row)
                                {
                                $_SESSION["usu_id"]=$row["usu_id"];
                                $_SESSION["rol_id"]=$row["rol_id"];
                                $_SESSION["usu_usuario"]=$row["usu_usuario"];
                                $_SESSION["usu_nombres"]=$row["usu_nombres"];
                                $_SESSION["usu_apellidos"]=$row["usu_apellidos"];
                                $_SESSION["rol_descripcion"]=$row["rol_descripcion"];
                                }
                                echo json_encode($_SESSION);
                                
                                if($_SESSION["rol_id"]=='8'){
                                    header("Location:".Conectarserver::ruta()."view/Historico_Novedades/");
                                }else{
                                    header("Location:".Conectarserver::ruta()."view/Novedades/");
                                }
                                exit(); 
                            }else{
                                header("Location:".Conectarserver::ruta()."index.php?m=1");
                                exit();
                            }

                            return $resultado;
                        }
                }
            }
        }

        public function get_usuario(){
            $cn = new Conectarserver;
            $query = "SELECT u.usu_id, u.usu_usuario, u.usu_nombres, u.usu_apellidos, u.usu_correo, u.usu_contrasena, u.rol_id, r.rol_descripcion, u.usu_activo, u.usu_fecha_creacion
            FROM fmv_usuario u, fmv_p_roll r
            WHERE u.rol_id = r.rol_id AND u.usu_activo = 1 ";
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

        public function get_rol(){
            $cn = new Conectarserver;
            $query = "SELECT *  FROM fmv_p_roll";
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

        public function get_usuario_x_id($usu_id){
            $cn = new Conectarserver;
            $query = "SELECT * FROM fmv_usuario WHERE usu_id = '$usu_id'";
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

        public function insert_usuario($usu_usuario,$usu_nombres,$usu_apellidos,$usu_contrasena,$usu_correo,$rol_id){
            $cn = new Conectarserver;
            $sql="INSERT INTO fmv_usuario (usu_usuario, usu_nombres, usu_apellidos, usu_contrasena, usu_correo, rol_id, usu_activo, usu_fecha_creacion)
            VALUES ('$usu_usuario','$usu_nombres','$usu_apellidos',CONVERT(VARCHAR(32),HASHBYTES('MD5','$usu_contrasena'),2),'$usu_correo',$rol_id, 1, GETDATE())";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Agregado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Agregado";
            }
            
        }

        public function update_usuario($usu_id,$usu_usuario,$usu_nombres,$usu_apellidos,$usu_contrasena,$usu_correo,$rol_id){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_usuario SET 
            usu_usuario = '$usu_usuario', 
            usu_nombres = '$usu_nombres', 
            usu_apellidos = '$usu_apellidos', 
            usu_contrasena = CONVERT(VARCHAR(32),HASHBYTES('MD5','$usu_contrasena'),2), 
            usu_correo = '$usu_correo', 
            rol_id = '$rol_id'
            WHERE usu_id = '$usu_id'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Actualizado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Actualizado";
            }
            
        }

        public function delete_usuario($usu_id){
            $cn = new Conectarserver;
            $sql="UPDATE fmv_usuario SET 
            usu_activo = '0'
            WHERE usu_id = '$usu_id'";
            $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
            
            if(sqlsrv_execute($registros)){
                echo"Anulado correctamente";
                echo"".$registros;
            }else{
                echo"".$registros; 
                    echo"No Anulado";
            }            
        }
}

class UsuarioFrigo extends Conectar_frigopork{

    
    public function insert_usuario($usu_usuario,$usu_nombres,$usu_apellidos,$usu_contrasena,$usu_correo,$rol_id){
        $cn = new Conectar_frigopork;
        $sql="INSERT INTO fmv_usuario (usu_usuario, usu_nombres, usu_apellidos, usu_contrasena, usu_correo, rol_id, usu_activo, usu_fecha_creacion)
        VALUES ('$usu_usuario','$usu_nombres','$usu_apellidos',CONVERT(VARCHAR(32),HASHBYTES('MD5','$usu_contrasena'),2),'$usu_correo',$rol_id, 1, GETDATE())";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Agregado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Agregado";
        }
        
    }

    public function update_usuario($usu_id,$usu_usuario,$usu_nombres,$usu_apellidos,$usu_contrasena,$usu_correo,$rol_id){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_usuario SET 
        usu_usuario = '$usu_usuario', 
        usu_nombres = '$usu_nombres', 
        usu_apellidos = '$usu_apellidos', 
        usu_contrasena = '$usu_contrasena', 
        usu_correo = '$usu_correo', 
        rol_id = '$rol_id'
        WHERE usu_id = '$usu_id'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Actualizado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Actualizado";
        }
        
    }

    public function delete_usuario($usu_id){
        $cn = new Conectar_frigopork;
        $sql="UPDATE fmv_usuario SET 
        usu_activo = '0'
        WHERE usu_id = '$usu_id'";
        $registros =  sqlsrv_prepare($cn->getConecta(), $sql);
        
        if(sqlsrv_execute($registros)){
            echo"Anulado correctamente";
            echo"".$registros;
        }else{
            echo"".$registros; 
                echo"No Anulado";
        }            
    }
}


?>