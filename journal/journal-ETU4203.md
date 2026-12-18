# Journal de bord individuel

**Nom et prénom :** RATOVOHERINIAINA Nasandratriniavo Ny Tiavina
**Numéro étudiant :** ETU004203
**Binôme avec :** RABENARISON Andry Tsiresy (ETU004119)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure           | Niveau | Tâche réalisée            | Hash du commit | Jeu d'essai vérifié | Remarque                              |
| --- | ----------------------- | ------ | ------------------------- | -------------- | ------------------- | ------------------------------------- |
| 1   | 18/12/2026 12h30        | 1      | Disponibilité (R2)        | `0ec3743`      | Chevauchement, arrivée le jour du départ, fermeture, réouverture et réservation annulée | Vérifications PHP et SQLite en mémoire réussies ; Composer indisponible pour régénérer l'autoload |
| 2   | 18/12/2026 13h20        | 2      | Remises, taxe et acompte (R8 à R12) | `e60fc37` | Exemples A à H, comptages de fidélité, arrondi, seuil de 7 jours et acompte limité au net | Calcul séparé du prix des nuits ; aucune route commune modifiée |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      |           |                          |                     |
| 2      |           |                          |                     |
| 3      |           |                          |                     |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
| ------ | ------------- | ---- |
| 1      | `niveau-1`    |      |
| 2      | `niveau-2`    |      |
| 3      | `niveau-3`    |      |
