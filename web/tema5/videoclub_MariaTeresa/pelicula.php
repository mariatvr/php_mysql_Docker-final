<?php

class Pelicula extends Producto {
    private string $idioma;
    private int $duracion;
    private string $genero;

    public function __construct(string $codigo, string $nombre, string $idioma, int $duracion, string $genero) { 
        parent::__construct($codigo, $nombre, 2);
        
        $this->idioma = $idioma;
        $this->duracion = $duracion;
        $this->genero = $genero;
    }

    public function getIdioma(): string {
        return $this->idioma;
    }

    public function getDuracion(): int {
        return $this->duracion;
    }

    public function getGenero(): string {
        return $this->genero;
    }

    public function __toString(): string {
        return "Película: " . parent::__toString() . " | Idioma: {$this->idioma} | Duración: {$this->duracion} min | Género: {$this->genero}";
    }
}