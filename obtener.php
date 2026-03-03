<?php
include("conexion.php");

$sql = "SELECT * FROM Tareas ORDER BY Fecha DESC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){

    echo "<div class='tarea'>";
    echo "<h4>".htmlspecialchars($row['Titulo'])."</h4>";
    echo "<p>".htmlspecialchars($row['Descripcion'])."</p>";
    echo "<span class='estado-texto ".$row['Estado']."'>".$row['Estado']."</span><br><br>";
    echo "<button class='estado' onclick='cambiarEstado(".$row['Id'].")'>Cambiar Estado</button> ";
    echo "<button class='eliminar' onclick='eliminarTarea(".$row['Id'].")'>Eliminar</button>";
    echo "</div>";
}

$conn->close();
?>