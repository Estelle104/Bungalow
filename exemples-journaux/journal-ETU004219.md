# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RANDRIANARISON Andry Fanantenana
**Numéro étudiant :** ETU004219
**Binôme avec :** HERIMANANA Volatiana Estelle (ETU004185)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h34 | 1 | Disponibilité (R2) | `344d268` |13 tests : dans tests/test-dispo.php  | Requête SQL unique avec COUNT(*), UNION ALL et paramètres liés. Les réservations annulées ne bloquent pas la disponibilité.|
| 2 | 18/12 13h56 | 1 | Integration voirDisponibilite | `745f4e8` |  | |
| 3 | 18/12 14h27 | 2 | Creation fonction calculerRemiseLongueDuree  | `cbe9aaa` |  | |
| 4 | 18/12 14h31 | 2 | FAire les test des retour des remise  | `b1ba1b8` | 1, 6, 7, 10, 13, 14 et 20 nuits |Tous les tests sont réussis. |
| 5 | 18/12 14h44 | 2 | calculRemiseFidelite R9  | `05f5dff` |  | |
| 6 | 18/12 14h48 | 2 | choisirRemise  | `f0e4bcb` |  | |
| 7 | 18/12 14h54 | 2 | Tests de la remise fidélité (R9) | `f65c7e6` | 0, 1, 2, 4, 5 et 10 séjours terminés, avec et sans haute saison | Tous les tests sont réussis. La remise est de 0 %, 5 % ou 8 % selon le nombre de séjours, et 14h54 elle est annulée en haute saison. |
| 8 | 18/12 | 2 | Tests du choix de la meilleure remise (R10) | `f65c7e6` | Remise longue durée supérieure, remise fidélité supérieure, égalité et absence de remise | Tous les tests sont réussis. Les remises ne sont pas cumulées et, en cas d'égalité, la remise longue durée est conservée. |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `91d2e6c` | Le contrôle de date mélange lecture et règle métier : séparer | `2a6b9c0` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |`cab5046` |
| 2 | | |
| 3 | | |
