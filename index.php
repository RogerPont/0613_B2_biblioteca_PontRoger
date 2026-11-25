<?php
declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php'; // Sempre ABANS de session_start()

use App\Data\DataGenerator;
use App\Exceptions\MaterialNoDisponibleException;

session_start();

$page = $_GET['page'] ?? 'inici';

// Reiniciar les dades de la sessió
if ($page === 'reset') {
    session_destroy();
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['biblioteca'])) {
    $_SESSION['biblioteca'] = DataGenerator::crear();
}

$biblioteca = $_SESSION['biblioteca'];

try {
    $vista = match ($page) {
        'inici'              => __DIR__ . '/views/inici.php',
        'materials'          => __DIR__ . '/views/materials.php',
        'material'           => __DIR__ . '/views/material.php',
        'usuaris'            => __DIR__ . '/views/usuaris.php',
        'usuari'             => __DIR__ . '/views/usuari.php',
        'prestecs'           => __DIR__ . '/views/prestecs.php',
        'prestec'            => __DIR__ . '/views/prestec.php',
        'retorn'             => __DIR__ . '/views/retorn.php',
        'reserves'           => __DIR__ . '/views/reserves.php',
        'reserva'            => __DIR__ . '/views/reserva.php',
        'estadistiques'      => __DIR__ . '/views/estadistiques.php',
        'auditoria'          => __DIR__ . '/views/auditoria.php',
        'demo_magic'         => __DIR__ . '/views/demo_magic.php',
        'demo_serialization' => __DIR__ . '/views/demo_serialization.php',
        'demo_exceptions'    => __DIR__ . '/views/demo_exceptions.php',
        'demo_autoload'      => __DIR__ . '/views/demo_autoload.php',
        default              => __DIR__ . '/views/404.php',
    };

    require $vista;
} catch (MaterialNoDisponibleException $e) {
    $error = (string) $e; // Usa el __toString() personalitzat
    require __DIR__ . '/views/error.php';
} catch (Exception $e) {
    $error = $e->getMessage();
    require __DIR__ . '/views/error.php';
}
