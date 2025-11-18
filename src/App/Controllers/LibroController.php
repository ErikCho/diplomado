<?php
namespace App\Controllers;

use App\Core\Database;
use App\Models\Libro;

class LibroController
{
    public function getAll()
    {
        return Database::getLibros();
    }

    public function create($titulo, $autor, $genero, $anio)
    {
        // Validar datos
        if (empty($titulo) || empty($autor) || empty($genero) || empty($anio)) {
            throw new \Exception("Todos los campos son requeridos");
        }

        if ($anio < 1000 || $anio > date('Y')) {
            throw new \Exception("El año debe ser válido");
        }

        $libro = new Libro($titulo, $autor, $genero, $anio);
        return Database::addLibro($libro->toArray());
    }

    public function update($id, $titulo, $autor, $genero, $anio)
    {
        // Validar datos
        if (empty($titulo) || empty($autor) || empty($genero) || empty($anio)) {
            throw new \Exception("Todos los campos son requeridos");
        }

        if ($anio < 1000 || $anio > date('Y')) {
            throw new \Exception("El año debe ser válido");
        }

        $libro = [
            'id' => $id,
            'titulo' => $titulo,
            'autor' => $autor,
            'genero' => $genero,
            'anio' => $anio
        ];
        return Database::updateLibro($id, $libro);
    }

    public function delete($id)
    {
        return Database::deleteLibro($id);
    }

    public function find($id)
    {
        return Database::getLibro($id);
    }
}