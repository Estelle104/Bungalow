# Journal de bord individuel (exemple rempli)

**Nom et prénom :** HERIMANANA Volatiana Estelle
**Numéro étudiant :** ETU004185
**Binôme avec :** RANDRIANARISON Andry Fanantenana (ETU004219)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h27 | 1 | Validation des dates (R1, R2, R3) | `a50fc78` | Départ = arrivée : refus, Vanille 2 / 5 enfants : refus, Ylang 0 adulte : refus, duree plus de 30 j : refus | `2027-2-5` acceptée à tort, lecture stricte du format , la reservation ne se fait pas sans adulte |
| 2 | 18/12 14:30 | 2 | Correction devis | `a10e0ff` | test avec test-tarif | '' |
| 3 | 18/12 14h50 | 2 | Test de tarification `tests/test-tarif.php` (R5, R6, R7) | `8b55820` | Prix de nuit 180 000 / 216 000 / 324 000 ; sous-totaux A, B, D, E, F, G, H ; bornes des saisons ; bornes de R7 | On pouvait separer les verifications pour faciliter les appels |
| 5 | 18/12 15:45 | 3 | Pourcentage, pénalité et solde d'annulation (R13, R14) dans `TarifModel` | `1f9affe` | Paliers hors haute saison et en haute saison ; pénalités 136 800 / 319 200 ; solde 200 de remboursement, 182 200 de reste dû | R14 : seuils doublés, jugés sur la nuit d'arrivée seulement |
| 6 | 18/12 15:45 | 3 | Route `POST /annuler/@id`, `refusAnnulation`, `annuler` (suppression logique) | `1f9affe` | Rakoto annulée au 27/12/2026, 03/01/2027, 05/01/2027 ; annulation répétée : refus ; annulation à la date de départ : refus |  |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `b73c0d8` | La requête compte deux fois les fermetures qui touchent une réservation | `7d8e3f4` |
| 2 | `3b5a8f1` | Le pourcentage de fidélité est écrit en dur à deux endroits | `f6e07c3` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |`745f4e8` |
| 2 | `niveau-2`|`0f7dbc8` |
| 3 | | |
