<?php
declare(strict_types=1);

use App\Interfaces\Reservable;
use App\Models\DVD;
use App\Models\Llibre;
use App\Models\Revista;

$tipusFiltre = isset($_GET['type']) ? strtolower(trim((string) $_GET['type'])) : 'tots';

// Filtre per type amb l'expressió match de PHP 8 i els mètodes màgics __call()
$materials = match ($tipusFiltre) {
    'llibre'  => $biblioteca->getLlibres(),
    'revista' => $biblioteca->getRevistes(),
    'dvd'     => $biblioteca->getDVDs(),
    default   => array_values($biblioteca->getMaterials()),
};

$usuaris = $biblioteca->getUsuaris();
$titolPagina = 'Catàleg de Materials';

require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Llistat de Materials (<?= count($materials) ?>)</h2>

    <div class="barra-filtres">
        <a class="boto <?= $tipusFiltre === 'tots' ? 'boto-primari' : 'boto-contorn' ?>" href="index.php?page=materials">Tots (<?= count($biblioteca->getMaterials()) ?>)</a>
        <a class="boto <?= $tipusFiltre === 'llibre' ? 'boto-primari' : 'boto-contorn' ?>" href="index.php?page=materials&type=llibre">Llibres (<?= count($biblioteca->getLlibres()) ?>)</a>
        <a class="boto <?= $tipusFiltre === 'revista' ? 'boto-primari' : 'boto-contorn' ?>" href="index.php?page=materials&type=revista">Revistes (<?= count($biblioteca->getRevistes()) ?>)</a>
        <a class="boto <?= $tipusFiltre === 'dvd' ? 'boto-primari' : 'boto-contorn' ?>" href="index.php?page=materials&type=dvd">DVDs (<?= count($biblioteca->getDVDs()) ?>)</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipus</th>
                <th>Nom</th>
                <th>Autor</th>
                <th>Any</th>
                <th>Propietat</th>
                <th>Estat</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($materials as $material): ?>
                <?php
                $detallEspecific = match (true) {
                    $material instanceof Llibre  => $material->getNumeroPagines() . ' pàgines',
                    $material instanceof Revista => 'Edició núm. ' . $material->getNumeroEdicio(),
                    $material instanceof DVD     => $material->getDuracioFormatada(),
                    default                      => '-',
                };
                $estaReservat = ($material instanceof Reservable) && $material->estaReservat();
                ?>
                <tr>
                    <td><code>#<?= $material->getId() ?></code></td>
                    <td><span class="etiqueta etiqueta-info"><?= htmlspecialchars($material->getTipus()) ?></span></td>
                    <td>
                        <a href="index.php?page=material&id=<?= $material->getId() ?>">
                            <?= htmlspecialchars($material->getTitol()) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($material->getAutor()) ?></td>
                    <td><?= $material->getAnyPublicacio() ?></td>
                    <td><?= htmlspecialchars($detallEspecific) ?></td>
                    <td>
                        <?php if ($material->isDisponible()): ?>
                            <span class="etiqueta etiqueta-correcte">Disponible</span>
                        <?php else: ?>
                            <span class="etiqueta etiqueta-perill">Prestat</span>
                        <?php endif; ?>

                        <?php if ($estaReservat): ?>
                            <span class="etiqueta etiqueta-avis">Reservat: <?= htmlspecialchars((string) $material->getUsuariReserva()) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="boto boto-contorn" href="index.php?page=material&id=<?= $material->getId() ?>">Detall</a>

                        <?php if (!$material->isDisponible()): ?>
                            <a class="boto boto-avis" href="index.php?page=retorn&material_id=<?= $material->getId() ?>">Retornar</a>
                        <?php endif; ?>

                        <form class="formulari-linia" method="get" action="index.php">
                            <input type="hidden" name="page" value="prestec">
                            <input type="hidden" name="material_id" value="<?= $material->getId() ?>">
                            <select name="usuari_id" title="Usuari per al préstec">
                                <?php foreach ($usuaris as $u): ?>
                                    <option value="<?= $u->id ?>"><?= htmlspecialchars($u->nom) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="boto boto-primari">Prestar</button>
                        </form>

                        <form class="formulari-linia" method="get" action="index.php">
                            <input type="hidden" name="page" value="reserva">
                            <input type="hidden" name="material_id" value="<?= $material->getId() ?>">
                            <select name="usuari_id" title="Usuari per a la reserva">
                                <?php foreach ($usuaris as $u): ?>
                                    <option value="<?= $u->id ?>"><?= htmlspecialchars($u->nom) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="boto boto-correcte">Reservar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/peu.php'; ?>
