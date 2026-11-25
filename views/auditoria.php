<?php
declare(strict_types=1);

$materials = $biblioteca->getMaterials();
$titolPagina = 'Historial d\'Auditoria';

$registresGlobals = [];
foreach ($materials as $material) {
    foreach ($material->obtenirHistorial() as $entrada) {
        $registresGlobals[] = [
            'material' => $material,
            'data'     => $entrada['data'],
            'accio'    => $entrada['accio'],
            'detalls'  => $entrada['detalls'],
        ];
    }
}

require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Historial Global d'Accions (<?= count($registresGlobals) ?>)</h2>
    <p>Accions registrades (<code>prestat</code>, <code>retornat</code>, <code>reservat</code>, <code>reserva_cancel·lada</code>) mitjançant el trait <code>App\Traits\Auditoria</code>:</p>

    <?php if (empty($registresGlobals)): ?>
        <p>No hi ha cap acció d'auditoria registrada.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Tipus</th>
                    <th>Data i Hora</th>
                    <th>Estat / Acció</th>
                    <th>Detalls</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registresGlobals as $reg): ?>
                    <?php $mat = $reg['material']; ?>
                    <tr>
                        <td><code>#<?= $mat->getId() ?></code></td>
                        <td><a href="index.php?page=material&id=<?= $mat->getId() ?>"><?= htmlspecialchars($mat->getTitol()) ?></a></td>
                        <td><span class="etiqueta etiqueta-info"><?= htmlspecialchars($mat->getTipus()) ?></span></td>
                        <td><code><?= htmlspecialchars((string) $reg['data']) ?></code></td>
                        <td>
                            <?php
                            $classeEtiqueta = match ($reg['accio']) {
                                'prestat'             => 'etiqueta-perill',
                                'retornat'            => 'etiqueta-correcte',
                                'reservat'            => 'etiqueta-avis',
                                'reserva_cancel·lada' => 'etiqueta-info',
                                default               => 'etiqueta-info',
                            };
                            ?>
                            <span class="etiqueta <?= $classeEtiqueta ?>"><?= htmlspecialchars((string) $reg['accio']) ?></span>
                        </td>
                        <td><?= htmlspecialchars((string) ($reg['detalls'] ?: '-')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="bloc">
    <h2>Última Acció per Material (<code>obtenirUltimaAccio()</code>)</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Tipus</th>
                <th>Total Accions</th>
                <th>Última Acció</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($materials as $material): ?>
                <?php $ultima = $material->obtenirUltimaAccio(); ?>
                <tr>
                    <td><code>#<?= $material->getId() ?></code></td>
                    <td><a href="index.php?page=material&id=<?= $material->getId() ?>"><?= htmlspecialchars($material->getTitol()) ?></a></td>
                    <td><?= htmlspecialchars($material->getTipus()) ?></td>
                    <td><?= count($material->obtenirHistorial()) ?></td>
                    <td>
                        <?php if ($ultima !== null): ?>
                            <code><?= htmlspecialchars($ultima['data'] . ' | ' . $ultima['accio'] . ($ultima['detalls'] ? " ({$ultima['detalls']})" : '')) ?></code>
                        <?php else: ?>
                            <span>Sense accions</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/peu.php'; ?>
