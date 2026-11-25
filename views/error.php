<?php
declare(strict_types=1);

$titolPagina = 'Error en l\'Operació';
require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>No s'ha pogut completar l'operació</h2>
    <div class="alerta alerta-perill">
        <strong>Missatge d'error:</strong><br>
        <?= htmlspecialchars($error ?? 'S\'ha produït un error.') ?>
    </div>
    <p>
        <a class="boto boto-primari" href="index.php?page=materials">Tornar a materials</a>
        <a class="boto boto-contorn" href="index.php">Anar a l'inici</a>
    </p>
</div>

<?php require __DIR__ . '/peu.php'; ?>
