<?php
// views/formulari_dev.php - Formulario para crear desarrollador
include 'header.php';
?>

<h2>Afegir Desenvolupador</h2>

<form action="../actions/desar_dev.php" method="POST">
    <div class="form-group">
        <label for="nom">Nom del desenvolupador:</label>
        <input type="text" id="nom" name="nom" required>
    </div>
    
    <div class="form-group">
        <label for="pais">País:</label>
        <input type="text" id="pais" name="pais">
    </div>
    
    <button type="submit">Desar</button>
</form>

<?php include 'footer.php'; ?>
