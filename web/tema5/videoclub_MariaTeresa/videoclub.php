<?php

class Videoclub {
    private string $nombre;
    private array $clientes = []; 
    private array $productos = []; 

    public function __construct(string $nombre) {
        $this->nombre = $nombre;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getClientes(): array {
        return $this->clientes;
    }

    public function getProductos(): array {
        return $this->productos;
    }

    public function addCliente(Cliente $cliente): bool {
        $dni = $cliente->getDni();
        if (isset($this->clientes[$dni])) {
            return false;
        }
        $this->clientes[$dni] = $cliente;
        return true;
    }

    public function addProducto(Producto $producto): bool {
        $codigo = $producto->getCodigo();
        if (isset($this->productos[$codigo])) {
            return false;
        }
        $this->productos[$codigo] = $producto;
        return true;
    }

    
    public function alquilar(string $dni, string $codigoProducto): bool {
        if (!isset($this->clientes[$dni]) || !isset($this->productos[$codigoProducto])) {
            return false; 
        }

        foreach ($this->clientes as $c) {
            foreach ($c->getProductosAlquilados() as $p) {
                if ($p->getCodigo() == $codigoProducto) {
                    return false;
                }
            }
        }
        $cliente = $this->clientes[$dni];
        $producto = $this->productos[$codigoProducto];
        
        $cliente->alquilar($producto);
        return true;
    }

    public function devolver(string $dni, string $codigoProducto): bool {
        if (!isset($this->clientes[$dni])) {
            return false;
        }
        return $this->clientes[$dni]->devolver($codigoProducto);
    }

    public function __clone() {
        $copiaClientes = [];
        foreach ($this->clientes as $dni => $cliente) {
            $copiaClientes[$dni] = clone $cliente;
        }
        $this->clientes = $copiaClientes;

        $copiaProductos = [];
        foreach ($this->productos as $codigo => $producto) {
            $copiaProductos[$codigo] = clone $producto;
        }
        $this->productos = $copiaProductos;
    }

    public function __toString(): string {
        $numClientes = count($this->clientes);
        $numProductos = count($this->productos);
        return "Videoclub: {$this->nombre} | Clientes: {$numClientes} | Productos: {$numProductos}";
    }
}