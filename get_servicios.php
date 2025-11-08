<?php
$conn = new mysqli("localhost", "usuario", "clave", "base_datos");

if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}

$tabla = $_GET['tabla']; // servicios_color, servicios_tratamientos, servicios_uñas

// Validar tabla permitida
$permitidas = ['servicios_color', 'servicios_tratamientos', 'servicios_uñas'];
if (!in_array($tabla, $permitidas)) {
  die("Tabla no permitida");
}

$result = $conn->query("SELECT id, precio, descripcion, imagen FROM $tabla");

$servicios = [];
while ($row = $result->fetch_assoc()) {
  $servicios[] = $row;
}

echo json_encode($servicios);
$conn->close();
?>