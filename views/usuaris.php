<?php
declare(strict_types=1);

$usuaris = $biblioteca->getUsuaris();
$titolPagina = 'Llistat d\'Usuaris';

require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Usuaris Registrats (<?= count($usuaris) ?>)</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Data de Registre</th>
                <th>Préstecs Actius</th>
                <th>Sortida <code>__toString()</code></th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuaris as $usuari): ?>
                <tr>
                    <td><code>#<?= $usuari->id ?></code></td>
                    <td><a href="index.php?page=usuari&id=<?= $usuari->id ?>"><?= htmlspecialchars($usuari->nom) ?></a></td>
                    <td><?= htmlspecialchars($usuari->email) ?></td>
                    <td><?= $usuari->dataRegistre->format('Y-m-d') ?></td>
                    <td><span class="etiqueta etiqueta-info"><?= $usuari->getNumeroMaterialsPrestats() ?> actius</span></td>
                    <td><code><?= htmlspecialchars((string) $usuari) ?></code></td>
                    <td>
                        <a class="boto boto-primari" href="index.php?page=usuari&id=<?= $usuari->id ?>">Perfil</a>
                        <a class="boto boto-contorn" href="index.php?page=usuari&id=<?= $usuari->id ?>&action=prestecs">Historial de préstecs</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/peu.php'; ?>
