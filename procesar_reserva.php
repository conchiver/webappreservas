<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include "db.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_SESSION['usuario_id'];   // ID del usuario logueado
      // Escapamos valores para seguridad y evitar errores de sintaxis
    $usuario     = $conn->real_escape_string($_SESSION['usuario']);
    $local_id   = $_POST['local_id'];
    $fecha      = $_POST['fecha'];
    $hora_inicio= $_POST['hora_inicio'];
    $hora_fin   = $_POST['hora_fin'];

    // Verificar si ya existe una reserva en ese horario
    $check = $conn->query("
        SELECT * FROM reservas 
        WHERE local_id = $local_id 
          AND fecha = '$fecha' 
          AND (
                (hora_inicio < '$hora_fin' AND hora_fin > '$hora_inicio')
              )
          AND estado = 'aprobada'
    ");

    if ($check->num_rows > 0) {
        $mensaje = "❌ Ese local ya está ocupado en ese horario.";
    } else {
        // Insertar reserva (por defecto pendiente)
        $sql = "INSERT INTO reservas (usuario_id, local_id, fecha, hora_inicio, hora_fin, estado)
                VALUES ('$usuario_id', $local_id, '$fecha', '$hora_inicio', '$hora_fin', 'aprobada')";

        if ($conn->query($sql)) {
            $mensaje = "✅ Reserva registrada correctamente.";
        } else {
            $mensaje = "⚠️ Error al registrar la reserva: " . $conn->error;
        }
    }
} else {
    $mensaje = "⚠️ Acceso no válido.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Reserva</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .mensaje {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
        }
        .mensaje p {
            font-size: 18px;
        }
        .mensaje a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s ease;
        }
        .mensaje a:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="mensaje">
        <p><?= $mensaje ?></p>
        <a href="realizar_reserva.php">🔙 Volver a Reservar</a>
        <a href="mis_reservas.php">📋 Mis Reservas</a>
    </div>
</body>
</html>

