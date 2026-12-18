# Journal de travail : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RANDRIAMBOLOLONA Andianintsoa Solofo Hantatiana
- **Numéro d'étudiant** : ETU5060
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Tsiky029/cantine-s3-RAMINOARINJAKA-RANDRIAMBOLOLONA
- **Binôme** : RAMINOARINJAKA Tsiky 

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|

|2026-12-18 | T3 : R3 (délai) et R4 (disponibilité), chaîne R1 → R2 → R3 → R4 | ___ | N1-15 à N1-24| |
| 2026-12-18 | T4 : jeux d'essai niveau 1 (code de B) + réponses aux questions | ___ | N1-01 à N1-24 : | |
| | | | | |

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)
R3 manquait dans la chaîne de contrôles : les cas N1-15 à N1-17 n'étaient pas
  refusés. Corrigé en ajoutant `verifierR3` entre R2 et R4.

 R4 était appelée après l'affichage du message de succès : un refus R4 ne
  s'affichait pas correctement. Corrigé en plaçant R4 avant le succès, après R3,
  pour respecter l'ordre R1, R2, R3, R4.

Les tests qui enregistrent des réservations modifient la base : un cas accepté
  changeait le résultat du cas suivant (N1-18 à N1-24). Solution : relancer
  `php bin/init-db.php` entre les cas qui s'influencent.
Saisie délicate à tester : le nom de 41 lettres (N1-03) et les trois espaces
  (N1-02). Solution : préparer ces valeurs à l'avance et les coller dans le
  formulaire.
## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
