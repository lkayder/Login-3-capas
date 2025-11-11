<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Moderno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    
    <style>
        
        :root {
            --dark-bg: #1a1c20;  
            --card-bg: #22252a; 
            --primary-accent: #0d6efd;  
            --primary-hover: #0b5ed7; 
            --text-light: #f8f9fa; 
            --text-muted: #adb5bd;
            --border-color: #3e444c; 
        }

        body, html {
            height: 100%;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--dark-bg);
            font-family: 'Poppins', sans-serif; 
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background-color: var(--card-bg);
            border: none; 
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5); 
            color: var(--text-light);
        }

        .card-body {
            padding: 2.5rem; 
        }

        .card-title {
            font-weight: 700;
            margin-bottom: 2rem; 
        }

        .form-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .form-control {
            background-color: var(--dark-bg);
            border: 1px solid var(--border-color);
            color: var(--text-light);
            border-radius: 0.5rem;
            padding: 0.8rem 1rem;
            transition: all 0.3s ease; 
        }

        
        .form-control:focus {
            background-color: var(--dark-bg);
            color: var(--text-light);
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        
        .btn-primary {
            background-color: var(--primary-accent);
            border-color: var(--primary-accent);
            font-weight: 700;
            font-size: 1rem;
            padding: 0.8rem;
            border-radius: 0.5rem;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }
    </style>
</head>
<body>

    <div class="card login-card">
        <div class="card-body">
            <h2 class="card-title text-center">Iniciar Sesión</h2>
            <form action="Controlador/UsuarioController.php" method="POST">
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <input type="text" class="form-control" id="usuario" name="usuario" required placeholder="Escribe tu usuario">
                </div>
                <div class="mb-4"> <label for="clave" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="clave" name="clave" required placeholder="Escribe tu contraseña">
                </div>
                <div class="d-grid">
                    <input type="submit" name="accion" value="Ingresar" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>