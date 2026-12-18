# Journal de bord individuel — personne A

- **Nom et prénom**  : RABENARISON Andry Tsiresy
- **Numéro étudiant** : ETU004119
- **Binôme avec** : RATOVOHERINIAINA Nasandratriniavo Ny Tiavina

## Niveau 1 — Validation de la demande (R1, R3, R4)

Branche de travail `feature/niveau-1-validation`, créée depuis `Develop` au commit `aae7344`.

Ma contribution principale au niveau 1 a été l'organisation MVC et l'implémentation des contrôleurs d'accueil et de devis. Les règles métier et le modèle de disponibilité ont été intégrés depuis les travaux des services et de la personne B.

Les premières entrées ci-dessous retracent les commits intégrés et les vérifications effectuées. Elles ne signifient pas que j'ai écrit seul chaque règle métier, le modèle SQLite ou l'ensemble des tests. Mon apport principal a été de construire le parcours MVC côté application : réception et préparation des champs du formulaire, appel des services métier, transmission aux modèles nécessaires, choix des routes Flight et affichage des résultats ou des refus. J'ai également relu et raccordé les composants du binôme afin que les règles métier soient accessibles depuis l'interface.

Séance du niveau 1 : le travail a commencé vers 10h45 et les commits de validation et d'intégration sont horodatés jusqu'à 12h38 (UTC+3). Les heures individuelles ci-dessous restent celles des commits.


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
| 1      | `niveau-1`     | `2061348` |
| 2      | `niveau-2`     | `689efd7` |
| 3      | `niveau-3`     | `9131f2c` |

## Niveau 2 — Tarification (R5, R6, R7)

Ma contribution principale au niveau 2 a été le contrôleur de devis et son raccordement au formulaire. Le service de tarification a été intégré et vérifié, sans revendiquer comme travail personnel toute l'implémentation des règles de calcul.

Séance du niveau 2 : travail sur la branche de 12h52 à 13h22, puis intégration des fonctionnalités jusqu'à 13h48 (UTC+3), d'après l'historique Git. Ma contribution principale est restée le contrôleur de devis et son raccordement au formulaire : transmettre la demande au calcul, présenter les prix par nuit et rendre le résultat compréhensible. Le service saisonnier a été intégré dans ce parcours et vérifié avec un exemple concret. Les heures individuelles du tableau correspondent aux commits.

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 7 | 18/12/2026 13h12 | 2 | Calcul des saisons, tarifs par nuit et durée minimale | `6628a16` | Vanille, du 4 au 7 février 2027 : 3 nuits, sous-total de 612 000 Ar. Les 28 tests SQLite passent. | Le détail par nuit indique la saison, la majoration éventuelle du week-end et le prix. |
| 8 | 18/12/2026 13h13 | 2 | Affichage du devis par les contrôleurs Flight | `8101f8e` | Envoi du formulaire pour le séjour Vanille du 4 au 7 février : réponse HTTP 200, sous-total de 612 000 Ar. | Le nombre de nuits s'affiche avec son unité. |

## Niveau 3 — Réservation et annulation (R13 à R15)

Ma contribution côté personne A a porté sur le parcours d'annulation complet : formalisation des paliers dans `NOTES.md`, calcul de la pénalité et des montants associés dans le service `Annulation`, mise à jour logique de la réservation dans le modèle, contrôleur de réponse et route `POST /annuler/@id`. J'ai ensuite participé à l'intégration avec la réservation sécurisée de la personne B : conservation des deux routes et des deux parcours, et suppression du doublon de lecture par identifiant dans `Reservation`.

Séance du niveau 3 : commits de fonctionnalité à 14h36 et commit d'intégration à 14h41 (18/12/2026, UTC+3). La logique de réservation sécurisée a été vérifiée avec les tests existants du modèle et du service. Aucun test automatisé dédié aux paliers d'annulation n'est présent dans cette branche ; je ne le compte donc pas comme un test exécuté.

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 9 | 18/12/2026 14h36 | 3 | Mise en œuvre du service et du parcours d'annulation (R13, R14) | `fd7c1ba` | Règles des seuils basse/moyenne et haute saison consignées dans la table de décision ; aucune suite automatisée dédiée à l'annulation exécutée | Service métier, mise à jour logique du Model `Reservation`, contrôleur Flight et route d'annulation. |
| 10 | 18/12/2026 14h36 | 3 | Actualisation de la base SQLite de démonstration | `bcbec5e` | Pas de résultat de test associé à ce commit | Mise à jour du fichier `data/bungalows.sqlite`. |
| 11 | 18/12/2026 14h41 | 3 | Intégration de l'annulation et de la réservation sécurisée | `933885b` | `php -l` sur les fichiers PHP modifiés ; `tests/reservation-modele.php` et `tests/reservation-securisee.php` réussis | Fusion des routes `/annuler/{id}` et `/reserver` ; modèle harmonisé sans méthode dupliquée. |
