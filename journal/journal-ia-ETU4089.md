# Journal personnel d'utilisation de l'IA

**Nom et prénom :** RAZAFINDRALAMBO Herizo
**Numéro d'étudiant :** ETU4089
**Binôme :** RABEARISOA Rinah Kamel (ETU4093)

## Journal des usages

| N° | Date et heure | Outil et modèle | Objet de la demande (une phrase) | Sort de la réponse : gardée, modifiée ou rejetée | Modifications apportées | Vérification effectuée (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12, 12h33 | Copilot Fusion | Contrôler le niveau 1 et repérer comment sont traités les nombres d'enfants négatifs. | Conseil retenu comme base d'une validation stricte. | Le nombre d'enfants est désormais récupéré tel quel (texte brut), puis vérifié comme entier positif ou nul. | Valeurs `-1` et `2x` rejetées ; `0` accepté via POST. | `8f573aa` |
| 2 | 18/12, 12h51 | Copilot Fusion | Rédiger un prompt pour Codex afin de valider strictement le nombre d'adultes et de tester la capacité de Vanille. | Prompt envoyé à Codex ; à confirmer : la réponse obtenue correspond bien à la modification retenue. | Le nombre d'adultes est désormais récupéré tel quel (texte brut), puis vérifié comme entier positif ou nul. | Valeurs `1.5`, `2x` et `-1` rejetées ; Vanille accepte 3 adultes + 2 enfants et refuse 3 adultes + 3 enfants. | `f427667` |

## Bilan personnel (à compléter)

1. Un cas où l'IA s'est trompée, et comment je m'en suis rendu compte :
2. Un point que j'ai mieux compris grâce à elle : Capacite du bungalow
3. Une règle (R1 à R15) que je peux désormais expliquer sans son aide : 

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA ayant influencé mon travail y sont consignés.
- [ ] Je suis capable d'expliquer l'ensemble du code que je livre.