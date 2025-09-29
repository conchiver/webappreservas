<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

// Obtener reservas del usuario logueado
$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT r.id, r.fecha, r.hora_inicio, r.hora_fin, r.estado, l.nombre AS local
        FROM reservas r
        JOIN locales l ON r.local_id = l.id
        WHERE r.usuario_id = ?
        ORDER BY r.fecha DESC, r.hora_inicio";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Reservas</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <main>
        <h2 style="text-align:center; margin-top:90px;">Mis Reservas</h2>

        <div class="dashboard-reservas">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <i class="fas fa-calendar-check fa-2x"></i>
                        <h3><?= $row['local'] ?></h3>
                        <p><strong>Fecha:</strong> <?= $row['fecha'] ?></p>
                        <p><strong>Horario:</strong> <?= $row['hora_inicio'] ?> - <?= $row['hora_fin'] ?></p>
                        <p><strong>Estado:</strong> 
                            <span class="estado <?= strtolower($row['estado']) ?>">
                                <?= ucfirst($row['estado']) ?>
                            </span>
                        </p>
                        <div class="acciones">
                            <a href="editar_reserva.php?id=<?= $row['id'] ?>" class="btn editar">Editar</a>
                            <a href="cancelar_reserva.php?id=<?= $row['id'] ?>" class="btn cancelar">Cancelar</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center;">No tienes reservas registradas.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>

