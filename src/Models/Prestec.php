<?php
declare(strict_types=1);

namespace App\Models;

// Classe Prestec que relaciona un material prestat amb un usuari i controla les dates i multes
class Prestec
{
    private \DateTime $dataPrestec;
    private ?\DateTime $dataRetorn = null; // Es queda en null mentre el préstec encara està actiu

    // Si no li passem dataPrestec, agafa la data d'avui per defecte
    public function __construct(
        private Material $material,
        private Usuari $usuari,
        private int $diesLimitPrestec = 14,
        ?\DateTime $dataPrestec = null
    ) {
        $this->dataPrestec = $dataPrestec ?? new \DateTime();
    }

    // Tanca el préstec guardant la data i hora actuals com a data de retorn
    public function retornar(): void
    {
        $this->dataRetorn = new \DateTime();
    }

    // Si encara no té data de retorn vol dir que el préstec segueix actiu
    public function estaActiu(): bool
    {
        return $this->dataRetorn === null;
    }

    // Si els dies pendents són negatius, els passa a positiu per saber quants dies porta de retard
    public function calcularDiesRetard(): int
    {
        $diesPendents = $this->getDiesPendents();
        return $diesPendents < 0 ? abs($diesPendents) : 0;
    }

    // Calcula la multa segons el tipus de material si hi ha dies de retard
    public function calcularMulta(): float
    {
        $diesRetard = $this->calcularDiesRetard();
        if ($diesRetard <= 0) {
            return 0.0;
        }
        return $this->material->calcularMulta($diesRetard);
    }

    public function estaVencut(): bool
    {
        return $this->getDiesPendents() < 0;
    }

    // Resta els dies que han passat des del préstec respecte al límit (dóna negatiu si està vençut)
    public function getDiesPendents(): int
    {
        $dataReferencia = $this->dataRetorn ?? new \DateTime();
        $diferencia = $this->dataPrestec->diff($dataReferencia);
        $diesTranscorreguts = $diferencia->invert ? 0 : (int) $diferencia->days;

        return $this->diesLimitPrestec - $diesTranscorreguts;
    }

    public function getMaterial(): Material
    {
        return $this->material;
    }

    public function getUsuari(): Usuari
    {
        return $this->usuari;
    }

    public function getDataPrestec(): \DateTime
    {
        return $this->dataPrestec;
    }

    public function getDataRetorn(): ?\DateTime
    {
        return $this->dataRetorn;
    }

    public function getDiesLimitPrestec(): int
    {
        return $this->diesLimitPrestec;
    }
}
