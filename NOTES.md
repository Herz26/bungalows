# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie
Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Tarification.php` : calcule les saisons, la tarification nuit par nuit, les remises, la taxe et l’acompte (R5 à R12).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Les périodes [a,b[ et [c,d[ se chevauchent si `a < d && c < b`.
   | Période 1 | Période 2 | Chevauchement ? |
   |---|---|---|
   | 10 → 14 janvier | 14 → 16 janvier | Non |
   | 10 → 14 janvier | 13 → 15 janvier | Oui |
   | 10 → 20 janvier | 12 → 13 janvier | Oui |
   | 10 → 12 janvier | 10 → 12 janvier | Oui |
2. Le départ est le premier jour sans nuitée pour le séjour précédent, et l'arrivée est la première nuitée du suivant. Par exemple, un client quitte le bungalow le matin du 14 janvier et le suivant arrive après le ménage le même jour : les nuits occupées ne se chevauchent pas.
3. « Non cumulable » signifie que la fidélité est calculée mais doit être choisie ou écartée au profit de la remise la plus forte ; dans C, elle est écartée au profit des 10 % de longue durée. « Non applicable » signifie que la règle de fidélité n'est pas autorisée pour ce séjour ; dans E, une nuit en haute saison interdit totalement la remise de fidélité.
4. La taxe vaut 2 000 Ar par adulte pour chacune des 7 premières nuits au plus. Dans F, il y a 2 adultes et 14 nuits : 2 × 2 000 × 7 = 28 000 Ar.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
