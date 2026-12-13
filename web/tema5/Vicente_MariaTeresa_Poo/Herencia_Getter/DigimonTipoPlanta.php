<?php
require_once "DigimonHerencia.php";

class DigimonTipoPlanta extends DigimonHerencia {
    
    public function __construct(
        string $nombre,
        int $ataque,
        int $defensa,
        int $nivel = 1,
        protected float $altura,
        protected array $ataquesPlanta = []
    ) {
        parent::__construct(
            nombre: $nombre,
            tipo: "planta",
            ataque: $ataque,
            defensa: $defensa,
            nivel: $nivel
        );
    }

    public function getAltura(): float {
        return $this->altura;
    }

    public function getAtaquesPlanta(): array {
        return $this->ataquesPlanta;
    }


    public function AtacarVirus(string $tipoEnemigo): string {
        if (strtolower($tipoEnemigo) === "virus") {
            $this->nivel += 10;
            return "¡{$this->nombre} ha atacado a un Digimon tipo Virus! Gana 10 puntos. Nuevo nivel: {$this->nivel}.<br>";
        }
        return "{$this->nombre} atacó a un objetivo que no es tipo virus. El nivel se mantiene en {$this->nivel}.<br>";
    }

    public function Imprimir(): string {
        $imprimirPadre = parent::Imprimir(); 
        $listaAtaques = implode(", ", $this->ataquesPlanta);
        
        return $imprimirPadre . "-> <b>Es un Digimon de tipo PLANTA</b> | <b>Altura:</b> {$this->altura}m | <b>Ataques propios:</b> [{$listaAtaques}]<br>";
    }
}
?>