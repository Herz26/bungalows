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

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Les pÃ©riodes [a,b[ et [c,d[ se chevauchent si `a < d && c < b`.
   | PÃ©riode 1 | PÃ©riode 2 | Chevauchement ? |
   |---|---|---|
   | 10 â†’ 14 janvier | 14 â†’ 16 janvier | Non |
   | 10 â†’ 14 janvier | 13 â†’ 15 janvier | Oui |
   | 10 â†’ 20 janvier | 12 â†’ 13 janvier | Oui |
   | 10 â†’ 12 janvier | 10 â†’ 12 janvier | Oui |
2. Le départ est le premier jour sans nuitée pour le séjour précédent, et l'arrivée est la première nuitée du suivant. Par exemple, un client quitte le bungalow le matin du 14 janvier et le suivant arrive après le ménage le même jour : les nuits occupées ne se chevauchent pas.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
