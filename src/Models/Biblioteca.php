<?php
declare(strict_types=1);

namespace App\Models;

use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoPrestatException;
use App\Exceptions\MaterialNoTrobatException;
use App\Exceptions\UsuariNoTrobatException;
use App\Interfaces\Reservable;
use BadMethodCallException;
use DateTime;

// Classe principal que centralitza la gestió de materials, usuaris, préstecs, reserves i estadístiques
class Biblioteca
{
    private array $materials = []; // Guardem els materials indexats pel seu ID
    private array $usuaris = []; // Guardem els usuaris indexats pel seu ID
    private array $prestecs = []; // Historial amb tots els préstecs (tant actius com retornats)

    public function __construct(
        private string $nom
    ) {
    }

    public function afegirMaterial(Material $material): void
    {
        $this->materials[$material->getId()] = $material;
    }

    // Esborra un material pel seu ID o retorna false si no existeix
    public function eliminarMaterial(int $id): bool
    {
        if (!isset($this->materials[$id])) {
            return false;
        }
        unset($this->materials[$id]);
        return true;
    }

    public function cercarPerId(int $id): ?Material
    {
        return $this->materials[$id] ?? null;
    }

    // Filtra els materials que continguin el text al títol sense distingir majúscules
    public function cercarPerTitol(string $titol): array
    {
        return array_values(array_filter(
            $this->materials,
            fn(Material $m): bool => stripos($m->getTitol(), $titol) !== false
        ));
    }

    // Filtra els materials que continguin el text a l'autor sense distingir majúscules
    public function cercarPerAutor(string $autor): array
    {
        return array_values(array_filter(
            $this->materials,
            fn(Material $m): bool => stripos($m->getAutor(), $autor) !== false
        ));
    }

    public function llistarDisponibles(): array
    {
        return array_values(array_filter(
            $this->materials,
            fn(Material $m): bool => $m->isDisponible()
        ));
    }

    public function llistarPrestats(): array
    {
        return array_values(array_filter(
            $this->materials,
            fn(Material $m): bool => !$m->isDisponible()
        ));
    }

    // Retorna només els materials que coincideixin amb el tipus indicat (Llibre, Revista o DVD)
    public function llistarPerTipus(string $tipus): array
    {
        return array_values(array_filter(
            $this->materials,
            fn(Material $m): bool => strcasecmp($m->getTipus(), $tipus) === 0
        ));
    }

    public function llistarPrestecsActius(): array
    {
        return array_values(array_filter(
            $this->prestecs,
            fn(Prestec $p): bool => $p->estaActiu()
        ));
    }

    // Comprova amb instanceof quins materials implementen Reservable i tenen una reserva activa
    public function llistarReserves(): array
    {
        return array_values(array_filter(
            $this->materials,
            fn(Material $m): bool => ($m instanceof Reservable) && $m->estaReservat()
        ));
    }

    public function llistarPrestecsUsuari(int $usuariId): array
    {
        return array_values(array_filter(
            $this->prestecs,
            fn(Prestec $p): bool => $p->getUsuari()->id === $usuariId
        ));
    }

    public function afegirUsuari(Usuari $usuari): void
    {
        $this->usuaris[$usuari->id] = $usuari;
    }

    // Union type: si rep un int cerca directament per ID, i si rep un string cerca pel nom
    public function cercarUsuari(int|string $identificador): ?Usuari
    {
        if (is_int($identificador)) {
            return $this->usuaris[$identificador] ?? null;
        }

        foreach ($this->usuaris as $usuari) {
            if (strcasecmp($usuari->nom, $identificador) === 0 || stripos($usuari->nom, $identificador) !== false) {
                return $usuari;
            }
        }

        return null;
    }

    // Valida que el material i l'usuari existeixin i que estigui disponible abans de crear el préstec
    public function prestarMaterial(int $materialId, int $usuariId, ?DateTime $dataPrestec = null): Prestec
    {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID {$materialId}");
        }

        $usuari = $this->cercarUsuari($usuariId);
        if ($usuari === null) {
            throw new UsuariNoTrobatException("No existeix cap usuari amb ID {$usuariId}");
        }

