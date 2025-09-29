<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <div class="logo">Reservas</div>

    <!-- Botón hamburguesa (solo visible en móviles) -->
    <div class="menu-toggle" id="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Menú de usuario -->
    <div class="user-info" id="menu">
        <span>Bienvenido <?= $_SESSION['usuario'] ?? 'Invitado' ?></span>
        <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
        <a href="mis_reservas.php"><i class="fas fa-list"></i> Mis Reservas</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Salir</a>
    </div>
</nav>

<style>
/* ====== Estilos generales ====== */
body {
    margin: 0;
    padding: 0;
}
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: #002147; /* azul oscuro */
    color: white;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between; /* logo a la izquierda, menú a la derecha */
    align-items: center;
    box-sizing: border-box; /* asegura que padding no rompa el ancho */
    z-index: 1000;
}
.navbar .logo {
    font-size: 18px;
    font-weight: bold;
}
.user-info {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-right: 10px; /* pequeño espacio con el borde derecho */
}
.user-info span {
    font-size: 14px;
    color: #ddd;
}
.user-info a {
    color: white;
    text-decoration: none;
    font-size: 14px;
}
.user-info a:hover {
    text-decoration: underline;
}
.menu-toggle {
    display: none;
    font-size: 22px;
    cursor: pointer;
}

/* ====== Responsive ====== */
@media (max-width: 768px) {
    .user-info {
        display: none;
        position: absolute;
        top: 60px;
        right: 20px;
        background: #002147;
        flex-direction: column;
        align-items: flex-start;
        padding: 10px;
        border-radius: 5px;
    }
    .user-info.show {
        display: flex;
    }
    .menu-toggle {
        display: block;
    }
}
</style>

<script>
// Script para abrir/cerrar menú en móviles
document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("menu-toggle");
    const menu = document.getElementById("menu");

    toggle.addEventListener("click", () => {
        menu.classList.toggle("show");
    });
});
</script>

