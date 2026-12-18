# Journal IA : ETU004817

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RAKOTONDRASOA Rivomahefa Jessy
- **Numéro d'étudiant** : ETU004817

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 |Copilot | Examiner si les fonctions du délai de préparation et de la capacité quotidienne étaient réellement utilisées par la réservation | Gardée avec modification : l'analyse a confirmé que les fonctions existaient, mais qu'elles n'étaient pas reliées à la route | Vérification directe de `public/index.php`, de `src/ReservationRules.php` et contrôle de syntaxe PHP | 3afbb8c |
| 2 | 2026-12-18 |Copilot | Corriger l'intégration des contrôles R3 et R4 dans l'ordre de validation | Modifiée : les appels ont été ajoutés après R2, avec un contrôle validé de la date du jour ; les types de dates ont ensuite été ajustés après les diagnostics | Tests HTTP des cas N1-15 à N1-24, tous réinitialisés avec `php bin/init-db.php` | 3afbb8c |
| 3 | 2026-12-18 | Copilot | Demander une aide pour automatiser le calcul du montant d'une réservation à partir des données saisies | Gardée avec vérification : la réponse a été ajustée pour rester limitée au calcul du montant, avec les opérations entières prévues par l'énoncé ; aucune règle d'annulation n'a été intégrée | N2-01, N2-02, N2-03, N2-04, N2-05, N2-06, N2-07, N2-08 et N2-09 vérifiés sur une base réinitialisée ; tous les montants attendus ont été obtenus | 334d6a1 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'outil a d'abord proposé une solution utilisant un type de date trop restrictif. J'ai vérifié les objets réellement créés par `DateTime::createFromFormat()` et les diagnostics du projet, puis le code a été adapté avec des types compatibles.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : R3 compare l'écart entre la date du jour et le premier jour avec au moins deux jours ; R4 parcourt chaque jour de la période et additionne uniquement les réservations confirmées dont la période contient ce jour. Une demande est refusée dès que l'addition dépasse 120.
