# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
|ANDRIAMAROSOA Haj'Aina | | ETU004831 |hajandria942-eng |
|RAKOTONDRASOA Rivomahefa Jessy | | ETU004817 |jessy-rak |

Adresse du dépôt public : https://github.com/hajandria942-eng/cantine-s3-ANDRIAMAROSOA-RAKOTONDRASOA

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être désactivés ou contournés, et une requête peut être envoyée sans utiliser le formulaire. Le serveur doit donc vérifier lui-même les données avant de les enregistrer.
2. Dans `ReservationRules::disponibiliteDisponible()`, la requête SQL ne compte que les réservations dont le statut est `confirmee`. Si ce filtre était oublié, les réservations annulées prendraient encore des places et Mme Hanta pourrait recevoir un refus injustifié.
3. Un ordre fixe garantit qu’un seul message, toujours prévisible, s’affiche. Par exemple, si le nom est vide et qu’une date est invalide, les deux règles R1 et R2 échouent, mais R1 est vérifiée d’abord et son message s’affiche; aucune réservation n’est enregistrée.

### Niveau 2

1. Nous utilisons les entiers Ariary parce que les nombres à virgule flottante peuvent avoir une représentation approximative. En PHP, `0.1 + 0.2 == 0.3` vaut `false` : `0.1 + 0.2` n'est pas représenté exactement comme `0.3`. Dans le projet, nous utilisons donc `int`, `intdiv()` et `%`, ce qui évite les erreurs d'arrondi sur les prix et remboursements.
2. Marquer une réservation `annulee` conserve son historique au lieu de supprimer la ligne. On perdrait notamment l'identifiant et les informations de la demande, comme le client, la période, les couverts et le montant d'origine ; on perdrait aussi les données propres à l'annulation, comme `date_annulation` et `remboursement`.
3. Passer la date du jour en paramètre rend les règles R5, R8 et les tests indépendantes de l'horloge réelle. Premièrement, chaque jeu d'essai peut être rejoué exactement avec la même date, sans attendre que la date du serveur change. Deuxièmement, on peut tester plusieurs écarts, comme 2, 5, 7 ou 8 jours, avec les valeurs choisies dans le formulaire.
