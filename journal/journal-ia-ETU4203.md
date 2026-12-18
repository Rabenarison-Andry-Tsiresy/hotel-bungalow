# Journal d'usage de l'IA individuel

**Nom et prénom :** RATOVOHERINIAINA Nasandratriniavo Ny Tiavina
**Numéro étudiant :** ETU004203
**Binôme avec :** RABENARISON Andry Tsiresy (ETU004119)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N°  | Heure             | Outil et modèle       | Demande (résumé en une phrase)              | Réponse : gardée, modifiée ou rejetée | Vos modifications                                | Vérification faite (jeu d'essai, relecture) | Hash du commit |
| --- | ----------------- | --------------------- | ------------------------------------------- | ------------------------------------- | ------------------------------------------------ | ------------------------------------------- | -------------- |
| 1   | 18/12/2026 12h30 | Copilot SDK (modèle non indiqué) | Implémenter la disponibilité R2 de Personne B, sur une branche dédiée et sans modifier l'intégration commune | Gardée, puis ajustée pour PHP 7.4 | Ajout des Models de réservation et fermeture, de la règle métier et de l'autoload PSR-4 ; aucune route ni vue modifiée | `php -l` et scénarios SQLite en mémoire : chevauchement, arrivée le jour du départ, fermeture/réouverture, annulation et exclusion ; Composer absent | `0ec3743` |
| 2   | 18/12/2026 13h20 | Copilot SDK (modèle non indiqué) | Implémenter uniquement les remises, la taxe et l'acompte R8 à R12 de Personne B, avec tests et avancement local du todo | Gardée, en isolant le calcul des prix et saisons de Personne A | Ajout du comptage des séjours terminés et de `TarificationAvantages`; tests des exemples A à H et des bornes ; cases du todo cochées localement, sans le pousser | `php -l`; 9 exemples, 4 comptages et 3 cas limites; régression Niveau 1 : 28/28. Classes chargées directement, Composer absent | `e60fc37` |

## Bilan personnel (trois à cinq lignes)

1. Une première version utilisait la promotion de propriétés, indisponible en PHP 7.4 ; le projet annonce PHP 7.4 comme version minimale. Elle a été remplacée par des propriétés et constructeurs explicites avant le commit.
2. Le comptage de fidélité utilise l'adresse normalisée, le statut `CONFIRMEE` et un départ antérieur ou égal à la date du jour.
3. La remise s'applique au sous-total, la taxe reste hors remise, et l'acompte est arrondi au millier supérieur sauf si l'arrivée est à moins de sept jours.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
