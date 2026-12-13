<?php

class Persona
{
    private string $nombre;
    private int $edad;


    public function cargar(string $nom, int $ed)
    {
        $this->nombre = $nom;
        $this->edad = $ed;
    }


    public function imprimir()
    {
        echo "La persona " . $this->nombre . " tiene " . $this->edad . " años.<br/>";
 }
}


$persona_1 = new Persona();
$persona_1->cargar("Pablo", 35);


$persona_2 = new Persona();
$persona_2->cargar("Juan", 40);


$persona_3 = new Persona();
$persona_3->cargar("Ana", 30);


$array = [$persona_1, $persona_2, $persona_3];
echo "Array original:<br/>";


for ($i = 0; $i < count($array); $i++) {
    $array[$i]->imprimir();
}


//Asignamos un array en otro
//$array_copia = $array;
$array_copia = [];
foreach ($array as $indice => $persona) {
    $array_copia[] = clone $persona;
}


$array_copia[0]->cargar("Pablo_cambiado", 135);
$array_copia[1]->cargar("Juan_cambiado", 140);
$array_copia[2]->cargar("Ana_cambiado", 130);


echo "<br/>";
echo "Array copia:<br/>";


for ($i = 0; $i < count($array); $i++) {
    $array_copia[$i]->imprimir();
}


echo "Array original:<br/>";


for ($i = 0; $i < count($array); $i++) {
    $array[$i]->imprimir();
}