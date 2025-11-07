<?php
header('Content-Type: application/json');
require '../include/conexion.php';


$method = $_SERVER['REQUEST_METHOD'];

$response = [];

if ($method === 'GET') {
    try {
        $sql = "SELECT * FROM servicios";
        $result = $conexion->query($sql);

        $servicios = [];
        while ($row = $result->fetch_assoc()) {
            $servicios[] = $row;
        }

        $response['status'] = 'success';
        $response['data'] = $servicios;

    } catch (Exception $e) {
        $response['status'] = 'error';
        $response['message'] = 'Error al obtener servicios: ' . $e->getMessage();
    }

} elseif ($method === 'POST') {
    // 🔵 Registrar un nuevo servicio
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['nombre_servicio'], $data['descripcion'], $data['precio'])) {
        $response['status'] = 'error';
        $response['message'] = 'Faltan datos obligatorios.';
    } else {
        $nombre_servicio = $data['nombre_servicio'];
        $descripcion = $data['descripcion'];
        $precio = $data['precio'];

        $sql = "INSERT INTO servicios (nombre_servicio, descripcion, precio) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ssd", $nombre_servicio, $descripcion, $precio);

            if ($stmt->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Servicio registrado correctamente.';
                $response['servicio_id'] = $stmt->insert_id;
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Error al registrar servicio: ' . $stmt->error;
            }

            $stmt->close();
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Error en la preparación de la consulta: ' . $conexion->error;
        }
    }

} else {
    $response['status'] = 'error';
    $response['message'] = 'Método no permitido.';
}

echo json_encode($response);
?>