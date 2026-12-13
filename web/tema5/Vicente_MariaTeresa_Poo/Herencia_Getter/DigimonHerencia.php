<?php

class DigimonHerencia {
    public function __construct(
        protected string $nombre,
        protected string $tipo,
        protected string $ataque,
        protected string $defensa,
        protected int $nivel = 1
    ) {}

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getTipo(): string {
        return $this->tipo;
    }

    public function getNivel(): int {
        return $this->nivel;
    }

    public function setNivel(int $nivel): void {
        $this->nivel = $nivel;
    }

    // Método 1
    public function Saludar(): string {
        return "¡Hola! Soy {$this->nombre}, un Digimon de tipo {$this->tipo} y nivel {$this->nivel}.<br>";
    }

    // Método 2
    public function Atacar(): string {
        return "{$this->nombre} lanza un ataque con un poder de {$this->ataque} puntos.<br>";
    }

    // Método 3
    public function MostrarDefensa(): string {
        return "La defensa de {$this->nombre} es de {$this->defensa} puntos.<br>";
    }

    public function Imprimir(): string {
        return "<b>Nombre:</b> {$this->nombre} | <b>Tipo:</b> {$this->tipo} | <b>Nivel:</b> {$this->nivel} | <b>Ataque:</b> {$this->ataque} | <b>Defensa:</b> {$this->defensa}<br>";
    }
}


?>