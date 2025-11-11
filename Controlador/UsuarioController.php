<?php
require_once '../Datos/UsuarioDAO.php';

$dao = new UsuarioDAO();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"];

    switch ($accion) {
        case "Ingresar":
            $usuario = $_POST["usuario"];
            $clave = $_POST["clave"];
            $datosUsuario = $dao->validarLogin($usuario, $clave);

            if ($datosUsuario) {
                session_start();
                $_SESSION["usuario"] = $datosUsuario["usuario"];
                $_SESSION["rol"] = $datosUsuario["rol"];
                header("Location: ../menu.php");
                exit;
            } else {
                echo "<h3>❌ Usuario o contraseña incorrectos</h3>";
            }
            break;

        case "Agregar":
            $dao->agregarUsuario($_POST["usuario"], $_POST["clave"], $_POST["rol"]);
            header("Location: ../Vistas/lista_usuarios.php");
            break;

        case "Actualizar":
            $dao->actualizarUsuario($_POST["id"], $_POST["usuario"], $_POST["clave"], $_POST["rol"]);
            header("Location: ../Vistas/lista_usuarios.php");
            break;

        case "Eliminar":
            $dao->eliminarUsuario($_POST["id"]);
            header("Location: ../Vistas/lista_usuarios.php");
            break;
    }
}
?>
