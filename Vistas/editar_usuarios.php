<?php
require_once '../Datos/UsuarioDAO.php';

session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET["id"])) {
    header("Location: lista_usuarios.php");
    exit;
}

$dao = new UsuarioDAO();
$usuario = $dao->obtenerUsuarioPorId($_GET["id"]);



if (!$usuario) {
    header("Location: lista_usuarios.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../menu.php">Mi Proyecto</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h2 class="mb-0">
                            <i class="bi bi-pencil-square"></i> Editar Usuario: <strong><?= htmlspecialchars($usuario["usuario"]) ?></strong>
                        </h2>
                    </div>
                    <form action="../Controlador/UsuarioController.php" method="POST">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['id']) ?>">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="usuario" class="form-label">Nombre de Usuario:</label>
                                <input type="text" class="form-control" id="usuario" name="usuario" value="<?= htmlspecialchars($usuario['usuario']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="clave" class="form-label">Nueva Contraseña:</label>
                                <input type="password" class="form-control" id="clave" name="clave" placeholder="Dejar en blanco para no cambiar">
                                <div class="form-text">
                                    Si no deseas cambiar la contraseña, simplemente deja este campo vacío.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="rol" class="form-label">Rol del Usuario:</label>
                                <select class="form-select" id="rol" name="rol">
                                    <option value="USER" <?= $usuario["rol"] == "USER" ? "selected" : "" ?>>Usuario</option>
                                    <option value="ADMIN" <?= $usuario["rol"] == "ADMIN" ? "selected" : "" ?>>Administrador</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="lista_usuarios.php" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" name="accion" value="Actualizar" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Actualizar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>