<?php
declare(strict_types=1);

namespace App\Traits;

// Trait amb la lògica dels mètodes de Reservable per no haver de duplicar el codi entre Llibre i DVD
trait ReservableTrait
{
    private ?string $usuariReserva = null; // Guarda el nom de l'usuari que l'ha reservat o null si està lliure

    // Reserva el material si no estava reservat abans i registra l'acció a l'auditoria
    public function reservar(string $nomUsuari): bool
    {
        if ($this->estaReservat()) {
            return false;
        }
        $this->usuariReserva = $nomUsuari;
        $this->registrarAccio('reservat', $nomUsuari);
        return true;
    }

    // Cancel·la la reserva activa deixant l'usuari a null i ho apunta a l'auditoria
    public function cancelarReserva(): bool
    {
        if (!$this->estaReservat()) {
            return false;
        }
        $this->usuariReserva = null;
        $this->registrarAccio('reserva_cancel·lada');
        return true;
    }

    public function estaReservat(): bool
    {
        return $this->usuariReserva !== null;
    }

    public function getUsuariReserva(): ?string
    {
        return $this->usuariReserva;
    }
}
