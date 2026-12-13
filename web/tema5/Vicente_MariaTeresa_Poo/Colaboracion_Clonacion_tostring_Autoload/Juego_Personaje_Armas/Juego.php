<?php


class Juego {
    private string $titulo;
    private string $motor;
    private array $personajes = [];


    public function __construct(string $t, string $m){
        $this->titulo = $t;
        $this->motor = $m;
    }


    public function setTitulo(string $t) {
        $this->titulo = $t;
    }


    public function getTitulo():string {
        return $this->titulo;
    }
    public function setMotor(string $m) {
        $this->motor = $m;
    }


    public function getMotor():string {
        return $this->motor;
    }

    public function getPersonajes(): array { 
        return $this->personajes; 
        }

    public function anyadirPersonaje(Personaje $p) {
        $this->personajes[] = $p;
    }

    public function __clone() {
        $personajesClonados = [];
        foreach ($this->personajes as $p) {
            $personajesClonados[] = clone $p;
        }
        $this->personajes = $personajesClonados;
    }


    public function __toString(): string {
        $salida = "<div style='border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;'>";
        $salida .= "<b>Título del Juego:</b> {$this->titulo}<br>";
        $salida .= "<b>Motor Gráfico:</b> {$this->motor}<br>";
        $salida .= "<b>Personajes:</b><br>";
        foreach ($this->personajes as $p) {
            $salida .= $p . "<br>";
        }
        $salida .= "</div>";
        return $salida;
    }
}
