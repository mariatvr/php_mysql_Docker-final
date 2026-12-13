<?php
require_once "equipoDigimon.php";

$agumon = new Digimon("Agumon", "vacuna", "80", "60", 25);
$palmon = new Digimon("Palmon", "planta", "50", "40", 10);


$miEquipo = new EquipoDigimon("Los Elegidos");
$miEquipo->AnyadirDigimon($agumon);
$miEquipo->AnyadirDigimon($palmon);

echo "<b>Probando __toString con el equipo completo:</b><br>";
echo $miEquipo; 

echo "<hr>";
echo "<b>Probando __toString con un solo Digimon:</b><br>";
echo $agumon;
?>