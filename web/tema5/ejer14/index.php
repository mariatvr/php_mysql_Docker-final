<?php
require_once 'Empleado.php';
require_once 'Gerente.php';
require_once 'Trabajador.php';

$empleado1 = new Empleado("Carlos", 160);

// Calculamos e imprimimos su sueldo
$empleado1->calcularSueldo();
$empleado1->imprimirDatos();

echo "<br>";

// Creamos un gerente
$gerente1 = new Gerente("María", 50000);

// Calculamos e imprimimos su sueldo
$gerente1->calcularSueldo();
$gerente1->imprimirDatos();

?>