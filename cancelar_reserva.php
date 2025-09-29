<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: mis_reservas.php");
    exit();
}

$reserva_id = $_GET['id'];

// Verificar que la reserva pertenece al usuario
$stmt = $conn->prepare("SELECT id FROM reservas WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $reserva_id, $_SESSION['usuario_id']);
$stmt->execute();
$result = $stmt->get_result();

var_dump($reserva_id, $_SESSION['usuario_id']);


if ($result->num_rows === 0) {
    $mensaje = "Reserva no encontrada o no tienes permisos.";
    $editar = false;
} else {
    // Actualizar estado a cancelada
    $update = $conn->prepare("UPDATE reservas SET estado = 'cancelada' WHERE id = ?");
    $update->bind_param("i", $reserva_id);
    $update->execute();
    $mensaje = "Reserva cancelada correctamente.";
    $editar = true; // permitimos redirigir a editar si se desea

    if ($update->execute()) {
    echo "Reserva cancelada correctamente";
} else {
    echo "Error: " . $update->error;
}
exit;

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cancelar Reserva</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
<style>
.content {
    margin-top: 80px; /* espacio para navbar */
    display: flex;
    justify-content: center;
    padding: 20px;
}
.card-message {
    background-color: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 400px;
    text-align: center;
}
.card-message p {
    font-size: 16px;
    margin-bottom: 20px;
}
.card-message a {
    display: inline-block;
    padding: 10px 20px;
    background-color: #3498db;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    margin: 5px;
}
.card-message a:hover {
    background-color: #2980b9;
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="content">
    <div class="card-message">
        <p><?= $mensaje ?></p>
        <a href="mis_reservas.php"><i class="fas fa-arrow-left"></i> Volver a Mis Reservas</a>
        <?php if ($editar): ?>
            <a href="editar_reserva.php?id=<?= $reserva_id ?>"><i class="fas fa-edit"></i> Editar Reserva</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

