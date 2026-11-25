<?php
declare(strict_types=1);

use App\Exceptions\UsuariNoTrobatException;

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$accio = $_GET['action'] ?? 'perfil';

$usuari = $biblioteca->cercarUsuari($id);
if ($usuari === null) {
    throw new UsuariNoTrobatException("No existeix cap usuari amb ID {$id}");
}

$notificacions = $usuari->obtenirNotificacions();
$totsElsPrestecs = $biblioteca->llistarPrestecsUsuari($usuari->id);
$prestecsActius = array_values(array_filter($totsElsPrestecs, fn($p) => $p->estaActiu()));

$titolPagina = 'Perfil d\'Usuari — ' . $usuari->nom;
require __DIR__ . '/capcalera.php';
?>

<?php if (!empty($notificacions)): ?>
    <?php foreach ($notificacions as $noti): ?>
        <div class="alerta alerta-info">
            <strong>Notificació:</strong> <?= htmlspecialchars((string) $noti) ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="bloc">
    <h2><?= htmlspecialchars($usuari->nom) ?> (Usuari #<?= $usuari->id ?>)</h2>

    <ul class="list-group">
        <li class="list-item"><span>ID</span> <code>#<?= $usuari->id ?></code></li>
        <li class="list-item"><span>Nom</span> <strong><?= htmlspecialchars($usuari->nom) ?></strong></li>
        <li class="list-item"><span>Email</span> <span><?= htmlspecialchars($usuari->email) ?></span></li>
        <li class="list-item"><span>Data de registre</span> <code><?= $usuari->dataRegistre->format('Y-m-d H:i:s') ?></code></li>
        <li class="list-item"><span>Préstecs actius</span> <span><?= $usuari->getNumeroMaterialsPrestats() ?> materials</span></li>
        <li class="list-item"><span>Mètode <code>__toString()</code></span> <code><?= htmlspecialchars((string) $usuari) ?></code></li>
    </ul>

    <div class="barra-filtres" style="margin-top: 1rem;">
        <a class="boto <?= $accio !== 'prestecs' ? 'boto-primari' : 'boto-contorn' ?>" href="index.php?page=usuari&id=<?= $usuari->id ?>">Préstecs Actius (<?= count($prestecsActius) ?>)</a>
        <a class="boto <?= $accio === 'prestecs' ? 'boto-primari' : 'boto-contorn' ?>" href="index.php?page=usuari&id=<?= $usuari->id ?>&action=prestecs">Historial Complet (<?= count($totsElsPrestecs) ?>)</a>
        <a class="boto boto-contorn" href="index.php?page=usuaris">Tornar a usuaris</a>
    </div>
</div>

<?php if ($accio === 'prestecs'): ?>
    <div class="bloc">
        <h2>Historial de Préstecs — <?= htmlspecialchars($usuari->nom) ?> (<?= count($totsElsPrestecs) ?>)</h2>
        <?php if (empty($totsElsPrestecs)): ?>
            <p>Aquest usuari no té cap préstec registrat.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Tipus</th>
                        <th>Data Préstec</th>
                        <th>Data Retorn</th>
                        <th>Estat</th>
                        <th>Multa</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($totsElsPrestecs as $p): ?>
                        <?php $m = $p->getMaterial(); ?>
                        <tr class="<?= ($p->estaActiu() && $p->estaVencut()) ? 'fila-vencuda' : '' ?>">
                            <td><code>#<?= $m->getId() ?></code></td>
                            <td><a href="index.php?page=material&id=<?= $m->getId() ?>"><?= htmlspecialchars($m->getTitol()) ?></a></td>
                            <td><span class="etiqueta etiqueta-info"><?= htmlspecialchars($m->getTipus()) ?></span></td>
                            <td><?= $p->getDataPrestec()->format('Y-m-d') ?></td>
                            <td><?= $p->getDataRetorn() ? $p->getDataRetorn()->format('Y-m-d H:i') : 'En curs' ?></td>
                            <td>
                                <?php if ($p->estaActiu()): ?>
                                    <?php if ($p->estaVencut()): ?>
                                        <span class="etiqueta etiqueta-perill">Vençut (+<?= $p->calcularDiesRetard() ?> dies)</span>
                                    <?php else: ?>
                                        <span class="etiqueta etiqueta-correcte">Actiu (<?= $p->getDiesPendents() ?> dies restants)</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="etiqueta etiqueta-info">Retornat</span>
                                <?php endif; ?>
                            </td>
                            <td><?= number_format($p->calcularMulta(), 2) ?> €</td>
                            <td>
                                <?php if ($p->estaActiu()): ?>
                                    <a class="boto boto-avis" href="index.php?page=retorn&material_id=<?= $m->getId() ?>">Retornar</a>
                                <?php else: ?>
                                    <a class="boto boto-contorn" href="index.php?page=material&id=<?= $m->getId() ?>">Detall</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="bloc">
        <h2>Préstecs Actius de <?= htmlspecialchars($usuari->nom) ?> (<?= count($prestecsActius) ?>)</h2>
        <?php if (empty($prestecsActius)): ?>
            <p>Aquest usuari no té cap préstec actiu en aquest moment.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Tipus</th>
                        <th>Data Préstec</th>
                        <th>Estat</th>
                        <th>Multa</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prestecsActius as $p): ?>
                        <?php $m = $p->getMaterial(); ?>
                        <tr class="<?= $p->estaVencut() ? 'fila-vencuda' : '' ?>">
                            <td><code>#<?= $m->getId() ?></code></td>
                            <td><a href="index.php?page=material&id=<?= $m->getId() ?>"><?= htmlspecialchars($m->getTitol()) ?></a></td>
                            <td><span class="etiqueta etiqueta-info"><?= htmlspecialchars($m->getTipus()) ?></span></td>
                            <td><?= $p->getDataPrestec()->format('Y-m-d') ?></td>
                            <td>
                                <?php if ($p->estaVencut()): ?>
                                    <span class="etiqueta etiqueta-perill">Vençut (+<?= $p->calcularDiesRetard() ?> dies)</span>
                                <?php else: ?>
                                    <span class="etiqueta etiqueta-correcte">Actiu (<?= $p->getDiesPendents() ?> dies restants)</span>
                                <?php endif; ?>
                            </td>
                            <td><?= number_format($p->calcularMulta(), 2) ?> €</td>
                            <td>
                                <a class="boto boto-avis" href="index.php?page=retorn&material_id=<?= $m->getId() ?>">Retornar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/peu.php'; ?>
