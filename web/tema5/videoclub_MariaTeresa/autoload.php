<?php
spl_autoload_register(function ($nombreClase) {
    require_once $nombreClase . ".php";
});