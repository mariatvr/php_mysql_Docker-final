<?php
require_once 'Persona1.php';
require_once 'Empleado.php';

//No se puede instanciar la clase abstracta Persona, por lo que se comenta la siguiente línea
//$P1= new Persona("Ana", 25);
$E1= new Empleado("Juan", 30, 2000);

//$P1->imprimirDatos();
$E1->imprimirDatos();
$E1->imprimirSueldo();

?>