<?php
declare(strict_types=1);

$reserves = $biblioteca->llistarReserves();
$titolPagina = 'Reserves Actives';

require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Llistat de Reserves Actives (<?= count($reserves) ?>)</h2>

    <?php if (empty($reserves)): ?>
        <p>No hi ha cap reserva activa actualment.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipus</th>
                    <th>Nom</th>
                    <th>Autor</th>
                    <th>Reservat per</th>
                    <th>Estat</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reserves as $material): ?>
                    <?php
                    $nomUsuariReserva = (string) $material->getUsuariReserva();
                    $usuariReserva = $biblioteca->cercarUsuari($nomUsuariReserva);
                    ?>
                    <tr>
                        <td><code>#<?= $material->getId() ?></code></td>
                        <td><span class="etiqueta etiqueta-info"><?= htmlspecialchars($material->getTipus()) ?></span></td>
                        <td><a href="index.php?page=material&id=<?= $material->getId() ?>"><?= htmlspecialchars($material->getTitol()) ?></a></td>
                        <td><?= htmlspecialchars($material->getAutor()) ?></td>
                        <td>
                            <?php if ($usuariReserva !== null): ?>
                                <a href="index.php?page=usuari&id=<?= $usuariReserva->id ?>"><?= htmlspecialchars($nomUsuariReserva) ?></a>
                            <?php else: ?>
                                <?= htmlspecialchars($nomUsuariReserva) ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($material->isDisponible()): ?>
                                <span class="etiqueta etiqueta-correcte">Disponible per prestar</span>
                            <?php else: ?>
                                <span class="etiqueta etiqueta-perill">En préstec</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a class="boto boto-contorn" href="index.php?page=material&id=<?= $material->getId() ?>">Detall</a>
                            <?php if ($material->isDisponible() && $usuariReserva !== null): ?>
                                <a class="boto boto-primari" href="index.php?page=prestec&material_id=<?= $material->getId() ?>&usuari_id=<?= $usuariReserva->id ?>">Prestar a <?= htmlspecialchars($usuariReserva->nom) ?></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/peu.php'; ?>
