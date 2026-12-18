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
| 3   | 18/12/2026 14h14        | 3      | Lecture et insertion des réservations | `788f9e1` | Insertion puis lecture SQLite en mémoire ; identifiant inconnu | Méthodes du Model Reservation et test dédié |
| 4   | 18/12/2026 14h17        | 3      | Réservation sécurisée (R9, R15) | `1bca4a7` | Recalcul du net, de la taxe et de l'acompte ; refus doublon, capacité, séjour minimal ; rollback après erreur SQL | Contrôle de disponibilité et insertion sous `BEGIN IMMEDIATE` |
| 5   | 18/12/2026 14h21        | 3      | Route `POST /reserver` | `1d92331` | Contrôleur valide et réaffiche les refus ; montant recalculé côté serveur | Activation du formulaire de réservation après un devis valide |
| 6   | 18/12/2026 14h21        | 3      | Démonstration de concurrence | `f1ca276` | Deux connexions : double insertion sans verrou, deuxième demande refusée avec `BEGIN IMMEDIATE` | Script `concurrence.php` sur une base SQLite temporaire |
| 7   | 18/12/2026 14h23        | 3      | Contrôles de demande rejoués | `994013b` | Refus d'une date invalide et d'une demande sans adulte | Cas ajoutés au test de réservation sécurisée |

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
