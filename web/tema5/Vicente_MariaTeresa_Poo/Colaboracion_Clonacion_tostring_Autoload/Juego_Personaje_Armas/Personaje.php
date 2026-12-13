<?php
require_once "Arma.php";

class Personaje {
    private array $armas = [];

    public function __construct(
        private string $nombre,
        private int $edad,
    ) {}

    public function getNombre(): string {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setEdad(string $edad): void {
        $this->edad = $edad;
    }

    public function getEdad(): string{
        return $this->edad;
    }

    public function getArmas(): array {
        return $this->armas;
    }

    public function anyadirArma(Arma $arma): void {
        $this->armas[] = $arma;
    }

    public function __clone() {
        $armasClonadas = [];
        foreach ($this->armas as $arma) {
            $armasClonadas[] = clone $arma;
        }
        $this->armas = $armasClonadas;
    }

    public function __toString(): string {
        $salida = "Personaje: {$this->nombre} Edad: {$this->edad}<br>";
        $salida .= "<b>Inventario de Armas:</b><br>";
        foreach ($this->armas as $arma) {
            $salida .= " - " . $arma . "<br>";
        }
        return $salida;
    }
}
?>