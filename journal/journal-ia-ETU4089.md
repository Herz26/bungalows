# Journal personnel d'utilisation de l'IA

**Nom et prénom :** RAZAFINDRALAMBO Herizo
**Numéro d'étudiant :** ETU4089
**Binôme :** RABEARISOA Rinah Kamel (ETU4093)

## Journal des usages

| N° | Date et heure | Outil et modèle | Objet de la demande (une phrase) | Sort de la réponse : gardée, modifiée ou rejetée | Modifications apportées | Vérification effectuée (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12, 12h33 | Copilot Fusion | Contrôler le niveau 1 et repérer comment sont traités les nombres d'enfants négatifs. | Conseil retenu comme base d'une validation stricte. | Le nombre d'enfants est désormais lu tel quel (texte brut), puis contrôlé comme un entier positif ou nul. | Valeurs `-1` et `2x` refusées ; `0` accepté par POST. | `8f573aa` |
| 2 | 18/12, 12h51 | Copilot Fusion | Rédiger un prompt pour Codex afin de valider strictement le nombre d'adultes et de tester la capacité de Vanille. | Prompt transmis à Codex et utilisé pour guider la validation stricte. | Le nombre d'adultes est désormais lu comme texte brut, puis contrôlé comme un entier positif ou nul. | Valeurs `1.5`, `2x` et `-1` refusées ; Vanille accepte 3 adultes + 2 enfants et refuse 3 adultes + 3 enfants. | `f427667` |
| 3 | 18/12, 14h20 | Copilot Fusion | Obtenir un prompt pour implémenter et vérifier les pénalités d'annulation R13–R14. | Prompt utilisé pour guider l'implémentation. | Création d'une classe d'annulation, d'une route et du calcul des montants ; les seuils de haute saison dépendent de la nuit d'arrivée. | Cas vérifiés localement : hors saison à 14, 7 et 5 jours ; haute saison à 28, 13, 4 et 3 jours ; annulation après arrivée, réservation inconnue/déjà annulée et date du départ. Les résultats attendus sont obtenus ; `php -l` sans erreur. | `fd76f18` |

## Bilan personnel (brouillon à vérifier)

1. La première valeur attendue par un test était 1 nuit minimum pour le séjour du 20 au 23 décembre. En relisant R5–R7, j'ai constaté que ces nuits relèvent de la haute saison, où le minimum est de 3 nuits.
2. J'ai mieux compris le calcul de la capacité : deux enfants occupent une seule place.
3. Je sais expliquer R14 : les seuils sont doublés lorsque la nuit d'arrivée tombe en haute saison, et les autres nuits du séjour n'influencent pas ce choix.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA ayant influencé mon travail y sont consignés.
- [x] Je suis capable d'expliquer l'ensemble du code que je livre.