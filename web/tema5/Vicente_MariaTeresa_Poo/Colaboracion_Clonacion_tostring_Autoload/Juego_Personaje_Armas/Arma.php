<?php
class Arma {
    public function __construct(
        private string $nombre,
        private int $danyo
    ) {}

    public function getNombre(): string {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function getDanyo(): int {
        return $this->danyo;
    }

    public function setDanyo(string $danyo): void {
        $this->danyo = $danyo;
    }

    public function __clone() {
    }

    public function __toString(): string {
        return "Arma: {$this->nombre} (Daño: {$this->danyo})";
    }
}
?>