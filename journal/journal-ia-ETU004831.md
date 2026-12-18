# Journal IA : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : ANDRIAMAROSOA
- **Numéro d'étudiant** : ETU004831

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Copilot | Décrire le fonctionnement de `POST /reserver` pour T1 : lire le formulaire → insérer en base → réafficher la page (pseudo-code) | Code proposé puis intégré dans `public/index.php` | `php -l public/index.php` réussi; test HTTP non effectué pour T1 | `0a7dc7e` |
| 2 | 2026-12-18 | Copilot | Décrire R1 puis R2 pour T2 : valider dans l’ordre → refuser sans insertion ou poursuivre (pseudo-code) | Validations proposées et intégrées; messages d’erreur et conservation de la saisie ajoutés | Tests HTTP R1/R2 réussis, dont refus sans insertion et limites 40 caractères, 50 couverts et 5 jours; lint PHP réussi | `8d4d075` |
| 3 | 2026-12-18 | Copilot | Tester les règles de réservation R1-R4 (N1-01 à N1-24) et expliquer les réponses de réflexion sur les contrôles côté serveur | 24 cas exécutés; propositions de réponses ajoutées dans `NOTES.md` | N1-01 à N1-24 réussis via HTTP; base de démonstration restaurée | À compléter après commit |
| 4 | 2026-12-18 | Copilot | Ajouter la route `POST /annuler/@id` et appliquer les règles R8 de remboursement | Route intégrée à `public/index.php` avec refus pour réservation commencée, déjà annulée ou inconnue | N2-10 à N2-19 réussis via HTTP; cas de date invalide et double annulation également testés | À compléter après commit |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : dans `POST /reserver`, je vérifie d’abord R1 puis R2. Si une règle échoue, j’affiche le message d’erreur sans faire l’INSERT; sinon, une requête PDO préparée enregistre la réservation.
