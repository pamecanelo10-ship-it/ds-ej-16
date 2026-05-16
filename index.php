<?php

require_once 'modelo/pelicula.php';
$a= new Pelicula();
$a->Nombre = 'Titanic';
$a->Genero = 'Romantica';
$a->Duracion = 'doshoras';

$a->MostrarPelicula();

require_once 'modelo/actor.php';
$a= new Actor();
$a->Nombre = 'Harry';
$a->Apellido = 'Styles';
$a->Edad = '31';

$a->MostrarActor();