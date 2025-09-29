<?php
session_start();
include "db.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $rol = 'usuario';

    if (empty($nombre) || empty($email) || empty($password)) {
        $error = "Por favor, completa todos los campos.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Este email ya está registrado.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("ssss", $nombre, $email, $password_hash, $rol);
            $stmt2->execute();
            $stmt2->close();

            $_SESSION['usuario'] = $nombre;
            $_SESSION['rol'] = $rol;
            header("Location: index.php");
            exit;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="css/formularios.css">
</head>
<body>
<div class="form-container">
    <h1>Registro de Usuario</h1>

    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <input type="submit" value="Registrarse">
    </form>

    <p>¿Ya tienes cuenta? 👉 <a href="login.php">Inicia sesión aquí</a></p>
</div>
</body>
</html>

