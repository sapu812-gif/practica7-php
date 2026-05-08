<?php
// model/desenvolupador_db.php - Funcions per gestionar desenvolupadors

function obtenirTotsElsDevs($pdo) {
    $sql = "SELECT * FROM desenvolupador ORDER BY id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertarDev($pdo, $nom, $pais) {
    $sql = "INSERT INTO desenvolupador (nom, pais) VALUES (:nom, :pais)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nom' => $nom, 'pais' => $pais]);
    return $pdo->lastInsertId();
}

function esborrarDev($pdo, $id) {
    $sql = "DELETE FROM desenvolupador WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
}
?>
