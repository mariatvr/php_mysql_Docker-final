<?php
require_once "autoload.php";
session_start();

$videoclub = new Videoclub("Videoclub Maria Teresa");

// Clientes
for ($i = 1; $i <= 10; $i++) {
    $c = new Cliente("1111111" . $i . "A", "Cliente $i");
    $videoclub->addCliente($c);
}

// Peliculas
$videoclub->addProducto(new Pelicula("P1", "Matrix", "Español", 136, "Ciencia Ficción"));
$videoclub->addProducto(new Pelicula("P2", "El Padrino", "Inglés", 175, "Drama"));
$videoclub->addProducto(new Pelicula("P3", "Toy Story", "Español", 81, "Animación"));
$videoclub->addProducto(new Pelicula("P4", "Scream", "Español", 111, "Terror"));
$videoclub->addProducto(new Pelicula("P5", "Interestelar", "Inglés", 169, "Ciencia Ficción"));

// CDs
$videoclub->addProducto(new Cd("C1", "Thriller", 42, "Pop"));
$videoclub->addProducto(new Cd("C2", "Back in Black", 42, "Rock"));
$videoclub->addProducto(new Cd("C3", "Abbey Road", 47, "Rock"));
$videoclub->addProducto(new Cd("C4", "Motomami", 42, "Urbano"));
$videoclub->addProducto(new Cd("C5", "Dark Side of the Moon", 43, "Rock"));

// Juegos
$videoclub->addProducto(new Juego("J1", "Valorant", "PC", "Shooter"));
$videoclub->addProducto(new Juego("J2", "The Last of Us", "PS5", "Acción"));
$videoclub->addProducto(new Juego("J3", "Zelda", "Switch", "Aventura"));
$videoclub->addProducto(new Juego("J4", "FIFA 26", "PS5", "Deportes"));
$videoclub->addProducto(new Juego("J5", "Minecraft", "PC", "Sandbox"));

$videoclub->alquilar("11111111A", "P1");
$videoclub->alquilar("11111111A", "J1");
$videoclub->devolver("11111111A", "J1");

$_SESSION['videoclub'] = $videoclub;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
</head>
<body>
    <h1>Datos cargados</h1>
    <p><?php echo $_SESSION['videoclub']; ?></p>

    <form action="aplicacion.php" method="get">
        <input type="submit" value="Entrar">
    </form>
</body>
</html>