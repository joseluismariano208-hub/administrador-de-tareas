<?php 
include("conexion.php");

$total = $conn->query("SELECT COUNT(*) as total FROM Tareas")->fetch_assoc()['total'];
$pendientes = $conn->query("SELECT COUNT(*) as total FROM Tareas WHERE Estado='Pendiente'")->fetch_assoc()['total'];
$completadas = $conn->query("SELECT COUNT(*) as total FROM Tareas WHERE Estado='Completado'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<header>
    <div class="logo-area">
        <img src= "Imagenes/logo2.png" class="logo" alt="#">
        <h2>Task Manager</h2>
    </div>

    <nav>
        <a href="#inicio">Inicio</a>
        <a href="#tareas">Tareas</a>
        <a href="#contacto">Contacto</a>
    </nav>
</header>


<section id="inicio" class="banner">
    <div class="overlay">
        <h1>Gestión y administración de tareas</h1>
        <p>Organiza tus proyectos facilmente</p>
        <button onclick="document.getElementById('tareas').scrollIntoView({behavior: 'smooth'})">
            Ver Tareas
        </button>
    </div>
</section>


<section class="estadisticas">
    <div class="card">
        <h3>Total</h3>
        <p><?php echo $total; ?></p>
    </div>
    <div class="card">
        <h3>Pendientes</h3>
        <p><?php echo $pendientes; ?></p>
    </div>
    <div class="card">
        <h3>Completadas</h3>
        <p><?php echo $completadas; ?></p>
    </div>
</section>


<section id="tareas" class="formulario">
    <h2>Agregar Tarea</h2>

    <form id="formTarea">
    <input type="text" id="titulo" name="Titulo" placeholder="Título" required>
    <textarea id="descripcion" name="Descripcion" placeholder="Descripción"></textarea>
    <button type="submit">Publicar</button>
    </form>
</section>


<section class="lista">
    <h2>Tareas Publicadas</h2>
    <div id="listaTareas"></div>
</section>


<footer id="contacto">
    <p>© 2026 Task Manager | Dashboard de Proyectos</p>
    <p>En GitHub Codespaces</p>
</footer>

<script>src= "script.js"</script>
</body>
</html>