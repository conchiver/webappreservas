<?php
include "db.php";
session_start();

// Traemos reservas con usuario y local
$sql = "SELECT r.id, u.nombre, l.nombre AS local, r.fecha, r.hora_inicio, r.hora_fin, r.estado
        FROM reservas r
        JOIN usuarios u ON r.usuario_id = u.id
        JOIN locales l ON r.local_id = l.id
        ORDER BY r.fecha DESC, r.hora_inicio ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de reservas</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .reservas-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            width: 90%;
            margin: 0 auto;
        }

        .reserva-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 20px;
            transition: transform 0.2s;
        }

        .reserva-card:hover {
            transform: scale(1.02);
        }

        .reserva-card h3 {
            margin: 0 0 10px;
            color: #007bff;
        }

        .reserva-info {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }

        .estado {
            display: inline-block;
            font-weight: bold;
            padding: 6px 10px;
            border-radius: 5px;
            margin-top: 10px;
        }

        .pendiente { background: #ffc107; color: #fff; }
        .aprobada { background: #28a745; color: #fff; }
        .rechazada { background: #dc3545; color: #fff; }
    </style>
</head>
<body>
    <h1>📋 Listado de reservas</h1>

    <div class="reservas-container">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="reserva-card">
                <h3>Reserva #<?= $row['id'] ?></h3>
                <div class="reserva-info"><strong>Usuario:</strong> <?= $row['nombre'] ?></div>
                <div class="reserva-info"><strong>Local:</strong> <?= $row['local'] ?></div>
                <div class="reserva-info"><strong>Fecha:</strong> <?= $row['fecha'] ?></div>
                <div class="reserva-info"><strong>Hora:</strong> <?= $row['hora_inicio'] ?> - <?= $row['hora_fin'] ?></div>
                <span class="estado <?= $row['estado'] ?>">
                    <?= ucfirst($row['estado']) ?>
                </span>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>

