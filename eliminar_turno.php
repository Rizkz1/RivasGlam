<?php
$conn = new mysqli("localhost", "usuario", "clave", "base_turnos");

if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}

$id = $_POST['id']; // o por GET si lo preferís

$stmt = $conn->prepare("DELETE FROM turnos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

echo "Turno eliminado";

$stmt->close();
$conn->close();
?>