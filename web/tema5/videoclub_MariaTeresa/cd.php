<?php

class Cd extends Producto {
    private int $duracion;
    private string $genero;

    public function __construct(string $codigo, string $nombre, int $duracion, string $genero) { 
        parent::__construct($codigo, $nombre, 1);
        
        $this->duracion = $duracion;
        $this->genero = $genero;
    }


    public function getDuracion(): int {
        return $this->duracion;
    }

    public function getGenero(): string {
        return $this->genero;
    }

    public function __toString(): string {
        return "Cd: " . parent::__toString() . " | Duración: {$this->duracion} min | Género: {$this->genero}";
    }
}