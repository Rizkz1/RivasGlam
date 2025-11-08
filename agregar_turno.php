<?php
$conn = new mysqli("localhost", "usuario", "clave", "base_turnos");

if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$telefono = $_POST['telefono'];
$tipo = $_POST['tipo_servicio'];
$obs = $_POST['observaciones'];
$dia = $_POST['dia'];
$hora = $_POST['turno'];

$stmt = $conn->prepare("INSERT INTO turnos (nombre, apellido, telefono, tipo_servicio, observaciones, dia, hora) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $nombre, $apellido, $telefono, $tipo, $obs, $dia, $hora);
$stmt->execute();

echo "Turno guardado correctamente";

$stmt->close();
$conn->close();
?>