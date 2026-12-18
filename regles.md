Voici les règles **R1 à R15**, résumées du `sujet du TP`.

### Niveau 1 — Disponibilité et validation

- **R1 — Dates :** dates réelles au format `AAAA-MM-JJ`. L’arrivée ne peut pas être passée ; le départ doit être strictement après l’arrivée.
- **R2 — Disponibilité :** il y a chevauchement si deux séjours partagent au moins une nuit. Le jour du départ n’est pas une nuit. Seules les réservations confirmées et les périodes de fermeture bloquent.
- **R3 — Capacité :** `adultes + plafond(enfants / 2)` ne doit pas dépasser la capacité du bungalow.
- **R4 — Durée et adultes :** au plus 30 nuits et au moins un adulte.

### Niveau 2 — Tarification

- **R5 — Saison par nuit :** haute à 150 % du 15 juillet au 15 septembre et du 15 décembre au 5 janvier ; moyenne à 120 % du 1er mai au 14 juillet et du 16 septembre au 30 novembre ; basse à 100 % le reste de l’année. Bornes incluses.
- **R6 — Week-end :** majoration de 20 % les nuits du vendredi et du samedi. Elle se multiplie par le tarif saisonnier ; le prix de chaque nuit est arrondi à l’ariary le plus proche, avec `0,5` arrondi vers le haut.
- **R7 — Séjour minimum :** 5 nuits si une nuit tombe du 24 décembre au 1er janvier inclus ; sinon 3 nuits si une nuit est en haute saison ; sinon 1 nuit.
- **R8 — Remise de durée :** 10 % à partir de 7 nuits, 15 % à partir de 14 nuits.
- **R9 — Fidélité :** 5 % dès 2 séjours terminés confirmés, 8 % dès 5. Un séjour est terminé si son départ est aujourd’hui ou antérieur. Les espaces autour du courriel et sa casse sont ignorés. Pas de remise fidélité si une nuit du séjour est en haute saison.
- **R10 — Choix de remise :** les remises ne se cumulent pas ; retenir la plus forte. En cas d’égalité, retenir la remise de durée. Arrondir la remise à l’ariary le plus proche, `0,5` vers le haut.
- **R11 — Taxe :** 2 000 Ar par adulte et par nuit, sur les 7 premières nuits au plus. Les enfants sont exonérés. La taxe n’est pas remisée et se paie sur place.
- **R12 — Acompte :** 30 % du net (hors taxe), arrondi au millier d’ariary supérieur, sans dépasser le net. Si l’arrivée est à moins de 7 jours, le net entier est exigé.

### Niveau 3 — Annulation et réservation sûre

- **R13 — Pénalité :** selon les jours avant l’arrivée : 0 % à partir de 14 jours, 30 % entre 7 et 13 jours, 70 % entre 2 et 6 jours, 100 % à 0 ou 1 jour ou après l’arrivée. Calcul sur le net et arrondi à l’ariary le plus proche, `0,5` vers le haut. Remboursement et reste dû ne peuvent pas être négatifs.
- **R14 — Haute saison à l’arrivée :** si la nuit d’arrivée est en haute saison, les seuils sont doublés : 0 % dès 28 jours, 30 % entre 14 et 27 jours, 70 % entre 4 et 13 jours, 100 % à 0–3 jours ou après l’arrivée. Seule la nuit d’arrivée compte.
- **R15 — Réservation sûre :** vérifier la disponibilité et insérer la réservation dans la même transaction, verrouillée dès le début avec `BEGIN IMMEDIATE`, afin d’empêcher les doubles réservations.