<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

// Classe Revista que hereta de Material (no implementa Reservable perquè no es pot reservar)
class Revista extends Material
{
    private int $numeroEdicio;

    // Inicialitza les dades del material pare i valida el número d'edició
    public function __construct(int $id, string $titol, string $autor, int $anyPublicacio, int $numeroEdicio)
    {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setNumeroEdicio($numeroEdicio);
    }

    // Les revistes tenen una multa més reduïda de 0.25 € per dia de retard
    public function calcularMulta(int $diesRetard): float
    {
        return $diesRetard * 0.25;
    }

    public function getTipus(): string
    {
        return 'Revista';
    }

    public function getNumeroEdicio(): int
    {
        return $this->numeroEdicio;
    }

    // Valida que el número d'edició sigui positiu (> 0)
    public function setNumeroEdicio(int $numero): void
    {
        if ($numero <= 0) {
            throw new InvalidArgumentException('El número de edició ha de ser major que 0');
        }
        $this->numeroEdicio = $numero;
    }
}
