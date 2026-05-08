<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    eliminarJoc($pdo, $id);
}

header("Location: ../views/llista.php");
exit;
