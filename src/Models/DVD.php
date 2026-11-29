<?php
declare(strict_types=1);

namespace App\Models;

use App\Interfaces\Reservable;
use App\Traits\ReservableTrait;
use InvalidArgumentException;

// Classe DVD que hereta de Material, permet reserves i gestiona la duració en minuts
class DVD extends Material implements Reservable
{
    use ReservableTrait;

    private int $duracio;

    public function __construct(int $id, string $titol, string $autor, int $anyPublicacio, int $duracio)
    {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setDuracio($duracio);
    }

    // Els DVDs tenen la tarifa de multa més alta: 1.00 € per dia de retard
    public function calcularMulta(int $diesRetard): float
    {
        return $diesRetard * 1.00;
    }

    public function getTipus(): string
    {
        return 'DVD';
    }

    public function getDuracio(): int
    {
        return $this->duracio;
    }

    // Converteix els minuts totals a format d'hores i minuts (ex: 150 -> "2h 30min")
    public function getDuracioFormatada(): string
    {
        $hores = intdiv($this->duracio, 60);
        $minuts = $this->duracio % 60;
        return "{$hores}h {$minuts}min";
    }

    // Valida que la duració en minuts sigui major que 0
    public function setDuracio(int $minuts): void
    {
        if ($minuts <= 0) {
            throw new InvalidArgumentException('El número de Duració ha de ser major que 0');
        }
        $this->duracio = $minuts;
    }
}
