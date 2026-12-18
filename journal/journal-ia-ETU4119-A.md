# Journal d'usage de l'IA individuel — personne A

- **Nom et prénom** à compléter
- **Numéro étudiant** à compléter
- **Binôme avec** à compléter

## Niveau 1 — Validation de la demande (R1, R3, R4)

Séance du 18/12/2026 commencée à **10 h 45**. Le tableau indique les heures des interventions documentées, en heure locale (UTC+3).

| N° | Heure | Outil et modèle | Demande | Réponse gardée, modifiée ou rejetée | Vos modifications | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h37–11h38 | OpenAI Codex (GPT-6) | Réaliser la validation de la personne A sur une branche issue de `Develop`, vérifier les cas du sujet et préparer les journaux. | Code proposé par Codex et enregistré sur la branche locale. Décision personnelle à renseigner après relecture. | À renseigner par la personne A après relecture. | Codex a exécuté `php tests/validation-demande.php` (19/19). Vérification personnelle à renseigner. | `d7ecb22`, `c66c190`, `2fe566c` |
| 2 | 11h45 | OpenAI Codex (GPT-6) | Créer le fichier SQLite de démonstration et tester la validation avec ses données. | Option `--sqlite` ajoutée au script de test par Codex. Décision personnelle à renseigner après relecture. | À renseigner par la personne A après relecture. | Codex a exécuté les 19 cas en mémoire et sur le fichier, puis vérifié son intégrité. | `c0f1b4d` |
| 3 | 11h59 | OpenAI Codex (GPT-6) | Adapter la validation de A au plan corrigé et séparer l'accès à SQLite des règles métier. | Codex a ajouté le modèle et l'autoload Composer, puis adapté la classe `Demande`. Décision personnelle à renseigner après relecture. | À renseigner par la personne A après relecture. | Codex a exécuté les 21 cas en mémoire et sur le fichier SQLite. | `b94b1c9`, `7d2b775` |
| 4 | 12h09 | OpenAI Codex (GPT-6) | Raccorder la route d'accueil à la vue du simulateur. | Codex a complété les données transmises à la vue. Décision personnelle à renseigner après relecture. | À renseigner par la personne A après relecture. | Codex a obtenu HTTP 200 et vérifié l'affichage du formulaire et des données de démonstration. | `233162f` |

## Bilan personnel

À compléter par la personne A après relecture du code et exécution des jeux d'essai.

## Déclaration

- [ ] Ce journal recense les usages de l'IA qui ont influencé mon travail.
- [ ] Je peux expliquer l'ensemble du code livré.
