<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';
// Ces classes applicatives ne sont pas couvertes par l'autoload Composer actuel,
// qui ne déclare que le namespace Bungalows\.
require_once __DIR__ . '/../app/models/ReservationModel.php';
require_once __DIR__ . '/../app/controllers/ReservationController.php';
require_once __DIR__ . '/../app/controllers/DevisController.php';

use Bungalows\Base;
use app\controllers\DevisController;
use app\controllers\ReservationController;

Flight::map('db', static fn() => Base::ouvrir());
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
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

function demandeChevauche(): void
{
    $d = demande();
    $db = Base::ouvrir();

    $rc = new ReservationController();
    $reservations = $rc -> getReservations();
    $fermetures = [];

    $conflits = $rc -> chevauchement(
        $d['arrivee'],
        $d['depart'],
        $d['id_bungalow'],
        $reservations,
        $fermetures
    );

    if ($conflits !== []) {
        page([
            'saisie' => $d,
            'message' => [
                'type' => 'erreur',
                'texte' => 'Chevauchement détecté : ce bungalow est déjà indisponible sur ces dates.',
            ],
            'resultat' => [
                'erreurs' => ['Au moins une nuit est déjà réservée ou fermée.'],
                'reservable' => false,
            ],
        ]);
        return;
    }

    page([
        'saisie' => $d,
        'message' => [
            'type' => 'ok',
            'texte' => 'Dates disponibles.',
        ],
        'resultat' => [
            'lignes' => [
                ['Arrivée', $d['arrivee']],
                ['Départ', $d['depart']],
            ],
            'reservable' => true,
        ],
    ]);
}

Flight::route('GET /', fn() => page());
Flight::route('POST /devis', fn() => demandeChevauche());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
Flight::route('POST /devis', [DevisController::class, 'create']);

//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
