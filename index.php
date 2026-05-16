<?php

require_once 'modelo/pelicula.php';
require_once 'modelo/actor.php';

$Pelicula = new Pelicula();
$Actor = new Actor();


$Pelicula->Nombre = 'Batalla Naval';
$Pelicula->Genero = 'Accion';
$Pelicula->Duracion = '2 horas y 11 minutos';

$Actor->Nombre = 'Taylor';
$Actor->Apellido = 'Kitsch';
$Actor->Edad = '45';

$Pelicula->MostrarPelicula();
$Actor->MostrarActor();

?>