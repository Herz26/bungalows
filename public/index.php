<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Annulation;
use Bungalows\Disponibilite;
use Bungalows\Reservation;
use Bungalows\Tarification;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        // La saisie reste brute jusqu'à ce que Validation vérifie son format entier.
        'adultes' => (string) $d->adultes,
        // Garder le texte brut : la validation doit pouvoir refuser « -1 » ou « 2x ».
        'enfants' => (string) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $s = demande();
    $db = Base::ouvrir();
    $q = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $q->execute([$s['id_bungalow']]);
    $b = $q->fetch();
    $erreurs = $b ? Validation::controler($s, jourDuFormulaire(), $b) : ['Bungalow inconnu.'];
    $valideDates = Bungalows\Dates::lire($s['arrivee']) !== null && Bungalows\Dates::lire($s['depart']) !== null
        && $s['arrivee'] >= jourDuFormulaire() && $s['depart'] > $s['arrivee'];
    if ($b && !$erreurs && $valideDates && !Disponibilite::estLibre($db, $s['id_bungalow'], $s['arrivee'], $s['depart'])) {
        $erreurs[] = 'Bungalow indisponible sur au moins une nuit.';
    }
    if ($b && !$erreurs && $valideDates) {
        $minimal = Tarification::dureeMinimal($s['arrivee'], $s['depart']);
        $nombreNuits = count(Bungalows\Dates::nuits($s['arrivee'], $s['depart']));
        if ($nombreNuits < $minimal) {
            $erreurs[] = 'Séjour trop court : ' . $minimal . ' nuits minimum.';
        }
    }
    if ($b && !$erreurs) {
        $devis = Tarification::devis($db, $s, $b, jourDuFormulaire());
        page([
            'saisie' => $s,
            'resultat' => [
                'erreurs' => [],
                'lignes' => $devis['lignes'],
                'detail' => $devis['detail'],
                'reservable' => true,
            ],
        ]);
        return;
    }
    page(['saisie' => $s, 'resultat' => ['erreurs' => $erreurs,
        'lignes' => $erreurs ? [] : [['Résultat', 'Demande acceptable']], 'reservable' => false]]);
});

Flight::route('POST /reserver', function (): void {
    $s = demande();
    $resultat = Reservation::enregistrer(Base::ouvrir(), $s, jourDuFormulaire());
    if (!$resultat['ok']) {
        page(['saisie' => $s, 'message' => ['type' => 'erreur', 'texte' => implode(' ', $resultat['erreurs'])]]);
        return;
    }

    page([
        'saisie' => $s,
        'message' => ['type' => 'ok', 'texte' => 'Réservation n°' . $resultat['id'] . ' enregistrée.'],
        'resultat' => ['erreurs' => [], 'lignes' => $resultat['devis']['lignes']],
    ]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $db = Base::ouvrir();
    $resultat = Annulation::annuler($db, (int) $id, jourDuFormulaire());
    if (!$resultat['ok']) {
        page(['message' => ['type' => 'erreur', 'texte' => $resultat['erreur']]]);
        return;
    }

    page([
        'message' => ['type' => 'ok', 'texte' => 'Annulation enregistrée.'],
        'resultat' => [
            'erreurs' => [],
            'lignes' => [
                ['Pénalité (' . $resultat['pourcentage'] . ' %)', $resultat['penalite']],
                ['Remboursement', $resultat['remboursement']],
                ['Reste dû', $resultat['reste_du']],
            ],
        ],
    ]);
});

Flight::start();
