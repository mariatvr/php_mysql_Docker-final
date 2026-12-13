<?php
class Saiyajin
{
protected string $nombre;
protected int $nivel;
protected string $clase = "Saiyajin";
public static string $cabello = "Negro";
public function __construct(string $nombre, int $nivel = 10)
{
$this->nombre = $nombre;
$this->nivel = $nivel;
}
public static function MostrarColorCabello(): string
{
return "Tengo el pelo de color " . self::$cabello;
// nota no se puede usar la notacin
// "Tengo el pelo de color {self::$cabello}" con el self
}
public function setCabello(string $cabello){
self::$cabello=$cabello;
}
public function Saludar(): string
{
return "Hola soy {$this->nombre}";
}
public function Nivel(): string
{
return "{$this->nombre} es de nivel: {$this->nivel} ";
}
public function getClase(): string
{
return $this->clase;
}
public function getNombre(): string
{
return $this->nombre;
}
public function setNombre($nombre)
{
$this->nombre = $nombre;
}
}

//hago un atributo estático cuando quiero algo común para todos los objetos