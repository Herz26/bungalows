<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;
use Throwable;

final class Reservation
{
    /** @return array{ok: bool, erreurs?: list<string>, id?: int, devis?: array} */
    public static function enregistrer(PDO $db, array $demande, string $jour): array
    {
        $transactionOuverte = false;

        try {
            try {
                $db->exec('BEGIN IMMEDIATE');
                $transactionOuverte = true;
            } catch (PDOException $e) {
                if (self::estVerrouillee($e)) {
                    return ['ok' => false, 'erreurs' => ['Une autre réservation est en cours. Réessayez.']];
                }
                throw $e;
            }

            if (Dates::lire($jour) === null) {
                return self::refuser($db, ['Date du jour invalide.'], $transactionOuverte);
            }

            $q = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
            $q->execute([':id' => (int) ($demande['id_bungalow'] ?? 0)]);
            $bungalow = $q->fetch();
            if (!$bungalow) {
                return self::refuser($db, ['Bungalow inconnu.'], $transactionOuverte);
            }

            $erreurs = Validation::controler($demande, $jour, $bungalow);
            if ($erreurs) return self::refuser($db, $erreurs, $transactionOuverte);

            $nombreNuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);
            $minimum = Tarification::dureeMinimal($demande['arrivee'], $demande['depart']);
            if ($nombreNuits < $minimum) {
                return self::refuser($db, ['Séjour trop court : ' . $minimum . ' nuits minimum.'], $transactionOuverte);
            }

            if (!Disponibilite::estLibre($db, (int) $bungalow['id'], $demande['arrivee'], $demande['depart'])) {
                return self::refuser($db, ['Bungalow indisponible sur au moins une nuit.'], $transactionOuverte);
            }

            $devis = Tarification::devis($db, $demande, $bungalow, $jour);
            $insert = $db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
                 VALUES
                    (:bungalow, :nom, :email, :arrivee, :depart, :adultes, :enfants, 'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
            );
            $insert->execute([
                ':bungalow' => (int) $bungalow['id'],
                ':nom' => (string) ($demande['nom_client'] ?? ''),
                ':email' => (string) ($demande['email'] ?? ''),
                ':arrivee' => $demande['arrivee'],
                ':depart' => $demande['depart'],
                ':adultes' => (int) $demande['adultes'],
                ':enfants' => (int) $demande['enfants'],
                ':net' => $devis['net'],
                ':taxe' => $devis['taxe'],
                ':verse' => $devis['acompte'],
                ':cree_le' => $jour,
            ]);
            $id = (int) $db->lastInsertId();

            $db->exec('COMMIT');
            $transactionOuverte = false;
            return ['ok' => true, 'id' => $id, 'devis' => $devis];
        } catch (Throwable $e) {
            if ($transactionOuverte) {
                $db->exec('ROLLBACK');
            }
            throw $e;
        }
    }

    private static function estVerrouillee(PDOException $e): bool
    {
        $code = (int) ($e->errorInfo[1] ?? 0);
        if ($code === 5 || $code === 6) return true;

        $message = strtolower($e->getMessage());
        return str_contains($message, 'database is locked')
            || str_contains($message, 'database is busy');
    }

    private static function refuser(PDO $db, array $erreurs, bool &$transactionOuverte): array
    {
        $db->exec('ROLLBACK');
        $transactionOuverte = false;
        return ['ok' => false, 'erreurs' => $erreurs];
    }
}
