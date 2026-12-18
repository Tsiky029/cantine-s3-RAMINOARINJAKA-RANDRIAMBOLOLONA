<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficherAccueil(?string $message, string $type, array $saisie, string $dateJour): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $dateJour,
    ]);
}

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    afficherAccueil(null, 'succes', [], '2026-03-02');
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::route('POST /reserver', function () {
    $data = Flight::request()->data;

    $saisie = [
        'client'     => trim((string) ($data->client ?? '')),
        'menu'       => (string) ($data->menu ?? ''),
        'couverts'   => (string) ($data->couverts ?? ''),
        'date_debut' => (string) ($data->date_debut ?? ''),
        'date_fin'   => (string) ($data->date_fin ?? ''),
    ];
    $dateJour = (string) ($data->date_jour ?? '');

    afficherAccueil(
        'Reçu : ' . implode(' | ', $saisie) . " (jour : $dateJour)",
        'succes',
        $saisie,
        $dateJour
    );
});

Flight::start();
