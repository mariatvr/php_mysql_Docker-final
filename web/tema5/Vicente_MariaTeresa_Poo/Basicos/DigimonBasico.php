<?php

class DigimonBasico {
    public function __construct(
        public string $nombre,
        public string $tipo,
        public string $ataque,
        public string $defensa,
        public int $nivel = 1
    ) {}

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


    public function mostrarDetalles(): string {
        return "Nivel: {$this->nivel} | Ataque: {$this->ataque} | Defensa: {$this->defensa}";
    }
}

?>
