<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';

$id = $_GET['id'] ?? null;
$joc = null;

if ($id) {
    $joc = obtenerJocPerId($pdo, $id);
}

// Obtenim els desenvolupadors per al desplegable
$stmt_devs = $pdo->query("SELECT id, nom FROM desenvolupador");
$devs = $stmt_devs->fetchAll();

include 'header.php';
?>

<h2><?php echo $joc ? 'Editar Joc' : 'Nou Joc'; ?></h2>

<form action="../actions/desar_joc.php" method="POST">
    <?php if ($joc): ?>
        <input type="hidden" name="id" value="<?php echo $joc['id']; ?>">
    <?php endif; ?>

    <label>Títol:</label><br>
    <input type="text" name="titol" value="<?php echo $joc['titol'] ?? ''; ?>" required><br><br>

    <label>Gènere:</label><br>
    <input type="text" name="genere" value="<?php echo $joc['genere'] ?? ''; ?>" required><br><br>

    <label>Preu:</label><br>
    <input type="number" step="0.01" name="preu" value="<?php echo $joc['preu'] ?? ''; ?>" required><br><br>

    <label>Data Llançament:</label><br>
    <input type="date" name="data_llancament" value="<?php echo $joc['data_llancament'] ?? ''; ?>" required><br><br>

    <label>Desenvolupador:</label><br>
    <select name="desenvolupador_id">
        <option value="">Selecciona un desenvolupador</option>
        <?php foreach ($devs as $dev): ?>
            <option value="<?php echo $dev['id']; ?>" <?php echo ($joc && $joc['desenvolupador_id'] == $dev['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($dev['nom']); ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Desar Canvis</button>
    <a href="llista.php">Cancel·lar</a>
</form>

<?php include 'footer.php'; ?>
