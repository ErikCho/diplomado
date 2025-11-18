<?php
namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static $pdo = null;

    public static function connect()
    {
        if (self::$pdo === null) {
            try {
                $config = [
                    'type' => 'mysql',
                    'host' => 'localhost',
                    'dbname' => 'biblioteca',
                    'user' => 'root',
                    'password' => ''  // Cambia si tu MySQL tiene contraseña
                ];

                self::$pdo = new PDO(
                    "{$config['type']}:host={$config['host']};dbname={$config['dbname']}",
                    $config['user'],
                    $config['password']
                );
                
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
            } catch (PDOException $e) {
                die('Error en la conexión a la base de datos: ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }

    public static function getLibros()
    {
        $pdo = self::connect();
        $stmt = $pdo->query("SELECT * FROM libros ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function addLibro($libro)
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare("INSERT INTO libros (titulo, autor, genero, anio) VALUES (?, ?, ?, ?)");
        $stmt->execute([$libro['titulo'], $libro['autor'], $libro['genero'], $libro['anio']]);
        return $pdo->lastInsertId();
    }

    public static function updateLibro($id, $libro)
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare("UPDATE libros SET titulo = ?, autor = ?, genero = ?, anio = ? WHERE id = ?");
        return $stmt->execute([$libro['titulo'], $libro['autor'], $libro['genero'], $libro['anio'], $id]);
    }

    public static function deleteLibro($id)
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare("DELETE FROM libros WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function getLibro($id)
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare("SELECT * FROM libros WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function validateUser($username, $password)
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        return $stmt->fetch() !== false;
    }
}