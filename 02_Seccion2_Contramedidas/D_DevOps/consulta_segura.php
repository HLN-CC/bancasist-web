<?php
$dsn = "mysql:host=127.0.0.1;dbname=bancasist;charset=utf8mb4";
$dbPass = getenv("DB_PASS") ?: "ClaveSegura2026!";

$pdo = new PDO($dsn, "app_lectura", $dbPass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$id = $_GET['identidad'] ?? '';

// Validacion estricta por lista blanca: identidad hondurena de 13 digitos
if (!preg_match('/^[0-9]{13}$/', $id)) {
    http_response_code(400);
    exit("Identidad invalida");
}

$stmt = $pdo->prepare("SELECT nombre, cuenta FROM clientes WHERE identidad = :identidad");
$stmt->bindValue(':identidad', $id, PDO::PARAM_STR);
$stmt->execute();

foreach ($stmt as $fila) {
    echo htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($fila['cuenta'], ENT_QUOTES, 'UTF-8') . "<br>";
}
