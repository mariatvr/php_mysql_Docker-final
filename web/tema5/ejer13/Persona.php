<?php
abstract class Persona1 {
  protected string $nombre;
  protected int $edad;
  
  public function __construct(string $nombre, int $edad)
  {
    $this->nombre=$nombre;
    $this->edad=$edad;
  }

  public function imprimirDatos()
  {
    echo 'Nombre: '.$this->nombre.'<br>';
    echo 'Edad: '.$this->edad.'<br>';
  }
  
}

?>

