<?php
declare(strict_types=1);

use App\Data\DataGenerator;
use App\Exceptions\EmailInvalidException;
use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoPrestatException;
use App\Exceptions\MaterialNoTrobatException;
use App\Exceptions\UsuariNoTrobatException;
use App\Models\Usuari;

$titolPagina = 'Demostració: Excepcions';

$biblioDemo = DataGenerator::crear();
$resultats = [];

// 1. MaterialNoTrobatException
try {
    $biblioDemo->prestarMaterial(999, 1);
} catch (MaterialNoTrobatException $e) {
    $resultats[] = [
        'excepcio' => 'MaterialNoTrobatException',
        'accio'    => '$biblioteca->prestarMaterial(999, 1)',
        'missatge' => $e->getMessage(),
    ];
}

// 2. MaterialNoDisponibleException (incloent-hi __toString() i getMaterialId())
try {
    $biblioDemo->reservarMaterial(5, 1); // ID 5 és una Revista -> no es pot reservar
} catch (MaterialNoDisponibleException $e) {
    $resultats[] = [
        'excepcio' => 'MaterialNoDisponibleException',
        'accio'    => '$biblioteca->reservarMaterial(5, 1)',
        'missatge' => (string) $e . " (getMaterialId(): {$e->getMaterialId()})",
    ];
}

// 3. MaterialNoPrestatException
try {
    $biblioDemo->retornarMaterial(3); // ID 3 està disponible (no prestat)
} catch (MaterialNoPrestatException $e) {
    $resultats[] = [
        'excepcio' => 'MaterialNoPrestatException',
        'accio'    => '$biblioteca->retornarMaterial(3)',
        'missatge' => $e->getMessage(),
    ];
}

// 4. UsuariNoTrobatException
try {
    $biblioDemo->prestarMaterial(3, 999);
} catch (UsuariNoTrobatException $e) {
    $resultats[] = [
        'excepcio' => 'UsuariNoTrobatException',
        'accio'    => '$biblioteca->prestarMaterial(3, 999)',
        'missatge' => $e->getMessage(),
    ];
}

// 5. EmailInvalidException
try {
    new Usuari(100, 'Usuari Prova', 'email-invalid');
} catch (EmailInvalidException $e) {
    $resultats[] = [
        'excepcio' => 'EmailInvalidException',
        'accio'    => 'new Usuari(100, "Usuari Prova", "email-invalid")',
        'missatge' => $e->getMessage(),
    ];
}

require __DIR__ . '/capcalera.php';
?>

<div class="bloc">
    <h2>Prova i Captura de les 5 Excepcions Personalitzades</h2>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom Excepció</th>
                <th>Operació</th>
                <th>Missatge Capturat</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resultats as $i => $res): ?>
                <tr>
                    <td><code><?= $i + 1 ?></code></td>
                    <td><span class="etiqueta etiqueta-perill"><?= htmlspecialchars($res['excepcio']) ?></span></td>
                    <td><code><?= htmlspecialchars($res['accio']) ?></code></td>
                    <td><?= htmlspecialchars($res['missatge']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/peu.php'; ?>
