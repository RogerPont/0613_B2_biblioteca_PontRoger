<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

// Excepció que es llança quan un material ja està prestat, reservat per un altre o no es pot reservar
class MaterialNoDisponibleException extends Exception
{
    private int $materialId;

    // Guarda l'ID del material afectat i passa el missatge al constructor d'Exception
    public function __construct(int $materialId, string $message = "Material no disponible")
    {
        $this->materialId = $materialId;
        parent::__construct($message);
    }

    public function getMaterialId(): int
    {
        return $this->materialId;
    }

    // Format personalitzat del missatge d'error incloent l'ID del material
    public function __toString(): string
    {
        return "Error: el material amb ID {$this->materialId} no està disponible. {$this->getMessage()}";
    }
}
