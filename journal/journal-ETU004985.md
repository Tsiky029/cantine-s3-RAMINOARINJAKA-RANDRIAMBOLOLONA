# Journal de travail : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** :RAMINOARINJAKA Tsiky Nanie 
- **Numéro d'étudiant** : ETU004985
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/tahina-r/cantine-s3-RAMINOARINJAKA-RANDRIAMBOLOLONA
- **Binôme** : RANDRIAMBOLOLONA Andiantsoa Solofo Hantatiana (ETU005060)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
|2026-12-18 |T1:route POST/reserver | |reçu |• Relu par B : validé, la réservation s'enregistre bien avec montant à 0. |

| | | | | |
## Difficultés rencontrées

* **Ordre de validation sur la route `POST /reserver` :** Bloquer les données invalides (champs vides, format de date incorrect ou date passée) avant d'exécuter l'insertion en base de données.
* **Transmission des erreurs à la vue :** Réafficher la page d'accueil avec un message d'erreur clair sans perdre le contexte de l'application monopage après une soumission `POST`.

## Apprentissages

* **Validation stricte et calcul d'écart sur les dates :** Contrôle des dates reçues en PHP (format `YYYY-MM-DD` et comparaison avec la date du jour) pour appliquer les règles métier de réservation.
* **Extraction et routage avec Flight PHP :** Récupération des paramètres du formulaire via `Flight::request()->data` dans la route `POST /reserver` et séparation claire entre la logique de contrôle et les requêtes PDO.
