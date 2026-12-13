<?php
require_once 'Trabajador.php';

class Gerente extends Trabajador{
  private float $beneficios=0;
  protected float $valorHora = 3.5;
  
  public function __construct(string $nombre, float $sueldo=0, float $beneficios=0) {
        parent::__construct($nombre, $sueldo);
        $this->beneficios = $beneficios;
    }

    public function setBeneficios(float $beneficios) {
        $this->beneficios = $beneficios;
    }

    public function calcularSueldo() {
        $this->sueldo += 0.1 * $this->beneficios;
    }
}



?>