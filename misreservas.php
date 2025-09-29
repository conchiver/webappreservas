<?php
include "conexion.php";
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT r.id, l.nombre AS local, r.fecha, r.hora_inicio, r.hora_fin, r.estado
        FROM reservas r
        JOIN locales l ON r.local_id = l.id
        WHERE r.usuario_id = $usuario_id
        ORDER BY r.fecha DESC, r.hora_inicio ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Reservas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        thead {
            background: #007bff;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #eef;
        }

        .btn-cancelar {
            background: #dc3545;
            color: #fff;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-cancelar:hover {
            background: #b02a37;
        }

        .btn-editar {
            background: #ffc107;
            color: #000;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            margin-left: 5px;
        }

        .btn-editar:hover {
            background: #e0a800;
        }
    </style>
</head>
<body>
    <h1>📅 Mis Reservas</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Local</th>
                <th>Fecha</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['local'] ?></td>
                <td><?= $row['fecha'] ?></td>
                <td><?= $row['hora_inicio'] ?></td>
                <td><?= $row['hora_fin'] ?></td>
                <td><?= ucfirst($row['estado']) ?></td>
                <td>
                    <?php if ($row['estado'] !== 'cancelada'): ?>
                        <form method="POST" action="cancelar_reserva.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn-cancelar">❌ Cancelar</button>
                        </form>
                        <a href="editar_reserva.php?id=<?= $row['id'] ?>" class="btn-editar">✏️ Editar</a>
                    <?php else: ?>
                        <em>Ya cancelada</em>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>

