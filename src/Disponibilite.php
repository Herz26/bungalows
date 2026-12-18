<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public static function estLibre(PDO $db, int $bungalow, string $arrivee, string $depart, ?int $ignorerReservation = null): bool
    {
        $sql = "SELECT COUNT(*) FROM (
            SELECT 1 FROM reservation
            WHERE id_bungalow = :br AND statut = 'CONFIRMEE'
              AND arrivee < :rd AND depart > :ra
              AND (:ignore_id IS NULL OR id <> :ignore_id)
            UNION ALL
            SELECT 1 FROM fermeture
            WHERE id_bungalow = :bf AND debut < :fd AND fin > :fa
        )";
        $q = $db->prepare($sql);
        $q->execute([':br' => $bungalow, ':rd' => $depart, ':ra' => $arrivee,
            ':ignore_id' => $ignorerReservation, ':bf' => $bungalow,
            ':fd' => $depart, ':fa' => $arrivee]);
        return (int) $q->fetchColumn() === 0;
    }
}
