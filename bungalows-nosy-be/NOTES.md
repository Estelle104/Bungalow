# Notes du binôme

**Binôme :** Volatiana Estelle HERIMANANA  et Andry Fanantenana RANDRIANARISON 
**Groupe / classe :** B prom 18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) |  |
| 2 | Saisons, week-end, séjour minimal (R5 à R7)  | |
| 3 | Annulation (R13, R14) | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).
- On a reparti le projet dans des packages : `src/Models`, et `src/Controllers` 
- DemandeController : Recupere les donnees du formulaire et calcul le devis 
- BungalowModel : Pour la communication et requete dans la base pour la table Bungalow
- FermetureModel : Pour la communication et requete dans la base pour la table Fermeture
- ReservationModel : Pour la communication et requete dans la base pour la table Reservation
- TarifModel : pour les règles de tarification et check des sejour
On a reparti le projet dans des packages : `src/Models`, et `src/Controllers` 
DemandeController : Recupere les donnees du formulaire et calcul le devis 
BungalowModel : Pour la communication et requete dans la base pour la table Bungalow
FermetureModel : Pour la communication et requete dans la base pour la table Fermeture
ReservationModel : Pour la communication et requete dans la base pour la table Reservation
RemiseModel: Pour les regle de la remise


## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus (28 ou plus en haute saison) | 0 % | 0 % |
| 7 à 13 (14 à 27 en haute saison) | 30 % | 30 % |
| 2 à 6 (4 à 13 en haute saison) | 70 % | 70 % |
| 0 ou 1 (0 à 3 en haute saison), ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
