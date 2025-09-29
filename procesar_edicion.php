<?php
include "db.php";
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_POST['id']);
$usuario_id = $_SESSION['usuario_id'];
$local_id = intval($_POST['local_id']);
$fecha = $_POST['fecha'];
$hora_inicio = $_POST['hora_inicio'];
$hora_fin = $_POST['hora_fin'];

// Validar que la reserva es del usuario
$sql = "SELECT * FROM reservas WHERE id=$id AND usuario_id=$usuario_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    die("❌ No puedes editar esta reserva.");
}

// Verificar disponibilidad
$check = $conn->query("SELECT * FROM reservas 
    WHERE local_id=$local_id 
    AND fecha='$fecha' 
    AND id!=$id
    AND (hora_inicio < '$hora_fin' AND hora_fin > '$hora_inicio') 
    AND estado='aprobada'");

if ($check->num_rows > 0) {
    die("❌ El local ya está reservado en ese horario.");
}

// Actualizar reserva
$sql = "UPDATE reservas 
        SET local_id=$local_id, fecha='$fecha', hora_inicio='$hora_inicio', hora_fin='$hora_fin'
        WHERE id=$id AND usuario_id=$usuario_id";

if ($conn->query($sql) === TRUE) {
    header("Location: mis_reservas.php?msg=editada");
    exit;
} else {
    echo "❌ Error: " . $conn->error;
}

