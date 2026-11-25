<?php
declare(strict_types=1);

use App\Models\Llibre;
use App\Models\Usuari;

$titolPagina = 'Demostració: Serialització';

$usuariOriginal = new Usuari(50, 'Marta Cerdà', 'marta.cerda@mail.com');
$usuariOriginal->afegirPrestec(new Llibre(99, 'Tirant lo Blanc', 'Joanot Martorell', 1490, 800));
$usuariOriginal->afegirNotificacio('Notificació temporal 1: Préstec realitzat');
$usuariOriginal->afegirNotificacio('Notificació temporal 2: Recordatori');

// Serialitzem l'usuari (invoca __sleep() i exclou $notificacions)
$cadenaSerialitzada = serialize($usuariOriginal);

// Deserialitzem l'usuari (invoca __wakeup() i reinicialitza $notificacions = [])
$usuariDeserialitzat = unserialize($cadenaSerialitzada);
$notificacionsDespres = $usuariDeserialitzat->obtenirNotificacions();

require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Serialització d'Objectes (<code>__sleep</code> i <code>__wakeup</code>)</h2>

    <p>Quan es guarda l'usuari a la sessió, <code>__sleep()</code> serialitza totes les propietats excepte <code>$notificacions</code>, i <code>__wakeup()</code> reinicialitza <code>$notificacions</code> com a array buit.</p>

    <h3>1. Resultat de <code>serialize($usuari)</code></h3>
    <pre class="caixa-codi"><?= htmlspecialchars($cadenaSerialitzada) ?></pre>

    <h3>2. Comprovació després de <code>unserialize()</code></h3>
    <ul class="list-group">
        <li class="list-item">
            <span>Propietat <code>$notificacions</code> dins del <code>serialize()</code></span>
            <?php if (strpos($cadenaSerialitzada, 'notificacions') === false): ?>
                <span class="etiqueta etiqueta-correcte">No s'hi guarda (Exclosa per __sleep)</span>
            <?php else: ?>
                <span class="etiqueta etiqueta-perill">Guardada</span>
            <?php endif; ?>
        </li>
        <li class="list-item">
            <span>Usuari reconstruït</span>
            <code><?= htmlspecialchars((string) $usuariDeserialitzat) ?></code>
        </li>
        <li class="list-item">
            <span>Valor de <code>$notificacions</code> després de <code>__wakeup()</code></span>
            <code><?= htmlspecialchars((string) json_encode($notificacionsDespres)) ?> (<?= count($notificacionsDespres) ?> elements)</code>
        </li>
    </ul>
</div>

<?php require __DIR__ . '/peu.php'; ?>
