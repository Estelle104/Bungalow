# Notes du binôme

**Binôme :** Volatiana Estelle HERIMANANA  et Andry Fanantenana RANDRIANARISON 
**Groupe / classe :** B prom 18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7)  |Remises, taxe, acompte (R8 à R12)|
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15)|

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
| 1 | R2 | Arrivée le jour du départ d'une réservation | Acceptée : les périodes sont semi-ouvertes, départ exclu | `tests/test-dispo.php` |
| 2 | R2 | Réservation annulée sur la période | Elle ne bloque plus le bungalow | `tests/test-dispo.php` |
| 3 | R7 | Séjour pendant la période de Noël | Minimum de 5 nuits | Tests du devis et `TarifModel` |
| 4 | R11 | Séjour de plus de 7 nuits | Taxe limitée aux 7 premières nuits | `tests/test-r11.php` |
| 5 | R12 | Arrivée dans moins de 7 jours | Acompte égal à 100 % du net | `tests/test-r12.php` |
| 6 | R10 | Remises longue durée et fidélité identiques | Une seule remise est conservée, priorité à la longue durée | `tests/test-r10.php` |
| 7 | R15 | Deux demandes simultanées pour le même bungalow | Transaction `BEGIN IMMEDIATE`, contrôle puis insertion atomiques | `ReservationModel::reserver()` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus (28 ou plus en haute saison) | 0 % | 0 % |
| 7 à 13 (14 à 27 en haute saison) | 30 % | 30 % |
| 2 à 6 (4 à 13 en haute saison) | 70 % | 70 % |
| 0 ou 1 (0 à 3 en haute saison), ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. Deux séjours se chevauchent si la condition suivante est vraie :
   `arrivee1 < depart2 ET arrivee2 < depart1`.
   Les périodes sont semi-ouvertes : la date de départ n'est pas une nuit occupée.

2. Une arrivée le jour du départ est possible car le bungalow est libéré après la dernière nuit. Par exemple, un client quitte le bungalow le matin et un autre peut y arriver le même jour après le nettoyage.

3. Dans l'exemple C, la remise fidélité est applicable mais elle n'est pas retenue car R10 interdit le cumul et la remise longue durée est plus élevée. Dans l'exemple E, la remise fidélité est non applicable dès le départ car le séjour contient une nuit de haute saison, conformément à R9.

4. La taxe est limitée aux 7 premières nuits. Avec 2 adultes : `2 000 × 2 × 7 = 28 000 Ar`, même si le séjour dure 14 nuits.

5. Le 15 juillet appartient à la haute saison alors que le 14 juillet est en saison moyenne. Les seuils d'annulation sont donc différents selon la saison de la date d'arrivée.

6. Supprimer une réservation ferait perdre l'historique de la réservation et les informations financières, notamment le montant versé, la pénalité et le remboursement. L'annulation est donc logique : la ligne reste avec le statut `ANNULEE`.

7. Sans verrou, deux clients peuvent lire successivement que le bungalow est libre, puis insérer chacun leur réservation. Avec `BEGIN IMMEDIATE`, le premier client verrouille la base avant le contrôle et l'insertion ; le second attend ou échoue, puis son contrôle voit le conflit après la fin de la première transaction.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

| Symptôme | Cause | Correction |
|---|---|---|
| Classe `BungalowController` introuvable | Namespace `Controller` au lieu de `Controllers` | Correction de l'import dans le test |
| `compterConflits()` introuvable dans `BungalowModel` | La méthode appartient à `ReservationModel` | Appel depuis le bon modèle |
| `autoload.php` introuvable dans `test-r8.php` | Chemin `tests/vendor` incorrect | Utilisation de `../vendor/autoload.php` |
| Résultats de remise absents du devis | Les méthodes R8 à R10 n'étaient pas appelées par `devis()` | Création de `calculerRemise()` dans le contrôleur |
| Risque de double réservation | Vérification et insertion hors transaction | Encapsulation dans `ReservationModel::reserver()` avec `BEGIN IMMEDIATE` |
