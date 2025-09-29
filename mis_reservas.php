<?php 
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

// Obtener reservas del usuario logueado con imagen del local
$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT r.id, r.fecha, r.hora_inicio, r.hora_fin, r.estado, l.nombre AS local, l.imagen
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
<meta charset="utf-8">
<title>Mis Reservas</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
<style>
    body {
        margin: 0;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        background: #f4f6f9;
        color: #222;
    }
    main { margin-top: 88px; }

    .lista-reservas {
        max-width: 1000px;
        margin: 20px auto 60px;
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(11,20,40,0.06);
    }

    .reserva-item {
        display: flex;
        gap: 18px;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 2px solid #ccc; /* más grueso y visible */
        background: #fff;
        transition: all 0.2s ease-in-out;
    }
    .reserva-item:last-child { border-bottom: none; }

    /* Hover sobre la fila */
    .reserva-item:hover {
        background-color: #f0f4f8;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    /* Mini imagen del local */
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
    .reserva-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .reserva-info {
        flex: 1;
        min-width: 0;
    }
    .reserva-info h3 {
        margin: 0 0 6px 0;
        font-size: 1.05rem;
        color: #003366;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .reserva-meta {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 0.92rem;
        color: #555;
    }
    .reserva-meta span { display: inline-flex; align-items: center; gap: 6px; }

    /* Hover sobre fila resalta también los botones */
    .reserva-item:hover .btn.editar {
       background-color: #0a58ca; /* azul más intenso */
    }

    .reserva-item:hover .btn.cancelar {
        background-color: #a71d2a; /* rojo más intenso */
     }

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
        transition: all 0.2s ease-in-out;
    }
    .btn.editar { background: #0d6efd; }
    .btn.cancelar { background: #dc3545; }

    /* Hover botones */
    .btn.editar:hover {
        background-color: #0b5ed7;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .btn.cancelar:hover {
        background-color: #b02a37;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    @media (max-width: 720px) {
        .reserva-item { flex-direction: column; align-items: flex-start; }
        .reserva-acciones { width: 100%; justify-content: flex-start; }
    }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<main>
    <h2 style="text-align:center; margin-top:0; padding-top:10px;">Mis Reservas</h2>

    <div class="lista-reservas">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="reserva-item">
                    <div class="reserva-thumb">
                        <?php if (!empty($row['imagen'])): ?>
                            <img src="<?= htmlspecialchars($row['imagen']) ?>" alt="<?= htmlspecialchars($row['local']) ?>">
                        <?php else: ?>
                            <img src="img/default.jpg" alt="Sin imagen">
                        <?php endif; ?>
                    </div>

                    <div class="reserva-info">
                        <h3><?= htmlspecialchars($row['local']) ?></h3>
                        <div class="reserva-meta">
                            <span><i class="fas fa-calendar-day"></i> <?= $row['fecha'] ?></span>
                            <span><i class="fas fa-clock"></i> <?= $row['hora_inicio'] ?> – <?= $row['hora_fin'] ?></span>
                            <span class="estado <?= strtolower($row['estado']) ?>"><?= ucfirst($row['estado']) ?></span>
                        </div>
                    </div>

                    <div class="reserva-acciones">
                        <a href="editar_reserva.php?id=<?= $row['id'] ?>" class="btn editar">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="cancelar_reserva.php?id=<?= $row['id'] ?>" class="btn cancelar">
                             <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="padding:30px; text-align:center; color:#666;">
                No tienes reservas registradas.
            </div>
        <?php endif; ?>
    </div>
</main>

</body>
</html>

