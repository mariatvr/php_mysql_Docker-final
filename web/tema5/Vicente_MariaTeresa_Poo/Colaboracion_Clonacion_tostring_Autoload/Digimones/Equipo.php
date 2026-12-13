<?php
require_once "Saiyajin.php";
require_once "SuperGuerrer.php";

class Equipo {
    public function __construct(
        private Saiyajin $saiyajin1,
        private Saiyajin $saiyajin2,
        private SuperGuerrer $superGuerrer1
    ) {}

    public function getSaiyajin1(): Saiyajin {
        return $this->saiyajin1;
    }

    public function setSaiyajin1(Saiyajin $s1): void {
        $this->saiyajin1 = $s1;
    }

    // Getters y Setters que faltaban:
    public function getSaiyajin2(): Saiyajin {
        return $this->saiyajin2;
    }

    public function setSaiyajin2(Saiyajin $s2): void {
        $this->saiyajin2 = $s2;
    }

    public function getSuperGuerrer1(): SuperGuerrer {
        return $this->superGuerrer1;
    }

    public function setSuperGuerrer1(SuperGuerrer $sg1): void {
        $this->superGuerrer1 = $sg1;
    }

    public function ImprimirEquipo(): void {
        echo "Saiyajin1: {$this->saiyajin1->getNombre()}<br>";
        echo "Saiyajin2: {$this->saiyajin2->getNombre()}<br>";
        echo "SuperGuerrer: {$this->superGuerrer1->getNombre()}<br>";
    }
}
?>