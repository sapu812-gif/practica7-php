<?php
// actions/desar_dev.php - Guardar nuevo desarrollador
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de connexió: " . $e->getMessage());
}

$nom = $_POST['nom'] ?? '';
$pais = $_POST['pais'] ?? '';

if (!empty($nom)) {
    insertarDev($pdo, $nom, $pais);
}

header("Location: ../views/llista_devs.php");
exit;
?>
