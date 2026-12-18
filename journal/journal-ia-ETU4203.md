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
| 2   | 18/12/2026 13h20 | Copilot SDK (modèle non indiqué) | Mettre en œuvre les règles R8 à R12 : remises, taxe de séjour et acompte | Gardée, avec une séparation entre le calcul du prix des nuits et les autres éléments du devis | Ajout du comptage des séjours terminés et de `TarificationAvantages`, avec tests des exemples A à H et des cas limites | `php -l`; 9 exemples, 4 comptages et 3 cas limites; régression Niveau 1 : 28/28. Classes chargées directement, Composer absent | `e60fc37` |
| 3   | 18/12/2026 14h23 | Copilot SDK (modèle non indiqué) | Mettre en œuvre R9/R15 : recalculer la réservation à l'envoi et prévenir les doubles réservations | Gardée, adaptée aux services et Models présents dans `Develop` | Ajout des méthodes de lecture/insertion, du service `ReservationSecurisee`, de la route, et du script à deux connexions | `php -l`; régressions Niveau 1 et 2, tests de validation/rollback et démonstration SQLite de concurrence ; Composer absent, classes chargées directement | `994013b` |
| 4   | 18/12/2026 15h39 | OpenAI Codex (GPT-6) | Compléter le journal de niveau 3 de la personne B, vérifier ses tags et effectuer la relecture croisée du module d'annulation de la personne A | Analyse gardée après comparaison avec les fichiers, commits et tags du dépôt | Ajout du bilan R9/R15, des références de tags et d'une remarque de relecture signalant l'absence de tests d'annulation dédiés | `php -l` sur le service et le contrôleur d'annulation ; tests `reservation-modele.php` et `reservation-securisee.php` réussis ; relecture du calcul des seuils et du statut `ANNULEE` | À renseigner après le commit |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée et comment cela a été repéré : une première proposition utilisait la promotion de propriétés, incompatible avec PHP 7.4. Le contrôle de la version minimale déclarée dans `composer.json` a permis de repérer le problème avant le commit ; le code a été adapté avec des propriétés et un constructeur explicites.
2. Une chose comprise grâce à elle : pour compter les séjours terminés, il faut normaliser le courriel et ne retenir que les réservations `CONFIRMEE` dont le départ est antérieur ou égal à la date simulée. Les réservations annulées et celles dont le départ est futur sont exclues.
3. Une règle que je sais expliquer sans elle — R12 : l'acompte est 30 % du net, arrondi au millier d'ariary supérieur et plafonné au net. Si l'arrivée est dans moins de sept jours, le montant demandé est le net entier.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
