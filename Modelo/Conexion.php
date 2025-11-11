<?php
class Conexion {
    public static function conectar() {
        $host = "localhost";
        $usuario = "root";
        $clave = "ucss";
        $bd = "login3capas";
        
        try {
            $conexion = new PDO("mysql:host=$host;dbname=$bd;charset=utf8", $usuario, $clave);
            return $conexion;
        } catch (PDOException $e) {
            die("❌ Error de conexión: " . $e->getMessage());
        }
    }
}
?>
