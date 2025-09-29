<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$id = intval($_GET['id']);
$usuario_id = $_SESSION['usuario_id'];
$rol = $_SESSION['rol'];

// Admin puede ver todas, usuario solo las suyas
if ($rol === 'admin') {
    $sql = "SELECT * FROM reservas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
} else {
    $sql = "SELECT * FROM reservas WHERE id = ? AND usuario_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $usuario_id);
}
$stmt->execute();
$res = $stmt->get_result();
$reserva = $res->fetch_assoc();

if (!$reserva) {
    die("Reserva no encontrada o no tienes permisos.");
}

// Bloquear edición si está cancelada
if ($reserva['estado'] === 'cancelada') {
    die("No puedes editar una reserva cancelada.");
}

// Si envían el formulario, actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];

    $update = $conn->prepare("UPDATE reservas SET fecha=?, hora_inicio=?, hora_fin=? WHERE id=?");
    $update->bind_param("sssi", $fecha, $hora_inicio, $hora_fin, $id);

    if ($update->execute()) {
        header("Location: mis_reservas.php");
        exit();
    } else {
        $error = "Error al actualizar la reserva.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Reserva</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            background: #f4f6f9;
            color: #222;
        }
        main { margin-top: 88px; }

        .form-container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(11,20,40,0.08);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #003366;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: 600;
            font-size: 0.95rem;
            color: #444;
        }
        input {
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }
        .btn {
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn.guardar {
            background: #0d6efd;
            color: #fff;
        }
        .btn.guardar:hover {
            background: #0b5ed7;
        }
        .btn.cancelar {
            background: #dc3545;
            color: #fff;
            text-decoration: none;
            text-align: center;
            padding: 10px;
        }
        .btn.cancelar:hover {
            background: #bb2d3b;
        }
        .acciones {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .error {
            color: #dc3545;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<main>
    <div class="form-container">
        <h2><i class="fas fa-edit"></i> Editar Reserva</h2>

        <?php if (!empty($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="fecha">Fecha</label>
            <input type="date" name="fecha" id="fecha" value="<?= htmlspecialchars($reserva['fecha']) ?>" required>

            <label for="hora_inicio">Hora de inicio</label>
            <input type="time" name="hora_inicio" id="hora_inicio" value="<?= htmlspecialchars($reserva['hora_inicio']) ?>" required>

            <label for="hora_fin">Hora de fin</label>
            <input type="time" name="hora_fin" id="hora_fin" value="<?= htmlspecialchars($reserva['hora_fin']) ?>" required>

            <div class="acciones">
                <button type="submit" class="btn guardar"><i class="fas fa-save"></i> Guardar</button>
                <a href="mis_reservas.php" class="btn cancelar"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>

