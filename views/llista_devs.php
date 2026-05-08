<?php
// views/llista_devs.php - Listado de desarrolladores
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de connexió: " . $e->getMessage());
}

$desenvolupadors = obtenirTotsElsDevs($pdo);
include 'header.php';
?>

<h2>Llistat de Desenvolupadors</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>País</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($desenvolupadors)): ?>
            <tr><td colspan="4">No hi ha desenvolupadors a la base de dades.</td></tr>
        <?php else: ?>
            <?php foreach ($desenvolupadors as $dev): ?>
                <tr>
                    <td><?= htmlspecialchars($dev['id']) ?></td>
                    <td><?= htmlspecialchars($dev['nom']) ?></td>
                    <td><?= htmlspecialchars($dev['pais'] ?? 'No especificat') ?></td>
                    <td>
                        <a href="../actions/esborrar_dev.php?id=<?= $dev['id'] ?>" 
                           class="btn-perill" 
                           onclick="return confirm('Segur que vols eliminar aquest desenvolupador?')">
                           Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
