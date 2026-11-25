<?php
declare(strict_types=1);

$materialId = isset($_GET['material_id']) ? (int) $_GET['material_id'] : 0;

$material = $biblioteca->cercarPerId($materialId);
$multa = $biblioteca->retornarMaterial($materialId);

$titolPagina = 'Retorn de Material';
require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Retorn de Material Registrat</h2>

    <?php if ($multa > 0): ?>
        <div class="alerta alerta-avis">
            <strong>Retorn amb retard:</strong> El material <strong><?= htmlspecialchars($material ? $material->getTitol() : "#{$materialId}") ?></strong> s'ha retornat fora de termini.<br>
            Multa a abonar: <strong><?= number_format($multa, 2) ?> €</strong>.
        </div>
    <?php else: ?>
        <div class="alerta alerta-correcte">
            El material <strong><?= htmlspecialchars($material ? $material->getTitol() : "#{$materialId}") ?></strong> s'ha retornat dins del termini establert. Multa: <strong>0.00 €</strong>.
        </div>
    <?php endif; ?>

    <?php if ($material !== null): ?>
        <ul class="list-group">
            <li class="list-item"><span>ID Material</span> <code>#<?= $material->getId() ?></code></li>
            <li class="list-item"><span>Títol</span> <strong><?= htmlspecialchars($material->getTitol()) ?></strong></li>
            <li class="list-item"><span>Tipus</span> <span><?= htmlspecialchars($material->getTipus()) ?></span></li>
            <li class="list-item"><span>Nou estat</span> <span class="etiqueta etiqueta-correcte">Disponible</span></li>
            <li class="list-item"><span>Import de la multa</span> <strong><?= number_format($multa, 2) ?> €</strong></li>
        </ul>
    <?php endif; ?>

    <div style="margin-top: 1.15rem;">
        <a class="boto boto-primari" href="index.php?page=prestecs">Veure préstecs actius</a>
        <a class="boto boto-contorn" href="index.php?page=materials">Tornar a materials</a>
    </div>
</div>

<?php require __DIR__ . '/peu.php'; ?>
