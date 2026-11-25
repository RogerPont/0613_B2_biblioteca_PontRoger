<?php
declare(strict_types=1);

$titolPagina = 'Resum General — ' . $biblioteca->getNom();
$estadistiques = $biblioteca->obtenirEstadistiques();
$prestecsActius = $biblioteca->llistarPrestecsActius();
$reservesActives = $biblioteca->llistarReserves();

require __DIR__ . '/capcalera.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total materials</h3>
        <span class="number"><?= $estadistiques['total'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Disponibles</h3>
        <span class="number"><?= $estadistiques['disponibles'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Prestats</h3>
        <span class="number"><?= $estadistiques['prestats'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Reservats</h3>
        <span class="number"><?= $estadistiques['reservats'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Multes pendents</h3>
        <span class="number"><?= number_format((float) $estadistiques['multesPendents'], 2) ?> €</span>
    </div>
</div>

<div class="graella-dues-columnes">
    <div class="bloc">
        <h2>Préstecs Actius (<?= count($prestecsActius) ?>)</h2>
        <?php if (empty($prestecsActius)): ?>
            <p>Actualment no hi ha cap préstec actiu.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Usuari</th>
                        <th>Estat</th>
                        <th>Multa</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prestecsActius as $prestec): ?>
                        <?php
                        $mat = $prestec->getMaterial();
                        $usr = $prestec->getUsuari();
                        $vencut = $prestec->estaVencut();
                        ?>
                        <tr class="<?= $vencut ? 'fila-vencuda' : '' ?>">
                            <td><code>#<?= $mat->getId() ?></code></td>
                            <td><a
                                    href="index.php?page=material&id=<?= $mat->getId() ?>"><?= htmlspecialchars($mat->getTitol()) ?></a>
                            </td>
                            <td><a href="index.php?page=usuari&id=<?= $usr->id ?>"><?= htmlspecialchars($usr->nom) ?></a></td>
                            <td>
                                <?php if ($vencut): ?>
                                    <span class="etiqueta etiqueta-perill">Vençut (+<?= $prestec->calcularDiesRetard() ?>d)</span>
                                <?php else: ?>
                                    <span class="etiqueta etiqueta-correcte">Actiu (<?= $prestec->getDiesPendents() ?>d)</span>
                                <?php endif; ?>
                            </td>
                            <td><?= number_format($prestec->calcularMulta(), 2) ?> €</td>
                            <td>
                                <a class="boto boto-avis"
                                    href="index.php?page=retorn&material_id=<?= $mat->getId() ?>">Retornar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="bloc">
        <h2>Reserves Actives (<?= count($reservesActives) ?>)</h2>
        <?php if (empty($reservesActives)): ?>
            <p>No hi ha cap reserva activa actualment.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Tipus</th>
                        <th>Reservat per</th>
                        <th>Estat</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservesActives as $mat): ?>
                        <tr>
                            <td><code>#<?= $mat->getId() ?></code></td>
                            <td><a
                                    href="index.php?page=material&id=<?= $mat->getId() ?>"><?= htmlspecialchars($mat->getTitol()) ?></a>
                            </td>
                            <td><span class="etiqueta etiqueta-info"><?= htmlspecialchars($mat->getTipus()) ?></span></td>
                            <td><?= htmlspecialchars((string) $mat->getUsuariReserva()) ?></td>
                            <td><?= $mat->isDisponible() ? '<span class="etiqueta etiqueta-correcte">Disponible</span>' : '<span class="etiqueta etiqueta-perill">Prestat</span>' ?>
                            </td>
                            <td><a class="boto boto-contorn" href="index.php?page=material&id=<?= $mat->getId() ?>">Detall</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/peu.php'; ?>