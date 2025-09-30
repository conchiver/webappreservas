# WebApp Reservas

Aplicación web para la gestión y reserva de locales, con panel de administración y dashboard para usuarios.

---

---

## 🔹 Requisitos

- PHP 7.4+  
- MySQL / MariaDB  
- Servidor local XAMPP / LAMP  
- Navegador moderno

---

## 🔹 Instalación

1. Clonar el repositorio:

```bash
git clone https://github.com/TU_USUARIO/webappreservas.git
cd webappreservas



Crear la base de datos ejecutando el script setup.sql:

mysql -u TU_USUARIO -p < setup.sql


Esto creará la base de datos webappreservas con todas las tablas necesarias y datos de ejemplo.

Copiar db.example.php como db.php y configurar tus credenciales locales:

<?php
$host = "localhost";
$user = "TU_USUARIO";
$password = "TU_CONTRASEÑA";
$dbname = "reservas_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>


Abrir la app en el navegador:

http://localhost/webappreservas/


Usuarios de ejemplo

Administrador

Usuario: admin

Email: admin@example.com

Contraseña: 123456

Usuarios normales

Maria A Garcia / maria@example.com / 123456

Juan Perez / juan@example.com / 123456



- **Imágenes de los locales:** Actualmente, las imágenes se obtienen de URLs almacenadas en la base de datos. 
  - Para pruebas locales, puedes usar rutas relativas dentro de `img/`, por ejemplo: `img/sala_a.jpg`.
  - Si deseas usar imágenes subidas por usuarios, habría que implementar almacenamiento en `img/uploads/`.

