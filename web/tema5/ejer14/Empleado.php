<?php
require_once 'Trabajador.php';

class Empleado extends Trabajador{
  private float $horasTrabajadas=0;
  protected float $valorHora = 3.5;
  
  public function __construct(string $nombre, float $sueldo=0, float $horasTrabajadas=0) {
        parent::__construct($nombre, $sueldo);
        $this->horasTrabajadas = $horasTrabajadas;
    }

    public function setHorasTrabajadas(float $horas) {
        $this->horasTrabajadas = $horas;
    }

    public function calcularSueldo() {
        $this->sueldo = $this->horasTrabajadas * $this->valorHora;
    }
}



?>