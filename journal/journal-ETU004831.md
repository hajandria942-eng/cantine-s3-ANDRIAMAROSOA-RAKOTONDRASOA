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
| 2026-12-18 | T6 : annulation R8 | `1e1a64d` | N2-10 à N2-19 : 10/10 réussis via HTTP | À faire |

## Difficultés rencontrées

J’ai eu du mal à calculer l’écart entre la date du jour et le début de la réservation dans le bon sens, puis à appliquer le bon taux de remboursement. J’ai aussi dû empêcher une deuxième annulation : l’`UPDATE` vérifie que le statut est encore `confirmee`.

## Apprentissages

J’ai appris à calculer le remboursement selon l’écart en jours, avec `intdiv`, sans modifier le montant d’origine. Une mise à jour PDO préparée ne change le statut, la date d’annulation et le remboursement que si la réservation est toujours confirmée.
