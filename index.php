<?php
require 'vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\LibroController;

// Manejar rutas simples
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Router básico
switch ($path) {
    case '/':
    case '/login':
        // Mostrar login
        require 'src/App/Views/login.php';
        break;
        
    case '/dashboard':
        // Mostrar dashboard
        require 'src/App/Views/dashboard.php';
        break;
        
    case '/logout':
        // Cerrar sesión
        $authController = new AuthController();
        $authController->logout();
        header('Location: /login');
        exit;
        break;
        
    default:
        http_response_code(404);
        echo 'Página no encontrada';
        break;
}