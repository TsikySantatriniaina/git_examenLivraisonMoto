# Conception de la base de données – Coopérative de livraison à moto

SGBD : MySQL / MariaDB · base `coop_livraison` · script : `sql/create_tables.sql` · schéma : `docs/schema_bdd.pdf` (MCD page 1, MLD page 2 ; images `mcd.png`, `mld.png`).

## 1. Règles de gestion

**Tournées**
- RG1. Une tournée est effectuée par **une seule moto** et **un seul livreur**, du début à la fin.
- RG2. Un livreur peut conduire une moto différente d'un jour à l'autre, **jamais en cours de tournée**. Une moto peut être conduite par plusieurs livreurs (à des moments différents).
- RG3. Une tournée part d'un **dépôt** vers une **zone** de livraison. La **distance en km est fixée pour chaque couple (dépôt, zone)** et ce couple est unique.
- RG4. La fin d'une tournée est postérieure à son début. Recette (frais de livraison encaissés) et carburant sont ≥ 0. Le **jour** d'une tournée est la date de son début.
- RG5. Bénéfice d'une tournée = recette − carburant.
- RG6. Une moto, ou un livreur, ne peut pas faire deux tournées qui se chevauchent dans le temps.

**Pannes**
- RG7. Une moto peut avoir plusieurs pannes. Une panne a une date de début et une date de fin (fin vide = panne en cours).
- RG8. Une moto en panne n'est pas disponible et ne peut pas faire de tournée ce jour-là.
- RG9. Taux de panne d'un mois = jours de panne dans ce mois ÷ 25 jours de travail × 100 (plafonné à 100 %). Une panne à cheval sur deux mois compte dans chacun les jours qui lui appartiennent.

**Salaire**
- RG10. Versement du jour d'une moto = total des recettes de cette moto pour la journée.
- RG11. Chaque moto a un versement minimum. Salaire = **25 %** du versement si versement ≥ minimum, **8 %** sinon.
- RG12. Les pourcentages et le versement minimum sont **historisés** : on n'écrase jamais une valeur, on ajoute une ligne avec sa date d'effet. Pour un jour J, on applique la ligne dont la date d'effet est la plus récente et ≤ J. Les anciens salaires ne changent donc pas.

### Où chaque règle est garantie

| Règle | Garantie par |
|---|---|
| RG1, RG2 | structure : `moto_id` et `livreur_id` sont dans `tournee` (NOT NULL, FK) |
| RG3 | table `trajet`, `UNIQUE (depot_id, zone_id)`, `CHECK (distance_km > 0)` |
| RG4, RG7 (dates) | `CHECK` sur `tournee` et `panne` |
| RG6, RG8 | **application** (`TourneeModel::chevauchement`, `PanneModel::motoEnPanne`) : non exprimables en `CHECK` simple |
| RG5, RG9, RG10, RG11 | calculées par les requêtes, rien n'est stocké |
| RG12 | tables `versement_minimum` et `parametre_salaire` + date d'effet |

## 2. MCD (résumé, dessin dans `schema_bdd.pdf`)

Entités : MOTO, LIVREUR, DEPOT, ZONE, TRAJET, TOURNEE, PANNE, VERSEMENT_MINIMUM, PARAMETRE_SALAIRE.

| Association | Cardinalités |
|---|---|
| UTILISER | MOTO (0,N) – TOURNEE (1,1) |
| EFFECTUER | LIVREUR (0,N) – TOURNEE (1,1) |
| SUIVRE | TOURNEE (1,1) – TRAJET (0,N) |
| PARTIR DE | DEPOT (0,N) – TRAJET (1,1) |
| DESSERVIR | ZONE (0,N) – TRAJET (1,1) |
| SUBIR | MOTO (0,N) – PANNE (1,1) |
| DÉFINIR | MOTO (0,N) – VERSEMENT_MINIMUM (1,1) |

PARAMETRE_SALAIRE n'a aucune association : ce sont des valeurs globales, historisées par date d'effet.

Choix : la distance dépend du couple (dépôt, zone), donc elle est portée par l'entité TRAJET (identifiant propre + unicité du couple), pas par la tournée. La tournée garde ainsi dépôt et zone via son trajet, sans répéter la distance.

## 3. MLD (clés primaires soulignées par `PK`, clés étrangères par `#`)

```
moto               (PK id, immatriculation UNIQUE, modele)
livreur            (PK id, nom)
depot              (PK id, nom UNIQUE)
zone               (PK id, nom UNIQUE)
trajet             (PK id, #depot_id, #zone_id, distance_km)          UNIQUE (depot_id, zone_id)
tournee            (PK id, #moto_id, #livreur_id, #trajet_id,
                    date_debut, date_fin, recette, carburant)
panne              (PK id, #moto_id, date_debut, date_fin NULL)
versement_minimum  (PK id, #moto_id, montant, date_effet)
parametre_salaire  (PK id, taux_haut, taux_bas, date_effet)
```

## 4. Point à trancher pour la partie 6 (salaire)

Si deux livreurs conduisent la **même moto le même jour** (relève entre deux tournées), `SalaireModel` calcule le salaire de chacun sur le versement **total de la moto** pour la journée. Le sujet dit « versement du jour = total des recettes de la moto » donc c'est cohérent avec l'énoncé, mais à vérifier avec l'enseignant : le schéma supporte les deux lectures.
