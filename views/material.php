<?php
declare(strict_types=1);

use App\Exceptions\MaterialNoTrobatException;
use App\Interfaces\Reservable;
use App\Models\DVD;
use App\Models\Llibre;
use App\Models\Revista;

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$material = $biblioteca->cercarPerId($id);

if ($material === null) {
    throw new MaterialNoTrobatException("No existeix cap material amb ID {$id}");
}

$usuaris = $biblioteca->getUsuaris();
$historial = $material->obtenirHistorial();
$titolPagina = 'Detall del Material #' . $material->getId() . ' — ' . $material->getTitol();

require __DIR__ . '/capcalera.php';
?>

<div class="graella-dues-columnes">
    <div class="bloc">
        <h2>Dades del Material #<?= $material->getId() ?></h2>

        <ul class="list-group">
            <li class="list-item"><span>ID</span> <code>#<?= $material->getId() ?></code></li>
            <li class="list-item"><span>Tipus</span> <span class="etiqueta etiqueta-info"><?= htmlspecialchars($material->getTipus()) ?></span></li>
            <li class="list-item"><span>Títol</span> <strong><?= htmlspecialchars($material->getTitol()) ?></strong></li>
            <li class="list-item"><span>Autor</span> <span><?= htmlspecialchars($material->getAutor()) ?></span></li>
            <li class="list-item"><span>Any de publicació</span> <span><?= $material->getAnyPublicacio() ?></span></li>
            <?php if ($material instanceof Llibre): ?>
                <li class="list-item"><span>Número de pàgines</span> <span><?= $material->getNumeroPagines() ?> pàgines</span></li>
            <?php elseif ($material instanceof Revista): ?>
                <li class="list-item"><span>Número d'edició</span> <span>Edició #<?= $material->getNumeroEdicio() ?></span></li>
            <?php elseif ($material instanceof DVD): ?>
                <li class="list-item"><span>Duració</span> <span><?= $material->getDuracioFormatada() ?> (<?= $material->getDuracio() ?> min)</span></li>
            <?php endif; ?>
            <li class="list-item">
                <span>Estat</span>
                <?php if ($material->isDisponible()): ?>
                    <span class="etiqueta etiqueta-correcte">Disponible</span>
                <?php else: ?>
                    <span class="etiqueta etiqueta-perill">Prestat</span>
                <?php endif; ?>
            </li>
            <li class="list-item">
                <span>Reserva</span>
                <?php if ($material instanceof Reservable): ?>
                    <?php if ($material->estaReservat()): ?>
                        <span class="etiqueta etiqueta-avis">Reservat per <?= htmlspecialchars((string) $material->getUsuariReserva()) ?></span>
                    <?php else: ?>
                        <span>Sense reserva</span>
                    <?php endif; ?>
                <?php else: ?>
                    <span>No reservable (Revista)</span>
                <?php endif; ?>
            </li>
            <li class="list-item"><span>Tarifa de multa</span> <span><?= number_format($material->calcularMulta(1), 2) ?> € / dia</span></li>
            <li class="list-item"><span>Mètode <code>__toString()</code></span> <code><?= htmlspecialchars((string) $material) ?></code></li>
        </ul>

        <div style="margin-top: 1.15rem; padding-top: 1rem; border-top: 1px solid #e5e7eb; display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
            <form class="formulari-linia" method="get" action="index.php">
                <input type="hidden" name="page" value="prestec">
                <input type="hidden" name="material_id" value="<?= $material->getId() ?>">
                <select name="usuari_id">
                    <?php foreach ($usuaris as $u): ?>
                        <option value="<?= $u->id ?>"><?= htmlspecialchars($u->nom) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="boto boto-primari">Prestar</button>
            </form>

            <?php if (!$material->isDisponible()): ?>
                <a class="boto boto-avis" href="index.php?page=retorn&material_id=<?= $material->getId() ?>">Retornar</a>
            <?php endif; ?>

            <form class="formulari-linia" method="get" action="index.php">
                <input type="hidden" name="page" value="reserva">
                <input type="hidden" name="material_id" value="<?= $material->getId() ?>">
                <select name="usuari_id">
                    <?php foreach ($usuaris as $u): ?>
                        <option value="<?= $u->id ?>"><?= htmlspecialchars($u->nom) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="boto boto-correcte">Reservar</button>
            </form>

            <a class="boto boto-contorn" href="index.php?page=materials">Tornar a materials</a>
        </div>
    </div>

    <div class="bloc">
        <h2>Historial d'Auditoria (<?= count($historial) ?>)</h2>
        <?php if (empty($historial)): ?>
            <p>Aquest material encara no té accions registrades.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Acció</th>
                        <th>Detalls</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historial as $entrada): ?>
                        <tr>
                            <td><code><?= htmlspecialchars((string) $entrada['data']) ?></code></td>
                            <td><span class="etiqueta etiqueta-info"><?= htmlspecialchars((string) $entrada['accio']) ?></span></td>
                            <td><?= htmlspecialchars((string) ($entrada['detalls'] ?: '-')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/peu.php'; ?>
