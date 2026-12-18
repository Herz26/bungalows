<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

/** Démonstration R15 sur une base temporaire, sans toucher à data/bungalows.sqlite. */
$tempDir = realpath(sys_get_temp_dir());
$dbPath = tempnam(sys_get_temp_dir(), 'r15-');
if ($tempDir === false || $dbPath === false || realpath(dirname($dbPath)) !== $tempDir
    || !str_starts_with(basename($dbPath), 'r15')) {
    throw new RuntimeException('Impossible de créer une base temporaire isolée.');
}
unlink($dbPath);

try {
    $ouvrir = static function () use ($dbPath): PDO {
        $db = new PDO('sqlite:' . $dbPath);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec('PRAGMA foreign_keys = ON');
        $db->exec('PRAGMA busy_timeout = 0');
        return $db;
    };
    $a = $ouvrir();
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    if ($schema === false) throw new RuntimeException('Impossible de lire schema.sql.');
    $a->exec($schema);
    $a->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Ylang', 2, 120000)");
    $b = $ouvrir();

    $demande = [
        'id_bungalow' => 1,
        'nom_client' => 'Test R15',
        'email' => 'test@example.mg',
        'arrivee' => '2027-03-10',
        'depart' => '2027-03-13',
        'adultes' => '2',
        'enfants' => '0',
    ];
    $jour = '2027-03-01';

    $libre = static function (PDO $db) use ($demande): bool {
        return Disponibilite::estLibre(
            $db,
            $demande['id_bungalow'],
            $demande['arrivee'],
            $demande['depart']
        );
    };
    $insererSansVerrou = static function (PDO $db) use ($demande, $jour): void {
        $q = $db->prepare(
            "INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
             VALUES
                (:bungalow, :nom, :email, :arrivee, :depart, :adultes, :enfants, 'CONFIRMEE', 1, 0, 0, :jour)"
        );
        $q->execute([
            ':bungalow' => $demande['id_bungalow'],
            ':nom' => $demande['nom_client'],
            ':email' => $demande['email'],
            ':arrivee' => $demande['arrivee'],
            ':depart' => $demande['depart'],
            ':adultes' => $demande['adultes'],
            ':enfants' => $demande['enfants'],
            ':jour' => $jour,
        ]);
    };
    $verifier = static function (bool $ok, string $message): void {
        if (!$ok) throw new RuntimeException($message);
        echo "OK : $message\n";
    };

    // Sans verrou, les deux connexions vérifient avant la première insertion.
    $libreA = $libre($a);
    $libreB = $libre($b);
    $verifier($libreA && $libreB, 'sans verrou, les deux connexions constatent la disponibilité');
    $insererSansVerrou($a);
    $insererSansVerrou($b);
    $verifier((int) $a->query('SELECT COUNT(*) FROM reservation')->fetchColumn() === 2,
        'sans verrou, les deux insertions chevauchantes réussissent');

    // Avec BEGIN IMMEDIATE, la méthode de réservation ne passe pas pendant le verrou de A.
    $a->exec('DELETE FROM reservation');
    $a->exec('BEGIN IMMEDIATE');
    $verifier($libre($a), 'A vérifie la disponibilité après BEGIN IMMEDIATE');
    $secondePendantVerrou = Reservation::enregistrer($b, $demande, $jour);
    $verifier(
        !$secondePendantVerrou['ok']
            && in_array('Une autre réservation est en cours. Réessayez.', $secondePendantVerrou['erreurs'], true)
            && !$b->inTransaction(),
        'la méthode de réservation refuse la seconde demande pendant le verrou de A'
    );
    $insererSansVerrou($a);
    $a->exec('COMMIT');

    $secondeApresCommit = Reservation::enregistrer($b, $demande, $jour);
    $verifier(
        !$secondeApresCommit['ok']
            && in_array('Bungalow indisponible sur au moins une nuit.', $secondeApresCommit['erreurs'], true),
        'après le commit de A, la méthode revérifie et refuse le chevauchement'
    );
    $verifier((int) $a->query('SELECT COUNT(*) FROM reservation')->fetchColumn() === 1,
        'la seconde réservation n’a pas été insérée');
} finally {
    // Ne supprimer que le fichier aléatoire créé ci-dessus et ses éventuels fichiers SQLite associés.
    $a = null;
    $b = null;
    unset($ouvrir, $libre, $inserer, $verifier);
    gc_collect_cycles();
    $baseDir = realpath(dirname($dbPath));
    if ($baseDir !== false && $baseDir === $tempDir && str_starts_with(basename($dbPath), 'r15')) {
        foreach ([$dbPath, $dbPath . '-journal', $dbPath . '-wal', $dbPath . '-shm'] as $fichier) {
            if (is_file($fichier)) unlink($fichier);
        }
    }
}
