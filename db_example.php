<?php
// Copiar como db.php y configurar tus credenciales locales
$host = "localhost";
$user = "TU_USUARIO";
$password = "TU_CONTRASEÑA";
$dbname = "reservasdb";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>

