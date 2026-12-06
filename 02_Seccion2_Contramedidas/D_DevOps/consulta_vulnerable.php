<?php
$conn = new mysqli("127.0.0.1", "app", "Lab2026", "bancasist");
$id = $_GET['identidad'] ?? '';
// VULNERABLE: concatenación directa de la entrada del usuario
$sql = "SELECT nombre, cuenta FROM clientes WHERE identidad = '" . $id . "'";
$res = $conn->query($sql);
while ($fila = $res->fetch_assoc()) {
    echo $fila['nombre'] . " - " . $fila['cuenta'] . "\n";
}
