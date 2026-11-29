<?php
declare(strict_types=1);

namespace App\Interfaces;

// Interfície que obliga a implementar els mètodes de reserva en els materials que es puguin reservar (Llibre i DVD)
interface Reservable
{
    public function reservar(string $nomUsuari): bool;
    public function cancelarReserva(): bool;
    public function estaReservat(): bool;
    public function getUsuariReserva(): ?string;
}
