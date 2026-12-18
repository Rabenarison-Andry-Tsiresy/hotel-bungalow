# Journal d'usage de l'IA individuel — personne A

- **Nom et prénom** : RABENARISON Andry Tsiresy
- **Numéro étudiant** : ETU004119
- **Binôme avec** : RATOVOHERINIAINA Nasandratriniavo Ny Tiavina

## Niveau 1 — Validation de la demande (R1, R3, R4)

Contribution personnelle principale : organisation MVC et contrôleurs de l'accueil et du devis. Les règles métier et la disponibilité sont attribuées à leurs auteurs et à l'intégration de leurs travaux.

Les entrées de commits du Niveau 1 documentent les changements intégrés et leurs vérifications ; elles ne revendiquent pas l'écriture personnelle de chaque règle métier. Ma contribution principale était les contrôleurs, le routage et leur intégration.

Séance du niveau 1 : début vers 10h45 ; commits de validation et d'intégration horodatés jusqu'à 12h38 (UTC+3). Les lignes détaillent les échanges d'IA associés aux changements effectivement conservés.


| N° | Heure        | Outil et modèle     | Demande                                                                                                                           | Réponse gardée, modifiée ou rejetée                                                                                                   | Vos modifications | Vérification faite                                                                                   | Hash du commit                  |
| --- | ------------ | -------------------- | --------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------- | ----------------------------------------------------------------------------------------------------- | ------------------------------- |
| 1   | 11h37–11h38 | OpenAI Codex (GPT-6) | Réaliser la validation de la personne A sur une branche issue de `Develop`, vérifier les cas du sujet et préparer les journaux. | Proposition conservée après adaptation au projet Flight et séparation du contrôleur et du service métier. | J'ai orienté le parcours vers les contrôleurs de l'accueil et du devis, le routage Flight et l'appel au service de validation. | Codex a exécuté `php tests/validation-demande.php` (19/19) ; les cas figurent dans les commits associés. | `d7ecb22`, `c66c190`, `2fe566c` |
| 2   | 11h45 | OpenAI Codex (GPT-6) | Créer le fichier SQLite de démonstration et tester la validation avec ses données. | Option `--sqlite` ajoutée au script et conservée. | J'ai demandé un jeu d'essai persistant pour comparer la validation en mémoire et sur la base de démonstration. | Codex a exécuté les 19 cas en mémoire et sur le fichier, puis vérifié son intégrité. | `c0f1b4d` |
| 3   | 11h59 | OpenAI Codex (GPT-6) | Adapter la validation de A au plan corrigé et séparer l'accès à SQLite des règles métier. | Modèle `Bungalow`, autoload Composer et service conservés après adaptation à la structure du dépôt. | J'ai précisé le rôle du modèle et du service, puis raccordé le contrôleur à cette organisation. | Codex a exécuté les 21 cas en mémoire et sur le fichier SQLite. | `b94b1c9`, `7d2b775` |

## Bilan personnel

1. Un ajustement important a été de replacer les classes dans l'architecture utilisée par le projet : les contrôleurs Flight dans `app/controllers`, l'accès aux données dans `app/models` et la validation dans `app/services`.
2. J'ai retenu que le contrôleur orchestre la requête et la réponse, tandis que le service porte les règles métier et que le modèle effectue les opérations SQLite.
3. Pour le niveau 3, les seuils de pénalité sont déterminés par le délai avant l'arrivée et doublés pour une arrivée en haute saison ; l'annulation garde la ligne en base et change son statut.

## Déclaration

- [X]  Ce journal recense les usages de l'IA qui ont influencé mon travail.
- [X]  Je peux expliquer l'ensemble du code livré.

## Niveau 2 — Tarification (R5, R6, R7)

Séance du niveau 2 : travail sur la branche de 12h52 à 13h22, puis intégration jusqu'à 13h48 (UTC+3), d'après l'historique Git.


| N° | Heure        | Outil et modèle     | Demande                                                           | Réponse gardée, modifiée ou rejetée                                    | Vos modifications                                                        | Vérification faite                                                                                 | Hash du commit       |
| --- | ------------ | -------------------- | ----------------------------------------------------------------- | -------------------------------------------------------------------------- | ------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------- | -------------------- |
| 4   | 13h12–13h13 | OpenAI Codex (GPT-6) | Raccorder le devis au formulaire et afficher le calcul des nuits. | Contrôleur de devis implémenté et raccordé au service de tarification. | Ma contribution principale porte sur le contrôleur, le routage et l'intégration de l'affichage des résultats. | Formulaire envoyé pour Vanille du 4 au 7 février 2027 : HTTP 200, 3 nuits, sous-total 612 000 Ar. | `6628a16`, `8101f8e` |

## Niveau 3 — Réservation et annulation (R13 à R15)

Les commits de fonctionnalité sont horodatés à 14h36 et l'intégration à 14h41 (18/12/2026, UTC+3). Les heures reprennent les traces disponibles ; elles ne prétendent pas mesurer chaque minute de travail.

| N° | Heure | Outil et modèle | Demande | Réponse gardée, modifiée ou rejetée | Vos modifications | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|---|
| 5 | 14h30–14h36 | OpenAI Codex (GPT-6) | Compléter l'annulation R13/R14 en conservant la structure MVC et les contrôleurs. | Proposition utilisée puis relue dans le contexte du dépôt. | Table des pénalités dans `NOTES.md`, service `Annulation`, méthode de mise à jour logique dans `Reservation`, contrôleur et route `POST /annuler/@id`. | Relecture des seuils et du flux. Aucun test automatisé spécifique à l'annulation n'a été exécuté. | `fd7c1ba` |
| 6 | 14h37–14h41 | OpenAI Codex (GPT-6) | Fusionner les branches A et B du niveau 3 en résolvant les conflits sans perdre les routes ni dupliquer la logique du modèle. | Résolution conservée après revue du diff. | Conservation des routes de réservation et d'annulation ; suppression de la seconde définition de `trouverParId()` ; création de `integration/niveau-3-annulation-reservation`. | `php -l` sur les fichiers PHP modifiés ; `php tests/reservation-modele.php` et `php tests/reservation-securisee.php` réussis. | `933885b` |
