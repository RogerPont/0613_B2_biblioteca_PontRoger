<?php
declare(strict_types=1);

$materialId = isset($_GET['material_id']) ? (int) $_GET['material_id'] : 0;
$usuariId = isset($_GET['usuari_id']) ? (int) $_GET['usuari_id'] : 0;

$biblioteca->reservarMaterial($materialId, $usuariId);
$material = $biblioteca->cercarPerId($materialId);
$usuari = $biblioteca->cercarUsuari($usuariId);

$titolPagina = 'Confirmació de Reserva';
require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Reserva Creada Correctament</h2>

    <div class="alerta alerta-correcte">
        S'ha reservat <strong><?= htmlspecialchars($material ? $material->getTitol() : "#{$materialId}") ?></strong> per a l'usuari <strong><?= htmlspecialchars($usuari ? $usuari->nom : "#{$usuariId}") ?></strong>.
    </div>

    <?php if ($material !== null && $usuari !== null): ?>
        <ul class="list-group">
            <li class="list-item"><span>Material reservat</span> <strong><?= htmlspecialchars($material->getTitol()) ?> (<?= htmlspecialchars($material->getTipus()) ?>)</strong></li>
            <li class="list-item"><span>Usuari</span> <span><?= htmlspecialchars($usuari->nom) ?> (<?= htmlspecialchars($usuari->email) ?>)</span></li>
            <li class="list-item"><span>Estat actual</span> <span><?= $material->isDisponible() ? 'Disponible' : 'Prestat actualment' ?></span></li>
        </ul>
    <?php endif; ?>

    <div style="margin-top: 1.15rem;">
        <a class="boto boto-primari" href="index.php?page=reserves">Veure reserves actives</a>
        <a class="boto boto-contorn" href="index.php?page=materials">Tornar a materials</a>
    </div>
</div>

<?php require __DIR__ . '/peu.php'; ?>
