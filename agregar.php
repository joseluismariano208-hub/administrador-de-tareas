<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = $_POST["Titulo"];
    $descripcion = $_POST["Descripcion"];

    $stmt = $conn->prepare("INSERT INTO Tareas (Titulo, Descripcion, Estado, Fecha) VALUES (?, ?, 'Pendiente', NOW())");
    $stmt->bind_param("ss", $titulo, $descripcion);
    $stmt->execute();

    $stmt->close();
}

$conn->close();
?>