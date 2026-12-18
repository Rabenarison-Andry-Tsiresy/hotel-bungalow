# Journal de bord individuel — personne A

- **Nom et prénom**  : RABENARISON Andry Tsiresy
- **Numéro étudiant** : ETU004119
- **Binôme avec** : RATOVOHERINIAINA Nasandratriniavo Ny Tiavina

## Niveau 1 — Validation de la demande (R1, R3, R4)

Branche de travail `feature/niveau-1-validation`, créée depuis `Develop` au commit `aae7344`.

Ma contribution principale au niveau 1 a été l'organisation MVC et l'implémentation des contrôleurs d'accueil et de devis. Les règles métier et le modèle de disponibilité ont été intégrés depuis les travaux des services et de la personne B.

Les premières entrées ci-dessous retracent les commits intégrés et les vérifications effectuées. Elles ne signifient pas que j'ai écrit seul chaque règle métier, le modèle SQLite ou l'ensemble des tests. Mon travail personnel a surtout porté sur les contrôleurs, le routage et l'intégration du formulaire avec ces composants.


| N° | Date et heure    | Niveau | Tâche réalisée                                                           | Hash du commit | Jeu d'essai vérifié                                                                                       | Remarque                                                                                                      |
| --- | ---------------- | ------ | --------------------------------------------------------------------------- | -------------- | ----------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- |
| 1   | 18/12/2026 10h37 | 1      | Validation des dates de la demande (R1)                                     | `d7ecb22`      | 6 cas réussis, dont le 30 février, le mois sur un seul chiffre et l'arrivée le jour même                | La date du jour est passée en paramètre pour permettre la simulation.                                       |
| 2   | 18/12/2026 11h38 | 1      | Contrôles de la durée, du minimum d'un adulte et de la capacité (R3, R4) | `c66c190`      | 30 nuits admises, 31 refusées. Vanille accepte 2 adultes et 4 enfants, refuse 2 adultes et 5 enfants.      | Une erreur de date entraîne un seul refus. Les refus de durée, d'adulte et de capacité peuvent se cumuler. |
| 3   | 18/12/2026 11h38 | 1      | Ajout des jeux d'essai de validation                                        | `2fe566c`      | `php tests/validation-demande.php` — 19/19 cas réussis, dont les 8 cas de validation de l'énoncé        | Les capacités de Vanille et d'Ylang sont lues depuis les données de démonstration chargées en mémoire.   |
| 4   | 18/12/2026 11h45 | 1      | Initialisation et vérification sur la base SQLite                          | `c0f1b4d`      | `php tests/validation-demande.php --sqlite` — 19/19 cas réussis, intégrité SQLite vérifiée            | Le premier lancement crée`data/bungalows.sqlite` avec le schéma et les données de démonstration.          |
| 5   | 18/12/2026 11h59 | 1      | Chargement Composer et accès au bungalow par un modèle                    | `b94b1c9`      | `composer install` et `composer dump-autoload` réussis. Le test charge le modèle via Composer.            | Le modèle`Bungalow` lit SQLite par identifiant avec un paramètre lié.                                      |
| 6   | 18/12/2026 11h59 | 1      | Adaptation de la classe`Demande` au plan corrigé                           | `7d2b775`      | 21/21 cas réussis en mémoire et sur disque, dont le bungalow inconnu et la priorité de la date invalide. | La demande reçoit l'identifiant du bungalow. Sa capacité est lue via le modèle.                            |

## Relectures croisées


| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------- | -------------------- |
| 1      |           |                           |                      |

## Étiquettes de fin de niveau posées par moi


| Niveau | Étiquette Git | Hash |
| ------ | -------------- | ---- |
| 1      | `niveau-1`     |      |

## Niveau 2 — Tarification (R5, R6, R7)

Ma contribution principale au niveau 2 a été le contrôleur de devis et son raccordement au formulaire. Le service de tarification a été intégré et vérifié, sans revendiquer comme travail personnel toute l'implémentation des règles de calcul.

Séance de travail sur cette branche : 18/12/2026, de 12h52 à 13h22 (UTC+3), d'après l'historique Git. Les heures du tableau correspondent aux commits.

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 7 | 18/12/2026 13h12 | 2 | Calcul des saisons, tarifs par nuit et durée minimale | `6628a16` | Vanille, du 4 au 7 février 2027 : 3 nuits, sous-total de 612 000 Ar. Les 28 tests SQLite passent. | Le détail par nuit indique la saison, la majoration éventuelle du week-end et le prix. |
| 8 | 18/12/2026 13h13 | 2 | Affichage du devis par les contrôleurs Flight | `8101f8e` | Envoi du formulaire pour le séjour Vanille du 4 au 7 février : réponse HTTP 200, sous-total de 612 000 Ar. | Le nombre de nuits s'affiche avec son unité. |
