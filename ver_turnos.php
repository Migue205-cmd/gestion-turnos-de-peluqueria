<?php
include("include/conexion.php");
include("include/funciones.php");


$turnos = obtenerTurnos($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Turnos</title>
     <link rel="stylesheet" href="ver_turnos.css">
</head>
<body>
    <h1>Lista de Turnos</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Servicio</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>
                <th>Método de pago</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($turnos)): ?>
                <?php foreach ($turnos as $t): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($t['cliente_nombre'] . " " . $t['cliente_apellido']); ?></td>
                        <td><?php echo htmlspecialchars($t['servicio_nombre']); ?></td>
                        <td><?php echo htmlspecialchars($t['fecha']); ?></td>
                        <td><?php echo htmlspecialchars($t['hora']); ?></td>
                        <td><?php echo isset($t['estado']) ? htmlspecialchars($t['estado']) : ''; ?></td>
                        <td><?php echo isset($t['metodo_pago']) ? htmlspecialchars($t['metodo_pago']) : ''; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No hay turnos registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>