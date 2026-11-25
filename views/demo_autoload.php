<?php
declare(strict_types=1);

$titolPagina = 'Demostració: Autoload PSR-4';

$classesApp = array_values(array_filter(
    get_declared_classes(),
    fn(string $c): bool => str_starts_with($c, 'App\\')
));

$interficiesApp = array_values(array_filter(
    get_declared_interfaces(),
    fn(string $i): bool => str_starts_with($i, 'App\\')
));

$traitsApp = array_values(array_filter(
    get_declared_traits(),
    fn(string $t): bool => str_starts_with($t, 'App\\')
));

require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Classes Carregades per l'Autoloader PSR-4 (<code>App\</code>)</h2>

    <h3>Classes declarades (<?= count($classesApp) ?>)</h3>
    <ul class="list-group">
        <?php foreach ($classesApp as $classe): ?>
            <li class="list-item"><span>Classe</span> <code><?= htmlspecialchars($classe) ?></code></li>
        <?php endforeach; ?>
    </ul>

    <h3>Interfícies declarades (<?= count($interficiesApp) ?>)</h3>
    <ul class="list-group">
        <?php foreach ($interficiesApp as $interficie): ?>
            <li class="list-item"><span>Interfície</span> <code><?= htmlspecialchars($interficie) ?></code></li>
        <?php endforeach; ?>
    </ul>

    <h3>Traits declarats (<?= count($traitsApp) ?>)</h3>
    <ul class="list-group">
        <?php foreach ($traitsApp as $trait): ?>
            <li class="list-item"><span>Trait</span> <code><?= htmlspecialchars($trait) ?></code></li>
        <?php endforeach; ?>
    </ul>
</div>

<?php require __DIR__ . '/peu.php'; ?>
