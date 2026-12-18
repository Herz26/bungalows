# Notes du binôme

**Binôme :** Herizo RAZAFINDRALAMBO (A) et Rinah Kamel RABEARISOA (B)
**Groupe / classe :** P18 / B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Herizo RAZAFINDRALAMBO | Herizo RAZAFINDRALAMBO |
| 2 | Rinah Kamel RABEARISOA | Rinah Kamel RABEARISOA |
| 3 | Herizo RAZAFINDRALAMBO | Rinah Kamel RABEARISOA |

## Architecture choisie

- `Base.php` : ouvre SQLite pour l’application ou une base en mémoire pour les essais.
- `Dates.php` : lit les dates strictement, calcule les écarts et énumère les nuits d’un séjour.
- `Validation.php` : contrôle les dates, la durée, les adultes, les enfants et la capacité (R1, R3, R4).
- `Disponibilite.php` : contrôle les réservations et fermetures avec une requête SQL (R2).
- `Tarification.php` : calcule les saisons, prix par nuit, durée minimale, remises, taxe et acompte (R5 à R12).
- `Annulation.php` : calcule pénalité, remboursement et reste dû, puis enregistre l’annulation logique (R13, R14).
- `Reservation.php` : revérifie la demande et le devis sous `BEGIN IMMEDIATE`, puis enregistre la réservation (R15).
- `concurrence.php` : illustre le chevauchement sans verrou et l’effet du verrou avec deux connexions SQLite.

## Cas limites repérés

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible `2027-02-30` ou format `2027-2-5` | Refuser la demande avec le seul refus de date | Essais `curl` du niveau 1 ; comparaison stricte dans `Dates::lire` |
| 2 | R2 | Départ et nouvelle arrivée le même jour | Accepter : le jour du départ n’est pas une nuit du séjour précédent | Essais niveau 1 sur départ/arrivée adjacents et fermeture |
| 3 | R3 | 3 adultes + 3 enfants à Vanille | Refuser : plafond(3/2) = 2, donc 5 places | Test R3 : 3+2 accepté, 3+3 refusé ; 2+4 accepté, 2+5 refusé |
| 4 | R4 | `adultes=0`, `1.5` ou `2x` | Refuser zéro adulte et les valeurs non entières avant conversion | Essais HTTP ciblés du niveau 1 |
| 5 | R5–R6 | Vendredi en haute saison | Multiplier les coefficients saison et week-end avant l’arrondi entier | Prix vérifiés : 4 février 180 000 Ar, 5 février 216 000 Ar, 16 juillet 324 000 Ar |
| 6 | R7 | Séjour court avec une nuit de haute saison ou une nuit de Noël | Minimum 3 nuits en haute saison, 5 si une nuit tombe du 24 décembre au 1er janvier | Minimum calculé : 14–16 juillet = 3 nuits ; 20–23 décembre = 3 ; 24–27 décembre = 5. La route refuse un séjour de 2 nuits en haute saison |
| 7 | R9–R10 | Remise de fidélité possible pendant un séjour de 7 nuits | Choisir la remise la plus forte ; si une nuit est haute saison, la fidélité est non applicable | Courriel avec casse/espaces normalisés : 5 séjours terminés donnent 8 % ; sur 7 nuits, la remise de durée de 10 % l’emporte ; en haute saison, aucune remise fidélité |
| 8 | R11 | Séjour de 14 nuits | Taxer seulement les 7 premières nuits | 2 adultes × 2 000 Ar × 7 nuits = 28 000 Ar |
| 9 | R13–R14 | Annulation après l’arrivée mais avant le départ | Autoriser l’annulation avec 100 % du net ; utiliser la saison de la seule nuit d’arrivée | Hors saison à 14/7/5 jours : 0/30/70 % ; haute saison à 28/13/4/3 jours : 0/70/70/100 %. Après l’arrivée : 100 % ; réservation inconnue, déjà annulée et date du départ refusées |
| 10 | R15 | Deux demandes simultanées pour les mêmes dates | Prendre le verrou avant le contrôle et l’insertion ; refuser la seconde demande puis revérifier après libération | `concurrence.php` : sans verrou, deux insertions réussissent ; avec verrou, le service refuse la seconde et la revérification détecte l’occupation |

## Table de décision de l’annulation

| Jours avant l’arrivée | Hors haute saison | Haute saison à l’arrivée |
|---|---|---|
| 14 jours ou plus | 0 % | 0 % à partir de 28 jours |
| 7 à 13 jours | 30 % | 30 % de 14 à 27 jours |
| 2 à 6 jours | 70 % | 70 % de 4 à 13 jours |
| 0 ou 1 jour, ou arrivée déjà passée | 100 % | 100 % de 0 à 3 jours, ou arrivée déjà passée |

## Réponses aux questions

1. Les périodes [a,b[ et [c,d[ se chevauchent si `a < d && c < b`.

   | Période 1 | Période 2 | Chevauchement ? |
   |---|---|---|
   | 10 → 14 janvier | 14 → 16 janvier | Non |
   | 10 → 14 janvier | 13 → 15 janvier | Oui |
   | 10 → 20 janvier | 12 → 13 janvier | Oui |
   | 10 → 12 janvier | 10 → 12 janvier | Oui |

2. Le départ est le premier jour sans nuitée pour le séjour précédent, et l’arrivée est la première nuitée du suivant. Par exemple, un client quitte le bungalow le matin du 14 janvier et le suivant arrive après le ménage le même jour : les nuits occupées ne se chevauchent pas.

3. « Non cumulable » signifie qu’on retient une seule remise : dans C, les 10 % de longue durée sont supérieurs aux 8 % de fidélité. « Non applicable » signifie que la règle de fidélité ne s’applique pas du tout : dans E, une nuit de haute saison exclut cette remise.

4. La taxe vaut 2 000 Ar par adulte pour chacune des 7 premières nuits au plus. Dans F, il y a 2 adultes et 14 nuits : 2 × 2 000 × 7 = 28 000 Ar.

5. Le 14 juillet est en saison moyenne : 13 jours avant l’arrivée relève du palier normal de 7 à 13 jours, soit 30 %. Le 15 juillet est en haute saison : R14 double les seuils, donc 13 jours relève du palier de 4 à 13 jours, soit 70 %. Seule la saison de la nuit d’arrivée compte.

6. Une suppression effacerait l’historique de la réservation (dates, client et bungalow) ainsi que les informations financières (net, taxe, acompte, pénalité et remboursement). L’enregistrement ne pourrait plus servir au suivi des annulations ni au calcul des séjours terminés.

7. Sans verrou, A et B peuvent vérifier avant toute insertion, constater toutes les deux que le bungalow est libre, puis insérer deux séjours qui se chevauchent. Avec `BEGIN IMMEDIATE`, A prend le verrou d’écriture avant la vérification et le garde jusqu’à l’insertion. La méthode de B est refusée tant que le verrou est détenu (ou attend selon le délai SQLite) ; après libération, une nouvelle vérification constate que le bungalow est occupé.

## Bogue le plus instructif

Au premier essai, `2027-2-5` était acceptée, car l’analyseur normalisait la saisie sans vérifier le format exact. La validation compare désormais le texte initial au format `Y-m-d` de la date analysée. L’essai `curl` avec `2027-2-5` est refusé. Ce bogue a montré qu’une date interprétable ne respecte pas nécessairement le format exigé.

## Bonus

Les bonus « prochaine arrivée libre » et déclencheur SQLite restent à réaliser.
