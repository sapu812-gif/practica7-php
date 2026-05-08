<?php
function obtenerTotsElsJocs($pdo) {
    return $pdo->query("SELECT v.*, d.nom AS desenvolupador_nom FROM videojoc v LEFT JOIN desenvolupador d ON v.desenvolupador_id = d.id")->fetchAll();
}

function obtenerJocPerId($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM videojoc WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function eliminarJoc($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM videojoc WHERE id = ?");
    return $stmt->execute([$id]);
}
