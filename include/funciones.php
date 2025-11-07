<?php
include 'conexion.php';

function obtenerClientes($conn) {
    $sql = "SELECT id_cliente, Nombre, apellido FROM clientes";
    $resultado = $conn->query($sql);
    $clientes = [];
    if ($resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {
            $clientes[] = $fila;
        }
    }
    return $clientes;
}
function obtenerServicios($conn) {
    $sql = "SELECT id_servicio, nombre_servicio, precio FROM servicios";
    $resultado = $conn->query($sql);
    $servicios = [];
    if ($resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {
            $servicios[] = $fila;
        }
    }
    return $servicios;
}

function obtenerTurnos($conn) {
   $sql = "SELECT 
                c.Nombre AS cliente_nombre, 
                c.Apellido AS cliente_apellido, 
                s.nombre_servicio AS servicio_nombre, 
                t.fecha, 
                t.hora,
                t.estado,
                t.metodo_pago
            FROM turnos t 
            INNER JOIN clientes c ON t.id_cliente = c.id_cliente 
            INNER JOIN servicios s ON t.id_servicio = s.id_servicio
            ORDER BY t.fecha, t.hora";
    $resultado = $conn->query($sql);
    $turnos = [];

    if ($resultado && $resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {
            $turnos[] = $fila;
        }
    }
    return $turnos;
}