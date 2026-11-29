<?php
declare(strict_types=1);

namespace App\Models;

use App\Interfaces\Reservable;
use App\Traits\ReservableTrait;
use InvalidArgumentException;

// Classe Llibre que hereta de Material i permet fer reserves mitjançant la interfície Reservable
class Llibre extends Material implements Reservable
{
    use ReservableTrait; // Reutilitzem els mètodes de reserva per no duplicar codi amb DVD

    private int $numeroPagines;

    // Crida al constructor pare i valida el número de pàgines amb el setter
    public function __construct(int $id, string $titol, string $autor, int $anyPublicacio, int $numeroPagines)
    {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setNumeroPagines($numeroPagines);
    }

    // En els llibres la multa per retard és de 0.50 € per cada dia
    public function calcularMulta(int $diesRetard): float
    {
        return $diesRetard * 0.50;
    }

    public function getTipus(): string
    {
        return 'Llibre';
    }

    public function getNumeroPagines(): int
    {
        return $this->numeroPagines;
    }

    // Comprova que les pàgines siguin més grans que 0 abans de guardar-les
    public function setNumeroPagines(int $pagines): void
    {
        if ($pagines <= 0) {
            throw new InvalidArgumentException('El número de pàgines ha de ser major que 0');
        }
        $this->numeroPagines = $pagines;
    }
}
