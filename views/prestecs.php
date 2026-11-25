<?php
declare(strict_types=1);

$prestecsActius = $biblioteca->llistarPrestecsActius();
$titolPagina = 'Préstecs Actius';

require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Llistat de Préstecs Actius (<?= count($prestecsActius) ?>)</h2>

    <?php if (empty($prestecsActius)): ?>
        <p>No hi ha cap préstec actiu registrat en aquest moment.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Tipus</th>
                    <th>Usuari</th>
                    <th>Data Préstec</th>
                    <th>Límit</th>
                    <th>Estat</th>
                    <th>Multa</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prestecsActius as $prestec): ?>
                    <?php
                    $material = $prestec->getMaterial();
                    $usuari = $prestec->getUsuari();
                    $vencut = $prestec->estaVencut();
                    ?>
                    <tr class="<?= $vencut ? 'fila-vencuda' : '' ?>">
                        <td><code>#<?= $material->getId() ?></code></td>
                        <td><a href="index.php?page=material&id=<?= $material->getId() ?>"><?= htmlspecialchars($material->getTitol()) ?></a></td>
                        <td><span class="etiqueta etiqueta-info"><?= htmlspecialchars($material->getTipus()) ?></span></td>
                        <td><a href="index.php?page=usuari&id=<?= $usuari->id ?>"><?= htmlspecialchars($usuari->nom) ?></a></td>
                        <td><?= $prestec->getDataPrestec()->format('Y-m-d') ?></td>
                        <td><?= $prestec->getDiesLimitPrestec() ?> dies</td>
                        <td>
                            <?php if ($vencut): ?>
                                <span class="etiqueta etiqueta-perill">Vençut (+<?= $prestec->calcularDiesRetard() ?> dies)</span>
                            <?php else: ?>
                                <span class="etiqueta etiqueta-correcte">Dins de termini (<?= $prestec->getDiesPendents() ?> dies)</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= number_format($prestec->calcularMulta(), 2) ?> €</strong></td>
                        <td>
                            <a class="boto boto-avis" href="index.php?page=retorn&material_id=<?= $material->getId() ?>">Retornar</a>
                            <a class="boto boto-contorn" href="index.php?page=material&id=<?= $material->getId() ?>">Detall</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/peu.php'; ?>
