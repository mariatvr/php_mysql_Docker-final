<?php

class Juego extends Producto {
    private string $plataforma;
    private string $genero;

    public function __construct(string $codigo, string $nombre, string $plataforma, string $genero) { 
        parent::__construct($codigo, $nombre, 3);
        
        $this->plataforma = $plataforma;
        $this->genero = $genero;
    }


    public function getPlataforma(): string {
        return $this->plataforma;
    }

    public function getGenero(): string {
        return $this->genero;
    }

    public function __toString(): string {
        return "Juego: " . parent::__toString() . " | Plataforma: {$this->plataforma} | Género: {$this->genero}";
    }
}