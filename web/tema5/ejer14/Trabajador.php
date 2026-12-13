<?php
abstract class Trabajador {
  protected string $nombre;
  protected float $sueldo=0;
  
  public function __construct(string $nombre, float $sueldo)
  {
    $this->nombre=$nombre;
    $this->sueldo=$sueldo;
  }

  public function setNombre(string $nombre) {
    $this->nombre = $nombre;
  }

  public function setSueldo(float $sueldo) {
    $this->sueldo = $sueldo;
  }

  abstract public function calcularSueldo();

  public function imprimirDatos()
  {
    echo 'Nombre: '.$this->nombre.'<br>';
    echo 'Sueldo: '.$this->sueldo.'<br>';
  }
  
}

?>