<?php
session_start();
include "db.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $local_id = $_POST['local_id'];
    $usuario = $_SESSION['usuario'];
    $fecha = $_POST['fecha'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];

    // Verificar disponibilidad
    $check = $conn->prepare("SELECT * FROM reservas WHERE local_id=? AND fecha=? AND ((hora_inicio < ? AND hora_fin > ?)) AND estado='aprobada'");
    $check->bind_param("isss", $local_id, $fecha, $hora_fin, $hora_inicio);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<p>❌ Ese local ya está ocupado en ese horario.</p>";
    } else {
        $insert = $conn->prepare("INSERT INTO reservas (local_id, usuario, fecha, hora_inicio, hora_fin, estado) VALUES (?, ?, ?, ?, ?, 'aprobada')");
        $insert->bind_param("issss", $local_id, $usuario, $fecha, $hora_inicio, $hora_fin);
        if ($insert->execute()) {
            echo "<p>✅ Reserva confirmada automáticamente para el local ID: $local_id</p>";
        } else {
            echo "<p>❌ Error al realizar la reserva.</p>";
        }
        $insert->close();
    }
    $check->close();
    echo "<p><a href='realizar_reserva.php'>Volver a locales</a></p>";
}
?>

