# Notes du binôme

**Binôme :** RABENARISON Andry Tsiresy (A) et RATOVOHERINIAINA Nasandratriniavo Ny Tiavina (B)
**Groupe / classe :** P18 A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | | |
| 3 | | |

## Architecture choisie

- `src/Demande.php` applique les règles de validation et renvoie les motifs de refus. La date du jour simulée est un paramètre.
- `app/models/Bungalow.php` lit le bungalow dans SQLite par son identifiant. `Demande` utilise la capacité retournée par ce modèle.
- Composer charge le namespace `Bungalows` depuis `src/` et le namespace `app` depuis `app/`.
- Le point d'entrée `public/index.php` charge Flight. Dans ce dépôt, les routes sont déclarées dans `app/config/routes.php`.

Tests de la personne A : `php tests/validation-demande.php` en mémoire ou `php tests/validation-demande.php --sqlite` avec la base de démonstration sur disque.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | 30 février | Refuser la date avant les autres contrôles. | Dates d'arrivée et de départ impossibles. |
| 2 | R1 | Arrivée à la date simulée | Autoriser le séjour si le départ est ultérieur. | Arrivée le 18/12/2026 pour une nuit. |
| 3 | R3 | Nombre impair d'enfants | Arrondir à la place supérieure. | Vanille, 2 adultes et 5 enfants pour 4 places. |
| 4 | R4 | Seuil de durée | Accepter 30 nuits et refuser 31 nuits. | Départs les 12 et 13 mars pour une arrivée le 10 février 2027. |
| 5 | R3, R4 | Durée et effectif invalides | Afficher les refus de durée, d'adulte et de capacité ensemble. | 31 nuits pour 0 adulte et 10 enfants à Vanille. |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
| --------------------- | ----------------- | ------------ |
| 14 jours ou plus (28 en haute saison) | 0 % | 0 % |
| 7 à 13 jours (14 à 27 en haute saison) | 30 % | 30 % |
| 2 à 6 jours (4 à 13 en haute saison) | 70 % | 70 % |
| 0 à 1 jour (0 à 3 en haute saison) | 100 % | 100 % |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
