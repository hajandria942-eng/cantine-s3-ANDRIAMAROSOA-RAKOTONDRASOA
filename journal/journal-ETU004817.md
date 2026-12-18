# Journal de travail : ETU004817

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RAKOTONDRASOA Rivomahefa Jessy
- **Numéro d'étudiant** : ETU004817
- **Rôle dans le binôme** : B
- **Dépôt** : cantine-s3-ANDRIAMAROSOA-RAKOTONDRASOA
- **Binôme** : ETU004831

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T3 : R3 et R4 — délai de préparation et disponibilité | 3afbb8c | N1-15, N1-16, N1-17, N1-18, N1-19, N1-20, N1-21, N1-22, N1-23, N1-24 — tous conformes | ETU004831 — relecture à confirmer après consultation du commit |
| 2026-12-18 | T5 : R5, R6 et R7 — calcul du montant | 334d6a1 | N2-01, N2-02, N2-03, N2-04, N2-05, N2-06, N2-07, N2-08, N2-09 — tous conformes après réinitialisation de la base | ETU004831 — relecture à confirmer après consultation du commit |
| 2026-12-18 | T7 : tests du niveau 2 et réponses aux questions | `74f8b30` | N2-01 à N2-19 — 19/19 réussis via HTTP | ETU004831 — relecture à confirmer |

## Difficultés rencontrées

Les fonctions R3 et R4 existaient dans `src/ReservationRules.php`, mais elles n'étaient pas appelées dans `POST /reserver`. J'ai donc ajouté leur intégration après les validations R1 et R2. J'ai aussi rencontré un problème d'environnement : l'interpréteur `php` du système ne chargeait pas SQLite, alors j'ai utilisé `/opt/lampp/bin/php-8.2.12` pour initialiser la base et lancer les tests.

## Apprentissages

J'ai appris à contrôler une date avec `DateTime`, à parcourir une période jour par jour et à interroger uniquement les réservations confirmées pour calculer la disponibilité. J'ai compris qu'il faut réinitialiser la base entre les jeux d'essai indépendants et que R3 doit être vérifié avant R4.
