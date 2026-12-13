<?php
class Digimon {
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

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function getNivel(): int {
        return $this->nivel;
    }

    public function setNivel(int $nivel): void {
        $this->nivel = $nivel;
    }

    public function __toString(): string {
        return "Digimon: {$this->nombre} [Tipo: {$this->tipo} | Nivel: {$this->nivel} | Ataque: {$this->ataque} | Defensa: {$this->defensa}]";
    }
}
?>