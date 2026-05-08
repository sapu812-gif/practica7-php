<?php
require_once '../config/db.php';
require_once '../model/videojoc_db.php';

$id = $_POST['id'] ?? null;
$titol = $_POST['titol'];
$genere = $_POST['genere'];
$preu = $_POST['preu'];
$data = $_POST['data_llancament'];
$dev_id = $_POST['desenvolupador_id'];

if ($id) {
    actualitzarJoc($pdo, $id, $titol, $genere, $preu, $data, $dev_id);
} else {
    insertarJoc($pdo, $titol, $genere, $preu, $data, $dev_id);
}

header("Location: ../views/llista.php");
exit;

