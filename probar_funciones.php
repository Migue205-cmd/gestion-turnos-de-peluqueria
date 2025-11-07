<?php
include 'include/funciones.php';

echo "Conexión exitosa<br>";

echo "Clientes:<br>";
$clientes = obtenerClientes($conn);
foreach ($clientes as $cliente) {
    echo "- " . $cliente['Nombre'] . " " . $cliente['apellido'] . "<br>";
}

echo "Servicios:<br>";
$servicios = obtenerServicios($conn);
foreach ($servicios as $servicio) {
    echo "- " . $servicio['nombre_servicio'] . " ($" . number_format($servicio['precio'], 2) . ")<br>";
}

echo "Turnos:<br>";
$turnos = obtenerTurnos($conn);
foreach ($turnos as $turno) {
    echo "Cliente: " . $turno['cliente'] . " | Servicio: " . $turno['servicio'] . 
         " | Fecha: " . $turno['fecha'] . " | Hora: " . $turno['hora'] . "<br>";
}
?>