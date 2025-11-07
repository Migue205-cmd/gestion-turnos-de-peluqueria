<?php

require 'include/conexion.php';
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nombre   = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $email    = $_POST['email'];

    
    $sql = "INSERT INTO clientes (Nombre, apellido, telefono, email) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssss", $nombre, $apellido, $telefono, $email);

        if ($stmt->execute()) {
            $mensaje = "Cliente registrado correctamente.";
        } else {
            $mensaje = "Error al registrar cliente: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $mensaje = "Error en la preparación de la consulta: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Cliente</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Registro de Cliente</h1>

    <?php if (!empty($mensaje)) echo "<p>$mensaje</p>"; ?>

    <form method="post" id="formRegistro">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br>

        <label>Apellido:</label><br>
        <input type="text" name="apellido" required><br>

        <label>Teléfono:</label><br>
        <input type="text" name="telefono" required><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Registrar Cliente</button>
    </form>
</body>
</html>