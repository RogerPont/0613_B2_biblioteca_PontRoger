<?php
declare(strict_types=1);

$estadistiques = $biblioteca->obtenirEstadistiques();
$titolPagina = 'Estadístiques del Sistema';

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
        <h2>Materials per Tipus</h2>
        <div class="stats-grid">
            <?php foreach ($estadistiques['perTipus'] as $tipus => $quantitat): ?>
                <div class="stat-card">
                    <h3><?= htmlspecialchars((string) $tipus) ?></h3>
                    <span class="number"><?= $quantitat ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <ul class="list-group">
            <li class="list-item"><span>Total materials</span> <strong><?= $estadistiques['total'] ?></strong></li>
            <li class="list-item"><span>Llibres (0.50 € / dia)</span>
                <span><?= $estadistiques['perTipus']['Llibre'] ?? 0 ?></span></li>
            <li class="list-item"><span>Revistes (0.25 € / dia)</span>
                <span><?= $estadistiques['perTipus']['Revista'] ?? 0 ?></span></li>
            <li class="list-item"><span>DVDs (1.00 € / dia)</span>
                <span><?= $estadistiques['perTipus']['DVD'] ?? 0 ?></span></li>
            <li class="list-item"><span>Usuaris registrats</span> <span><?= count($biblioteca->getUsuaris()) ?></span>
            </li>
            <li class="list-item"><span>Multes pendents</span>
                <strong><?= number_format((float) $estadistiques['multesPendents'], 2) ?> €</strong></li>
        </ul>
    </div>

    <div class="bloc">
        <h2>Array Retornat per <code>obtenirEstadistiques()</code></h2>
        <pre class="caixa-codi"><?= htmlspecialchars(print_r($estadistiques, true)) ?></pre>
    </div>
</div>

<?php require __DIR__ . '/peu.php'; ?>