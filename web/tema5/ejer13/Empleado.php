<?php
require_once 'Persona1.php';

class Empleado extends Persona1{
  protected float $sueldo;
  
  public function __construct(string $nombre, int $edad=0, float $sueldo=0.0) {
        parent::__construct($nombre, $edad);
        $this->sueldo = $sueldo;
    }

    public function setSueldo(float $sueldo) {
        $this->sueldo = $sueldo;
    }

    public function imprimirSueldo() {
        echo "Sueldo: " . $this->sueldo . " euros<br>";
    }
}