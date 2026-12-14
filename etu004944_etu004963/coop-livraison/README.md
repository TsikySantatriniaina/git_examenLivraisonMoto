# Coop Moto – TP Préparation Examen (Flight PHP MVC + MySQL)

Gestion d'une coopérative de livraison à moto à Antananarivo : tournées, pannes, salaires des livreurs.

Binôme : RAFALIARIMANANA Tsiky Santatriniaina (ETU004944) et ANDRIANTSILAVO Fenosoa Raissa (ETU004963).

## Prérequis

- PHP >= 8.2 avec l'extension `pdo_mysql` (vérifier avec `php -v` et `php -m | grep pdo_mysql`)
- MySQL 8.0+ (ou MariaDB 10.6+), par exemple via XAMPP/lampp
- Composer (uniquement si le dossier `vendor/` est absent)

## Installation

1. Configurer l'accès à la base : copier le fichier d'exemple puis l'adapter (`config.php` n'est pas versionné) :
   ```bash
   cp app/config/config_sample.php app/config/config.php
   ```
   Modifier dans `config.php` les clés `host`, `port`, `dbname`, `user`, `password` si besoin
   (valeurs par défaut : `127.0.0.1`, `3306`, `coop_livraison`, `root`, mot de passe vide).
2. Créer la base et charger le jeu de données de test :
   ```bash
   /opt/lampp/bin/mysql -u root -p < sql/create_tables.sql
   /opt/lampp/bin/mysql -u root -p < sql/insert_data.sql
   ```
   `create_tables.sql` supprime et recrée les tables : on peut donc rejouer les deux scripts à tout moment
   pour revenir à l'état initial.
3. Installer les dépendances si nécessaire : `composer install`
4. Lancer le serveur :
   ```bash
   php -S localhost:8000 -t public
   ```
   puis ouvrir http://localhost:8000

## Identifiants de test

- L'application n'a pas d'authentification : toutes les pages sont accessibles directement.
- MySQL : utilisateur `root`, mot de passe vide par défaut (à adapter dans `app/config/config.php`).
- Base : `coop_livraison`.
- Jeu de données : 4 motos, 4 livreurs, 2 dépôts, 5 zones, 9 trajets, 156 tournées du 16/11/2026 au 07/12/2026, 4 pannes.
- Dates utiles pour tester : `2026-11-30` (la moto 2468 TAC est en panne), mois `2026-11` et `2026-12` (panne de 2468 TAC
  à cheval sur deux mois), jour `2026-12-07` (salaires avec les deux taux).

## Fichiers SQL

- `sql/create_tables.sql` : création de la base et des tables (schéma seul, rejouable)
- `sql/insert_data.sql` : jeu de données de test (à exécuter juste après `create_tables.sql`)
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
| `/rentables` | 4. Tournées les plus rentables par jour (`?top=` pour le nombre de lignes, 3 par défaut) |
| `/pannes` | Noter les périodes de panne |
| `/disponibles?date=` | Motos disponibles à une date |
| `/taux-pannes?mois=` | Taux de pannes par mois (en %) de chaque moto |
| `/salaires` | Salaire journalier de chaque livreur (`?date=` pour filtrer un jour) |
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

## Répartition du travail

| Partie | Tsiky | Raissa |
|---|---|---|
| Dépôt Git, structure MVC, routes | Dépôt, installation, structure, routes | Connexion à la base, lecture du sujet |
| Conception de la base | MLD, table `trajet`, tournées, paramètres de salaire | Règles de gestion, MCD, tables de référence, pannes |
| Jeu de données | Script, motos, livreurs, pannes | Dépôts, zones, tournées, cas livreur/deux motos |
| Saisie des tournées | Date de début, contrôle des chevauchements | Date de fin, recette, carburant |
| Requêtes | Liste par jour (km, carburant), bénéfice par jour | Recette, bénéfice par moto, tournées rentables |
| Pannes | Taux mensuel et cas à cheval sur deux mois | Saisie, motos disponibles |
| Salaires | Versement minimum, historique, paramétrage | Taux 25 % / 8 %, affichage du salaire journalier |
| Application web | Routes, liste jour, bénéfices, salaires | Rentables, pannes, navigation |

## Vérifications effectuées (14/12/2026)

Tests faits sur le jeu de données avec PHP 8.3 et MariaDB 10.11 :

- `create_tables.sql` puis `insert_data.sql` exécutés deux fois de suite sans erreur ; `requetes.sql` sans erreur.
- Les 13 pages répondent en HTTP 200 (accueil, tournées, formulaire, 4 rapports, pannes, disponibles, taux, salaires, paramètres).
- Panne de la moto 2468 TAC (28/11 → 03/12/2026) : 3 jours en novembre et 3 jours en décembre, soit 12 % chacun (3 ÷ 25 × 100).
- Le 30/11/2026, la moto 2468 TAC n'apparaît pas dans les motos disponibles.
- Saisie refusée avec message d'erreur : chevauchement moto/livreur, fin avant début, recette négative, moto en panne, panne dont la fin précède le début, pourcentage > 100.
- Nouveaux pourcentages (30 % / 10 %) avec date d'effet 07/12/2026 : le salaire du 07/12 change, celui du 30/11 reste identique.
- Nouveau versement minimum pour une moto avec date d'effet : le taux appliqué à cette moto le jour concerné change.

## Dépannage

- Erreur Composer « PHP >= 8.2 requis » : utiliser PHP 8.2 ou plus récent (`php -v`).
- Erreur 500 sur les pages autres que l'accueil : vérifier `app/config/config.php` (identifiants MySQL) et que `create_tables.sql` puis `insert_data.sql` ont bien été exécutés.
- Pour exécuter les requêtes du sujet : `mysql -u root -p coop_livraison < sql/requetes.sql`. Les variables `@jour`, `@mois` et `@top` sont définies au début de `sql/requetes.sql` et peuvent être modifiées.