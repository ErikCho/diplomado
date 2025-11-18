<?php
require 'vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\LibroController;

// Inicializar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación
$authController = new AuthController();
if (!$authController->checkAuth()) {
    header('Location: login.php');
    exit;
}

$libroController = new LibroController();
$message = '';
$error = '';

// Procesar acciones CRUD
if ($_POST && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    try {
        switch ($action) {
            case 'create':
                if (isset($_POST['titulo'], $_POST['autor'], $_POST['genero'], $_POST['anio'])) {
                    $libroController->create(
                        $_POST['titulo'],
                        $_POST['autor'],
                        $_POST['genero'],
                        $_POST['anio']
                    );
                    $message = '✅ Libro agregado exitosamente';
                }
                break;
                
            case 'update':
                if (isset($_POST['id'], $_POST['titulo'], $_POST['autor'], $_POST['genero'], $_POST['anio'])) {
                    $libroController->update(
                        $_POST['id'],
                        $_POST['titulo'],
                        $_POST['autor'],
                        $_POST['genero'],
                        $_POST['anio']
                    );
                    $message = '✏️ Libro actualizado exitosamente';
                }
                break;
                
            case 'delete':
                if (isset($_POST['id'])) {
                    $libroController->delete($_POST['id']);
                    $message = '🗑️ Libro eliminado exitosamente';
                }
                break;
        }
    } catch (Exception $e) {
        $error = '❌ Error: ' . $e->getMessage();
    }
}

// Obtener libros
try {
    $libros = $libroController->getAll();
    $editingLibro = null;

    // Verificar si estamos editando
    if (isset($_GET['edit'])) {
        $editingLibro = $libroController->find($_GET['edit']);
    }
} catch (Exception $e) {
    $error = '❌ Error al cargar libros: ' . $e->getMessage();
    $libros = [];
    $editingLibro = null;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema Biblioteca</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            background: #f5f5f5;
        }
        .header {
            background: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
        }
        .btn-primary { background: #3498db; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-secondary { background: #95a5a6; color: white; }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table th {
            background: #f8f9fa;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            margin-left: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 Sistema de Gestión de Biblioteca</h1>
        <div>
            <span>Bienvenido, <strong><?php echo $authController->getUser(); ?></strong></span>
            <a href="/logout" class="logout-btn">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <?php if ($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Formulario de Libro -->
        <div class="card">
            <h2><?php echo $editingLibro ? '✏️ Editar Libro' : '➕ Agregar Nuevo Libro'; ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $editingLibro ? 'update' : 'create'; ?>">
                <?php if ($editingLibro): ?>
                    <input type="hidden" name="id" value="<?php echo $editingLibro['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Título del Libro:</label>
                    <input type="text" name="titulo" required 
                           value="<?php echo $editingLibro ? htmlspecialchars($editingLibro['titulo']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Autor:</label>
                    <input type="text" name="autor" required 
                           value="<?php echo $editingLibro ? htmlspecialchars($editingLibro['autor']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Género:</label>
                    <select name="genero" required>
                        <option value="">Seleccionar género</option>
                        <option value="Ficción" <?php echo ($editingLibro && $editingLibro['genero'] == 'Ficción') ? 'selected' : ''; ?>>Ficción</option>
                        <option value="No Ficción" <?php echo ($editingLibro && $editingLibro['genero'] == 'No Ficción') ? 'selected' : ''; ?>>No Ficción</option>
                        <option value="Ciencia" <?php echo ($editingLibro && $editingLibro['genero'] == 'Ciencia') ? 'selected' : ''; ?>>Ciencia</option>
                        <option value="Historia" <?php echo ($editingLibro && $editingLibro['genero'] == 'Historia') ? 'selected' : ''; ?>>Historia</option>
                        <option value="Biografía" <?php echo ($editingLibro && $editingLibro['genero'] == 'Biografía') ? 'selected' : ''; ?>>Biografía</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Año de Publicación:</label>
                    <input type="number" name="anio" min="1000" max="<?php echo date('Y'); ?>" required 
                           value="<?php echo $editingLibro ? $editingLibro['anio'] : ''; ?>">
                </div>
                
                <button type="submit" class="<?php echo $editingLibro ? 'btn-warning' : 'btn-primary'; ?>">
                    <?php echo $editingLibro ? 'Actualizar Libro' : 'Agregar Libro'; ?>
                </button>
                
                <?php if ($editingLibro): ?>
                    <a href="dashboard.php" class="btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Lista de Libros -->
        <div class="card">
            <h2>📖 Catálogo de Libros (<?php echo count($libros); ?>)</h2>
            
            <?php if (empty($libros)): ?>
                <p>No hay libros en el catálogo. ¡Agrega el primero!</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Género</th>
                            <th>Año</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($libros as $libro): ?>
                            <tr>
                                <td><?php echo $libro['id']; ?></td>
                                <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                                <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                                <td><?php echo htmlspecialchars($libro['genero']); ?></td>
                                <td><?php echo htmlspecialchars($libro['anio']); ?></td>
                                <td>
                                    <a href="/dashboard?edit=<?php echo $libro['id']; ?>" class="btn-warning">Editar</a>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $libro['id']; ?>">
                                        <button type="submit" class="btn-danger" onclick="return confirm('¿Eliminar este libro?')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>