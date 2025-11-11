<?php
require_once __DIR__ . '/../Modelo/Conexion.php';

class UsuarioDAO {
    public function validarLogin($usuario, $clave) {
        $conexion = Conexion::conectar();
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND clave = :clave";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(":usuario", $usuario);
        $stmt->bindParam(":clave", $clave);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarUsuarios() {
        $conexion = Conexion::conectar();
        $stmt = $conexion->query("SELECT * FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregarUsuario($usuario, $clave, $rol) {
        $conexion = Conexion::conectar();
        $sql = "INSERT INTO usuarios (usuario, clave, rol) VALUES (:usuario, :clave, :rol)";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(":usuario", $usuario);
        $stmt->bindParam(":clave", $clave);
        $stmt->bindParam(":rol", $rol);
        $stmt->execute();
    }

    public function eliminarUsuario($id) {
        $conexion = Conexion::conectar();
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
    }

    public function obtenerUsuarioPorId($id) {
        $conexion = Conexion::conectar();
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarUsuario($id, $usuario, $clave, $rol) {
        $conexion = Conexion::conectar();
        $sql = "UPDATE usuarios SET usuario = :usuario, clave = :clave, rol = :rol WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(":usuario", $usuario);
        $stmt->bindParam(":clave", $clave);
        $stmt->bindParam(":rol", $rol);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
    }
}
?>
