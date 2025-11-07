<?php
header('Content-Type: application/json');
require '../include/conexion.php';


$crearTabla = "
CREATE TABLE IF NOT EXISTS turnos (
  id_turno INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente INT NOT NULL,
  id_servicio INT NOT NULL,
  fecha DATE NOT NULL,
  hora TIME NOT NULL,
  FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
  FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if (!$conexion->query($crearTabla)) {
    echo json_encode([
        "status" => "error",
        "message" => "Error al crear tabla turnos: " . $conexion->error
    ]);
    exit;
}


$method = $_SERVER['REQUEST_METHOD'];
$response = [];

if ($method === 'GET') {

    $sql = "SELECT 
                t.id_turno,
                c.Nombre AS nombre_cliente,
                c.apellido AS apellido_cliente,
                s.nombre_servicio,
                t.fecha,
                t.hora
            FROM turnos t
            INNER JOIN clientes c ON t.id_cliente = c.id_cliente
            INNER JOIN servicios s ON t.id_servicio = s.id_servicio
            ORDER BY t.fecha, t.hora";

    $resultado = $conexion->query($sql);

    if ($resultado) {
        $turnos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $turnos[] = $fila;
        }
        $response['status'] = 'success';
        $response['data'] = $turnos;
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Error al obtener los turnos: ' . $conexion->error;
    }

} elseif ($method === 'POST') {
    
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id_cliente'], $data['id_servicio'], $data['fecha'], $data['hora'])) {
        $response['status'] = 'error';
        $response['message'] = 'Faltan datos obligatorios.';
    } else {
        $id_cliente = $data['id_cliente'];
        $id_servicio = $data['id_servicio'];
        $fecha = $data['fecha'];
        $hora = $data['hora'];

        // ✅ Verificar si ya existe un turno en esa fecha y hora
        $sqlCheck = "SELECT id_turno FROM turnos WHERE fecha = ? AND hora = ?";
        $stmtCheck = $conexion->prepare($sqlCheck);
        $stmtCheck->bind_param("ss", $fecha, $hora);
        $stmtCheck->execute();
        $stmtCheck->store_result();

        if ($stmtCheck->num_rows > 0) {
            $response['status'] = 'error';
            $response['message'] = 'Ya existe un turno en esa fecha y hora.';
        } else {
            $sql = "INSERT INTO turnos (id_cliente, id_servicio, fecha, hora) VALUES (?, ?, ?, ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("iiss", $id_cliente, $id_servicio, $fecha, $hora);

            if ($stmt->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Turno registrado correctamente.';
                $response['turno_id'] = $stmt->insert_id;
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Error al registrar turno: ' . $stmt->error;
            }
            $stmt->close();
        }
        $stmtCheck->close();
    }

} else {
    $response['status'] = 'error';
    $response['message'] = 'Método no permitido.';
}

echo json_encode($response);
?>