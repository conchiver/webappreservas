<?php
session_start();
include "db.php";

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $res = $conn->query("SELECT * FROM usuarios WHERE email='$email' AND password='$password'");
    if ($res->num_rows == 1) {
        $user = $res->fetch_assoc();
        $_SESSION['usuario'] = $user['usuario'];
        $_SESSION['usuario_id'] = $user['id'];        // ID numérico 
        $_SESSION['rol'] = $user['rol'];
        header("Location: index.php");
        exit;
    } else {
        $error = "❌ Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/formularios.css">
</head>
<body>
<div class="form-container">
    <h1>Iniciar Sesión</h1>

    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <input type="submit" value="Entrar">
    </form>

    <p>¿No tienes cuenta? 👉 <a href="register.php">Regístrate aquí</a></p>
</div>
</body>
</html>

