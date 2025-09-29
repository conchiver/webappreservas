<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Ejemplo: lista_reservas.php
include "db.php";
session_start();

// Traemos reservas con nombre de usuario y local
$sql = "SELECT r.id, u.usuario, l.nombre AS local, r.fecha, r.hora_inicio, r.hora_fin, r.estado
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

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        thead {
            background: #007bff;
            color: white;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        tr:hover {
            background: #e9f2ff;
        }

        .estado {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .pendiente { background: #ffc107; color: #fff; }
        .aprobada { background: #28a745; color: #fff; }
        .rechazada { background: #dc3545; color: #fff; }
    </style>
</head>
<body>
    <h1>📅 Listado de reservas</h1>

    <table>
        <thead>
            <tr>
                <!--<th>ID</th> -->
                <th>Usuario</th>
                <th>Local</th>
                <th>Fecha</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                   <!-- <td><?= $row['id'] ?></td> -->
                    <td><?= $row['usuario'] ?></td>
                    <td><?= $row['local'] ?></td>
                    <td><?= $row['fecha'] ?></td>
                    <td><?= $row['hora_inicio'] ?></td>
                    <td><?= $row['hora_fin'] ?></td>
                    <td>
                        <span class="estado <?= $row['estado'] ?>">
                            <?= ucfirst($row['estado']) ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>

