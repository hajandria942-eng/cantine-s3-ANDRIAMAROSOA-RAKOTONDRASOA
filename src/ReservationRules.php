<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class ReservationRules
{

    public static function respectPrepareDeuxJours(DateTime $dateJour, DateTime $dateDebut): bool
    {
        $ecart = (int) $dateJour->diff($dateDebut)->format('%r%a');

        return $ecart >= 2;
    }

    public static function disponibiliteDisponible(
        PDO $pdo,
        DateTime $dateDebut,
        DateTime $dateFin,
        int $couverts
    ): bool {
        $jour = clone $dateDebut;

        $stmt = $pdo->prepare(
            'SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = :statut
               AND date_debut <= :jour
               AND date_fin >= :jour'
        );

        while ($jour <= $dateFin) {
            $texteJour = $jour->format('Y-m-d');
            $stmt->execute([
                ':statut' => 'confirmee',
                ':jour' => $texteJour,
            ]);

            $dejaReserves = (int) $stmt->fetchColumn();
            if ($dejaReserves + $couverts > 120) {
                return false;
            }

            $jour->modify('+1 day');
        }

        return true;
    }

    /**
     * Calcule le montant R5, R6 et R7 en Ariary entiers.
     */
    public static function calculerMontant(
        int $couverts,
        int $nombreJours,
        int $prixCouvert,
        int $ecart
    ): int {
        $repas = $couverts * $nombreJours;
        $montant = $repas * $prixCouvert;

        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant, 10);
        }

        if ($repas >= 100) {
            $montant -= intdiv($montant, 10);
        }

        $reste = $montant % 100;
        if ($reste !== 0) {
            $montant += 100 - $reste;
        }

        return $montant;
    }
}
