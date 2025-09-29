<?php
session_start();
include "db.php";

if (!isset($_SESSION['usuario'])) {
    $_SESSION['rol'] = "visitante";
}
$rol = $_SESSION['rol'] ?? "visitante";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard estilo App</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <style>
        /* --- Navbar --- */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: #2c3e50;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            z-index: 1000;
        }
        .navbar h1 {
            margin: 0;
            font-size: 20px;
        }
        .navbar .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .navbar .user-info a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .navbar .user-info a:hover {
            text-decoration: underline;
        }

        /* --- Contenido --- */
        .content {
            margin-top: 80px; /* deja espacio para la navbar */
            padding: 20px;
            text-align: center;
        }

        /* --- Dashboard tarjetas --- */
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card i {
            margin-bottom: 10px;
            color: #2c3e50;
        }
        .card h2 {
            margin: 10px 0;
        }
        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background: #2c3e50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .btn:hover {
            background: #34495e;
        }

        /* --- Locales --- */
        .locales {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .local {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
        }
        .local img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .local h3 {
            margin: 10px 0;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h1></h1>
    <div class="user-info">
        Bienvenido <?= $_SESSION['usuario'] ?? 'Visitante' ?>
        <?php if (isset($_SESSION['usuario'])): ?>
            <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
            <a href="mis_reservas.php"><i class="fas fa-list"></i> Mis Reservas</a>
            <?php if ($_SESSION['rol'] == 'admin'): ?>
                <a href="admin_reservas.php"><i class="fas fa-calendar-check"></i> Todas las reservas</a>
                <a href="locales.php"><i class="fas fa-building"></i> Locales</a>
            <?php endif; ?>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Salir</a>
        <?php else: ?>
            <a href="login.php"><i class="fas fa-sign-in-alt"></i> Iniciar sesión</a>
        <?php endif; ?>
    </div>
</div>

<!-- Contenido -->
<div class="content">
    <div class="dashboard">
        <?php if($rol === "admin"): ?>
            <div class="card">
                <i class="fas fa-list fa-4x"></i>
                <h2>Gestión de locales</h2>
                <p>Alta, baja y modificación de locales.</p>
                <a href="locales.php" class="btn">Gestionar</a>
            </div>
            <div class="card">
                <i class="fas fa-users fa-4x"></i>
                <h2>Gestión de usuarios</h2>
                <p>Administrar usuarios registrados.</p>
                <a href="admin_usuarios.php" class="btn">Gestionar</a>
            </div>
            <div class="card">
                <i class="fas fa-calendar-alt fa-4x"></i>
                <h2>Todas las reservas</h2>
                <p>Visualiza y controla todas las reservas.</p>
                <a href="admin_reservas.php" class="btn">Ver reservas</a>
            </div>
        <?php else: ?>
            <div class="card">
                <i class="fas fa-building fa-4x"></i>
                <h2>Ver locales</h2>
                <p>Consulta todos los locales disponibles.</p>
                <a href="<?= ($rol === 'visitante') ? 'login.php' : 'realizar_reserva.php'; ?>" class="btn">
                    <?= ($rol === 'visitante') ? 'Inicia sesión' : 'Reservar ahora'; ?>
                </a>
            </div>
            <div class="card">
                <i class="fas fa-calendar-check fa-4x"></i>
                <h2>Mis reservas</h2>
                <p>Revisa tus reservas activas.</p>
                <a href="<?= ($rol === 'visitante') ? 'login.php' : 'mis_reservas.php'; ?>" class="btn">
                    <?= ($rol === 'visitante') ? 'Inicia sesión' : 'Ver reservas'; ?>
                </a>
            </div>
            <div class="card">
                <i class="fas fa-info-circle fa-4x"></i>
                <h2>Información</h2>
                <p>Consulta detalles sobre el sistema.</p>
            </div>
        <?php endif; ?>
    </div>

    <h2>Locales disponibles</h2>
    <div class="locales">
        <?php
        $sql = "SELECT * FROM locales";
        $res = $conn->query($sql);
        while ($row = $res->fetch_assoc()):
        ?>
            <div class="local">
                <?php if (!empty($row['imagen'])): ?>
                    <img src="<?= $row['imagen'] ?>" alt="<?= $row['nombre'] ?>">
                <?php else: ?>
                    <img src="img/default.jpg" alt="Sin imagen">
                <?php endif; ?>
                <h3><?= $row['nombre'] ?></h3>
                <p><?= $row['descripcion'] ?></p>
                <a href="<?= ($rol === 'visitante') ? 'login.php' : 'realizar_reserva.php?local_id='.$row['id']; ?>" class="btn">
    <?= ($rol === 'visitante') ? 'Inicia sesión para reservar' : 'Reservar'; ?>
               </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>

