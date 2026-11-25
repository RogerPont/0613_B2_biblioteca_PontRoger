<?php
declare(strict_types=1);

$materialId = isset($_GET['material_id']) ? (int) $_GET['material_id'] : 0;
$usuariId = isset($_GET['usuari_id']) ? (int) $_GET['usuari_id'] : 0;

$prestec = $biblioteca->prestarMaterial($materialId, $usuariId);
$material = $prestec->getMaterial();
$usuari = $prestec->getUsuari();

$titolPagina = 'Confirmació de Préstec';
require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Préstec Realitzat Correctament</h2>

    <div class="alerta alerta-correcte">
        S'ha prestat <strong><?= htmlspecialchars($material->getTitol()) ?></strong> (#<?= $material->getId() ?>) a l'usuari <strong><?= htmlspecialchars($usuari->nom) ?></strong>.
    </div>

    <ul class="list-group">
        <li class="list-item"><span>Material</span> <code><?= htmlspecialchars((string) $material) ?></code></li>
        <li class="list-item"><span>Usuari</span> <code><?= htmlspecialchars((string) $usuari) ?></code></li>
        <li class="list-item"><span>Data del préstec</span> <code><?= $prestec->getDataPrestec()->format('Y-m-d H:i:s') ?></code></li>
        <li class="list-item"><span>Termini màxim</span> <span><?= $prestec->getDiesLimitPrestec() ?> dies</span></li>
    </ul>

    <div style="margin-top: 1.15rem;">
        <a class="boto boto-primari" href="index.php?page=usuari&id=<?= $usuari->id ?>">Veure perfil de <?= htmlspecialchars($usuari->nom) ?></a>
        <a class="boto boto-contorn" href="index.php?page=prestecs">Llistat de préstecs actius</a>
        <a class="boto boto-contorn" href="index.php?page=materials">Tornar a materials</a>
    </div>
</div>

<?php require __DIR__ . '/peu.php'; ?>
