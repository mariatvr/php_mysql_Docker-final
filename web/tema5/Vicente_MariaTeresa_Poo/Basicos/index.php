<?php
require_once "Digimon.php";

$palmon = new DigimonBasico(
    nombre: "Palmon",
    tipo: "planta",
    ataque: 50,
    defensa: 40,
    nivel: 10
);

$agumon = new DigimonBasico(
    nombre: "Agumon",
    tipo: "vacuna",
    ataque: 80,
    defensa: 60,
    nivel: 25
);

$demidevimon = new DigimonBasico(
    nombre: "DemiDevimon",
    tipo: "virus",
    ataque: 65,
    defensa: 55,
    nivel: 30
);

echo "<b>Pruebas de Palmon:</b><br>";
echo $palmon->Saludar();
echo $palmon->Atacar();
echo "<br>";

echo "<b>Pruebas de Agumon:</b><br>";
echo $agumon->Saludar();
echo $agumon->MostrarDefensa();
echo "<br>";

echo "<b>Pruebas de DemiDevimon:</b><br>";
echo $demidevimon->Saludar();
echo $demidevimon->Atacar();

?>