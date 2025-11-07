<<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "seccion_de_turnos"; 


$conexion = new mysqli($host, $user, $pass, $db);


if ($conexion->connect_error) {
    die("Error al conectar con la base de datos: " . $conexion->connect_error);
}


?>