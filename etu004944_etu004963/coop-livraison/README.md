# Coop Moto – TP Préparation Examen (Flight PHP MVC + MySQL)

Gestion d'une coopérative de livraison à moto à Antananarivo : tournées, pannes, salaires des livreurs.

## Installation

1. Importer la base (schéma + données de test) :
   ```bash
   /opt/lampp/bin/mysql -u root -p < sql/create_tables.sql
   /opt/lampp/bin/mysql -u root -p < sql/insert_data.sql
   ```
2. Adapter `app/config/config.php` (`host`, `port`, `dbname`, `user`, `password`).
3. Installer les dépendances avec `composer install` si nécessaire (MySQL 8.0+, PHP >= 8.2 et extension `pdo_mysql`).
4. Lancer :
   ```bash
   php -S localhost:8000 -t public
   ```
   puis ouvrir http://localhost:8000

## Fichiers SQL

- `sql/create_tables.sql` : création de la base et des tables (schéma seul)
- `sql/insert_data.sql` : jeu de données de test (vide les tables avant de les remplir)
- `sql/requetes.sql` : toutes les requêtes demandées par le sujet, directement exécutables
- `docs/` : schéma MCD/MLD (`schema_bdd.pdf`) et règles de gestion (`conception_bdd.md`)

## Base de données

`moto`, `livreur`, `depot`, `zone`, `trajet` (distance connue à l'avance : dépôt + zone),
`tournee` (moto, livreur, trajet, début, fin, recette, carburant),
`panne` (moto, début, fin – fin vide = en cours),
`versement_minimum` (par moto, avec date d'effet),
`parametre_salaire` (taux haut 25 % / taux bas 8 %, avec date d'effet).

## Pages (routes)

| Route | Demande du sujet |
|---|---|
| `/tournees`, `/tournees/nouveau` | Saisie par tournée (début, fin, recette, carburant) |
| `/liste-jour` | 1. Liste par jour des motos et du livreur + km, recette, carburant |
| `/benefice-moto` | 2. Total du bénéfice par moto |
| `/benefice-jour` | 3. Total du bénéfice par jour |
| `/rentables` | 4. Tournées les plus rentables par jour |
| `/pannes` | Noter les périodes de panne |
| `/disponibles?date=` | Motos disponibles à une date |
| `/taux-pannes?mois=` | Taux de pannes par mois (en %) de chaque moto |
| `/salaires` | Salaire journalier de chaque livreur |
| `/parametres` | Versement minimum par moto, pourcentages 25 % / 8 % modifiables |

## Règles de calcul

- Bénéfice = recette − carburant.
- Jour d'une tournée = date de son début.
- Taux de panne du mois = jours de panne dans le mois ÷ 25 × 100 (plafonné à 100 %).
- Versement du jour = total des recettes de la moto ce jour-là ; salaire = 25 % si versement ≥ versement minimum, sinon 8 %.
- Modifier un pourcentage ou un versement minimum ajoute une ligne avec sa **date d'effet** : chaque jour est
  calculé avec les valeurs en vigueur à cette date, donc les anciens salaires restent corrects.
- Saisie contrôlée : fin après début, moto pas en panne, pas de chevauchement moto/livreur.

## Structure du code

- `app/config/routes.php`, `app/config/services.php` (service `Flight::db()`), `app/config/config.php`
- `app/controllers/` : `HomeController`, `TourneeController`, `PanneController`, `SalaireController`
- `app/models/` : `TourneeModel`, `PanneModel`, `SalaireModel`, `ReferenceModel` (requêtes SQL)
- `app/views/` : `layout/`, `tournees/`, `rapports/`, `pannes/`, `salaires/`

## Vérifications utiles

- Pour exécuter les requêtes du sujet : `mysql -u root -p coop_livraison < sql/requetes.sql`.
- Les variables `@jour`, `@mois` et `@top` sont définies au début de `sql/requetes.sql` et peuvent être modifiées.
- Exemple de panne traversant deux mois : la moto 3 est en panne du 28/11/2026 au 03/12/2026. Cela représente 3 jours en novembre et 3 jours en décembre, soit 12 % dans chacun de ces mois (base de 25 jours).
- Les paramètres de salaire et les versements minimums sont historisés par `date_effet` ; les valeurs passées ne sont pas écrasées.
