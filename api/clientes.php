<?php
header('Content-Type: application/json');
require '../include/conexion.php';
require '../include/funciones.php';

$method = $_SERVER['REQUEST_METHOD'];
$response = [];

if ($method === 'GET') {
    // 🔹 GET: Listar todos los clientes
    try {
        $clientes = obtenerClientes($conexion);
        $response['status'] = 'success';
        $response['data'] = $clientes;
    } catch (Exception $e) {
        $response['status'] = 'error';
        $response['message'] = 'Error al obtener clientes: ' . $e->getMessage();
    }

} elseif ($method === 'POST') {
    // 🔹 POST: Registrar un nuevo cliente
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['nombre'], $data['apellido'], $data['telefono'], $data['email'])) {
        $response['status'] = 'error';
        $response['message'] = 'Faltan datos obligatorios.';
    } else {
        $nombre = $data['nombre'];
        $apellido = $data['apellido'];
        $telefono = $data['telefono'];
        $email = $data['email'];

        // ✅ Verificar si el cliente ya existe (nombre + apellido + email)
        $sqlCheck = "SELECT id_cliente FROM clientes WHERE Nombre = ? AND apellido = ? AND email = ?";
        $stmtCheck = $conexion->prepare($sqlCheck);
        $stmtCheck->bind_param("sss", $nombre, $apellido, $email);
        $stmtCheck->execute();
        $stmtCheck->store_result();

        if ($stmtCheck->num_rows > 0) {
            // Si ya existe, no lo inserta de nuevo
            $response['status'] = 'error';
            $response['message'] = 'El cliente ya está registrado.';
        } else {
            // Si no existe, lo inserta
            $sql = "INSERT INTO clientes (Nombre, apellido, telefono, email) VALUES (?, ?, ?, ?)";
            $stmt = $conexion->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("ssss", $nombre, $apellido, $telefono, $email);
                if ($stmt->execute()) {
                    $response['status'] = 'success';
                    $response['message'] = 'Cliente registrado correctamente.';
                    $response['cliente_id'] = $stmt->insert_id;
                } else {
                    $response['status'] = 'error';
                    $response['message'] = 'Error al registrar cliente: ' . $stmt->error;
                }
                $stmt->close();
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Error en la preparación de la consulta: ' . $conexion->error;
            }
        }
        $stmtCheck->close();
    }

} else {
    $response['status'] = 'error';
    $response['message'] = 'Método no permitido.';
}

echo json_encode($response);
?>