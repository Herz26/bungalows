# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RAZAFINDRALAMBO Herizo
**Numéro étudiant :** ETU4089
**Binôme avec :** RABEARISOA Rinah Kamel (ETU4093)

# Journal de bord

| N° | Date | Niveau | Tâche réalisée | Hash du commit | Essais vérifiés |
|---|---|---|---|---|---|
| 1 | 18/12/2026 | 1 | Règles de dates, capacité, durée, adulte, disponibilité et route `POST /devis` | `a7f188d` | `2027-2-5` refusée par curl ; réservation et fermeture en conflit refusées ; bornes de départ acceptées |
| 2 | 18/12/2026 | 1 | Validation stricte du nombre d’enfants avant conversion | `8f573aa` | `-1` et `2x` refusés par curl ; `0` accepté |
| 3 | 18/12/2026 | 1 | Validation stricte du nombre d’adultes avant conversion | `f427667` | `1.5` et `2x` refusés ; `0` refusé par la règle adulte minimum ; `2` accepté par curl |
| 4 | 18/12/2026 | 3 | Annulation : pénalités R13–R14 et annulation logique | `fd76f18` | Seuils hors/haute saison à 14/7/5 et 28/13/4/3 jours ; annulation après arrivée à 100 % ; réservation inconnue/déjà annulée et date du départ refusées |
| 5 | 18/12/2026 | 3 | Réservation sûre R15 avec transaction `BEGIN IMMEDIATE` | À compléter après le commit | `concurrence.php` : deux insertions possibles sans verrou ; seconde demande refusée pendant le verrou puis conflit détecté après libération. Essai isolé : réservation valide enregistrée, doublon refusé, rollback vérifié après erreur SQL |
