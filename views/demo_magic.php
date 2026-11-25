<?php
declare(strict_types=1);

use App\Models\Usuari;

$titolPagina = 'Demostració: Mètodes Màgics';

$primerMaterial = $biblioteca->cercarPerId(1);
$usuariDemo = new Usuari(99, 'Usuari Prova', 'prova.inicial@mail.com');

// Provem un __set vàlid (email)
$emailAbans = $usuariDemo->email;
$usuariDemo->email = 'prova.modificada@mail.com';
$emailDespres = $usuariDemo->email;

// Provem un __set NO permès (nom)
$errorSetNoPermes = null;
try {
    $usuariDemo->nom = 'Nou Nom No Permes';
} catch (\LogicException $e) {
    $errorSetNoPermes = get_class($e) . ': ' . $e->getMessage();
}

// Provem un __call inexistent a Biblioteca
$errorCallInexistent = null;
try {
    $biblioteca->metodeInexistent();
} catch (\BadMethodCallException $e) {
    $errorCallInexistent = get_class($e) . ': ' . $e->getMessage();
}

require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Mètodes Màgics (<code>__toString</code>, <code>__call</code>, <code>__get</code>, <code>__set</code>)</h2>

    <h3>1. Representació en text amb <code>__toString()</code></h3>
    <ul class="list-group">
        <li class="list-item"><span>Objecte <code>Material</code></span> <code><?= htmlspecialchars((string) $primerMaterial) ?></code></li>
        <li class="list-item"><span>Objecte <code>Usuari</code></span> <code><?= htmlspecialchars((string) $biblioteca->cercarUsuari(1)) ?></code></li>
    </ul>

    <h3>2. Crides dinàmiques amb <code>__call()</code> a <code>Biblioteca</code></h3>
    <ul class="list-group">
        <li class="list-item"><span><code>$biblioteca->getNom()</code></span> <strong><?= htmlspecialchars((string) $biblioteca->getNom()) ?></strong></li>
        <li class="list-item"><span><code>count($biblioteca->getLlibres())</code></span> <span><?= count($biblioteca->getLlibres()) ?> llibres</span></li>
        <li class="list-item"><span><code>count($biblioteca->getRevistes())</code></span> <span><?= count($biblioteca->getRevistes()) ?> revistes</span></li>
        <li class="list-item"><span><code>count($biblioteca->getDVDs())</code></span> <span><?= count($biblioteca->getDVDs()) ?> DVDs</span></li>
        <li class="list-item"><span><code>count($biblioteca->getMaterials())</code></span> <span><?= count($biblioteca->getMaterials()) ?> materials</span></li>
        <li class="list-item"><span><code>count($biblioteca->getUsuaris())</code></span> <span><?= count($biblioteca->getUsuaris()) ?> usuaris</span></li>
        <li class="list-item">
            <span>Mètode inexistent <code>$biblioteca->metodeInexistent()</code></span>
            <span class="etiqueta etiqueta-perill"><?= htmlspecialchars((string) $errorCallInexistent) ?></span>
        </li>
    </ul>

    <h3>3. Lectura i escriptura amb <code>__get()</code> i <code>__set()</code> a <code>Usuari</code></h3>
    <ul class="list-group">
        <li class="list-item"><span>Lectura <code>$usuari->id</code></span> <code><?= $usuariDemo->id ?></code></li>
        <li class="list-item"><span>Lectura <code>$usuari->nom</code></span> <span><?= htmlspecialchars((string) $usuariDemo->nom) ?></span></li>
        <li class="list-item"><span>Lectura <code>$usuari->dataRegistre</code></span> <code><?= $usuariDemo->dataRegistre->format('Y-m-d H:i:s') ?></code></li>
        <li class="list-item"><span>Propietat inexistent <code>$usuari->telefon</code></span> <code><?= var_export($usuariDemo->telefon, true) ?></code></li>
        <li class="list-item">
            <span>Modificació permesa <code>$usuari->email</code></span>
            <span><code><?= htmlspecialchars((string) $emailAbans) ?></code> &rarr; <code><?= htmlspecialchars((string) $emailDespres) ?></code> <span class="etiqueta etiqueta-correcte">Validat</span></span>
        </li>
        <li class="list-item">
            <span>Modificació no permesa <code>$usuari->nom = '...'</code></span>
            <span class="etiqueta etiqueta-perill"><?= htmlspecialchars((string) $errorSetNoPermes) ?></span>
        </li>
    </ul>
</div>

<?php require __DIR__ . '/peu.php'; ?>
