<?php

class Cliente {
    private string $dni;
    private string $nombre;
    private array $productosAlquilados = []; 
    private array $productosDevueltos = [];  

    public function __construct(string $dni, string $nombre) {
        $this->dni = $dni;
        $this->nombre = $nombre;
    }

    public function getDni(): string {
        return $this->dni;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getProductosAlquilados(): array {
        return $this->productosAlquilados;
    }

    public function getProductosDevueltos(): array {
        return $this->productosDevueltos;
    }

    public function getTodosLosAlquileres(): array {
        return array_merge($this->productosAlquilados, $this->productosDevueltos);
    }

    public function alquilar(Producto $producto): void {
        $this->productosAlquilados[] = $producto;
    }

    public function devolver(string $codigoProducto): bool {
        foreach ($this->productosAlquilados as $indice => $producto) {
            if ($producto->getCodigo() === $codigoProducto) {
                $this->productosDevueltos[] = $producto;
                unset($this->productosAlquilados[$indice]);
                return true;
            }
        }
        return false; 
    }

    public function __clone() {
        $copiaAlquilados = [];
        foreach ($this->productosAlquilados as $p) {
            $copiaAlquilados[] = clone $p;
        }
        $this->productosAlquilados = $copiaAlquilados;

        $copiaDevueltos = [];
        foreach ($this->productosDevueltos as $p) {
            $copiaDevueltos[] = clone $p;
        }
        $this->productosDevueltos = $copiaDevueltos;
    }

    public function __toString(): string {
        $numPendientes = count($this->productosAlquilados);
        return "Cliente: {$this->nombre} (DNI: {$this->dni}) - Pendientes: {$numPendientes}";
    }
}