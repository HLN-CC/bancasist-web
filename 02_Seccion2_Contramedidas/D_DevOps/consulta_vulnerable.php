<?php
$conn = new mysqli("127.0.0.1", "app", "Lab2026", "bancasist");

if ($conn->connect_error) {
    die("Error de conexion: " . $conn->connect_error);
}

$id = $_GET['identidad'] ?? '';

// VULNERABLE: concatenacion directa de la entrada del usuario
$sql = "SELECT nombre, cuenta FROM clientes WHERE identidad = '" . $id . "'";
$res = $conn->query($sql);

if ($res) {
    while ($fila = $res->fetch_assoc()) {
        echo $fila['nombre'] . " - " . $fila['cuenta'] . "<br>";
    }
} else {
    echo "Error en consulta: " . $conn->error;
}
