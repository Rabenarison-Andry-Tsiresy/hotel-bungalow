# Journal d'usage de l'IA individuel — personne A

- **Nom et prénom** : RABENARISON Andry Tsiresy
- **Numéro étudiant** : ETU004119
- **Binôme avec** : RATOVOHERINIAINA Nasandratriniavo Ny Tiavina

## Niveau 1 — Validation de la demande (R1, R3, R4)

Contribution personnelle principale : organisation MVC et contrôleurs de l'accueil et du devis. Les règles métier et la disponibilité sont attribuées à leurs auteurs et à l'intégration de leurs travaux.

Les entrées de commits du Niveau 1 documentent les changements intégrés et leurs vérifications ; elles ne revendiquent pas l'écriture personnelle de chaque règle métier. Ma contribution principale était les contrôleurs, le routage et leur intégration.


| N° | Heure        | Outil et modèle     | Demande                                                                                                                           | Réponse gardée, modifiée ou rejetée                                                                                                   | Vos modifications | Vérification faite                                                                                   | Hash du commit                  |
| --- | ------------ | -------------------- | --------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------- | ----------------------------------------------------------------------------------------------------- | ------------------------------- |
| 1   | 11h37–11h38 | OpenAI Codex (GPT-6) | Réaliser la validation de la personne A sur une branche issue de`Develop`, vérifier les cas du sujet et préparer les journaux. | Code proposé par Codex et enregistré sur la branche locale. Décision personnelle à renseigner après relecture.                       |                   | Codex a exécuté`php tests/validation-demande.php` (19/19). Vérification personnelle à renseigner. | `d7ecb22`, `c66c190`, `2fe566c` |
| 2   | 11h45        | OpenAI Codex (GPT-6) | Créer le fichier SQLite de démonstration et tester la validation avec ses données.                                             | Option`--sqlite` ajoutée au script de test par Codex. Décision personnelle à renseigner après relecture.                              |                   | Codex a exécuté les 19 cas en mémoire et sur le fichier, puis vérifié son intégrité.           | `c0f1b4d`                       |
| 3   | 11h59        | OpenAI Codex (GPT-6) | Adapter la validation de A au plan corrigé et séparer l'accès à SQLite des règles métier.                                   | Codex a ajouté le modèle et l'autoload Composer, puis adapté la classe`Demande`. Décision personnelle à renseigner après relecture. |                   | Codex a exécuté les 21 cas en mémoire et sur le fichier SQLite.                                    | `b94b1c9`, `7d2b775`            |

## Bilan personnel

À compléter par la personne A après relecture du code et exécution des jeux d'essai.

## Déclaration

- [X]  Ce journal recense les usages de l'IA qui ont influencé mon travail.
- [X]  Je peux expliquer l'ensemble du code livré.

## Niveau 2 — Tarification (R5, R6, R7)

Séance de travail du 18/12/2026 : de 12h52 à 13h22 (UTC+3), d'après l'historique Git.


| N° | Heure        | Outil et modèle     | Demande                                                           | Réponse gardée, modifiée ou rejetée                                    | Vos modifications                                                        | Vérification faite                                                                                 | Hash du commit       |
| --- | ------------ | -------------------- | ----------------------------------------------------------------- | -------------------------------------------------------------------------- | ------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------- | -------------------- |
| 4   | 13h12–13h13 | OpenAI Codex (GPT-6) | Raccorder le devis au formulaire et afficher le calcul des nuits. | Contrôleur de devis implémenté et raccordé au service de tarification. | Ma contribution principale porte sur le contrôleur et son intégration. | Formulaire envoyé pour Vanille du 4 au 7 février 2027 : HTTP 200, 3 nuits, sous-total 612 000 Ar. | `6628a16`, `8101f8e` |
