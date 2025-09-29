<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Obtener todos los locales
$sql = "SELECT * FROM locales ORDER BY nombre";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Locales</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
<style>
body { background:#f4f6f9; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial; margin:0; }
main { margin-top: 88px; padding:20px; }
.local-container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
.local-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    width: 250px;
    padding: 16px;
    text-align: center;
    transition: all 0.2s ease-in-out;
}
.local-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
.local-card img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 12px;
}
.local-card h3 { margin:0 0 6px 0; font-size: 1.2rem; color:#003366; }
.local-card p { margin:0 0 10px 0; color:#555; }
.local-actions { display:flex; justify-content:center; gap:8px; flex-wrap: wrap; }
.local-actions .btn {
    padding:6px 10px; border-radius:8px; color:#fff; text-decoration:none;
    font-size:0.9rem; display:inline-flex; align-items:center; gap:4px; transition:all 0.2s;
}
.btn.editar { background:#0d6efd; }
.btn.borrar { background:#dc3545; }
.btn.ver { background:#198754; }
.local-actions .btn:hover { opacity:0.9; transform: translateY(-1px); }

@media(max-width: 600px) { .local-card { width: 90%; } }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<main>
    <h2 style="text-align:center; margin-bottom:20px;">Gestión de Locales</h2>
    <div style="text-align:center; margin-bottom:20px;">
        <a href="nuevo_local.php" class="btn editar"><i class="fas fa-plus"></i> Nuevo Local</a>
    </div>

    <div class="local-container">
        <?php if ($result->num_rows > 0): ?>
            <?php while($local = $result->fetch_assoc()): ?>
                <div class="local-card">
                    <img src="<?= !empty($local['imagen']) ? htmlspecialchars($local['imagen']) : 'img/default.jpg' ?>" alt="<?= htmlspecialchars($local['nombre']) ?>">
                    <h3><?= htmlspecialchars($local['nombre']) ?></h3>
                    <p>Capacidad: <?= htmlspecialchars($local['capacidad']) ?></p>
                    <div class="local-actions">
                        <a href="editar_local.php?id=<?= $local['id'] ?>" class="btn editar"><i class="fas fa-edit"></i> Editar</a>
                        <a href="borrar_local.php?id=<?= $local['id'] ?>" class="btn borrar"><i class="fas fa-trash"></i> Eliminar</a>
                        <a href="ver_reservas_local.php?id=<?= $local['id'] ?>" class="btn ver"><i class="fas fa-calendar-check"></i> Reservas</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:#666;">No hay locales registrados.</p>
        <?php endif; ?>
    </div>
</main>

</body>
</html>

