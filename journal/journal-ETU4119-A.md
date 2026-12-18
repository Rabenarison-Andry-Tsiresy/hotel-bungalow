# Journal de bord individuel — personne A

- **Nom et prénom**  : RABENARISON Andry Tsiresy
- **Numéro étudiant** : ETU004119
- Binôme avec** : RATOVOHERINIAINA Nasandratriniavo Ny Tiavina

## Niveau 1 — Validation de la demande (R1, R3, R4)

Séance du 18/12/2026 commencée à **10 h 45**. Le commit initial date de 10 h 50 (`eaee68b`). La branche `feature/niveau-1-validation` a été créée à 11 h 36 depuis `Develop` (`aae7344`). Le tableau indique les heures des commits, en heure locale (UTC+3).


| N° | Date et heure    | Niveau | Tâche réalisée                                                           | Hash du commit | Jeu d'essai vérifié                                                                                       | Remarque                                                                                                      |
| --- | ---------------- | ------ | --------------------------------------------------------------------------- | -------------- | ----------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- |
| 1   | 18/12/2026 11h37 | 1      | Validation des dates de la demande (R1)                                     | `d7ecb22`      | 6 cas réussis, dont le 30 février, le mois sur un seul chiffre et l'arrivée le jour même                | La date du jour est passée en paramètre pour permettre la simulation.                                       |
| 2   | 18/12/2026 11h38 | 1      | Contrôles de la durée, du minimum d'un adulte et de la capacité (R3, R4) | `c66c190`      | 30 nuits admises, 31 refusées. Vanille accepte 2 adultes et 4 enfants, refuse 2 adultes et 5 enfants.      | Une erreur de date entraîne un seul refus. Les refus de durée, d'adulte et de capacité peuvent se cumuler. |
| 3   | 18/12/2026 11h38 | 1      | Ajout des jeux d'essai de validation                                        | `2fe566c`      | `php tests/validation-demande.php` — 19/19 cas réussis, dont les 8 cas de validation de l'énoncé        | Les capacités de Vanille et d'Ylang sont lues depuis les données de démonstration chargées en mémoire.   |
| 4   | 18/12/2026 11h45 | 1      | Initialisation et vérification sur la base SQLite                          | `c0f1b4d`      | `php tests/validation-demande.php --sqlite` — 19/19 cas réussis, intégrité SQLite vérifiée            | Le premier lancement crée`data/bungalows.sqlite` avec le schéma et les données de démonstration.          |
| 5   | 18/12/2026 11h59 | 1      | Chargement Composer et accès au bungalow par un modèle                    | `b94b1c9`      | `composer install` et `composer dump-autoload` réussis. Le test charge le modèle via Composer.            | Le modèle`Bungalow` lit SQLite par identifiant avec un paramètre lié.                                      |
| 6   | 18/12/2026 11h59 | 1      | Adaptation de la classe`Demande` au plan corrigé                           | `7d2b775`      | 21/21 cas réussis en mémoire et sur disque, dont le bungalow inconnu et la priorité de la date invalide. | La demande reçoit l'identifiant du bungalow. Sa capacité est lue via le modèle.                            |
| 7 | 18/12/2026 12h09 | 1 | Raccordement de la page d'accueil | `233162f` | `GET /` répond en HTTP 200. Le formulaire, les bungalows et les réservations s'affichent. | La route charge les données SQLite via les modèles. |

## Relectures croisées


| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------- | -------------------- |
| 1      |           |                           |                      |

## Étiquettes de fin de niveau posées par moi


| Niveau | Étiquette Git | Hash |
| ------ | -------------- | ---- |
| 1      | `niveau-1`     |      |
