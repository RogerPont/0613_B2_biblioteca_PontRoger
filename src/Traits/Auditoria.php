<?php
declare(strict_types=1);

namespace App\Traits;

// Trait per guardar i consultar l'historial d'accions que es fan sobre cada material
trait Auditoria
{
    private array $historial = [];

    // Afegeix una nova entrada a l'historial amb la data actual, l'acció i els detalls opcionals
    public function registrarAccio(string $accio, string $detalls = ''): void
    {
        $this->historial[] = [
            'data' => date('Y-m-d H:i:s'),
            'accio' => $accio,
            'detalls' => $detalls,
        ];
    }

    public function obtenirHistorial(): array
    {
        return $this->historial;
    }

    // Retorna l'últim moviment registrat a l'array o null si encara està buit
    public function obtenirUltimaAccio(): ?array
    {
        if (empty($this->historial)) {
            return null;
        }
        return $this->historial[count($this->historial) - 1];
    }

    // Buida tot l'historial d'accions del material
    public function netejarHistorial(): void
    {
        $this->historial = [];
    }
}
