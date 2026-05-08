<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Rutas absolutas para evitar fallos de "file not found"
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';

// Verificamos si $pdo existe antes de usarlo
if (!isset($pdo)) {
    die("Error: La variable \$pdo no se ha definido en config/db.php");
}

$videojocs = obtenerTotsElsJocs($pdo);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/estils.css">
    <title>Catàleg de Videojocs</title>
</head>
<body>
    <h2>Catàleg complet de videojocs</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Títol</th>
                <th>Gènere</th>
                <th>Preu</th>
                <th>Llançament</th>
                <th>Desenvolupador</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($videojocs as $joc): ?>
            <tr>
                <td><?php echo $joc['id']; ?></td>
                <td><?php echo htmlspecialchars($joc['titol']); ?></td>
                <td><?php echo htmlspecialchars($joc['genere']); ?></td>
                <td><?php echo $joc['preu']; ?> €</td>
                <td><?php echo $joc['data_llancament']; ?></td>
                <td><?php echo htmlspecialchars($joc['desenvolupador_nom'] ?? 'No assignat'); ?></td>
                <td>
                    <a href="formulari_joc.php?id=<?php echo $joc['id']; ?>">Editar</a>
                    <a href="../actions/esborrar_joc.php?id=<?php echo $joc['id']; ?>" onclick="return confirm('Segur?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
