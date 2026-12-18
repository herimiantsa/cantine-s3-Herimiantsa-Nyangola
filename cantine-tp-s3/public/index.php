<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

//fonction afficher (manampoi)
function afficher(string $message, string $type, string $dateJour): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
}

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();

    $client = trim($_POST['client'] ?? '');
    $menu = $_POST['menu'] ?? '';
    $couverts = trim($_POST['couverts'] ?? '');
    $dateDebut = trim($_POST['date_debut'] ?? '');
    $dateFin = trim($_POST['date_fin'] ?? '');
    $dateJour = trim($_POST['date_jour'] ?? '');

    // mi verif anleh regle hoe respecter , le fonction r1 dia manampoitra message d'erreur raha diso de null raha marina
       // R1 : renvoie un message d'erreur, ou null si tout est correct.
       $erreur = Validation::r1($pdo, $client, $couverts, $menu);
    if ($erreur !== null) {
        afficher($erreur, 'erreur', $dateJour);
    $debut = Validation::jour($dateDebut);
    $fin = Validation::jour($dateFin);
    $erreur = Validation::r2($debut, $fin);
    if ($erreur !== null) {
        afficher($erreur, 'erreur', $dateJour);
        return;
    }
    }
//insertion anleh ni inserena tao anaty formulaire
    $st = $pdo->prepare(
        "INSERT INTO reservations
         (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?)"
    );
    $st->execute([$client, $menu, (int) $couverts, $dateDebut, $dateFin, $dateJour]);
//manampoitra mess aoa anaty page
    afficher('Réservation enregistrée.', 'succes', $dateJour);
});
Flight::start();
