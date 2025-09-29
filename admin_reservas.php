<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "db.php";

// Obtener lista de locales para el filtro
$locales_res = $conn->query("SELECT id, nombre FROM locales ORDER BY nombre ASC");
$local_filter = $_GET['local_id'] ?? 'todas';

// Construir consulta según filtro
if ($local_filter === 'todas') {
    $sql = "SELECT r.id, r.fecha, r.hora_inicio, r.hora_fin, r.estado,
                   u.usuario AS usuario_nombre,
                   l.nombre AS local, l.imagen AS local_imagen
            FROM reservas r
            JOIN locales l ON r.local_id = l.id
            JOIN usuarios u ON r.usuario_id = u.id
            ORDER BY r.fecha DESC, r.hora_inicio";
} else {
    $local_filter = (int)$local_filter;
    $sql = "SELECT r.id, r.fecha, r.hora_inicio, r.hora_fin, r.estado,
                   u.usuario AS usuario_nombre,
                   l.nombre AS local, l.imagen AS local_imagen
            FROM reservas r
            JOIN locales l ON r.local_id = l.id
            JOIN usuarios u ON r.usuario_id = u.id
            WHERE r.local_id = $local_filter
            ORDER BY r.fecha DESC, r.hora_inicio";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Gestión de Reservas - Admin</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
<style>
main { margin-top: 88px; padding: 20px; }
.filtro-local {
    max-width: 1000px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.filtro-local select {
    padding: 6px 10px;
    border-radius: 6px;
    border:1px solid #ccc;
}

/* Tarjetas reservas */
.lista-reservas {
    max-width: 1000px;
    margin: 0 auto 60px;
}
.reserva-item {
    display: flex;
    gap: 18px;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    border-bottom: 2px solid #ccc;
    background: #fff;
    transition: background 0.3s, transform 0.2s;
    border-radius: 8px;
}
.reserva-item:last-child { border-bottom: none; }
.reserva-item:hover {
    background: #e0f0ff;
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

.reserva-thumb {
    flex-shrink: 0;
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    background: #eaeaea;
    display: flex;
    align-items: center;
    justify-content: center;
}
.reserva-thumb img { width: 100%; height: 100%; object-fit: cover; }

.reserva-info { flex: 1; min-width: 0; }
.reserva-info h3 {
    margin: 0 0 6px 0;
    font-size: 1.05rem;
    color: #003366;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.reserva-meta { display: flex; gap: 12px; flex-wrap: wrap; font-size: 0.92rem; color: #555; }
.reserva-meta span { display: inline-flex; align-items: center; gap: 6px; }

.estado {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
}
.estado.aprobada { background:#dff0e6; color:#166534; }
.estado.pendiente { background:#fff3cd; color:#856404; }
.estado.cancelada { background:#f8d7da; color:#721c24; }

.reserva-acciones {
    display: flex;
    gap: 10px;
    margin-left: 16px;
    white-space: nowrap;
}
.btn {
    padding: 8px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    color: #fff;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.3s;
}
.btn.editar { background: #0d6efd; }
.btn.editar:hover { background: #0b5ed7; }
.btn.cancelar { background: #dc3545; }
.btn.cancelar:hover { background: #bb2d3b; }

@media (max-width: 720px) {
    .reserva-item { flex-direction: column; align-items: flex-start; }
    .reserva-acciones { width: 100%; justify-content: flex-start; }
}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<main>
<h2 style="text-align:center; margin-top:0; padding-top:10px;">Todas las Reservas</h2>

<div class="filtro-local">
    <form method="GET" action="admin_reservas.php">
        <label for="local_id">Filtrar por local:</label>
        <select name="local_id" id="local_id" onchange="this.form.submit()">
            <option value="todas" <?= ($local_filter === 'todas') ? 'selected' : '' ?>>Todos los locales</option>
            <?php while($l = $locales_res->fetch_assoc()): ?>
                <option value="<?= $l['id'] ?>" <?= ($local_filter == $l['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($l['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>
</div>

<div class="lista-reservas">
<?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="reserva-item">
            <div class="reserva-thumb">
                <?php if (!empty($row['local_imagen'])): ?>
                    <img src="<?= htmlspecialchars($row['local_imagen']) ?>" alt="<?= htmlspecialchars($row['local']) ?>">
                <?php else: ?>
                    <img src="img/default.jpg" alt="Sin imagen">
                <?php endif; ?>
            </div>

            <div class="reserva-info">
                <h3><?= htmlspecialchars($row['local']) ?></h3>
                <div class="reserva-meta">
                    <span><i class="fas fa-user"></i> <?= htmlspecialchars($row['usuario_nombre']) ?></span>
                    <span><i class="fas fa-calendar-day"></i> <?= $row['fecha'] ?></span>
                    <span><i class="fas fa-clock"></i> <?= $row['hora_inicio'] ?> – <?= $row['hora_fin'] ?></span>
                    <span class="estado <?= strtolower($row['estado']) ?>"><?= ucfirst($row['estado']) ?></span>
                </div>
            </div>

            <div class="reserva-acciones">
                <a href="editar_reserva.php?id=<?= $row['id'] ?>" class="btn editar"><i class="fas fa-edit"></i> Editar</a>
                <a href="cancelar_reserva.php?id=<?= $row['id'] ?>" class="btn cancelar"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div style="padding:30px; text-align:center; color:#666;">No hay reservas registradas.</div>
<?php endif; ?>
</div>
</main>
</body>
</html>

