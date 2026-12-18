<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    /** @return array{ok: bool, erreur?: string, penalite?: int, remboursement?: int, reste_du?: int, pourcentage?: int} */
    public static function annuler(PDO $db, int $id, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ['ok' => false, 'erreur' => 'Date d’annulation invalide.'];
        }

        $q = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $q->execute([':id' => $id]);
        $reservation = $q->fetch();
        if (!$reservation) {
            return ['ok' => false, 'erreur' => 'Réservation inconnue.'];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['ok' => false, 'erreur' => 'Cette réservation est déjà annulée.'];
        }
        if ($dateAnnulation >= $reservation['depart']) {
            return ['ok' => false, 'erreur' => 'Le séjour est terminé : annulation impossible à la date du départ ou après.'];
        }

        $joursAvant = Dates::ecartJours($dateAnnulation, $reservation['arrivee']);
        $hauteSaison = Tarification::estHauteSaison($reservation['arrivee']);
        $pourcentage = self::pourcentage($joursAvant, $hauteSaison);
        $penalite = intdiv((int) $reservation['net'] * $pourcentage + 50, 100);
        $verse = (int) $reservation['verse'];
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        $update = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = :penalite,
                 remboursement = :remboursement, annulee_le = :annulee_le
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $update->execute([
            ':penalite' => $penalite,
            ':remboursement' => $remboursement,
            ':annulee_le' => $dateAnnulation,
            ':id' => $id,
        ]);

        if ($update->rowCount() !== 1) {
            return ['ok' => false, 'erreur' => 'Cette réservation est déjà annulée.'];
        }

        return [
            'ok' => true,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu,
            'pourcentage' => $pourcentage,
        ];
    }

    private static function pourcentage(int $joursAvant, bool $hauteSaison): int
    {
        if ($joursAvant < 0) return 100;
        if ($hauteSaison) {
            if ($joursAvant >= 28) return 0;
            if ($joursAvant >= 14) return 30;
            if ($joursAvant >= 4) return 70;
            return 100;
        }
        if ($joursAvant >= 14) return 0;
        if ($joursAvant >= 7) return 30;
        if ($joursAvant >= 2) return 70;
        return 100;
    }
}
