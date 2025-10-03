<?php
    define ("PI", 3.1416);
    echo PI;

    $if="Hola";

    $Nombre="Carlos";

    $nombre="Eduardo";

    echo $Nombre;
    echo $nombre;


    $frutas=["limón", "manzana"];
    $personas=["nombre"=> "Juan", "edad"=>30];

    class Persona{
        public $nombre;
        public $edad;
    }

    $oNombre=new Persona();
    $oNombre->nombre="Juan";
    $oNombre->edad=30;

    echo $oNombre->nombre;
    echo $oNombre->edad;
?>
