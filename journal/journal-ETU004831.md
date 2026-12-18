# Journal de travail : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : ANDRIAMAROSOA Haj'Aina
- **Numéro d'étudiant** : ETU004831
- **Rôle dans le binôme** : A 
- **Dépôt** : cantine-s3-ANDRIAMAROSOA-RAKOTONDRASOA
- **Binôme** : ETU004817

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T1 : route `POST /reserver` | `0a7dc7e` | Aucun jeu d'essai; syntaxe PHP vérifiée avec `php -l` | À faire |
| 2026-12-18 | T2 : règles R1 et R2 | `8d4d075` | Tests HTTP ciblés R1/R2 (hors jeux N1 numérotés) | À faire |
| 2026-12-18 | T4 : tests N1 et réponses niveau 1 | À compléter après commit | N1-01 à N1-24 : 24/24 réussis via HTTP | À faire |
| 2026-12-18 | T6 : annulation R8 | À compléter après commit | N2-10 à N2-19 : 10/10 réussis via HTTP | À faire |

## Difficultés rencontrées

J’ai eu du mal à vérifier que les dates saisies existent réellement : PHP peut normaliser une date impossible comme `2026-02-30`. J’utilise `DateTimeImmutable::createFromFormat`, puis je compare la date reformattée à la saisie pour la refuser.

## Apprentissages

J’ai appris à contrôler R1 puis R2 et à arrêter le traitement au premier refus, avant l’insertion. Les requêtes PDO préparées transmettent les valeurs séparément du SQL; après une action, Flight réaffiche la page avec les réservations, les menus et le message.
