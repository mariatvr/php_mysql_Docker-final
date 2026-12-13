<?php
require_once "autoload.php";
session_start();

if (!isset($_SESSION['videoclub'])) {
    header("Location: inicio_aplicacion.php");
    exit();
}

$videoclub = $_SESSION['videoclub'];
$mensaje = "";

if (isset($_POST['dni']) && isset($_POST['codigo'])) {
    $dni = $_POST['dni'];
    $codigo = $_POST['codigo'];

    if (isset($_POST['alquilar'])) {
        if ($videoclub->alquilar($dni, $codigo)) {
            $mensaje = "Alquiler realizado.";
        } else {
            $mensaje = "Ese producto ya está alquilado y no está disponible por ahora.";
        }
    }

    if (isset($_POST['devolver'])) {
        if ($videoclub->devolver($dni, $codigo)) {
            $mensaje = "Producto devuelto.";
        } else {
            $mensaje = "Este cliente no tiene alquilado ese producto.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Videoclub</title>
</head>
<body>
    <h1><?php echo $videoclub->getNombre(); ?></h1>
    <a href="inicio_aplicacion.php">Volver a cargar datos</a>

    <?php
    if ($mensaje != "") {
        echo "<p><b>$mensaje</b></p>";
    }
    ?>

    <h2>Alquilar / Devolver</h2>
    <form method="post" action="aplicacion.php">
        Cliente:
        <select name="dni">
            <?php
            foreach ($videoclub->getClientes() as $dni => $cliente) {
                echo "<option value='$dni'>" . $cliente->getNombre() . " ($dni)</option>";
            }
            ?>
        </select>
        <br><br>

        Producto:
        <select name="codigo">
            <?php
            foreach ($videoclub->getProductos() as $codigo => $producto) {
                echo "<option value='$codigo'>" . $producto->getNombre() . " ($codigo)</option>";
            }
            ?>
        </select>
        <br><br>

        <input type="submit" name="alquilar" value="Alquilar">
        <input type="submit" name="devolver" value="Devolver">
    </form>

    <h2>Clientes</h2>
    <ul>
        <?php
        foreach ($videoclub->getClientes() as $cliente) {
            echo "<li>$cliente</li>";
        }
        ?>
    </ul>

    <h2>Productos</h2>

    <h3>Películas</h3>
    <ul>
        <?php
        foreach ($videoclub->getProductos() as $producto) {
            if ($producto instanceof Pelicula) {
                echo "<li>$producto</li>";
            }
        }
        ?>
    </ul>

    <h3>CDs</h3>
    <ul>
        <?php
        foreach ($videoclub->getProductos() as $producto) {
            if ($producto instanceof Cd) {
                echo "<li>$producto</li>";
            }
        }
        ?>
    </ul>

    <h3>Juegos</h3>
    <ul>
        <?php
        foreach ($videoclub->getProductos() as $producto) {
            if ($producto instanceof Juego) {
                echo "<li>$producto</li>";
            }
        }
        ?>
    </ul>

    <h2>Alquileres</h2>

    <h3>Pendientes de devolución</h3>
    <ul>
        <?php
        foreach ($videoclub->getClientes() as $cliente) {
            foreach ($cliente->getProductosAlquilados() as $producto) {
                echo "<li>" . $cliente->getNombre() . " - $producto</li>";
            }
        }
        ?>
    </ul>

    <h3>Devueltos</h3>
    <ul>
        <?php
        foreach ($videoclub->getClientes() as $cliente) {
            foreach ($cliente->getProductosDevueltos() as $producto) {
                echo "<li>" . $cliente->getNombre() . " - $producto</li>";
            }
        }
        ?>
    </ul>

    <h3>Alquileres de un cliente</h3>
    <form method="post" action="aplicacion.php">
        <select name="dni_consulta">
            <?php
            foreach ($videoclub->getClientes() as $dni => $cliente) {
                echo "<option value='$dni'>" . $cliente->getNombre() . " ($dni)</option>";
            }
            ?>
        </select>
        <input type="submit" value="Ver">
    </form>

    <?php
    if (isset($_POST['dni_consulta'])) {
        $dniElegido = $_POST['dni_consulta'];
        $clientes = $videoclub->getClientes();

        if (isset($clientes[$dniElegido])) {
            $cliente = $clientes[$dniElegido];
            $todos = $cliente->getTodosLosAlquileres();

            echo "<h4>Historial de " . $cliente->getNombre() . "</h4>";

            if (count($todos) == 0) {
                echo "<p>No tiene alquileres.</p>";
            } else {
                echo "<ul>";
                foreach ($todos as $producto) {
                    echo "<li>$producto</li>";
                }
                echo "</ul>";
            }
        }
    }
    ?>
</body>
</html>