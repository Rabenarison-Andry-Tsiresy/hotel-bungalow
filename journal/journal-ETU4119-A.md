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
| 1 | 18/12/2026 11h37 | 1 | Intégration de la validation des dates dans le parcours de devis | `d7ecb22` | Cas du sujet vérifiés, dont le 30 février et l'arrivée le jour même. | Contribution principale : contrôleur de devis et passage des données du formulaire au validateur. |
| 2 | 18/12/2026 11h38 | 1 | Raccordement des refus de validation au résultat du devis | `c66c190` | Capacités et durée vérifiées dans le parcours de demande. | Les règles métier de capacité et de durée sont portées par le service de validation. |
| 3 | 18/12/2026 11h38 | 1 | Vérification du parcours de validation raccordé | `2fe566c` | `php tests/validation-demande.php` — 19/19 cas réussis. | Vérification d'intégration des résultats présentés par le contrôleur. |
| 4 | 18/12/2026 11h45 | 1 | Raccordement du parcours aux données SQLite | `c0f1b4d` | `php tests/validation-demande.php --sqlite` — 19/19 cas réussis, intégrité vérifiée. | Le modèle fournit les données utilisées par le parcours. |
| 5 | 18/12/2026 11h59 | 1 | Intégration de l'autoload et du modèle bungalow | `b94b1c9` | Test de validation chargé via Composer. | Travail d'intégration entre contrôleur, service et modèle. |
| 6 | 18/12/2026 11h59 | 1 | Adaptation du contrôleur de demande à la structure corrigée | `7d2b775` | 21/21 cas réussis en mémoire et sur SQLite. | Le contrôleur transmet l'identifiant du bungalow au service, qui lit sa capacité par le modèle. |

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
