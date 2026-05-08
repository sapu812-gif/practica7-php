<?php
// actions/esborrar_dev.php - Eliminar desarrollador
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de connexió: " . $e->getMessage());
}

$id = $_GET['id'] ?? null;
if ($id) {
    esborrarDev($pdo, $id);
}

header("Location: ../views/llista_devs.php");
exit;
?>
