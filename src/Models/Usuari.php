<?php
declare(strict_types=1);

namespace App\Models;

use App\Exceptions\EmailInvalidException;
use DateTime;

// Classe Usuari per gestionar les dades del lector, els seus préstecs actius i les notificacions
class Usuari
{
    private int $id; // Privat per mantenir l'encapsulació i protegir l'identificador
    private string $nom; // Privat perquè no es pugui modificar directament des de fora
    private string $email; // Privat per forçar que qualsevol canvi passi per la validació
    private array $materialsPrestats = []; // Guardem els materials prestats actualment a l'usuari indexats per ID
    private \DateTime $dataRegistre;
    private array $notificacions = []; // Avisos temporals que no es guarden quan es serialitza la sessió

    // Valida l'email abans de crear l'usuari i assigna la data de registre actual
    public function __construct(int $id, string $nom, string $email)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->dataRegistre = new \DateTime();

        if (!$this->validarEmail($email)) {
            throw new EmailInvalidException("Email invàlid");
        }
    }

    // Comprova que el correu tingui un format vàlid amb el filtre natiu de PHP
    private function validarEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    // Mètode màgic per permetre llegir només les propietats autoritzades amb match
    public function __get(string $propietat): mixed
    {
        return match ($propietat) {
            'id' => $this->id,
            'nom' => $this->nom,
            'email' => $this->email,
            'dataRegistre' => $this->dataRegistre,
            default => null,
        };
    }

    // Mètode màgic que només deixa modificar l'email (si és vàlid) i bloqueja la resta amb LogicException
    public function __set(string $propietat, mixed $valor): void
    {
        if ($propietat !== 'email') {
            throw new \LogicException("No es pot modificar la propietat {$propietat}");
        }
        if (!$this->validarEmail((string) $valor)) {
            throw new EmailInvalidException("Email invàlid");
        }
        $this->email = (string) $valor;
    }

    // Quan es guarda l'objecte a la sessió, serialitza tot menys l'array de notificacions
    public function __sleep(): array
    {
        return ['id', 'nom', 'email', 'materialsPrestats', 'dataRegistre'];
    }

    // Quan es recupera l'objecte de la sessió, torna a deixar les notificacions com a array buit
    public function __wakeup(): void
    {
        $this->notificacions = [];
    }

    // Retorna les dades bàsiques de l'usuari i el total de préstecs que té actius en format text
    public function __toString(): string
    {
        $num = count($this->materialsPrestats);
        return "{$this->nom} <{$this->email}> - {$num} préstecs";
    }

    public function afegirPrestec(Material $material): void
    {
        $this->materialsPrestats[$material->getId()] = $material;
    }

    public function eliminarPrestec(int $materialId): void
    {
        unset($this->materialsPrestats[$materialId]);
    }

    public function getMaterialsPrestats(): array
    {
        return $this->materialsPrestats;
    }

    public function getNumeroMaterialsPrestats(): int
    {
        return count($this->materialsPrestats);
    }

    public function afegirNotificacio(string $missatge): void
    {
        $this->notificacions[] = $missatge;
    }

    // Retorna les notificacions pendents i tot seguit buida l'array perquè no es repeteixin
    public function obtenirNotificacions(): array
    {
        $notis = $this->notificacions;
        $this->notificacions = [];
        return $notis;
    }
}
