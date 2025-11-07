<?php
include("include/conexion.php");
include("include/funciones.php");


$mensaje = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cliente = $_POST['cliente'];
    $id_servicio = $_POST['servicio'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $estado = $_POST['estado'];
    $metodo_pago = $_POST['metodo_pago'];

    $sql = "INSERT INTO turnos (id_cliente, id_servicio, fecha, hora, estado, metodo_pago)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("iissss", $id_cliente, $id_servicio, $fecha, $hora, $estado, $metodo_pago);

    if ($stmt->execute()) {
        $mensaje = "Turno reservado correctamente.";
    } else {
        $mensaje = "Error al reservar turno: " . $stmt->error;
    }
    $stmt->close();
}


$clientes = obtenerClientes($conexion);
$servicios = obtenerServicios($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservar Turno</title>
    <link rel="stylesheet" href="turnos.css">
</head>
<body>
    <h1>Reservar Turno</h1>

    <?php if (!empty($mensaje)) echo "<p>$mensaje</p>"; ?>

    <form method="post">
        <!-- SELECT CLIENTE --> 
<label for="cliente">Cliente:</label>
<select name="cliente" id="cliente" required>
    <option value="">Seleccionar cliente</option>
    <?php foreach ($clientes as $c): ?>
        <option value="<?= htmlspecialchars($c['id_cliente']); ?>">
            <?= htmlspecialchars($c['Nombre'] . " " . $c['apellido']); ?>
        </option>
    <?php endforeach; ?>
</select>

        <label for="servicio">Servicio:</label>
        <select name="servicio" id="servicio" required>
            <option value="">Seleccionar servicio</option>
            <?php foreach ($servicios as $s): ?>
                <option value="<?php echo $s['id_servicio']; ?>">
                    <?php echo htmlspecialchars($s['nombre_servicio'] . " ($" . number_format($s['precio'], 2) . ")"); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" required>

        <label for="hora">Hora:</label>
        <input type="time" name="hora" id="hora" required>

        <label for="estado">Estado:</label>
        <select name="estado" id="estado" required>
            <option value="pendiente">Pendiente</option>
            <option value="confirmado">Confirmado</option>
        </select>

        <label for="metodo_pago">Método de pago:</label>
        <select name="metodo_pago" id="metodo_pago" required>
            <option value="efectivo">Efectivo</option>
            <option value="transferencia">Transferencia</option>
            <option value="tarjeta">Tarjeta</option>
        </select>

        <button type="submit">Reservar Turno</button>
    </form>
</body>
</html>