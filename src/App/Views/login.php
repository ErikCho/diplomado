<?php
require 'vendor/autoload.php';

use App\Controllers\AuthController;

// INICIALIZAR $authController PRIMERO
$authController = new AuthController();
$error = '';

// Manejar logout
if (isset($_GET['logout'])) {
    $authController->logout();
    header('Location: /login');
    exit;
}

// Procesar login si viene por POST
if ($_POST && isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if ($authController->login($username, $password)) {
        header('Location: /dashboard');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}

// Si ya está logueado, redirigir al dashboard
if ($authController->checkAuth()) {
    header('Location: /dashboard');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema Biblioteca</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 300px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #5a6fd8;
        }
        .error {
            color: #e74c3c;
            text-align: center;
            margin-bottom: 15px;
        }
        .demo-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2 style="text-align: center; color: #333;">📚 Sistema Biblioteca</h2>
        <p style="text-align: center; color: #666;">Gestión de Libros</p>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="/login">
            <div class="form-group">
                <label>Usuario:</label>
                <input type="text" name="username" required value="admin">
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required value="123456">
            </div>
            <button type="submit">Ingresar al Sistema</button>
        </form>

        <div class="demo-info">
            <strong>Credenciales de demo:</strong><br>
            Usuario: <code>admin</code> / Contraseña: <code>123456</code><br>
            Usuario: <code>bibliotecario</code> / Contraseña: <code>clave123</code>
        </div>
    </div>
</body>
</html>