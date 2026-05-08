<?php
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/db.php';
require_once '../model/videojoc_db.php';
// ... resto del código 
// Cargo la configuración y las funciones del modelo.
require_once '../config/db.php';
require_once '../model/videojoc_db.php';

// Obtengo la lista de juegos desde la base de datos.
$videojocs = obtenerTotsElsJocs($pdo);

include 'header.php'; 
?>

<h2>Catàleg complet de videojocs</h2>

<table>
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
            <td><?= $joc['id'] ?></td>
            <td><?= htmlspecialchars($joc['titol']) ?></td>
            <td><?= htmlspecialchars($joc['genere']) ?></td>
            <td><?= number_format($joc['preu'], 2) ?>€</td>
            <td><?= date("d/m/Y", strtotime($joc['data_llancament'])) ?></td>
            <td><?= htmlspecialchars($joc['desenvolupador_nom'] ?? 'Desconegut') ?></td>
            <td>
                <a href="formulari_joc.php?id=<?= $joc['id'] ?>" class="btn">Editar</a>
                <a href="../actions/esborrar_joc.php?id=<?= $joc['id'] ?>" 
                   onclick="return confirm('Segur que vols eliminar-lo?')" class="btn btn-red">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
