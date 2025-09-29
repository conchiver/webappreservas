<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Obtener reservas aprobadas
$reservas = $conn->query("
    SELECT r.id, r.local_id, r.fecha, r.hora_inicio, r.hora_fin, l.nombre as local 
    FROM reservas r 
    JOIN locales l ON r.local_id = l.id
    WHERE estado='aprobada'
");

$eventos = [];
while ($row = $reservas->fetch_assoc()) {
    $eventos[] = [
        "id" => $row['id'],
        "title" => $row['local'],
        "start" => $row['fecha'] . "T" . $row['hora_inicio'],
        "end" => $row['fecha'] . "T" . $row['hora_fin']
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calendario de Reservas</title>
    <link rel="stylesheet" href="css/style.css?v=1">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        #calendar { max-width: 900px; margin: 0 auto; }
    </style>
</head>
<body>
<h1>📅 Calendario de Reservas</h1>

<div id='calendar'></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: <?= json_encode($eventos) ?>,
        eventColor: '#3788d8',
    });

    calendar.render();
});
</script>

<br>
<a href="index.php">⬅️ Volver al inicio</a>
</body>
</html>

