<?php
namespace App\Models;

class Libro
{
    private $id;
    private $titulo;
    private $autor;
    private $genero;
    private $anio;

    public function __construct($titulo, $autor, $genero, $anio, $id = null)
    {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->genero = $genero;
        $this->anio = $anio;
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'autor' => $this->autor,
            'genero' => $this->genero,
            'anio' => $this->anio
        ];
    }

    // Getters
    public function getId() { return $this->id; }
    public function getTitulo() { return $this->titulo; }
    public function getAutor() { return $this->autor; }
    public function getGenero() { return $this->genero; }
    public function getAnio() { return $this->anio; }
}