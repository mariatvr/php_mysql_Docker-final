<?php

class EquipoDigimon {
    private array $digimones = [];

    public function __construct(private string $nombreEquipo = "Equipo Digimon") {}

    public function getNombreEquipo(): string {
        return $this->nombreEquipo;
    }

    public function setNombreEquipo(string $nombreEquipo): void {
        $this->nombreEquipo = $nombreEquipo;
    }

    public function getDigimones(): array {
        return $this->digimones;
    }

    public function setDigimones(array $digimones): void {
        $this->digimones = $digimones;
    }

    public function AnyadirDigimon(Digimon $digimon): void {
        $this->digimones[] = $digimon;
    }

    public function __clone() {
        $digimonesClonados = [];
        foreach ($this->digimones as $digimon) {
            $digimonesClonados[] = clone $digimon;
        }
        $this->digimones = $digimonesClonados;
    }

    public function __toString(): string {
    $salida = "<b>Equipo: {$this->nombreEquipo}</b><br>";
    foreach ($this->digimones as $digimon) {
        $salida .= $digimon . "<br>"; // Concatena directamente cada Digimon
    }
    return $salida;
}

    public function ImprimirEquipo(): void {
        echo "Equipo: {$this->nombreEquipo}<br>";
        foreach ($this->digimones as $digimon) {
            echo "- {$digimon->getNombre()} (Nivel: {$digimon->getNivel()})<br>";
        }
    }
}
?>