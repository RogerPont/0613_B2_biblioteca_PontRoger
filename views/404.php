<?php
declare(strict_types=1);

$titolPagina = 'Pàgina no trobada (404)';
require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Error 404 — Pàgina no trobada</h2>
    <div class="alerta alerta-avis">
        La pàgina sol·licitada (<code>page=<?= htmlspecialchars((string) ($_GET['page'] ?? '')) ?></code>) no existeix.
    </div>
    <a class="boto boto-primari" href="index.php">Tornar a l'inici</a>
</div>

<?php require __DIR__ . '/peu.php'; ?>
