<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];

    $stmt = $conn->prepare("
        UPDATE Tareas 
        SET Estado = IF(Estado='Pendiente','Completado','Pendiente') 
        WHERE Id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $stmt->close();
}

$conn->close();
?>