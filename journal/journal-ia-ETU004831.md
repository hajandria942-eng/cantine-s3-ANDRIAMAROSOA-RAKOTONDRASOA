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
| 3 | 2026-12-18 | Copilot | Décrire en pseudo-code le contrôle d’une réservation : vérifier R1→R2→R3→R4, afficher le premier refus ou enregistrer | Le comportement du code de réservation a été vérifié sur les règles R1-R4; aucune modification du code n’a été nécessaire | N1-01 à N1-24 réussis via HTTP; base de démonstration restaurée | À compléter après commit |
| 4 | 2026-12-18 | Copilot | Décrire en pseudo-code `POST /annuler/@id` : rechercher la réservation, calculer l’écart et le remboursement R8, puis refuser ou mettre à jour | Route intégrée à `public/index.php` avec refus pour réservation commencée, déjà annulée ou inconnue | N2-10 à N2-19 réussis via HTTP; cas de date invalide et double annulation également testés | `1e1a64d` |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : dans `POST /annuler/@id`, je cherche la réservation et refuse si elle n’existe pas, est déjà annulée ou a commencé. Sinon, je calcule le remboursement selon l’écart en jours, puis une requête PDO préparée met à jour le statut, la date d’annulation et le remboursement sans changer le montant d’origine.
