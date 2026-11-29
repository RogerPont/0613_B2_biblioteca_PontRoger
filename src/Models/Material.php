<?php
declare(strict_types=1);

namespace App\Models;

use App\Traits\Auditoria;

// Classe abstracta base que defineix les propietats i el comportament comú de qualsevol material
abstract class Material
{
    use Auditoria; // Afegim el trait per guardar l'historial d'accions de cada material

    protected bool $disponible = true;

    // Constructor amb promoted properties per inicialitzar les dades bàsiques del material
    public function __construct(
        protected int $id,
        protected string $titol,
        protected string $autor,
        protected int $anyPublicacio,
    ) {
    }

    // Mètodes abstractes que cada classe filla (Llibre, Revista, DVD) ha d'implementar a la seva manera
    abstract public function calcularMulta(int $diesRetard): float;
    abstract public function getTipus(): string;

    // Si el material està lliure, el passa a no disponible i ho apunta a l'auditoria
    public function prestar(): bool
    {
        if ($this->disponible) {
            $this->disponible = false;
            $this->registrarAccio('prestat');
            return true;
        }
        return false;
    }

    // Torna a deixar el material disponible i registra el retorn a l'historial
    public function retornar(): void
    {
        $this->disponible = true;
        $this->registrarAccio('retornat');
    }

    // Mostra un resum del material amb el seu tipus, ID, títol, autor, any i disponibilitat
    public function __toString(): string
    {
        $estat = $this->disponible ? 'Disponible' : 'No disponible';
        return "[{$this->getTipus()}] #{$this->id} - {$this->titol} ({$this->autor}, {$this->anyPublicacio}) - {$estat}";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitol(): string
    {
        return $this->titol;
    }

    public function getAutor(): string
    {
        return $this->autor;
    }

    public function getAnyPublicacio(): int
    {
        return $this->anyPublicacio;
    }

    public function isDisponible(): bool
    {
        return $this->disponible;
    }
}
