<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$usuario_id = $_SESSION['usuario_id'];
$rol = $_SESSION['rol'];

// Consulta: admin ve todas, usuario solo las suyas
if ($rol === 'admin') {
    $sql = "SELECT r.id, r.fecha, r.hora_inicio, r.hora_fin, r.estado, 
                   u.usuario AS nombre_usuario, l.nombre AS local, l.imagen
            FROM reservas r
            JOIN locales l ON r.local_id = l.id
            JOIN usuarios u ON r.usuario_id = u.id
            ORDER BY r.fecha DESC, r.hora_inicio";
} else {
    $sql = "SELECT r.id, r.fecha, r.hora_inicio, r.hora_fin, r.estado, 
                   l.nombre AS local, l.imagen
            FROM reservas r
            JOIN locales l ON r.local_id = l.id
            WHERE r.usuario_id = '$usuario_id'
            ORDER BY r.fecha DESC, r.hora_inicio";
}

$result = $conn->query($sql);
?>

<?php include 'navbar.php'; ?>

<main class="reservas-container">
    <h2>📅 Mis Reservas</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="reserva-item">
                <!-- Imagen del local -->
                <div class="reserva-img">
                    <?php if (!empty($row['imagen'])): ?>
                        <img src="<?= $row['imagen'] ?>" alt="<?= $row['local'] ?>">
                    <?php else: ?>
                        <img src="img/default.jpg" alt="Sin imagen">
                    <?php endif; ?>
                </div>

                <!-- Info de la reserva -->
                <div class="reserva-info">
                    <h3><?= $row['local'] ?></h3>
                    <p><strong>Fecha:</strong> <?= $row['fecha'] ?></p>
                    <p><strong>Hora:</strong> <?= $row['hora_inicio'] ?> - <?= $row['hora_fin'] ?></p>
                    <p><strong>Estado:</strong> <?= ucfirst($row['estado']) ?></p>
                    <?php if ($rol === 'admin'): ?>
                        <p><strong>Usuario:</strong> <?= $row['nombre_usuario'] ?></p>
                    <?php endif; ?>
                </div>

                <!-- Acciones -->
                <div class="reserva-actions">
                    <a href="editar_reserva.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Editar</a>
                    <a href="cancelar_reserva.php?id=<?= $row['id'] ?>" class="btn-cancel">❌ Cancelar</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No tienes reservas registradas.</p>
    <?php endif; ?>
</main>

<style>
body {
    margin: 0;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    background: #f4f6f9;
    color: #222;
}

main.reservas-container {
    max-width: 900px;
    margin: 100px auto 40px; /* espacio para navbar fijo */
    padding: 20px;
}

.reserva-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px;
    margin-bottom: 12px;
    border-bottom: 1px solid #ddd;
    border-radius: 8px;
    transition: background 0.2s, box-shadow 0.2s;
}

.reserva-item:hover {
    background: #f9f9f9;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    cursor: pointer;
}

.reserva-img img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px; /* cuadradas con esquinas suaves */
}

.reserva-info {
    flex-grow: 1;
    margin-left: 20px;
}

.reserva-info h3 {
    margin: 0 0 5px 0;
    font-size: 18px;
}

.reserva-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.reserva-actions a {
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 14px;
    text-align: center;
    transition: background 0.2s;
}

.btn-edit {
    background: #007bff;
    color: white;
}

.btn-edit:hover {
    background: #0056b3;
}

.btn-cancel {
    background: #dc3545;
    color: white;
}

.btn-cancel:hover {
    background: #a71d2a;
}

/* Responsive para móviles */
@media (max-width: 720px) {
    .reserva-item {
        flex-direction: column;
        align-items: flex-start;
        padding: 12px;
    }

    .reserva-img img {
        width: 100%;
        height: auto;
        margin-bottom: 10px;
        border-radius: 8px;
    }

    .reserva-info {
        margin-left: 0;
        margin-bottom: 10px;
    }

    .reserva-actions {
        flex-direction: row;
        gap: 10px;
        width: 100%;
        justify-content: flex-start;
    }

    .reserva-actions a {
        flex: 1;
        text-align: center;
        font-size: 13px;
        padding: 8px 0;
    }
}
</style>

