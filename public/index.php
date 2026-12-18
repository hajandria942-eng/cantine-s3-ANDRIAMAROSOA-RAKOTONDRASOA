<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\ReservationRules;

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

Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();
    $clientSaisi = is_string($donnees['client'] ?? null) ? $donnees['client'] : '';
    $menu = is_string($donnees['menu'] ?? null) ? $donnees['menu'] : '';
    $couvertsSaisis = is_string($donnees['couverts'] ?? null) ? $donnees['couverts'] : '';
    $dateDebut = is_string($donnees['date_debut'] ?? null) ? $donnees['date_debut'] : '';
    $dateFin = is_string($donnees['date_fin'] ?? null) ? $donnees['date_fin'] : '';
    $dateJour = is_string($donnees['date_jour'] ?? null) ? $donnees['date_jour'] : '2026-03-02';
    $client = trim($clientSaisi);
    $couvertsTexte = trim($couvertsSaisis);

    $pdo = Database::connexion();
    $afficher = static function (string $message, string $type, array $saisie) use ($pdo, $dateJour): void {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $message,
            'type' => $type,
            'saisie' => $saisie,
            'dateJour' => $dateJour,
        ]);
    };

    $saisie = [
        'client' => $clientSaisi,
        'menu' => $menu,
        'couverts' => $couvertsSaisis,
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin,
    ];

    if ($client === '' || mb_strlen($client, 'UTF-8') > 40) {
        $afficher('R1 : le nom du client doit contenir de 1 à 40 caractères.', 'erreur', $saisie);
        return;
    }

    if (preg_match('/\A[0-9]+\z/', $couvertsTexte) !== 1
        || (int) $couvertsTexte < 1
        || (int) $couvertsTexte > 50
    ) {
        $afficher('R1 : le nombre de couverts doit être un entier de 1 à 50.', 'erreur', $saisie);
        return;
    }

    $menuStmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $menuStmt->execute([':code' => $menu]);
    $prixMenu = $menuStmt->fetchColumn();
    if ($prixMenu === false) {
        $afficher('R1 : le menu sélectionné n’existe pas.', 'erreur', $saisie);
        return;
    }

    $dateDebutObjet = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $dateFinObjet = DateTime::createFromFormat('!Y-m-d', $dateFin);
    if ($dateDebutObjet === false || $dateDebutObjet->format('Y-m-d') !== $dateDebut
        || $dateFinObjet === false || $dateFinObjet->format('Y-m-d') !== $dateFin
    ) {
        $afficher('R2 : les dates doivent être valides et au format AAAA-MM-JJ.', 'erreur', $saisie);
        return;
    }

    $ecart = (int) $dateDebutObjet->diff($dateFinObjet)->format('%r%a');
    if ($ecart < 0) {
        $afficher('R2 : la date de fin ne peut pas précéder la date de début.', 'erreur', $saisie);
        return;
    }

    if ($ecart + 1 > 5) {
        $afficher('R2 : la réservation ne peut pas dépasser 5 jours.', 'erreur', $saisie);
        return;
    }

    $dateJourObjet = DateTime::createFromFormat('!Y-m-d', $dateJour);
    if ($dateJourObjet === false || $dateJourObjet->format('Y-m-d') !== $dateJour) {
        $afficher('R3 : la date du jour doit être valide et au format AAAA-MM-JJ.', 'erreur', $saisie);
        return;
    }

    if (!ReservationRules::respectPrepareDeuxJours($dateJourObjet, $dateDebutObjet)) {
        $afficher('R3 : le premier jour doit être au moins 2 jours après la date du jour.', 'erreur', $saisie);
        return;
    }

    if (!ReservationRules::disponibiliteDisponible(
        $pdo,
        $dateDebutObjet,
        $dateFinObjet,
        (int) $couvertsTexte
    )) {
        $afficher('R4 : la demande dépasse la capacité disponible de 120 couverts par jour.', 'erreur', $saisie);
        return;
    }

    $ecartPreparation = (int) $dateJourObjet->diff($dateDebutObjet)->format('%r%a');
    $nombreJours = $ecart + 1;
    $montant = ReservationRules::calculerMontant(
        (int) $couvertsTexte,
        $nombreJours,
        (int) $prixMenu,
        $ecartPreparation
    );

    $stmt = $pdo->prepare(
        'INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, :statut, :date_reservation)'
    );
    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => (int) $couvertsTexte,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':montant' => $montant,
        ':statut' => 'confirmee',
        ':date_reservation' => $dateJour,
    ]);

    $montantAffiche = number_format($montant, 0, '', ' ');
    $afficher('Réservation enregistrée avec succès. Montant : ' . $montantAffiche . ' Ar.', 'succes', []);
});

Flight::start();