        if (!$material->isDisponible()) {
            throw new MaterialNoDisponibleException($materialId, "El material ja està prestat");
        }

        if ($material instanceof Reservable && $material->estaReservat()) {
            if ($material->getUsuariReserva() !== $usuari->nom) {
                throw new MaterialNoDisponibleException(
                    $materialId,
                    "El material està reservat per l'usuari {$material->getUsuariReserva()}"
                );
            }
            // Si el tenia reservat el mateix usuari, cancel·lem la reserva i li prestem
            $material->cancelarReserva();
        }

        $material->prestar();
        $prestec = new Prestec($material, $usuari, 14, $dataPrestec);
        $this->prestecs[] = $prestec;
        $usuari->afegirPrestec($material);
        $usuari->afegirNotificacio("Préstec realitzat: {$material->getTitol()}");

        return $prestec;
    }

    // Busca el préstec actiu del material, el tanca, actualitza l'usuari i retorna la multa
    public function retornarMaterial(int $materialId): float
    {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID {$materialId}");
        }

        $prestecActiu = null;
        foreach ($this->prestecs as $prestec) {
            if ($prestec->estaActiu() && $prestec->getMaterial()->getId() === $materialId) {
                $prestecActiu = $prestec;
                break;
            }
        }

        if ($prestecActiu === null || $material->isDisponible()) {
            throw new MaterialNoPrestatException("El material amb ID {$materialId} no estava prestat");
        }

        $prestecActiu->retornar();
        $multa = $prestecActiu->calcularMulta();

        $material->retornar();
        $usuari = $prestecActiu->getUsuari();
        $usuari->eliminarPrestec($materialId);
        $usuari->afegirNotificacio("Retorn registrat: {$material->getTitol()}");

        return $multa;
    }

    // Reserva un material per a un usuari comprovant abans que implementi Reservable i no estigui ja reservat
    public function reservarMaterial(int $materialId, int $usuariId): bool
    {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID {$materialId}");
        }

        $usuari = $this->cercarUsuari($usuariId);
        if ($usuari === null) {
            throw new UsuariNoTrobatException("No existeix cap usuari amb ID {$usuariId}");
        }

        if (!($material instanceof Reservable)) {
            throw new MaterialNoDisponibleException($materialId, "Les revistes no es poden reservar");
        }

        if ($material->estaReservat()) {
            throw new MaterialNoDisponibleException(
                $materialId,
                "El material ja està reservat per {$material->getUsuariReserva()}"
            );
        }

        $reservat = $material->reservar($usuari->nom);
        if ($reservat) {
            $usuari->afegirNotificacio("Reserva realitzada: {$material->getTitol()}");
        }

        return $reservat;
    }

    // Mètode màgic que resol getters dinàmics amb match o llança BadMethodCallException si no existeix
    public function __call(string $nomMetode, array $arguments): mixed
    {
        return match ($nomMetode) {
            'getLlibres' => $this->llistarPerTipus('Llibre'),
            'getRevistes' => $this->llistarPerTipus('Revista'),
            'getDVDs' => $this->llistarPerTipus('DVD'),
            'getMaterials' => $this->materials,
            'getUsuaris' => $this->usuaris,
            'getNom' => $this->nom,
            default => throw new BadMethodCallException("El mètode {$nomMetode}() no existeix a Biblioteca"),
        };
    }

    // Calcula el recompte general del catàleg i suma les multes dels préstecs actius vençuts
    public function obtenirEstadistiques(): array
    {
        $multesPendents = 0.0;
        foreach ($this->llistarPrestecsActius() as $prestec) {
            $multesPendents += $prestec->calcularMulta();
        }

        return [
            'total' => count($this->materials),
            'disponibles' => count($this->llistarDisponibles()),
            'prestats' => count($this->llistarPrestats()),
            'reservats' => count($this->llistarReserves()),
            'perTipus' => [
                'Llibre' => count($this->llistarPerTipus('Llibre')),
                'Revista' => count($this->llistarPerTipus('Revista')),
                'DVD' => count($this->llistarPerTipus('DVD')),
            ],
            'multesPendents' => round($multesPendents, 2),
        ];
    }
}
