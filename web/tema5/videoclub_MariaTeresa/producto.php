<?php

abstract class Producto {
    private string $codigo;
    private string $nombre;
    private float $precio;

    public function __construct(string $codigo, string $nombre, float $precio) {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->precio = $precio;
    }

    public function getCodigo(): string {
        return $this->codigo;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    public function __toString(): string {
        return "[{$this->codigo}] {$this->nombre} - {$this->precio} €";
    }
}