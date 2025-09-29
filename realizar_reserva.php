<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include "db.php";

// Obtener todos los locales
$result = $conn->query("SELECT * FROM locales");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Realizar Reserva</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <style>

         .content {
          margin-top: 80px; /* espacio suficiente para el navbar */
          padding: 20px;
}
        .locales-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin: 20px auto;
            max-width: 1200px;
        }
        .local-card {
            position: relative;
            flex: 1 1 calc(25% - 20px);
            max-width: 280px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            background-color: #fff;
            transition: transform 0.3s ease;
            cursor: pointer;
            height: 320px; /* subimos el alto de la tarjeta */
        }

        .local-card:hover { transform: translateY(-5px); }
        .local-card img {
            width: 100%;
            height: 320px; /* ajustamos la altura de la imagen */ 
            object-fit: cover;
            display: block;
        }
        .overlay {
            overflow-y: auto; /* si hay muchos campos, que aparezca scroll */ 
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(52, 152, 219, 0.9);
            color: #fff;
            opacity: 0;
            transition: opacity 0.4s ease, transform 0.4s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 15px;
            box-sizing: border-box;
            transform: translateY(20px);
        }
        .local-card:hover .overlay {
            opacity: 1;
            transform: translateY(0);
        }
        .overlay h3 { margin: 5px 0; font-size: 20px; }
        .overlay form { width: 100%; text-align: center; }
        .overlay input {
            margin: 5px 0;
            padding: 8px;
            border: none;
            border-radius: 5px;
            width: 90%;
        }
        .overlay button {
            margin-top: 10px;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            background-color: #fff;
            color: #3498db;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
            width: 90%;        /* ✅ ocupa casi todo el ancho */
            box-sizing: border-box;
        }
        .overlay button:hover {
            background-color: #2980b9;
            color: #fff;
        }
        @media (max-width: 1024px) {
            .local-card { flex: 1 1 calc(45% - 20px); max-width: 100%; }
        }
        @media (max-width: 600px) {
            .local-card { flex: 1 1 100%; max-width: 100%; }
        }
    </style>
</head>
<body>
  <body>
    <?php include 'navbar.php'; ?>
  </body>


<h1 style="text-align:center;">Realizar Reserva</h1>

<div class="content">
<div class="locales-container">
<?php while ($row = $result->fetch_assoc()): ?>
    <div class="local-card">
        <!-- Mostrar imagen (ruta guardada en BD o BLOB convertido en base64) -->
        <?php if (!empty($row['imagen'])): ?>
            <img src="<?= $row['imagen'] ?>" alt="<?= $row['nombre'] ?>">
        <?php else: ?>
            <img src="img/default.jpg" alt="Sin imagen">
        <?php endif; ?>

        <div class="overlay">
            <h3><?= $row['nombre'] ?></h3>
            <form action="procesar_reserva.php" method="POST">
                <input type="hidden" name="local_id" value="<?= $row['id'] ?>">
                <input type="date" name="fecha" required>
                <input type="time" name="hora_inicio" required>
                <input type="time" name="hora_fin" required>
                <button type="submit">Reservar</button>
            </form>
        </div>
    </div>
<?php endwhile; ?>
</div>
</div>
</body>
</html>

