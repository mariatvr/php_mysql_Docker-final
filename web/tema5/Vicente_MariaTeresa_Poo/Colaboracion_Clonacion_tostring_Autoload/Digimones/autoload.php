<?php
spl_autoload_register(function ($nombreClase) {
    $archivo = $nombreClase . '.php';
    if (file_exists($archivo)) {
        require_once $archivo;
    }
});

$agumon = new Digimon("Agumon", "vacuna", "80", "60", 25);
$palmon = new Digimon("Palmon", "planta", "50", "40", 10);

$miEquipo = new EquipoDigimon("Los Niños Elegidos");
$miEquipo->AnyadirDigimon($agumon);
$miEquipo->AnyadirDigimon($palmon);

echo "<b>Prueba del Autoloader (Unidad 17c):</b><br>";
echo $miEquipo;
?>